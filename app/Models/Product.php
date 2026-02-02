<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = [
        'name',
        'price',
        'stock',
        'image',
        'brand_id',
        'category_id',
        'subcategory_id',
        'is_active',
        'is_stock',
        'sku',
        'barcode',
        'base_price',
        'description',
    ];
    public function orderdetail():HasMany
    {
        return $this->HasMany(OrderDetail::class);
    }

    public function brand():BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }
    public function category():BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
    public function subcategory():BelongsTo
    {
        return $this->belongsTo(SubCategory::class);
    }
}
