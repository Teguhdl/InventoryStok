<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Jurnal Umum</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            font-size: 11px;
            color: #333;
            padding: 20px;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 3px solid #FF8500;
            padding-bottom: 15px;
        }
        .header h2 {
            color: #FF8500;
            font-size: 18px;
            margin-bottom: 3px;
        }
        .header h3 {
            color: #333;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 5px;
        }
        .header .periode {
            color: #666;
            font-size: 11px;
        }
        .header .generated {
            font-size: 9px;
            color: #999;
            margin-top: 4px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th {
            background-color: #FF8500;
            color: #FFFFFF;
            font-weight: 600;
            padding: 8px 10px;
            text-align: left;
            font-size: 10.5px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        td {
            padding: 7px 10px;
            border-bottom: 1px solid #E8E8E8;
            font-size: 11px;
        }
        tr:nth-child(even) td {
            background-color: #FFF8F0;
        }
        tr:hover td {
            background-color: #FFF3E5;
        }

        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .font-bold { font-weight: 700; }

        .footer {
            margin-top: 20px;
            text-align: center;
            font-size: 9px;
            color: #999;
            border-top: 1px solid #E8E8E8;
            padding-top: 10px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>PT Adhikari Inovasi Indonesia</h2>
        <h3>Jurnal Umum</h3>
        <div class="periode">
            Periode: {{ \Carbon\Carbon::parse($tanggalAwal)->format('d M Y') }}
            s/d {{ \Carbon\Carbon::parse($tanggalAkhir)->format('d M Y') }}
        </div>
        <div class="generated">Dicetak: {{ $generatedAt }}</div>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 15%;" class="text-center">Tanggal</th>
                <th style="width: 45%;">Keterangan</th>
                <th style="width: 10%;" class="text-center">Ref.</th>
                <th style="width: 15%;" class="text-right">Debit</th>
                <th style="width: 15%;" class="text-right">Kredit</th>
            </tr>
        </thead>
        <tbody>
            @php
                $totalDebit = 0;
                $totalKredit = 0;
            @endphp

            @forelse ($jurnal as $row)
                @if ($row->posisi_d_c == 'Debit')
                    <tr>
                        <td class="text-center">{{ $row->tgl_jurnal }}</td>
                        <td>{{ $row->nama_akun }}</td>
                        <td class="text-center">{{ $row->kode_akun }}</td>
                        <td class="text-right">Rp {{ number_format($row->nominal, 0, ',', '.') }}</td>
                        <td class="text-right">-</td>
                    </tr>
                    @php $totalDebit += $row->nominal; @endphp
                @elseif ($row->posisi_d_c == 'Credit')
                    <tr>
                        <td class="text-center"></td>
                        <td style="padding-left: 30px;">{{ $row->nama_akun }}</td>
                        <td class="text-center">{{ $row->kode_akun }}</td>
                        <td class="text-right">-</td>
                        <td class="text-right">Rp {{ number_format($row->nominal, 0, ',', '.') }}</td>
                    </tr>
                    @php $totalKredit += $row->nominal; @endphp
                @endif
            @empty
                <tr>
                    <td colspan="5" class="text-center" style="padding: 20px; color: #999;">Tidak ada data jurnal umum.</td>
                </tr>
            @endforelse

            <tr style="font-weight: bold; background-color: #FFF3E5;">
                <td colspan="3" class="text-center" style="border-top: 2px solid #FF8500;">TOTAL</td>
                <td class="text-right" style="border-top: 2px solid #FF8500;">Rp {{ number_format($totalDebit, 0, ',', '.') }}</td>
                <td class="text-right" style="border-top: 2px solid #FF8500;">Rp {{ number_format($totalKredit, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>

    <div class="footer">
        &copy; {{ date('Y') }} PT Adhikari Inovasi Indonesia | Jurnal Umum | Dicetak otomatis oleh sistem
    </div>
</body>
</html>
