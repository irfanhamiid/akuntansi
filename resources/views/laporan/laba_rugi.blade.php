@extends('layouts.web')

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="mb-3 text-end">
                @if (auth()->user()->isOwner())
                    <a href="{{ route('laporan-laba-rugi.export') }}" class="btn btn-success">
                        Export Excel
                    </a>
                @else
                    <a href="{{ route('laba-rugi.export') }}" class="btn btn-success">
                        Export Excel
                    </a>
                @endif
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <div class="text-center">
                        <h5 class="fw-bold mb-2">LAPORAN LABA RUGI</h5>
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
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th class="py-2">KODE & AKUN</th>
                                    <th class="text-end py-2">NILAI</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="fw-bold">
                                    <td colspan="2" class="text-primary">PENDAPATAN</td>
                                </tr>
                                @forelse($pendapatan as $item)
                                    <tr>
                                        <td class="ps-4">{{ $item['kode'] }} - {{ $item['akun'] }}</td>
                                        <td class="text-end text-nowrap">Rp {{ number_format($item['nilai'], 0, ',', '.') }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="2" class="text-center text-muted">Tidak ada data pendapatan</td>
                                    </tr>
                                @endforelse
                                <tr class="fw-bold table-active">
                                    <td>TOTAL PENDAPATAN</td>
                                    <td class="text-end text-primary">Rp {{ number_format($total_p, 0, ',', '.') }}</td>
                                </tr>

                                <tr>
                                    <td colspan="2" class="py-3"></td>
                                </tr>

                                <tr class="fw-bold">
                                    <td colspan="2" class="text-danger">BEBAN</td>
                                </tr>
                                @forelse($beban as $item)
                                    <tr>
                                        <td class="ps-4">{{ $item['kode'] }} - {{ $item['akun'] }}</td>
                                        <td class="text-end text-nowrap">Rp
                                            {{ number_format(abs($item['nilai']), 0, ',', '.') }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="2" class="text-center text-muted">Tidak ada data beban</td>
                                    </tr>
                                @endforelse
                                <tr class="fw-bold table-active">
                                    <td>TOTAL BEBAN</td>
                                    <td class="text-end text-danger">Rp {{ number_format(abs($total_b), 0, ',', '.') }}
                                    </td>
                                </tr>
                            </tbody>
                            <tfoot>
                                <tr class="bg-dark text-white fw-bold shadow-sm" style="font-size: 1.1rem;">
                                    <td class="py-3">
                                        {{ $laba_bersih >= 0 ? 'LABA BERSIH' : 'RUGI BERSIH' }}
                                    </td>
                                    <td class="text-end py-3">
                                        Rp {{ number_format(abs($laba_bersih), 0, ',', '.') }}
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
