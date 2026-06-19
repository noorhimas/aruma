<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class OrderController extends Controller
{
    public function cart()
    {
        $cart = session()->get('cart', []);
        $total = 0;
        $items = [];

        if (!empty($cart)) {
            foreach ($cart as $id => $details) {
                $product = Product::find($id);
                if ($product && $product->status === 'active') {
                    $items[] = (object) [
                        'id' => $id,
                        'name' => $product->name,
                        'price' => $product->price,
                        'quantity' => $details['quantity'],
                        'subtotal' => $product->price * $details['quantity'],
                        'emoji' => $details['emoji'] ?? '🌿',
                    ];
                    $total += $product->price * $details['quantity'];
                }
            }
        }

        $delivery = $total >= 2500 ? 0 : 350;

        return view('frontend.cart', compact('items', 'total', 'delivery'));
    }

    public function addToCart(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1|max:10',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid product or quantity',
            ], 422);
        }

        $product = Product::find($request->product_id);

        if (!$product || $product->status !== 'active') {
            return response()->json([
                'success' => false,
                'message' => 'Product not available',
            ], 404);
        }

        $cart = session()->get('cart', []);

        if (isset($cart[$product->id])) {
            $cart[$product->id]['quantity'] += $request->quantity;
        } else {
            $cart[$product->id] = [
                'quantity' => $request->quantity,
                'emoji' => $request->emoji ?? '🌿',
            ];
        }

        session()->put('cart', $cart);

        return response()->json([
            'success' => true,
            'message' => 'Added to cart!',
            'cart_count' => array_sum(array_column($cart, 'quantity')),
        ]);
    }

    public function updateCart(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:0|max:10',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false], 422);
        }

        $cart = session()->get('cart', []);

        if ($request->quantity <= 0) {
            unset($cart[$request->product_id]);
        } else {
            $cart[$request->product_id]['quantity'] = $request->quantity;
        }

        session()->put('cart', $cart);

        return response()->json([
            'success' => true,
            'cart_count' => array_sum(array_column($cart, 'quantity')),
        ]);
    }

    public function removeFromCart(Request $request)
    {
        $cart = session()->get('cart', []);
        unset($cart[$request->product_id]);
        session()->put('cart', $cart);

        return response()->json([
            'success' => true,
            'cart_count' => array_sum(array_column($cart, 'quantity')),
        ]);
    }

    public function checkout()
    {
        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart')->with('error', 'Your cart is empty.');
        }

        $items = [];
        $total = 0;
        foreach ($cart as $id => $details) {
            $product = Product::find($id);
            if ($product && $product->status === 'active') {
                $items[] = (object) [
                    'id' => $id,
                    'name' => $product->name,
                    'price' => $product->price,
                    'quantity' => $details['quantity'],
                    'subtotal' => $product->price * $details['quantity'],
                    'emoji' => $details['emoji'] ?? '🌿',
                ];
                $total += $product->price * $details['quantity'];
            }
        }

        $delivery = $total >= 2500 ? 0 : 350;

        return view('frontend.checkout', compact('items', 'total', 'delivery'));
    }

    public function placeOrder(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|email|max:255',
            'customer_phone' => 'required|string|max:20',
            'delivery_address' => 'required|string|max:500',
            'city' => 'required|string|max:100',
            'district' => 'required|string|max:100',
            'payment_method' => 'required|in:payhere,cod,bank_transfer',
            'notes' => 'nullable|string|max:500',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart')->with('error', 'Your cart is empty.');
        }

        $subtotal = 0;
        $items = [];
        foreach ($cart as $id => $details) {
            $product = Product::find($id);
            if ($product && $product->status === 'active') {
                $subtotal += $product->price * $details['quantity'];
                $items[] = [
                    'product_id' => $id,
                    'product_name' => $product->name,
                    'product_price' => $product->price,
                    'quantity' => $details['quantity'],
                    'subtotal' => $product->price * $details['quantity'],
                ];
            }
        }

        $delivery = $subtotal >= 2500 ? 0 : 350;
        $total = $subtotal + $delivery;

        DB::beginTransaction();

        try {
            $order = Order::create([
                'customer_name' => $request->customer_name,
                'customer_email' => $request->customer_email,
                'customer_phone' => $request->customer_phone,
                'delivery_address' => $request->delivery_address,
                'city' => $request->city,
                'district' => $request->district,
                'notes' => $request->notes,
                'subtotal' => $subtotal,
                'delivery_fee' => $delivery,
                'total' => $total,
                'status' => 'pending',
                'payment_method' => $request->payment_method,
                'payment_status' => 'pending',
                'is_paid' => false,
            ]);

            foreach ($items as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item['product_id'],
                    'product_name' => $item['product_name'],
                    'product_price' => $item['product_price'],
                    'quantity' => $item['quantity'],
                    'subtotal' => $item['subtotal'],
                ]);
            }

            DB::commit();

            // Clear cart
            session()->forget('cart');

            return redirect()->route('order.confirmation', $order)
                ->with('success', 'Order placed successfully!');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Something went wrong. Please try again.');
        }
    }

    public function confirmation(Order $order)
    {
        return view('frontend.order-confirmation', compact('order'));
    }
}
