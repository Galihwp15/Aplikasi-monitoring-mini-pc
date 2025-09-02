@extends("apps.layouts.main")

@push("apps_css")

<link href="{{ url('') }}/vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">

@endpush

@push("judul", "Mini PC")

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
        @if (Auth::user()->role == "admincabang")
        <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#exampleModal">
            <i class="fa fa-plus"></i> Tambah Data
        </button>
        @elseif(Auth::user()->role == "admin")
        <i class="fa fa-book"></i> Data @stack("judul")
        @endif
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th class="text-center">No</th>
                        <th>Nama Mini PC</th>
                        <th>Wilayah</th>
                        <th class="text-center">Tanggal Pembelian</th>
                        <th>Spesifikasi</th>
                        <th class="text-center">Status</th>
                        <th class="text-center">Status Kendala</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                    $nomer = 0
                    @endphp
                    @foreach ($mini_pc as $item)
                    <tr>
                        <td class="text-center">{{ ++$nomer }}.</td>
                        <td>{{ $item['nama_mini_pc'] }}</td>
                        <td>{{ $item['wilayah']['daerah'] }} - {{ $item['wilayah']['golongan'] }}</td>
                        <td class="text-center">
                            {{ \Carbon\Carbon::parse($item['tanggal_pembelian'])->translatedFormat('d F Y H:i:s') }}
                        </td>
                        <td>{{ $item['spesifikasi'] }}</td>
                        <td class="text-center">
                            @if (Auth::user()->role == "admincabang")
                            @if ($item['status'] == "1")
                            <form action="{{ url('/apps/master/mini-pc/' . $item['id'] . '/change-status') }}"
                                method="POST">
                                @csrf
                                @method("PUT")
                                <button onclick="return confirm('Yakin ? Ingin Menon-aktifkan Akun Ini?')" type="submit"
                                    class="btn btn-danger btn-sm">
                                    <i class="fa fa-times"></i> Non - Aktifkan
                                </button>
                            </form>
                            @elseif($item['status'] == "0")
                            <form action="{{ url('/apps/master/mini-pc/' . $item['id'] . '/change-status') }}"
                                method="POST">
                                @csrf
                                @method("PUT")
                                <button onclick="return confirm('Yakin ? Ingin Mengaktifkan Akun Ini?')" type="submit"
                                    class="btn btn-success btn-sm">
                                    <i class="fa fa-check"></i> Aktifkan
                                </button>
                            </form>
                            @endif
                            @elseif(Auth::user()->role == "admin")
                            @if ($item['status'] == "1")
                            <span class="badge bg-success text-white text-uppercase">
                                Aktif
                            </span>
                            @elseif($item['status'] == "0")
                            <span class="badge bg-danger text-white text-uppercase">
                                Tidak Aktif
                            </span>
                            @endif
                            @endif
                        </td>
                        <td class="text-center">
                            @if ($item['is_kendala'] == "1")
                            <span class="badge bg-warning text-white text-uppercase" style="font-size: 14px">
                                Sedang Ditangani
                            </span>
                            @elseif($item['is_kendala'] == "2")
                            <span class="badge bg-danger text-white text-uppercase" style="font-size: 14px">
                                Terdapat Kendala
                            </span>
                            @elseif($item['is_kendala'] == "0")
                            <span class="badge bg-success text-white text-uppercase" style="font-size: 14px">
                                Tidak Ada Kendala
                            </span>
                            @endif
                        </td>
                        <td class="text-center">
                            @if (Auth::user()->role == "admin")
                            -
                            @elseif(Auth::user()->role == "admincabang")
                            <button onclick="editData(`{{ $item['id'] }}`)" type="button" class="btn btn-warning btn-sm"
                                data-toggle="modal" data-target="#exampleModalEdit">
                                <i class="fa fa-edit"></i> Edit
                            </button>
                            <form action="{{ url('/apps/master/mini-pc/' . $item['id']) }}" method="POST"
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

<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">
                    <i class="fa fa-plus"></i> Tambah Data
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ url('/apps/master/mini-pc') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label for="nama_mini_pc" class="form-label"> Nama Mini PC </label>
                        <input type="text" class="form-control @error('nama_mini_pc') is-invalid @enderror" name="nama_mini_pc" id="nama_mini_pc"
                            placeholder="Masukkan Nama Mini PC" value="{{ old('nama_mini_pc') }}">
                    </div>
                    <div class="form-group">
                        <label for="tanggal_pembelian" class="form-label"> Tanggal Pembelian </label>
                        <input type="datetime-local" class="form-control" name="tanggal_pembelian"
                            id="tanggal_pembelian">
                    </div>
                    <div class="form-group">
                        <label for="spesifikasi" class="form-label"> Spesifikasi </label>
                        <textarea name="spesifikasi" class="form-control" id="spesifikasi" rows="5"
                            placeholder="Masukkan Spesifikasi"></textarea>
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
    <div class="modal-dialog modal-lg">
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
                url: "{{ url('/apps/master/mini-pc') }}" + "/" + id + "/edit",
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
