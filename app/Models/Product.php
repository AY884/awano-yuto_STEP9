<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'product_name',
        'price',
        'description',
        'stock',
        'image',
    ];
    /* 在庫数を減らす */
    public static function decreaseStock(int $productId, int $quantity): void
    {
        static::where('id', $productId)->decrement('stock', $quantity);
    }
    
}
