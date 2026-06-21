<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Kartu Stok Bahan Baku</title>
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
        .text-success { color: #2ED573; }
        .text-danger { color: #FF4757; }
        .font-bold { font-weight: 700; }

        .badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 4px;
            font-size: 9px;
            font-weight: 600;
            color: #FFFFFF;
        }
        .badge-danger { background-color: #FF4757; }
        .badge-success { background-color: #2ED573; }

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
        <h2>KKOMI - Pencatatan Stok</h2>
        <h3>Kartu Stok Bahan Baku</h3>
        <div class="periode">
            Periode: {{ \Carbon\Carbon::parse($tanggalAwal)->format('d M Y') }}
            s/d {{ \Carbon\Carbon::parse($tanggalAkhir)->format('d M Y') }}
        </div>
        <div class="generated">Dicetak: {{ $generatedAt }}</div>
    </div>

    @foreach ($laporanPerTanggal as $tgl => $dataTanggal)
    <h3 style="margin-top: 20px; font-size: 13px; color: #FF8500; border-bottom: 2px solid #E8E8E8; padding-bottom: 5px;">
        Pergerakan Stok: {{ \Carbon\Carbon::parse($tgl)->format('d F Y') }}
    </h3>
    <table>
        <thead>
            <tr>
                <th style="width:30px" class="text-center">No</th>
                <th>Nama Bahan Baku</th>
                <th class="text-center">Satuan</th>
                <th class="text-right">Stok Awal</th>
                <th class="text-right">Masuk</th>
                <th class="text-right">Keluar</th>
                <th class="text-right">Stok Akhir</th>
            </tr>
        </thead>
        <tbody>
            @php $no = 1; @endphp
            @foreach ($dataTanggal as $i => $item)
            @if($item['masuk'] > 0 || $item['keluar'] > 0)
            <tr>
                <td class="text-center">{{ $no++ }}</td>
                <td>{{ $item['nama'] }}</td>
                <td class="text-center">{{ $item['tipe'] }}</td>
                <td class="text-right">{{ $item['awal'] }}</td>
                <td class="text-right text-success font-bold">+{{ $item['masuk'] }}</td>
                <td class="text-right text-danger font-bold">-{{ $item['keluar'] }}</td>
                <td class="text-right font-bold">{{ $item['akhir'] }}</td>
            </tr>
            @endif
            @endforeach
        </tbody>
    </table>
    @endforeach

    <h3 style="margin-top: 30px; font-size: 14px; color: #333; background: #FFF8F0; padding: 10px; border-left: 4px solid #FF8500;">
        TOTAL AKUMULASI ({{ \Carbon\Carbon::parse($tanggalAwal)->format('d M Y') }} s/d {{ \Carbon\Carbon::parse($tanggalAkhir)->format('d M Y') }})
    </h3>
    <table>
        <thead>
            <tr>
                <th style="width:30px" class="text-center">No</th>
                <th>Nama Bahan Baku</th>
                <th class="text-center">Satuan</th>
                <th class="text-right">Stok Awal</th>
                <th class="text-right">Masuk</th>
                <th class="text-right">Keluar</th>
                <th class="text-right">Stok Akhir</th>
                <th class="text-center">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($dataTotal as $i => $item)
            <tr>
                <td class="text-center">{{ $i + 1 }}</td>
                <td>{{ $item['nama'] }}</td>
                <td class="text-center">{{ $item['tipe'] }}</td>
                <td class="text-right">{{ $item['awal'] }}</td>
                <td class="text-right text-success font-bold">+{{ $item['masuk'] }}</td>
                <td class="text-right text-danger font-bold">-{{ $item['keluar'] }}</td>
                <td class="text-right font-bold">{{ $item['akhir'] }}</td>
                <td class="text-center">
                    @if ($item['notif_rendah'])
                        <span class="badge badge-danger">Stok Rendah</span>
                    @else
                        <span class="badge badge-success">Aman</span>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8" class="text-center" style="padding:20px;color:#999">Tidak ada data bahan baku.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        &copy; {{ date('Y') }} KKOMI - Pencatatan Stok Bahan Baku | Dicetak otomatis oleh sistem
    </div>
</body>
</html>
