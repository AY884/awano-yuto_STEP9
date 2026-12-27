<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Like extends Model
{
    protected $fillable = [
        'user_id',
        'product_id',
    ];

    public static function isLikedBy(int $user_id, int $product_id): bool
    {
        return static::where('user_id', $user_id)
            ->where('product_id', $product_id)
            ->exists();
    }

    /**
     * いいね済みなら解除し、未いいねなら登録する。登録後は true を返す。
     */
    public static function toggleForUser(int $user_id, int $product_id): bool
    {
        $existing_like = static::where('user_id', $user_id)
            ->where('product_id', $product_id)
            ->first();

        if ($existing_like) {
            $existing_like->delete();
            return false;
        }

        static::create([
            'user_id' => $user_id,
            'product_id' => $product_id,
        ]);

        return true;
    }
}
