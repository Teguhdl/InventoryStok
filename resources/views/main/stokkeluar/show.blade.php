@extends('main.layout.master')
@section('content')

<section class="section">
    <div class="section-header">
        <h1><i class="fas fa-receipt mr-2" style="color:#FF8500"></i>Detail Pemakaian Bahan Baku</h1>
        <a href="{{ route('stok-keluar.index') }}" class="btn btn-secondary ml-auto">← Kembali</a>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-6">
                    <table class="table table-borderless mb-0">
                        <tr><td style="width:140px" class="font-weight-bold text-muted">Tanggal</td><td>{{ \Carbon\Carbon::parse($stok->tanggal)->format('d M Y') }}</td></tr>
                        <tr><td class="font-weight-bold text-muted">Keterangan</td><td>{{ $stok->keterangan ?? '-' }}</td></tr>
                    </table>
                </div>
                <div class="col-md-6">
                    <table class="table table-borderless mb-0">
                        <tr>
                            <td style="width:140px" class="font-weight-bold text-muted">Jenis</td>
                            <td>
                                @if ($stok->jenis_pemakaian === 'event')
                                    <span class="badge badge-event"><i class="fas fa-calendar-alt mr-1"></i>Event</span>
                                    @if ($stok->event)
                                        — {{ $stok->event->nama_event }}
                                    @endif
                                @else
                                    <span class="badge badge-rutin"><i class="fas fa-sync-alt mr-1"></i>Rutin</span>
                                @endif
                            </td>
                        </tr>
                    </table>
                </div>
            </div>

            <div class="table-responsive mt-4">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Menu</th>
                            <th>Jumlah Keluar</th>
                            <th>Bahan Baku</th>
                            <th>Qty per Porsi</th>
                            <th>Total Digunakan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($stok->detail as $index => $detail)
                            @foreach ($detail->menu->bahanBaku as $i => $bahan)
                                <tr>
                                    @if ($i === 0)
                                        <td rowspan="{{ $detail->menu->bahanBaku->count() }}">{{ $index + 1 }}</td>
                                        <td rowspan="{{ $detail->menu->bahanBaku->count() }}">{{ $detail->menu->nama_menu }}</td>
                                        <td rowspan="{{ $detail->menu->bahanBaku->count() }}">{{ $detail->jumlah_keluar }}</td>
                                    @endif
                                    <td>{{ $bahan->nama_bahan_baku }}</td>
                                    <td>{{ $bahan->pivot->kuantitas_bahan_baku }}  {{ $bahan->tipe_bahan_baku }}</td>
                                    <td>{{ $detail->jumlah_keluar * $bahan->pivot->kuantitas_bahan_baku }}  {{ $bahan->tipe_bahan_baku }}</td>
                                </tr>
                            @endforeach
                        @endforeach
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</section>

@endsection
