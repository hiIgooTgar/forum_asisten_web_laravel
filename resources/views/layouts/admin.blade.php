<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Forum Asisten - Administrator Panel Universitas Amikom Purwokerto">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <title>@yield('title', 'Administrator Panel') - Forum Asisten</title>
    <link rel="stylesheet" href="{{ asset('layout/css/base.css') }}">
    <link rel="stylesheet" href="{{ asset('layout/css/components-form.css') }}">
    <link rel="stylesheet" href="{{ asset('layout/css/components-page.css') }}">
    <link rel="stylesheet" href="{{ asset('layout/css/components-table.css') }}">
    <link rel="stylesheet" href="{{ asset('layout/css/components-notify.css') }}">
    <link rel="stylesheet" href="{{ asset('layout/css/components-variables.css') }}">
    <link rel="stylesheet" href="{{ asset('layout/css/navbar.css') }}">
    <link rel="stylesheet" href="{{ asset('layout/css/sidebar.css') }}">
    <link rel="stylesheet" href="{{ asset('layout/css/main.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.0/css/all.min.css"
        integrity="sha512-ApSLB1Pd3/bZN8fWB/RG9YhN/7bd9Hkf3AGaE2mPfebjrxagjuBtx2GcgdqIlJkUzwylBo61r9Xa9NmgBI0swA=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    {{-- <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css"> --}}
    <link rel="stylesheet" href="{{ asset('font/font-style.css') }}">
    <link rel="stylesheet" href="{{ asset('layout/css/dataTables.bootstrap.min.css') }}">

    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <style>
        .select2-container--default .select2-selection--single {
            height: calc(2.25rem + 2px);
            padding: 0.375rem 0.75rem;
            border: 1px solid #ced4da;
            border-radius: 0.25rem;
        }

        .select2-container--default .select2-selection--single .select2-selection__rendered {
            color: #495057;
            padding-left: 0;
            line-height: 1.5;
        }

        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: calc(2.25rem + 2px);
        }

        .is-invalid+.select2-container--default .select2-selection--single {
            border-color: #dc3545;
        }
    </style>

    @stack('styles')
</head>

