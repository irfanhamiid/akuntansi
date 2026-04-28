@extends('layouts.web')
@section('content')
    <div class="row">
        <div class="col-12">
            <div class="mb-3 text-end">
                <a href="{{ route('jurnal-umum.export') }}" class="btn btn-success">
                    Export Excel
                </a>
            </div>
            <div class="card">
                <div class="card-header bg-white py-3">
                    <div class="text-center">
                        <h5 class="fw-bold mb-2">JURNAL UMUM</h5>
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
                        <table id="jurnal-umum" class="table table-bordered">
                            <thead>
                                <tr>
                                    <th rowspan="2" class="align-middle">Tanggal</th>
                                    <th rowspan="2" class="align-middle">No Bukti</th>
                                    <th colspan="2" class="text-center">Akun</th>
                                    <th rowspan="2" class="align-middle">Kode Akun</th>
                                    <th rowspan="2" class="align-middle">Debit</th>
                                    <th rowspan="2" class="align-middle">Kredit</th>
                                </tr>
                                <tr>
                                    <th></th>
                                    <th></th>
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
            $('#jurnal-umum').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('jurnal-umum.data') }}",
                ordering: false, // Penting: Biarkan urutan sesuai dari Controller agar tidak pecah
                columns: [{
                        data: 'tanggal',
                        name: 'tanggal'
                    },
                    {
                        data: 'no_bukti',
                        name: 'no_bukti'
                    },
                    {
                        data: 'akun',
                        render: function(data, type, row) {
                            // Indentasi otomatis untuk akun Kredit agar rapi secara akuntansi
                            return row.kredit != '-' ?
                                `<span style="padding-left: 30px;">${data}</span>` :
                                `<strong>${data}</strong>`;
                        }
                    },
                    {
                        data: 'akun', // Sesuaikan dengan header lo, ini kolom buat nama akun (debit/kredit)
                        visible: false // Sembunyikan salah satu kalau lo cuma mau 1 kolom akun gabungan
                    },
                    {
                        data: 'kode',
                        name: 'kode'
                    },
                    {
                        data: 'debit',
                        className: 'text-end'
                    },
                    {
                        data: 'kredit',
                        className: 'text-end'
                    },
                ],
                drawCallback: function(settings) {
                    var api = this.api();
                    var rows = api.rows({
                        page: 'current'
                    }).nodes();
                    var lastNoBukti = null;

                    api.rows({
                        page: 'current'
                    }).every(function(rowIdx, tableLoop, rowLoop) {
                        var data = this.data();
                        var node = $(rows).eq(rowLoop);

                        // 1. Logika Grouping: Jika No Bukti sama dengan baris atasnya, kosongkan Tanggal & No Bukti
                        if (lastNoBukti === data.no_bukti) {
                            node.find('td:eq(0)').html(''); // Kosongkan Tanggal
                            node.find('td:eq(1)').html(''); // Kosongkan No Bukti
                        } else {
                            // Baris pertama dari jurnal baru, kasih border atas biar tegas pemisahnya
                            node.css('border-top', '2px solid #333');
                        }

                        // 2. Logika Keterangan: Cek apakah baris ini adalah item TERAKHIR dari jurnal tersebut
                        // Kita cek data baris setelahnya (next row)
                        var nextRowData = api.row(rowIdx + 1).data();

                        if (!nextRowData || nextRowData.no_bukti !== data.no_bukti) {
                            // Jika tidak ada baris lagi atau jurnal berikutnya beda no_bukti,
                            // selipkan baris keterangan di bawah baris ini
                            var keteranganRow = `
                        <tr class="bg-light">
                            <td colspan="2" style="border:none"></td>
                            <td colspan="5" class="text-muted" style="font-style: italic; font-size: 0.85rem;">
                                (${data.keterangan})
                            </td>
                        </tr>`;
                            node.after(keteranganRow);
                        }

                        lastNoBukti = data.no_bukti;
                    });
                }
            });
        });
    </script>
@endpush
