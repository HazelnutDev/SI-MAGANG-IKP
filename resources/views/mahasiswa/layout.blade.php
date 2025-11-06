<!DOCTYPE html>
<html lang="id" class="light-style layout-menu-fixed" dir="ltr" data-theme="theme-default"
    data-assets-path="{{ asset('sneat/assets/') }}" data-template="vertical-menu-template-free">

<head>
    <meta charset="utf-8" />
    <meta name="viewport"
        content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title') - SI Magang IKP</title>

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('sneat/assets/img/favicon/favicon.ico') }}" />

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
        href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap"
        rel="stylesheet" />

    <!-- Icons -->
    <link rel="stylesheet" href="{{ asset('sneat/assets/vendor/fonts/boxicons.css') }}" />
    <link href='https://cdn.boxicons.com/3.0.3/fonts/basic/boxicons.min.css' rel='stylesheet'>

    <!-- Core CSS -->
    <link rel="stylesheet" href="{{ asset('sneat/assets/vendor/css/core.css') }}"
        class="template-customizer-core-css" />
    <link rel="stylesheet" href="{{ asset('sneat/assets/vendor/css/theme-default.css') }}"
        class="template-customizer-theme-css" />
    <link rel="stylesheet" href="{{ asset('sneat/assets/css/demo.css') }}" />

    <!-- Vendors CSS -->
    <link rel="stylesheet" href="{{ asset('sneat/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css') }}" />

    @stack('styles')

    <!-- Helpers -->
    <script src="{{ asset('sneat/assets/vendor/js/helpers.js') }}"></script>
    <script src="{{ asset('sneat/assets/js/config.js') }}"></script>
</head>

