<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'InoMitha')</title>

    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}?v=2">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/inomitha.css') }}?v={{ filemtime(public_path('css/inomitha.css')) }}">

    @stack('styles')
</head>

<body>

    @php
        $currentUser = auth()->user();
        $isAdmin = $currentUser->isAdmin();
        $userRoleLabel = $isAdmin ? 'Administrator' : 'Petugas';
    @endphp

    {{-- SIDEBAR --}}
    <aside class="im-sidebar" id="sidebar">

        <button
            type="button"
            class="im-sidebar-close"
            id="sidebarCloseButton"
            aria-label="Tutup menu"
        >
            <x-icon name="x" size="20" />
        </button>

        <a href="{{ route('dashboard') }}" class="im-brand">
            <div class="im-brand-mark">
                <x-brand-logo size="36" />
            </div>
            <div>
                <div class="im-brand-name">InoMitha</div>
                <div class="im-brand-sub">IntanMitha Collection</div>
            </div>
        </a>

        <div class="im-menu-label">Menu Utama</div>

        <ul class="im-nav-menu">

            {{-- DASHBOARD --}}
            <li>
                <a
                    href="{{ route('dashboard') }}"
                    class="im-nav-link {{ request()->routeIs('dashboard', 'admin.dashboard', 'kasir.dashboard') ? 'active' : '' }}"
                >
                    <span class="im-nav-icon">
                        <x-icon name="layout-dashboard" size="20" />
                    </span>
                    <span>Dashboard</span>
                </a>
            </li>

            {{-- PROFIL SAYA: ADMIN DAN PETUGAS --}}
            <li>
                <a
                    href="{{ route('profile.edit') }}"
                    class="im-nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}"
                >
                    <span class="im-nav-icon">
                        <x-icon name="user" size="20" />
                    </span>
                    <span>Profil Saya</span>
                </a>
            </li>

            {{-- PELANGGAN: ADMIN DAN PETUGAS --}}
            <li>
                <a
                    href="{{ route('customers.index') }}"
                    class="im-nav-link {{ request()->routeIs('customers.*') ? 'active' : '' }}"
                >
                    <span class="im-nav-icon">
                        <x-icon name="users" size="20" />
                    </span>
                    <span>Pelanggan</span>
                </a>
            </li>

            {{-- MENU KHUSUS ADMIN --}}
            @if ($isAdmin)
                <li>
                    <a
                        href="{{ route('users.index') }}"
                        class="im-nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}"
                    >
                        <span class="im-nav-icon">
                            <x-icon name="user-cog" size="20" />
                        </span>
                        <span>Manajemen Pengguna</span>
                    </a>
                </li>

                <li>
                    <a
                        href="{{ route('activity-logs.index') }}"
                        class="im-nav-link {{ request()->routeIs('activity-logs.*') ? 'active' : '' }}"
                    >
                        <span class="im-nav-icon">
                            <x-icon name="history" size="20" />
                        </span>
                        <span>Riwayat Aktivitas</span>
                    </a>
                </li>

                <li>
                    <a
                        href="{{ route('categories.index') }}"
                        class="im-nav-link {{ request()->routeIs('categories.*', 'products.*') ? 'active' : '' }}"
                    >
                        <span class="im-nav-icon">
                            <x-icon name="package" size="20" />
                        </span>
                        <span>Produk &amp; Kategori</span>
                    </a>
                </li>
            @else
                {{-- KATALOG PRODUK UNTUK PETUGAS --}}
                <li>
                    <a
                        href="{{ route('products.index') }}"
                        class="im-nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}"
                    >
                        <span class="im-nav-icon">
                            <x-icon name="package" size="20" />
                        </span>
                        <span>Produk</span>
                    </a>
                </li>
            @endif

            {{-- TRANSAKSI PENJUALAN: ADMIN DAN PETUGAS --}}
            <li>
                <a
                    href="{{ route('sales.index') }}"
                    class="im-nav-link {{ request()->routeIs('sales.*') ? 'active' : '' }}"
                >
                    <span class="im-nav-icon">
                        <x-icon name="shopping-bag" size="20" />
                    </span>
                    <span>Transaksi Penjualan</span>
                </a>
            </li>

            {{-- PERSEDIAAN ADMIN --}}
            @if ($isAdmin)
                <li>
                    <a
                        href="{{ route('inventory.index') }}"
                        class="im-nav-link {{ request()->routeIs('inventory.index', 'inventory.history') ? 'active' : '' }}"
                    >
                        <span class="im-nav-icon">
                            <x-icon name="warehouse" size="20" />
                        </span>
                        <span>Persediaan</span>
                    </a>
                </li>

                <li>
                    <a
                        href="{{ route('reports.index') }}"
                        class="im-nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}"
                    >
                        <span class="im-nav-icon">
                            <x-icon name="bar-chart-3" size="20" />
                        </span>
                        <span>Laporan</span>
                    </a>
                </li>
            @endif

            {{-- STOK MASUK & KELUAR PETUGAS --}}
            @if (!$isAdmin)
                <li>
                    <a
                        href="{{ route('inventory.stock-in.create') }}"
                        class="im-nav-link {{ request()->routeIs('inventory.stock-in.*') ? 'active' : '' }}"
                    >
                        <span class="im-nav-icon">
                            <x-icon name="package-plus" size="20" />
                        </span>
                        <span>Stok Masuk</span>
                    </a>
                </li>

                <li>
                    <a
                        href="{{ route('inventory.stock-out.create') }}"
                        class="im-nav-link {{ request()->routeIs('inventory.stock-out.*') ? 'active' : '' }}"
                    >
                        <span class="im-nav-icon">
                            <x-icon name="package-minus" size="20" />
                        </span>
                        <span>Stok Keluar</span>
                    </a>
                </li>
            @endif

        </ul>

        {{-- AI BUSINESS ASSISTANT KHUSUS ADMIN --}}
        @if ($isAdmin)
            <div class="im-menu-label">Artificial Intelligence</div>

            <ul class="im-nav-menu">
                <li>
                    <a
                        href="{{ route('ai.index') }}"
                        class="im-nav-link im-ai-nav-link {{ request()->routeIs('ai.*') ? 'active' : '' }}"
                    >
                        <span class="im-nav-icon im-ai-nav-icon">
                            <x-icon name="sparkles" size="18" />
                        </span>
                        <span class="im-ai-nav-content">
                            <span class="im-ai-nav-title">AI Business Assistant</span>
                            <span class="im-ai-nav-status">Gemini AI Aktif</span>
                        </span>
                    </a>
                </li>
            </ul>

            <div class="im-sidebar-bottom">
                <div class="im-sidebar-card">
                    <div class="im-sidebar-card-head">
                        <div class="im-sidebar-card-icon">
                            <x-icon name="bot" size="18" />
                        </div>
                        <div>
                            <div class="im-sidebar-card-title">InoMitha AI</div>
                            <div class="im-sidebar-card-sub">Business Intelligence</div>
                        </div>
                    </div>
                    <p class="im-sidebar-card-text">
                        Analisis penjualan, rekomendasi promosi, dan persediaan berbasis AI.
                    </p>
                </div>
            </div>
        @else
            <div class="im-sidebar-bottom">
                <div class="im-sidebar-card">
                    <div class="im-sidebar-card-head">
                        <div class="im-sidebar-card-icon">
                            <x-icon name="store" size="18" />
                        </div>
                        <div>
                            <div class="im-sidebar-card-title">Mode Petugas</div>
                            <div class="im-sidebar-card-sub">Kasir &amp; Operasional</div>
                        </div>
                    </div>
                    <p class="im-sidebar-card-text">
                        Kelola transaksi penjualan, data pelanggan, serta pencatatan stok harian.
                    </p>
                </div>
            </div>
        @endif

    </aside>

    {{-- MAIN CONTENT --}}
    <div class="im-main-wrapper">

        {{-- TOPBAR --}}
        <header class="im-topbar">
            <div class="im-topbar-left-wrap">
                <button
                    type="button"
                    class="im-mobile-menu-btn"
                    id="mobileMenuButton"
                    aria-label="Buka menu navigasi"
                >
                    <x-icon name="menu" size="22" />
                </button>

                <div>
                    <h2 class="im-topbar-title">@yield('page-title', 'Dashboard')</h2>
                    <p class="im-topbar-subtitle">@yield('page-subtitle', 'IntanMitha Collection Management System')</p>
                </div>
            </div>

            <div class="im-topbar-right">
                <a href="{{ route('profile.edit') }}" class="im-user-chip" title="Lihat Profil Saya">
                    <div class="im-avatar">
                        {{ strtoupper(substr($currentUser->name, 0, 1)) }}
                    </div>
                    <div class="im-user-detail">
                        <div class="im-user-name">{{ $currentUser->name }}</div>
                        <div class="im-user-role">
                            <span class="im-badge {{ $isAdmin ? 'im-badge-primary' : 'im-badge-teal' }}" style="padding: 2px 9px; font-size: 0.78rem;">
                                {{ $userRoleLabel }}
                            </span>
                        </div>
                    </div>
                </a>

                <form
                    action="{{ route('logout') }}"
                    method="POST"
                    class="logout-form"
                    id="logoutForm"
                >
                    @csrf
                    <button
                        type="button"
                        class="im-logout-btn"
                        id="openLogoutModal"
                    >
                        <x-icon name="log-out" size="18" />
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </header>

        {{-- PAGE CONTENT --}}
        <main class="im-content">
            @if (session('success'))
                <div class="im-flash">
                    <span class="im-flash-icon">
                        <x-icon name="check-circle-2" size="20" />
                    </span>
                    <div>
                        <strong>Berhasil</strong>
                        <p>{{ session('success') }}</p>
                    </div>
                </div>
            @endif

            @if (session('error'))
                <div class="im-flash im-flash-error">
                    <span class="im-flash-icon">
                        <x-icon name="alert-circle" size="20" />
                    </span>
                    <div>
                        <strong>Perhatian</strong>
                        <p>{{ session('error') }}</p>
                    </div>
                </div>
            @endif

            @yield('content')
        </main>

    </div>

    {{-- LOGOUT CONFIRMATION MODAL --}}
    <div class="im-modal-overlay" id="logoutModal" aria-hidden="true">
        <div
            class="im-modal"
            role="dialog"
            aria-modal="true"
            aria-labelledby="logoutModalTitle"
        >
            <button
                type="button"
                class="im-modal-close"
                id="closeLogoutModal"
                aria-label="Tutup konfirmasi"
            >
                <x-icon name="x" size="18" />
            </button>

            <div class="im-modal-icon">
                <x-icon name="log-out" size="26" />
            </div>

            <h3 class="im-modal-title" id="logoutModalTitle">
                Keluar dari InoMitha?
            </h3>

            <p class="im-modal-desc">
                Apakah Anda yakin ingin mengakhiri sesi ini? Anda perlu masuk
                kembali untuk mengakses sistem InoMitha.
            </p>

            <div class="im-modal-user">
                <div class="im-avatar">
                    {{ strtoupper(substr($currentUser->name, 0, 1)) }}
                </div>
                <div>
                    <div class="im-user-name">{{ $currentUser->name }}</div>
                    <div class="im-user-role">{{ $userRoleLabel }} &middot; IntanMitha Collection</div>
                </div>
            </div>

            <div class="im-modal-actions">
                <button type="button" class="im-btn im-btn-secondary" id="cancelLogout">
                    Batal
                </button>
                <button type="button" class="im-btn im-btn-primary" id="confirmLogout">
                    <span>Ya, Keluar</span>
                    <x-icon name="arrow-right" size="18" />
                </button>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const mobileMenuButton = document.getElementById('mobileMenuButton');
            const sidebar = document.getElementById('sidebar');
            const sidebarCloseButton = document.getElementById('sidebarCloseButton');

            if (mobileMenuButton && sidebar) {
                mobileMenuButton.addEventListener('click', function (event) {
                    event.stopPropagation();
                    sidebar.classList.toggle('show');
                });

                document.addEventListener('click', function (event) {
                    if (
                        sidebar.classList.contains('show') &&
                        !sidebar.contains(event.target) &&
                        !mobileMenuButton.contains(event.target)
                    ) {
                        sidebar.classList.remove('show');
                    }
                });

                sidebar.querySelectorAll('.im-nav-link').forEach(function (link) {
                    link.addEventListener('click', function () {
                        sidebar.classList.remove('show');
                    });
                });

                document.addEventListener('keydown', function (event) {
                    if (event.key === 'Escape') {
                        sidebar.classList.remove('show');
                    }
                });
            }

            if (sidebarCloseButton && sidebar) {
                sidebarCloseButton.addEventListener('click', function () {
                    sidebar.classList.remove('show');
                });
            }

            const logoutModal = document.getElementById('logoutModal');
            const openLogoutModal = document.getElementById('openLogoutModal');
            const closeLogoutModal = document.getElementById('closeLogoutModal');
            const cancelLogout = document.getElementById('cancelLogout');
            const confirmLogout = document.getElementById('confirmLogout');
            const logoutForm = document.getElementById('logoutForm');

            function showLogoutModal() {
                if (!logoutModal) return;
                logoutModal.classList.add('show');
                logoutModal.setAttribute('aria-hidden', 'false');
                document.body.style.overflow = 'hidden';
                setTimeout(function () {
                    if (cancelLogout) cancelLogout.focus();
                }, 100);
            }

            function hideLogoutModal() {
                if (!logoutModal) return;
                logoutModal.classList.remove('show');
                logoutModal.setAttribute('aria-hidden', 'true');
                document.body.style.overflow = '';
                if (openLogoutModal) openLogoutModal.focus();
            }

            if (openLogoutModal) openLogoutModal.addEventListener('click', showLogoutModal);
            if (closeLogoutModal) closeLogoutModal.addEventListener('click', hideLogoutModal);
            if (cancelLogout) cancelLogout.addEventListener('click', hideLogoutModal);

            if (logoutModal) {
                logoutModal.addEventListener('click', function (event) {
                    if (event.target === logoutModal) hideLogoutModal();
                });
            }

            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape' && logoutModal && logoutModal.classList.contains('show')) {
                    hideLogoutModal();
                }
            });

            if (confirmLogout && logoutForm) {
                confirmLogout.addEventListener('click', function () {
                    confirmLogout.disabled = true;
                    confirmLogout.textContent = 'Keluar...';
                    logoutForm.submit();
                });
            }
        });
    </script>

    @stack('scripts')

</body>
</html>
