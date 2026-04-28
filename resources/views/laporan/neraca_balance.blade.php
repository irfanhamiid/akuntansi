@extends('layouts.web')
@section('content')
    <div class="row justify-content-center">
        <div class="col-12">
            <div class="mb-3 text-end">
                @if (auth()->user()->isOwner())
                    <a href="{{ route('laporan-neraca-balance.export') }}" class="btn btn-success">
                        Export Excel
                    </a>
                @else
                    <a href="{{ route('neraca-balance.export') }}" class="btn btn-success">
                        Export Excel
                    </a>
                @endif
            </div>
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white text-center py-4">
                    <h5 class="fw-bold mb-2">LAPORAN NERACA</h5>
                    @php
                        $perusahaan = DB::table('perusahaans')
                            ->where('id', Auth::user()->perusahaan_id)
                            ->first();
                    @endphp
                    <h5 class="fw-bold mb-2">{{ $perusahaan->nama_perusahaan }}</h5>
                    <p class="text-muted mb-0">Periode {{ $periode->nama_periode ?? '-' }}</p>
                </div>
                <div class="card-body">
                    <table class="table table-sm">
                        <thead class="table-light">
                            <tr>
                                <th colspan="2">ASET</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($aset as $row)
                                <tr>
                                    <td class="ps-4">{{ $row->kode }} - {{ $row->nama_akun }}</td>
                                    <td class="text-end">Rp {{ number_format($row->saldo, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                            <tr class="fw-bold table-info">
                                <td>TOTAL ASET</td>
                                <td class="text-end">Rp {{ number_format($totalAset, 0, ',', '.') }}</td>
                            </tr>
                        </tbody>

                        <tr>
                            <td colspan="2" class="py-3"></td>
                        </tr>

                        <thead class="table-light">
                            <tr>
                                <th colspan="2">KEWAJIBAN & EKUITAS</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="fw-bold">
                                <td colspan="2" class="ps-3 text-muted small">LIABILITAS</td>
                            </tr>
                            @foreach ($liabilitas as $row)
                                <tr>
                                    <td class="ps-4">{{ $row->kode }} - {{ $row->nama_akun }}</td>
                                    <td class="text-end">Rp {{ number_format($row->saldo, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach

                            <tr class="fw-bold">
                                <td colspan="2" class="ps-3 text-muted small">EKUITAS</td>
                            </tr>
                            @foreach ($ekuitas as $row)
                                <tr>
                                    <td class="ps-4">{{ $row->kode }} - {{ $row->nama_akun }}</td>
                                    <td class="text-end">Rp {{ number_format($row->saldo, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                            <tr>
                                <td class="ps-4 italic text-muted">Laba Tahun Berjalan (Laba Rugi)</td>
                                <td class="text-end">Rp {{ number_format($labaBersih, 0, ',', '.') }}</td>
                            </tr>

                            <tr class="fw-bold table-warning">
                                <td>TOTAL LIABILITAS & EKUITAS</td>
                                <td class="text-end">Rp {{ number_format($totalLiabilitas + $totalEkuitas, 0, ',', '.') }}
                                </td>
                            </tr>
                        </tbody>
                    </table>

                    <div class="mt-4 text-center">
                        @if (round($totalAset) == round($totalLiabilitas + $totalEkuitas))
                            <span class="badge bg-success p-2"><i class="fa fa-check-circle"></i> STATUS: BALANCE</span>
                        @else
                            <span class="badge bg-danger p-2"><i class="fa fa-exclamation-triangle"></i> STATUS: TIDAK
                                BALANCE</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
