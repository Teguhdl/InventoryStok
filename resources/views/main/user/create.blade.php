@extends('main.layout.master')

@section('content')

<section class="section">
    <div class="section-header">
        <h1>Tambah User</h1>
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
                    <form action="{{ url('/user/store') }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label>Username</label>
                            <input type="text" name="username" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Nama User</label>
                            <input type="text" name="nama_user" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Akses</label><br>
                            <label><input type="checkbox" name="akses[]" value="master"> Master Data</label><br>
                            <label><input type="checkbox" name="akses[]" value="coa"> Master Data Coa</label><br>
                            <label><input type="checkbox" name="akses[]" value="akun"> Master Data Akun User</label><br>
                            <label><input type="checkbox" name="akses[]" value="transaksi"> Transaksi</label><br>
                            <label><input type="checkbox" name="akses[]" value="laporan"> Laporan</label><br>
                        </div>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                        <a href="{{ url('/user') }}" class="btn btn-secondary">Batal</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
