<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\StokMasukModel;
use App\Models\BahanBakuModel;
use App\Models\PemasokModel;
use App\Models\JurnalModel;

use Illuminate\Support\Facades\DB;

class StokMasukController extends Controller
{
    public function index(Request $request)
    {
        // Default menampilkan transaksi hari ini jika tidak ada filter
        $filterTanggal = $request->get('tanggal', now()->format('Y-m-d'));

        $stokMasuk = StokMasukModel::with(['bahanBaku', 'pemasok'])
            ->whereDate('tanggal', $filterTanggal)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('main.stokmasuk.index', compact('stokMasuk', 'filterTanggal'));
    }

    public function create()
    {
        $pemasok = PemasokModel::where('is_active', true)->get();
        $bahanBaku = BahanBakuModel::where('is_active', true)->get();
        return view('main.stokmasuk.create', compact('pemasok', 'bahanBaku'));
    }

    public function store(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'tanggal' => 'required|date',
            'bahan_baku' => 'required|array|min:1',
            'bahan_baku.*.id_bahan_baku' => 'required|exists:bahan_baku,id_bahan_baku',
            'bahan_baku.*.jumlah_masuk' => 'required|integer|min:1',
            'bahan_baku.*.keterangan' => 'nullable|string|max:255',
            'bahan_baku.*.harga' => 'required|integer',
            'bahan_baku.*.id_pemasok' => 'required|exists:pemasok,id_pemasok',
        ]);

        DB::transaction(function () use ($request) {
            $totalNominal = 0;

            foreach ($request->bahan_baku as $item) {
                $harga = $item['harga'] ?? 0;
                $totalNominal += $harga;

                // Simpan ke tabel stok masuk
                StokMasukModel::create([
                    'id_pemasok' => $item['id_pemasok'],
                    'tanggal' => $request->tanggal,
                    'id_bahan_baku' => $item['id_bahan_baku'],
                    'jumlah_masuk' => $item['jumlah_masuk'],
                    'harga' => $harga,
                    'keterangan' => $item['keterangan'] ?? null,
                ]);

                // Update stok
                $bahan = BahanBakuModel::findOrFail($item['id_bahan_baku']);
                $bahan->increment('stok_bahan_baku', $item['jumlah_masuk']);
            }

            // Jurnal Debet - Persediaan
            JurnalModel::create([
                'kode_akun' => '102',
                'nama_akun' => 'Persediaan Bahan Baku',
                'tgl_jurnal' => $request->tanggal,
                'posisi_d_c' => 'Debit',
                'nominal' => $totalNominal,
                'transaksi' => 'Pembelian bahan baku',
            ]);

            // Jurnal Kredit - Kas
            JurnalModel::create([
                'kode_akun' => '101',
                'nama_akun' => 'Kas',
                'tgl_jurnal' => $request->tanggal,
                'posisi_d_c' => 'Credit',
                'nominal' => $totalNominal,
                'transaksi' => 'Pembelian bahan baku',
            ]);
        });

        return redirect()->route('stok-masuk.index')->with('success', 'Transaksi pembelian berhasil!');
    }
}
