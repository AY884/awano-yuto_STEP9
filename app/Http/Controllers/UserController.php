<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Product;
use App\Models\Sale;

class UserController extends Controller
{
    /**
     * マイページ表示
     */
    public function mypage()
    {
        //ログインユーザーのすべてのカラムを取得し、$userに代入
        $user = Auth::user();
        //自分が出品した商品を商品番号（id）の昇順で取得
        $listed_products = Product::where('user_id', $user->id)//productsテーブルからuser_idがログインユーザーのidと一致するものを指定
            ->orderBy('id', 'asc')//idの昇順を指定
            ->get();//上記の条件で指定した商品をすべて取得し、$listed_productsに代入

        // 自分が購入した商品を購入日（created_at）の昇順で取得（Productモデルとのリレーション利用）
        $purchased_products = Sale::with('product')//selesテーブルから商品idだけではなく、productテーブルとリレーションを使って、紐づく商品名や画像なども一緒に取得する指定
            ->where('user_id', $user->id)//user_idがログインユーザーのidと一致するものを指定
            ->orderBy('created_at', 'asc')//created_at(購入日)の昇順を指定
            ->get();//上記の条件で指定した商品をすべて取得し、$purchased_productsに代入

        return view('user.mypage', compact('user', 'listed_products', 'purchased_products'));
        //画面（user/mypage.blade.php）で $user・$listed_products・$purchased_products を使えるように、compact関数を使って、viewに渡す
    }
    
//アカウント編集
    public function edit()
    {
        $user = Auth::user();

        return view('user.account_edit', ['user' => $user]);
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'name_kanji' => ['required', 'string', 'max:255'],
            'name_kana' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $user->id],
        ],
        [
            'required' => ':attributeは必須です。',
            'email'    => ':attributeは正しいメールアドレス形式で入力してください。',
            'max'      => ':attributeは:max文字以内で入力してください。',
            'unique'   => 'この:attributeはすでに使われています。',
        ],
        [
            'username'   => 'ユーザ名',
            'email'      => 'Eメール',
            'name_kanji' => '名前',
            'name_kana'  => 'カナ',
        ]);

        $user->update($validated);

        return redirect()->route('mypage')->with('success', 'アカウント情報を更新しました。');
    }

}