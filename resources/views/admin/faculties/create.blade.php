@extends('layouts.admin')

@section('title', 'Tambah Fakultas')

@section('page-icon', 'fa-university')
@section('page-title', 'Tambah Fakultas')
@section('page-description', 'Menambahkan data fakultas baru ke dalam sistem')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.faculties.index') }}">Fakultas</a></li>
    <li class="breadcrumb-item active">Tambah</li>
@endsection

@section('menu-faculties', 'active')

@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="tile p-3 p-md-4">
                <div class="tile-body">
                    <form action="{{ route('admin.faculties.store') }}" method="POST">
                        @csrf

                        <div class="row">
                            <div class="col-12 col-lg-6">
                                <div class="form-group">
                                    <label class="control-label">Kode Fakultas <span class="text-danger">*</span></label>
                                    <input class="form-control @error('faculty_code') is-invalid @enderror" type="text"
                                        name="faculty_code" value="{{ old('faculty_code') }}"
                                        placeholder="Masukkan kode fakultas (Contoh: FT, FEB, FK)">
                                    @error('faculty_code')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-12 col-lg-6">
                                <div class="form-group">
                                    <label class="control-label">Nama Fakultas <span class="text-danger">*</span></label>
                                    <input class="form-control @error('faculty_name') is-invalid @enderror" type="text"
                                        name="faculty_name" value="{{ old('faculty_name') }}"
                                        placeholder="Masukkan nama fakultas lengkap">
                                    @error('faculty_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="control-label">Deskripsi</label>
                            <textarea class="form-control @error('faculty_description') is-invalid @enderror" name="faculty_description"
                                rows="4" placeholder="Masukkan deskripsi atau keterangan singkat mengenai fakultas (opsional)">{{ old('faculty_description') }}</textarea>
                            @error('faculty_description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="tile-footer d-flex flex-wrap align-items-center" style="gap: 10px;">
                            <button class="btn btn-primary" type="submit">
                                <i class="fa fa-fw fa-lg fa-check-circle"></i>Simpan
                            </button>
                            <a class="btn btn-secondary" href="{{ route('admin.faculties.index') }}">
                                <i class="fa fa-fw fa-lg fa-times-circle"></i>Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
