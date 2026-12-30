<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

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

    public static function purchasedByUser(int $user_id)
    {
        return static::with('product')
            ->where('user_id', $user_id)
            ->orderBy('created_at', 'asc')
            ->get();
    }

    public static function purchase(int $user_id, Product $product, int $purchase_quantity): void
    {
        DB::transaction(function () use ($user_id, $product, $purchase_quantity) {
            Product::decreaseStock($product->id, $purchase_quantity);

            static::createSaleRecord([
                'user_id'    => $user_id,
                'product_id' => $product->id,
                'quantity'   => $purchase_quantity,
            ]);
        });
    }

    // 購入履歴（Sale）から紐づく商品（Product）を取得するリレーション
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
