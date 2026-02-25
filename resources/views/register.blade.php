<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Register</title>
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
</head>
<body>

<!-- NIGHT BACKGROUND -->
<div class="wrapper-night">
    <div class="stars"></div>
    <div class="stars2"></div>
    <div class="clouds"></div>
</div>

<!-- REGISTER CARD -->
<div class="auth-wrapper">
    <div class="auth-card">

        <img src="{{ asset('images/logo.png') }}" class="logo">

        <h2>REGISTER</h2>

        <form>
            <input type="text" placeholder="USERNAME" required>
            <input type="text" placeholder="EMAIL ATAU NO. HANDPHONE" required>
            <input type="password" placeholder="PASSWORD" required>

            <button type="submit">KONFIRMASI</button>
        </form>

        <p class="login-link">
            Sudah Punya Akun? <a href="/login" class="link-blue">Login</a>
        </p>

    </div>
</div>

</body>
</html>