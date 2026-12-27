<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'user_id',
        'company_id',
        'product_name',
        'price',
        'description',
        'stock',
        'img_path',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function likes()
    {
        return $this->hasMany(Like::class);
    }

    /* 在庫数を減らす */
    public static function decreaseStock(int $productId, int $quantity): void
    {
        static::where('id', $productId)->decrement('stock', $quantity);
    }

    /**
     * 購入者向けの商品一覧を取得する
     */
    public static function searchForBuyer(?string $keyword, $min_price, $max_price, ?int $buyer_user_id)
    {
        $product_query = static::query()->orderBy('id', 'asc');

        if ($buyer_user_id) {
            $product_query->where('user_id', '!=', $buyer_user_id);
        }

        if ($keyword !== null && $keyword !== '') {
            $product_query->where('product_name', 'like', '%' . $keyword . '%');
        }

        if ($min_price !== null && $min_price !== '') {
            $product_query->where('price', '>=', $min_price);
        }

        if ($max_price !== null && $max_price !== '') {
            $product_query->where('price', '<=', $max_price);
        }

        return $product_query->get();
    }

    public function companyName(): ?string
    {
        return $this->company?->company_name
            ?? $this->user?->company?->company_name;
    }
}
