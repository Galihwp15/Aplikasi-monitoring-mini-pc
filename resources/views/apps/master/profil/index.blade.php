@extends("apps.layouts.pwa")

@section("pwa_content")

<h6>
    <i class="fa fa-edit"></i> Profil Saya
</h6>

<hr>

<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item">
            <a style="text-decoration: none" href="{{ url('/apps/master/dashboard') }}">
                Beranda
            </a>
        </li>
        <li class="breadcrumb-item active" aria-current="page">
            Profil Saya
        </li>
    </ol>
</nav>

<hr>

<div class="card shadow mb-3">
    <div class="card-body">
        <div class="row">
            <div class="col-2">
                <img src="{{ url('/img/undraw_profile_2.svg') }}" alt="Foto Profil"
                    class="rounded-circle border border-2 border-success shadow"
                    style="width: 50px; height: 50px; object-fit: cover;">
            </div>
            <div class="col-8 align-items-center justify-content-center" style="margin-left: 5px">
                <strong>{{ Auth::user()->nama }}</strong>
                <br>
                <small>
                    Teknisi {{ Auth::user()->teknisi_wilayah->wilayah->golongan }} - {{ Auth::user()->teknisi_wilayah->wilayah->daerah }}
                </small>
            </div>
            <div class="col-1 d-flex align-items-center justify-content-center">
                <a href="{{ url('/apps/master/profil/update') }}">
                    <i class="fa fa-sign-in"></i>
                </a>
            </div>
        </div>
    </div>
</div>

<h6>Pengaturan</h6>

<div class="card mb-3">
    <div class="card-body">
        <div class="row">
            <div class="col-1">
                <i class="fa fa-eye"></i>
            </div>
            <div class="col-9">
                Ubah Password
            </div>
            <div class="col-1">
                <a href="{{ url('/apps/master/monitoring/ubah-password') }}" style="text-decoration: none">
                    <i class="fa fa-sign-out"></i>
                </a>
            </div>
        </div>
        {{-- <hr>
        <div class="row">
            <div class="col-1">
                <i class="fa fa-marker"></i>
            </div>
            <div class="col-9">
                Lokasi Cabang
            </div>
            <div class="col-1">
                <a href="{{ url('/apps/master/ubah-password') }}" style="text-decoration: none">
                    <i class="fa fa-sign-out"></i>
                </a>
            </div>
        </div> --}}
    </div>
</div>

<a onclick="return confirm('Apakah Anda Ingin Keluar Dari Aplikasi Ini?')" href="{{ url('/apps/master/logout') }}"
    class="btn btn-primary w-100">
    <i class="fa fa-sign-out"></i> Logout
</a>

@endsection

@section("navigation")
    @include("apps.layouts.components.navigation")
@endsection
