<!-- sidebar-menu -->
<ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">

    <li class="{{ request()->is('create') ? 'active' : '' }} nav-item menu-open mt-3 mb-4">
        <a href="{{ route('guest.surat.create') }}" class="nav-link active">
            <i class="nav-icon fas fa-plus "></i>
            <p>
                Kirim Surat
            </p>
        </a>
    </li>

    <li class="menu-header small text-uppercase">
        <span class="menu-header-text">Pages</span>
    </li>

    <li class="{{ request()->is('index') ? 'active' : '' }}">
        <a href="/guest/dashboard" class="nav-link">
            <i class="mr-3 nav-icon fas fa-eye"></i>
            <p>Dashboard</p>
        </a>
    </li>

    <li class="{{ request()->is('surat') ? 'active' : '' }}">
        <a href="{{ route('guest.surat.keluar.index') }}" class="nav-link">
            <i class="mr-3 nav-icon fas fa-envelope"></i>
            <p>Surat Keluar</p>
        </a>
    </li>

    <li class="menu-header small text-uppercase">
        <span class="menu-header-text">Profile</span>
    </li>

    <li>
        <form method="POST" action="{{ route('logout') }}">
            <a href="{{ route('logout') }}" class="nav-link logout-link" onclick="event.preventDefault();
                this.closest('form').submit();">
                <i class="mr-3 nav-icon fas fa-door-open"></i>
                <p>Logout</p>
            </a>

            @csrf
        </form>
    </li>

</ul>
