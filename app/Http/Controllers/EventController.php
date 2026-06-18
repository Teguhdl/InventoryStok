<?php

namespace App\Http\Controllers;

use App\Models\EventModel;
use App\Models\EventTargetModel;
use App\Models\MenuModel;
use App\Models\StokKeluarDetailModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EventController extends Controller
{
    public function index()
    {
        $events = EventModel::with(['targets.menu'])
            ->orderByDesc('tanggal_event')
            ->get();

        // Sinkronkan realisasi qty otomatis berdasarkan stok_keluar yang terkait event
        foreach ($events as $event) {
            $this->refreshRealisasi($event);
        }

        return view('main.event.index', compact('events'));
    }

    public function create()
    {
        $menus = MenuModel::orderBy('nama_menu')->get();
        return view('main.event.create', compact('menus'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_event'    => 'required|string|max:150',
            'tanggal_event' => 'required|date',
            'tempat_event'  => 'required|string|max:200',
            'keterangan'    => 'nullable|string',
            'targets'       => 'required|array|min:1',
            'targets.*.id_menu'    => 'required|exists:menu,id_menu',
            'targets.*.target_qty' => 'required|integer|min:1',
        ], [
            'targets.required' => 'Minimal harus ada 1 target menu.',
        ]);

        DB::transaction(function () use ($request) {
            $event = EventModel::create([
                'nama_event'    => $request->nama_event,
                'tanggal_event' => $request->tanggal_event,
                'tempat_event'  => $request->tempat_event,
                'keterangan'    => $request->keterangan,
                'status'        => 'aktif',
            ]);

            // de-duplikasi target menu
            $seen = [];
            foreach ($request->targets as $t) {
                if (in_array($t['id_menu'], $seen)) continue;
                $seen[] = $t['id_menu'];
                EventTargetModel::create([
                    'id_event'   => $event->id_event,
                    'id_menu'    => $t['id_menu'],
                    'target_qty' => $t['target_qty'],
                ]);
            }
        });

        return redirect()->route('event.index')->with('success', 'Event berhasil dibuat.');
    }

    public function show($id)
    {
        $event = EventModel::with(['targets.menu', 'stokKeluar.detail.menu'])->findOrFail($id);
        $this->refreshRealisasi($event);
        $event->load('targets.menu');
        return view('main.event.show', compact('event'));
    }

    public function edit($id)
    {
        $event = EventModel::with('targets')->findOrFail($id);
        $menus = MenuModel::orderBy('nama_menu')->get();
        return view('main.event.edit', compact('event', 'menus'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_event'    => 'required|string|max:150',
            'tanggal_event' => 'required|date',
            'tempat_event'  => 'required|string|max:200',
            'keterangan'    => 'nullable|string',
            'status'        => 'required|in:aktif,selesai',
            'targets'       => 'required|array|min:1',
            'targets.*.id_menu'    => 'required|exists:menu,id_menu',
            'targets.*.target_qty' => 'required|integer|min:1',
        ]);

        DB::transaction(function () use ($request, $id) {
            $event = EventModel::findOrFail($id);
            $event->update($request->only(['nama_event','tanggal_event','tempat_event','keterangan','status']));

            // hapus dan buat ulang target
            EventTargetModel::where('id_event', $id)->delete();
            $seen = [];
            foreach ($request->targets as $t) {
                if (in_array($t['id_menu'], $seen)) continue;
                $seen[] = $t['id_menu'];
                EventTargetModel::create([
                    'id_event'   => $id,
                    'id_menu'    => $t['id_menu'],
                    'target_qty' => $t['target_qty'],
                ]);
            }
        });

        return redirect()->route('event.index')->with('success', 'Event berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $event = EventModel::findOrFail($id);
        // Lepaskan keterkaitan stok_keluar ke event (set null) – data stok tidak ikut terhapus
        DB::table('stok_keluar')->where('id_event', $id)->update(['id_event' => null]);
        EventTargetModel::where('id_event', $id)->delete();
        $event->delete();
        return redirect()->route('event.index')->with('success', 'Event berhasil dihapus.');
    }

    /**
     * Recalculate realisasi_qty for each target by summing jumlah_keluar
     * of related stok_keluar details for this event.
     */
    private function refreshRealisasi(EventModel $event): void
    {
        $sums = StokKeluarDetailModel::join('stok_keluar', 'stok_keluar.id_stok_keluar', '=', 'stok_keluar_detail.id_stok_keluar')
            ->where('stok_keluar.id_event', $event->id_event)
            ->where('stok_keluar.jenis_pemakaian', 'event')
            ->select('stok_keluar_detail.id_menu', DB::raw('SUM(stok_keluar_detail.jumlah_keluar) as total'))
            ->groupBy('stok_keluar_detail.id_menu')
            ->pluck('total', 'id_menu');

        foreach ($event->targets as $t) {
            $realisasi = (int) ($sums[$t->id_menu] ?? 0);
            if ($t->realisasi_qty !== $realisasi) {
                $t->realisasi_qty = $realisasi;
                $t->save();
            }
        }
    }
}
