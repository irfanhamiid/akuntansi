@extends('layouts.web')
@section('content')
    @if (auth()->user()->isOwner())
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <form action="{{ route('perusahaan.update', $perusahaan->id) }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            <div class="form-group">
                                <label for="" class="form-label">Nama Perusahaan</label>
                                <input type="text" class="form-control" name="nama_perusahaan"
                                    value="{{ $perusahaan->nama_perusahaan }}" id="">
                            </div>
                            <div class="form-group">
                                <label for="" class="form-label">Tanggal Mulai Usaha</label>
                                <input type="date" class="form-control" name="tanggal_mulai_usaha"
                                    value="{{ $perusahaan->tanggal_mulai_usaha }}" id="">
                            </div>
                            <div class="form-group">
                                <label for="" class="form-label">Mata Uang</label>
                                <select name="mata_uang" class="form-control" id="">
                                    <option value="IDR">IDR (Rp.)</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="" class="form-label">Logo</label><br>
                                @if ($perusahaan->logo)
                                    <img src="{{ asset($perusahaan->logo) }}" width="120">
                                @endif
                                <input type="file" class="form-control" accept=".png,.jpg,.jpeg,.webp,.svg"
                                    name="logo" id="">
                            </div>
                            <div class="form-group">
                                <label for="" class="form-label">Nama Aplikasi</label>
                                @if ($perusahaan->nama_aplikasi)
                                    <input type="text" class="form-control" name="nama_aplikasi"
                                        value="{{ $perusahaan->nama_aplikasi }}" id="">
                                @else
                                    <input type="text" class="form-control" name="nama_aplikasi" placeholder="Sistem Akuntansi" id="">
                                @endif
                            </div>
                            <div class="form-group">
                                <button class="btn btn-primary" type="submit">Simpan</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endif
@endsection
