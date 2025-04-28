@extends('main.layout.master')
@section('content')

<section class="section">
    <div class="section-header">
        <h1>Master Data Kategori Bahan Baku</h1>
    </div>
    <div class="row">
        <div class="col-12">
            <div class="card">
                    <div class="d-flex justify-content-end mt-3 mr-4">
                      <a href="{{ route('kat-bahan-baku.create') }}" class="btn btn-primary">Tambah Data Kategori Bahan Baku</a>
                    </div>
                <div class="card-body">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>ID Kategori Bahan Baku</th>
                                <th>Nama Kategori Bahan Baku</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($kategoriBahanbaku as $kategori)
                                <tr>
                                    <td>{{ $kategori->id_kategori_bahan_baku }}</td>
                                    <td>{{ $kategori->nama_kategori_bahan_baku }}</td>
                                    <td>
                                        <a href="{{ route('kat-bahan-baku.edit', $kategori->id_kategori_bahan_baku) }}" class="btn btn-warning">Edit</a>
                                        <form id="delete-form-{{ $kategori->id_kategori_bahan_baku }}" action="{{ route('kat-bahan-baku.destroy', $kategori->id_kategori_bahan_baku) }}" method="POST" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" class="btn btn-danger" onclick="confirmDelete({{  $kategori->id_kategori_bahan_baku }})">Delete</button>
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
            text: "Ini akan menghapus data Kategori yang dipilih!",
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
