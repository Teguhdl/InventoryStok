@extends('main.layout.master')
@section('content')

<section class="section">
    <div class="section-header">
        <h1>Daftar Stok bahan baku</h1>
    </div>

    <div class="card">
        <div class="card-body table-responsive">

            <form method="GET" action="{{ route('laporan.kartu-stok') }}" class="mb-4">
                <div class="row g-2 align-items-end">
                    <div class="col-md-4">
                        <label for="tanggal" class="form-label">Pilih Tanggal</label>
                        <input type="date" name="tanggal" id="tanggal" class="form-control" value="{{ request('tanggal') }}">
                    </div>
                    <div class="col-auto">
                        <button type="submit" class="btn btn-primary">Tampilkan</button>
                    </div>
                </div>
            </form>


            @if ($data)
            <h5 class="text-center mt-4">Daftar Stok bahan baku</h5>
            <h6 class="text-center">Tanggal: {{ \Carbon\Carbon::parse($tanggal)->format('d/m/Y') }}</h6>

            <table class="table table-bordered mt-4">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Nama Produk</th>
                        <th>Satuan</th>
                        <!-- <th>Awal</th> -->
                        <th>In</th>
                        <th>Out</th>
                        <th>Akhir</th>
                        <th>Notifikasi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($data as $item)
                    <tr>
                        <td>{{ \Carbon\Carbon::parse($item['tanggal'])->format('d/m/Y') }}</td>
                        <td>{{ $item['nama'] }}</td>
                        <td>{{ $item['tipe'] }}</td>
                        <!-- <td>{{ $item['awal'] }}</td> -->
                        <td>{{ $item['masuk'] }}</td>
                        <td>{{ $item['keluar'] }}</td>
                        <td>{{ $item['akhir'] }}</td>
                        <td>
                            @if ($item['notif_rendah'])
                                <span class="badge bg-danger" style="color: white;">
                                    Stok Rendah (Min: {{ $item['threshold'] }} {{ $item['tipe'] }})
                                </span>
                            @else
                                <span class="badge bg-success"  style="color: white;">Aman</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @elseif(request()->filled('tanggal'))
            <div class="alert alert-warning">Tidak ada data stok pada tanggal tersebut.</div>
            @endif

        </div>

    </div>
    </div>
</section>
@endsection