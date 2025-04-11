@extends('main.layout.master')

@section('content')

<section class="section">
    <div class="section-header">
        <h1>Add New COA</h1>
    </div>
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4>Create COA</h4>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('coa.store') }}">
                        @csrf
                        <div class="form-group">
                            <label for="no_coa">No Akun Coa</label>
                            <input type="text" name="no_coa" id="no_coa" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label for="nama_coa">Nama Coa</label>
                            <input type="text" name="nama_coa" id="nama_coa" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label for="jenis_coa">Jenis Coa</label>
                            <input type="text" name="jenis_coa" id="jenis_coa" class="form-control" required>
                        </div>
                        <button type="submit" class="btn btn-primary">Save</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
