<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Inventory') — Katsukai</title>

    {{-- Font Inter --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    {{-- Bootstrap & Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    {{-- Tema Katsukai --}}
    <link href="{{ asset('css/katsukai.css') }}" rel="stylesheet">
</head>
<body>

{{-- ===== TOPBAR HITAM ===== --}}
<div class="topbar-k">
    {{-- Tombol hamburger (muncul di mobile) --}}
    <button class="btn-hamburger" id="btnSidebarToggle" type="button">
        <i class="bi bi-list"></i>
    </button>

    <a href="{{ url('/dashboard') }}" class="brand-box text-decoration-none">
        <img src="{{ asset('images/katsukai2.png') }}" alt="Logo" class="brand-logo">
        <span class="brand-name">Katsukai</span>
    </a>

    <div class="user-menu dropdown">
        <a href="#" class="user-chip dropdown-toggle" data-bs-toggle="dropdown">
            <i class="bi bi-person-circle"></i>
            <span class="user-name">{{ auth()->user()->name ?? 'Pengguna' }}</span>
        </a>
        <ul class="dropdown-menu dropdown-menu-end">
            <li>
                <span class="dropdown-item-text text-muted small">
                    {{ auth()->check() && auth()->user()->isManajer() ? 'Manajer' : 'Kapten Dapur' }}
                </span>
            </li>
            <li><hr class="dropdown-divider"></li>
            <li>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="dropdown-item text-danger">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </button>
                </form>
            </li>
        </ul>
    </div>
</div>

{{-- ===== SIDEBAR TERANG ===== --}}
<div class="sidebar-k">
    <div class="nav-section">Utama</div>

    <a href="{{ route('dashboard') }}"
       class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
        <i class="bi bi-speedometer2"></i> Dashboard
    </a>

    @if(auth()->check() && auth()->user()->isManajer())
        <a href="{{ route('users.index') }}"
           class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
            <i class="bi bi-people"></i> Kelola User
        </a>
    @endif

    <div class="nav-section">Transaksi</div>

    <a href="{{ route('bahan-baku.index') }}"
       class="nav-link {{ request()->routeIs('bahan-baku.*') ? 'active' : '' }}">
        <i class="bi bi-basket"></i> Data Bahan Baku
    </a>

    <a href="{{ route('stok-masuk.index') }}"
       class="nav-link {{ request()->routeIs('stok-masuk.*') ? 'active' : '' }}">
        <i class="bi bi-box-arrow-in-down"></i> Stok Masuk
    </a>

    <a href="{{ route('stok-keluar.index') }}"
       class="nav-link {{ request()->routeIs('stok-keluar.*') ? 'active' : '' }}">
        <i class="bi bi-box-arrow-up"></i> Stok Keluar
    </a>

    <div class="nav-section">Analisis</div>

    <a href="{{ route('prediksi.index') }}"
       class="nav-link {{ request()->routeIs('prediksi.*') ? 'active' : '' }}">
        <i class="bi bi-calculator"></i> Prediksi
    </a>

    @if(auth()->check() && auth()->user()->isManajer())
        <a href="{{ route('laporan.index') }}"
           class="nav-link {{ request()->routeIs('laporan.*') ? 'active' : '' }}">
            <i class="bi bi-bar-chart-line"></i> Laporan & Analisis
        </a>
    @endif
</div>

{{-- Overlay gelap untuk mobile --}}
<div class="sidebar-overlay" id="sidebarOverlay"></div>

{{-- ===== KONTEN ===== --}}
<div class="content-k">

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-circle"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <ul class="mb-0 ps-3">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @yield('content')
</div>

{{-- ===== Modal Konfirmasi Hapus Global ===== --}}
<div class="modal fade" id="modalKonfirmasiHapus" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-body text-center p-4">
                <div class="mb-3">
                    <span class="d-inline-flex align-items-center justify-content-center"
                          style="width:64px;height:64px;border-radius:50%;background:#ffe7e2;">
                        <i class="bi bi-trash3 fs-2" style="color:#c2330f;"></i>
                    </span>
                </div>
                <h6 class="fw-semibold mb-1" id="konfirmasiJudul">Hapus data ini?</h6>
                <p class="text-muted small mb-4" id="konfirmasiPesan">
                    Data yang dihapus tidak bisa dikembalikan.
                </p>
                <div class="d-flex gap-2 justify-content-center">
                    <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-danger px-4" id="konfirmasiHapusBtn">
                        <i class="bi bi-trash"></i> Hapus
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ===== Scripts ===== --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        // ===== Sidebar toggle (mobile) =====
        const sidebar = document.querySelector('.sidebar-k');
        const overlay = document.getElementById('sidebarOverlay');
        const btnToggle = document.getElementById('btnSidebarToggle');

        function openSidebar() {
            sidebar.classList.add('show');
            overlay.classList.add('show');
        }
        function closeSidebar() {
            sidebar.classList.remove('show');
            overlay.classList.remove('show');
        }

        if (btnToggle) btnToggle.addEventListener('click', openSidebar);
        if (overlay) overlay.addEventListener('click', closeSidebar);

        document.querySelectorAll('.sidebar-k .nav-link').forEach(function (link) {
            link.addEventListener('click', function () {
                if (window.innerWidth <= 991) closeSidebar();
            });
        });

        // ===== Modal konfirmasi hapus global =====
        const modalEl = document.getElementById('modalKonfirmasiHapus');
        const modal = new bootstrap.Modal(modalEl);
        const btnHapus = document.getElementById('konfirmasiHapusBtn');
        let formTarget = null;

        document.querySelectorAll('form[data-confirm-delete]').forEach(function (form) {
            form.addEventListener('submit', function (e) {
                e.preventDefault();
                formTarget = form;

                const pesan = form.getAttribute('data-confirm-pesan');
                document.getElementById('konfirmasiPesan').textContent =
                    pesan || 'Data yang dihapus tidak bisa dikembalikan.';

                modal.show();
            });
        });

        btnHapus.addEventListener('click', function () {
            if (formTarget) formTarget.submit();
        });
    });
</script>
@stack('scripts')
</body>
</html>