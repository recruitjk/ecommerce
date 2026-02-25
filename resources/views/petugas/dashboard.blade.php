<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Dashboard Petugas</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    background: #000;
    color: #fff;
    overflow-x: hidden;
    font-family: 'Segoe UI', sans-serif;
}

/* SIDEBAR */
.sidebar {
    width: 260px;
    min-height: 100vh;
    background: linear-gradient(180deg, #0a1cff, #02005e);
    position: fixed;
    left: 0;
    top: 0;
}

.sidebar a {
    color: #fff;
    text-decoration: none;
    display: block;
    padding: 14px 22px;
}

.sidebar a:hover {
    background: rgba(255,255,255,0.15);
}

/* CONTENT */
.content {
    margin-left: 260px;
    padding: 40px;
}

/* CARD */
.card-stat {
    background: linear-gradient(135deg, #1a2bff, #0a0f7a);
    border-radius: 18px;
    padding: 25px;
    text-align: center;
}
</style>
</head>


<body>

{{-- SIDEBAR --}}
<div class="sidebar">
    <div class="text-center p-4">
        <img src="/images/logo.png" width="60"><br>
        <strong>NIK: {{ session('pa_id') }}</strong><br>
        <span class="text-danger">PETUGAS</span>
    </div>

    <a href="/petugas/dashboard">Home</a>
    <a href="/petugas/kelola-produk">Kelola Produk</a>
    <a href="/petugas/kelola-pesanan">Kelola Pesanan</a>
    <a href="/petugas/kelola-laporan">Kelola Laporan</a>

    <a href="/logout-petugas-admin" class="mt-5">Logout</a>
</div>

{{-- CONTENT --}}
<div class="content">
    @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>