@extends('main.layout.master')
@section('content')

<section class="section">
    <div class="section-header d-flex justify-content-between align-items-center w-100">
        <h1>Data Pembelian</h1>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <form method="GET" action="{{ route('stok-masuk.index') }}" class="form-inline">
                        <div class="form-group mr-2">
                            <label class="mr-2">Pilih Tanggal</label>
                            <input type="date" name="tanggal" class="form-control" value="{{ $filterTanggal }}">
                        </div>
                        <button type="submit" class="btn btn-primary"><i class="fas fa-filter mr-1"></i> Filter</button>
                    </form>
                    <a href="{{ route('stok-masuk.create') }}" class="btn btn-primary ml-auto"><i class="fas fa-plus mr-1"></i> Tambah Pembelian</a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="stokMasukTable" class="table table-striped table-hover mb-0">
                            <thead >
                                <tr>
                                    <th scope="col">Tanggal</th>
                                    <th scope="col">Bahan Baku</th>
                                    <th scope="col">Jumlah Masuk</th>
                                    <th scope="col">Tipe</th>
                                    <th scope="col">Keterangan</th>
                                    <th scope="col">Harga</th>
                                    <th scope="col">Pemasok</th>

                                </tr>
                            </thead>
                            <tbody>
                                @forelse($stokMasuk as $item)
                                    <tr>
                                        <td>{{ \Carbon\Carbon::parse($item->tanggal)->format('d-m-Y') }}</td>
                                        <td>{{ $item->bahanBaku->nama_bahan_baku }}</td>
                                        <td>{{ $item->jumlah_masuk }}</td>
                                        <td class="text-capitalize">{{ strtolower($item->bahanBaku->tipe_bahan_baku) }}</td>
                                        <td>{{ $item->keterangan ?? '-' }}</td>
                                        <td>Rp {{ number_format($item->harga , 0, ',', '.') }}</td>
                                        <td>{{ $item->pemasok->nama_pemasok ?? '-' }}</td>

                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center text-muted">Belum ada data Pembelian.</td>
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
