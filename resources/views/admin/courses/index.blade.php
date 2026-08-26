@extends('layouts.admin')

@section('title', 'Data Mata Kuliah')

@section('page-icon', 'fa-book')
@section('page-title', 'Mata Kuliah')
@section('page-description', 'Manajemen data mata kuliah Universitas Amikom Purwokerto')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Mata Kuliah</li>
@endsection

@section('menu-courses', 'active')

@section('content')

    <div class="row mb-4">
        <div class="col-12">
            <div class="tile p-3 p-md-4 mb-0 border-0 shadow-sm" style="background: #ffffff;">
                <div class="d-flex flex-column flex-lg-row align-items-start align-items-lg-center justify-between gap-3">

                    <div class="d-flex flex-wrap align-items-center gap-2 w-100 w-lg-auto">
                        <a href="{{ route('admin.courses.create') }}" class="btn btn-primary flex-fill flex-lg-grow-0">
                            <i class="fa fa-plus"></i>
                            <span>Tambah Mata Kuliah</span>
                        </a>
                        <a href="{{ route('admin.courses.export.excel') }}"
                            class="btn btn-success flex-fill flex-lg-grow-0">
                            <i class="fa fa-file-excel"></i>
                            <span>Export Excel</span>
                        </a>

                        <a href="{{ route('admin.courses.export.pdf') }}" target="_blank"
                            class="btn btn-danger flex-fill flex-lg-grow-0">
                            <i class="fa fa-file-pdf"></i>
                            <span>Cetak PDF</span>
                        </a>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="tile shadow-sm border-0 p-3 p-md-4" style="overflow: hidden; background: #ffffff;">

                <div class="border-bottom d-flex align-items-center justify-content-between pb-3 pb-md-4">
                    <span class="font-weight-bold text-primary" style="font-size: 16px;">
                        Data Mata Kuliah Terdaftar
                    </span>
                    <span class="badge badge-primary-light font-weight-bold px-3 py-2" style="border-radius: 20px;">
                        Total: {{ $courses->count() }} Data
                    </span>
                </div>

                <div class="tile-body pt-3 pt-md-4">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0" id="dataTables_plugin" style="width: 100%;">
                            <thead class="bg-light text-uppercase text-muted"
                                style="font-size: 11px; letter-spacing: 0.8px;">
                                <tr>
                                    <th width="50" class="text-center py-3">No</th>
                                    <th width="120" class="py-3">Kode MK</th>
                                    <th class="py-3">Nama Mata Kuliah</th>
                                    <th class="py-3">Program Studi</th>
                                    <th width="90" class="text-center py-3">Semester</th>
                                    <th width="80" class="text-center py-3">SKS</th>
                                    <th width="90" class="text-center py-3">Kuota</th>
                                    <th width="100" class="text-center py-3">Status</th>
                                    <th width="120" class="text-center py-3">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($courses as $course)
                                    <tr>
                                        <td class="text-center align-middle font-weight-bold">{{ $loop->iteration }}</td>
                                        <td class="align-middle">
                                            <span class="badge badge-code px-2 py-1 font-weight-bold">
                                                {{ $course->course_code }}
                                            </span>
                                        </td>
                                        <td class="align-middle font-weight-bold text-dark">{{ $course->course_name }}</td>
                                        <td class="text-center align-middle">
                                            <span
                                                class="badge badge-primary px-2 py-1">{{ $course->studyProgram->program_name ?? '-' }}</span>
                                        </td>
                                        <td class="text-center align-middle font-weight-bold">{{ $course->semester }}</td>
                                        <td class="text-center align-middle font-weight-bold">{{ $course->credits }}</td>
                                        <td class="text-center align-middle font-weight-bold">{{ $course->quota_needed }}
                                        </td>
                                        <td class="text-center align-middle">
                                            @if ($course->is_active)
                                                <span class="badge badge-success px-2 py-1">Aktif</span>
                                            @else
                                                <span class="badge badge-secondary px-2 py-1">Nonaktif</span>
                                            @endif
                                        </td>
                                        <td class="text-center align-middle">
                                            <div class="d-inline-flex gap-1" style="gap: 6px;">
                                                <a class="btn btn-sm btn-action-icon btn-warning text-white"
                                                    href="{{ route('admin.courses.edit', $course->id) }}"
                                                    title="Edit Data">
                                                    <i class="fa fa-pencil" style="font-size: 14px"></i>
                                                </a>
                                                <button type="button" class="btn btn-sm btn-action-icon btn-danger"
                                                    title="Hapus Data"
                                                    onclick="showConfirmModal({
                                                            title: 'Hapus Mata Kuliah?',
                                                            text: 'Anda akan menghapus mata kuliah {{ $course->course_name }}. Tindakan ini tidak dapat dibatalkan!',
                                                            actionUrl: '{{ route('admin.courses.destroy', $course->id) }}',
                                                            method: 'DELETE'
                                                        })">
                                                    <i class="fa fa-trash" style="font-size: 14px"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="9" class="text-center text-muted py-5">
                                            <i
                                                class="fa fa-folder-open-o fa-3x mb-3 d-block opacity-50 text-primary-theme"></i>
                                            <span class="font-weight-bold">Belum ada data mata kuliah yang
                                                ditambahkan.</span>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </div>

    @include('components.ui.confirm-modal')

@endsection

@push('styles')
    <style>
        :root {
            --primary: #884bdf;
            --color-primary-combine-v2: #6125b6;
            --color-transparent-primary: rgba(97, 37, 182, 0.1);
        }

        .gap-1 {
            gap: 0.25rem !important;
        }

        .gap-2 {
            gap: 0.5rem !important;
        }

        .gap-3 {
            gap: 1rem !important;
        }

        .text-primary-theme {
            color: var(--primary) !important;
        }

        .badge-primary-light {
            background-color: var(--color-transparent-primary);
            color: var(--primary);
            font-size: 12px;
        }

        .badge-code {
            background-color: var(--color-transparent-primary);
            color: var(--color-primary-combine-v2);
            font-size: 12px;
            letter-spacing: 0.5px;
        }
    </style>
@endpush
