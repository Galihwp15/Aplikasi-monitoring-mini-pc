@extends("apps.layouts.main")

@push("judul", "Ubah Password")

@push("apps")

@if (session("error"))
<div class="alert alert-danger" role="alert">
    <strong>Gagal</strong>, {{ session('error') }}
</div>
@elseif(session("success"))
<div class="alert alert-success" role="alert">
    <strong>Berhasil</strong>, {{ session("success") }}
</div>
@endif

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">
            <i class="fa fa-edit"></i> Ubah Password
        </h6>
    </div>
    <form action="{{ url('/apps/master/ubah-password/' . $ubah_password->id) }}" method="POST">
        @csrf
        @method("PUT")
        <div class="card-body">
            <div class="mb-3 row">
                <label for="password_baru" class="col-sm-2 col-form-label text-right">Password Baru</label>
                <div class="col-sm-8">
                    <input type="password" class="form-control" id="password_baru" name="password_baru" placeholder="Masukkan Password Baru">
                </div>
            </div>
            <div class="mb-3 row">
                <label for="confirm_password" class="col-sm-2 col-form-label text-right">Konfirmasi Password</label>
                <div class="col-sm-8">
                    <input type="password" class="form-control" id="confirm_password" name="confirm_password" placeholder="Masukkan Konfirmasi Password">
                </div>
            </div>
        </div>
        <div class="card-footer">
            <button type="reset" class="btn btn-danger btn-sm">
                <i class="fa fa-times"></i> Batal
            </button>
            <button type="submit" class="btn btn-success btn-sm">
                <i class="fa fa-save"></i> Simpan
            </button>
        </div>
    </form>
</div>

@endpush
