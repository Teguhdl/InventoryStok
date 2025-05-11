@extends('main.layout.master')
@section('content')

<section class="section">
    <div class="section-header">
        <h1>Edit Bahan Baku</h1>
    </div>
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('bahan-baku.update', $bahanbaku->id_bahan_baku) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <!-- Kategori Bahan Baku -->
                        <div class="form-group">
                            <label for="id_kategori_bahan_baku">Kategori Bahan Baku</label>
                            <select id="id_kategori_bahan_baku" name="id_kategori_bahan_baku" class="form-control" required>
                                <option value="">-- Pilih Kategori --</option>
                                @foreach ($kategoribahanbaku as $kategori)
                                    <option value="{{ $kategori->id_kategori_bahan_baku }}" 
                                        {{ $kategori->id_kategori_bahan_baku == $bahanbaku->id_kategori_bahan_baku ? 'selected' : '' }}>
                                        {{ $kategori->nama_kategori_bahan_baku }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        
                        <!-- Nama Bahan Baku -->
                        <div class="form-group">
                            <label for="nama_bahan_baku">Nama Bahan Baku</label>
                            <input 
                                type="text" 
                                id="nama_bahan_baku" 
                                name="nama_bahan_baku" 
                                class="form-control" 
                                value="{{ old('nama_bahan_baku', $bahanbaku->nama_bahan_baku) }}" 
                                placeholder="Masukkan nama bahan baku" 
                                required>
                        </div>

                        <!-- Stok Bahan Baku -->
                        <div class="form-group">
                            <!-- <label for="stok_bahan_baku">Stok Bahan Baku</label>
                            <input 
                                type="number" 
                                id="stok_bahan_baku" 
                                name="stok_bahan_baku" 
                                class="form-control" 
                                value="{{ old('stok_bahan_baku', $bahanbaku->stok_bahan_baku) }}" 
                                placeholder="Masukkan stok bahan baku" 
                                min="0" 
                                required>
                        </div> -->

                        <!-- Tipe Bahan Baku -->
                        <div class="form-group">
                            <label for="tipe_bahan_baku">Tipe Bahan Baku</label>
                            <select id="tipe_bahan_baku" name="tipe_bahan_baku" class="form-control" required>
                                <option value="">-- Pilih Tipe --</option>
                                <option value="Pcs" {{ $bahanbaku->tipe_bahan_baku == 'Pcs' ? 'selected' : '' }}>Pcs</option>
                                <option value="Gram" {{ $bahanbaku->tipe_bahan_baku == 'Gram' ? 'selected' : '' }}>Gram</option>
                                <option value="Pack" {{ $bahanbaku->tipe_bahan_baku == 'Pack' ? 'selected' : '' }}>Pack</option>
                                <option value="lainnya" {{ $bahanbaku->tipe_bahan_baku == 'lainnya' ? 'selected' : '' }}>Lainnya</option>
                            </select>
                        </div>

                        <!-- Tombol Submit -->
                        <button type="submit" class="btn btn-primary">Update</button>
                        <a href="{{ route('bahan-baku.index') }}" class="btn btn-secondary">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
