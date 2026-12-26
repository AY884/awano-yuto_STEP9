@extends('layouts.app')

@section('title', '商品一覧 - Cytech EC')

@push('styles')
    @vite(['resources/css/buyer_product-index.css'])
@endpush

@section('content')
    <div class="product-index">
        @if (session('status'))
            <div class="alert alert-success">
                {{ session('status') }}
            </div>
        @endif

        <h2 class="product-index__title">商品一覧</h2>

        {{-- 検索フォーム（ルート名に合わせて調整してください） --}}
        <form method="GET" action="{{ url()->current() }}" class="product-search">
            <input
                type="text"
                name="keyword"
                value="{{ request('keyword') }}"
                placeholder="商品名を入力"
                class="product-search__input product-search__input--keyword"
            >
            <input
                type="number"
                name="min_price"
                value="{{ request('min_price') }}"
                placeholder="最低価格"
                min="0"
                class="product-search__input product-search__input--price"
            >
            <span class="product-search__tilde">～</span>
            <input
                type="number"
                name="max_price"
                value="{{ request('max_price') }}"
                placeholder="最高価格"
                min="0"
                class="product-search__input product-search__input--price"
            >
            <button type="submit" class="product-search__btn">検索</button>
        </form>

        <div class="product-table-wrap">
            <table class="product-table">
                <thead>
                    <tr>
                        <th>商品番号</th>
                        <th>商品名</th>
                        <th>商品説明</th>
                        <th>画像</th>
                        <th>料金(¥)</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $product)
                        <tr>
                            <td>{{ $product->id }}</td>
                            <td>{{ $product->product_name }}</td>
                            <td>{{ $product->description ?? '' }}</td>
                            <td>
                                @if (!empty($product->img_path))
                                    <img
                                        src="{{ asset('storage/' . $product->img_path) }}"
                                        alt="{{ $product->product_name }}"
                                        class="product-table__thumb"
                                    >
                                @else
                                    <span class="product-table__no-image">画像なし</span>
                                @endif
                            </td>
                            <td>{{ $product->price }}</td>
                            <td class="product-table__action">
                                <a href="{{ route('products.detail', $product->id) }}" class="product-detail-btn">詳細</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="product-table__empty">現在出品されている商品はありません。</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection