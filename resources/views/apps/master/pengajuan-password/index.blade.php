@extends("apps.layouts.main")

@push("apps_css")

<link href="{{ url('') }}/vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">

@endpush

@push("judul", "Pengajuan Lupa Password")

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
        <i class="fa fa-key"></i> Data @stack("judul")
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th class="text-center">No</th>
                        <th>Nama</th>
                        <th>Username</th>
                        <th class="text-center">Tanggal</th>
                        <th class="text-center">Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                    $nomer = 0
                    @endphp
                    @foreach ($pengajuan_password as $item)
                    <tr>
                        <td class="text-center">{{ ++$nomer }}.</td>
                        <td>{{ $item['users']['nama'] }}</td>
                        <td>{{ $item['username'] }}</td>
                        <td class="text-center">
                            {{ \Carbon\Carbon::parse($item['tanggal'])->translatedFormat('d F Y H:i:s') }}
                        </td>
                        <td class="text-center">
                            @if ($item['status'] == "1")
                            <button  class="btn btn-success btn-sm">
                                <i class="fa fa-check"></i> Sudah Diubah
                            </button>
                            @elseif($item['status'] == "0")
                            <button  class="btn btn-warning btn-sm">
                                <i class="fa fa-times"></i> Belum Diubah
                            </button>
                            @endif
                        </td>
                        <td class="text-center">
                            @if ($item['status'] == "0")
                                <button onclick="editData(`{{ $item['id'] }}`)" type="button" class="btn btn-warning btn-sm"
                                    data-toggle="modal" data-target="#exampleModalEdit">
                                    <i class="fa fa-edit"></i> Edit
                                </button>
                            @else
                                -
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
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
            url: "{{ url('/apps/master/pengajuan-password') }}" + "/" + id + "/edit",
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
