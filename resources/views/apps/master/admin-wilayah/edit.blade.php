<form action="{{ url('/apps/master/admin-wilayah/' . $edit['id']) }}" method="POST">
    @csrf
    @method("PUT")
    <div class="modal-body">
        <div class="form-group">
            <label for="users_id" class="form-label"> Nama </label>
            <select name="users_id" class="form-control" id="users_id">
                <option value="">- Pilih -</option>
                @foreach ($users as $item)
                <option value="{{ $item['id'] }}" {{  $item['id'] == $edit['users_id'] ? 'selected' : '' }} >
                    {{ $item['nama'] }}
                </option>
                @endforeach
            </select>
        </div>
        <div class="form-group">
            <label for="wilayah_id" class="form-label"> Wilayah </label>
            <select name="wilayah_id" class="form-control" id="wilayah_id">
                <option value="">- Pilih -</option>
                @foreach ($wilayah as $item)
                <option value="{{ $item['id'] }}" {{ $item['id'] == $edit['wilayah_id'] ? 'selected' : '' }} >
                    {{ $item['daerah'] }}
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
