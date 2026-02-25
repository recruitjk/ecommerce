<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
</head>
<body>

<!-- NIGHT BACKGROUND -->
<div class="wrapper-night">
    <div class="stars"></div>
    <div class="stars2"></div>
    <div class="clouds"></div>
</div>

<!-- LOGIN CARD -->
<div class="auth-wrapper">
    <div class="auth-card">

        <img src="{{ asset('images/logo.png') }}" class="logo">

        <h2>LOGIN</h2>

        <form method="POST" action="/login">
    @csrf

    <input type="text" name="email" placeholder="EMAIL ATAU NO. HANDPHONE" required>
    <input type="password" name="password" placeholder="PASSWORD" required>

    <button type="submit">KONFIRMASI</button>
</form>

        <div class="login-extra">
    <p class="text-white">
        Belum Punya Akun?
        <a href="/register" class="link-blue">Register</a>
    </p>
    <p>
        <a href="/forgot-password" class="link-blue">Lupa Password?</a>
    </p>
</div>

    </div>
</div>

</body>
</html>