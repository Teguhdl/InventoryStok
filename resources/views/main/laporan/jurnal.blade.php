@extends('main.layout.master')
@section('content')

<section class="section">
    <div class="section-header">
        <h1><i class="fas fa-file-alt mr-2" style="color:#FF8500"></i>Jurnal Umum</h1>
    </div>

    <div class="card">
        <div class="card-body">

        <form method="GET" class="mb-4">
            <div class="row align-items-end">
                <div class="col-md-4">
                    <label>Dari Tanggal</label>
                    <input type="date" name="tanggal_awal" class="form-control" value="{{ request('tanggal_awal') }}">
                </div>
                <div class="col-md-4">
                    <label>Sampai Tanggal</label>
                    <input type="date" name="tanggal_akhir" class="form-control" value="{{ request('tanggal_akhir') }}">
                </div>
                <div class="col-md-4 d-flex align-items-end" style="gap:8px">
                    <button type="submit" class="btn btn-primary"><i class="fas fa-filter mr-1"></i> Filter</button>
                    <a href="{{ route('laporan.jurnal.pdf', ['tanggal_awal' => request('tanggal_awal', \Carbon\Carbon::now()->startOfMonth()->toDateString()), 'tanggal_akhir' => request('tanggal_akhir', \Carbon\Carbon::now()->endOfMonth()->toDateString())]) }}"
                       class="btn btn-danger" target="_blank">
                        <i class="fas fa-file-pdf mr-1"></i> Unduh PDF
                    </a>
                </div>
            </div>
        </form>

            <h4 class="text-center">PT Adhikari Inovasi Indonesia</h4>
            <h5 class="text-center">Jurnal Umum</h5>
            <h6 class="text-center text-muted mb-4">
                Periode: {{ \Carbon\Carbon::parse(request('tanggal_awal', now()->startOfMonth()))->format('d M Y') }}
                s/d {{ \Carbon\Carbon::parse(request('tanggal_akhir', now()->endOfMonth()))->format('d M Y') }}
            </h6>

            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Keterangan</th>
                            <th>Ref.</th>
                            <th class="text-right">Debit</th>
                            <th class="text-right">Kredit</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $totalDebit = 0;
                            $totalKredit = 0;
                        @endphp

                        @foreach ($jurnal as $row)
                            @if ($row->posisi_d_c == 'Debit')
                                <tr>
                                    <td class="text-center">{{ $row->tgl_jurnal }}</td>
                                    <td>{{ $row->nama_akun }}</td>
                                    <td class="text-center">{{ $row->kode_akun }}</td>
                                    <td class="text-right">Rp {{ number_format($row->nominal, 0, ',', '.') }}</td>
                                    <td></td>
                                </tr>
                                @php $totalDebit += $row->nominal; @endphp
                            @elseif ($row->posisi_d_c == 'Credit')
                                <tr>
                                    <td></td>
                                    <td class="text-center">{{ $row->nama_akun }}</td>
                                    <td class="text-center">{{ $row->kode_akun }}</td>
                                    <td></td>
                                    <td class="text-right">Rp {{ number_format($row->nominal, 0, ',', '.') }}</td>
                                </tr>
                                @php $totalKredit += $row->nominal; @endphp
                            @endif
                        @endforeach

                        <tr style="font-weight: bold;">
                            <td colspan="3" class="text-center" style="background:var(--awh-primary-lighter)">TOTAL</td>
                            <td class="text-right" style="background:var(--awh-primary-lighter)">Rp {{ number_format($totalDebit, 0, ',', '.') }}</td>
                            <td class="text-right" style="background:var(--awh-primary-lighter)">Rp {{ number_format($totalKredit, 0, ',', '.') }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</section>
@endsection
