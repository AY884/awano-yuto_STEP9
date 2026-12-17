<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Product;

class Sale extends Model
{
    protected $fillable = [
        'user_id',
        'product_id',
        'quantity',
    ];

    public static function createSaleRecord(array $data): self
    {
        return self::create([
            'user_id'    => $data['user_id'],
            'product_id' => $data['product_id'],
            'quantity'   => $data['quantity'],
        ]);
    }

    // 購入履歴（Sale）から紐づく商品（Product）を取得するリレーション
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
