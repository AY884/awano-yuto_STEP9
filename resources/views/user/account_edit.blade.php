@extends('layouts.app')

@section('title', 'アカウント情報編集 - Cytech EC')

@push('styles')
    @vite('resources/css/account-edit.css')
@endpush

@section('content')
<div class="account_edit">
    <h1 class="account_edit__title">アカウント情報編集</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('account.update') }}" method="POST">
        @csrf
        @method('PATCH')

        <div class="account_edit__form-item">
            <label for="name" class="account_edit__form-label">ユーザ名</label>
            <input type="text" id="name" name="name" class="account_edit__form-input"
                value="{{ old('name', $user->name) }}">
        </div>

        <div class="account_edit__form-item">
            <label for="email" class="account_edit__form-label">Eメール</label>
            <input type="email" id="email" name="email" class="account_edit__form-input"
                value="{{ old('email', $user->email) }}">
        </div>

        <div class="account_edit__form-item">
            <label for="name_kanji" class="account_edit__form-label">名前</label>
            <input type="text" id="name_kanji" name="name_kanji" class="account_edit__form-input"
                value="{{ old('name_kanji', $user->name_kanji) }}">
        </div>

        <div class="account_edit__form-item">
            <label for="name_kana" class="account_edit__form-label">カナ</label>
            <input type="text" id="name_kana" name="name_kana" class="account_edit__form-input"
                value="{{ old('name_kana', $user->name_kana) }}">
        </div>

        <div class="account_edit__actions">
            <a href="{{ route('mypage') }}" class="account_edit__back-btn">戻る</a>
            <button type="submit" class="account_edit__submit-btn">更新</button>
        </div>
    </form>
</div>
@endsection
