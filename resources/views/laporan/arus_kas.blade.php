@extends('layouts.web')

@section('content')
    <div class="row justify-content-center">
        <div class="col-12">
            <div class="card-header d-flex justify-content-end mb-3">
                @if (auth()->user()->isOwner())
                    <a href="{{ route('laporan-arus-kas.export') }}" class="btn btn-success">
                        Export Excel
                    </a>
                @else
                    <a href="{{ route('arus-kas.export') }}" class="btn btn-success">
                        Export Excel
                    </a>
                @endif
            </div>
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3 text-center">
                    <h5 class="fw-bold mb-2">LAPORAN ARUS KAS</h5>
                    @php
                        $perusahaan = DB::table('perusahaans')
                            ->where('id', Auth::user()->perusahaan_id)
                            ->first();
                    @endphp
                    <h5 class="fw-bold mb-2">{{ $perusahaan->nama_perusahaan }}</h5>
                    <p class="text-muted mb-2">Metode: Tidak Langsung</p>
                    <p class="text-muted mb-0">Periode {{ $periode->nama_periode ?? '-' }}</p>
                </div>

                <div class="card-body">
                    <table class="table table-borderless">
                        <thead>
                            <tr class="fw-bold border-bottom">
                                <th colspan="2">ARUS KAS DARI AKTIVITAS OPERASI</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="fw-bold">
                                <td colspan="2" class="pt-3">Kas Masuk:</td>
                            </tr>
                            <tr>
                                <td class="ps-4">Penerimaan dari pelanggan</td>
                                <td class="text-end">Rp {{ number_format($kasMasuk['pelanggan'], 0, ',', '.') }}</td>
                            </tr>
                            <tr>
                                <td class="ps-4">Penerimaan lainnya</td>
                                <td class="text-end border-bottom">Rp {{ number_format($kasMasuk['lainnya'], 0, ',', '.') }}
                                </td>
                            </tr>
                            <tr class="fw-bold">
                                <td>TOTAL KAS MASUK</td>
                                <td class="text-end">Rp {{ number_format($kasMasuk['total'], 0, ',', '.') }}</td>
                            </tr>

                            <tr class="fw-bold">
                                <td colspan="2" class="pt-4">Kas Keluar:</td>
                            </tr>
                            <tr>
                                <td class="ps-4">Pembayaran beban</td>
                                <td class="text-end text-danger">(Rp {{ number_format($kasKeluar['beban'], 0, ',', '.') }})
                                </td>
                            </tr>
                            <tr>
                                <td class="ps-4">Pembayaran lainnya</td>
                                <td class="text-end text-danger border-bottom">(Rp
                                    {{ number_format($kasKeluar['lainnya'], 0, ',', '.') }})</td>
                            </tr>
                            <tr class="fw-bold">
                                <td>TOTAL KAS KELUAR</td>
                                <td class="text-end text-danger">(Rp {{ number_format($kasKeluar['total'], 0, ',', '.') }})
                                </td>
                            </tr>

                            <tr class="border-top border-bottom" style="border-style: dashed !important;">
                                <td class="fw-bold py-3">KAS BERSIH</td>
                                <td class="text-end fw-bold py-3">Rp {{ number_format($kasBersih, 0, ',', '.') }}</td>
                            </tr>

                            <tr>
                                <td class="fw-bold pt-4">SALDO AWAL KAS</td>
                                <td class="text-end pt-4">Rp {{ number_format($saldoAwalKas, 0, ',', '.') }}</td>
                            </tr>
                            <tr class="fw-bold text-primary" style="font-size: 1.1rem;">
                                <td>SALDO AKHIR KAS</td>
                                <td class="text-end">Rp {{ number_format($saldoAkhirKas, 0, ',', '.') }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
@endsection
