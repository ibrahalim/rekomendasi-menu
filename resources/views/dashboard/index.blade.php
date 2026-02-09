@extends('layouts.app')

@section('content')

<div class="container">

    <h1>Dashboard Rekomendasi Menu</h1>
    <p class="subtitle">
        Periode Analisis:
        <strong>{{ $rekomendasi->bulan ?? '-' }}</strong>
    </p>

    @if($rekomendasi)

        <div class="grid">
           <div class="card rekomendasi success">
                <div class="card-title">Top Menu Daging</div>
                <div class="menu-name">
                    {{ $rekomendasi->menuTopDaging->nama_menu ?? '-' }}
                </div>
            </div>

            <div class="card rekomendasi success">
                <div class="card-title">Top Menu Jeroan</div>
                <div class="menu-name">
                    {{ $rekomendasi->menuTopJeroan->nama_menu ?? '-' }}
                </div>
            </div>

            <div class="card rekomendasi success">
                <div class="card-title">Menu Daging Kurang Laku</div>
                <div class="menu-name">
                    {{ $rekomendasi->menuBottomDaging->nama_menu ?? '-' }}
                </div>
            </div>

            <div class="card rekomendasi success">
                <div class="card-title">Menu Jeroan Kurang Laku</div>
                <div class="menu-name">
                    {{ $rekomendasi->menuBottomJeroan->nama_menu ?? '-' }}
                </div>
            </div>
        </div>

        <div class="chart-box">
            <h3>Grafik Penjualan per Menu</h3>
            <canvas id="salesChart"></canvas>
        </div>

    @else
        <p style="text-align:center; color:red;">
            Belum ada data rekomendasi bulan ini.
        </p>
    @endif

</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('salesChart');

    if (ctx) {
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: {!! json_encode($chartLabels ?? []) !!},
                datasets: [
                    {
                        label: 'Menu Daging',
                        data: {!! json_encode($chartDataDaging ?? []) !!},
                        backgroundColor: 'rgba(54, 162, 235, 0.7)'
                    },
                    {
                        label: 'Menu Jeroan',
                        data: {!! json_encode($chartDataJeroan ?? []) !!},
                        backgroundColor: 'rgba(255, 99, 132, 0.7)'
                    }
                ]
            },
            options: {
                responsive: true,
                scales: {
                    y: { beginAtZero: true }
                }
            }
        });
    }
</script>
@endpush
