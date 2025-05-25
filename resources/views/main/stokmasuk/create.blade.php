@extends('main.layout.master')
@section('content')

<section class="section">
    <div class="section-header">
        <h1>Tambah Pembelian</h1>
    </div>
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('stok-masuk.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="tanggal" class="form-label">Tanggal</label>
                            <input type="date" name="tanggal" class="form-control" required>
                            @error('tanggal')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div id="bahan-baku-list">
                            <div class="bahan-baku-item mb-3 border p-3 rounded">
                                <div class="row">
                                    <div class="col-md-3">
                                        <label class="form-label">Bahan Baku</label>
                                        <div class="input-group">
                                            <select name="bahan_baku[0][id_bahan_baku]" class="form-control bahan-baku-select" data-index="0" required>
                                                <option value="">-- Pilih --</option>
                                                @foreach($bahanBaku as $bahan)
                                                <option value="{{ $bahan->id_bahan_baku }}" data-tipe="{{ $bahan->tipe_bahan_baku }}">
                                                    {{ $bahan->nama_bahan_baku }}
                                                </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        @error('bahan_baku.0.id_bahan_baku')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-1">
                                        <label class="form-label">Tipe</label>
                                        <input type="text" class="form-control" id="tipe-bahan-0" value="-" readonly>
                                    </div>

                                    <div class="col-md-1">
                                        <label class="form-label">Jumlah</label>
                                        <input type="number" name="bahan_baku[0][jumlah_masuk]" class="form-control" required min="1">
                                        @error('bahan_baku.0.jumlah_masuk')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-2">
                                        <label class="form-label">Harga</label>
                                        <input type="text" class="form-control input-harga" data-index="0" value="">
                                        <input type="hidden" name="bahan_baku[0][harga]" class="harga-hidden-0">

                                        @error('bahan_baku.0.harga')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-2">
                                        <label class="form-label">Pemasok</label>
                                        <select name="bahan_baku[0][id_pemasok]" class="form-control" required>
                                            <option value="">-- Pilih --</option>
                                            @foreach($pemasok as $item)
                                            <option value="{{ $item->id_pemasok }}">{{ $item->nama_pemasok }}</option>
                                            @endforeach
                                        </select>
                                        @error('bahan_baku.0.id_pemasok')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>


                                    <div class="col-md-2">
                                        <label class="form-label">Keterangan</label>
                                        <input type="text" name="bahan_baku[0][keterangan]" class="form-control">
                                        @error('bahan_baku.0.keterangan')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-1 d-flex align-items-end mb-1">
                                        <button type="button" class="btn btn-danger btn-remove">X</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <button type="button" class="btn btn-info mb-3" id="btn-add">+ Tambah Bahan Baku</button>

                        <div>
                            <button type="submit" class="btn btn-success">Simpan</button>
                            <a href="{{ route('stok-masuk.index') }}" class="btn btn-secondary">Kembali</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- script javascript sama seperti sebelumnya, tidak berubah -->
<script>
    let index = 1;

    document.getElementById('btn-add').addEventListener('click', function() {
        const container = document.getElementById('bahan-baku-list');
        const newItem = document.createElement('div');
        newItem.classList.add('bahan-baku-item', 'mb-3', 'border', 'p-3', 'rounded');

        newItem.innerHTML = `
            <div class="row">
                <div class="col-md-3">
                    <label class="form-label">Bahan Baku</label>
                    <div class="input-group">
                        <select name="bahan_baku[${index}][id_bahan_baku]" class="form-control bahan-baku-select" data-index="${index}" required>
                            <option value="">-- Pilih --</option>
                            @foreach($bahanBaku as $bahan)
                                <option value="{{ $bahan->id_bahan_baku }}" data-tipe="{{ $bahan->tipe_bahan_baku }}">
                                    {{ $bahan->nama_bahan_baku }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-md-1">
                    <label class="form-label">Tipe</label>
                    <input type="text" class="form-control" id="tipe-bahan-${index}" value="-" readonly>
                </div>
                <div class="col-md-1">
                    <label class="form-label">Jumlah</label>
                    <input type="number" name="bahan_baku[${index}][jumlah_masuk]" class="form-control" required min="1">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Harga</label>
                        <input type="text" class="form-control input-harga" data-index="${index}" value="">
                        <input type="hidden" name="bahan_baku[${index}][harga]" class="harga-hidden-${index}">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Pemasok</label>
                    <select name="bahan_baku[${index}][id_pemasok]" class="form-control" required>
                        <option value="">-- Pilih --</option>
                        @foreach($pemasok as $item)
                        <option value="{{ $item->id_pemasok }}">{{ $item->nama_pemasok }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2">
                    <label class="form-label">Keterangan</label>
                    <input type="text" name="bahan_baku[${index}][keterangan]" class="form-control">
                </div>
                <div class="col-md-1 d-flex align-items-end mb-1">
                    <button type="button" class="btn btn-danger btn-remove">X</button>
                </div>
            </div>
        `;

        container.appendChild(newItem);
        index++;
    });

    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('btn-remove')) {
            e.target.closest('.bahan-baku-item').remove();
        }
    });

    document.addEventListener('change', function(e) {
        if (e.target.classList.contains('bahan-baku-select')) {
            const selectedOption = e.target.options[e.target.selectedIndex];
            const tipe = selectedOption.getAttribute('data-tipe') || '-';
            const idx = e.target.getAttribute('data-index');
            document.getElementById('tipe-bahan-' + idx).value = tipe;
        }
    });
</script>

<script>
    document.querySelector('form').addEventListener('submit', function(e) {
        const bahanBakuSelects = document.querySelectorAll('.bahan-baku-select');
        let isValid = false;

        bahanBakuSelects.forEach(select => {
            if (select.value !== "") {
                isValid = true;
            }
        });

        if (!isValid) {
            e.preventDefault();
            Swal.fire({
                icon: 'warning',
                title: 'Gagal!',
                text: 'Harap pilih minimal satu bahan baku sebelum menyimpan.',
                confirmButtonColor: '#3085d6',
                confirmButtonText: 'OK'
            });
        }
    });
</script>
<script>
    document.addEventListener('input', function (e) {
        if (e.target.classList.contains('input-harga')) {
            let el = e.target;
            let angka = el.value.replace(/[^0-9]/g, '');
            let index = el.getAttribute('data-index');
            el.value = formatRupiah(angka, 'Rp ');
            document.querySelector(`.harga-hidden-${index}`).value = angka;
        }
    });

    function formatRupiah(angka, prefix) {
        let number_string = angka.replace(/[^,\d]/g, '').toString(),
            split = number_string.split(','),
            sisa = split[0].length % 3,
            rupiah = split[0].substr(0, sisa),
            ribuan = split[0].substr(sisa).match(/\d{3}/gi);

        if (ribuan) {
            let separator = sisa ? '.' : '';
            rupiah += separator + ribuan.join('.');
        }

        rupiah = split[1] !== undefined ? rupiah + ',' + split[1] : rupiah;
        return prefix + rupiah;
    }
</script>

@endsection
