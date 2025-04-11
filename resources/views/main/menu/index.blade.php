@extends('main.layout.master')
@section('content')

<section class="section">
    <div class="section-header">
        <h1>Daftar Menu</h1>
    </div>
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="d-flex justify-content-end mt-3 mr-4">
                    <a href="{{ route('menu.create') }}" class="btn btn-primary">Tambah Menu</a>
                </div>
                <div class="card-body">
                    @if ($menus->isNotEmpty())
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>ID Menu</th>
                                    <th>Nama Menu</th>
                                    <th>Harga</th>
                                    <th>Deskripsi</th>
                                    <th>Bahan Baku</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($menus as $menu)
                                    <tr>
                                        <td>{{ $menu->id_menu }}</td>
                                        <td>{{ $menu->nama_menu }}</td>
                                        <td>{{ number_format($menu->harga_menu, 0, ',', '.') }}</td>
                                        <td>{{ $menu->deskripsi_menu ?? '-' }}</td>
                                        <td>
                                            <ul>
                                                @foreach ($menu->bahanBaku as $bahan)
                                                    <li>{{ $bahan->nama_bahan_baku }} ({{ $bahan->pivot->kuantitas_bahan_baku }})</li>
                                                @endforeach
                                            </ul>
                                        </td>
                                        <td>
                                            <a href="{{ route('menu.edit', $menu->id_menu) }}" class="btn btn-warning">Edit</a>
                                            <form id="delete-form-{{ $menu->id_menu }}" action="{{ route('menu.destroy', $menu->id_menu) }}" method="POST" style="display:inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button" class="btn btn-danger" onclick="confirmDelete({{ $menu->id_menu }})">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <div class="alert alert-warning text-center">
                            Tidak ada data menu.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    function confirmDelete(id) {
        Swal.fire({
            title: 'Apakah Anda Yakin?',
            text: "Data menu akan dihapus secara permanen!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Ya, hapus!'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('delete-form-' + id).submit();
            }
        });
    }
</script>

@endsection
