@extends('main.layout.master')

@section('content')
<section class="section">
    <div class="section-header">
        <h1><i class="fas fa-home mr-2" style="color:#FF8500"></i>Dashboard</h1>
    </div>
    <div class="row">
        {{-- Total Stok Masuk Harian --}}
        <div class="col-lg-3 col-md-6 col-sm-6 col-12">
            <div class="card card-statistic-1">
                <div class="card-icon bg-primary"><i class="far fa-arrow-alt-circle-down"></i></div>
                <div class="card-wrap">
                    <div class="card-header"><h4>Stok Masuk Hari Ini</h4></div>
                    <div class="card-body">
                        {{ number_format($totalStokMasukHarian, 0, ',', '.') }}
                    </div>
                </div>
            </div>
        </div>

        {{-- Total Stok Keluar Harian --}}
        <div class="col-lg-3 col-md-6 col-sm-6 col-12">
            <div class="card card-statistic-1">
                <div class="card-icon bg-danger"><i class="far fa-arrow-alt-circle-up"></i></div>
                <div class="card-wrap">
                    <div class="card-header"><h4>Stok Keluar Hari Ini</h4></div>
                    <div class="card-body">
                     {{ number_format($totalStokKeluarHarian, 0, ',', '.') }}
                    </div>
                </div>
            </div>
        </div>

        {{-- Total Stok Masuk Bulanan --}}
        <div class="col-lg-3 col-md-6 col-sm-6 col-12">
            <div class="card card-statistic-1">
                <div class="card-icon bg-warning"><i class="far fa-calendar-plus"></i></div>
                <div class="card-wrap">
                    <div class="card-header"><h4>Stok Masuk Bulan Ini</h4></div>
                    <div class="card-body">
                   {{ number_format($totalStokMasukBulanan, 0, ',', '.') }}
                    </div>
                </div>
            </div>
        </div>

        {{-- Total Stok Keluar Bulanan --}}
        <div class="col-lg-3 col-md-6 col-sm-6 col-12">
            <div class="card card-statistic-1">
                <div class="card-icon bg-success"><i class="far fa-calendar-minus"></i></div>
                <div class="card-wrap">
                    <div class="card-header"><h4>Stok Keluar Bulan Ini</h4></div>
                    <div class="card-body">
                     {{ number_format($totalStokKeluarBulanan, 0, ',', '.') }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Grafik --}}
    <div class="row mt-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header"><h4><i class="fas fa-chart-line mr-2" style="color:#FF8500"></i>Grafik Stok Masuk (30 Hari)</h4></div>
                <div class="card-body">
                    <canvas id="grafikMasuk"></canvas>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-header"><h4><i class="fas fa-chart-line mr-2" style="color:#FF4757"></i>Grafik Stok Keluar (30 Hari)</h4></div>
                <div class="card-body">
                    <canvas id="grafikKeluar"></canvas>
                </div>
            </div>
        </div>
    </div>
</section>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const formatAngka = value => value.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");

    const grafikMasuk = document.getElementById('grafikMasuk').getContext('2d');
    const grafikKeluar = document.getElementById('grafikKeluar').getContext('2d');

    const labelMasuk = @json($grafikStokMasuk->pluck('tanggal'));
    const dataMasuk = @json($grafikStokMasuk->pluck('total'));

    const labelKeluar = @json($grafikStokKeluar->pluck('tanggal'));
    const dataKeluar = @json($grafikStokKeluar->pluck('total'));

    new Chart(grafikMasuk, {
        type: 'line',
        data: {
            labels: labelMasuk,
            datasets: [{
                label: 'Stok Masuk',
                data: dataMasuk,
                borderColor: '#FF8500',
                backgroundColor: 'rgba(255, 133, 0, 0.12)',
                fill: true,
                tension: 0.4,
                borderWidth: 3,
                pointBackgroundColor: '#FF8500',
                pointBorderColor: '#FFFFFF',
                pointBorderWidth: 2,
                pointRadius: 4,
                pointHoverRadius: 6
            }]
        },
        options: {
            plugins: { legend: { display: false } },
            scales: {
                y: {
                    ticks: { callback: formatAngka },
                    beginAtZero: true,
                    grid: { color: 'rgba(0,0,0,0.04)' }
                },
                x: { grid: { display: false } }
            }
        }
    });

    new Chart(grafikKeluar, {
        type: 'line',
        data: {
            labels: labelKeluar,
            datasets: [{
                label: 'Stok Keluar',
                data: dataKeluar,
                borderColor: '#FF4757',
                backgroundColor: 'rgba(255, 71, 87, 0.12)',
                fill: true,
                tension: 0.4,
                borderWidth: 3,
                pointBackgroundColor: '#FF4757',
                pointBorderColor: '#FFFFFF',
                pointBorderWidth: 2,
                pointRadius: 4,
                pointHoverRadius: 6
            }]
        },
        options: {
            plugins: { legend: { display: false } },
            scales: {
                y: {
                    ticks: { callback: formatAngka },
                    beginAtZero: true,
                    grid: { color: 'rgba(0,0,0,0.04)' }
                },
                x: { grid: { display: false } }
            }
        }
    });
</script>

@endsection
