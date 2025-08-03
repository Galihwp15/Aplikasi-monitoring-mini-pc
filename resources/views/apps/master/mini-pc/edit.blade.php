<form action="{{ url('/apps/master/mini-pc/' . $edit["id"]) }}" method="POST">
    @csrf
    @method("PUT")
    <div class="modal-body">
        <div class="form-group">
            <label for="nama_mini_pc" class="form-label"> Nama Mini PC </label>
            <input type="text" class="form-control" name="nama_mini_pc" id="nama_mini_pc"
                placeholder="Masukkan Nama Mini PC" value="{{ $edit['nama_mini_pc'] }}">
        </div>
        <div class="form-group">
            <label for="tanggal_pembelian" class="form-label"> Tanggal Pembelian </label>
            <input type="datetime-local" class="form-control" name="tanggal_pembelian" id="tanggal_pembelian" value="{{ $edit['tanggal_pembelian'] }}">
        </div>
        <div class="form-group">
            <label for="spesifikasi" class="form-label"> Spesifikasi </label>
            <textarea name="spesifikasi" class="form-control" id="spesifikasi" rows="5"
                placeholder="Masukkan Spesifikasi">{{ $edit['spesifikasi'] }}</textarea>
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
