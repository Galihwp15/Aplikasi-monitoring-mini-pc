@extends("apps.layouts.pwa")

@section("pwa_content")

    <h6>
        <i class="fa fa-edit"></i> Ubah Password
    </h6>
    <hr>

    @if (session("success"))
    <div class="alert alert-success">
        <strong>Berhasil</strong>,
        {{ session('success') }}
    </div>
    @elseif(session("error"))
    <div class="alert alert-danger">
        <strong>Gagal</strong>,
        {{ session('error') }}
    </div>
    @endif

    <form action="{{ url('/apps/master/ubah-password') }}" method="POST">
        @csrf
        <div class="card shadow mb-3">
            <div class="card-body">
                <div class="form-group mb-3">
                    <label class="form-label" for="password"> Password Baru </label>
                    <input type="password" class="form-control" name="password" id="password" placeholder="Masukkan Password Anda">
                </div>
                <div class="form-group mb-3">
                    <label class="form-label" for="confirm_password"> Konfirmasi Password </label>
                    <input type="password" class="form-control" name="confirm_password" id="confirm_password" placeholder="Masukkan Konfirmasi Password Anda">
                </div>
            </div>
        </div>
        <button type="submit" class="btn btn-primary w-100">
            <i class="fa fa-edit"></i> Simpan
        </button>
    </form>

@endsection
