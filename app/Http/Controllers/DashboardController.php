<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\StokMasukModel;
use App\Models\StokKeluarModel;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();
        $thisMonth = Carbon::now()->format('Y-m');

        // Total harga stok masuk per hari
        $totalStokMasukHarian = StokMasukModel::whereDate('tanggal', $today)->sum('harga');

        // Total harga stok keluar per hari
        $totalStokKeluarHarian = DB::table('stok_keluar')
            ->join('stok_keluar_detail', 'stok_keluar.id_stok_keluar', '=', 'stok_keluar_detail.id_stok_keluar')
            ->join('menu', 'stok_keluar_detail.id_menu', '=', 'menu.id_menu')
            ->whereDate('stok_keluar.tanggal', $today)
            ->select(DB::raw('SUM(menu.harga_menu * stok_keluar_detail.jumlah_keluar) as total'))
            ->value('total') ?? 0;

        // Total harga stok masuk per bulan
        $totalStokMasukBulanan = StokMasukModel::where('tanggal', 'like', "$thisMonth%")->sum('harga');

        // Total harga stok keluar per bulan
        $totalStokKeluarBulanan = DB::table('stok_keluar')
            ->join('stok_keluar_detail', 'stok_keluar.id_stok_keluar', '=', 'stok_keluar_detail.id_stok_keluar')
            ->join('menu', 'stok_keluar_detail.id_menu', '=', 'menu.id_menu')
            ->where('stok_keluar.tanggal', 'like', "$thisMonth%")
            ->select(DB::raw('SUM(menu.harga_menu * stok_keluar_detail.jumlah_keluar) as total'))
            ->value('total') ?? 0;

        // Data grafik stok masuk per hari (7 hari terakhir)
        $grafikStokMasuk = StokMasukModel::select(
            DB::raw('DATE(tanggal) as tanggal'),
            DB::raw('SUM(harga) as total')
        )
        ->where('tanggal', '>=', Carbon::now()->subDays(6))
        ->groupBy(DB::raw('DATE(tanggal)'))
        ->orderBy('tanggal')
        ->get();

        // Data grafik stok keluar per hari (7 hari terakhir)
        $grafikStokKeluar = DB::table('stok_keluar')
            ->join('stok_keluar_detail', 'stok_keluar.id_stok_keluar', '=', 'stok_keluar_detail.id_stok_keluar')
            ->join('menu', 'stok_keluar_detail.id_menu', '=', 'menu.id_menu')
            ->where('stok_keluar.tanggal', '>=', Carbon::now()->subDays(6))
            ->select(DB::raw('DATE(stok_keluar.tanggal) as tanggal'), DB::raw('SUM(menu.harga_menu * stok_keluar_detail.jumlah_keluar) as total'))
            ->groupBy(DB::raw('DATE(stok_keluar.tanggal)'))
            ->orderBy('tanggal')
            ->get();

        return view('main.dashboard', compact(
            'totalStokMasukHarian',
            'totalStokKeluarHarian',
            'totalStokMasukBulanan',
            'totalStokKeluarBulanan',
            'grafikStokMasuk',
            'grafikStokKeluar'
        ));
    }
}
