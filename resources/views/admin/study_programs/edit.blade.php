@extends('layouts.admin')

@section('title', 'Edit Program Studi')

@section('page-icon', 'fa-pencil-square-o')
@section('page-title', 'Edit Program Studi')
@section('page-description', 'Memperbarui data program studi yang terdaftar di sistem')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.study-programs.index') }}">Program Studi</a></li>
    <li class="breadcrumb-item active">Edit</li>
@endsection

@section('menu-study-programs', 'active')

@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="tile p-3 p-md-4">
                <div class="tile-body">
                    <form action="{{ route('admin.study-programs.update', $studyProgram->id) }}" method="POST" novalidate>
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-12 col-lg-6">
                                <div class="form-group">
                                    <label class="control-label">Fakultas <span class="text-danger">*</span></label>
                                    <select class="form-control select2 @error('faculty_id') is-invalid @enderror"
                                        name="faculty_id" id="faculty_id" style="width: 100%;">
                                        <option value="" disabled>-- Pilih Fakultas --</option>
                                        @foreach ($faculties as $faculty)
                                            <option value="{{ $faculty->id }}"
                                                {{ old('faculty_id', $studyProgram->faculty_id) == $faculty->id ? 'selected' : '' }}>
                                                {{ $faculty->faculty_name }} ({{ $faculty->faculty_code }})
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('faculty_id')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-12 col-lg-6">
                                <div class="form-group">
                                    <label class="control-label">Jenjang Studi <span class="text-danger">*</span></label>
                                    <select class="form-control select2 @error('degree_level') is-invalid @enderror"
                                        name="degree_level" id="degree_level" style="width: 100%;">
                                        <option value="" disabled>-- Pilih Jenjang --</option>
                                        @foreach (['D1', 'D2', 'D3', 'D4', 'S1', 'S2', 'S3'] as $level)
                                            <option value="{{ $level }}"
                                                {{ old('degree_level', $studyProgram->degree_level) == $level ? 'selected' : '' }}>
                                                {{ $level }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('degree_level')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12 col-lg-6">
                                <div class="form-group">
                                    <label class="control-label">Kode Program Studi <span
                                            class="text-danger">*</span></label>
                                    <input class="form-control @error('program_code') is-invalid @enderror" type="text"
                                        name="program_code" value="{{ old('program_code', $studyProgram->program_code) }}"
                                        placeholder="Masukkan kode prodi (Contoh: IF, SI, BD)">
                                    @error('program_code')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-12 col-lg-6">
                                <div class="form-group">
                                    <label class="control-label">Nama Program Studi <span
                                            class="text-danger">*</span></label>
                                    <input class="form-control @error('program_name') is-invalid @enderror" type="text"
                                        name="program_name" value="{{ old('program_name', $studyProgram->program_name) }}"
                                        placeholder="Masukkan nama program studi lengkap">
                                    @error('program_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="control-label">Deskripsi</label>
                            <textarea class="form-control @error('program_description') is-invalid @enderror" name="program_description"
                                rows="4" placeholder="Masukkan deskripsi atau keterangan singkat mengenai program studi (opsional)">{{ old('program_description', $studyProgram->program_description) }}</textarea>
                            @error('program_description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="tile-footer d-flex flex-wrap align-items-center" style="gap: 10px;">
                            <button class="btn btn-primary" type="submit">
                                <i class="fa fa-fw fa-lg fa-check-circle"></i>Perbarui
                            </button>
                            <a class="btn btn-secondary" href="{{ route('admin.study-programs.index') }}">
                                <i class="fa fa-fw fa-lg fa-times-circle"></i>Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
