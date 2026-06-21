<head>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>

<div class="container">
    <div class="register-container">
        <h1 class="page-title">会員登録</h1>
        <form method="POST" action="{{ url('register') }}" class="register-form">
            @csrf
            <div class="form-group">
<div class="container">
    <div class="profile-edit-container">
        <h1 class="page-title">プロフィール設定</h1>
        <form method="POST" action="{{ route('mypage.profile.update') }}" enctype="multipart/form-data">
            @csrf
            <div class="form-group">
