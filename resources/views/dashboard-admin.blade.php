<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Dashboard Admin</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
body {
    background: #000;
    color: #fff;
    overflow-x: hidden;
    font-family: 'Segoe UI', sans-serif;
}

/* ===== SIDEBAR ADMIN ===== */
.sidebar {
    width: 260px;
    min-height: 100vh;
    position: fixed;
    left: 0;
    top: 0;
    z-index: 100;
    background: radial-gradient(circle at top, #1a1aff, #020024);
    overflow: hidden;
}

/* GALAXY CORE */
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

/* STARS */
.sidebar::after {
    content: '';
    position: absolute;
    width: 100%;
    height: 200%;
    background-image:
        radial-gradient(2px 2px at 20% 30%, #fff, transparent),
        radial-gradient(1.5px 1.5px at 80% 40%, #fff, transparent),
        radial-gradient(1px 1px at 50% 70%, #fff, transparent),
        radial-gradient(1.5px 1.5px at 70% 90%, #fff, transparent),
        radial-gradient(1px 1px at 30% 80%, #fff, transparent);
    animation: stars 35s linear infinite;
    opacity: 0.7;
}

/* GALAXY ORB */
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

.sidebar a {
    color: #fff;
    text-decoration: none;
    display: block;
    padding: 14px 22px;
}

.sidebar a:hover {
    background: rgba(255,255,255,0.15);
}

/* ===== CONTENT ===== */
.content {
    margin-left: 260px;
    padding: 40px;
}

/* ===== STAT CARD ===== */
.card-stat {
    background: linear-gradient(135deg, #1a2bff, #0a0f7a);
    border-radius: 18px;
    padding: 25px;
    text-align: center;
    box-shadow: 0 0 25px rgba(0,0,0,0.6);
}

.card-stat h2 {
    margin: 0;
    font-size: 36px;
}

.card-big {
    min-height: 150px;
}

.card-big h2 {
    font-size: 42px;
}

/* ===== CHART ===== */
.chart-card {
    background: #121212;
    border-radius: 16px;
    padding: 20px;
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

        <a href="#">Home</a>
        <a href="#">Kelola Produk</a>
        <a href="#">Kelola Pesanan</a>
        <a href="/kelola-petugas">Kelola Petugas</a>
        <a href="/kelola-laporan">Kelola Laporan</a>

        <a href="/logout-petugas-admin" class="mt-5">Logout</a>

    </div>
</div>

<!-- ===== CONTENT ===== -->
<div class="content">

    <h3 class="mb-4">Dashboard Admin</h3>

    <!-- STATISTIK -->
    <div class="row g-4 mb-4">

        <!-- BARIS 1 -->
        <div class="col-md-6">
            <div class="card-stat card-big">
                Pelanggan Aktif
                <h2>80</h2>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card-stat card-big">
                Total Pesanan
                <h2>120</h2>
            </div>
        </div>

        <!-- BARIS 2 -->
        <div class="col-md-4">
            <div class="card-stat">
                Diproses
                <h2>30</h2>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card-stat">
                Dalam Pengiriman
                <h2>50</h2>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card-stat">
                Selesai
                <h2>40</h2>
            </div>
        </div>

    </div>

    <!-- GRAFIK -->
    <div class="row g-4">
        <div class="col-md-6">
            <div class="chart-card">
                <h5>Pelanggan Aktif Bulanan</h5>
                <canvas id="pelangganChart"></canvas>
            </div>
        </div>

        <div class="col-md-6">
            <div class="chart-card">
                <h5>Keluhan Bulanan</h5>
                <canvas id="keluhanChart"></canvas>
            </div>
        </div>
    </div>

</div>

<script>
new Chart(document.getElementById('pelangganChart'), {
    type: 'line',
    data: {
        labels: ['Jan','Feb','Mar','Apr','Mei','Jun'],
        datasets: [{
            label: 'Pelanggan Aktif',
            data: [50,60,70,80,70,90],
            borderColor: '#4e6cff',
            tension: 0.4
        }]
    }
});

new Chart(document.getElementById('keluhanChart'), {
    type: 'bar',
    data: {
        labels: ['Jan','Feb','Mar','Apr','Mei','Jun'],
        datasets: [{
            label: 'Keluhan',
            data: [5,8,3,6,4,2],
            backgroundColor: '#ff3b3b'
        }]
    }
});
</script>

</body>
</html>