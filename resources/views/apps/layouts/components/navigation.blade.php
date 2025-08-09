<div class="bottom-nav">
    <a href="{{ url('/apps/master/dashboard') }}" class="{{ request()->is('apps/master/dashboard') ? 'active' : '' }}">
        <i class="fa fa-dashboard"></i>
        Beranda
    </a>
    <a href="{{ url('/apps/master/monitoring/pengerjaan-kendala') }}" class="{{ request()->is('apps/master/monitoring/pengerjaan-kendala') ? 'active' : '' }}">
        <i class="fa fa-book"></i>
        Pengerjaan
    </a>
    <a href="{{ url('/apps/master/monitoring/riwayat-notifikasi') }}" class="{{ request()->is('apps/master/monitoring/riwayat-notifikasi') ? 'active' : '' }}">
        <i class="fa fa-bell"></i>
        Riwayat Notifikasi
    </a>
    <a href="{{ url('/apps/master/profil') }}" class="{{ request()->is('apps/master/profil') ? 'active' : '' }}">
        <i class="fa fa-user"></i>
        Akun
    </a>
</div>
