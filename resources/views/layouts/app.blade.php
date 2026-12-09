<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — SI-KADU</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <!-- DataTables -->
    <link href="https://cdn.datatables.net/2.1.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">

    <!-- Select2 -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet">

    <!-- Summernote -->
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote-bs5.min.css" rel="stylesheet">

    <style>
        :root {
            --sidebar-width: 270px;
            --sidebar-collapsed: 70px;
            --primary: #6366f1;
            --primary-dark: #4f46e5;
            --primary-light: #818cf8;
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
            --info: #06b6d4;
            --sidebar-bg: #172554;
            --sidebar-text: #cbd5e1;
            --sidebar-active: #6366f1;
            --topbar-height: 64px;
        }

        * { box-sizing: border-box; }

        body {
            font-family: 'Inter', sans-serif;
            background: #f1f5f9;
            color: #1e293b;
            overflow-x: hidden;
        }

        /* ─── SIDEBAR MODERN HEALTHCARE ───────────────── */
        .sidebar {
            position: fixed;
            top: 0; left: 0; bottom: 0;
            width: var(--sidebar-width);
            background: linear-gradient(180deg, #172554 0%, #1e3a8a 100%);
            z-index: 1040;
            display: flex;
            flex-direction: column;
            transition: transform 0.3s ease, width 0.3s ease;
            overflow-y: auto;
            overflow-x: hidden;
        }

        .sidebar-brand {
            padding: 1.25rem 1.5rem;
            border-bottom: 1px solid rgba(255,255,255,.12);
            display: flex;
            align-items: center;
            gap: 0.75rem;
            text-decoration: none;
        }

        .sidebar-brand .brand-icon {
            width: 42px; height: 42px;
            background: linear-gradient(135deg, #818cf8, #6366f1);
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.2rem; color: #fff;
            flex-shrink: 0;
            box-shadow: 0 4px 12px rgba(99,102,241,.3);
        }

        .sidebar-brand .brand-text h6 {
            color: #fff; margin: 0; font-size: 0.95rem;
            font-weight: 700; letter-spacing: 0.03em;
        }

        .sidebar-brand .brand-text small {
            color: #cbd5e1; font-size: 0.7rem;
            display: block; margin-top: 2px;
        }

        .sidebar-nav { flex: 1; padding: 1rem 0 1.5rem; }

        .nav-label {
            font-size: 0.65rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.12em;
            color: #a5b4fc;
            padding: 0.85rem 1.5rem 0.45rem;
        }

        .sidebar .nav-link {
            display: flex; align-items: center; gap: 0.8rem;
            padding: 0.75rem 1.25rem;
            margin: 0.15rem 0.75rem;
            border-radius: 11px;
            color: #dbeafe;
            font-size: 0.875rem;
            font-weight: 500;
            text-decoration: none;
            transition: all 0.25s ease;
            white-space: nowrap;
        }

        .sidebar .nav-link:hover {
            background: rgba(255,255,255,.12);
            color: #fff;
            transform: translateX(3px);
        }

        .sidebar .nav-link.active {
            background: linear-gradient(135deg, #6366f1, #818cf8);
            color: #fff;
            font-weight: 600;
            box-shadow: 0 5px 15px rgba(99,102,241,.35);
        }

        .sidebar .nav-link .nav-icon {
            width: 20px; text-align: center;
            font-size: 1rem; flex-shrink: 0;
            color: #a5b4fc;
        }

        .sidebar .nav-link.active .nav-icon { color: #fff; }

        .sidebar-footer {
            border-top: 1px solid rgba(255,255,255,.12);
            padding: 1rem 1.25rem;
        }

        .sidebar-user {
            display: flex; align-items: center; gap: 0.75rem;
        }

        .sidebar-user .avatar {
            width: 36px; height: 36px;
            background: linear-gradient(135deg, #818cf8, #6366f1);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            color: #fff; font-size: 0.8rem;
            font-weight: 700; flex-shrink: 0;
        }

        .sidebar-user .user-info { min-width: 0; }

        .sidebar-user .user-name {
            color: #fff; font-size: 0.82rem; font-weight: 600;
            white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
        }

        .sidebar-user .user-role {
            font-size: 0.68rem; color: #cbd5e1; display: block;
        }

        /* ─── TOPBAR ───────────────────────────────── */
        .topbar {
            position: fixed;
            top: 0;
            left: var(--sidebar-width);
            right: 0;
            height: var(--topbar-height);
            background: rgba(255,255,255,.95);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid #e2e8f0;
            z-index: 1030;
            display: flex; align-items: center;
            padding: 0 1.5rem;
            gap: 1rem;
            transition: left 0.3s ease;
        }

        .topbar-brand-mobile {
            display: none;
            align-items: center; gap: 0.6rem;
            font-size: 0.95rem; font-weight: 700; color: #1e293b;
        }

        .page-title {
            font-size: 0.95rem;
            font-weight: 600;
            color: #1e293b;
            flex: 1;
        }

        .btn-sidebar-toggle {
            border: none; background: none;
            padding: 0.4rem;
            border-radius: 8px;
            cursor: pointer;
            color: #64748b;
            font-size: 1.3rem;
            line-height: 1;
            transition: background .2s;
        }
        .btn-sidebar-toggle:hover { background: #f1f5f9; }

        /* ─── MAIN CONTENT ─────────────────────────── */
        .main-wrapper {
            margin-left: var(--sidebar-width);
            padding-top: var(--topbar-height);
            min-height: 100vh;
            transition: margin-left 0.3s ease;
        }

        .content-area {
            padding: 1.75rem;
        }

        /* ─── SIDEBAR OVERLAY (mobile) ─────────────── */
        .sidebar-overlay {
            display: none;
            position: fixed; inset: 0;
            background: rgba(0,0,0,.55);
            z-index: 1039;
        }

        /* ─── CARDS ────────────────────────────────── */
        .card {
            border: none !important;
            border-radius: 16px !important;
            box-shadow: 0 1px 3px rgba(0,0,0,.06), 0 4px 16px rgba(0,0,0,.05) !important;
        }

        .card-header {
            background: #fff !important;
            border-bottom: 1px solid #f1f5f9 !important;
            border-radius: 16px 16px 0 0 !important;
            padding: 1rem 1.25rem !important;
            font-weight: 600;
            color: #1e293b;
        }

        /* ─── STAT CARDS ───────────────────────────── */
        .stat-card {
            border-radius: 16px;
            padding: 1.4rem 1.5rem;
            position: relative;
            overflow: hidden;
            color: #fff;
        }
        .stat-card::after {
            content: '';
            position: absolute;
            right: -20px; bottom: -20px;
            width: 100px; height: 100px;
            background: rgba(255,255,255,.12);
            border-radius: 50%;
        }
        .stat-card .stat-icon {
            width: 46px; height: 46px;
            background: rgba(255,255,255,.2);
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.3rem; margin-bottom: 1rem;
        }
        .stat-card .stat-value { font-size: 2rem; font-weight: 800; line-height: 1; }
        .stat-card .stat-label { font-size: 0.8rem; opacity: 0.85; margin-top: 0.25rem; }
        .stat-card .stat-trend { font-size: 0.75rem; opacity: 0.8; margin-top: 0.5rem; }

        /* ─── TABLE ────────────────────────────────── */
        .table {
            font-size: 0.875rem;
        }
        .table thead th {
            background: #f8fafc;
            font-weight: 600;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #64748b;
            border-bottom: 1px solid #e2e8f0;
            padding: 0.9rem 0.9rem;
        }
        .table tbody td {
            padding: 0.85rem 0.9rem;
            vertical-align: middle;
            border-bottom: 1px solid #f1f5f9;
        }
        .table tbody tr:last-child td { border-bottom: none; }
        .table-hover tbody tr:hover { background: #f8fafc; }

        /* ─── BADGE ────────────────────────────────── */
        .badge { font-size: 0.72rem; padding: 0.35em 0.75em; border-radius: 6px; font-weight: 600; }

        /* ─── BUTTONS ──────────────────────────────── */
        .btn { border-radius: 10px; font-weight: 500; font-size: 0.875rem; }
        .btn-primary { background: var(--primary); border-color: var(--primary); }
        .btn-primary:hover { background: var(--primary-dark); border-color: var(--primary-dark); }
        .btn-sm { font-size: 0.78rem; border-radius: 8px; padding: 0.3rem 0.7rem; }

        /* ─── FORM CONTROLS ────────────────────────── */
        .form-control, .form-select {
            border-radius: 10px; border: 1.5px solid #e2e8f0;
            font-size: 0.875rem; padding: 0.6rem 0.9rem;
            transition: border-color .2s, box-shadow .2s;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(99,102,241,.12);
        }
        .form-label { font-size: 0.82rem; font-weight: 600; color: #374151; margin-bottom: 0.4rem; }

        /* ─── ALERT ────────────────────────────────── */
        .alert { border-radius: 12px; border: none; font-size: 0.875rem; }

        /* ─── PAGINATION ───────────────────────────── */
        .dataTables_wrapper .dataTables_paginate .paginate_button {
            border-radius: 8px !important; padding: 0.3rem 0.6rem !important;
        }
        .dataTables_wrapper { font-size: 0.875rem; }

        /* ─── SCROLL INDICATOR ─────────────────────── */
        .table-responsive { border-radius: 0 0 16px 16px; }

        /* ─── BADGE BG CUSTOM ──────────────────────── */
        .bg-indigo { background: #6366f1 !important; }

        /* ──────────────────────────────────────────── */
        /* RESPONSIVE                                   */
        /* ──────────────────────────────────────────── */
        @media (max-width: 991.98px) {
            .sidebar {
                transform: translateX(calc(-1 * var(--sidebar-width)));
            }
            .sidebar.show {
                transform: translateX(0);
            }
            .sidebar-overlay.show { display: block; }

            .topbar { left: 0; }
            .topbar-brand-mobile { display: flex; }

            .main-wrapper { margin-left: 0; }

            .content-area { padding: 1.1rem; }
        }

        @media (max-width: 575.98px) {
            .content-area { padding: 0.9rem; }
            .stat-card { padding: 1.1rem 1.2rem; }
            .stat-card .stat-value { font-size: 1.6rem; }
            .page-title { display: none; }
        }

        /* ─── SCROLL BAR ───────────────────────────── */
        ::-webkit-scrollbar { width: 5px; height: 5px; }
        ::-webkit-scrollbar-track { background: #f1f5f9; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
    </style>
    @stack('styles')
</head>
<body>

<!-- Sidebar Overlay -->
<div class="sidebar-overlay" id="sidebarOverlay"></div>

<!-- ─── SIDEBAR ─────────────────────────────── -->
<aside class="sidebar" id="sidebar">
    <a href="{{ route('dashboard') }}" class="sidebar-brand">
        <div class="brand-icon"><i class="bi bi-heart-pulse-fill"></i></div>
        <div class="brand-text">
            <h6>SI-KADU</h6>
            <small>Sistem Informasi Posyandu</small>
        </div>
    </a>

    <nav class="sidebar-nav">
        <div class="nav-label">Utama</div>
        <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <span class="nav-icon"><i class="bi bi-grid-1x2-fill"></i></span>
            <span>Dashboard</span>
        </a>

        <div class="nav-label mt-2">Alur 5 Meja</div>
        <a href="{{ route('klien.index') }}" class="nav-link {{ request()->routeIs('klien.*') ? 'active' : '' }}">
            <span class="nav-icon"><i class="bi bi-people-fill"></i></span>
            <span>Meja 1 – Biodata Klien</span>
        </a>
        <a href="{{ route('pendaftaran.index') }}" class="nav-link {{ request()->routeIs('pendaftaran.*') ? 'active' : '' }}">
            <span class="nav-icon"><i class="bi bi-clipboard2-check-fill"></i></span>
            <span>Meja 1 – Pendaftaran</span>
        </a>
        <a href="{{ route('penimbangan.index') }}" class="nav-link {{ request()->routeIs('penimbangan.*') ? 'active' : '' }}">
            <span class="nav-icon"><i class="bi bi-graph-up-arrow"></i></span>
            <span>Meja 2 – Penimbangan</span>
        </a>
        <a href="{{ route('interpretasi.index') }}" class="nav-link {{ request()->routeIs('interpretasi.*') ? 'active' : '' }}">
            <span class="nav-icon"><i class="bi bi-activity"></i></span>
            <span>Meja 3 – KMS</span>
        </a>
        <a href="{{ route('penyuluhan.index') }}" class="nav-link {{ request()->routeIs('penyuluhan.*') ? 'active' : '' }}">
            <span class="nav-icon"><i class="bi bi-chat-left-text-fill"></i></span>
            <span>Meja 4 – Penyuluhan</span>
        </a>
        <a href="{{ route('tindakan.index') }}" class="nav-link {{ request()->routeIs('tindakan.*') ? 'active' : '' }}">
            <span class="nav-icon"><i class="bi bi-capsule-pill"></i></span>
            <span>Meja 5 – Tindakan</span>
        </a>

        <div class="nav-label mt-2">Laporan</div>
        <a href="{{ route('laporan.index') }}" class="nav-link {{ request()->routeIs('laporan.*') ? 'active' : '' }}">
            <span class="nav-icon"><i class="bi bi-file-earmark-pdf-fill"></i></span>
            <span>Cetak PDF</span>
        </a>

        @if(auth()->user()?->isAdministrator())
        <div class="nav-label mt-2">Admin</div>
        <a href="{{ route('master-penyuluhan.index') }}" class="nav-link {{ request()->routeIs('master-penyuluhan.*') ? 'active' : '' }}">
            <span class="nav-icon"><i class="bi bi-journal-richtext"></i></span>
            <span>Master Penyuluhan</span>
        </a>
        <a href="{{ route('master-tindakan.index') }}" class="nav-link {{ request()->routeIs('master-tindakan.*') ? 'active' : '' }}">
            <span class="nav-icon"><i class="bi bi-bandaid-fill"></i></span>
            <span>Master Tindakan</span>
        </a>
        <a href="{{ route('users.index') }}" class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
            <span class="nav-icon"><i class="bi bi-person-gear"></i></span>
            <span>Manajemen User</span>
        </a>
        @endif
    </nav>

    <!-- Sidebar footer user info -->
    <div class="sidebar-footer">
        <div class="sidebar-user">
            <div class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</div>
            <div class="user-info flex-grow-1 min-width-0">
                <div class="user-name">{{ auth()->user()->name }}</div>
                <span class="user-role">{{ ucfirst(auth()->user()->role) }}</span>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-sm btn-link p-0 text-secondary" title="Keluar">
                    <i class="bi bi-box-arrow-right fs-5"></i>
                </button>
            </form>
        </div>
    </div>
</aside>

<!-- ─── TOPBAR ───────────────────────────────── -->
<header class="topbar">
    <button class="btn-sidebar-toggle" id="sidebarToggle">
        <i class="bi bi-list"></i>
    </button>

    <div class="topbar-brand-mobile">
        <span style="color:var(--primary)"><i class="bi bi-heart-pulse-fill"></i></span>
        SI-KADU
    </div>

    <div class="page-title">@yield('page-title', 'Dashboard')</div>

    <div class="d-flex align-items-center gap-2 ms-auto">
        <!-- Period badge -->
        <span class="badge bg-indigo d-none d-sm-inline-flex">
            <i class="bi bi-calendar3 me-1"></i>{{ now()->translatedFormat('M Y') }}
        </span>
        <!-- Mobile logout -->
        <div class="d-lg-none">
            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-sm btn-outline-danger" title="Keluar">
                    <i class="bi bi-box-arrow-right"></i>
                </button>
            </form>
        </div>
    </div>
</header>

<!-- ─── MAIN ─────────────────────────────────── -->
<main class="main-wrapper">
    <div class="content-area">

        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2 mb-3" role="alert">
            <i class="bi bi-check-circle-fill flex-shrink-0"></i>
            <div>{{ session('success') }}</div>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
        </div>
        @endif

        @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2 mb-3" role="alert">
            <i class="bi bi-exclamation-triangle-fill flex-shrink-0"></i>
            <div>{{ session('error') }}</div>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
        </div>
        @endif

        @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show mb-3" role="alert">
            <div class="d-flex align-items-center gap-2 mb-1">
                <i class="bi bi-exclamation-triangle-fill"></i>
                <strong>Terdapat kesalahan:</strong>
            </div>
            <ul class="mb-0 mt-1 ps-3">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif

        @yield('content')
    </div>
</main>

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/2.1.8/js/dataTables.min.js"></script>
<script src="https://cdn.datatables.net/2.1.8/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote-bs5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://code.highcharts.com/highcharts.js"></script>

<script>
$(function () {
    /* ─── Sidebar toggle ─────────────────── */
    const sidebar  = document.getElementById('sidebar');
    const overlay  = document.getElementById('sidebarOverlay');
    const toggle   = document.getElementById('sidebarToggle');

    function openSidebar() {
        sidebar.classList.add('show');
        overlay.classList.add('show');
        document.body.style.overflow = 'hidden';
    }
    function closeSidebar() {
        sidebar.classList.remove('show');
        overlay.classList.remove('show');
        document.body.style.overflow = '';
    }

    toggle.addEventListener('click', () => {
        if (window.innerWidth < 992) {
            sidebar.classList.contains('show') ? closeSidebar() : openSidebar();
        }
    });
    overlay.addEventListener('click', closeSidebar);

    /* ─── DataTables ─────────────────────── */
    if ($('.datatable').length) {
        $('.datatable').DataTable({
            responsive: true,
            scrollX: true,
            language: {
                search: 'Cari:',
                lengthMenu: 'Tampilkan _MENU_ data',
                info: '_START_–_END_ dari _TOTAL_',
                infoEmpty: 'Tidak ada data',
                zeroRecords: 'Data tidak ditemukan',
                paginate: { next: '›', previous: '‹' }
            }
        });
    }

    /* ─── Select2 ────────────────────────── */
    if ($('.select2').length) {
        $('.select2').select2({ theme: 'bootstrap-5', width: '100%' });
    }

    /* ─── Summernote ─────────────────────── */
    if ($('.summernote').length) {
        $('.summernote').summernote({ height: 220, toolbar: [
            ['style', ['bold','italic','underline','clear']],
            ['para', ['ul','ol']],
            ['view', ['fullscreen','codeview']]
        ]});
    }

    /* ─── SweetAlert feedback ────────────── */
    @if(session('success'))
        Swal.fire({
            icon: 'success', title: 'Berhasil',
            text: @json(session('success')),
            timer: 2500, showConfirmButton: false,
            toast: true, position: 'top-end'
        });
    @endif

    @if(session('error'))
        Swal.fire({
            icon: 'error', title: 'Gagal',
            text: @json(session('error')),
            toast: true, position: 'top-end', timer: 3500
        });
    @endif

    /* ─── Confirm delete ─────────────────── */
    $(document).on('submit', '.form-delete', function (e) {
        e.preventDefault();
        const form = this;
        Swal.fire({
            title: 'Hapus data ini?',
            text: 'Tindakan ini tidak dapat dibatalkan.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal',
            borderRadius: '16px'
        }).then(r => { if (r.isConfirmed) form.submit(); });
    });
});
</script>
@stack('scripts')
</body>
</html>
