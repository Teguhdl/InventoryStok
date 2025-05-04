@extends('main.layout.master')

@section('content')

<section class="section">
    <div class="section-header">
        <h1>Edit User</h1>
    </div>
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <form action="{{ url('/user/update/'.$user->id_user) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="form-group">
                            <label>Username</label>
                            <input type="text" name="username" class="form-control" value="{{ $user->username }}" required>
                        </div>
                        <div class="form-group">
                            <label>Nama User</label>
                            <input type="text" name="nama_user" class="form-control" value="{{ $user->nama_user }}" required>
                        </div>
                        <div class="form-group">
                            <label>Password (kosongkan jika tidak diubah)</label>
                            <input type="password" name="password" class="form-control">
                        </div>
                        @php
                            $aksesArray = is_array($user->akses) ? $user->akses : explode(',', $user->akses);
                        @endphp
                        <div class="form-group">
                            <label>Akses</label><br>
                            <label><input type="checkbox" name="akses[]" value="master" {{ in_array('master', $aksesArray) ? 'checked' : '' }}> Master Data</label><br>
                            <label><input type="checkbox" name="akses[]" value="transaksi" {{ in_array('transaksi', $aksesArray) ? 'checked' : '' }}> Transaksi</label><br>
                            <label><input type="checkbox" name="akses[]" value="laporan" {{ in_array('laporan', $aksesArray) ? 'checked' : '' }}> Laporan</label><br>
                        </div>
                        <button type="submit" class="btn btn-primary">Update</button>
                        <a href="{{ url('/user') }}" class="btn btn-secondary">Batal</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
