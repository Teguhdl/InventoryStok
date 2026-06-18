@extends('main.layout.master')
@section('content')

<section class="section">
    <div class="section-header">
        <h1><i class="fas fa-calendar-check mr-2" style="color:#FF8500"></i>Detail Event</h1>
        <a href="{{ route('event.index') }}" class="btn btn-secondary ml-auto">← Kembali</a>
    </div>

    {{-- Info Event --}}
    <div class="card">
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <table class="table table-borderless mb-0">
                        <tr><td style="width:160px" class="font-weight-bold text-muted">Nama Event</td><td>{{ $event->nama_event }}</td></tr>
                        <tr><td class="font-weight-bold text-muted">Tanggal</td><td>{{ \Carbon\Carbon::parse($event->tanggal_event)->format('d M Y') }}</td></tr>
                        <tr><td class="font-weight-bold text-muted">Tempat</td><td>{{ $event->tempat_event }}</td></tr>
                        <tr><td class="font-weight-bold text-muted">Keterangan</td><td>{{ $event->keterangan ?? '-' }}</td></tr>
                    </table>
                </div>
                <div class="col-md-6 d-flex flex-column align-items-center justify-content-center">
                    <div class="text-center mb-3">
                        <span style="font-size:42px;font-weight:800;color:{{ $event->isTargetTercapai() ? '#2ED573' : '#FF8500' }}">
                            {{ $event->persentaseCapaian() }}%
                        </span>
                        <br>
                        @if ($event->isTargetTercapai())
                            <span class="badge badge-success px-3 py-2" style="font-size:14px"><i class="fas fa-trophy mr-1"></i> Target Tercapai!</span>
                        @else
                            <span class="badge badge-warning px-3 py-2" style="font-size:14px"><i class="fas fa-hourglass-half mr-1"></i> Belum Tercapai</span>
                        @endif
                    </div>
                    <div class="event-progress-bar" style="width:200px;height:12px">
                        <div class="fill" style="width:{{ $event->persentaseCapaian() }}%;background:{{ $event->isTargetTercapai() ? 'linear-gradient(135deg,#2ED573,#26B960)' : '' }}"></div>
                    </div>
                    <span class="badge mt-2 {{ $event->status === 'aktif' ? 'badge-primary' : 'badge-secondary' }}">
                        {{ ucfirst($event->status) }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    {{-- Target Menu --}}
    <div class="card">
        <div class="card-header">
            <h4><i class="fas fa-bullseye mr-2" style="color:#FF8500"></i>Target Menu Penjualan</h4>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Menu</th>
                            <th>Harga</th>
                            <th>Target</th>
                            <th>Realisasi</th>
                            <th>Sisa</th>
                            <th>Capaian</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($event->targets as $i => $t)
                        @php
                            $persen = $t->target_qty > 0 ? min(100, round(($t->realisasi_qty / $t->target_qty) * 100, 1)) : 0;
                            $sisa = max(0, $t->target_qty - $t->realisasi_qty);
                        @endphp
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td><strong>{{ $t->menu->nama_menu ?? '-' }}</strong></td>
                            <td>Rp {{ number_format($t->menu->harga_menu ?? 0, 0, ',', '.') }}</td>
                            <td>{{ $t->target_qty }}</td>
                            <td>{{ $t->realisasi_qty }}</td>
                            <td>{{ $sisa }}</td>
                            <td>
                                <div class="event-progress-bar" style="width:80px">
                                    <div class="fill" style="width:{{ $persen }}%;background:{{ $persen >= 100 ? 'linear-gradient(135deg,#2ED573,#26B960)' : '' }}"></div>
                                </div>
                                <small>{{ $persen }}%</small>
                            </td>
                            <td>
                                @if ($t->realisasi_qty >= $t->target_qty)
                                    <span class="badge badge-success">Tercapai</span>
                                @else
                                    <span class="badge badge-warning">Belum</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Riwayat Pemakaian --}}
    @if ($event->stokKeluar->count() > 0)
    <div class="card">
        <div class="card-header">
            <h4><i class="fas fa-history mr-2" style="color:#FF8500"></i>Riwayat Pemakaian Bahan Baku (Event)</h4>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr><th>Tanggal</th><th>Keterangan</th><th>Menu</th><th>Jumlah</th></tr>
                    </thead>
                    <tbody>
                        @foreach ($event->stokKeluar as $sk)
                            @foreach ($sk->detail as $d)
                            <tr>
                                <td>{{ \Carbon\Carbon::parse($sk->tanggal)->format('d M Y') }}</td>
                                <td>{{ $sk->keterangan ?? '-' }}</td>
                                <td>{{ $d->menu->nama_menu ?? '-' }}</td>
                                <td>{{ $d->jumlah_keluar }}</td>
                            </tr>
                            @endforeach
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endif
</section>

@endsection
