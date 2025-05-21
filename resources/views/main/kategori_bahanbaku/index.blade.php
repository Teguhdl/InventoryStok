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
                                <th>ID</th>
                                <th>Nama Kategori</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($kategoriBahanbaku as $kategori)
                                <tr>
                                    <td>{{ $kategori->id_kategori_bahan_baku }}</td>
                                    <td>{{ $kategori->nama_kategori_bahan_baku }}</td>
                                    <td>
                                        @if($kategori->is_active)
                                            <span class="badge badge-success">Aktif</span>
                                        @else
                                            <span class="badge badge-secondary">Nonaktif</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('kat-bahan-baku.edit', $kategori->id_kategori_bahan_baku) }}" class="btn btn-warning">Edit</a>
                                        <form id="toggle-form-{{ $kategori->id_kategori_bahan_baku }}" action="{{ route('kat-bahan-baku.destroy', $kategori->id_kategori_bahan_baku) }}" method="POST" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" class="btn {{ $kategori->is_active ? 'btn-danger' : 'btn-success' }}"
                                                onclick="confirmToggle({{ $kategori->id_kategori_bahan_baku }}, {{ $kategori->is_active ? 'false' : 'true' }})">
                                                {{ $kategori->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                            </button>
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
    function confirmToggle(id, isActivating) {
        Swal.fire({
            title: isActivating ? 'Aktifkan Kategori?' : 'Nonaktifkan Kategori?',
            text: isActivating ? 'Kategori akan diaktifkan.' : 'Kategori akan dinonaktifkan.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: isActivating ? '#28a745' : '#d33',
            cancelButtonColor: '#6c757d',
            confirmButtonText: isActivating ? 'Ya, Aktifkan!' : 'Ya, Nonaktifkan!'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('toggle-form-' + id).submit();
            }
        });
    }
</script>

@endsection
