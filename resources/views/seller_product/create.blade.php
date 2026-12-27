@extends('layouts.app')

@push('styles')
    @vite('resources/css/product-create.css')
@endpush

@section('content')
<div class="product_create">
    <h2 class="product_create__title">商品登録</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="product_create__form-item">
            <label for="product_name" class="product_create__form-label">商品名</label>
            <input type="text" class="product_create__form-input" id="product_name" name="product_name" value="{{ old('product_name') }}" required>
        </div>

        <div class="product_create__form-item">
            <label for="price" class="product_create__form-label">価格</label>
            <input type="number" class="product_create__form-input" id="price" name="price" value="{{ old('price') }}" required>
        </div>

        <div class="product_create__form-item">
            <label for="description" class="product_create__form-label">商品説明</label>
            <textarea class="product_create__form-textarea" id="description" name="description" rows="4">{{ old('description') }}</textarea>
        </div>

        <div class="product_create__form-item">
            <label for="stock" class="product_create__form-label">在庫数</label>
            <input type="number" class="product_create__form-input" id="stock" name="stock" value="{{ old('stock') }}" required>
        </div>

        <div class="product_create__form-item">
            <label for="image" class="product_create__form-label">商品画像</label>
            <input type="file" class="product_create__form-file" id="image" name="image">
        </div>

        <div class="product_create__actions">
            <a href="{{ route('mypage') }}" class="product_create__back-btn">戻る</a>
            <button type="submit" class="product_create__submit-btn">登録</button>
        </div>
    </form>
</div>
@endsection