<body>
    <div class="layout-wrapper layout-content-navbar">
        <div class="layout-container">

            <!-- Menu Sidebar -->
            <aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
                <div class="app-brand demo">
                    <a href="{{ route('mahasiswa.dashboard') }}" class="app-brand-link">
                        <!-- Pakai Logo nyalakan ini atur sendiri --->
                        {{-- <img src="{{ asset('logo/diskominfo.png') }}" alt class="w-px-60 h-auto rounded-circle" /> --}}

                        <!-- Pakai Text nyalakan ini dan komentarkan yang atas--->
                        <span class="app-brand-text demo menu-text fw-bolder ms-2">SI MAGANG</span>
                    </a>

                    <a href="javascript:void(0);"
                        class="layout-menu-toggle menu-link text-large ms-auto d-block d-xl-none">
                        <i class="bx bx-chevron-left bx-sm align-middle"></i>
                    </a>
                </div>

                <div class="menu-inner-shadow"></div>

                <ul class="menu-inner py-1">
                    <!-- Dashboard -->
                    <li class="menu-item {{ request()->routeIs('mahasiswa.dashboard') ? 'active' : '' }}">
                        <a href="{{ route('mahasiswa.dashboard') }}" class="menu-link">
                            <i class="menu-icon tf-icons bx bx-home-circle"></i>
                            <div data-i18n="Dashboard">Dashboard</div>
                        </a>
                    </li>

                    <!-- Absensi -->
                    <li class="menu-item {{ request()->routeIs('mahasiswa.absensi.*') ? 'active' : '' }}">
                        <a href="{{ route('mahasiswa.absensi.index') }}" class="menu-link">
                            <i class="menu-icon tf-icons bx bx-calendar-check"></i>
                            <div data-i18n="Absensi">Absensi</div>
                        </a>
                    </li>

                    <!-- Tugas Kegiatan -->
                    <li class="menu-item {{ request()->routeIs('mahasiswa.tugas.*') ? 'active' : '' }}">
                        <a href="{{ route('mahasiswa.tugas.index') }}" class="menu-link">
                            <i class="menu-icon tf-icons bx bx-task"></i>
                            <div data-i18n="Tugas">Tugas Kegiatan</div>
                        </a>
                    </li>

                    <!-- Laporan Akhir -->
                    <li class="menu-item {{ request()->routeIs('mahasiswa.laporan.*') ? 'active' : '' }}">
                        <a href="{{ route('mahasiswa.laporan.index') }}" class="menu-link">
                            <i class="menu-icon tf-icons bx bx-file"></i>
                            <div data-i18n="Laporan">Laporan Akhir</div>
                        </a>
                    </li>

                    <!-- Sertifikat -->
                    <li class="menu-item {{ request()->routeIs('mahasiswa.sertifikat.*') ? 'active' : '' }}">
                        <a href="{{ route('mahasiswa.sertifikat.index') }}" class="menu-link">
                            <i class="menu-icon tf-icons bx bx-award"></i>
                            <div data-i18n="Sertifikat">Sertifikat</div>
                        </a>
                    </li>

                    <li class="menu-header small text-uppercase">
                        <span class="menu-header-text">Akun</span>
                    </li>

                    <!-- Profile -->
                    <li class="menu-item {{ request()->routeIs('mahasiswa.profile.*') ? 'active' : '' }}">
                        <a href="{{ route('mahasiswa.profile.edit') }}" class="menu-link">
                            <i class="menu-icon tf-icons bx bx-user"></i>
                            <div data-i18n="Profile">Profile Saya</div>
                        </a>
                    </li>

                    <!-- Logout -->
                    <li class="menu-item">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="menu-link"
                                style="border: none; background: none; width: 100%; text-align: left;">
                                <i class="menu-icon tf-icons bx bx-power-off"></i>
                                <div data-i18n="Logout">Logout</div>
                            </button>
                        </form>
                    </li>
                </ul>
            </aside>
            <!-- / Menu -->

            <!-- Layout container -->
            <div class="layout-page">

                <!-- Navbar -->
                <nav class="layout-navbar container-xxl navbar navbar-expand-xl navbar-detached align-items-center bg-navbar-theme"
                    id="layout-navbar">
                    <div class="layout-menu-toggle navbar-nav align-items-xl-center me-3 me-xl-0 d-xl-none">
                        <a class="nav-item nav-link px-0 me-xl-4" href="javascript:void(0)">
                            <i class="bx bx-menu bx-sm"></i>
                        </a>
                    </div>

                    <div class="navbar-nav-right d-flex align-items-center" id="navbar-collapse">
                        <div class="navbar-nav align-items-center">
                            <div class="nav-item d-flex align-items-center">
                                <span class="text-muted">Halo, <strong>{{ Auth::user()->name }}</strong></span>
                            </div>
                        </div>

                        <ul class="navbar-nav flex-row align-items-center ms-auto">
                            <!-- User -->
                            <li class="nav-item navbar-dropdown dropdown-user dropdown">
                                <a class="nav-link dropdown-toggle hide-arrow" href="javascript:void(0);"
                                    data-bs-toggle="dropdown">
                                    <div class="avatar avatar-online">
                                        @if (Auth::user()->foto_profil)
                                            <img src="{{ Storage::url(Auth::user()->foto_profil) }}"
                                                alt="photo-profil"
                                                style="width: 40px;height: 40px; border-radius: 50%; object-fit: cover;background-repeat: no-repeat;" />
                                        @else
                                            <div class="avatar w-100 h-100 d-flex align-items-center justify-content-center rounded-circle bg-label-primary"
                                                style="border: 3px solid #e3e6ea; font-size: 3rem; font-weight: 600;">
                                                {{ substr(Auth::user()->name, 0, 1) }}
                                            </div>
                                            {{-- <img src="{{ asset('profile/default.jpg') }}" alt="profile-default" style="width: 40px;height: 40px; border-radius: 50%; object-fit: cover;background-repeat: no-repeat;" /> --}}
                                        @endif
                                    </div>
                                </a>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <li>
                                        <a class="dropdown-item" href="{{ route('mahasiswa.profile.edit') }}">
                                            <div class="d-flex">
                                                <div class="flex-shrink-0 me-3">
                                                    <div class="avatar avatar-online">
                                                        @if (Auth::user()->foto_profil)
                                                            <img src="{{ Storage::url(Auth::user()->foto_profil) }}"
                                                                alt
                                                                style="width: 40px;height: 40px; border-radius: 50%; object-fit: cover;background-repeat: no-repeat;" />
                                                        @else
                                                            <div class="avatar w-100 h-100 d-flex align-items-center justify-content-center rounded-circle bg-label-primary"
                                                                style="border: 3px solid #e3e6ea; font-size: 3rem; font-weight: 600;">
                                                                {{ substr(Auth::user()->name, 0, 1) }}
                                                            </div>
                                                        @endif
                                                    </div>
                                                </div>
                                                <div class="flex-grow-1">
                                                    <span class="fw-semibold d-block">{{ Auth::user()->name }}</span>
                                                    <small class="text-muted">{{ Auth::user()->kategori }}</small>
                                                </div>
                                            </div>
                                        </a>
                                    </li>
                                    <li>
                                        <div class="dropdown-divider"></div>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="{{ route('mahasiswa.profile.edit') }}">
                                            <i class="bx bx-user me-2"></i>
                                            <span class="align-middle">Profile Saya</span>
                                        </a>
                                    </li>
                                    <li>
                                        <div class="dropdown-divider"></div>
                                    </li>
                                    <li>
                                        <form method="POST" action="{{ route('logout') }}">
                                            @csrf
                                            <button type="submit" class="dropdown-item">
                                                <i class="bx bx-power-off me-2"></i>
                                                <span class="align-middle">Log Out</span>
                                            </button>
                                        </form>
                                    </li>
                                </ul>
                            </li>
                        </ul>
                    </div>
                </nav>
                <!-- / Navbar -->

                <!-- Content wrapper -->
                <div class="content-wrapper">
                    <!-- Content -->
                    <div class="container-xxl flex-grow-1 container-p-y">
                        @if (session('success'))
                            <div class="alert alert-success alert-dismissible" role="alert">
                                {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"
                                    aria-label="Close"></button>
                            </div>
                        @endif

                        @if (session('error'))
                            <div class="alert alert-danger alert-dismissible" role="alert">
                                {{ session('error') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"
                                    aria-label="Close"></button>
                            </div>
                        @endif

                        @yield('content')
                    </div>
                    <!-- / Content -->

                    <!-- Footer -->
                    <footer class="content-footer footer bg-footer-theme">
                        <div
                            class="container-xxl d-flex flex-wrap justify-content-between py-2 flex-md-row flex-column">
                            <div class="mb-2 mb-md-0">
                                © {{ date('Y') }} SI Magang IKP | Developer Akhbar Hidayat | Universitas Teknologi
                                Sumbawa
                            </div>
                        </div>
                    </footer>
                    <!-- / Footer -->

                    <div class="content-backdrop fade"></div>
                </div>
                <!-- Content wrapper -->
            </div>
            <!-- / Layout page -->
        </div>

        <!-- Overlay -->
        <div class="layout-overlay layout-menu-toggle"></div>
    </div>

    <!-- Core JS -->
    <script src="{{ asset('sneat/assets/vendor/libs/jquery/jquery.js') }}"></script>
    <script src="{{ asset('sneat/assets/vendor/libs/popper/popper.js') }}"></script>
    <script src="{{ asset('sneat/assets/vendor/js/bootstrap.js') }}"></script>
    <script src="{{ asset('sneat/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js') }}"></script>
    <script src="{{ asset('sneat/assets/vendor/js/menu.js') }}"></script>

    <!-- Main JS -->
    <script src="{{ asset('sneat/assets/js/main.js') }}"></script>

    @stack('scripts')
</body>

</html>
