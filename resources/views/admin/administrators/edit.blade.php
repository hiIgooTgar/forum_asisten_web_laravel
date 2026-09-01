@extends('layouts.admin')

@section('title', 'Edit Administrator')

@section('page-icon', 'fa-users')
@section('page-title', 'Edit Administrator')
@section('page-description', 'Mengubah data administrator yang ada di dalam sistem')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.data-administrators.index') }}">Administrator</a></li>
    <li class="breadcrumb-item active">Edit</li>
@endsection

@section('menu-administrators-parent', 'active is-expanded')
@section('menu-administrators', 'active')

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="tile p-3 p-md-4">
                <div class="tile-body">
                    <form action="{{ route('admin.data-administrators.update', $administrator->id) }}" method="POST"
                        id="adminForm" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-12 col-md-6">
                                <div class="form-group mb-3">
                                    <label class="control-label">Username <span class="text-danger">*</span></label>
                                    <input class="form-control @error('username') is-invalid @enderror" type="text"
                                        name="username" value="{{ old('username', $administrator->username) }}"
                                        placeholder="Masukkan username">
                                    @error('username')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-12 col-md-6">
                                <div class="form-group mb-3">
                                    <label class="control-label">Nama Lengkap <span class="text-danger">*</span></label>
                                    <input class="form-control @error('full_name') is-invalid @enderror" type="text"
                                        name="full_name" value="{{ old('full_name', $administrator->full_name) }}"
                                        placeholder="Masukkan nama lengkap">
                                    @error('full_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12 col-md-6">
                                <div class="form-group mb-3">
                                    <label class="control-label">Email <span class="text-danger">*</span></label>
                                    <input class="form-control @error('email') is-invalid @enderror" type="email"
                                        name="email" value="{{ old('email', $administrator->email) }}"
                                        placeholder="Masukkan alamat email">
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-12 col-md-6">
                                <div class="form-group mb-3">
                                    <label class="control-label">Role <span class="text-danger">*</span></label>
                                    <select name="role" id="role"
                                        class="form-control select2 @error('role') is-invalid @enderror">
                                        <option value="" disabled>-- Pilih Role --</option>
                                        <option value="admin"
                                            {{ old('role', $administrator->role) == 'admin' ? 'selected' : '' }}>Admin
                                        </option>
                                        <option value="treasurer"
                                            {{ old('role', $administrator->role) == 'treasurer' ? 'selected' : '' }}>
                                            Treasurer</option>
                                        <option value="secretary"
                                            {{ old('role', $administrator->role) == 'secretary' ? 'selected' : '' }}>
                                            Secretary</option>
                                        <option value="sdm"
                                            {{ old('role', $administrator->role) == 'sdm' ? 'selected' : '' }}>SDM</option>
                                    </select>
                                    @error('role')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12 col-md-6">
                                <div class="form-group mb-3">
                                    <label class="control-label">Password <small class="text-muted">(Kosongkan jika tidak
                                            ingin diubah)</small></label>
                                    <div class="input-group">
                                        <input class="form-control @error('password') is-invalid @enderror" type="password"
                                            name="password" id="password"
                                            placeholder="Masukkan password baru (min. 8 karakter)">
                                        <div class="input-group-append">
                                            <button class="btn btn-outline-primary toggle-password" type="button"
                                                data-target="#password">
                                                <i class="fa fa-eye"></i>
                                            </button>
                                        </div>
                                        @error('password')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="col-12 col-md-6">
                                <div class="form-group mb-3">
                                    <label class="control-label">Konfirmasi Password</label>
                                    <div class="input-group">
                                        <input class="form-control" type="password" name="password_confirmation"
                                            id="password_confirmation" placeholder="Ulangi password baru">
                                        <div class="input-group-append">
                                            <button class="btn btn-outline-primary toggle-password" type="button"
                                                data-target="#password_confirmation">
                                                <i class="fa fa-eye"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12 col-md-6">
                                <div class="form-group mb-3">
                                    <label class="control-label">Status Akun <span class="text-danger">*</span></label>
                                    <select name="is_active" id="is_active"
                                        class="form-control @error('is_active') is-invalid @enderror">
                                        <option value="1"
                                            {{ old('is_active', (string) $administrator->is_active) == '1' ? 'selected' : '' }}>
                                            Aktif
                                        </option>
                                        <option value="0"
                                            {{ old('is_active', (string) $administrator->is_active) == '0' ? 'selected' : '' }}>
                                            Non-Aktif
                                        </option>
                                    </select>
                                    @error('is_active')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-12 col-md-6">
                                <x-ui.image-cropper name="profile" label="Foto Profil" aspectRatio="1"
                                    previewSize="140px" placeholderText="Belum ada foto" :currentImage="$administrator->profile"
                                    defaultImage="storage/profile-administrators/profile-default.jpg" />
                            </div>
                        </div>

                        <div class="tile-footer d-flex flex-wrap align-items-center mt-3" style="gap: 10px;">
                            <button class="btn btn-primary" type="submit">
                                <i class="fa fa-fw fa-lg fa-check-circle"></i>Perbarui
                            </button>
                            <button class="btn btn-warning text-white" type="button" id="btnResetForm">
                                <i class="fa fa-fw fa-lg fa-refresh"></i>Reset
                            </button>
                            <a class="btn btn-secondary" href="{{ route('admin.data-administrators.index') }}">
                                <i class="fa fa-fw fa-lg fa-times-circle"></i>Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const adminForm = document.getElementById('adminForm');
            const btnResetForm = document.getElementById('btnResetForm');

            const initialProfileImage =
                "{{ empty($administrator->profile) || str_contains($administrator->profile, 'profile-default.jpg') ? asset('storage/profile-administrators/profile-default.jpg') : asset('storage/' . $administrator->profile) }}";
            const isInitiallyDefault =
                {{ empty($administrator->profile) || str_contains($administrator->profile, 'profile-default.jpg') ? 'true' : 'false' }};
            const defaultImageSrc = "{{ asset('storage/profile-administrators/profile-default.jpg') }}";

            document.addEventListener('click', function(e) {
                if (e.target.closest('#profile_btn_remove')) {
                    document.getElementById('profile_file_input').value = '';
                    document.getElementById('profile_base64').value = '';
                    document.getElementById('profile_is_removed').value = '1';
                    document.getElementById('profile_preview').src = defaultImageSrc;
                    document.getElementById('profile_btn_remove').style.display = 'none';
                }
            });

            if (btnResetForm) {
                btnResetForm.addEventListener('click', function() {
                    adminForm.reset();
                    if (typeof $ !== 'undefined' && $.fn.select2) {
                        $('#role').trigger('change');
                    }

                    document.getElementById('profile_file_input').value = '';
                    document.getElementById('profile_base64').value = '';
                    document.getElementById('profile_is_removed').value = '0';
                    document.getElementById('profile_preview').src = initialProfileImage;
                    document.getElementById('profile_btn_remove').style.display = isInitiallyDefault ?
                        'none' : 'inline-block';
                });
            }
        });
    </script>
@endpush
