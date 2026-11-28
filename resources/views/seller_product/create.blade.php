@extends('layouts.app')

@section('content')
<div class="container mt-4" style="max-width: 600px;">
    <h2 class="mb-4">商品登録</h2>

    <!--エラー表示-->
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!--商品登録 
    enctype="multipart/form-data フォームデータをサーバーに送信するときのエンコード方式を指定
    ファイルや画像を扱う場合は必須
    エンコードとは入力された文字やファイルなどのデータを、通信や保存で扱える形式（バイト列や特定の文字列ルール）に変換するルール
    multipart/form-data　「文字」と「写真やファイル」に分けてサーバーに送る
    -->
    <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
    <!--$request には「誰が・どの方法（POSTなど）で・どんな入力値やファイルを送ってきたか」の材料がすべて入っており、コントローラー側で必要なものだけメソッド経由で取り出して使います-->
        @csrf
        <!--隠しフィールド（_token）を埋め込み、正規の画面からの送信かを Laravel 側で検証できる-->

        <!--商品名-->
        <div class="mb-3">
            <label for="product_name" class="form-label">商品名</label>
            <input type="text" class="form-control" id="product_name" name="product_name" value="{{ old('product_name') }}" required>
        </div>

        <!--価格-->
        <div class="mb-3">
            <label for="price" class="form-label">価格</label>
            <input type="number" class="form-control" id="price" name="price" value="{{ old('price') }}" required>
        </div>

        <!--商品説明-->
        <div class="mb-3">
            <label for="description" class="form-label">商品説明</label>
            <textarea class="form-control" id="description" name="description" rows="4">{{ old('description') }}</textarea>
        </div>

        <!--在庫数-->
        <div class="mb-3">
            <label for="stock" class="form-label">在庫数</label>
            <input type="number" class="form-control" id="stock" name="stock" value="{{ old('stock') }}" required>
        </div>

        <!--商品画像-->
        <div class="mb-3">
            <label for="image" class="form-label">商品画像</label>
            <input type="file" class="form-control" id="image" name="image">
        </div>

        <!--ボタン-->
        <div class="d-flex gap-2 mt-4">
            <a href="{{ route('mypage') }}" class="btn btn-secondary">戻る</a>
            <button type="submit" class="btn btn-primary">登録</button>
        </div>
    </form>
</div>
@endsection