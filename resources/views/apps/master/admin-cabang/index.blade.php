@extends("apps.layouts.main")

@push("apps_css")

<link href="{{ url('') }}/vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">

@endpush

@push("judul", "Admin Cabang Wilayah")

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
        <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#exampleModal">
            <i class="fa fa-plus"></i> Tambah Data
        </button>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th class="text-center">No</th>
                        <th>Nama</th>
                        <th>Username</th>
                        <th class="text-center">Nomor HP</th>
                        <th>Alamat</th>
                        <th>Wilayah</th>
                        <th class="text-center">Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                    $nomer = 0
                    @endphp
                    @foreach ($admin_cabang as $item)
                    <tr>
                        <td class="text-center">{{ ++$nomer }}.</td>
                        <td>{{ $item['users']['nama'] }}</td>
                        <td>{{ $item['users']['username'] }}</td>
                        <td class="text-center">{{ $item['users']['nomor_hp'] ? $item['users']['nomor_hp'] : '-' }}</td>
                        <td>{{ $item['users']['alamat'] }}</td>
                        <td>
                            {{ $item['wilayah']['golongan'] }} - {{ $item['wilayah']['daerah'] }}
                        </td>
                        <td class="text-center">
                            @if ($item['users']['status'] == "1")
                            <form action="{{ url('/apps/master/admin-cabang/' . $item['id'] . '/change-status') }}"
                                method="POST">
                                @csrf
                                @method("PUT")
                                <button onclick="return confirm('Yakin ? Ingin Menon-aktifkan Akun Ini?')" type="submit"
                                    class="btn btn-danger btn-sm">
                                    <i class="fa fa-times"></i> Non - Aktifkan
                                </button>
                            </form>
                            @elseif($item['users']['status'] == "0")
                            <form action="{{ url('/apps/master/admin-cabang/' . $item['id'] . '/change-status') }}"
                                method="POST">
                                @csrf
                                @method("PUT")
                                <button onclick="return confirm('Yakin ? Ingin Mengaktifkan Akun Ini?')" type="submit"
                                    class="btn btn-success btn-sm">
                                    <i class="fa fa-times"></i> Aktifkan
                                </button>
                            </form>
                            @endif
                        </td>
                        <td class="text-center">
                            <button onclick="editData(`{{ $item['id'] }}`)" type="button" class="btn btn-warning btn-sm"
                                data-toggle="modal" data-target="#exampleModalEdit">
                                <i class="fa fa-edit"></i> Edit
                            </button>
                            <form action="{{ url('/apps/master/admin-cabang/' . $item['id']) }}" method="POST"
                                class="d-inline">
                                @csrf
                                @method("DELETE")
                                <button onclick="return confirm('Yakin ? Ingin Menghapus Akun Ini?')" type="submit"
                                    class="btn btn-danger btn-sm">
                                    <i class="fa fa-trash"></i> Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">
                    <i class="fa fa-plus"></i> Tambah Data
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ url('/apps/master/admin-cabang') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label for="nama" class="form-label"> Nama </label>
                        <input type="text" class="form-control" name="nama" id="nama" placeholder="Masukkan Nama">
                    </div>
                    <div class="form-group">
                        <label for="username" class="form-label"> Username </label>
                        <input type="text" class="form-control" name="username" id="username"
                            placeholder="Masukkan Username">
                    </div>
                    <div class="form-group">
                        <label for="nomor_hp" class="form-label"> Nomor HP </label>
                        <input type="text" class="form-control" name="nomor_hp" id="nomor_hp"
                            placeholder="Masukkan Nomor Handphone">
                    </div>
                    <div class="form-group">
                        <label for="wilayah" class="form-label"> Wilayah </label>
                        <select name="wilayah" class="form-control" id="wilayah">
                            <option value="">- Pilih Wilayah -</option>
                            @foreach ($wilayah as $item)
                                <option value="{{ $item['id'] }}">
                                    {{ $item["golongan"] }} - {{ $item['daerah'] }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="alamat" class="form-label"> Alamat </label>
                        <textarea name="alamat" class="form-control" id="alamat" rows="5"
                            placeholder="Masukkan Alamat"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="reset" class="btn btn-danger btn-sm">
                        <i class="fa fa-times"></i> Batal
                    </button>
                    <button type="submit" class="btn btn-success btn-sm">
                        <i class="fa fa-plus"></i> Tambah
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="exampleModalEdit" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">
                    <i class="fa fa-edit"></i> Edit Data
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div id="modal-content-edit">

            </div>
        </div>
    </div>
</div>

@endpush

@push("apps_js")

<script src="{{ url('') }}/vendor/datatables/jquery.dataTables.min.js"></script>
<script src="{{ url('') }}/vendor/datatables/dataTables.bootstrap4.min.js"></script>
<script src="{{ url('') }}/js/demo/datatables-demo.js"></script>

<script type="text/javascript">
    function editData(id) {
            $.ajax({
                url: "{{ url('/apps/master/admin-cabang') }}" + "/" + id + "/edit",
                type: "GET",
                success: function(response) {
                    $("#modal-content-edit").html(response)
                },
                error: function(error) {
                    console.log(error);
                }
            });
        }
</script>

@endpush
