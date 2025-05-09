@extends('main.layout.master')
@section('content')

<section class="section">
    <div class="section-header">
        <h1>Edit Menu</h1>
    </div>
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    @if ($errors->any())
                    <div class="alert alert-danger">
                        <strong>Terjadi kesalahan:</strong>
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                    <form action="{{ route('menu.update', $menu->id_menu) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <!-- Nama Menu -->
                        <div class="form-group">
                            <label for="nama_menu">Nama Menu</label>
                            <input type="text" id="nama_menu" name="nama_menu" class="form-control" 
                                   value="{{ old('nama_menu', $menu->nama_menu) }}" required>
                        </div>

                        <!-- Harga Menu -->
                        <div class="form-group">
                            <label for="harga_menu">Harga Menu</label>
                            <input type="text" id="harga_menu" name="harga_menu_display" class="form-control"   value="Rp. {{ old('harga_menu', $menu->harga_menu) }}"  required>
                            <!-- Hidden input untuk dikirim ke database -->
                            <input type="hidden" id="harga_menu_real" name="harga_menu"   value="Rp. {{ old('harga_menu', $menu->harga_menu) }}" >
                        </div>

                        <!-- Deskripsi Menu -->
                        <div class="form-group">
                            <label for="deskripsi_menu">Deskripsi Menu</label>
                            <textarea id="deskripsi_menu" name="deskripsi_menu" class="form-control">{{ old('deskripsi_menu', $menu->deskripsi_menu) }}</textarea>
                        </div>

                        <!-- Bahan Baku -->
                        <div class="form-group">
                            <label for="bahan_baku">Bahan Baku</label>
                            <div id="bahan-baku-container">
                                @foreach ($menu->bahanBaku as $bahan)
                                    <div class="bahan-baku-row d-flex align-items-center mb-2">
                                        <select name="bahan_baku[{{ $loop->index }}][id]" class="form-control mr-2" required>
                                            <option value="">-- Pilih Bahan Baku --</option>
                                            @foreach ($allBahanBaku as $item)
                                                <option value="{{ $item->id_bahan_baku }}" 
                                                    {{ $item->id_bahan_baku == $bahan->pivot->id_bahan_baku ? 'selected' : '' }}>
                                                    {{ $item->nama_bahan_baku }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <input type="number" name="bahan_baku[{{ $loop->index }}][kuantitas]" 
                                               class="form-control mr-2" 
                                               value="{{ old('bahan_baku.'.$loop->index.'.kuantitas', $bahan->pivot->kuantitas_bahan_baku) }}" 
                                               placeholder="Kuantitas" min="0" required>
                                        <button type="button" class="btn btn-danger remove-bahan-baku">Hapus</button>
                                    </div>
                                @endforeach
                            </div>
                            <button type="button" id="add-bahan-baku" class="btn btn-primary mt-2">Tambah Bahan Baku</button>
                        </div>

                        <!-- Submit Button -->
                        <button type="submit" class="btn btn-success">Update Menu</button>
                        <a href="{{ route('menu.index') }}" class="btn btn-secondary">Kembali</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    // Dynamic Bahan Baku Row
    document.getElementById('add-bahan-baku').addEventListener('click', function () {
        const container = document.getElementById('bahan-baku-container');
        const index = container.children.length;
        const newRow = `
            <div class="bahan-baku-row d-flex align-items-center mb-2">
                <select name="bahan_baku[${index}][id]" class="form-control mr-2" required>
                    <option value="">-- Pilih Bahan Baku --</option>
                    @foreach ($allBahanBaku as $item)
                        <option value="{{ $item->id_bahan_baku }}">{{ $item->nama_bahan_baku }}</option>
                    @endforeach
                </select>
                <input type="number" name="bahan_baku[${index}][kuantitas]" class="form-control mr-2" placeholder="Kuantitas" min="0" required>
                <button type="button" class="btn btn-danger remove-bahan-baku">Hapus</button>
            </div>
        `;
        container.insertAdjacentHTML('beforeend', newRow);
    });

    // Remove Bahan Baku Row
    document.getElementById('bahan-baku-container').addEventListener('click', function (e) {
        if (e.target.classList.contains('remove-bahan-baku')) {
            e.target.closest('.bahan-baku-row').remove();
        }
    });
</script>
<script>
    const hargaInput = document.getElementById("harga_menu");
    const hargaRealInput = document.getElementById("harga_menu_real");

    hargaInput.addEventListener("input", function(e) {
        // Ambil angka tanpa karakter selain angka
        let value = this.value.replace(/[^0-9]/g, '');
        
        // Update hidden input dengan nilai asli (tanpa format)
        hargaRealInput.value = value;

        // Update tampilan dengan format Rupiah
        if (value) {
            this.value = formatRupiah(value, "Rp ");
        } else {
            this.value = "";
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
