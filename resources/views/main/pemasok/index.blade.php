@extends('main.layout.master')
@section('content')

<section class="section">
    <div class="section-header">
        <h1>Data Pemasok</h1>
    </div>
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="d-flex justify-content-end mt-3 mr-4">
                    <a href="{{ route('pemasok.create') }}" class="btn btn-primary">Tambah Pemasok</a>
                </div>
                <div class="card-body">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nama</th>
                                <th>Alamat</th>
                                <th>No HP</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($pemasok as $item)
                                <tr>
                                    <td>{{ $item->id_pemasok }}</td>
                                    <td>{{ $item->nama_pemasok }}</td>
                                    <td>{{ $item->alamat_pemasok }}</td>
                                    <td>{{ $item->no_hp_pemasok }}</td>
                                    <td>
                                        <a href="{{ route('pemasok.edit', $item->id_pemasok) }}" class="btn btn-warning">Edit</a>
                                        <form id="delete-form-{{ $item->id_pemasok }}" action="{{ route('pemasok.destroy', $item->id_pemasok) }}" method="POST" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" class="btn btn-danger" onclick="confirmDelete({{ $item->id_pemasok }})">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    function confirmDelete(id) {
        Swal.fire({
            title: 'Apakah Anda Yakin?',
            text: "Data akan dihapus!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('delete-form-' + id).submit();
            }
        });
    }
</script>

@endsection
