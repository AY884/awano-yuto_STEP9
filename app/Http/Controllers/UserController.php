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
        $listed_products = Product::listedByUser($user->id);
        $purchased_products = Sale::purchasedByUser($user->id);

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

        $user->updateAccount($validated);

        return redirect()->route('mypage')->with('success', 'アカウント情報を更新しました。');
    }

}