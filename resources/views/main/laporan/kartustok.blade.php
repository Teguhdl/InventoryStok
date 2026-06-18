@extends('main.layout.master')
@section('content')

<section class="section">
    <div class="section-header">
        <h1><i class="fas fa-clipboard-list mr-2" style="color:#FF8500"></i>Daftar Stok Bahan Baku</h1>
    </div>

    <div class="card">
        <div class="card-body">
            <form method="GET" action="{{ route('laporan.kartu-stok') }}" class="mb-4">
                <div class="row align-items-end">
                    <div class="col-md-3">
                        <label>Dari Tanggal</label>
                        <input type="date" name="tanggal_awal" class="form-control" value="{{ $tanggalAwal }}">
                    </div>
                    <div class="col-md-3">
                        <label>Sampai Tanggal</label>
                        <input type="date" name="tanggal_akhir" class="form-control" value="{{ $tanggalAkhir }}">
                    </div>
                    <div class="col-md-6 d-flex align-items-end" style="gap:8px">
                        <button type="submit" class="btn btn-primary"><i class="fas fa-filter mr-1"></i> Filter</button>
                        <a href="{{ route('laporan.kartu-stok.pdf', ['tanggal_awal' => $tanggalAwal, 'tanggal_akhir' => $tanggalAkhir]) }}"
                           class="btn btn-danger" target="_blank">
                            <i class="fas fa-file-pdf mr-1"></i> Unduh PDF
                        </a>
                    </div>
                </div>
            </form>

            <h5 class="text-center mt-3">Kartu Stok Bahan Baku</h5>
            <h6 class="text-center text-muted mb-4">
                Periode: {{ \Carbon\Carbon::parse($tanggalAwal)->format('d M Y') }}
                s/d {{ \Carbon\Carbon::parse($tanggalAkhir)->format('d M Y') }}
            </h6>

            <div class="table-responsive">
                <table class="table table-hover table-bordered" id="kartuStokTable">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Bahan Baku</th>
                            <th>Satuan</th>
                            <th>Stok Awal</th>
                            <th>Masuk (In)</th>
                            <th>Keluar (Out)</th>
                            <th>Stok Akhir</th>
                            <th>Notifikasi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($data as $i => $item)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td>{{ $item['nama'] }}</td>
                            <td>{{ $item['tipe'] }}</td>
                            <td>{{ $item['awal'] }}</td>
                            <td class="text-success font-weight-bold">+{{ $item['masuk'] }}</td>
                            <td class="text-danger font-weight-bold">-{{ $item['keluar'] }}</td>
                            <td><strong>{{ $item['akhir'] }}</strong></td>
                            <td>
                                @if ($item['notif_rendah'])
                                    <span class="badge badge-danger"><i class="fas fa-exclamation-triangle mr-1"></i>Stok Rendah</span>
                                @else
                                    <span class="badge badge-success"><i class="fas fa-check mr-1"></i>Aman</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">Tidak ada data.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

@endsection