<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;

class HomeController extends Controller
{
    public function index()
    {
        $featuredProducts = Product::where('status', 'active')
            ->where('is_featured', true)
            ->with('category')
            ->limit(8)
            ->get();

        $bestsellers = Product::where('status', 'active')
            ->where('is_bestseller', true)
            ->limit(8)
            ->get();

        $categories = Category::where('is_active', true)
            ->withCount(['products' => function ($query) {
                $query->where('status', 'active');
            }])
            ->limit(5)
            ->get();

        // Testimonials (static for now)
        $testimonials = [
            (object) [
                'name' => 'Nadeeka P.',
                'location' => 'Colombo 7',
                'text' => '"The difference is immediately obvious. I\'ve been buying supermarket pepper for years and the aruma pepper smells and tastes completely different — like it actually has life in it."',
                'rating' => 5,
            ],
            (object) [
                'name' => 'Ruwan M.',
                'location' => 'Kandy',
                'text' => '"The Heritage Gift Box was a perfect Avurudu gift for my mother. She asked me where I found it and was so proud when I told her it was Sri Lankan. The cinnamon alone is worth the price."',
                'rating' => 5,
            ],
            (object) [
                'name' => 'Sanduni K.',
                'location' => 'Nugegoda',
                'text' => '"As someone who studies Ayurveda, I appreciate that aruma actually understands balance — not just purity. The curry powder blend is the first one I\'ve seen built with doshas in mind."',
                'rating' => 5,
            ],
        ];

        return view('frontend.home', compact('featuredProducts', 'bestsellers', 'categories', 'testimonials'));
    }
}
