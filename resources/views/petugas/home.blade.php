@extends('petugas.dashboard')

@section('content')
<h3 class="mb-4">Dashboard Petugas</h3>

<div class="row g-4 mb-4">
    <div class="col-md-6">
        <div class="card-stat">
            Pelanggan Aktif
            <h2>80</h2>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card-stat">
            Total Pesanan
            <h2>120</h2>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card-stat">Diproses<h2>30</h2></div>
    </div>

    <div class="col-md-4">
        <div class="card-stat">Dalam Pengiriman<h2>50</h2></div>
    </div>

    <div class="col-md-4">
        <div class="card-stat">Selesai<h2>40</h2></div>
    </div>
</div>


<script>
const labels = {!! json_encode($labels ?? ['Jan','Feb','Mar','Apr','Mei','Jun']) !!};
const pelangganData = {!! json_encode($pelanggan ?? [0,0,0,0,0,0]) !!};
const keluhanData = {!! json_encode($keluhan ?? [0,0,0,0,0,0]) !!};

new Chart(document.getElementById('chart1'), {
    type: 'line',
    data: {
        labels: labels,
        datasets: [{
            label: 'Pelanggan Baru',
            data: pelangganData,
            borderColor: 'rgba(54,162,235,1)',
            backgroundColor: 'rgba(54,162,235,0.2)',
            tension: 0.3
        }]
    },
    options: {
        responsive: true,
        scales: {
            y: {
                beginAtZero: true,
                ticks: { stepSize: 10 }
            }
        }
    }
});

new Chart(document.getElementById('chart2'), {
    type: 'bar',
    data: {
        labels: labels,
        datasets: [{
            label: 'Keluhan',
            data: keluhanData,
            backgroundColor: 'rgba(255,99,132,0.6)'
        }]
    },
    options: {
        responsive: true,
        scales: {
            y: {
                beginAtZero: true,
                ticks: { stepSize: 10 }
            }
        }
    }
});
</script>
@endsection