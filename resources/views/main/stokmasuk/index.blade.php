@extends('main.layout.master')
@section('content')

<section class="section">
    <div class="section-header d-flex justify-content-between align-items-center w-100">
        <h1>Data Stok Masuk</h1>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="d-flex justify-content-end mt-3 mr-4">
                    <a href="{{ route('stok-masuk.create') }}" class="btn btn-primary">+ Tambah Stok Masuk</a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover mb-0">
                            <thead >
                                <tr>
                                    <th scope="col">Tanggal</th>
                                    <th scope="col">Bahan Baku</th>
                                    <th scope="col">Tipe</th>
                                    <th scope="col">Jumlah Masuk</th>
                                    <th scope="col">Pemasok</th>
                                    <th scope="col">Keterangan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($stokMasuk as $item)
                                    <tr>
                                        <td>{{ \Carbon\Carbon::parse($item->tanggal)->format('d-m-Y') }}</td>
                                        <td>{{ $item->bahanBaku->nama_bahan_baku }}</td>
                                        <td class="text-capitalize">{{ strtolower($item->bahanBaku->tipe_bahan_baku) }}</td>
                                        <td>{{ $item->jumlah_masuk }}</td>
                                        <td>{{ $item->pemasok->nama_pemasok ?? '-' }}</td>
                                        <td>{{ $item->keterangan ?? '-' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-muted">Belum ada data stok masuk.</td>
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
