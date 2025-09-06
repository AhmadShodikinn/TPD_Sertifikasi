<aside id="sidebar-wrapper">
    <div class="sidebar-brand">
        <a href="{{ url('/') }}">TPD Sertifikasi</a>
    </div>
    <div class="sidebar-brand sidebar-brand-sm">
        <a href="{{ url('/') }}">TPDS</a>
    </div>

    <ul class="sidebar-menu">
        @section('sidebar')
        <li class="menu-header">Menu</li>

        <li>
            <a class="nav-link" href="{{ url('/arsip') }}">
                <i class="fas fa-archive"></i> <span>Arsip</span>
            </a>
        </li>
        <li>
            <a class="nav-link" href="{{ url('/categories') }}">
                <i class="fas fa-folder"></i> <span>Kategori Surat</span>
            </a>
        </li>
        <li>
            <a class="nav-link" href="{{ url('/about') }}">
                <i class="fas fa-info-circle"></i> <span>About</span>
            </a>
        </li>
        @show
    </ul>
</aside>