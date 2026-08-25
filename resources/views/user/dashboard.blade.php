@extends('layouts.user')

@section('title', 'Dashboard Mahasiswa')

@section('content')
    <div class="container-fluid">
        <!-- Welcome Section -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card bg-gradient-primary text-white shadow">
                    <div class="card-body">
                        <h4 class="mb-0">Selamat Datang, {{ $user->full_name }}!</h4>
                        <p class="mb-0 small">NIM: {{ $user->student_number }} |
                            {{ $user->studyProgram->program_name ?? 'Belum pilih program studi' }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Profile Completion -->
        <div class="row">
            <div class="col-md-3 col-sm-6">
                <div class="card text-center">
                    <div class="card-body">
                        <h6 class="text-muted">Profil</h6>
                        <h2 class="display-4">{{ $profileCompletion['percentage'] }}%</h2>
                        <p class="text-muted small">{{ $profileCompletion['completed'] }}/{{ $profileCompletion['total'] }}
                            terisi</p>
                        <div class="progress">
                            <div class="progress-bar bg-success" style="width: {{ $profileCompletion['percentage'] }}%">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-3 col-sm-6">
                <div class="card text-center">
                    <div class="card-body">
                        <h6 class="text-muted">Dokumen</h6>
                        <h2 class="display-4">{{ $documentStatus['completed'] }}/5</h2>
                        <p class="text-muted small">Dokumen terupload</p>
                        <div class="progress">
                            <div class="progress-bar bg-info"
                                style="width: {{ ($documentStatus['completed'] / 5) * 100 }}%"></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-3 col-sm-6">
                <div class="card text-center">
                    <div class="card-body">
                        <h6 class="text-muted">IPK</h6>
                        <h2 class="display-4">{{ number_format($academicInfo['gpa'] ?? 0, 2) }}</h2>
                        <p class="text-muted small">IPK Terakhir</p>
                    </div>
                </div>
            </div>

            <div class="col-md-3 col-sm-6">
                <div class="card text-center">
                    <div class="card-body">
                        <h6 class="text-muted">Status</h6>
                        @if ($registrationStatus['is_verified'])
                            <span class="badge badge-success badge-lg">Terverifikasi</span>
                        @elseif($registrationStatus['status'] == 'profile_incomplete')
                            <span class="badge badge-warning badge-lg">Lengkapi Profil</span>
                        @elseif($registrationStatus['status'] == 'documents_pending')
                            <span class="badge badge-info badge-lg">Upload Dokumen</span>
                        @else
                            <span class="badge badge-secondary badge-lg">Menunggu</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Next Steps -->
        @if ($nextSteps->isNotEmpty())
            <div class="row mt-4">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">Langkah Selanjutnya</h5>
                        </div>
                        <div class="card-body">
                            <div class="list-group">
                                @foreach ($nextSteps as $step)
                                    <div class="list-group-item d-flex justify-content-between align-items-center">
                                        <div>
                                            <span class="badge badge-primary me-2">{{ $loop->iteration }}</span>
                                            <strong>{{ $step['title'] }}</strong>
                                            <p class="mb-0 text-muted small">{{ $step['description'] }}</p>
                                        </div>
                                        @if ($step['route'])
                                            <a href="{{ $step['route'] }}" class="btn btn-sm btn-primary">Lanjutkan</a>
                                        @else
                                            <span class="badge badge-success"><i class="fa fa-check"></i> Selesai</span>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <!-- Experiences -->
        <div class="row mt-4">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header d-flex justify-content-between">
                        <h5 class="mb-0">Pengalaman</h5>
                        <a href="#" class="btn btn-sm btn-primary">Tambah</a>
                    </div>
                    <div class="card-body">
                        <p>Total: {{ $experienceSummary['total'] }} pengalaman</p>
                        <div class="row text-center">
                            <div class="col">
                                <span class="badge badge-info">{{ $experienceSummary['by_type']['work'] }}</span>
                                <small class="d-block">Kerja</small>
                            </div>
                            <div class="col">
                                <span
                                    class="badge badge-success">{{ $experienceSummary['by_type']['organizational'] }}</span>
                                <small class="d-block">Organisasi</small>
                            </div>
                            <div class="col">
                                <span
                                    class="badge badge-warning">{{ $experienceSummary['by_type']['teaching_assistant'] }}</span>
                                <small class="d-block">Asisten</small>
                            </div>
                            <div class="col">
                                <span
                                    class="badge badge-primary">{{ $experienceSummary['by_type']['volunteering'] }}</span>
                                <small class="d-block">Relawan</small>
                            </div>
                        </div>

                        @if ($experienceSummary['recent']->isNotEmpty())
                            <hr>
                            <h6>Pengalaman Terbaru</h6>
                            @foreach ($experienceSummary['recent'] as $exp)
                                <div class="d-flex justify-content-between border-bottom py-2">
                                    <div>
                                        <strong>{{ $exp['title'] }}</strong>
                                        <p class="mb-0 text-muted small">{{ $exp['organization'] }}</p>
                                    </div>
                                    <span class="text-muted small">{{ $exp['period'] }}</span>
                                </div>
                            @endforeach
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Informasi Akademik</h5>
                    </div>
                    <div class="card-body">
                        <dl class="row mb-0">
                            <dt class="col-sm-4">NIM</dt>
                            <dd class="col-sm-8">{{ $academicInfo['student_number'] }}</dd>

                            <dt class="col-sm-4">Fakultas</dt>
                            <dd class="col-sm-8">{{ $academicInfo['faculty'] }}</dd>

                            <dt class="col-sm-4">Program Studi</dt>
                            <dd class="col-sm-8">{{ $academicInfo['study_program'] }}</dd>

                            <dt class="col-sm-4">Kelas</dt>
                            <dd class="col-sm-8">{{ $academicInfo['class'] }}</dd>

                            <dt class="col-sm-4">IPK</dt>
                            <dd class="col-sm-8">{{ number_format($academicInfo['gpa'] ?? 0, 2) }}</dd>

                            <dt class="col-sm-4">Mata Kuliah Diambil</dt>
                            <dd class="col-sm-8">{{ $academicInfo['taken_courses'] }}</dd>

                            <dt class="col-sm-4">Total SKS</dt>
                            <dd class="col-sm-8">{{ $academicInfo['total_credits'] }}</dd>
                        </dl>
                    </div>
                </div>

                <!-- Active Events -->
                <div class="card mt-3">
                    <div class="card-header">
                        <h5 class="mb-0">Event Aktif</h5>
                    </div>
                    <div class="card-body">
                        @forelse($activeEvents as $event)
                            <div class="border-bottom py-2">
                                <h6 class="mb-0">{{ $event['event_name'] }}</h6>
                                <p class="mb-0 small text-muted">{{ $event['description'] }}</p>
                                <small class="text-muted">
                                    @if ($event['start_at'])
                                        Mulai: {{ $event['start_at'] }}
                                    @endif
                                    @if ($event['end_at'])
                                        | Sampai: {{ $event['end_at'] }}
                                    @endif
                                </small>
                            </div>
                        @empty
                            <p class="text-muted text-center mb-0">Tidak ada event aktif</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <!-- Announcements -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Pengumuman</h5>
                    </div>
                    <div class="card-body">
                        @forelse($recentAnnouncements as $announcement)
                            <div class="border-bottom py-2">
                                <h6 class="mb-0">{{ $announcement->title }}</h6>
                                <p class="mb-0">{{ $announcement->content }}</p>
                                <small class="text-muted">{{ $announcement->date }}</small>
                            </div>
                        @empty
                            <p class="text-muted text-center mb-0">Belum ada pengumuman</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <style>
        .bg-gradient-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .badge-lg {
            font-size: 1rem;
            padding: 8px 16px;
        }

        .display-4 {
            font-size: 2.5rem;
            font-weight: 300;
            line-height: 1.2;
        }
    </style>
@endpush
