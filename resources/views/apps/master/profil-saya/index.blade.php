@extends("apps.layouts.main")

@push("judul", "Profil Saya")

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
            <i class="fa fa-edit"></i> Ubah Profil Saya
        </h6>
    </div>
    <form action="{{ url('/apps/master/ubah-profil/' . $profil->id) }}" method="POST">
        @csrf
        @method("PUT")
        <div class="card-body">
            <div class="mb-3 row">
                <label for="nama" class="col-sm-2 col-form-label text-right">Nama</label>
                <div class="col-sm-8">
                    <input type="text" class="form-control" id="nama" name="nama" placeholder="Masukkan Nama" value="{{ $profil->nama }}">
                </div>
            </div>
            <div class="mb-3 row">
                <label for="username" class="col-sm-2 col-form-label text-right">Username</label>
                <div class="col-sm-8">
                    <input type="text" class="form-control" id="username" name="username" placeholder="Masukkan Username" value="{{ $profil->username }}" readonly>
                </div>
            </div>
            <div class="mb-3 row">
                <label for="nomor_hp" class="col-sm-2 col-form-label text-right">Nomor HP</label>
                <div class="col-sm-8">
                    <input type="text" class="form-control" id="nomor_hp" name="nomor_hp" placeholder="Masukkan Nomor HP" value="{{ $profil->nomor_hp }}">
                </div>
            </div>
            <div class="mb-3 row">
                <label for="username" class="col-sm-2 col-form-label text-right">Alamat</label>
                <div class="col-sm-8">
                    <textarea name="alamat" class="form-control" id="alamat" rows="5" placeholder="Masukkan Alamat">{{ $profil->alamat }}</textarea>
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
