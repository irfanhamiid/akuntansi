@extends('layouts.web')
@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between flex-wrap">
                    <div class="header-title">
                        <h4 class="card-title mb-0">Periode Akuntansi</h4>
                    </div>
                    <div class="">
                        <a href="#" class=" text-center btn btn-primary btn-icon mt-lg-0 mt-md-0 mt-3"
                            data-bs-toggle="modal" data-bs-target="#tambahPeriode">
                            <i class="btn-inner">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                </svg>
                            </i>
                            <span>Tambah Periode</span>
                        </a>
                        <div class="modal fade" id="tambahPeriode" data-bs-backdrop="static" data-bs-keyboard="false"
                            tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="staticBackdropLabel">Periode Akuntansi</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Close"></button>
                                    </div>
                                    <form action="{{ route('periode.store') }}" method="POST">
                                        @csrf
                                        <div class="modal-body">
                                            <div class="form-group">
                                                <label for="" class="form-label">Nama Periode</label>
                                                <input type="text" class="form-control" name="nama_periode" required
                                                    id="">
                                            </div>
                                            <div class="form-group">
                                                <label for="" class="form-label">Tanggal Mulai</label>
                                                <input type="date" class="form-control" name="tanggal_mulai" required
                                                    id="">
                                            </div>
                                            <div class="form-group">
                                                <label for="" class="form-label">Tanggal Selesai</label>
                                                <input type="date" class="form-control" name="tanggal_selesai" required
                                                    id="">
                                            </div>
                                            <div class="form-group">
                                                <label for="" class="form-label">Status</label>
                                                <select name="status" class="form-control" id="">
                                                    <option value="open">open</option>
                                                    <option value="closed">closed</option>
                                                </select>
                                            </div>
                                            <div class="text-start">
                                                <button type="submit" class="btn btn-primary"
                                                    data-bs-dismiss="modal">Simpan</button>
                                                <button type="button" class="btn btn-danger" data-bs-dismiss="modal" aria-label="Close">Batal</button>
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
                        <table id="periode" class="table">
                            <thead>
                                <tr>
                                    <th style="width: 5%">#</th>
                                    <th>Nama Periode</th>
                                    <th>Tanggal Mulai</th>
                                    <th>Tanggal Selesai</th>
                                    <th>Status</th>
                                    <th style="width: 15%">Opsi</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <div class="modal fade" id="editPeriodeModal" tabindex="-1">
        <div class="modal-dialog">
            <form id="formEditPeriode" method="POST">
                @csrf
                @method('PUT')

                <div class="modal-content">
                    <div class="modal-header">
                        <h5>Edit Periode Akuntansi</h5>
                    </div>

                    <div class="modal-body">
                        <div class="form-group">
                            <label for="" class="form-label">Nama Periode</label>
                            <input type="text" name="nama_periode" id="edit_nama" class="form-control">
                        </div>
                        <div class="form-group">
                            <label for="" class="form-label">Tanggal Mulai</label>
                            <input type="date" class="form-control" name="tanggal_mulai" id="edit_tanggal_mulai">
                        </div>
                        <div class="form-group">
                            <label for="" class="form-label">Tanggal Selesai</label>
                            <input type="date" class="form-control" name="tanggal_selesai" id="edit_tanggal_selesai">
                        </div>
                        <div class="form-group">
                            <label for="" class="form-label">Status</label>
                            <select name="status" id="edit_status" class="form-control">
                                <option value="open">open</option>
                                <option value="closed">closed</option>
                            </select>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Simpan</button>
                        <button type="button" class="btn btn-danger" data-bs-dismiss="modal" aria-label="Close">Batal</button>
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
                modal.find('#edit_nama').val(data.nama_periode);
                modal.find('#edit_tanggal_mulai').val(data.tanggal_mulai);
                modal.find('#edit_tanggal_selesai').val(data.tanggal_selesai);
                modal.find('#edit_status').val(data.status);
                modal.find('form').attr('action', '/periode/' + data.id);
                modal.modal('show');
            });
        });
        $(function() {
            $('#periode').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('periode.data') }}",
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'nama_periode',
                        name: 'nama_periode'
                    },
                    {
                        data: 'tanggal_mulai',
                        name: 'tanggal_mulai'
                    },
                    {
                        data: 'tanggal_selesai',
                        name: 'tanggal_selesai'
                    },
                    {
                        data: 'status',
                        name: 'status'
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
