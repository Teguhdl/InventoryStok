@extends('main.layout.master')

@section('content')

<section class="section">
    <div class="section-header">
        <h1>Master Data User</h1>
       
    </div>
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                <div class="section-header-button">
            <a href="{{ url('/user/create') }}" class="btn btn-primary">Tambah User</a>
        </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped" id="table-1">
                            <thead>
                                <tr>
                                    <th class="text-center">#</th>
                                    <th>Username</th>
                                    <th>Nama User</th>
                                    <th>Created At</th>
                                    <th>Last Login At</th>
                                    <th>Aksi</th> <!-- tambahkan kolom aksi -->
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($users as $index => $user)
                                    <tr>
                                        <td class="text-center">{{ $index + 1 }}</td>
                                        <td>{{ $user->username }}</td>
                                        <td>{{ $user->nama_user }}</td>
                                        <td>{{ $user->created_at->format('Y-m-d') }}</td>
                                        <td>{{ $user->updated_at }}</td>
                                        <td>
                                            <a href="{{ url('/user/edit/'.$user->id_user) }}" class="btn btn-sm btn-warning">Edit</a>
                                            {{-- Jika mau tambahkan delete:
                                            <form action="{{ url('/user/delete/'.$user->id_user) }}" method="POST" style="display:inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus?')">Hapus</button>
                                            </form>
                                            --}}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
