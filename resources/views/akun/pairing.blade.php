@extends('layouts.web')
@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between flex-wrap">
                    <div class="header-title">
                        <h4 class="card-title mb-0">Pairing Akun</h4>
                    </div>
                    <div class="">
                        <a href="#" class=" text-center btn btn-primary btn-icon mt-lg-0 mt-md-0 mt-3"
                            data-bs-toggle="modal" data-bs-target="#tambahAkun">
                            <i class="btn-inner">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                </svg>
                            </i>
                            <span>Tambah Pairing</span>
                        </a>
                        <div class="modal fade" id="tambahAkun" data-bs-backdrop="static" data-bs-keyboard="false"
                            tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="staticBackdropLabel">Pairing Akun</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Close"></button>
                                    </div>
                                    <form action="{{ route('pairing.store') }}" method="POST">
                                        @csrf
                                        <div class="modal-body">
                                            <div class="form-group">
                                                <label for="" class="form-label">Akun Transaksi</label>
                                                <select name="akun_transaksi" class="form-control" id="" required>
                                                    @foreach ($akun as $item)
                                                        <option value="{{ $item->id }}">{{ $item->nama_akun }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="form-group">
                                                <label for="" class="form-label">Akun Sumber</label>
                                                <select name="akun_sumber" class="form-control" id="" required>
                                                    @foreach ($akun as $item)
                                                        <option value="{{ $item->id }}">{{ $item->nama_akun }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="text-start">
                                                <button type="submit" class="btn btn-primary"
                                                    data-bs-dismiss="modal">Simpan</button>
                                                <button type="button" class="btn btn-danger" data-bs-dismiss="modal"
                                                    aria-label="Close">Batal</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="akun" class="table">
                            <thead>
                                <tr>
                                    <th style="width: 5%">#</th>
                                    <th>Akun Transaksi</th>
                                    <th>Akun Sumber</th>
                                    <th style="width: 15%">Opsi</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <div class="modal fade" id="editPairingModal" tabindex="-1">
        <div class="modal-dialog">
            <form id="formEditPairing" method="POST">
                @csrf
                @method('PUT')

                <div class="modal-content">
                    <div class="modal-header">
                        <h5>Edit Pairing Akun</h5>
                    </div>

                    <div class="modal-body">
                        <div class="form-group">
                            <label for="" class="form-label">Akun Transaksi</label>
                            <select name="akun_transaksi" class="form-control" id="edit_akun_transaksi">
                                @foreach ($akun as $item)
                                    <option value="{{ $item->id }}">{{ $item->nama_akun }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="" class="form-label">Akun Sumber</label>
                            <select name="akun_sumber" class="form-control" id="edit_akun_sumber">
                                @foreach ($akun as $item)
                                    <option value="{{ $item->id }}">{{ $item->nama_akun }}
                                    </option>
                                @endforeach
                            </select>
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

            $.get(url, function(data) {
                modal.find('#edit_akun_transaksi').val(data.akun_transaksi);
                modal.find('#edit_akun_sumber').val(data.akun_sumber);
                modal.find('form').attr('action', '/pairing/' + data.id);
                modal.modal('show');
            });
        });
        $(function() {
            $('#akun').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('pairing.data') }}",
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'akun_transaksi.nama_akun',
                        name: 'akun_transaksi.nama_akun'
                    },
                    {
                        data: 'akun_sumber.nama_akun',
                        name: 'akun_sumber.nama_akun'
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
@endpush
