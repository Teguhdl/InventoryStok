@extends('main.layout.master')

@section('content')

<section class="section">
    <div class="section-header">
        <h1>Edit COA</h1>
    </div>
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4>Edit COA</h4>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('coa.update', $coa->id_coa) }}">
                        @csrf
                        @method('PUT')
                        <div class="form-group">
                            <label for="no_coa">No Akun COA</label>
                            <input type="text" name="no_coa" id="no_coa" class="form-control" value="{{ $coa->no_coa }}" required>
                        </div>
                        <div class="form-group">
                            <label for="nama_coa">Nama COA</label>
                            <input type="text" name="nama_coa" id="nama_coa" class="form-control" value="{{ $coa->nama_coa }}" required>
                        </div>
                        <div class="form-group">
                            <label for="jenis_coa">Jenis COA</label>
                            <input type="text" name="jenis_coa" id="jenis_coa" class="form-control" value="{{ $coa->jenis_coa }}" required>
                        </div>
                        <button type="submit" class="btn btn-primary">Save Changes</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
