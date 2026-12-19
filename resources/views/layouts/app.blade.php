<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - {{ config('app.name') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="{{ asset('css/kopi.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body>
    @php $isAdmin = auth()->user()->isAdmin(); @endphp

    <aside class="sidebar" id="sidebar">
        <div class="brand"><i class="bi bi-cup-hot-fill me-2"></i>Kopi Nusantara</div>
        <nav class="nav flex-column py-2">
            <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"><i class="bi bi-speedometer2"></i> Dashboard</a>

            @if ($isAdmin)
                <div class="menu-title">Master Data</div>
                <a href="{{ route('jenis-kopi.index') }}" class="nav-link {{ request()->routeIs('jenis-kopi.*') ? 'active' : '' }}"><i class="bi bi-tags"></i> Jenis Kopi</a>
                <a href="{{ route('kopi.index') }}" class="nav-link {{ request()->routeIs('kopi.*') ? 'active' : '' }}"><i class="bi bi-cup-straw"></i> Data Kopi &amp; Harga</a>
                <a href="{{ route('stok.index') }}" class="nav-link {{ request()->routeIs('stok.*') ? 'active' : '' }}"><i class="bi bi-box-seam"></i> Stok Kopi</a>
                <a href="{{ route('kasir.index') }}" class="nav-link {{ request()->routeIs('kasir.*') ? 'active' : '' }}"><i class="bi bi-people"></i> Data Kasir</a>
            @endif

            <div class="menu-title">Transaksi</div>
            <a href="{{ route('penjualan.create') }}" class="nav-link {{ request()->routeIs('penjualan.create') ? 'active' : '' }}"><i class="bi bi-cart-plus"></i> Penjualan Baru</a>
            <a href="{{ route('penjualan.index') }}" class="nav-link {{ request()->routeIs('penjualan.index', 'penjualan.show') ? 'active' : '' }}"><i class="bi bi-receipt"></i> Data Penjualan</a>

            <div class="menu-title">Laporan</div>
            <a href="{{ route('laporan.index') }}" class="nav-link {{ request()->routeIs('laporan.*') ? 'active' : '' }}"><i class="bi bi-file-earmark-bar-graph"></i> Laporan Penjualan</a>
        </nav>
    </aside>

    <div class="main">
        <header class="topbar d-flex align-items-center justify-content-between">
            <button class="btn btn-sm btn-outline-kopi d-lg-none" onclick="document.getElementById('sidebar').classList.toggle('show')"><i class="bi bi-list"></i></button>
            <div class="small text-muted d-none d-md-block"><i class="bi bi-calendar3 me-1"></i>{{ now()->translatedFormat('l, d F Y') }}</div>
            <div class="dropdown">
                <a href="#" class="d-flex align-items-center text-decoration-none text-dark dropdown-toggle" data-bs-toggle="dropdown">
                    <span class="rounded-circle bg-kopi text-white d-inline-grid me-2" style="width:36px;height:36px;display:inline-grid;place-items:center">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </span>
                    <span class="d-none d-sm-inline">
                        <span class="fw-semibold">{{ auth()->user()->name }}</span>
                        <span class="badge bg-{{ $isAdmin ? 'dark' : 'secondary' }} ms-1 text-uppercase">{{ auth()->user()->role }}</span>
                    </span>
                </a>
                <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                    <li>
                        <form action="{{ route('logout') }}" method="POST">@csrf
                            <button class="dropdown-item text-danger"><i class="bi bi-box-arrow-right me-1"></i> Logout</button>
                        </form>
                    </li>
                </ul>
            </div>
        </header>

        <main class="content fade-up">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show"><i class="bi bi-check-circle me-1"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show"><i class="bi bi-exclamation-triangle me-1"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
            @endif
            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show">
                    <ul class="mb-0 ps-3">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        const rupiah = n => 'Rp ' + Math.round(n || 0).toLocaleString('id-ID');

        // ===== Popup custom (SweetAlert2) bertema kopi =====
        const KopiSwal = Swal.mixin({
            customClass: { popup: 'kopi-popup', confirmButton: 'btn btn-kopi px-4 mx-1', cancelButton: 'btn btn-outline-kopi px-4 mx-1' },
            buttonsStyling: false,
            reverseButtons: true,
            showClass: { popup: 'animate-pop-in' },
        });

        window.konfirmasi = (text, opt = {}) => KopiSwal.fire({
            title: opt.title || 'Yakin?',
            text,
            iconHtml: opt.iconHtml || '<i class="bi bi-cup-hot"></i>',
            icon: opt.icon || 'question',
            showCancelButton: true,
            confirmButtonText: opt.ok || 'Ya, lanjutkan',
            cancelButtonText: opt.cancel || 'Batal',
            focusCancel: !!opt.danger,
            customClass: opt.danger
                ? { popup: 'kopi-popup', confirmButton: 'btn btn-danger px-4 mx-1', cancelButton: 'btn btn-outline-kopi px-4 mx-1' }
                : undefined,
        }).then(r => r.isConfirmed);

        window.peringatan = (text, title = 'Perhatian') => KopiSwal.fire({
            title, text, icon: 'warning', iconHtml: '<i class="bi bi-exclamation-lg"></i>', confirmButtonText: 'Oke, mengerti',
        });

        window.toast = (text, icon = 'warning') => Swal.fire({
            toast: true, position: 'top-end', icon, title: text, showConfirmButton: false, timer: 2500, timerProgressBar: true,
        });

        // Konfirmasi hapus untuk semua form-delete
        document.querySelectorAll('form.form-delete').forEach(f => f.addEventListener('submit', async e => {
            e.preventDefault();
            const ok = await konfirmasi(f.dataset.confirm || 'Yakin ingin menghapus data ini?', {
                title: 'Hapus data?', icon: 'warning', iconHtml: '<i class="bi bi-trash3"></i>', ok: 'Ya, hapus', danger: true,
            });
            if (ok) f.submit();
        }));
// Notifikasi Sukses/Gagal hilang otomatis setelah 3.5 detik
document.querySelectorAll('.alert-success,.alert-danger:not(:has(ul))').forEach(el => {
    setTimeout(() => bootstrap.Alert.getOrCreateInstance(el).close(), 3500);
});
    </script>
    @stack('scripts')
</body>
</html>