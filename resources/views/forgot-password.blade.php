<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Lupa Password</title>
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
</head>
<body>

<div class="wrapper-night">
    <div class="stars"></div>
    <div class="stars2"></div>
    <div class="clouds"></div>
</div>

<div class="auth-wrapper">
    <div class="auth-card">

        <img src="{{ asset('images/logo.png') }}" class="logo">
        <h2>LUPA PASSWORD</h2>

        @if(session('error'))
            <p style="color:red">{{ session('error') }}</p>
        @endif

        <form method="POST" action="/forgot-password">
            @csrf
            <input type="text" name="identity" placeholder="EMAIL ATAU NO. HANDPHONE">
            <button type="submit">LANJUTKAN</button>
        </form>

        <p class="login-link">
            <a href="/login">Kembali ke Login</a>
        </p>

    </div>
</div>

</body>
</html>