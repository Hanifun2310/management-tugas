@extends('layouts.app')

@section('content')

<!-- Page Heading -->
<h1 class="h3 mb-4 text-gray-800">
<i class="fas fa-plus mr-2"></i>
{{ $title }}
</h1>
    

    <div class="card">
        <div class="card-header ">
                <a href="{{ route('user') }}" class="btn btn-sm btn-success">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Kembali</a>
        </div>
        <div class="card-body">
            <form action="{{ route('userStore') }}" method="post">
                @csrf
            <div class="row mb-2">
                <div class="col-xl-6 mb-1">
                    <label class="form-label">
                        <span class="text-danger">*</span>
                        Nama :
                    </label>
                    <input type="text" name="nama" class="form-control @error('nama') is-invalid
                    @enderror">
                    @error('nama')
                        <small class="text-danger">
                        {{ $message }}
                        </small>
                    @enderror
                </div>
                <div class="col-xl-6 ">
                    <label class="form-label">
                        <span class="text-danger">*</span>
                        Email :
                    </label>
                    <input type="email" name="email" class="form-control @error('email') is-invalid
                    @enderror">
                    @error('email')
                            <small class="text-danger">
                        {{ $message }}
                            </small>
                    @enderror
                </div>
                <div class="col-xl-12 mb-1">
                    <label class="form-label">
                        <span class="text-danger">*</span>
                        Jabatan :
                    </label>
                    <select name="jabatan" class="form-control @error('jabatan') is-invalid
                    @enderror"
                    class="form-control"> 
                        <option selected disabled>--pilin jabatan--</option>
                        <option value="Admin">Admin</option>
                        <option value="Karyawan">Karyawan</option>
                    </select>
                        @error('jabatan')
                            <small class="text-danger">
                        {{ $message }}
                            </small>
                        @enderror
                </div>
            </div>

                        <div class="row mb-2">
                <div class="col-xl-12 mb-2">
                    <label class="form-label">
                        <span class="text-danger">*</span>
                        password :
                    </label>
                    <input type="password" name="password" class="form-control @error('password') is-invalid
                    @enderror">
                    @error('password')
                    <small class="text-danger">
                        {{ $message }}
                    </small>
                    @enderror
                </div>
                <div class="col-xl-12 ">
                    <label class="form-label">
                        <span class="text-danger">*</span>
                        password komfirmasi:
                    </label>
                    <input type="password" name="password_confirmation" class="form-control @error('password') is-invalid
                    @enderror">
                    @error('password')
                    <small class="text-danger">
                        {{ $message }}
                    </small>
                    @enderror
                </div>

                <div class="mt-3 ml-2">
                    <button type="submit" class="btn btn-sm btn-primary">
                        <i class="fas fa-save mr-2">Simpan</i>
                    </button>
                </div>
                </form>
            </div>
    </div>
@endsection
