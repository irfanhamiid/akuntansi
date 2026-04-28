@extends('layouts.web')
@section('content')
    <div class="row">
        <div class="col-12">
            <div class="mb-3 text-end">
                <a href="{{ route('neraca-saldo.export') }}" class="btn btn-success">
                    Export Excel
                </a>
            </div>
            <div class="card">
                <div class="card-header bg-white py-3">
                    <div class="text-center">
                        <h5 class="fw-bold mb-2">NERACA SALDO</h5>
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
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Kode</th>
                                    <th>Akun</th>
                                    <th>Debit</th>
                                    <th>Kredit</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $totalD = 0;
                                    $totalK = 0;
                                @endphp
                                @foreach ($neracaSaldo as $row)
                                    @php
                                        $saldo = $row->total_debit - $row->total_kredit;
                                        $debit = $saldo > 0 ? $saldo : 0;
                                        $kredit = $saldo < 0 ? abs($saldo) : 0;
                                        $totalD += $debit;
                                        $totalK += $kredit;
                                    @endphp
                                    <tr>
                                        <td>{{ $row->kode }}</td>
                                        <td>{{ $row->nama_akun }}</td>
                                        <td class="text-end">{{ $debit > 0 ? number_format($debit, 0, ',', '.') : '-' }}
                                        </td>
                                        <td class="text-end">{{ $kredit > 0 ? number_format($kredit, 0, ',', '.') : '-' }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr class="fw-bold bg-light">
                                    <td colspan="2" class="text-center">TOTAL</td>
                                    <td class="text-end">{{ number_format($totalD, 0, ',', '.') }}</td>
                                    <td class="text-end">{{ number_format($totalK, 0, ',', '.') }}</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
