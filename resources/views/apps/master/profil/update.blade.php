@extends("apps.layouts.pwa")

@section("pwa_content")

    <h6>
        <i class="fa fa-edit"></i> Ubah Profil Akun
    </h6>
    <hr>
    <a href="{{ url('/apps/master/profil') }}" class="btn btn-danger btn-sm" style="width: 100%">
        <i class="fa fa-sign-out"></i> Kembali
    </a>
    <hr>
    <div class="card shadow mb-3">
        <div class="card-body">
            <div class="form-group mb-3">
                <label for="nama" class="form-label"> Nama </label>
                <input type="text" class="form-control" name="nama" id="nama" placeholder="Masukkan Nama Anda" value="{{ Auth::user()->nama }}">
            </div>
            <div class="form-group mb-3">
                <label for="username" class="form-label"> Username </label>
                <input type="text" class="form-control" name="username" id="username" placeholder="Masukkan Username Anda" value="{{ Auth::user()->username }}" disabled>
            </div>
            <div class="form-group mb-3">
                <label for="username" class="form-label"> Nomor Handphone </label>
                <input type="text" class="form-control" name="username" id="username" placeholder="Masukkan Nomor Handphone Anda">
            </div>
            <div class="form-group">
                <label for="role" class="form-label"> Jabatan </label>
                <input type="text" class="form-control" name="role" id="role" placeholder="Masukkan Posisi Anda" value="{{ Auth::user()->role == "teknisi" ? 'Teknisi' : '' }}" disabled>
            </div>
        </div>
    </div>
    <button type="submit" class="btn btn-primary w-100">
        Simpan
    </button>

@endsection
