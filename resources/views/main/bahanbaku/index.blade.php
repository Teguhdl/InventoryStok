@extends('main.layout.master')
@section('content')

<section class="section">
    <div class="section-header">
        <h1>Master Data Bahan Baku</h1>
    </div>
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="d-flex justify-content-end mt-3 mr-4">
                    <a href="{{ route('bahan-baku.create') }}" class="btn btn-primary">Tambah Data Bahan Baku</a>
                </div>
                <div class="card-body">
                    @if ($bahanbaku->isNotEmpty())
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>ID Bahan Baku</th>
                                    <th>Nama Bahan Baku</th>
                                    <th>Kategori</th>
                                    <!-- <th>Stok</th> -->
                                    <th>Satuan</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($bahanbaku as $item)
                                    <tr>
                                        <td>{{ $item->id_bahan_baku }}</td>
                                        <td>{{ $item->nama_bahan_baku }}</td>
                                        <td>{{ $item->kategori->nama_kategori_bahan_baku ?? 'Tidak Diketahui' }}</td>
                                        <!-- <td>{{ $item->stok_bahan_baku }}</td> -->
                                        <td>{{ $item->tipe_bahan_baku }}</td>
                                       <td>
                                            <a href="{{ route('bahan-baku.edit', $item->id_bahan_baku) }}" class="btn btn-warning">Edit</a>
                                            <form id="toggle-form-{{ $item->id_bahan_baku }}" action="{{ route('bahan-baku.destroy', $item->id_bahan_baku) }}" method="POST" style="display:inline;">
                                                @csrf
                                                @method('DELETE')
                                                @if($item->is_active)
                                                    <button type="button" class="btn btn-danger" onclick="confirmToggle({{ $item->id_bahan_baku }}, false)">Nonaktifkan</button>
                                                @else
                                                    <button type="button" class="btn btn-success" onclick="confirmToggle({{ $item->id_bahan_baku }}, true)">Aktifkan</button>
                                                @endif
                                            </form>
                                        </td>

                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <div class="alert alert-warning text-center">
                            Tidak ada data bahan baku.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    function confirmToggle(id, isActivating) {
        const title = isActivating ? 'Aktifkan Bahan Baku?' : 'Nonaktifkan Bahan Baku?';
        const text = isActivating ? "Data akan diaktifkan kembali." : "Data akan dinonaktifkan.";
        const confirmText = isActivating ? 'Ya, Aktifkan!' : 'Ya, Nonaktifkan!';

        Swal.fire({
            title: title,
            text: text,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: isActivating ? '#28a745' : '#d33',
            cancelButtonColor: '#6c757d',
            confirmButtonText: confirmText
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('toggle-form-' + id).submit();
            }
        });
    }
</script>


@endsection
