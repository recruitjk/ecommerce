<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>DroidBox - Dashboard</title>

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
</head>
<body>

<!-- HEADER -->
<header class="header-night">
    <div class="header-left">
        <img src="{{ asset('images/logo.png') }}" class="logo">
        <span class="brand">DroidBox</span>
    </div>

    <div class="search-box">
        <i class="bi bi-search"></i>
        <input type="text" placeholder="Search">
    </div>

    <div class="header-right d-flex align-items-center gap-3">
        <div class="d-flex align-items-center gap-2">
            <a href="/" class="btn btn-outline-light btn-sm rounded-circle" title="Home">
                <i class="bi bi-house-fill"></i>
            </a>

            <a href="/keranjang" class="btn btn-outline-light btn-sm rounded-circle position-relative" title="Keranjang">
                <i class="bi bi-bag-fill"></i>
                <span id="cart-badge" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger d-none"></span>
            </a>

            <a href="/pesanan/riwayat" class="btn btn-outline-light btn-sm rounded-circle" title="Riwayat Pesanan">
                <i class="bi bi-clock-history"></i>
            </a>
        </div>

        <div class="dropdown">
            <button class="btn btn-outline-light d-flex align-items-center gap-2" id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="bi bi-person-circle" style="font-size: 1.25rem;"></i>
                <span class="d-none d-md-inline">{{ auth()->user()->name ?? 'Tamu' }}</span>
            </button>
            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                <li class="dropdown-item-text">Signed in as <strong>{{ auth()->user()->name ?? 'Tamu' }}</strong></li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <form action="/logout" method="POST" class="m-0">
                        @csrf
                        <button type="submit" class="dropdown-item">Logout</button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</header>

<!-- HERO -->
<section class="hero">
    <div class="hero-text">
        <h1>REDMAGIC 11 Pro</h1>
        <p>Ignite the Next-Gen</p>
        <p class="price">Starting at <strong>$699.00</strong></p>

        <div class="hero-btn">
            <button class="btn-buy">BUY NOW</button>
            <button class="btn-outline">LEARN MORE</button>
        </div>
    </div>

    <div class="hero-img">
        <img src="{{ asset('images/product-main.png') }}">
    </div>
</section>

<!-- PRODUCTS -->
<section class="products">
    <div class="product-card">
        <img src="{{ asset('images/p1.png') }}">
        <h4>Redmagic 11 Pro+</h4>
        <p class="price">Rp25.499.000</p>
        <button class="btn btn-primary btn-sm add-to-cart" data-id="p1" data-name="Redmagic 11 Pro+" data-price="25499000">Tambahkan keranjang</button>
    </div>

    <div class="product-card">
        <img src="{{ asset('images/p2.png') }}">
        <h4>Redmagic 9 Pro</h4>
        <p class="price">Rp13.999.000</p>
        <button class="btn btn-primary btn-sm add-to-cart" data-id="p2" data-name="Redmagic 9 Pro" data-price="13999000">Tambahkan keranjang</button>
    </div>

    <div class="product-card">
        <img src="{{ asset('images/p3.png') }}">
        <h4>Redmagic 8S Pro</h4>
        <p class="price">Rp6.999.000</p>
        <button class="btn btn-primary btn-sm add-to-cart" data-id="p3" data-name="Redmagic 8S Pro" data-price="6999000">Tambahkan keranjang</button>
    </div>

    <div class="product-card">
        <img src="{{ asset('images/p4.png') }}">
        <h4>Redmagic 10 Air</h4>
        <p class="price">Rp11.099.000</p>
        <button class="btn btn-primary btn-sm add-to-cart" data-id="p4" data-name="Redmagic 10 Air" data-price="11099000">Tambahkan keranjang</button>
    </div>
</section>

<!-- Bootstrap JS + Cart logic -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const badge = document.getElementById('cart-badge');
    const csrf = '{{ csrf_token() }}';

    function setBadge(count){
        if(!badge) return;
        if(!count || count <= 0){ badge.classList.add('d-none'); badge.textContent = ''; }
        else { badge.classList.remove('d-none'); badge.textContent = count >= 100 ? '99+' : String(count); }
    }

    // initialize badge by fetching cart count from session via a lightweight request
    fetch('/keranjang', { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
        .then(r => r.text())
        .then(html => {
            // server-rendered page contains cart items; we don't parse here, instead request API via a small call
        }).catch(()=>{});

    // Add-to-cart via AJAX
    document.querySelectorAll('.add-to-cart').forEach(function(btn) {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const id = btn.getAttribute('data-id');
            const name = btn.getAttribute('data-name');
            const price = parseFloat(btn.getAttribute('data-price')) || 0;

            fetch('/keranjang/add', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf },
                body: JSON.stringify({ id: id, name: name, price: price })
            }).then(r => r.json()).then(data => {
                if(data && data.count !== undefined){
                    setBadge(data.count);
                }
                // Quick visual feedback
                btn.classList.add('btn-success');
                setTimeout(function() { btn.classList.remove('btn-success'); }, 350);
            }).catch(()=>{
                // fallback: simple animation
                btn.classList.add('btn-success');
                setTimeout(function() { btn.classList.remove('btn-success'); }, 350);
            });
        });
    });
});
</script>

</body>
</html>