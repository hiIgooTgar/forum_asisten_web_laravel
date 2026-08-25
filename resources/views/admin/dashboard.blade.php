@extends('layouts.admin')

@section('title', 'Dashboard')

@section('page-icon', 'fa-dashboard')
@section('page-title', 'Dashboard')
@section('page-description', 'Ringkasan data dan statistik Forum Asisten')

@section('breadcrumb')
    <li class="breadcrumb-item active">Dashboard</li>
@endsection

@section('menu-dashboard', 'active')

@section('content')
    <!-- Stats Cards -->
    <div class="row">
        <div class="col-md-3 col-sm-6">
            <div class="tile tile-primary">
                <div class="tile-heading">Total Mahasiswa</div>
                <div class="tile-body">
                    <h2 class="display-4">{{ $stats['total_users'] }}</h2>
                    <p>
                        <i class="fa fa-users"></i>
                        {{ $stats['active_users'] }} Aktif |
                        <span class="text-warning">{{ $stats['pending_verification'] }}</span> Menunggu Verifikasi
                    </p>
                </div>
            </div>
        </div>

        <div class="col-md-3 col-sm-6">
            <div class="tile tile-success">
                <div class="tile-heading">Verifikasi</div>
                <div class="tile-body">
                    <h2 class="display-4">{{ $stats['verification_percentage'] }}%</h2>
                    <p>
                        <i class="fa fa-check-circle"></i>
                        {{ $stats['verified_users'] }} Terverifikasi |
                        {{ $stats['users_with_documents'] }} Upload Dokumen
                    </p>
                </div>
            </div>
        </div>

        <div class="col-md-3 col-sm-6">
            <div class="tile tile-warning">
                <div class="tile-heading">Akademik</div>
                <div class="tile-body">
                    <h2 class="display-4">{{ $stats['total_courses'] }}</h2>
                    <p>
                        <i class="fa fa-book"></i>
                        {{ $stats['total_faculties'] }} Fakultas |
                        {{ $stats['total_programs'] }} Program Studi
                    </p>
                </div>
            </div>
        </div>

        <div class="col-md-3 col-sm-6">
            <div class="tile tile-danger">
                <div class="tile-heading">IPK Rata-rata</div>
                <div class="tile-body">
                    <h2 class="display-4">{{ number_format($stats['average_gpa'], 2) }}</h2>
                    <p>
                        <i class="fa fa-star"></i>
                        {{ $stats['gpa_distribution']['3.50 - 4.00'] ?? 0 }} Mahasiswa IPK > 3.5
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="row">
        <div class="col-md-6">
            <div class="tile">
                <h3 class="tile-title">Pendaftaran Bulanan</h3>
                <div class="tile-body">
                    <canvas id="monthlyChart" height="200"></canvas>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="tile">
                <h3 class="tile-title">Distribusi Verifikasi</h3>
                <div class="tile-body">
                    <canvas id="verificationChart" height="200"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="tile">
                <h3 class="tile-title">Status Akun</h3>
                <div class="tile-body">
                    <canvas id="accountStatusChart" height="200"></canvas>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="tile">
                <h3 class="tile-title">Distribusi Gender</h3>
                <div class="tile-body">
                    <canvas id="genderChart" height="200"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Pendaftaran Terbaru & Event Settings -->
    <div class="row">
        <div class="col-md-8">
            <div class="tile">
                <h3 class="tile-title">Pendaftaran Terbaru</h3>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>NIM</th>
                                <th>Nama</th>
                                <th>Program Studi</th>
                                <th>IPK</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentRegistrations as $registration)
                                <tr>
                                    <td>{{ $registration['student_number'] }}</td>
                                    <td>{{ $registration['full_name'] }}</td>
                                    <td>{{ $registration['program_name'] }}</td>
                                    <td>{{ $registration['gpa'] ?? '-' }}</td>
                                    <td>
                                        @if ($registration['is_verified'])
                                            <span class="badge badge-success">Terverifikasi</span>
                                        @else
                                            <span class="badge badge-warning">Menunggu</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="#" class="btn btn-sm btn-info">
                                            <i class="fa fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center">Belum ada pendaftaran</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="tile">
                <h3 class="tile-title">Event Aktif</h3>
                <div class="tile-body">
                    @forelse($activeEvents as $event)
                        <div class="d-flex justify-content-between align-items-center mb-2 p-2 border-bottom">
                            <div>
                                <strong>{{ $event->event_name }}</strong>
                                <p class="text-muted small mb-0">{{ $event->description ?? '' }}</p>
                            </div>
                            <span class="badge badge-success">Aktif</span>
                        </div>
                    @empty
                        <p class="text-muted">Tidak ada event aktif</p>
                    @endforelse
                </div>
                <div class="tile-footer">
                    <a href="#" class="btn btn-primary btn-sm">
                        <i class="fa fa-cog"></i> Kelola Event
                    </a>
                </div>
            </div>

            <div class="tile mt-3">
                <h3 class="tile-title">Statistik Dokumen</h3>
                <div class="tile-body">
                    <div class="d-flex justify-content-between">
                        <span>KTM</span>
                        <span>{{ $stats['users_with_documents'] }} mahasiswa</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span>CV</span>
                        <span>{{ $stats['users_with_documents'] }} mahasiswa</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span>Transkrip</span>
                        <span>{{ $stats['users_with_documents'] }} mahasiswa</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activities -->
    <div class="row">
        <div class="col-md-12">
            <div class="tile">
                <h3 class="tile-title">Aktivitas Terbaru</h3>
                <div class="tile-body">
                    <ul class="list-unstyled">
                        @forelse($recentActivities as $activity)
                            <li class="d-flex align-items-start mb-3 pb-3 border-bottom">
                                <div class="me-3">
                                    <span class="badge badge-{{ $activity['color'] }} p-2">
                                        <i class="fa fa-{{ $activity['icon'] }} fa-lg"></i>
                                    </span>
                                </div>
                                <div>
                                    <p class="mb-0">{{ $activity['description'] }}</p>
                                    <small class="text-muted">{{ $activity['time'] }}</small>
                                </div>
                            </li>
                        @empty
                            <li class="text-center text-muted">Belum ada aktivitas</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
