<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SaleController extends Controller
{
    /**
     * 購入画面を表示する
     */
    public function create(Product $product)
    {
        $product->loadCompanyInfo();

        return view('buyer_product.purchase', [
            'product' => $product,
        ]);
    }

    /**
     * 購入処理を実行し、商品一覧画面へ戻る
     */
    public function store(Request $request, Product $product)
    {
        //送られてきた入力値（$request）をチェックして、OK なら安全なデータだけを $validated_data に入れる処理
        $validated_data = $request->validate(
            [
                //'quantity' => ['未入力NG', '整数であること', '1以上'],
                'quantity' => ['required', 'integer', 'min:1'],
            ],
            [
                'required' => ':attributeは必須です。',
                'integer'  => ':attributeは整数で入力してください。',
                'min'      => ':attributeは:min個以上で入力してください。',
            ],
            [//:attribute は「ここに項目名が入るよ」という目印で、3つ目の配列では「実際の項目名 'quantity' と日本語 '購入個数' を結びつける」と覚える
                'quantity' => '購入個数',
            ]
        );
        // 検証済みデータ（$validated_data）から購入個数（'quantity'）を取り出し、整数（int）に変換して $purchase_quantity に代入する
        $purchase_quantity = (int) $validated_data['quantity'];

        if ($product->stock <= 0) {
            return back()
                ->withInput()
                ->withErrors(['quantity' => '在庫切れのため購入できません。']);
        }

        if ($purchase_quantity > $product->stock) {
            return back()
                ->withInput()
                ->withErrors(['quantity' => '購入個数が残り在庫数を超えています。']);
        }

        Sale::purchase(Auth::id(), $product, $purchase_quantity);

        return redirect()
            ->route('index') // 商品一覧のルート名に合わせる
            ->with('status', '商品を購入しました。');
    }
}