<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\JurnalModel;
use Carbon\Carbon;
use App\Models\StokMasukModel;
use App\Models\StokKeluarDetailModel;
use App\Models\BahanBakuModel;

class LaporanController extends Controller
{
    public function jurnal(Request $request)
    {
        $tanggalAwal = $request->tanggal_awal;
        $tanggalAkhir = $request->tanggal_akhir;

        // Jika tidak ada input, default ke bulan ini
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

    public function kartuStok(Request $request)
    {
        $tanggal = $request->tanggal ?? Carbon::now()->toDateString();
        $data = [];

        if ($tanggal) {
            $bahanBakuList = BahanBakuModel::all();

            foreach ($bahanBakuList as $bahan) {
                $stokMasuk = StokMasukModel::where('id_bahan_baku', $bahan->id_bahan_baku)
                    ->whereDate('tanggal', $tanggal)
                    ->sum('jumlah_masuk');

                $stokKeluar = StokKeluarDetailModel::with('stokKeluar', 'menu.bahanBaku')
                    ->whereHas('stokKeluar', function ($q) use ($tanggal) {
                        $q->whereDate('tanggal', $tanggal);
                    })
                    ->whereHas('menu.bahanBaku', function ($query) use ($bahan) {
                        $query->where('bahan_baku.id_bahan_baku', $bahan->id_bahan_baku);
                    })
                    ->get()
                    ->sum(function ($detail) use ($bahan) {
                        $related = $detail->menu->bahanBaku->firstWhere('id_bahan_baku', $bahan->id_bahan_baku);
                        return $detail->jumlah_keluar * ($related->pivot->kuantitas_bahan_baku ?? 0);
                    });

                $stokAwalMasuk = StokMasukModel::where('id_bahan_baku', $bahan->id_bahan_baku)
                    ->whereDate('tanggal', '<', $tanggal)
                    ->sum('jumlah_masuk');

                $stokAwalKeluar = StokKeluarDetailModel::with('stokKeluar', 'menu.bahanBaku')
                    ->whereHas('stokKeluar', function ($q) use ($tanggal) {
                        $q->whereDate('tanggal', '<', $tanggal);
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
                $stokAkhir = $stokAwal + $stokMasuk - $stokKeluar;

                // Atur threshold sesuai tipe bahan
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
                    'tanggal' => $tanggal,
                    'nama' => $bahan->nama_bahan_baku,
                    'tipe' => $bahan->tipe_bahan_baku,
                    'awal' => $stokAwal,
                    'masuk' => $stokMasuk,
                    'keluar' => $stokKeluar,
                    'akhir' => $stokAkhir,
                    'notif_rendah' => $notifRendah,
                    'threshold' => $threshold,
                ];
            }
        }

        return view('main.laporan.kartustok', compact('data', 'tanggal'));
    }
}