<body class="app sidebar-mini">
    <header class="app-header">
        <a class="app-header__logo" href="{{ route('admin.dashboard') }}">
            <img src="{{ asset('images/logo/logo-fa-white-v2.png') }}" alt="Forum Asisten"
                style="height: 32px; padding: 4px 0;">
            <span>Forum Asisten</span>
        </a>
        <a class="app-sidebar__toggle" href="#" data-toggle="sidebar" aria-label="Hide Sidebar"></a>
        <ul class="app-nav">
            {{-- <li class="app-search">
                <input class="app-search__input" type="search" placeholder="Cari...">
                <button class="app-search__button"><i class="fa fas fa-search"></i></button>
            </li> --}}

            <li class="dropdown">
                <a class="app-nav__item" href="#" data-toggle="dropdown" aria-label="Show notifications">
                    <i class="fa fas fa-bell fa-lg"></i>
                    <span class="badge badge-danger badge-pill notification-badge">3</span>
                </a>
                <ul class="app-notification dropdown-menu dropdown-menu-right">
                    <li class="app-notification__title">Anda memiliki 3 notifikasi baru.</li>
                    <div class="app-notification__content">
                        <li>
                            <a class="app-notification__item" href="#">
                                <span class="app-notification__icon">
                                    <span class="fa-stack fa-lg">
                                        <i class="fa fas fa-circle fa-stack-2x text-primary"></i>
                                        <i class="fa fas fa-user-plus fa-stack-1x fa-inverse"></i>
                                    </span>
                                </span>
                                <div>
                                    <p class="app-notification__message">Pendaftaran baru dari Mahasiswa</p>
                                    <p class="app-notification__meta">5 menit lalu</p>
                                </div>
                            </a>
                        </li>
                        <li>
                            <a class="app-notification__item" href="#">
                                <span class="app-notification__icon">
                                    <span class="fa-stack fa-lg">
                                        <i class="fa fas fa-circle fa-stack-2x text-success"></i>
                                        <i class="fa fas fa-check-circle fa-stack-1x fa-inverse"></i>
                                    </span>
                                </span>
                                <div>
                                    <p class="app-notification__message">Verifikasi dokumen berhasil</p>
                                    <p class="app-notification__meta">1 jam lalu</p>
                                </div>
                            </a>
                        </li>
                        <li>
                            <a class="app-notification__item" href="#">
                                <span class="app-notification__icon">
                                    <span class="fa-stack fa-lg">
                                        <i class="fa fas fa-circle fa-stack-2x text-warning"></i>
                                        <i class="fa fas fa-clock-o fa-stack-1x fa-inverse"></i>
                                    </span>
                                </span>
                                <div>
                                    <p class="app-notification__message">Pendaftaran akan ditutup dalam 2 hari</p>
                                    <p class="app-notification__meta">3 jam lalu</p>
                                </div>
                            </a>
                        </li>
                    </div>
                    <li class="app-notification__footer">
                        <a href="#">Lihat semua notifikasi.</a>
                    </li>
                </ul>
            </li>

            <li class="dropdown">
                <a class="app-nav__item" href="#" data-toggle="dropdown" aria-label="Open Profile Menu">
                    <i class="fa fas fa-user fa-lg"></i>
                    <span class="user-name d-none d-md-inline">{{ Auth::user()->full_name ?? 'Admin' }}</span>
                </a>
                <ul class="dropdown-menu settings-menu dropdown-menu-right">
                    <li>
                        <a class="dropdown-item" href="">
                            <i class="fa fas fa-user fa-lg"></i> Profil
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item" href="">
                            <i class="fa fas fa-cog fa-lg"></i> Pengaturan
                        </a>
                    </li>
                    <li class="dropdown-divider"></li>
                    <li>
                        <a class="dropdown-item" href="{{ route('logout') }}"
                            onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            <i class="fa fas fa-sign-out fa-lg"></i> Keluar
                        </a>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                            @csrf
                        </form>
                    </li>
                </ul>
            </li>
        </ul>
    </header>

    <div class="app-sidebar__overlay" data-toggle="sidebar"></div>
    <aside class="app-sidebar">
        <div class="app-sidebar__user">
            <img class="app-sidebar__user-avatar"
                src="{{ Auth::user()->profile ?? asset('images/profile/profile-default.png') }}" alt="User Image">
            <div>
                <p class="app-sidebar__user-name">{{ Auth::user()->full_name ?? 'Administrator' }}</p>
                <p class="app-sidebar__user-designation">
                    {{ ucfirst(Auth::user()->role ?? 'Admin') }}
                </p>
            </div>
        </div>

        <ul class="app-menu">
            <li class="@yield('menu-dashboard', '')">
                <a class="app-menu__item" href="{{ route('admin.dashboard') }}">
                    <i class="app-menu__icon fa fas fa-dashboard"></i>
                    <span class="app-menu__label">Dashboard</span>
                </a>
            </li>

            <li class="treeview @yield('menu-users', '')">
                <a class="app-menu__item" href="#" data-toggle="treeview">
                    <i class="app-menu__icon fa fas fa-users"></i>
                    <span class="app-menu__label">Manajemen Users</span>
                    <i class="treeview-indicator fa fas fa-angle-right"></i>
                </a>
                <ul class="treeview-menu">
                    <li>
                        <a class="treeview-item @yield('menu-users-list', '')" href="">
                            <i class="icon fa fas fa-circle-o"></i> Daftar Mahasiswa
                        </a>
                    </li>
                    <li>
                        <a class="treeview-item @yield('menu-users-verify', '')" href="">
                            <i class="icon fa fas fa-circle-o"></i> Verifikasi Akun
                        </a>
                    </li>
                    <li>
                        <a class="treeview-item @yield('menu-users-documents', '')" href="">
                            <i class="icon fa fas fa-circle-o"></i> Dokumen Mahasiswa
                        </a>
                    </li>
                </ul>
            </li>

            <li class="treeview @yield('menu-academic', '')">
                <a class="app-menu__item" href="#" data-toggle="treeview">
                    <i class="app-menu__icon fa fas fa-university"></i>
                    <span class="app-menu__label">Akademik</span>
                    <i class="treeview-indicator fa fas fa-angle-right"></i>
                </a>
                <ul class="treeview-menu">
                    <li>
                        <a class="treeview-item @yield('menu-faculties', '')" href="faculties">
                            <i class="icon fa fas fa-circle-o"></i> Fakultas
                        </a>
                    </li>
                    <li>
                        <a class="treeview-item @yield('menu-programs', '')" href="study-programs">
                            <i class="icon fa fas fa-circle-o"></i> Program Studi
                        </a>
                    </li>
                    <li>
                        <a class="treeview-item @yield('menu-classes', '')" href="class-groups">
                            <i class="icon fa fas fa-circle-o"></i> Kelas
                        </a>
                    </li>
                    <li>
                        <a class="treeview-item @yield('menu-courses', '')" href="courses">
                            <i class="icon fa fas fa-circle-o"></i> Mata Kuliah
                        </a>
                    </li>
                </ul>
            </li>

            <li class="treeview @yield('menu-registration', '')">
                <a class="app-menu__item" href="#" data-toggle="treeview">
                    <i class="app-menu__icon fa fas fa-file-text"></i>
                    <span class="app-menu__label">Pendaftaran</span>
                    <i class="treeview-indicator fa fas fa-angle-right"></i>
                </a>
                <ul class="treeview-menu">
                    <li>
                        <a class="treeview-item @yield('menu-registrations', '')" href="">
                            <i class="icon fa fas fa-circle-o"></i> Data Pendaftaran
                        </a>
                    </li>
                    <li>
                        <a class="treeview-item @yield('menu-selection', '')" href="">
                            <i class="icon fa fas fa-circle-o"></i> Seleksi Calon
                        </a>
                    </li>
                </ul>
            </li>

            <li class="treeview @yield('menu-settings', '')">
                <a class="app-menu__item" href="#" data-toggle="treeview">
                    <i class="app-menu__icon fa fas fa-cogs"></i>
                    <span class="app-menu__label">Pengaturan</span>
                    <i class="treeview-indicator fa fas fa-angle-right"></i>
                </a>
                <ul class="treeview-menu">
                    <li>
                        <a class="treeview-item @yield('menu-event-settings', '')" href="">
                            <i class="icon fa fas fa-circle-o"></i> Event Settings
                        </a>
                    </li>
                    <li>
                        <a class="treeview-item @yield('menu-system-settings', '')" href="">
                            <i class="icon fa fas fa-circle-o"></i> Sistem
                        </a>
                    </li>
                </ul>
            </li>

            <li class="@yield('menu-reports', '')">
                <a class="app-menu__item" href="">
                    <i class="app-menu__icon fa fas fa-bar-chart"></i>
                    <span class="app-menu__label">Laporan</span>
                </a>
            </li>
        </ul>
    </aside>

    <main class="app-content">
        <div class="app-title">
            <div>
                <h1><i class="fa @yield('page-icon', 'fa-dashboard')"></i> @yield('page-title', 'Dashboard')</h1>
                <p>@yield('page-description', 'Panel Administrasi Forum Asisten')</p>
            </div>
            <ul class="app-breadcrumb breadcrumb side">
                {{-- <li class="breadcrumb-item">
                    <i class="fa fas fa-home fa-lg"></i>
                </li> --}}
                @yield('breadcrumb')
            </ul>
        </div>

        @yield('content')
    </main>
    <script src="{{ asset('layout/js/jquery-3.3.1.min.js') }}"></script>
    <script src="{{ asset('layout/js/popper.min.js') }}"></script>
    <script src="{{ asset('layout/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('layout/js/main.js') }}"></script>
    <script src="{{ asset('layout/js/plugins/pace.min.js') }}"></script>

    <script src="{{ asset('layout/js/plugins/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('layout/js/plugins/dataTables.bootstrap.min.js') }}"></script>

    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <script>
        $(document).ready(function() {
            $('#dataTables_plugin').DataTable();

            $('.select2').select2({
                placeholder: "-- Pilih Data --",
                allowClear: true,
                width: '100%'
            });
        });
    </script>

    @stack('scripts')

    @include('partials.template-toast')
</body>

</html>
