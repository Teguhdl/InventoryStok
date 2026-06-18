@extends('main.layout.master')
@section('content')

<section class="section">
    <div class="section-header">
        <h1><i class="fas fa-arrow-up mr-2" style="color:#FF8500"></i>Tambah Pemakaian Bahan Baku</h1>
        <a href="{{ route('stok-keluar.index') }}" class="btn btn-secondary ml-auto">← Kembali</a>
    </div>
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('stok-keluar.store') }}" method="POST" id="stokKeluarForm">
                        @csrf

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Tanggal <span class="text-danger">*</span></label>
                                    <input type="date" name="tanggal" class="form-control" value="{{ old('tanggal') }}" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Jenis Pemakaian <span class="text-danger">*</span></label>
                                    <select name="jenis_pemakaian" class="form-control" id="jenisPemakaian" required>
                                        <option value="rutin" {{ old('jenis_pemakaian') == 'rutin' ? 'selected' : '' }}>Penjualan Rutin</option>
                                        <option value="event" {{ old('jenis_pemakaian') == 'event' ? 'selected' : '' }}>Event</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4" id="eventSelectWrapper" style="{{ old('jenis_pemakaian') == 'event' ? '' : 'display:none' }}">
                                <div class="form-group">
                                    <label>Pilih Event <span class="text-danger">*</span></label>
                                    <select name="id_event" class="form-control" id="eventSelect">
                                        <option value="">-- Pilih Event --</option>
                                        @foreach ($events as $ev)
                                            <option value="{{ $ev->id_event }}" {{ old('id_event') == $ev->id_event ? 'selected' : '' }}>
                                                {{ $ev->nama_event }} ({{ \Carbon\Carbon::parse($ev->tanggal_event)->format('d M Y') }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Keterangan (Opsional)</label>
                            <textarea name="keterangan" class="form-control" rows="2">{{ old('keterangan') }}</textarea>
                        </div>

                        <hr>
                        <h6 class="mb-3" style="font-weight:700;color:#FF8500">
                            <i class="fas fa-utensils mr-1"></i> Daftar Menu
                        </h6>

                        <div id="menu-list">
                            <div class="menu-item mb-3 border p-3 rounded">
                                <div class="row">
                                    <div class="col-md-8">
                                        <label class="form-label">Menu <span class="text-danger">*</span></label>
                                        <select name="menu[0][id_menu]" class="form-control" required>
                                            <option value="">-- Pilih Menu --</option>
                                            @foreach($menu as $item)
                                            <option value="{{ $item->id_menu }}">{{ $item->nama_menu }} (Rp {{ number_format($item->harga_menu,0,',','.') }})</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="col-md-3">
                                        <label class="form-label">Jumlah Keluar <span class="text-danger">*</span></label>
                                        <input type="number" name="menu[0][jumlah_keluar]" class="form-control" required min="1">
                                    </div>

                                    <div class="col-md-1 d-flex align-items-end mb-1">
                                        <button type="button" class="btn btn-danger btn-sm btn-remove"><i class="fas fa-times"></i></button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <button type="button" class="btn btn-info btn-sm mb-3" id="btn-add">
                            <i class="fas fa-plus mr-1"></i> Tambah Menu
                        </button>

                        <div class="mt-3">
                            <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-1"></i> Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Toggle event dropdown
        const jenisSelect = document.getElementById('jenisPemakaian');
        const eventWrapper = document.getElementById('eventSelectWrapper');
        const eventSelect = document.getElementById('eventSelect');

        jenisSelect.addEventListener('change', function() {
            if (this.value === 'event') {
                eventWrapper.style.display = '';
                eventSelect.setAttribute('required', 'required');
            } else {
                eventWrapper.style.display = 'none';
                eventSelect.removeAttribute('required');
                eventSelect.value = '';
            }
        });

        // Dynamic menu items
        let index = 1;

        document.getElementById('btn-add').addEventListener('click', function () {
            const container = document.getElementById('menu-list');
            const newItem = document.createElement('div');
            newItem.classList.add('menu-item', 'mb-3', 'border', 'p-3', 'rounded');

            newItem.innerHTML = `
                <div class="row">
                    <div class="col-md-8">
                        <label class="form-label">Menu</label>
                        <select name="menu[${index}][id_menu]" class="form-control" required>
                            <option value="">-- Pilih Menu --</option>
                            @foreach($menu as $item)
                            <option value="{{ $item->id_menu }}">{{ $item->nama_menu }} (Rp {{ number_format($item->harga_menu,0,',','.') }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Jumlah Keluar</label>
                        <input type="number" name="menu[${index}][jumlah_keluar]" class="form-control" required min="1">
                    </div>
                    <div class="col-md-1 d-flex align-items-end mb-1">
                        <button type="button" class="btn btn-danger btn-sm btn-remove"><i class="fas fa-times"></i></button>
                    </div>
                </div>
            `;
            container.appendChild(newItem);
            index++;
        });

        document.addEventListener('click', function (e) {
            if (e.target.closest('.btn-remove')) {
                e.target.closest('.menu-item').remove();
            }
        });

        // Validation
        document.getElementById('stokKeluarForm').addEventListener('submit', function (e) {
            const selects = document.querySelectorAll('select[name^="menu"]');
            let isValid = false;
            selects.forEach(select => {
                if (select.value !== "") isValid = true;
            });

            if (!isValid) {
                e.preventDefault();
                Swal.fire({
                    icon: 'warning',
                    title: 'Gagal!',
                    text: 'Harap pilih minimal satu menu sebelum menyimpan.',
                    confirmButtonColor: '#FF8500',
                    confirmButtonText: 'OK'
                });
            }
        });
    });
</script>

@endsection
