@extends('main.layout.master')
@section('content')

<section class="section">
    <div class="section-header">
        <h1>Edit Kategori Pendapatan</h1>
    </div>
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                <form action="{{ route('kat-bahan-baku.update', $kategoriBahanbaku->id_kategori_bahan_baku) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="form-group">
                            <label for="nama_kategori_bahan_baku">Nama Kategori Pendapatan</label>
                            <input type="text" id="nama_kategori_bahan_baku" name="nama_kategori_bahan_baku" class="form-control" value="{{ old('nama_kategori_bahan_baku', $kategoriBahanbaku->nama_kategori_bahan_baku) }}" required>
                        </div>
                        <button type="submit" class="btn btn-primary">Update</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
