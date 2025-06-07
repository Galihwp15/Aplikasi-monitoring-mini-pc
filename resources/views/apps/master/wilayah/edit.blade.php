<form action="{{ url('/apps/master/wilayah/' . $edit['id']) }}" method="POST">
    @csrf
    @method("PUT")
    <div class="modal-body">
        <div class="form-group">
            <label for="golongan" class="form-label"> Golongan </label>
            <input type="text" class="form-control" name="golongan" id="golongan" placeholder="Masukkan Golongan" value="{{ $edit['golongan'] }}">
        </div>
        <div class="form-group">
            <label for="daerah" class="form-label"> Daerah / Wilayah </label>
            <input type="text" class="form-control" name="daerah" id="daerah" placeholder="Masukkan Daerah" value="{{ $edit['daerah'] }}">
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
