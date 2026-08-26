@extends('layouts.admin')

@section('title', 'Edit Mata Kuliah')

@section('page-icon', 'fa-pencil-square-o')
@section('page-title', 'Edit Mata Kuliah')
@section('page-description', 'Memperbarui data mata kuliah yang sudah ada')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.courses.index') }}">Mata Kuliah</a></li>
    <li class="breadcrumb-item active">Edit</li>
@endsection

@section('menu-courses', 'active')

@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="tile p-3 p-md-4">
                <div class="tile-body">
                    <form id="courseForm" action="{{ route('admin.courses.update', $course->id) }}" method="POST"
                        novalidate>
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-12 col-lg-6">
                                <div class="form-group">
                                    <label class="control-label">Program Studi <span class="text-danger">*</span></label>
                                    <select class="form-control select2 @error('study_program_id') is-invalid @enderror"
                                        name="study_program_id" id="study_program_id" style="width: 100%;">
                                        <option value="" disabled>-- Pilih Program Studi --</option>
                                        @foreach ($studyPrograms as $sp)
                                            <option value="{{ $sp->id }}" data-code="{{ $sp->program_code }}"
                                                {{ old('study_program_id', $course->study_program_id) == $sp->id ? 'selected' : '' }}>
                                                {{ $sp->program_name }} ({{ $sp->degree_level ?? 'S1' }})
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
                                    <label class="control-label">Kode Mata Kuliah <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <input class="form-control @error('course_code') is-invalid @enderror"
                                            type="text" name="course_code" id="course_code"
                                            value="{{ old('course_code', $course->course_code) }}"
                                            placeholder="Masukkan kode mata kuliah (Contoh: MKIF12345)">
                                        <div class="input-group-append">
                                            <button class="btn btn-outline-primary" type="button" id="btnGenerateCode"
                                                title="Generate Kode Otomatis">
                                                <i class="fa fa-magic"></i>
                                            </button>
                                        </div>
                                        @error('course_code')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12 col-lg-6">
                                <div class="form-group">
                                    <label class="control-label">Nama Mata Kuliah <span class="text-danger">*</span></label>
                                    <input class="form-control @error('course_name') is-invalid @enderror" type="text"
                                        name="course_name" value="{{ old('course_name', $course->course_name) }}"
                                        placeholder="Masukkan nama mata kuliah lengkap">
                                    @error('course_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-12 col-lg-6">
                                <div class="form-group">
                                    <label class="control-label">Semester <span class="text-danger">*</span></label>
                                    <input class="form-control @error('semester') is-invalid @enderror" type="number"
                                        min="1" max="14" name="semester"
                                        value="{{ old('semester', $course->semester) }}" placeholder="Contoh: 1, 2, 3">
                                    @error('semester')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12 col-sm-6 col-md-4">
                                <div class="form-group">
                                    <label class="control-label">Jumlah SKS <span class="text-danger">*</span></label>
                                    <input class="form-control @error('credits') is-invalid @enderror" type="number"
                                        min="1" max="10" name="credits"
                                        value="{{ old('credits', $course->credits) }}" placeholder="Contoh: 2, 3, 4">
                                    @error('credits')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-12 col-sm-6 col-md-4">
                                <div class="form-group">
                                    <label class="control-label">Kuota Kebutuhan <span class="text-danger">*</span></label>
                                    <input class="form-control @error('quota_needed') is-invalid @enderror" type="number"
                                        min="0" name="quota_needed"
                                        value="{{ old('quota_needed', $course->quota_needed) }}"
                                        placeholder="Masukkan kuota kebutuhan">
                                    @error('quota_needed')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-12 col-sm-12 col-md-4">
                                <div class="form-group">
                                    <label class="control-label">Status Mata Kuliah <span
                                            class="text-danger">*</span></label>
                                    <select class="form-control @error('is_active') is-invalid @enderror" name="is_active"
                                        id="is_active">
                                        <option value="1"
                                            {{ old('is_active', $course->is_active ? '1' : '0') == '1' ? 'selected' : '' }}>
                                            Aktif</option>
                                        <option value="0"
                                            {{ old('is_active', $course->is_active ? '1' : '0') == '0' ? 'selected' : '' }}>
                                            Tidak Aktif</option>
                                    </select>
                                    @error('is_active')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="tile-footer border-top pt-3 mt-3">
                            <div class="row no-gutters m-n1">
                                <div class="col-12 col-sm-auto p-1">
                                    <button class="btn btn-primary btn-block" type="submit">
                                        <i class="fa fa-fw fa-lg fa-check-circle"></i>Perbarui
                                    </button>
                                </div>
                                <div class="col-12 col-sm-auto p-1">
                                    <button class="btn btn-warning btn-block text-white" type="button"
                                        id="btnResetForm">
                                        <i class="fa fa-fw fa-lg fa-refresh"></i>Reset
                                    </button>
                                </div>
                                <div class="col-12 col-sm-auto p-1">
                                    <a class="btn btn-secondary btn-block" href="{{ route('admin.courses.index') }}">
                                        <i class="fa fa-fw fa-lg fa-times-circle"></i>Batal
                                    </a>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @include('components.ui.warning-modal')
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            let initialStudyProgramId = $('#study_program_id').val();

            $('#study_program_id').on('change', function() {
                const currentSelected = $(this).val();
                if (currentSelected !== initialStudyProgramId) {
                    $('#course_code').val('');
                }
            });

            $('#btnGenerateCode').on('click', function() {
                const selectedOption = $('#study_program_id').find(':selected');
                const programCode = selectedOption.data('code');

                if (!programCode) {
                    showWarningModal({
                        title: 'Pilih Program Studi!',
                        text: 'Silakan pilih Program Studi terlebih dahulu sebelum membuat Kode Mata Kuliah otomatis.'
                    });
                    return;
                }

                const randomDigits = Math.floor(10000 + Math.random() * 90000);
                const generatedCode = `MK${programCode.toUpperCase()}${randomDigits}`;

                $('#course_code').val(generatedCode);
            });

            $('#btnResetForm').on('click', function() {
                $('#courseForm')[0].reset();
                if ($.fn.select2) {
                    $('#study_program_id').trigger('change.select2');
                }
            });
        });
    </script>
@endpush
