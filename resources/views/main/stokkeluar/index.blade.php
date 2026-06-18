@extends('main.layout.master')
@section('content')

<section class="section">
    <div class="section-header">
        <h1><i class="fas fa-arrow-up mr-2" style="color:#FF8500"></i>Pemakaian Bahan Baku</h1>
        <a href="{{ route('stok-keluar.create') }}" class="btn btn-primary ml-auto">
            <i class="fas fa-plus mr-1"></i> Tambah Pemakaian
        </a>
    </div>

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <form method="GET" action="{{ route('stok-keluar.index') }}" class="form-inline">
                <div class="form-group mr-2">
                    <label class="mr-2">Pilih Tanggal</label>
                    <input type="date" name="tanggal" class="form-control" value="{{ $filterTanggal }}">
                </div>
                <button type="submit" class="btn btn-primary"><i class="fas fa-filter mr-1"></i> Filter</button>
            </form>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover" id="stokKeluarTable">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Keterangan</th>
                            <th>Jenis</th>
                            <th>Jumlah Menu</th>
                            <th>Total Harga</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($stokKeluar as $i => $item)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td>{{ \Carbon\Carbon::parse($item->tanggal)->format('d M Y') }}</td>
                            <td>{{ $item->keterangan ?? '-' }}</td>
                            <td>
                                @if ($item->jenis_pemakaian === 'event')
                                    <span class="badge badge-event">
                                        <i class="fas fa-calendar-alt mr-1"></i>Event
                                    </span>
                                    @if ($item->event)
                                        <br><small class="text-muted">{{ $item->event->nama_event }}</small>
                                    @endif
                                @else
                                    <span class="badge badge-rutin">
                                        <i class="fas fa-sync-alt mr-1"></i>Rutin
                                    </span>
                                @endif
                            </td>
                            <td>{{ $item->jumlah_menu }} menu</td>
                            <td>Rp {{ number_format($item->total_harga, 0, ',', '.') }}</td>
                            <td>
                                <a href="{{ route('stok-keluar.show', $item->id_stok_keluar) }}" class="btn btn-sm btn-info">
                                    <i class="fas fa-eye"></i> Detail
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

@endsection
