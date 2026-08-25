@extends('layouts.admin')

@section('title', 'Edit Kelas')

@section('page-icon', 'fa-pencil-square-o')
@section('page-title', 'Edit Kelas')
@section('page-description', 'Mengevaluasi atau memperbarui data kelas / group class')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.class-groups.index') }}">Kelas</a></li>
    <li class="breadcrumb-item active">Edit</li>
@endsection

@section('menu-class-groups', 'active')

@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="tile p-3 p-md-4">
                <div class="tile-body">
                    <form action="{{ route('admin.class-groups.update', $classGroup->id) }}" method="POST" novalidate>
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-12 col-lg-6">
                                <div class="form-group">
                                    <label class="control-label">Program Studi <span class="text-danger">*</span></label>
                                    <select class="form-control select2 @error('study_program_id') is-invalid @enderror" 
                                            name="study_program_id" id="study_program_id" style="width: 100%;">
                                        <option value="" disabled>-- Pilih Program Studi --</option>
                                        @foreach ($studyPrograms as $program)
                                            <option value="{{ $program->id }}" 
                                                {{ old('study_program_id', $classGroup->study_program_id) == $program->id ? 'selected' : '' }}>
                                                {{ $program->program_name }} ({{ $program->degree_level }})
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('study_program_id')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-12 col-lg-6">
                                <div class="form-group">
                                    <label class="control-label">Nama Kelas <span class="text-danger">*</span></label>
                                    <input class="form-control @error('class_name') is-invalid @enderror" type="text"
                                        name="class_name" value="{{ old('class_name', $classGroup->class_name) }}"
                                        placeholder="Masukkan nama kelas (Contoh: 21IF01, 22SI02)">
                                    @error('class_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12 col-lg-6">
                                <div class="form-group">
                                    <label class="control-label">Tahun Akademik <span class="text-danger">*</span></label>
                                    <input class="form-control @error('academic_year') is-invalid @enderror" type="text"
                                        name="academic_year" value="{{ old('academic_year', $classGroup->academic_year) }}"
                                        placeholder="Contoh: 2023/2024">
                                    @error('academic_year')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-12 col-lg-6">
                                <div class="form-group">
                                    <label class="control-label">Status Kelas <span class="text-danger">*</span></label>
                                    <select class="form-control @error('is_active') is-invalid @enderror" name="is_active" id="is_active">
                                        <option value="1" {{ old('is_active', $classGroup->is_active) == '1' || old('is_active', $classGroup->is_active) === true ? 'selected' : '' }}>Aktif</option>
                                        <option value="0" {{ old('is_active', $classGroup->is_active) == '0' || old('is_active', $classGroup->is_active) === false ? 'selected' : '' }}>Tidak Aktif</option>
                                    </select>
                                    @error('is_active')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="tile-footer d-flex flex-wrap align-items-center" style="gap: 10px;">
                            <button class="btn btn-primary" type="submit">
                                <i class="fa fa-fw fa-lg fa-check-circle"></i>Perbarui
                            </button>
                            <a class="btn btn-secondary" href="{{ route('admin.class-groups.index') }}">
                                <i class="fa fa-fw fa-lg fa-times-circle"></i>Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
