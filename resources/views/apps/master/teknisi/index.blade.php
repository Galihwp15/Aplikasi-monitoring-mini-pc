@extends("apps.layouts.main")

@push("apps_css")

<link href="{{ url('') }}/vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">

@endpush

@push("judul", "Teknisi")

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
        @if (Auth::user()->role == "admin")
        <i class="fa fa-users"></i> Data @stack("judul")
        @else
        <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#exampleModal">
            <i class="fa fa-plus"></i> Tambah Data
        </button>
        @endif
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
                        <th>Wilayah</th>
                        <th class="text-center">Status</th>
                        <th class="text-center">Approved</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                    $nomer = 0
                    @endphp
                    @foreach ($teknisi_wilayah as $item)
                    <tr>
                        <td class="text-center">{{ ++$nomer }}.</td>
                        <td>{{ $item['users']['nama'] }}</td>
                        <td>{{ $item['users']['username'] }}</td>
                        <td class="text-center">{{ $item['users']['nomor_hp'] ? $item['users']['nomor_hp'] : '-' }}</td>
                        <td>{{ $item['wilayah']['golongan'] }} - {{ $item['wilayah']['daerah'] }}</td>
                        <td class="text-center">
                            @if ($item['approved'] == "0")
                                <span class="badge bg-warning text-white text-uppercase" style="font-size: 14px;">
                                    Menunggu Persetujuan
                                </span>
                            @elseif($item['approved'] == "1")
                                @if ($item['users']['status'] == "1")
                                    @if (Auth::user()->role == "admin")
                                        <span class="badge bg-success text-white text-uppercase">
                                            Akun Aktif
                                        </span>
                                    @else
                                    <form action="{{ url('/apps/master/teknisi/' . $item['id'] . '/change-status') }}"
                                        method="POST">
                                        @csrf
                                        @method("PUT")
                                        <button onclick="return confirm('Yakin ? Ingin Menon-aktifkan Akun Ini?')" type="submit"
                                            class="btn btn-danger btn-sm">
                                            <i class="fa fa-times"></i> Non - Aktifkan
                                        </button>
                                    </form>
                                    @endif
                                @elseif($item['users']['status'] == "0")
                                    @if (Auth::user()->role == "admin")
                                    <span class="badge bg-success text-white text-uppercase">
                                        Aktif
                                    </span>
                                    @else
                                    <form action="{{ url('/apps/master/teknisi/' . $item['id'] . '/change-status') }}"
                                        method="POST">
                                        @csrf
                                        @method("PUT")
                                        <button onclick="return confirm('Yakin ? Ingin Mengaktifkan Akun Ini?')" type="submit"
                                            class="btn btn-success btn-sm">
                                            <i class="fa fa-times"></i> Aktifkan
                                        </button>
                                    </form>
                                    @endif
                                @endif
                            @endif
                        </td>
                        <td class="text-center">
                            @if ($item['approved'] == "0")
                                <span class="badge bg-danger text-white text-uppercase" style="font-size: 14px;">
                                    Belum Disetujui Oleh Admin Pusat
                                </span>
                            @elseif($item['approved'] == "1")
                                <span class="badge bg-success text-white text-uppercase" style="font-size: 14px">
                                    Akun Sudah Disetujui
                                </span>
                            @endif
                        </td>
                        <td class="text-center">
                            @if (Auth::user()->role == "admin")
                            <button onclick="persetujuanData(`{{ $item['id'] }}`)" type="button" class="btn btn-info btn-sm"
                                data-toggle="modal" data-target="#exampleModalPersetujuan">
                                <i class="fa fa-{{ $item['approved'] == "1" ? 'search' : 'check' }}"></i> {{ $item['approved'] == "1" ? 'Detail' : "Persetujuan" }}
                            </button>
                            @else
                            <button onclick="persetujuanData(`{{ $item['id'] }}`)" type="button" class="btn btn-info btn-sm"
                                data-toggle="modal" data-target="#exampleModalPersetujuan">
                                <i class="fa fa-search }}"></i> Detail
                            </button>
                            <button onclick="editData(`{{ $item['id'] }}`)" type="button" class="btn btn-warning btn-sm"
                                data-toggle="modal" data-target="#exampleModalEdit">
                                <i class="fa fa-edit"></i> Edit
                            </button>
                            <form action="{{ url('/apps/master/teknisi/' . $item['id']) }}" method="POST"
                                class="d-inline">
                                @csrf
                                @method("DELETE")
                                <button onclick="return confirm('Yakin ? Ingin Menghapus Akun Ini?')" type="submit"
                                    class="btn btn-danger btn-sm">
                                    <i class="fa fa-trash"></i> Hapus
                                </button>
                            </form>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

@if (Auth::user()->role == "admincabang")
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
            <form action="{{ url('/apps/master/teknisi') }}" method="POST">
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
                        <input disabled type="text" class="form-control" id="wilayah" value="{{ Auth::user()->users_wilayah->wilayah->golongan }} - {{ Auth::user()->users_wilayah->wilayah->daerah }}">
                    </div>
                    <div class="form-group">
                        <label for="alamat" class="form-label"> Alamat </label>
                        <textarea name="alamat" class="form-control" id="alamat" rows="5"
                            placeholder="Masukkan Alamat"></textarea>
                    </div>
                    <input type="hidden" class="form-control" id="wilayah_id" name="wilayah_id" value="{{ Auth::user()->users_wilayah->wilayah->id }}">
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
@endif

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

<div class="modal fade" id="exampleModalPersetujuan" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">
                    <i class="fa fa-search"></i> Detail Data
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div id="modal-content-persetujuan">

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
            url: "{{ url('/apps/master/teknisi') }}" + "/" + id + "/edit",
            type: "GET",
            success: function(response) {
                $("#modal-content-edit").html(response)
            },
            error: function(error) {
                console.log(error);
            }
        });
    }

    function persetujuanData(id) {
        $.ajax({
            url: "{{ url('/apps/master/teknisi') }}" + "/" + id + "/persetujuan",
            type: "GET",
            success: function(response) {
                $("#modal-content-persetujuan").html(response)
            },
            error: function(error) {
                console.log(error);
            }
        });
    }
</script>

@endpush