@endpush

@push('scripts')
    <script>
        $(document).ready(function() {
            // Monthly Registration Chart
            const monthlyData = @json($chartData['monthly_registrations']);
            const ctx1 = document.getElementById('monthlyChart').getContext('2d');
            new Chart(ctx1, {
                type: 'line',
                data: {
                    labels: Object.keys(monthlyData),
                    datasets: [{
                        label: 'Jumlah Pendaftaran',
                        data: Object.values(monthlyData),
                        backgroundColor: 'rgba(136, 75, 223, 0.2)',
                        borderColor: 'rgba(136, 75, 223, 1)',
                        borderWidth: 2,
                        tension: 0.4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                stepSize: 1
                            }
                        }
                    }
                }
            });

            // Verification Chart
            const verificationData = @json($chartData['verification_status']);
            const ctx2 = document.getElementById('verificationChart').getContext('2d');
            new Chart(ctx2, {
                type: 'doughnut',
                data: {
                    labels: Object.keys(verificationData),
                    datasets: [{
                        data: Object.values(verificationData),
                        backgroundColor: ['#28a745', '#ffc107'],
                        borderWidth: 2
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom'
                        }
                    }
                }
            });

            // Account Status Chart
            const accountData = @json($chartData['account_status']);
            const ctx3 = document.getElementById('accountStatusChart').getContext('2d');
            new Chart(ctx3, {
                type: 'pie',
                data: {
                    labels: Object.keys(accountData),
                    datasets: [{
                        data: Object.values(accountData),
                        backgroundColor: ['#28a745', '#dc3545'],
                        borderWidth: 2
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom'
                        }
                    }
                }
            });

            // Gender Chart
            const genderData = @json($chartData['gender_distribution']);
            const ctx4 = document.getElementById('genderChart').getContext('2d');
            new Chart(ctx4, {
                type: 'bar',
                data: {
                    labels: Object.keys(genderData),
                    datasets: [{
                        label: 'Jumlah Mahasiswa',
                        data: Object.values(genderData),
                        backgroundColor: ['#007bff', '#dc3545', '#6c757d'],
                        borderWidth: 2
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                stepSize: 1
                            }
                        }
                    }
                }
            });
        });
    </script>
@endpush
