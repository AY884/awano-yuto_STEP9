{{-- resources/views/purchase/create.blade.php（ファイル名は実際の構成に合わせてください） --}}
@extends('layouts.app')

@section('title', '購入画面 - Cytech EC')

@push('styles')
    {{-- コーディング規約に従い、スタイルは外部CSSファイルを作成して読み込みます --}}
    <link rel="stylesheet" href="{{ asset('css/purchase.css') }}">
@endpush

@section('content')
    <div class="purchase_page">
        <h1 class="purchase_page__title">購入画面</h1>

        @if ($errors->any())
            <div class="purchase_page__alert alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <p class="purchase_page__info">商品名：{{ $product->product_name }}</p>
        <p class="purchase_page__info">説明：{{ $product->description }}</p>

        @if (!empty($product->img_path))
            <div class="purchase_page__image-box">
                <img src="{{ asset('storage/' . $product->img_path) }}" alt="{{ $product->product_name }}" class="purchase_page__image">
            </div>
        @endif

        <form action="{{ route('purchase.store', $product->id) }}" method="POST" class="purchase_page__form" onsubmit="return confirm('購入しますか？');">
            @csrf

            <div class="purchase_page__quantity-box">
                <label for="purchaseQuantity" class="visually-hidden">購入個数</label>
                <input
                    type="number"
                    id="purchaseQuantity"
                    name="quantity"
                    class="purchase_page__quantity-input"
                    value="{{ old('quantity', 1) }}"
                    min="1"
                    max="{{ $product->stock }}"
                    @if ($product->stock <= 0) disabled @endif
                >
            </div>

            <p class="purchase_page__info">金額：¥{{ number_format($product->price) }}</p>
            <p class="purchase_page__info">残り：{{ $product->stock }}</p>
            <p class="purchase_page__info">会社：{{ $product->companyName() }}</p>

            <div class="purchase_page__actions">
                <button
                    type="submit"
                    id="purchaseSubmitButton"
                    class="btn btn-primary purchase_page__submit-btn"
                    @if ($product->stock <= 0) disabled @endif
                >
                    購入する
                </button>

                <a href="{{ route('products.detail', $product->id) }}" class="btn btn-secondary purchase_page__back-btn">
                    戻る
                </a>
            </div>
        </form>
    </div>
@endsection