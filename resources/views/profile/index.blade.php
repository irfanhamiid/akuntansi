@extends('layouts.web')
@section('content')
    <div class="row justify-content-center">
        <div class="col-6">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('profile-update', $user->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="form-group">
                            <label for="" class="form-label">Nama Pengguna</label>
                            <input type="text" class="form-control" name="nama_pengguna"
                                value="{{ $user->nama_pengguna }}" readonly id="">
                        </div>
                        <div class="form-group">
                            <label for="" class="form-label">Email</label>
                            <input type="text" class="form-control" name="email" readonly value="{{ $user->email }}"
                                id="">
                        </div>
                        <div class="form-group">
                            <label for="" class="form-label">Foto</label>
                            <input type="file" class="form-control" name="file" id=""
                                accept=".jpg, .jpeg, .webp, .png">
                        </div>
                        <div class="form-group">
                            <label for="" class="form-label">Password</label>
                            <input type="password" class="form-control" name="password" id="">
                        </div>
                        <div class="form-group">
                            <button class="btn btn-primary" type="submit">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
