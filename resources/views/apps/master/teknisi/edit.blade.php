<form action="{{ url('/apps/master/teknisi/' . $edit['id']) }}" method="POST">
    @csrf
    @method("PUT")
    <div class="modal-body">
        <div class="form-group">
            <label for="nama" class="form-label"> Nama </label>
            <input type="text" class="form-control" name="nama" id="nama" placeholder="Masukkan Nama" value="{{ $edit['users']['nama'] }}">
        </div>
        <div class="form-group">
            <label for="username" class="form-label"> Username </label>
            <input type="text" class="form-control" name="username" id="username" placeholder="Masukkan Username" value="{{ $edit['users']['username'] }}">
        </div>
        <div class="form-group">
            <label for="nomor_hp" class="form-label"> Nomor HP </label>
            <input type="text" class="form-control" name="nomor_hp" id="nomor_hp"
                placeholder="Masukkan Nomor Handphone" value="{{ $edit['users']['nomor_hp'] }}">
        </div>
        <div class="form-group">
            <label for="wilayah" class="form-label"> Wilayah </label>
            <input disabled type="text" class="form-control" id="wilayah" value="{{ Auth::user()->users_wilayah->wilayah->golongan }} - {{ Auth::user()->users_wilayah->wilayah->daerah }}">
        </div>
        <div class="form-group">
            <label for="alamat" class="form-label"> Alamat </label>
            <textarea name="alamat" class="form-control" id="alamat" rows="5" placeholder="Masukkan Alamat">{{ $edit['users']['alamat'] }}</textarea>
        </div>
        <input type="hidden" class="form-control" id="wilayah_id" name="wilayah_id" value="{{ Auth::user()->users_wilayah->wilayah->id }}">
    </div>
    <div class="modal-footer">
        <button type="reset" class="btn btn-danger btn-sm">
            <i class="fa fa-times"></i> Batal
        </button>
        <button type="submit" class="btn btn-success btn-sm">
            <i class="fa fa-save"></i> Simpan
        </button>
    </div>
</form>
