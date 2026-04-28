@extends('layouts.web')
@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card-header d-flex justify-content-end">
                <a href="{{ route('buku-besar.export', $akun->id) }}" class="btn btn-success">
                    Export Excel
                </a>
            </div>
            <div class="card mt-3">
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
                <div class="card-header d-flex justify-content-between flex-wrap">
                    <div class="header-title">
                        <b>Nama Akun : {{ $akun->nama_akun }}
                        </b>
                    </div>
                    <div class="header-title">
                        <b>Akun : {{ $akun->kode }}
                        </b>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="buku-besar" class="table table-bordered">
                            <thead>
                                <tr>
                                    <th colspan="4"></th>
                                    <th>SALDO AWAL</th>
                                    <th><span id="saldo-awal">0</span></th>
                                </tr>
                                <tr>
                                    <th>TANGGAL</th>
                                    <th>KETERANGAN</th>
                                    <th>NO AKUN</th>
                                    <th>DEBIT</th>
                                    <th>KREDIT</th>
                                    <th>SALDO</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@push('scripts')
    <script>
        $(function() {
            $('#buku-besar').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: "{{ route('buku-besar.data', $akun->id) }}",
                    dataSrc: function(json) {
                        $('#saldo-awal').text(json.saldo_awal);
                        return json.data;
                    }
                },
                columns: [{
                        data: 'tanggal',
                        name: 'tanggal'
                    },
                    {
                        data: 'keterangan',
                        name: 'keterangan'
                    },
                    {
                        data: 'kode',
                        name: 'kode'
                    },
                    {
                        data: 'debit',
                        name: 'debit'
                    },
                    {
                        data: 'kredit',
                        name: 'kredit'
                    },
                    {
                        data: 'saldo',
                        name: 'saldo'
                    }
                ]
            });
        });
    </script>
@endpush
