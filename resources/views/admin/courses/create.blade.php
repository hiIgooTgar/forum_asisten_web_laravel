@extends('layouts.admin')

@section('title', 'Tambah Mata Kuliah')

@section('page-icon', 'fa-book')
@section('page-title', 'Tambah Mata Kuliah')
@section('page-description', 'Menambahkan data mata kuliah baru ke dalam sistem')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.courses.index') }}">Mata Kuliah</a></li>
    <li class="breadcrumb-item active">Tambah</li>
@endsection

@section('menu-courses', 'active')

@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="tile p-3 p-md-4">
                <div class="tile-body">
                    <form action="{{ route('admin.courses.store') }}" method="POST" novalidate>
                        @csrf

                        <div class="row">
                            <div class="col-12 col-lg-6">
                                <div class="form-group">
                                    <label class="control-label">Program Studi <span class="text-danger">*</span></label>
                                    <select class="form-control select2 @error('study_program_id') is-invalid @enderror"
                                        name="study_program_id" id="study_program_id" style="width: 100%;">
                                        <option value="" disabled selected>-- Pilih Program Studi --</option>
                                        @foreach ($studyPrograms as $sp)
                                            <option value="{{ $sp->id }}" data-code="{{ $sp->program_code }}"
                                                {{ old('study_program_id') == $sp->id ? 'selected' : '' }}>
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
                                            value="{{ old('course_code') }}"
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
                                        name="course_name" value="{{ old('course_name') }}"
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
                                        min="1" max="14" name="semester" value="{{ old('semester') }}"
                                        placeholder="Contoh: 1, 2, 3">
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
                                        min="1" max="10" name="credits" value="{{ old('credits') }}"
                                        placeholder="Contoh: 2, 3, 4">
                                    @error('credits')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-12 col-sm-6 col-md-4">
                                <div class="form-group">
                                    <label class="control-label">Kuota Kebutuhan <span class="text-danger">*</span></label>
                                    <input class="form-control @error('quota_needed') is-invalid @enderror" type="number"
                                        min="0" name="quota_needed" value="{{ old('quota_needed', 0) }}"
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
                                        <option value="1" {{ old('is_active', '1') == '1' ? 'selected' : '' }}>Aktif
                                        </option>
                                        <option value="0" {{ old('is_active') == '0' ? 'selected' : '' }}>Tidak Aktif
                                        </option>
                                    </select>
                                    @error('is_active')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="tile-footer d-flex flex-wrap align-items-center" style="gap: 10px;">
                            <button class="btn btn-primary" type="submit">
                                <i class="fa fa-fw fa-lg fa-check-circle"></i>Simpan
                            </button>
                            <a class="btn btn-secondary" href="{{ route('admin.courses.index') }}">
                                <i class="fa fa-fw fa-lg fa-times-circle"></i>Batal
                            </a>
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
            $('#study_program_id').on('change', function() {
                $('#course_code').val('');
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
        });
    </script>
@endpush
