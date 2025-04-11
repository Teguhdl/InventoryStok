@extends('main.layout.master')
@section('content')

<section class="section">
    <div class="section-header">
        <h1>Edit Mitra</h1>
    </div>
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('mitra.update', $mitra->id_mitra) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="form-group">
                            <label for="nama_mitra">Nama Mitra</label>
                            <input type="text" id="nama_mitra" name="nama_mitra" class="form-control" value="{{ old('nama_mitra', $mitra->nama_mitra) }}" required>
                        </div>
                        <div class="form-group">
                            <label for="alamat_mitra">Alamat Mitra</label>
                            <textarea id="alamat_mitra" name="alamat_mitra" class="form-control" required>{{ old('alamat_mitra', $mitra->alamat_mitra) }}</textarea>
                        </div>
                        <div class="form-group">
                            <label for="no_hp_mitra">No HP Mitra</label>
                            <input type="text" id="no_hp_mitra" name="no_hp_mitra" class="form-control" value="{{ old('no_hp_mitra', $mitra->no_hp_mitra) }}" required>
                        </div>
                        <button type="submit" class="btn btn-primary">Update</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
