@extends('main.layout.master')
@section('content')

<section class="section">
    <div class="section-header">
        <h1><i class="fas fa-calendar-alt mr-2" style="color:#FF8500"></i>Daftar Event</h1>
        <a href="{{ route('event.create') }}" class="btn btn-primary ml-auto">
            <i class="fas fa-plus mr-1"></i> Tambah Event
        </a>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover" id="eventTable">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Nama Event</th>
                            <th>Tanggal</th>
                            <th>Tempat</th>
                            <th>Target Menu</th>
                            <th>Capaian</th>
                            <th>Status Target</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($events as $i => $event)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td><strong>{{ $event->nama_event }}</strong></td>
                            <td>{{ \Carbon\Carbon::parse($event->tanggal_event)->format('d M Y') }}</td>
                            <td>{{ $event->tempat_event }}</td>
                            <td>
                                @foreach ($event->targets as $t)
                                    <span class="badge badge-light border mb-1" style="font-size:11px">
                                        {{ $t->menu->nama_menu ?? '-' }}
                                        <span class="text-muted">({{ $t->realisasi_qty }}/{{ $t->target_qty }})</span>
                                    </span>
                                @endforeach
                            </td>
                            <td>
                                <div class="event-progress-bar" style="width:100px">
                                    <div class="fill" style="width:{{ $event->persentaseCapaian() }}%"></div>
                                </div>
                                <small class="text-muted">{{ $event->persentaseCapaian() }}%</small>
                            </td>
                            <td>
                                @if ($event->isTargetTercapai())
                                    <span class="badge badge-success"><i class="fas fa-check mr-1"></i>Tercapai</span>
                                @else
                                    <span class="badge badge-warning"><i class="fas fa-clock mr-1"></i>Belum Tercapai</span>
                                @endif
                            </td>
                            <td>
                                @if ($event->status === 'aktif')
                                    <span class="badge badge-primary">Aktif</span>
                                @else
                                    <span class="badge badge-secondary">Selesai</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('event.show', $event->id_event) }}" class="btn btn-sm btn-info" title="Detail">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('event.edit', $event->id_event) }}" class="btn btn-sm btn-warning" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('event.destroy', $event->id_event) }}" method="POST" style="display:inline" onsubmit="return confirm('Hapus event ini?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-danger" title="Hapus"><i class="fas fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="9" class="text-center text-muted py-4">
                                <i class="fas fa-calendar-times fa-2x mb-2 d-block" style="color:#ccc"></i>
                                Belum ada data event.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

@endsection
