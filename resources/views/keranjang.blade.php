<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Keranjang - DroidBox</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #0b0b0b; color: #fff; font-family: 'Segoe UI', sans-serif; }
        .container { max-width: 900px; margin-top: 40px; }
        .cart-item { background: #111; border: 1px solid #222; padding: 12px; border-radius: 8px; }
        .qty-input { width: 64px; }
        .muted { color: #9aa; }
    </style>
</head>
<body>
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Keranjang Anda</h3>
        <a href="/" class="btn btn-outline-light">Kembali Belanja</a>
    </div>

    <!-- Buttons moved to bottom bar -->

    <div id="cart-list" class="mb-4">
        @if(empty($cart))
            <div class="alert alert-secondary">Keranjang kosong.</div>
        @endif

        @foreach($cart as $id => $item)
            <div class="cart-item mb-2 d-flex gap-3 align-items-center" data-id="{{ $id }}">
                <input type="checkbox" class="item-select">
                <div class="flex-grow-1">
                    <div class="fw-bold">{{ $item['name'] }}</div>
                    <div class="muted">Rp{{ number_format($item['price'], 0, ',', '.') }}</div>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <button class="btn btn-sm btn-outline-light btn-decrease">-</button>
                    <input type="number" class="form-control qty-input text-center" value="{{ $item['qty'] }}" min="1">
                    <button class="btn btn-sm btn-outline-light btn-increase">+</button>
                </div>
                <button class="btn btn-sm btn-danger btn-remove" title="Hapus"><i class="bi bi-trash"></i></button>
            </div>
        @endforeach
    </div>

    <div id="checkout-result" class="mt-3"></div>

    <!-- Fixed bottom bar: left = select all, right = checkout -->
    <div style="position: fixed; left: 0; right: 0; bottom: 0; background: rgba(10,10,10,0.9); border-top: 1px solid #222; padding: 10px 16px;">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <button id="select-all" class="btn btn-sm btn-secondary">Pilih Semua</button>
            </div>
            <div>
                <button id="checkout-btn" class="btn btn-sm btn-primary">Checkout</button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
const csrf = '{{ csrf_token() }}';

function formatCount(n){ return n>=100? '99+' : String(n); }

document.addEventListener('DOMContentLoaded', function(){
    const list = document.getElementById('cart-list');
    const selectAllBtn = document.getElementById('select-all');
    const checkoutBtn = document.getElementById('checkout-btn');

    selectAllBtn && selectAllBtn.addEventListener('click', function(){
        document.querySelectorAll('.item-select').forEach(cb => cb.checked = true);
    });

    // increase/decrease/qty change
    list && list.addEventListener('click', function(e){
        const row = e.target.closest('.cart-item');
        if(!row) return;
        const id = row.getAttribute('data-id');

        if(e.target.matches('.btn-increase')){
            const input = row.querySelector('.qty-input');
            input.value = parseInt(input.value || '0',10) + 1;
            updateQty(id, parseInt(input.value,10));
        }

        if(e.target.matches('.btn-decrease')){
            const input = row.querySelector('.qty-input');
            let val = parseInt(input.value || '0',10) - 1; if(val < 1) val = 1; input.value = val;
            updateQty(id, val);
        }

        if(e.target.closest('.btn-remove')){
            removeItem(id, row);
        }
    });

    // direct qty change
    document.querySelectorAll('.qty-input').forEach(function(input){
        input.addEventListener('change', function(){
            const row = input.closest('.cart-item');
            const id = row.getAttribute('data-id');
            let val = parseInt(input.value || '0', 10); if(val < 1) val = 1; input.value = val;
            updateQty(id, val);
        });
    });

    checkoutBtn && checkoutBtn.addEventListener('click', function(){
        const ids = Array.from(document.querySelectorAll('.item-select:checked')).map(cb => cb.closest('.cart-item').getAttribute('data-id'));
        if(ids.length === 0){ alert('Pilih minimal 1 produk untuk checkout'); return; }

        // build query string and navigate to checkout page (placeholder)
        const params = ids.map(i => 'ids[]=' + encodeURIComponent(i)).join('&');
        window.location.href = '/keranjang/checkout?' + params;
    });
});

function updateQty(id, qty){
    fetch('/keranjang/update', {method:'POST', headers:{'Content-Type':'application/json','X-CSRF-TOKEN': csrf}, body: JSON.stringify({id: id, qty: qty})})
    .then(r=>r.json()).then(data=>{
        // optionally update UI badge in header
        const badge = document.getElementById('cart-badge');
        if(badge){ if(data.count && data.count>0){ badge.classList.remove('d-none'); badge.textContent = formatCount(data.count); } else { badge.classList.add('d-none'); }}
    });
}

function removeItem(id, row){
    fetch('/keranjang/remove', {method:'POST', headers:{'Content-Type':'application/json','X-CSRF-TOKEN': csrf}, body: JSON.stringify({id: id})})
    .then(r=>r.json()).then(data=>{
        if(row) row.remove();
        const badge = document.getElementById('cart-badge');
        if(badge){ if(data.count && data.count>0){ badge.classList.remove('d-none'); badge.textContent = formatCount(data.count); } else { badge.classList.add('d-none'); }}
    });
}
</script>
</body>
</html>
