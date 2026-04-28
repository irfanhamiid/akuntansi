@extends('layouts.web')
@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between flex-wrap">
                    <div class="header-title">
                        <h4 class="card-title mb-0">Transaksi @if ($periode)
                                {{ $periode->nama_periode }}
                            @endif
                        </h4>
                    </div>
                    <div class="">
                        @if ($periode)
                            <a href="#" class=" text-center btn btn-primary btn-icon mt-lg-0 mt-md-0 mt-3"
                                data-bs-toggle="modal" data-bs-target="#tambahTransaksi">
                                <i class="btn-inner">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                    </svg>
                                </i>
                                <span>Tambah Transaksi</span>
                            </a>

                            <div class="modal fade" id="tambahTransaksi" data-bs-backdrop="static" data-bs-keyboard="false"
                                tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                                <div class="modal-dialog modal-xl">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="staticBackdropLabel">Transaksi</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                aria-label="Close"></button>
                                        </div>
                                        <form action="{{ route('transaksi.store') }}" method="POST">
                                            @csrf
                                            <div class="modal-body">
                                                <input type="hidden" value="{{ $periode->id }}" name="periode_id"
                                                    id="">
                                                <div class="row">
                                                    <div class="col-6">
                                                        <div class="form-group">
                                                            <label for="" class="form-label">Tanggal</label>
                                                            <input type="date" class="form-control" name="tanggal"
                                                                required id="">
                                                        </div>
                                                    </div>
                                                    <div class="col-6">
                                                        <div class="form-group">
                                                            <label for="" class="form-label">Nomor Bukti</label>
                                                            <input type="text" class="form-control" name="no_bukti"
                                                                id="">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-12">
                                                        <div class="form-group">
                                                            <label for="" class="form-label">Keterangan
                                                                (Opsional)</label>
                                                            <textarea name="keterangan" class="form-control" id="" cols="30" rows="2"></textarea>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-3"><label class="form-label">Akun</label></div>
                                                    <div class="col-3"><label class="form-label">Debit</label></div>
                                                    <div class="col-3"><label class="form-label">Kredit</label></div>
                                                    <div class="col-3"><label class="form-label">Aksi</label></div>
                                                </div>
                                                <div id="container-akun">
                                                    <div class="row mb-2 akun-row">
                                                        <div class="col-3">
                                                            <select name="akun_sumber[]" class="form-control" required>
                                                                @foreach ($akun_sumber as $item)
                                                                    <option value="{{ $item->id }}">
                                                                        {{ $item->nama_akun }}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                        <div class="col-3">
                                                            <input type="text" class="form-control nominal"
                                                                name="debit[]" value="0">
                                                        </div>
                                                        <div class="col-3">
                                                            <input type="text" class="form-control nominal"
                                                                name="kredit[]" value="0">
                                                        </div>
                                                        <div class="col-3"></div>
                                                    </div>

                                                    <div class="row mb-2 akun-row">
                                                        <div class="col-3">
                                                            <select name="akun_sumber[]" class="form-control" required>
                                                                @foreach ($akun_sumber as $item)
                                                                    <option value="{{ $item->id }}">
                                                                        {{ $item->nama_akun }}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                        <div class="col-3">
                                                            <input type="text" class="form-control nominal"
                                                                name="debit[]" value="0">
                                                        </div>
                                                        <div class="col-3">
                                                            <input type="text" class="form-control nominal"
                                                                name="kredit[]" value="0">
                                                        </div>
                                                        <div class="col-3"></div>
                                                    </div>
                                                </div>

                                                <div class="row mb-4">
                                                    <div class="col-12">
                                                        <button type="button" class="btn btn-sm btn-success"
                                                            id="add-row">+ Tambah Akun</button>
                                                    </div>
                                                </div>

                                                <div class="text-start">
                                                    <button type="submit" class="btn btn-primary">Simpan</button>
                                                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal"
                                                        aria-label="Close">Batal</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="akun" class="table">
                            <thead>
                                <tr>
                                    <th style="width: 5%">#</th>
                                    <th>Tanggal</th>
                                    <th>Akun</th>
                                    <th>Keterangan</th>
                                    <th style="width: 15%">Opsi</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <div class="modal fade" id="editTransaksiModal" tabindex="-1">
        <div class="modal-dialog modal-xl">
            <form id="formEditTransaksi" method="POST">
                @csrf
                @method('PUT')

                <div class="modal-content">
                    <div class="modal-header">
                        <h5>Edit Transaksi</h5>
                    </div>

                    <div class="modal-body">
                        <div class="row">
                            <div class="col-6">
                                <div class="form-group">
                                    <label for="" class="form-label">Tanggal</label>
                                    <input type="date" class="form-control" name="tanggal" required id="">
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-group">
                                    <label for="" class="form-label">Nomor Bukti</label>
                                    <input type="text" class="form-control" name="no_bukti" id="">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12">
                                <div class="form-group">
                                    <label for="" class="form-label">Keterangan
                                        (Opsional)</label>
                                    <textarea name="keterangan" class="form-control" id="" cols="30" rows="2"></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-3"><label class="form-label">Akun</label></div>
                            <div class="col-3"><label class="form-label">Debit</label></div>
                            <div class="col-3"><label class="form-label">Kredit</label></div>
                            <div class="col-3"><label class="form-label">Aksi</label></div>
                        </div>
                        <div id="container-akun">
                            <div class="row mb-2 akun-row">
                                <div class="col-3">
                                    <select name="akun_sumber[]" class="form-control" required>
                                        @foreach ($akun_sumber as $item)
                                            <option value="{{ $item->id }}">
                                                {{ $item->nama_akun }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-3">
                                    <input type="text" class="form-control nominal" name="debit[]" value="0">
                                </div>
                                <div class="col-3">
                                    <input type="text" class="form-control nominal" name="kredit[]" value="0">
                                </div>
                                <div class="col-3"></div>
                            </div>

                            <div class="row mb-2 akun-row">
                                <div class="col-3">
                                    <select name="akun_sumber[]" class="form-control" required>
                                        @foreach ($akun_sumber as $item)
                                            <option value="{{ $item->id }}">
                                                {{ $item->nama_akun }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-3">
                                    <input type="text" class="form-control nominal" name="debit[]" value="0">
                                </div>
                                <div class="col-3">
                                    <input type="text" class="form-control nominal" name="kredit[]" value="0">
                                </div>
                                <div class="col-3"></div>
                            </div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-12">
                                <button type="button" class="btn btn-sm btn-success" id="add-row">+ Tambah
                                    Akun</button>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Simpan</button>
                        <button type="button" class="btn btn-danger" data-bs-dismiss="modal"
                            aria-label="Close">Batal</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
@push('scripts')
    <script>
        $(document).on('click', '.btn-edit', function() {
            const url = $(this).data('fetch');
            const modal = $($(this).data('target'));
            const container = modal.find('#container-edit-akun');

            $.get(url, function(data) {
                // 1. Isi data basic
                modal.find('input[name="tanggal"]').val(data.jurnal.tanggal);
                modal.find('input[name="no_bukti"]').val(data.jurnal.no_bukti);
                modal.find('textarea[name="keterangan"]').val(data.jurnal.keterangan);
                modal.find('form').attr('action', '/transaksi/' + data.id);

                // 2. Kosongkan container akun sebelum diisi
                container.empty();

                // 3. Looping item jurnal dari database
                data.jurnal.items.forEach(function(item, index) {
                    let isRequired = (index < 2); // 2 baris pertama ga ada tombol hapus
                    let btnHapus = isRequired ? '' :
                        '<button type="button" class="btn btn-danger btn-sm remove-row">Hapus</button>';

                    // Format nominal ke ribuan
                    let debitFormatted = formatRupiah(item.debit.toString());
                    let kreditFormatted = formatRupiah(item.kredit.toString());

                    let row = `
            <div class="row mb-2 akun-row">
                <div class="col-3">
                    <select name="akun_sumber[]" class="form-control" required>
                        @foreach ($akun_sumber as $akun)
                            <option value="{{ $akun->id }}" ${item.akun_id == {{ $akun->id }} ? 'selected' : ''}>
                                {{ $akun->nama_akun }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-3">
                    <input type="text" class="form-control nominal" name="debit[]" value="${debitFormatted}">
                </div>
                <div class="col-3">
                    <input type="text" class="form-control nominal" name="kredit[]" value="${kreditFormatted}">
                </div>
                <div class="col-3">${btnHapus}</div>
            </div>`;

                    container.append(row);
                });

                modal.modal('show');
            });
        });
        $(function() {
            $('#akun').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('transaksi.data') }}",
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'tanggal',
                        name: 'tanggal'
                    },
                    {
                        data: 'akun',
                        name: 'akun'
                    },
                    {
                        data: 'keterangan',
                        name: 'keterangan'
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
                    }
                ]
            });
        });
    </script>
    <script>
        function formatRupiah(angka) {
            var number_string = angka.replace(/[^,\d]/g, '').toString(),
                split = number_string.split(','),
                sisa = split[0].length % 3,
                rupiah = split[0].substr(0, sisa),
                ribuan = split[0].substr(sisa).match(/\d{3}/gi);

            if (ribuan) {
                separator = sisa ? '.' : '';
                rupiah += separator + ribuan.join('.');
            }

            return split[1] != undefined ? rupiah + ',' + split[1] : rupiah;
        }

        $(document).ready(function() {
            $('#add-row').click(function() {
                var newRow = `
<div class="row mb-2 akun-row">
    <div class="col-3">
        <select name="akun_sumber[]" class="form-control" required>
            @foreach ($akun_sumber as $item)
                <option value="{{ $item->id }}">{{ $item->nama_akun }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-3">
        <input type="text" class="form-control nominal" name="debit[]" value="0">
    </div>
    <div class="col-3">
        <input type="text" class="form-control nominal" name="kredit[]" value="0">
    </div>
    <div class="col-3">
        <button type="button" class="btn btn-danger btn-sm remove-row">Hapus</button>
    </div>
</div>`;

                $('#container-akun').append(newRow);
            });

            $(document).on('click', '.remove-row', function() {
                $(this).closest('.akun-row').remove();
            });
        });
    </script>
    <script>
        $(document).ready(function() {
            $(document).on('keyup', '.nominal', function() {
                $(this).val(formatRupiah($(this).val()));
            });

            $('form').on('submit', function() {
                $('.nominal').each(function() {
                    var plain = $(this).val().replace(/\./g, '');
                    $(this).val(plain);
                });
            });
        });
    </script>
@endpush
