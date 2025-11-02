<aside class="menu-sidebar d-none d-lg-block">
    <div class="logo">
        <a href="{{ route('admin.dashboard') }}">
            <img src="{{ asset('CoolAdmin/images/icon/logo.png') }}" alt="CoolAdmin" />
        </a>
    </div>

    <div class="menu-sidebar__content js-scrollbar1">
        <nav class="navbar-sidebar">
            <ul class="list-unstyled navbar__list">

                {{-- DASHBOARD --}}
                <li class="{{ request()->is('admin/dashboard') ? 'active' : '' }}">
                    <a href="{{ route('admin.dashboard') }}">
                        <i class="fas fa-tachometer-alt"></i>Dashboard
                    </a>
                </li>

                {{-- PRODUK --}}
                <li class="{{ request()->is('admin/produk*') ? 'active' : '' }}">
                    <a href="{{ route('admin.produk.index') }}">
                        <i class="fas fa-box"></i>Produk
                    </a>
                </li>

                {{-- KASIR --}}
                <li class="{{ request()->is('kasir*') ? 'active' : '' }}">
                    <a href="{{ route('kasir.dashboard') }}">
                        <i class="fas fa-users"></i>Kasir
                    </a>
                </li>

                {{-- LAPORAN --}}
                <li class="{{ request()->is('admin/laporan*') ? 'active' : '' }}">
                    <a href="{{ route('admin.laporan') }}">
                        <i class="fas fa-chart-line"></i>Laporan
                    </a>
                </li>

                {{-- LOGOUT --}}
                <li>
                    <a href="{{ route('logout') }}"
                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <i class="fas fa-sign-out-alt text-danger"></i>Logout
                    </a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
                        @csrf
                    </form>
                </li>

            </ul>
        </nav>
    </div>
</aside>
