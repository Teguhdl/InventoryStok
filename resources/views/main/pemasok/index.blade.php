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
                                <th>Status</th>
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
                                        @if($item->is_active)
                                            <span class="badge badge-success">Aktif</span>
                                        @else
                                            <span class="badge badge-secondary">Nonaktif</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('pemasok.edit', $item->id_pemasok) }}" class="btn btn-warning">Edit</a>
                                        <form id="toggle-form-{{ $item->id_pemasok }}" action="{{ route('pemasok.destroy', $item->id_pemasok) }}" method="POST" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" class="btn {{ $item->is_active ? 'btn-danger' : 'btn-success' }}"
                                                onclick="confirmToggle({{ $item->id_pemasok }}, {{ $item->is_active ? 'false' : 'true' }})">
                                                {{ $item->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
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
            title: isActivating ? 'Aktifkan Pemasok?' : 'Nonaktifkan Pemasok?',
            text: isActivating ? 'Pemasok akan diaktifkan kembali.' : 'Pemasok akan dinonaktifkan.',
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
