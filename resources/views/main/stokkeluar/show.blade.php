@extends('main.layout.master')
@section('content')

<section class="section">
    <div class="section-header">
        <h1>Detail Pemakaian bahan baku</h1>
        <a href="{{ route('stok-keluar.index') }}" class="btn btn-secondary ml-auto">← Kembali</a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <h5>Tanggal: <strong>{{ \Carbon\Carbon::parse($stok->tanggal)->format('d-m-Y') }}</strong></h5>
            <p>Keterangan: {{ $stok->keterangan ?? '-' }}</p>

            <div class="table-responsive mt-4">
                <table class="table table-bordered">
                    <thead class="table">
                        <tr>
                            <th>#</th>
                            <th>Menu</th>
                            <th>Jumlah Keluar</th>
                            <th>Bahan Baku</th>
                            <th>Qty per Porsi</th>
                            <th>Total Digunakan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($stok->detail as $index => $detail)
                            @foreach ($detail->menu->bahanBaku as $i => $bahan)
                                <tr>
                                    @if ($i === 0)
                                        <td rowspan="{{ $detail->menu->bahanBaku->count() }}">{{ $index + 1 }}</td>
                                        <td rowspan="{{ $detail->menu->bahanBaku->count() }}">{{ $detail->menu->nama_menu }}</td>
                                        <td rowspan="{{ $detail->menu->bahanBaku->count() }}">{{ $detail->jumlah_keluar }}</td>
                                    @endif
                                    <td>{{ $bahan->nama_bahan_baku }}</td>
                                    <td>{{ $bahan->pivot->kuantitas_bahan_baku }}  {{ $bahan->tipe_bahan_baku }}</td>
                                    <td>{{ $detail->jumlah_keluar * $bahan->pivot->kuantitas_bahan_baku }}  {{ $bahan->tipe_bahan_baku }}</td>
                                </tr>
                            @endforeach
                        @endforeach
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</section>

@endsection
