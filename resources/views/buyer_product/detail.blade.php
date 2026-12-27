@extends('layouts.app')

@section('title', '商品詳細 - Cytech EC')

@push('styles')
    @vite(['resources/css/buyer_product-detail.css'])
@endpush

@section('content')
    <div class="buyer-product-detail">
        <h2 class="buyer-product-detail__title">商品詳細</h2>

        <div class="buyer-product-detail__body">
            <p class="buyer-product-detail__meta">商品名：{{ $product->product_name }}</p>
            <p class="buyer-product-detail__meta">説明：{{ $product->description }}</p>

            <div class="buyer-product-detail__image-row">
                <p class="buyer-product-detail__image-label">画像：</p>
                @if ($product->img_path)
                    <img
                        src="{{ asset('storage/' . $product->img_path) }}"
                        alt="{{ $product->product_name }}"
                        class="buyer-product-detail__image"
                    >
                @endif
            </div>

            <p class="buyer-product-detail__meta">金額：¥{{ number_format($product->price) }}</p>
            <p class="buyer-product-detail__meta">会社：{{ $product->companyName() }}</p>

            <div class="buyer-product-detail__like">
                @auth
                    <form action="{{ route('products.like', $product->id) }}" method="POST">
                        @csrf
                        <button
                            type="submit"
                            class="buyer-product-detail__like-btn {{ $is_liked ? 'buyer-product-detail__like-btn--active' : '' }}"
                            aria-label="{{ $is_liked ? 'お気に入りを解除する' : 'お気に入りに追加する' }}"
                        >♥</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="buyer-product-detail__like-btn" aria-label="ログインしてお気に入りに追加する">♥</a>
                @endauth
            </div>

            <div class="buyer-product-detail__actions">
                <form action="{{ route('purchase.create', $product->id) }}" method="GET">
                    <button type="submit" class="buyer-product-detail__btn-cart">カートに追加する</button>
                </form>

                <a href="{{ route('products.index') }}" class="buyer-product-detail__btn-back">戻る</a>
            </div>
        </div>
    </div>
@endsection
