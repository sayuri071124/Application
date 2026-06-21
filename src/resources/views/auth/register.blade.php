@extends('layouts.app')
@section('title', '会員登録')
@section('content')
<div class="container register-container">
    <h1 class="page-title ">('会員登録')</h1>
    <from method="POST" action="{{ url('register') }}" class="register-form">
        @csrf
        <div class="from-group">
            <label fro="name">{{ __('会員登録') }}</label>
            <input id="name" type="text" 
                   name="name" 
                   value="{{ old('name') }}"
                   class="form-control @error('name') is-invalid @enderror"
                   autocomplete="name" autofocus> 
            @error('name')
                <p class="invalid-feedback">{{ $message }}</p>
            @enderror
        </div>        
        {{ __('メールアドレス')__ }}            
        <div class="from-group">
            <label for="email">メールアドレス</label>
            <input id="email" type="email"
                   name="email"
                   value="{{ old('email') }}"
                   class="form-control @error('email') is-invalid @enderror"
                   autocomplete="email">
            @error('email')
                <p class="invalid-feedback">{{ $message }}</p>
            @enderror
        </div>
        {{ __('パスワード')__ }}  
        <div class="from-group">
            <label for="password">パスワード</label>
            <input id="password" type="password"
                   name="password"
                   class="form-control @error('password') is-invalid @enderror"
                   autocomplete="new-password">
            @error('password')
                <p class="invalid-feedback">{{ $message }}</p>
            @enderror
        </div>
        {{ __('確認用パスワード')__ }}
        <div class="from-group">
            <label for="password-confirm">確認用パスワード</label>
            <input id="password-confirm" type="password"
                   name="password_confirmation"
                   class="form-control"@error('password_confirmation') is-invalid @enderror"
                   autocomplete="new-password">
            @error('password_confirmation')
                <p class="invalid-feedback">{{ $message }}</p>
            @enderror
        </div>
        <button type="submit" class="btn btn-primary">
            {{ __('会員登録') }}
        </button>
        <p class="login-link">すでに会員の方は<a href="{{ url('login') }}">ログインはこちら</a></p>
    </form>
</div>
@endsection