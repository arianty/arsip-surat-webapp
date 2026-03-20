<!-- sidebar-menu -->
<ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">

    <li class="{{ request()->is('create') ? 'active' : '' }} nav-item menu-open mt-3 mb-4">
        <a href="{{ route('dashboard.compose.paragraf') }}" class="nav-link active">
            <i class="nav-icon fas fa-plus "></i>
            <p>
                Buat Surat
            </p>
        </a>
    </li>

    <li class="menu-header small text-uppercase">
        <span class="menu-header-text">Halaman</span>
    </li>

    <li class="{{ request()->is('dashboard') ? 'active' : '' }}">
        <a href="{{ route('dashboard.index') }}" class="nav-link">
            <i class="mr-3 nav-icon fas fa-home"></i>
            <p>Dashboard</p>
        </a>
    </li>

    <li class="{{ request()->is('inbox') ? 'active' : '' }}">
        <a href="{{ route('dashboard.surat.suratmasuk') }}" class="nav-link">
            <i class="mr-3 nav-icon fas fa-inbox"></i>
            <p>Surat Masuk</p>
            <span class="badge bg-info float-right">{{ getInboxCount() }}</span>
        </a>
    </li>

    <li class="{{ request()->is('inbox') ? 'active' : '' }}">
        <a href="{{ route('dashboard.surat_masuk.index') }}" class="nav-link">
            <i class="mr-3 nav-icon fas fa-envelope-open"></i>
            <p>Arsip Surat Masuk</p>
        </a>
    </li>

    <li class="{{ request()->is('inbox') ? 'active' : '' }}">
        <a href="{{ route('dashboard.surat_keluar.index') }}" class="nav-link">
            <i class="mr-3 nav-icon fas fa-envelope"></i>
            <p>Arsip Surat Keluar</p>
        </a>
    </li>

    {{-- <li class="{{ request()->is('template') ? 'active' : '' }}">
        <a href="/template-surat" class="nav-link">
            <i class="mr-3 nav-icon fas fa-paperclip"></i>
            <p>Template Surat</p>
        </a>
    </li> --}}

    {{-- <li class="{{ request()->is('trash') ? 'active' : '' }}">
        <a href="/trash" class="nav-link">
            <i class="mr-3 nav-icon fas fa-trash-alt"></i>
            <p>Trash</p>
        </a>
    </li> --}}

    <li class="menu-header small text-uppercase mt-3">
        <span class="menu-header-text">Profil</span>
    </li>

    <li class="{{ request()->is('dataadmin') ? 'active' : '' }}">
        <a href="{{ route('dashboard.data-admin.index') }}" class="nav-link">
            <i class="mr-3 nav-icon fas fa-user"></i>
            <p>Akun</p>
        </a>
    </li>

    <li>
        <form method="POST" action="{{ route('logout') }}">
            <a href="{{ route('logout') }}" class="nav-link logout-link" onclick="event.preventDefault();
                this.closest('form').submit();">
                <i class="mr-2 nav-icon fas fa-door-open"></i>
                <p>Logout</p>
            </a>

            @csrf
        </form>
    </li>



</ul>
