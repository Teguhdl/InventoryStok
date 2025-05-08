@extends('main.layout.master')

@section('content')
<section class="section">
    <div class="section-header">
        <h1>Dashboard</h1>
    </div>
    <div class="row">
        {{-- Total Kas Masuk Harian --}}
        <div class="col-lg-3 col-md-6 col-sm-6 col-12">
            <div class="card card-statistic-1">
                <div class="card-icon bg-primary"><i class="far fa-arrow-alt-circle-down"></i></div>
                <div class="card-wrap">
                    <div class="card-header"><h4>Total Stok Masuk Hari Ini</h4></div>
                    <div class="card-body">
                        {{ number_format($totalStokMasukHarian, 0, ',', '.') }}
                    </div>
                </div>
            </div>
        </div>

        {{-- Total Kas Keluar Harian --}}
        <div class="col-lg-3 col-md-6 col-sm-6 col-12">
            <div class="card card-statistic-1">
                <div class="card-icon bg-danger"><i class="far fa-arrow-alt-circle-up"></i></div>
                <div class="card-wrap">
                    <div class="card-header"><h4>Total Stok Keluar Hari Ini</h4></div>
                    <div class="card-body">
                     {{ number_format($totalStokKeluarHarian, 0, ',', '.') }}
                    </div>
                </div>
            </div>
        </div>

        {{-- Total Kas Masuk Bulanan --}}
        <div class="col-lg-3 col-md-6 col-sm-6 col-12">
            <div class="card card-statistic-1">
                <div class="card-icon bg-warning"><i class="far fa-calendar-plus"></i></div>
                <div class="card-wrap">
                    <div class="card-header"><h4>Total Stok Masuk Bulan Ini</h4></div>
                    <div class="card-body">
                   {{ number_format($totalStokMasukBulanan, 0, ',', '.') }}
                    </div>
                </div>
            </div>
        </div>

        {{-- Total Kas Keluar Bulanan --}}
        <div class="col-lg-3 col-md-6 col-sm-6 col-12">
            <div class="card card-statistic-1">
                <div class="card-icon bg-success"><i class="far fa-calendar-minus"></i></div>
                <div class="card-wrap">
                    <div class="card-header"><h4>Total Stok Keluar Bulan Ini</h4></div>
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
                <div class="card-header"><h4>Grafik Stok Masuk (30 Hari Terakhir)</h4></div>
                <div class="card-body">
                    <canvas id="grafikMasuk"></canvas>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-header"><h4>Grafik Stok Keluar (30 Hari Terakhir)</h4></div>
                <div class="card-body">
                    <canvas id="grafikKeluar"></canvas>
                </div>
            </div>
        </div>
    </div>
</section>


<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Ubah ke hanya separator angka biasa (tanpa "Rp")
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
                borderColor: 'blue',
                backgroundColor: 'rgba(0, 123, 255, 0.2)',
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            scales: {
                y: {
                    ticks: {
                        // Tampilkan angka stok dengan pemisah ribuan saja
                        callback: formatAngka
                    },
                    beginAtZero: true // opsi supaya dimulai dari nol (lebih rapi)
                }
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
                borderColor: 'red',
                backgroundColor: 'rgba(220, 53, 69, 0.2)',
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            scales: {
                y: {
                    ticks: {
                        callback: formatAngka
                    },
                    beginAtZero: true
                }
            }
        }
    });
</script>


@endsection
