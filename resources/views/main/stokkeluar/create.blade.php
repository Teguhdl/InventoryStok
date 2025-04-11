@extends('main.layout.master')
@section('content')

<section class="section">
    <div class="section-header">
        <h1>Tambah Stok Keluar</h1>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('stok-keluar.store') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="tanggal">Tanggal</label>
                    <input type="date" name="tanggal" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="id_menu">Menu</label>
                    <select name="id_menu" class="form-control" required>
                        <option value="">-- Pilih Menu --</option>
                        @foreach($menu as $item)
                            <option value="{{ $item->id_menu }}">{{ $item->nama_menu }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label for="jumlah_keluar">Jumlah Keluar</label>
                    <input type="number" name="jumlah_keluar" class="form-control" min="1" required>
                </div>
                <div class="form-group">
                    <label for="keterangan">Keterangan (opsional)</label>
                    <textarea name="keterangan" class="form-control" rows="2"></textarea>
                </div>
                <button type="submit" class="btn btn-success">Simpan</button>
                <a href="{{ route('stok-keluar.index') }}" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
</section>

@endsection
