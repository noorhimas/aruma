<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'description',
        'price',
        'weight',
        'weight_unit',
        'origin',
        'ayurvedic_properties',
        'is_featured',
        'is_bestseller',
        'is_new',
        'is_organic',
        'stock_quantity',
        'sku',
        'status',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'is_featured' => 'boolean',
        'is_bestseller' => 'boolean',
        'is_new' => 'boolean',
        'is_organic' => 'boolean',
        'status' => 'string',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function images()
    {
        return $this->hasMany(ProductImage::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function getFormattedPriceAttribute()
    {
        return 'Rs ' . number_format($this->price, 2);
    }

    public function getBadgesAttribute()
    {
        $badges = [];
        if ($this->is_organic) $badges[] = 'organic';
        if ($this->is_new) $badges[] = 'new';
        if ($this->is_bestseller) $badges[] = 'best';
        return $badges;
    }
}
