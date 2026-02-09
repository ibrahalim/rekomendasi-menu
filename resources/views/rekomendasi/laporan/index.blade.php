@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Laporan Rekomendasi</h1>

    <div class="row mb-3">
        <div class="col-md-4">
            <div class="card text-white bg-primary mb-3">
                <div class="card-body">
                    <h5 class="card-title">Total Rekomendasi</h5>
                    <p class="card-text">{{ $totalRekomendasi }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-white bg-success mb-3">
                <div class="card-body">
                    <h5 class="card-title">Menu Terpopuler</h5>
                    <p class="card-text">{{ $menuTerpopuler }}</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Grafik (misal pake Chart.js) --}}
    <canvas id="chartRekomendasi" height="100"></canvas>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('chartRekomendasi').getContext('2d');
    const chart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: @json($labels),
            datasets: [{
                label: 'Jumlah Rekomendasi',
                data: @json($chartData),

            }]
        },
        options: {
            responsive: true,
            scales: { y: { beginAtZero: true } }
        }
    });
</script>
@endsection
