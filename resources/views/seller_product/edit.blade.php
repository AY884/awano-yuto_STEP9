@extends('layouts.app')

@push('styles')
    @vite('resources/css/product-edit.css')
@endpush

@section('content')
<div class="product_edit">
    <h1 class="product_edit__title">出品商品編集</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('products.update', ['product' => $product->id]) }}" method="post" enctype="multipart/form-data">
        @csrf
        @method('patch')

        <div class="product_edit__form">
            <div class="product_edit__form-item">
                <label for="product_name" class="product_edit__form-label">商品名</label>
                <input type="text" name="product_name" id="product_name" class="product_edit__form-input" value="{{ old('product_name', $product->product_name) }}">
            </div>

            <div class="product_edit__form-item">
                <label for="price" class="product_edit__form-label">価格</label>
                <input type="number" name="price" id="price" class="product_edit__form-input" value="{{ old('price', $product->price) }}">
            </div>

            <div class="product_edit__form-item">
                <label for="description" class="product_edit__form-label">商品説明</label>
                <textarea name="description" id="description" class="product_edit__form-textarea">{{ old('description', $product->description) }}</textarea>
            </div>

            <div class="product_edit__form-item">
                <label for="stock" class="product_edit__form-label">在庫数</label>
                <input type="number" name="stock" id="stock" class="product_edit__form-input" value="{{ old('stock', $product->stock) }}">
            </div>

            <div class="product_edit__image-row">
                <span class="product_edit__form-label">商品画像</span>

                @if (!empty($product->img_path))
                    <img src="{{ asset('storage/' . $product->img_path) }}" alt="商品画像" class="product_edit__image-preview">
                @endif

                <input type="file" name="image" id="image" class="product_edit__form-file">
            </div>

            <div class="product_edit__actions">
                <a href="{{ route('products.show', $product->id) }}" class="product_edit__back-btn">戻る</a>
                <button type="submit" class="product_edit__submit-btn">更新</button>
            </div>
        </div>
    </form>
</div>
@endsection