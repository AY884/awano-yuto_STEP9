@extends('layouts.app')

@section('title', 'お問い合わせ - Cytech EC')

@section('content')
<div class="container mt-4">
    <h1 class="mb-4">お問い合わせフォーム</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('contact.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="name" class="form-label">名前</label>
            <input type="text" id="name" name="name" class="form-control"
            value="{{ old('name', Auth::user()?->name_kanji ?? '') }}">
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">メールアドレス</label>
            <input type="email" id="email" name="email" class="form-control"
            value="{{ old('email', Auth::user()?->email ?? '') }}">
        </div>

        <div class="mb-3">
            <label for="message" class="form-label">お問い合わせ内容</label>
            <textarea id="message" name="message" class="form-control" rows="5">{{ old('message') }}</textarea>
        </div>

        <div class="d-flex gap-2 mt-3">
            <button type="submit" class="btn btn-primary">送信</button>
            <a href="{{ route('products.index') }}" class="btn btn-secondary">戻る</a>
        </div>
    </form>
</div>
@endsection
