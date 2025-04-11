@extends('main.layout.master')
@section('content')

<section class="section">
    <div class="section-header">
        <h1>Tambah Mitra</h1>
    </div>
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('mitra.store') }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label for="nama_mitra">Nama Mitra</label>
                            <input type="text" id="nama_mitra" name="nama_mitra" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label for="alamat_mitra">Alamat Mitra</label>
                            <textarea id="alamat_mitra" name="alamat_mitra" class="form-control" required></textarea>
                        </div>
                        <div class="form-group">
                            <label for="no_hp_mitra">No HP Mitra</label>
                            <input type="text" id="no_hp_mitra" name="no_hp_mitra" class="form-control" required>
                        </div>
                        <button type="submit" class="btn btn-primary">Save</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
