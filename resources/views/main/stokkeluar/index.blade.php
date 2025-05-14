@extends('main.layout.master')
@section('content')

<section class="section">
    <div class="section-header d-flex justify-content-between align-items-center w-100">
        <h1>Data Pemakaian bahan baku</h1>
        <a href="{{ route('stok-keluar.create') }}" class="btn btn-primary">+ Tambah Pemakaian bahan baku</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="stokKeluarTable" class="table table-striped table-hover mb-0">
                            <thead class="table">
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Keterangan</th>
                                    <th>Jumlah Menu</th>
                                    <th>Total Harga</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($stokKeluar as $stok)
                                    <tr>
                                        <td>{{ \Carbon\Carbon::parse($stok->tanggal)->format('d-m-Y') }}</td>
                                        <td>{{ $stok->keterangan ?? '-' }}</td>
                                        <td>{{ $stok->jumlah_keluar }}</td>
                                        <td> Rp {{ number_format($stok->total_harga , 0, ',', '.') }}</td>
                                        <td>
                                            <a href="{{ route('stok-keluar.show', $stok->id_stok_keluar) }}" class="btn btn-sm btn-info">
                                                Detail
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted">Belum ada data Pemakaian Bahan Baku.</td>
                                    </tr>
                                    @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
