@extends('main.layout.master')
@section('content')

<section class="section">
    <div class="section-header">
        <h1>Create New Kategori Pendapatan</h1>
    </div>
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('kat-bahan-baku.store') }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label for="nama_kategori_bahan_baku">Nama Kategori Bahan Baku</label>
                            <input type="text" id="nama_kategori_bahan_baku" name="nama_kategori_bahan_baku" class="form-control" required>
                        </div>
                        <button type="submit" class="btn btn-primary">Save</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
