<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\JurnalModel;
use Carbon\Carbon;
use App\Models\StokMasukModel;
use App\Models\StokKeluarDetailModel;
use App\Models\BahanBakuModel;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    public function jurnal(Request $request)
    {
        $tanggalAwal = $request->tanggal_awal;
        $tanggalAkhir = $request->tanggal_akhir;

        if (!$tanggalAwal || !$tanggalAkhir) {
            $tanggalAwal = Carbon::now()->startOfMonth()->toDateString();
            $tanggalAkhir = Carbon::now()->endOfMonth()->toDateString();
        }

        $query = JurnalModel::query();
        if ($tanggalAwal && $tanggalAkhir) {
            $query->whereBetween('tgl_jurnal', [$tanggalAwal, $tanggalAkhir]);
        }
        $jurnal = $query->orderBy('tgl_jurnal', 'asc')->get();

        return view('main.laporan.jurnal', compact('jurnal'));
    }

    public function jurnalPdf(Request $request)
    {
        $tanggalAwal = $request->tanggal_awal;
        $tanggalAkhir = $request->tanggal_akhir;

        if (!$tanggalAwal || !$tanggalAkhir) {
            $tanggalAwal = Carbon::now()->startOfMonth()->toDateString();
            $tanggalAkhir = Carbon::now()->endOfMonth()->toDateString();
        }

        $query = JurnalModel::query();
        if ($tanggalAwal && $tanggalAkhir) {
            $query->whereBetween('tgl_jurnal', [$tanggalAwal, $tanggalAkhir]);
        }
        $jurnal = $query->orderBy('tgl_jurnal', 'asc')->get();

        $pdf = Pdf::loadView('main.laporan.jurnal_pdf', [
            'jurnal'       => $jurnal,
            'tanggalAwal'  => $tanggalAwal,
            'tanggalAkhir' => $tanggalAkhir,
            'generatedAt'  => Carbon::now()->format('d M Y H:i'),
        ])->setPaper('a4', 'portrait');

        $fileName = 'jurnal-umum_' . $tanggalAwal . '_sd_' . $tanggalAkhir . '.pdf';
        return $pdf->download($fileName);
    }

    /**
     * Build kartu stok data array, with optional date range.
     */
    private function buildKartuStokData($tanggalAwal, $tanggalAkhir)
    {
        $data = [];
        $bahanBakuList = BahanBakuModel::all();

        foreach ($bahanBakuList as $bahan) {
            // Stok awal = saldo SEBELUM tanggalAwal
            $stokAwalMasuk = StokMasukModel::where('id_bahan_baku', $bahan->id_bahan_baku)
                ->whereDate('tanggal', '<', $tanggalAwal)
                ->sum('jumlah_masuk');

            $stokAwalKeluar = StokKeluarDetailModel::with('stokKeluar', 'menu.bahanBaku')
                ->whereHas('stokKeluar', function ($q) use ($tanggalAwal) {
                    $q->whereDate('tanggal', '<', $tanggalAwal);
                })
                ->whereHas('menu.bahanBaku', function ($query) use ($bahan) {
                    $query->where('bahan_baku.id_bahan_baku', $bahan->id_bahan_baku);
                })
                ->get()
                ->sum(function ($detail) use ($bahan) {
                    $related = $detail->menu->bahanBaku->firstWhere('id_bahan_baku', $bahan->id_bahan_baku);
                    return $detail->jumlah_keluar * ($related->pivot->kuantitas_bahan_baku ?? 0);
                });

            $stokAwal = $stokAwalMasuk - $stokAwalKeluar;

            // Stok masuk & keluar dalam range
            $stokMasuk = StokMasukModel::where('id_bahan_baku', $bahan->id_bahan_baku)
                ->whereBetween('tanggal', [$tanggalAwal, $tanggalAkhir])
                ->sum('jumlah_masuk');

            $stokKeluar = StokKeluarDetailModel::with('stokKeluar', 'menu.bahanBaku')
                ->whereHas('stokKeluar', function ($q) use ($tanggalAwal, $tanggalAkhir) {
                    $q->whereBetween('tanggal', [$tanggalAwal, $tanggalAkhir]);
                })
                ->whereHas('menu.bahanBaku', function ($query) use ($bahan) {
                    $query->where('bahan_baku.id_bahan_baku', $bahan->id_bahan_baku);
                })
                ->get()
                ->sum(function ($detail) use ($bahan) {
                    $related = $detail->menu->bahanBaku->firstWhere('id_bahan_baku', $bahan->id_bahan_baku);
                    return $detail->jumlah_keluar * ($related->pivot->kuantitas_bahan_baku ?? 0);
                });

            $stokAkhir = $stokAwal + $stokMasuk - $stokKeluar;

            $threshold = 0;
            switch (strtolower($bahan->tipe_bahan_baku)) {
                case 'gram':
                    $threshold = 300;
                    break;
                case 'pcs':
                    $threshold = 15;
                    break;
                case 'pack':
                    $threshold = 1;
                    break;
            }
            $notifRendah = $stokAkhir < $threshold;

            $data[] = [
                'nama'         => $bahan->nama_bahan_baku,
                'tipe'         => $bahan->tipe_bahan_baku,
                'awal'         => $stokAwal,
                'masuk'        => $stokMasuk,
                'keluar'       => $stokKeluar,
                'akhir'        => $stokAkhir,
                'notif_rendah' => $notifRendah,
                'threshold'    => $threshold,
            ];
        }

        return $data;
    }

    public function kartuStok(Request $request)
    {
        $tanggalAwal  = $request->tanggal_awal  ?? Carbon::now()->startOfMonth()->toDateString();
        $tanggalAkhir = $request->tanggal_akhir ?? Carbon::now()->toDateString();

        $data = $this->buildKartuStokData($tanggalAwal, $tanggalAkhir);

        return view('main.laporan.kartustok', compact('data', 'tanggalAwal', 'tanggalAkhir'));
    }

    public function kartuStokPdf(Request $request)
    {
        $tanggalAwal  = $request->tanggal_awal  ?? Carbon::now()->startOfMonth()->toDateString();
        $tanggalAkhir = $request->tanggal_akhir ?? Carbon::now()->toDateString();

        $start = Carbon::parse($tanggalAwal);
        $end = Carbon::parse($tanggalAkhir);

        $laporanPerTanggal = [];
        
        // Looping per hari untuk mencari data harian
        for($date = $start->copy(); $date->lte($end); $date->addDay()) {
            $tgl = $date->toDateString();
            $dataTanggal = $this->buildKartuStokData($tgl, $tgl);
            
            // Cek apakah ada pergerakan (masuk/keluar) di hari tersebut
            // Jika ingin menampilkan semua hari, hilangkan filter ini. Tapi lebih baik filter agar PDF tidak kepanjangan.
            $adaPergerakan = false;
            foreach($dataTanggal as $item) {
                if($item['masuk'] > 0 || $item['keluar'] > 0) {
                    $adaPergerakan = true;
                    break;
                }
            }

            if($adaPergerakan) {
                $laporanPerTanggal[$tgl] = $dataTanggal;
            }
        }

        // Data total dari awal sampai akhir
        $dataTotal = $this->buildKartuStokData($tanggalAwal, $tanggalAkhir);

        $pdf = Pdf::loadView('main.laporan.kartustok_pdf', [
            'laporanPerTanggal' => $laporanPerTanggal,
            'dataTotal'         => $dataTotal,
            'tanggalAwal'       => $tanggalAwal,
            'tanggalAkhir'      => $tanggalAkhir,
            'generatedAt'       => Carbon::now()->format('d M Y H:i'),
        ])->setPaper('a4', 'landscape');

        $fileName = 'kartu-stok_' . $tanggalAwal . '_sd_' . $tanggalAkhir . '.pdf';
        return $pdf->download($fileName);
    }
}
