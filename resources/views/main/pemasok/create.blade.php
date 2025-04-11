@extends('main.layout.master')
@section('content')

<section class="section">
    <div class="section-header">
        <h1>Tambah Pemasok</h1>
    </div>
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('pemasok.store') }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label for="nama_pemasok">Nama Pemasok</label>
                            <input type="text" id="nama_pemasok" name="nama_pemasok" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label for="alamat_pemasok">Alamat Pemasok</label>
                            <textarea id="alamat_pemasok" name="alamat_pemasok" class="form-control" required></textarea>
                        </div>
                        <div class="form-group">
                            <label for="no_hp_pemasok">No HP Pemasok</label>
                            <input type="text" id="no_hp_pemasok" name="no_hp_pemasok" class="form-control" required>
                        </div>
                        <button type="submit" class="btn btn-primary">Save</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
