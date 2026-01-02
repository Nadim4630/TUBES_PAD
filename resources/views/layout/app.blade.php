<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KOMA Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" rel="stylesheet" />
</head>
<body>
    <div class="app-layout">
        <aside class="sidebar">
            <div class="sidebar-header">
                <div class="logo-box">K</div>
                <div class="logo-text">
                    <h1>KOMA</h1>
                    <p>MANAGEMENT</p>
                </div>
            </div>
            <nav class="sidebar-nav">
                <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">
                    <span class="material-symbols-outlined {{ request()->routeIs('home') ? 'filled' : '' }}">inventory_2</span>
                    Inventory
                </a>
                <a href="{{ route('barang.index') }}" class="nav-link {{ request()->routeIs('barang.*') ? 'active' : '' }}">
                    <span class="material-symbols-outlined {{ request()->routeIs('barang.*') ? 'filled' : '' }}">category</span>
                    Master Barang
                </a>
                <a href="{{ route('masuk.index') }}" class="nav-link {{ request()->routeIs('masuk.*') ? 'active' : '' }}">
                    <span class="material-symbols-outlined {{ request()->routeIs('masuk.*') ? 'filled' : '' }}">download</span>
                    Barang Masuk
                </a>
                <a href="{{ route('keluar.index') }}" class="nav-link {{ request()->routeIs('keluar.*') ? 'active' : '' }}">
                    <span class="material-symbols-outlined {{ request()->routeIs('keluar.*') ? 'filled' : '' }}">upload</span>
                    Barang Keluar
                </a>
                <a href="{{ route('laporan.index') }}" class="nav-link {{ request()->routeIs('laporan.index') ? 'active' : '' }}">
                    <span class="material-symbols-outlined {{ request()->routeIs('laporan.index') ? 'filled' : '' }}">monitoring</span>
                    Laporan
                </a>
            </nav>
            <div class="sidebar-footer">
                <a href="{{ route('logout') }}" class="nav-link">
                    <span class="material-symbols-outlined">logout</span>
                    Keluar
                </a>
            </div>
        </aside>
        <div class="main-wrapper">
            <header class="top-header">
                <div class="search-container">
                    <span class="material-symbols-outlined search-icon">search</span>
                    <input type="text" class="search-input" placeholder="Cari sesuatu...">
                </div>
                <div class="header-actions">
                    <div class="action-btn"><span class="material-symbols-outlined">notifications</span></div>
                    <div class="user-profile">
                        <div class="avatar">A</div>
                        <div>
                            <div style="font-weight: 600;">Admin</div>
                            <div style="color: var(--text-secondary); font-size: 0.75rem;">Administrator</div>
                        </div>
                    </div>
                </div>
            </header>
            <main class="content-body">
                <div class="container">
                    @yield('content')
                </div>
            </main>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
