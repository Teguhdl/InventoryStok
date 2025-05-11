@extends('main.layout.master')
@section('content')

<section class="section">
    <div class="section-header">
        <h1>Tambah Pemakaian bahan baku</h1>
    </div>
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('stok-keluar.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="tanggal" class="form-label">Tanggal</label>
                            <input type="date" name="tanggal" class="form-control" required>
                            @error('tanggal')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="keterangan" class="form-label">Keterangan (Opsional)</label>
                            <textarea name="keterangan" class="form-control" rows="3"></textarea>
                            @error('keterangan')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div id="menu-list">
                            <div class="menu-item mb-3 border p-3 rounded">
                                <div class="row">
                                    <div class="col-md-8">
                                        <label class="form-label">Menu</label>
                                        <select name="menu[0][id_menu]" class="form-control" required>
                                            <option value="">-- Pilih Menu --</option>
                                            @foreach($menu as $item)
                                            <option value="{{ $item->id_menu }}">{{ $item->nama_menu }}</option>
                                            @endforeach
                                        </select>
                                        @error('menu.0.id_menu')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-3">
                                        <label class="form-label">Jumlah Keluar</label>
                                        <input type="number" name="menu[0][jumlah_keluar]" class="form-control" required min="1">
                                        @error('menu.0.jumlah_keluar')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-1 d-flex align-items-end mb-1">
                                        <button type="button" class="btn btn-danger btn-remove">X</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <button type="button" class="btn btn-info mb-3" id="btn-add">+ Tambah Menu</button>

                        <div>
                            <button type="submit" class="btn btn-success">Simpan</button>
                            <a href="{{ route('stok-keluar.index') }}" class="btn btn-secondary">Kembali</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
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
                        <option value="{{ $item->id_menu }}">{{ $item->nama_menu }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Jumlah Keluar</label>
                    <input type="number" name="menu[${index}][jumlah_keluar]" class="form-control" required min="1">
                </div>
              
                <div class="col-md-1 d-flex align-items-end mb-1">
                    <button type="button" class="btn btn-danger btn-remove">X</button>
                </div>
            </div>
        `;
        container.appendChild(newItem);
        index++;
    });

    document.addEventListener('click', function (e) {
        if (e.target.classList.contains('btn-remove')) {
            e.target.closest('.menu-item').remove();
        }
    });

    document.querySelector('form').addEventListener('submit', function (e) {
        const selects = document.querySelectorAll('select[name^="menu"]');
        let isValid = false;

        selects.forEach(select => {
            if (select.value !== "") {
                isValid = true;
            }
        });

        if (!isValid) {
            e.preventDefault();
            Swal.fire({
                icon: 'warning',
                title: 'Gagal!',
                text: 'Harap pilih minimal satu menu sebelum menyimpan.',
                confirmButtonColor: '#3085d6',
                confirmButtonText: 'OK'
            });
        }
    });
</script>

@endsection
