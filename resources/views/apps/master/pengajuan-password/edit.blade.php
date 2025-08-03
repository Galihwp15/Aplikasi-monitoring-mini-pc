<form action="{{ url('/apps/master/pengajuan-password/' . $edit['id']) }}" method="POST">
    @csrf
    @method("PUT")
    <div class="modal-body">
        <div class="form-group">
            <label for="password_baru" class="form-label"> Password Baru </label>
            <input type="password" class="form-control" name="password_baru" id="password_baru"
                placeholder="Masukkan Password Baru">
        </div>
        <div class="form-group">
            <label for="konfirmasi_password" class="form-label"> Konfirmasi Password </label>
            <input type="password" class="form-control" name="konfirmasi_password" id="konfirmasi_password"
                placeholder="Masukkan Konfirmasi Password">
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
