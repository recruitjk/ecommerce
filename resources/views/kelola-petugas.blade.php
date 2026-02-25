<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Kelola Petugas</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    background: #000;
    color: #fff;
    font-family: 'Segoe UI', sans-serif;
    overflow-x: hidden;
}

/* ===== SIDEBAR (SAMA PERSIS) ===== */
.sidebar {
    width: 260px;
    min-height: 100vh;
    position: fixed;
    left: 0;
    top: 0;
    background: radial-gradient(circle at top, #1a1aff, #020024);
    overflow: hidden;
}

.sidebar::before {
    content: '';
    position: absolute;
    width: 280px;
    height: 280px;
    background: radial-gradient(circle, #4e6cff, transparent 70%);
    top: -120px;
    left: -60px;
    filter: blur(40px);
    animation: pulse 6s infinite alternate;
}

.sidebar::after {
    content: '';
    position: absolute;
    width: 100%;
    height: 200%;
    background-image:
        radial-gradient(2px 2px at 20% 30%, #fff, transparent),
        radial-gradient(1px 1px at 80% 40%, #fff, transparent),
        radial-gradient(1.5px 1.5px at 50% 70%, #fff, transparent);
    animation: stars 35s linear infinite;
    opacity: 0.7;
}

@keyframes stars {
    from { transform: translateY(0); }
    to { transform: translateY(-200px); }
}
@keyframes pulse {
    from { opacity: 0.4; }
    to { opacity: 0.9; }
}

.sidebar-content {
    position: relative;
    z-index: 2;
}

.galaxy-orb {
    width: 70px;
    height: 70px;
    margin: 0 auto 12px;
    border-radius: 50%;
    background: radial-gradient(circle, #8fa0ff, #1a2bff, transparent);
    box-shadow: 0 0 35px #4e6cff;
    animation: spin 12s linear infinite;
}

@keyframes spin {
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); }
}

.sidebar a {
    color: #fff;
    text-decoration: none;
    display: block;
    padding: 14px 22px;
}

.sidebar a:hover,
.sidebar a.active {
    background: rgba(255,255,255,0.18);
}

/* ===== CONTENT ===== */
.content {
    margin-left: 260px;
    padding: 40px;
}

/* ===== CARD ===== */
.card-box {
    background: #121212;
    border-radius: 16px;
    padding: 25px;
    box-shadow: 0 0 20px rgba(0,0,0,0.6);
}

/* TABLE */
.table {
    color: #fff;
}

.table thead {
    background: linear-gradient(135deg, #1a2bff, #0a0f7a);
}

.btn-neon {
    background: linear-gradient(135deg, #4e6cff, #1a2bff);
    border: none;
    color: #fff;
    box-shadow: 0 0 10px #4e6cff;
}

.btn-neon:hover {
    opacity: 0.9;
}
</style>
</head>

<body>

<!-- ===== SIDEBAR ===== -->
<div class="sidebar">
    <div class="sidebar-content">

        <div class="text-center p-4">
            <div class="galaxy-orb"></div>
            <strong>NIK: {{ session('pa_id') }}</strong><br>
            <span class="text-warning fw-bold">ADMIN</span>
        </div>

        <a href="/dashboard-admin">Home</a>
        <a href="#">Kelola Produk</a>
        <a href="#">Kelola Pesanan</a>
        <a href="#" class="active">Kelola Petugas</a>
        <a href="#">Kelola Laporan</a>

        <a href="/logout-petugas-admin" class="mt-5">Logout</a>

    </div>
</div>

<!-- ===== CONTENT ===== -->
<div class="content">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Kelola Petugas</h3>
        <a href="/dashboard-admin" class="btn btn-secondary">← Home</a>
    </div>

    <!-- CARD -->
    <div class="card-box">

        <div class="d-flex justify-content-between mb-3">
            <h5>Data Petugas</h5>
            <button class="btn btn-neon">+ Tambah Petugas</button>
        </div>

        <!-- TABLE -->
        <table class="table table-dark table-hover align-middle">
            <thead>
                <tr>
                    <th>#</th>
                    <th>NIK</th>
                    <th>Nama</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th width="160">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>1</td>
                    <td>320101</td>
                    <td>Andi Saputra</td>
                    <td>Petugas</td>
                    <td><span class="badge bg-success">Aktif</span></td>
                    <td>
                        <button class="btn btn-sm btn-warning">Edit</button>
                        <button class="btn btn-sm btn-danger">Hapus</button>
                    </td>
                </tr>

                <tr>
                    <td>2</td>
                    <td>320102</td>
                    <td>Siti Rahma</td>
                    <td>Petugas</td>
                    <td><span class="badge bg-secondary">Nonaktif</span></td>
                    <td>
                        <button class="btn btn-sm btn-warning">Edit</button>
                        <button class="btn btn-sm btn-danger">Hapus</button>
                    </td>
                </tr>

            </tbody>
        </table>

    </div>

</div>

</body>
</html>