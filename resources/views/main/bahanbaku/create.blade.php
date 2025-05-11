@extends('main.layout.master')
@section('content')

<section class="section">
    <div class="section-header">
        <h1>Create New Bahan Baku</h1>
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
                    <form action="{{ route('bahan-baku.store') }}" method="POST">
                        @csrf
                        <!-- Kategori Bahan Baku -->
                        <div class="form-group">
                            <label for="id_kategori_bahan_baku">Kategori Bahan Baku</label>
                            <select id="id_kategori_bahan_baku" name="id_kategori_bahan_baku" class="form-control" required>
                                <option value="">-- Pilih Kategori --</option>
                                @foreach ($kategoribahanbaku as $kategori)
                                    <option value="{{ $kategori->id_kategori_bahan_baku }}">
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
                                placeholder="Masukkan stok bahan baku" 
                                min="0" 
                                required>
                        </div> -->

                        <!-- Tipe Bahan Baku -->
                        <div class="form-group">
                            <label for="tipe_bahan_baku">Tipe Bahan Baku</label>
                            <select id="tipe_bahan_baku" name="tipe_bahan_baku" class="form-control" required>
                                <option value="">-- Pilih Tipe --</option>
                                <option value="Pcs">Pcs</option>
                                <option value="Gram">Gram</option>
                                <option value="Pack ">Pack</option>
                                <option value="lainnya">Lainnya</option>
                            </select>
                        </div>

                        <!-- Tombol Submit -->
                        <button type="submit" class="btn btn-primary">Save</button>
                        <a href="{{ route('bahan-baku.index') }}" class="btn btn-secondary">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
