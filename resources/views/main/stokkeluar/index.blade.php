@extends('main.layout.master')
@section('content')

<section class="section">
    <div class="section-header d-flex justify-content-between align-items-center w-100">
        <h1>Data Stok Keluar</h1>
        <a href="{{ route('stok-keluar.create') }}" class="btn btn-primary">+ Tambah Stok Keluar</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover mb-0">
                            <thead class="table-dark">
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Jumlah Menu</th>
                                    <th>Keterangan</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($stokKeluar as $stok)
                                    <tr>
                                        <td>{{ \Carbon\Carbon::parse($stok->tanggal)->format('d-m-Y') }}</td>
                                        <td>{{ $stok->detail->count() }}</td>
                                        <td>{{ $stok->keterangan ?? '-' }}</td>
                                        <td>
                                            <a href="{{ route('stok-keluar.show', $stok->id_stok_keluar) }}" class="btn btn-sm btn-info">
                                                Detail
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-muted">Belum ada data stok keluar.</td>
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
