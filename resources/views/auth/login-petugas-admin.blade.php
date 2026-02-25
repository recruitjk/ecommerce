<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Petugas & Admin</title>
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
</head>
<body>

<!-- NIGHT BACKGROUND (SAMA PERSIS) -->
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

        @if(session('error'))
            <p style="color:red; text-align:center;">
                {{ session('error') }}
            </p>
        @endif

        <form action="{{ url('/login-petugas-admin') }}" method="POST">
            @csrf
            <input type="text" name="nikk" placeholder="NOMOR INDUK KELUARGA" required>
            <input type="password" name="password" placeholder="PASSWORD" required>

            <button type="submit">KONFIRMASI</button>
        </form>

    </div>
</div>

</body>
</html>