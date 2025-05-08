@extends('main.layout.master')
@section('content')

<section class="section">
    <div class="section-header">
        <h1>Tambah Menu Baru</h1>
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
                    <form action="{{ route('menu.store') }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label for="nama_menu">Nama Menu</label>
                            <input type="text" id="nama_menu" name="nama_menu" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label for="harga_menu">Harga Menu</label>
                            <input type="text" id="harga_menu" name="harga_menu_display" class="form-control" required>
                            <!-- Hidden input untuk dikirim ke database -->
                            <input type="hidden" id="harga_menu_real" name="harga_menu">
                        </div>
                        <div class="form-group">
                            <label for="deskripsi_menu">Deskripsi Menu</label>
                            <textarea id="deskripsi_menu" name="deskripsi_menu" class="form-control"></textarea>
                        </div>
                        <div class="form-group">
                            <label>Bahan Baku</label>
                            <div id="bahan-baku-container">
                                <div class="d-flex mb-2">
                                    <select name="bahan_baku[0][id]" class="form-control mr-2" required>
                                        <option value="">-- Pilih Bahan Baku --</option>
                                        @foreach ($bahanBaku as $bahan)
                                            <option value="{{ $bahan->id_bahan_baku }}">{{ $bahan->nama_bahan_baku }}</option>
                                        @endforeach
                                    </select>
                                    <input type="number" name="bahan_baku[0][kuantitas]" class="form-control mr-2" placeholder="Kuantitas" required>
                                    <button type="button" class="btn btn-danger" onclick="removeBahanBaku(this)">Hapus</button>
                                </div>
                            </div>
                            <button type="button" class="btn btn-secondary" onclick="addBahanBaku()">Tambah Bahan Baku</button>
                        </div>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    let bahanBakuCount = 1;

    function addBahanBaku() {
        const container = document.getElementById('bahan-baku-container');
        const newRow = `
            <div class="d-flex mb-2">
                <select name="bahan_baku[${bahanBakuCount}][id]" class="form-control mr-2" required>
                    <option value="">-- Pilih Bahan Baku --</option>
                    @foreach ($bahanBaku as $bahan)
                        <option value="{{ $bahan->id_bahan_baku }}">{{ $bahan->nama_bahan_baku }}</option>
                    @endforeach
                </select>
                <input type="number" name="bahan_baku[${bahanBakuCount}][kuantitas]" class="form-control mr-2" placeholder="Kuantitas" required>
                <button type="button" class="btn btn-danger" onclick="removeBahanBaku(this)">Hapus</button>
            </div>
        `;
        container.insertAdjacentHTML('beforeend', newRow);
        bahanBakuCount++;
    }

    function removeBahanBaku(button) {
        button.parentElement.remove();
    }
    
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
