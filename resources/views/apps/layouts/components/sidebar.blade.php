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
    <li class="nav-item active">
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

    <!-- Nav Item - Pages Collapse Menu -->
    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseTwo" aria-expanded="true"
            aria-controls="collapseTwo">
            <i class="fas fa-fw fa-bars"></i>
            <span>Master</span>
        </a>
        <div id="collapseTwo" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <a class="collapse-item" href="{{ url('/apps/master/mini-pc') }}">
                    Data Mini PC
                </a>
                <a class="collapse-item" href="{{ url('/apps/master/pengajuan-password') }}">
                    Data Pengajuan Password
                </a>
            </div>
        </div>
    </li>

    <li class="nav-item active">
        <a class="nav-link" href="{{ url('/apps/master/wilayah') }}">
            <i class="fas fa-fw fa-map-marker"></i>
            <span>Wilayah</span>
        </a>
    </li>
    <!-- Nav Item - Utilities Collapse Menu -->
    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseRiwayat"
            aria-expanded="true" aria-controls="collapseRiwayat">
            <i class="fas fa-fw fa-book"></i>
            <span>Riwayat</span>
        </a>
        <div id="collapseRiwayat" class="collapse" aria-labelledby="headingUtilities" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <a class="collapse-item" href="{{ url('/apps/master/teknisi') }}">Notifikasi</a>
                <a class="collapse-item" href="{{ url('/apps/master/teknisi') }}">Kendala Mini PC</a>
                <a class="collapse-item" href="{{ url('/apps/master/teknisi') }}">Penanganan</a>
                <a class="collapse-item" href="{{ url('/apps/master/teknisi') }}">Aktifitas Login</a>
            </div>
        </div>
    </li>

    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseUtilities"
            aria-expanded="true" aria-controls="collapseUtilities">
            <i class="fas fa-fw fa-users"></i>
            <span>Kelola Akun</span>
        </a>
        <div id="collapseUtilities" class="collapse" aria-labelledby="headingUtilities" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <a class="collapse-item" href="{{ url('/apps/master/teknisi') }}">Data Teknisi</a>
                <a class="collapse-item" href="{{ url('/apps/master/admin-wilayah') }}">Data Admin Wilayah</a>
                <a class="collapse-item" href="{{ url('/apps/master/admin-cabang') }}">Data Admin Cabang</a>
                <a class="collapse-item" href="{{ url('/apps/master/admin-pusat') }}">Data Admin Pusat</a>
            </div>
        </div>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider">

    <div class="sidebar-heading">
        Pengaturan
    </div>

    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapsePengaturan"
            aria-expanded="true" aria-controls="collapsePengaturan">
            <i class="fas fa-fw fa-users"></i>
            <span>Profil Saya</span>
        </a>
        <div id="collapsePengaturan" class="collapse" aria-labelledby="headingUtilities" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <a class="collapse-item" href="{{ url('/apps/master/ubah-profil') }}">Ubah Profil</a>
                <a class="collapse-item" href="{{ url('/apps/master/ubah-password') }}">Ubah Password</a>
            </div>
        </div>
    </li>

    <hr class="sidebar-divider">

    <!-- Sidebar Toggler (Sidebar) -->
    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>
</ul>
