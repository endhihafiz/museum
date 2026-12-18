<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Museum Kartini — Admin Panel')</title>
    <meta name="description" content="Sistem Informasi Manajemen Museum Kartini">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

    <!-- Font Awesome dimuat lokal lewat bundle Vite (app.css) -->

    <!-- Gaya kritis sidebar (anti-FOUC): SELURUH warna gambar pertama
         sidebar ditentukan blok ini, supaya sidebar tidak pernah tampil
         salah warna selama bundle Vite masih dimuat — bundle itu tiba
         belakangan (di mode dev bahkan disuntikkan bertahap lewat
         JavaScript), dan aturan pil aktif di bundle memakai variabel
         warna emerald yang didefinisikan di bundle itu sendiri.
         Blok ini sengaja: (1) memakai nilai literal, TANPA var();
         (2) mencakup semua aturan pewarnaan sidebar (latar, logo, judul
         seksi, tautan, hover, pil aktif); (3) spesifikasinya sedikit
         di atas aturan bundle (aside.sidebar …) supaya menang selama
         masa transisi. Semua nilai meniru persis resources/css/app.css,
         jadi tampilan akhir tidak bergeser saat bundle tiba — kalau
         warna sidebar diubah di app.css, blok ini WAJIB ikut diubah. -->
    <style>
        aside.sidebar { background: #ffffff; }
        aside.sidebar .sidebar-logo-icon {
            background-color: #0e9f6e;
            background: linear-gradient(135deg, #0e9f6e, #34d399);
        }
        aside.sidebar .sidebar-logo-icon i { color: #ffffff; }
        aside.sidebar .sidebar-logo-title { color: #17201c; }
        aside.sidebar .sidebar-logo-sub { color: #68766f; }
        aside.sidebar .sidebar-toggle { color: #68766f; }
        aside.sidebar .sidebar-section-title { color: #9db3a8; }
        aside.sidebar .nav-link { color: #46554d; }
        aside.sidebar .nav-group-toggle { color: #46554d; background: transparent; }
        aside.sidebar .nav-group.has-active .nav-group-toggle { color: #0e7a55; background: #e6f6ef; }
        aside.sidebar .nav-link:hover {
            background: #e6f6ef;
            color: #0e7a55;
        }
        aside.sidebar .nav-link.active {
            background-color: #0e9f6e;
            background: linear-gradient(135deg, #0e9f6e 0%, #12b981 100%);
            color: #ffffff !important;
            font-weight: 600;
        }
    </style>

    <!-- Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')
</head>

<body>

    <!-- ======================================================
         SIDEBAR
    ====================================================== -->
    <aside class="sidebar" id="sidebar">

        <!-- Sidebar Header / Logo -->
        <div class="sidebar-header">
            <a href="{{ route('dashboard') }}" class="sidebar-logo" style="text-decoration:none">
                <div class="sidebar-logo-icon">
                    <i class="fas fa-landmark"></i>
                </div>
                <div class="sidebar-logo-text">
                    <span class="sidebar-logo-title">Museum Kartini</span>
                    <span class="sidebar-logo-sub">Admin Panel</span>
                </div>
            </a>
            <button class="sidebar-toggle" id="sidebarToggle" title="Tutup/buka sidebar" aria-label="Tutup atau buka sidebar">
                <i class="fas fa-chevron-left"></i>
            </button>
        </div>

        <!-- Navigation -->
                <nav class="sidebar-nav">

            <!-- Dashboard -->
            <div class="nav-item">
                <a href="{{ route('dashboard') }}"
                    class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="fas fa-th-large"></i>
                    <span>Dashboard</span>
                </a>
            </div>

            <!-- KUNJUNGAN -->
            <div class="nav-group {{ request()->routeIs('kunjungan.*') ? 'open has-active' : '' }}">
                <button type="button" class="nav-group-toggle" aria-expanded="{{ request()->routeIs('kunjungan.*') ? 'true' : 'false' }}">
                    <i class="fas fa-calendar-check"></i>
                    <span>Kunjungan</span>
                    <i class="fas fa-chevron-down nav-group-chevron"></i>
                </button>
                <div class="nav-group-items">

            <div class="nav-item">
                <a href="{{ route('kunjungan.hari-ini') }}"
                    class="nav-link {{ request()->routeIs('kunjungan.hari-ini') ? 'active' : '' }}">
                    <i class="fas fa-calendar-day"></i>
                    <span>Kunjungan Hari Ini</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="{{ route('kunjungan.index') }}"
                    class="nav-link {{ request()->routeIs('kunjungan.index') ? 'active' : '' }}">
                    <i class="fas fa-history"></i>
                    <span>Riwayat Kunjungan</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="{{ route('kunjungan.statistik') }}"
                    class="nav-link {{ request()->routeIs('kunjungan.statistik') ? 'active' : '' }}">
                    <i class="fas fa-chart-bar"></i>
                    <span>Statistik Rombongan</span>
                </a>
            </div>

                </div>
            </div>

            <!-- PEMINJAMAN -->
            <div class="nav-group {{ request()->routeIs('peminjaman-ruang.*','peminjaman-koleksi.*','peminjaman-buku.*') ? 'open has-active' : '' }}">
                <button type="button" class="nav-group-toggle" aria-expanded="{{ request()->routeIs('peminjaman-ruang.*','peminjaman-koleksi.*','peminjaman-buku.*') ? 'true' : 'false' }}">
                    <i class="fas fa-exchange-alt"></i>
                    <span>Peminjaman</span>
                    <i class="fas fa-chevron-down nav-group-chevron"></i>
                </button>
                <div class="nav-group-items">

            <div class="nav-item">
                <a href="{{ route('peminjaman-ruang.index') }}"
                    class="nav-link {{ request()->routeIs('peminjaman-ruang.*') ? 'active' : '' }}">
                    <i class="fas fa-key"></i>
                    <span>Peminjaman Ruang</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="{{ route('peminjaman-koleksi.index') }}"
                    class="nav-link {{ request()->routeIs('peminjaman-koleksi.*') ? 'active' : '' }}">
                    <i class="fas fa-box-open"></i>
                    <span>Peminjaman Koleksi</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="{{ route('peminjaman-buku.index') }}"
                    class="nav-link {{ request()->routeIs('peminjaman-buku.*') ? 'active' : '' }}">
                    <i class="fas fa-book-open"></i>
                    <span>Peminjaman Buku</span>
                </a>
            </div>

                </div>
            </div>

            <!-- KOLEKSI & DATA MASTER -->
            <div class="nav-group {{ request()->routeIs('koleksi-museum.*','perawatan-koleksi.*','kategori-koleksi.*','koleksi-buku.*','kategori-buku.*','ruang.*','peminjam.*') ? 'open has-active' : '' }}">
                <button type="button" class="nav-group-toggle" aria-expanded="{{ request()->routeIs('koleksi-museum.*','perawatan-koleksi.*','kategori-koleksi.*','koleksi-buku.*','kategori-buku.*','ruang.*','peminjam.*') ? 'true' : 'false' }}">
                    <i class="fas fa-archive"></i>
                    <span>Koleksi & Data Master</span>
                    <i class="fas fa-chevron-down nav-group-chevron"></i>
                </button>
                <div class="nav-group-items">

            @if(auth()->user()->isAdmin())
            <div class="nav-item">
                <a href="{{ route('koleksi-museum.index') }}"
                    class="nav-link {{ request()->routeIs('koleksi-museum.*') ? 'active' : '' }}">
                    <i class="fas fa-monument"></i>
                    <span>Koleksi Museum</span>
                </a>
            </div>
            @endif
            <div class="nav-item">
                <a href="{{ route('perawatan-koleksi.index') }}"
                    class="nav-link {{ request()->routeIs('perawatan-koleksi.*') ? 'active' : '' }}">
                    <i class="fas fa-tools"></i>
                    <span>Perawatan Koleksi</span>
                </a>
            </div>
            @if(auth()->user()->isAdmin())
            <div class="nav-item">
                <a href="{{ route('kategori-koleksi.index') }}"
                    class="nav-link {{ request()->routeIs('kategori-koleksi.*') ? 'active' : '' }}">
                    <i class="fas fa-tags"></i>
                    <span>Kategori Koleksi</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="{{ route('koleksi-buku.index') }}"
                    class="nav-link {{ request()->routeIs('koleksi-buku.*') ? 'active' : '' }}">
                    <i class="fas fa-book"></i>
                    <span>Koleksi Buku</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="{{ route('kategori-buku.index') }}"
                    class="nav-link {{ request()->routeIs('kategori-buku.*') ? 'active' : '' }}">
                    <i class="fas fa-tags"></i>
                    <span>Kategori Buku</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="{{ route('ruang.index') }}"
                    class="nav-link {{ request()->routeIs('ruang.*') ? 'active' : '' }}">
                    <i class="fas fa-door-open"></i>
                    <span>Ruang</span>
                </a>
            </div>
            @endif
            <div class="nav-item">
                <a href="{{ route('peminjam.index') }}"
                    class="nav-link {{ request()->routeIs('peminjam.*') ? 'active' : '' }}">
                    <i class="fas fa-users"></i>
                    <span>Peminjam</span>
                </a>
            </div>

                </div>
            </div>

            @if(auth()->user()->isAdmin())
            <!-- ADMINISTRASI -->
            <div class="nav-group {{ request()->routeIs('users.*','activity-logs.*') ? 'open has-active' : '' }}">
                <button type="button" class="nav-group-toggle" aria-expanded="{{ request()->routeIs('users.*','activity-logs.*') ? 'true' : 'false' }}">
                    <i class="fas fa-user-shield"></i>
                    <span>Administrasi</span>
                    <i class="fas fa-chevron-down nav-group-chevron"></i>
                </button>
                <div class="nav-group-items">

            <div class="nav-item">
                <a href="{{ route('users.index') }}"
                    class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                    <i class="fas fa-user-cog"></i>
                    <span>Kelola Pengguna</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="{{ route('activity-logs.index') }}"
                    class="nav-link {{ request()->routeIs('activity-logs.*') ? 'active' : '' }}">
                    <i class="fas fa-history"></i>
                    <span>Log Aktivitas</span>
                </a>
            </div>
                </div>
            </div>
            @endif

        </nav>

    </aside>

    <!-- Mobile Overlay -->
    <div class="overlay" id="overlay"></div>

    <!-- ======================================================
         MAIN WRAPPER
    ====================================================== -->
    <div class="main-wrapper">

        <!-- Top Navbar -->
        <nav class="top-navbar">

            <!-- Mobile hamburger -->
            <button class="navbar-icon-btn d-md-none me-3 border-0" id="menuToggleMobile" aria-label="Buka menu navigasi"
                style="background:transparent; border:none; width:auto; padding:.4rem">
                <i class="fas fa-bars fa-lg" style="color:#0e7a55"></i>
            </button>

            <!-- Breadcrumb (desktop) -->
            <nav aria-label="breadcrumb" class="d-none d-md-block">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item">
                        <a href="{{ url('/dashboard') }}">
                            <i class="fas fa-landmark me-1 text-museum-gold"></i>
                            Museum Kartini
                        </a>
                    </li>
                    <li class="breadcrumb-item active">@yield('breadcrumb', 'Dashboard')</li>
                </ol>
            </nav>

            <!-- Right actions -->
            <div class="ms-auto d-flex align-items-center gap-2">

                <!-- Current date badge -->
                <div class="topbar-date-badge d-none d-lg-flex align-items-center gap-2">
                    <i class="fas fa-calendar-alt"></i>
                    <span>{{ now()->locale('id')->isoFormat('dddd, D MMMM Y') }}</span>
                </div>

                <div class="navbar-divider d-none d-md-block"></div>

                @auth
                <!-- User Dropdown -->
                <div class="dropdown">
                    <button class="navbar-user dropdown-toggle border-0 bg-transparent p-0" type="button"
                        data-bs-toggle="dropdown" aria-expanded="false">
                        <div class="navbar-user-avatar">
                            {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 2)) }}
                        </div>
                        <div class="d-none d-sm-block text-start">
                            <div class="navbar-user-name">{{ auth()->user()->name ?? 'Admin' }}</div>
                            <div class="navbar-user-role">{{ auth()->user()->isAdmin() ? 'Administrator' : 'Petugas' }}</div>
                        </div>
                    </button>

                    <ul class="dropdown-menu dropdown-menu-end" style="min-width:200px">
                        <li>
                            <div class="px-3 py-2">
                                <div style="font-size:.82rem;font-weight:600;color:var(--museum-text)">
                                    {{ auth()->user()->name ?? 'Admin' }}
                                </div>
                                <div style="font-size:.75rem;color:var(--museum-text-muted)">
                                    {{ auth()->user()->email ?? '' }}
                                </div>
                            </div>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <a class="dropdown-item" href="{{ url('/profile') }}">
                                <i class="fas fa-user-circle"></i> Profil Saya
                            </a>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form action="{{ url('/logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger">
                                    <i class="fas fa-sign-out-alt"></i> Keluar
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
                @else
                    <a href="{{ url('/login') }}" class="btn btn-primary btn-sm">
                        <i class="fas fa-sign-in-alt"></i> Login
                    </a>
                @endauth
            </div>
        </nav>

        <!-- Page Content -->
        <div class="page-content">

            {{-- Success Flash --}}
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show mb-3" role="alert">
                    <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            {{-- Error Flash --}}
            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show mb-3" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            {{-- Warning Flash --}}
            @if (session('warning'))
                <div class="alert alert-warning alert-dismissible fade show mb-3" role="alert">
                    <i class="fas fa-exclamation-triangle me-2"></i>{{ session('warning') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </div>

        <!-- Footer -->
        <footer class="page-footer mt-auto">
            &copy; {{ date('Y') }} <strong>Museum Kartini</strong>
            &mdash; Sistem Informasi Manajemen Museum
        </footer>

    </div><!-- /.main-wrapper -->

    {{-- Modal Konfirmasi Hapus bersama (satu untuk semua halaman) --}}
    <x-delete-modal />

    <!-- ======================================================
         JAVASCRIPT
    ====================================================== -->
    <script>
        /* Auto-dismiss alerts after 4s */
        function autoDismissAlerts() {
            const alerts = document.querySelectorAll('.alert.alert-dismissible');
            if (!alerts.length) return;
            setTimeout(() => {
                alerts.forEach(el => {
                    try { bootstrap.Alert.getOrCreateInstance(el).close(); } catch(e) {}
                });
            }, 4500);
        }

        /* Sidebar logic */
        function initSidebar() {
            const sidebar  = document.getElementById('sidebar');
            const toggle   = document.getElementById('sidebarToggle');
            const mToggle  = document.getElementById('menuToggleMobile');
            const overlay  = document.getElementById('overlay');

            if (!sidebar) return;

            // Sidebar selalu mulai TERBUKA di desktop: jangan pulihkan
            // keadaan tertutup dari kunjungan sebelumnya, dan bersihkan
            // status lama yang mungkin masih tersimpan di browser.
            if (window.innerWidth > 768) {
                sidebar.classList.remove('collapsed');
                try { localStorage.removeItem('sidebarCollapsed'); } catch(e) {}
            }

            // Desktop toggle (hanya berlaku selama halaman ini dibuka,
            // tidak disimpan — halaman berikutnya selalu mulai terbuka)
            toggle?.addEventListener('click', e => {
                e.preventDefault();
                sidebar.classList.toggle('collapsed');
            });

            // Mobile toggle
            mToggle?.addEventListener('click', e => {
                e.preventDefault();
                sidebar.classList.toggle('show');
                overlay?.classList.toggle('show');
            });

            // Close on overlay click
            overlay?.addEventListener('click', () => {
                sidebar.classList.remove('show');
                overlay.classList.remove('show');
            });

            // Close sidebar on nav click (mobile)
            if (window.innerWidth <= 768) {
                document.querySelectorAll('.nav-link').forEach(link => {
                    link.addEventListener('click', () => {
                        sidebar.classList.remove('show');
                        overlay?.classList.remove('show');
                    });
                });
            }
        }

        /* Active nav highlight current path */
        function highlightActiveNav() {
            const path = window.location.pathname;
            document.querySelectorAll('.sidebar-nav .nav-link').forEach(link => {
                if (link.getAttribute('href') === path) {
                    link.classList.add('active');
                }
            });
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', () => {
                initSidebar();
                autoDismissAlerts();
            });
        } else {
            initSidebar();
            autoDismissAlerts();
        }
    </script>

    <script src="{{ asset('js/date-picker.js') }}"></script>
    <script>
        document.querySelectorAll('.nav-group-toggle').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var group = btn.closest('.nav-group');
                var open = group.classList.toggle('open');
                btn.setAttribute('aria-expanded', open ? 'true' : 'false');
            });
        });
    </script>
    <script src="{{ asset('js/sidebar-scroll.js') }}"></script>
    <script src="{{ asset('js/delete-confirm.js') }}"></script>

    @stack('scripts')

</body>
</html>

