{{-- 出品する商品の詳細（売る側の自分の商品、編集や削除ができる） --}}
@extends('layouts.app')

@push('styles')
    @vite('resources/css/product-show.css')
@endpush

@section('content')
<div class="product_show">
{{-- 変更が成功したらメッセージが表示 --}}
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <h2 class="product_show__title">出品商品詳細</h2>

    <div>
        <p class="product_show__meta">商品名：{{ $product->product_name }}</p>
        <p class="product_show__meta">説明：{{ $product->description }}</p>
    </div>

    <div class="product_show__image-row">
        <span class="product_show__image-label">画像：</span>
        @if (!empty($product->img_path))
            <img src="{{ asset('storage/' . $product->img_path) }}" alt="{{ $product->product_name }}" class="product_show__image">
        @else
            <span>画像はありません</span>
        @endif
    </div>

    <div>
        <p class="product_show__meta">金額：￥{{ number_format($product->price) }}</p>
    </div>

    <div class="product_show__actions">
        <a href="{{ route('products.edit', $product->id) }}" class="product_show__edit-btn">編集</a>

        <form action="{{ route('products.destroy', $product->id) }}" method="POST" class="js-confirm-form" data-confirm-message="本当に削除しますか？">
            @csrf
            @method('DELETE')
            <button type="submit" class="product_show__delete-btn">削除する</button>
        </form>

        <a href="{{ route('mypage') }}" class="product_show__back-btn">戻る</a>
    </div>
</div>
@endsection
