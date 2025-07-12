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
            <label for="users_wilayah_id" class="form-label"> Admin Wilayah </label>
            <select name="users_wilayah_id" class="form-control" id="users_wilayah_id">
                <option value="">- Pilih -</option>
                @foreach ($users_wilayah as $item)
                <option value="{{ $item["id"] }}" {{ $edit["users_wilayah_id"] == $item['id'] ? 'selected' : '' }} >
                    {{ $item["users"]["nama"] }}
                </option>
                @endforeach
            </select>
        </div>
        <div class="form-group">
            <label for="wilayah_id" class="form-label"> Daerah / Wilayah </label>
            <select name="wilayah_id" id="wilayah_id" class="form-control">
                <option value="">- Pilih -</option>
                @foreach ($wilayah as $item)
                <option value="{{ $item->id }}" {{ $edit['wilayah_id'] == $item["id"] ? 'selected' : '' }}>
                    {{ $item->golongan }} - {{ $item->daerah }}
                </option>
                @endforeach
            </select>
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
