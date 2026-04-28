@extends('layouts.web')
@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-white py-3">
                    <div class="text-center">
                        <h5 class="fw-bold mb-2">BUKU BESAR</h5>
                        @php
                            $perusahaan = DB::table('perusahaans')
                                ->where('id', Auth::user()->perusahaan_id)
                                ->first();
                        @endphp
                        <h5 class="fw-bold mb-2">{{ $perusahaan->nama_perusahaan }}</h5>
                        <p class="text-muted mb-0">Periode {{ $periode->nama_periode ?? '-' }}</p>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="buku-besar" class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Kelompok Akun</th>
                                    <th>Kode Akun</th>
                                    <th>Akun</th>
                                    <th>Buku Besar</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $no = 1;
                                @endphp
                                @foreach ($akun as $item)
                                    <tr>
                                        <td>{{ $no++ }}</td>
                                        <td>{{ $item->kelompok->nama_kelompok }}</td>
                                        <td>{{ $item->kode }}</td>
                                        <td>{{ $item->nama_akun }}</td>
                                        <td>
                                            <a href="{{ route('buku-besar-akun', $item->id) }}" class="btn btn-primary">Buku
                                                Besar</a>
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
@endsection
