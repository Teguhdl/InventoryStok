@extends('main.layout.master')

@section('content')

<section class="section">
    <div class="section-header">
        <h1>Master Data Coa</h1>
    </div>
    <div class="row">
        <div class="col-12">
            <div class="card">
                    <div class="d-flex justify-content-end mt-3 mr-4">
                      <a href="{{ route('coa.create') }}" class="btn btn-primary">Add New COA</a>
                    </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped" id="table-1">
                            <thead>
                                <tr>
                                    <th class="text-center">#</th>
                                    <th>No Akun Coa</th>
                                    <th>Jenis Coa</th>
                                    <th>Nama Coa</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($coa as $index => $coa)
                                    <tr>
                                        <td class="text-center">{{ $index + 1 }}</td>
                                        <td>{{ $coa->no_coa }}</td>
                                        <td>{{ $coa->jenis_coa }}</td>
                                        <td>{{ $coa->nama_coa }}</td>
                                        <td>
                                            <a href="{{ route('coa.edit', $coa->id_coa) }}" class="btn btn-warning">Edit</a>
                                            <form action="{{ route('coa.destroy', $coa->id_coa) }}" method="POST" id="delete-form-{{ $coa->id_coa }}"  style="display:inline-block;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button" class="btn btn-danger" onclick="confirmDelete({{ $coa->id_coa }})">Delete</button>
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
    </div>
</section>

<script>
    function confirmDelete(id) {
        Swal.fire({
            title: 'Apakah Anda Yakin?',
            text: "Ini akan menghapus data coa yang dipilih!",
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
