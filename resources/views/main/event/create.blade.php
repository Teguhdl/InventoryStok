@extends('main.layout.master')
@section('content')

<section class="section">
    <div class="section-header">
        <h1><i class="fas fa-plus-circle mr-2" style="color:#FF8500"></i>Tambah Event</h1>
        <a href="{{ route('event.index') }}" class="btn btn-secondary ml-auto">← Kembali</a>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('event.store') }}" method="POST" id="eventForm">
                @csrf

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Nama Event <span class="text-danger">*</span></label>
                            <input type="text" name="nama_event" class="form-control" value="{{ old('nama_event') }}" required placeholder="Contoh: Bazaar Kampus">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>Tanggal Event <span class="text-danger">*</span></label>
                            <input type="date" name="tanggal_event" class="form-control" value="{{ old('tanggal_event') }}" required>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>Tempat <span class="text-danger">*</span></label>
                            <input type="text" name="tempat_event" class="form-control" value="{{ old('tempat_event') }}" required placeholder="Contoh: GOR Bandung">
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label>Keterangan</label>
                    <textarea name="keterangan" class="form-control" rows="2" placeholder="Opsional">{{ old('keterangan') }}</textarea>
                </div>

                <hr>
                <h6 class="mb-3" style="font-weight:700;color:#FF8500">
                    <i class="fas fa-bullseye mr-1"></i> Target Menu Penjualan
                </h6>

                <div id="target-container">
                    <div class="row align-items-end target-row mb-2">
                        <div class="col-md-5">
                            <label>Menu <span class="text-danger">*</span></label>
                            <select name="targets[0][id_menu]" class="form-control" required>
                                <option value="">-- Pilih Menu --</option>
                                @foreach ($menus as $m)
                                    <option value="{{ $m->id_menu }}">{{ $m->nama_menu }} (Rp {{ number_format($m->harga_menu,0,',','.') }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label>Target Qty <span class="text-danger">*</span></label>
                            <input type="number" name="targets[0][target_qty]" class="form-control" min="1" required placeholder="Jumlah target">
                        </div>
                        <div class="col-md-3">
                            <button type="button" class="btn btn-danger btn-sm remove-target" style="display:none"><i class="fas fa-times"></i> Hapus</button>
                        </div>
                    </div>
                </div>

                <button type="button" class="btn btn-sm btn-info mb-4" id="addTargetBtn">
                    <i class="fas fa-plus mr-1"></i> Tambah Menu Target
                </button>

                <div class="mt-3">
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-1"></i> Simpan Event</button>
                </div>
            </form>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    let idx = 1;
    const container = document.getElementById('target-container');
    const menus = @json($menus);

    document.getElementById('addTargetBtn').addEventListener('click', function() {
        let opts = '<option value="">-- Pilih Menu --</option>';
        menus.forEach(m => {
            opts += `<option value="${m.id_menu}">${m.nama_menu} (Rp ${Number(m.harga_menu).toLocaleString('id')})</option>`;
        });

        const row = document.createElement('div');
        row.className = 'row align-items-end target-row mb-2';
        row.innerHTML = `
            <div class="col-md-5">
                <select name="targets[${idx}][id_menu]" class="form-control" required>${opts}</select>
            </div>
            <div class="col-md-4">
                <input type="number" name="targets[${idx}][target_qty]" class="form-control" min="1" required placeholder="Jumlah target">
            </div>
            <div class="col-md-3">
                <button type="button" class="btn btn-danger btn-sm remove-target"><i class="fas fa-times"></i> Hapus</button>
            </div>
        `;
        container.appendChild(row);
        idx++;
        toggleRemoveButtons();
    });

    container.addEventListener('click', function(e) {
        if (e.target.closest('.remove-target')) {
            e.target.closest('.target-row').remove();
            toggleRemoveButtons();
        }
    });

    function toggleRemoveButtons() {
        const rows = container.querySelectorAll('.target-row');
        rows.forEach((r, i) => {
            const btn = r.querySelector('.remove-target');
            btn.style.display = rows.length > 1 ? 'inline-block' : 'none';
        });
    }
});
</script>

@endsection
