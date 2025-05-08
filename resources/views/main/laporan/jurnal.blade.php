@extends('main.layout.master')
@section('content')

<section class="section">
    <div class="section-header">
        <h1>Jurnal Umum</h1>
    </div>

    <div class="card">
        <div class="card-body table-responsive">

        <form method="GET" class="mb-4">
            <div class="row">
                <div class="col-md-4">
                    <label>Dari Tanggal</label>
                    <input type="date" name="tanggal_awal" class="form-control" value="{{ request('tanggal_awal') }}">
                </div>
                <div class="col-md-4">
                    <label>Sampai Tanggal</label>
                    <input type="date" name="tanggal_akhir" class="form-control" value="{{ request('tanggal_akhir') }}">
                </div>
                <div class="col-md-4 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary">Filter</button>
                </div>
            </div>
        </form>

            <h4 class="text-center">PT Adhikari Inovasi Indonesia</h4>
            <h5 class="text-center">Jurnal Umum</h5>
            <h6 class="text-center">
                Periode: {{ \Carbon\Carbon::parse(request('tanggal_awal', now()->startOfMonth()))->format('d M Y') }}
                s/d {{ \Carbon\Carbon::parse(request('tanggal_akhir', now()->endOfMonth()))->format('d M Y') }}
            </h6>

            <table class="table table-bordered" style="border-collapse: collapse; width: 100%; text-align: left;">
                <thead style="background-color: #cfe2ff;">
                    <tr>
                        <th style="padding: 8px;">Tanggal</th>
                        <th style="padding: 8px;">Keterangan</th>
                        <th style="padding: 8px;">Ref.</th>
                        <th style="padding: 8px; text-align: right;">Debit</th>
                        <th style="padding: 8px; text-align: right;">Kredit</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $totalDebit = 0;
                        $totalKredit = 0;
                    @endphp

                    @foreach ($jurnal as $row)
                        @if ($row->posisi_d_c == 'Debit')
                            <tr >
                                <td align="center">{{ $row->tgl_jurnal }}</td>
                                <td>{{ $row->nama_akun }}</td>
                                <td align="center">{{ $row->kode_akun }}</td>
                                <td align="right">Rp {{ number_format($row->nominal, 0, ',', '.') }}</td>
                                <td></td>
                            </tr>
                            @php $totalDebit += $row->nominal; @endphp
                        @elseif ($row->posisi_d_c == 'Credit')
                            <tr>
                                <td></td>
                                <td align="center">{{ $row->nama_akun }}</td>
                                <td align="center">{{ $row->kode_akun }}</td>
                                <td></td>
                                <td align="right">Rp {{ number_format($row->nominal, 0, ',', '.') }}</td>
                            </tr>
                            @php $totalKredit += $row->nominal; @endphp
                        @endif
                    @endforeach

                    <tr style="background-color: #cfe2ff; font-weight: bold;">
                        <td colspan="3" style="padding: 8px; text-align: center;">TOTAL</td>
                        <td style="padding: 8px; text-align: right;">Rp {{ number_format($totalDebit, 0, ',', '.') }}</td>
                        <td style="padding: 8px; text-align: right;">Rp {{ number_format($totalKredit, 0, ',', '.') }}</td>
                    </tr>
                </tbody>
            </table>

        </div>
    </div>
</section>
@endsection
