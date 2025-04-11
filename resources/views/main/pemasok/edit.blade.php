@extends('main.layout.master')
@section('content')

<section class="section">
    <div class="section-header">
        <h1>Edit Pemasok</h1>
    </div>
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('pemasok.update', $pemasok->id_pemasok) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="form-group">
                            <label for="nama_pemasok">Nama Pemasok</label>
                            <input type="text" id="nama_pemasok" name="nama_pemasok" class="form-control" value="{{ old('nama_pemasok', $pemasok->nama_pemasok) }}" required>
                        </div>
                        <div class="form-group">
                            <label for="alamat_pemasok">Alamat Pemasok</label>
                            <textarea id="alamat_pemasok" name="alamat_pemasok" class="form-control" required>{{ old('alamat_pemasok', $pemasok->alamat_pemasok) }}</textarea>
                        </div>
                        <div class="form-group">
                            <label for="no_hp_pemasok">No HP Pemasok</label>
                            <input type="text" id="no_hp_pemasok" name="no_hp_pemasok" class="form-control" value="{{ old('no_hp_pemasok', $pemasok->no_hp_pemasok) }}" required>
                        </div>
                        <button type="submit" class="btn btn-primary">Update</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
