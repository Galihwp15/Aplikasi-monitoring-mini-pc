<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

    <!-- Sidebar - Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="index.html">
        <div class="sidebar-brand-icon rotate-n-15">
            {{-- <i class="fas fa-laugh-wink"></i> --}}
        </div>
        <div class="sidebar-brand-text mx-3">
            Moninoring App
        </div>
    </a>

    <!-- Divider -->
    <hr class="sidebar-divider my-0">

    <!-- Nav Item - Dashboard -->
    <li class="nav-item {{ request()->is('apps/master/dashboard') ? 'active' : '' }}">
        <a class="nav-link" href="{{ url('/apps/master/dashboard') }}">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Dashboard</span>
        </a>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider">

    <!-- Heading -->
    <div class="sidebar-heading">
        Menu
    </div>

    @php
        $masterActive = request()->is('apps/master/mini-pc') ||
                        request()->is('apps/master/wilayah') ||
                        request()->is('apps/master/pengajuan-password');
    @endphp

    <li class="nav-item {{ $masterActive ? 'active' : '' }}">
        <a class="nav-link {{ $masterActive ? '' : 'collapsed' }}" href="#" data-toggle="collapse" data-target="#collapseTwo"
        aria-expanded="{{ $masterActive ? 'true' : 'false' }}" aria-controls="collapseTwo">
            <i class="fas fa-fw fa-bars"></i>
            <span>Master</span>
        </a>
        <div id="collapseTwo" class="collapse {{ $masterActive ? 'show' : '' }}" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <a class="collapse-item {{ request()->is('apps/master/mini-pc') ? 'active' : '' }}" href="{{ url('/apps/master/mini-pc') }}">
                    Data Mini PC
                </a>
                <a class="collapse-item {{ request()->is('apps/master/wilayah') ? 'active' : '' }}" href="{{ url('/apps/master/wilayah') }}">
                    Wilayah
                </a>
                <a class="collapse-item {{ request()->is('apps/master/pengajuan-password') ? 'active' : '' }}" href="{{ url('/apps/master/pengajuan-password') }}">
                    Pengajuan Password
                </a>
            </div>
        </div>
    </li>

    @php
        $riwayatActive = request()->is('apps/master/notifikasi') ||
                        request()->is('apps/master/kendala-mini-pc') ||
                        request()->is('apps/master/pengerjaan-mini-pc') ||
                        request()->is('apps/master/aktifitas-login')
    @endphp

    <li class="nav-item {{ $riwayatActive ? 'active' : '' }}">
        <a class="nav-link {{ $riwayatActive ? '' : 'collapsed' }}" href="#" data-toggle="collapse" data-target="#collapseRiwayat"
            aria-expanded="{{ $riwayatActive ? 'true' : 'false' }}" aria-controls="collapseRiwayat">
            <i class="fas fa-fw fa-book"></i>
            <span>Riwayat</span>
        </a>
        <div id="collapseRiwayat" class="collapse {{ $riwayatActive ? 'show' : '' }}" aria-labelledby="headingUtilities" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <a class="collapse-item {{ request()->is('apps/master/notifikasi') ? 'active' : '' }}" href="{{ url('/apps/master/notifikasi') }}">Notifikasi</a>
                <a class="collapse-item {{ request()->is('apps/master/kendala-mini-pc') ? 'active' : '' }}" href="{{ url('/apps/master/kendala-mini-pc') }}">Kendala Mini PC</a>
                <a class="collapse-item {{ request()->is('apps/master/pengerjaan-mini-pc') ? 'active' : '' }}" href="{{ url('/apps/master/pengerjaan-mini-pc') }}">Penanganan</a>
                <a class="collapse-item {{ request()->is('apps/master/aktifitas-login') ? 'active' : '' }}" href="{{ url('/apps/master/aktifitas-login') }}">Aktifitas Login</a>
            </div>
        </div>
    </li>

    @php
        $akunActive = request()->is('apps/master/teknisi') ||
                        request()->is('apps/master/admin-cabang') ||
                        request()->is('apps/master/admin-pusat')
    @endphp

    <li class="nav-item {{ $akunActive ? 'active' : '' }}">
        <a class="nav-link {{ $akunActive ? '' : 'collapsed' }}" href="#" data-toggle="collapse" data-target="#collapseUtilities"
            aria-expanded="{{ $akunActive ? 'true' : 'false' }}" aria-controls="collapseUtilities">
            <i class="fas fa-fw fa-users"></i>
            <span>Kelola Akun</span>
        </a>
        <div id="collapseUtilities" class="collapse {{ $akunActive ? 'show' : '' }}" aria-labelledby="headingUtilities" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <a class="collapse-item {{ request()->is('apps/master/teknisi') ? 'active' : '' }}" href="{{ url('/apps/master/teknisi') }}">Data Teknisi</a>
                <a class="collapse-item {{ request()->is('apps/master/admin-cabang') ? 'active' : '' }}" href="{{ url('/apps/master/admin-cabang') }}">Data Admin Wilayah</a>
                <a class="collapse-item {{ request()->is('apps/master/admin-pusat') ? 'active' : '' }}" href="{{ url('/apps/master/admin-pusat') }}">Data Admin Pusat</a>
            </div>
        </div>
    </li>

    <hr class="sidebar-divider">

    <div class="sidebar-heading">
        Pengaturan
    </div>

    @php
        $pengaturanActive = request()->is('apps/master/ubah-profil') ||
                        request()->is('apps/master/ubah-password')
    @endphp

    <li class="nav-item {{ $pengaturanActive ? 'active' : '' }}">
        <a class="nav-link {{ $pengaturanActive ? '' : 'collapsed' }}" href="#" data-toggle="collapse" data-target="#collapsePengaturan"
            aria-expanded="{{ $pengaturanActive ? 'true' : 'false' }}" aria-controls="collapsePengaturan">
            <i class="fas fa-fw fa-users"></i>
            <span>Profil Saya</span>
        </a>
        <div id="collapsePengaturan" class="collapse {{ $pengaturanActive ? 'show' : '' }}" aria-labelledby="headingUtilities" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <a class="collapse-item {{ request()->is('apps/master/ubah-profil') ? 'active' : '' }}" href="{{ url('/apps/master/ubah-profil') }}">Ubah Profil</a>
                <a class="collapse-item {{ request()->is('apps/master/ubah-password') ? 'active' : '' }}" href="{{ url('/apps/master/ubah-password') }}">Ubah Password</a>
            </div>
        </div>
    </li>

    <hr class="sidebar-divider">

    <!-- Sidebar Toggler (Sidebar) -->
    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>
</ul>
