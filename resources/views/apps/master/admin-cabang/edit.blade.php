<form action="{{ url('/apps/master/admin-cabang/' . $edit['id']) }}" method="POST">
    @csrf
    @method("PUT")
    <div class="modal-body">
        <div class="form-group">
            <label for="nama" class="form-label"> Nama </label>
            <input type="text" class="form-control" name="nama" id="nama" placeholder="Masukkan Nama" value="{{ $edit['nama'] }}">
        </div>
        <div class="form-group">
            <label for="username" class="form-label"> Username </label>
            <input type="text" class="form-control" name="username" id="username" placeholder="Masukkan Username" value="{{ $edit['username'] }}">
        </div>
        <div class="form-group">
            <label for="nomor_hp" class="form-label"> Nomor HP </label>
            <input type="text" class="form-control" name="nomor_hp" id="nomor_hp"
                placeholder="Masukkan Nomor Handphone" value="{{ $edit['nomor_hp'] }}">
        </div>
        <div class="form-group">
            <label for="alamat" class="form-label"> Alamat </label>
            <textarea name="alamat" class="form-control" id="alamat" rows="5" placeholder="Masukkan Alamat">{{ $edit['alamat'] }}</textarea>
        </div>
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
