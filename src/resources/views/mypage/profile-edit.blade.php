@extends('layouts.app')
@section('title', 'プロフィール編集')
@section('content')
<div class="container profile-edit-container">
    <h1 class="page-title">プロフィール編集</h1>
    <form method="POST" action="{{ route('mypage.profile.update') }}" enctype="multipart/form-data">
        @csrf
        <div class="form-group">
            <label for="avatar">プロフィール画像</label>
            <input id="avatar" type="file" name="avatar" class="form-control @error('avatar') is-invalid @enderror">
            @error('avatar')
                <p class="invalid-feedback">{{ $message }}</p>
            @enderror
        </div>
        <div class="form-group">
">
            <label for="name">ユーザー名</label>
            <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}" class="form-control @error('name') is-invalid @enderror">
            @error('name')
                <p class="invalid-feedback">{{ $message }}</p>
            @enderror
        </div>
        <div class="form-group">
            <label for="bio">自己紹介</label>
            <textarea id="bio" name="bio" class="form-control @error('bio') is-invalid @enderror">{{ old('bio', $user->bio) }}</textarea>
            @error('bio')
                <p class="invalid-feedback">{{ $message }}</p>
            @enderror
        </div>
        <div class="form-group">
            <label for="postal_code">郵便番号</label>
            <input id="postal_code" type="text" name="postal_code" value="{{ old('postal_code', $user->postal_code) }}" class="form-control @error('postal_code') is-invalid @enderror">
            @error('postal_code')
                <p class="invalid-feedback">{{ $message }}</p>
            @enderror
        </div>
        <div class="form-group">
            <label for="perfecture">都道府県</label>
            <input id="perfecture" type="text" name="perfecture" value="{{ old('perfecture', $user->perfecture) }}" class="form-control @error('perfecture') is-invalid @enderror">
            @error('perfecture')
                <p class="invalid-feedback">{{ $message }}</p>
            @enderror
        </div>
        <div class="form-group">
            <label for="city">市区町村</label>
            <input id="city" type="text" name="city" value="{{ old('city', $user->city) }}" class="form-control @error('city') is-invalid @enderror">
            @error('city')
                <p class="invalid-feedback">{{ $message }}</p>
            @enderror
        </div>
        <div class="form-group">
            <label for="line1">番地</label>
            <input id="line1" type="text" name="line1" value="{{ old('line1', $user->line1) }}" class="form-control @error('line1') is-invalid @enderror">
            @error('line1')
                <p class="invalid-feedback">{{ $message }}</p>
            @enderror
        </div>
        <div class="form-group">
            <label for="line2">建物名</label>
            <input id="line2" type="text" name="line2" value="{{ old('line2', $user->line2) }}" class="form-control @error('line2') is-invalid @enderror">
            @error('line2')
                <p class="invalid-feedback">{{ $message }}</p>
            @enderror
        </div>
        <div class="form-group">
            <label for="phone">電話番号</label>
            <input id="phone" type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="form-control @error('phone') is-invalid @enderror">
            @error('phone')
                <p class="invalid-feedback">{{ $message }}</p>
            @enderror
        </div>
        <button type="submit" class="btn btn-primary">保存する</button>
    </form>
</div>
@endsection
enctype="multipart/form-data">