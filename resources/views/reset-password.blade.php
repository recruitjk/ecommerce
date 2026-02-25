<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Reset Password</title>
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
        <h2>RESET PASSWORD</h2>

        <form method="POST" action="/reset-password">
            @csrf
            <input type="hidden" name="user_id" value="{{ $id }}">

            <input type="password" name="password" placeholder="PASSWORD BARU">
            <input type="password" name="password_confirmation" placeholder="KONFIRMASI PASSWORD">

            <button type="submit">SIMPAN PASSWORD</button>
        </form>

    </div>
</div>

</body>
</html>