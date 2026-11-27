<style>
    /* Area menu: boleh menyusut & scroll di dalam sidebar (tanpa menimpa kartu profil) */
    .sidebar-wrapper .sidebar-nav {
        flex: 1 1 auto;
        min-height: 0;
        overflow-y: auto;
        scrollbar-width: none;
    }
    .sidebar-wrapper .sidebar-nav::-webkit-scrollbar { display: none; }

    /* Menu lebih rapat supaya semua item muat di layar */
    .sidebar-wrapper .sidebar-menu-link { padding-top: .55rem; padding-bottom: .55rem; }
    .sidebar-wrapper .sidebar-profile { flex-shrink: 0; }
</style>

{{-- Sidebar Admin --}}
<div class="sidebar-wrapper" id="sidebar">

    <a href="{{ route('dashboard') }}"
       class="sidebar-brand d-flex align-items-center gap-2">
        <img src="{{ asset('assets-guest/img/logo-sadabi.jpeg') }}"
             alt="Logo SaDaBi"
             class="rounded-circle"
             style="width:30px;height:30px;object-fit:cover;">
        <span>SaDaBi Admin</span>
    </a>

    <div class="sidebar-nav">

        <div class="sidebar-menu-section">
            <div class="sidebar-menu-title">Menu</div>
            <ul class="sidebar-menu-list">
                <li class="sidebar-menu-item">
                    <a href="{{ route('dashboard') }}"
                       class="sidebar-menu-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <i class="bi bi-grid-fill"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
            </ul>
        </div>

        <div class="sidebar-menu-section">
            <div class="sidebar-menu-title">Master Data</div>
            <ul class="sidebar-menu-list">

                <li class="sidebar-menu-item">
                    <a href="{{ route('pelanggan.index') }}"
                       class="sidebar-menu-link {{ request()->routeIs('pelanggan.*') ? 'active' : '' }}">
                        <i class="bi bi-people-fill"></i>
                        <span>Pelanggan</span>
                    </a>
                </li>

                                <li class="sidebar-menu-item">
                    <a href="{{ route('user.index') }}"
                       class="sidebar-menu-link {{ request()->routeIs('user.*') ? 'active' : '' }}">
                        <i class="bi bi-person-badge-fill"></i>
                        <span>User</span>
                    </a>
                </li>

                <li class="sidebar-menu-item">
                    <a href="{{ route('donat.index') }}"
                       class="sidebar-menu-link {{ request()->routeIs('donat.*') ? 'active' : '' }}">
                        <i class="bi bi-bag-fill"></i>
                        <span>Donat</span>
                    </a>
                </li>

                <li class="sidebar-menu-item">
                    <a href="{{ route('kategori.index') }}"
                       class="sidebar-menu-link {{ request()->routeIs('kategori.*') ? 'active' : '' }}">
                        <i class="bi bi-tags-fill"></i>
                        <span>Kategori</span>
                    </a>
                </li>

            </ul>
        </div>

        <div class="sidebar-menu-section">
            <div class="sidebar-menu-title">Transaksi</div>
            <ul class="sidebar-menu-list">

                <li class="sidebar-menu-item">
                    <a href="{{ route('pesanan.index') }}"
                       class="sidebar-menu-link {{ request()->routeIs('pesanan.*') ? 'active' : '' }}">
                        <i class="bi bi-cart-fill"></i>
                        <span>Pesanan</span>
                    </a>
                </li>

                <li class="sidebar-menu-item">
                    <a href="{{ route('detail_pesanan.index') }}"
                       class="sidebar-menu-link {{ request()->routeIs('detail_pesanan.*') ? 'active' : '' }}">
                        <i class="bi bi-clipboard-check-fill"></i>
                        <span>Detail Pesanan</span>
                    </a>
                </li>

            </ul>
        </div>
    </div>

    <div class="sidebar-profile">
        <img src="{{ asset('assets-admin/images/profil-admin.jpeg') }}"
             alt="Administrator"
             class="rounded-circle"
             style="width:38px;height:38px;object-fit:cover;">

        <div class="sidebar-profile-info">
            <div class="sidebar-profile-name">{{ auth()->user()->name }}</div>
            <div class="sidebar-profile-email">{{ auth()->user()->roleLabel() }}</div>
        </div>
    </div>
</div>