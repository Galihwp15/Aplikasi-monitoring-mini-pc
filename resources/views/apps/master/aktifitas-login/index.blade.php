@extends("apps.layouts.main")

@push("apps_css")

<link href="{{ url('') }}/vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">

@endpush

@push("judul", "Aktifitas Login")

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
        <i class="fa fa-book"></i> Data @stack("judul")
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th class="text-center">No</th>
                        <th>Nama Akun</th>
                        <th>Username</th>
                        <th class="text-center">Tanggal Waktu</th>
                        <th class="text-center">Role</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $nomer = 0
                    @endphp
                    @foreach ($aktifitas_akun as $item)
                    <tr>
                        <td class="text-center">{{ ++$nomer }}.</td>
                        <td>{{ $item->users->nama }}</td>
                        <td>{{ $item->users->username }}</td>
                        <td class="text-center">
                            {{ \Carbon\Carbon::parse($item['tanggal_waktu'])->translatedFormat('d F Y H:i:s') }}
                        </td>
                        <td class="text-center">
                            @if ($item->users->role == "admincabang")
                                Admin Cabang
                            @elseif($item->users->role == "admin")
                                Admin Pusat
                            @elseif($item->users->role == "teknisi")
                                Teknisi
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

@endpush

@push("apps_js")

<script src="{{ url('') }}/vendor/datatables/jquery.dataTables.min.js"></script>
<script src="{{ url('') }}/vendor/datatables/dataTables.bootstrap4.min.js"></script>
<script src="{{ url('') }}/js/demo/datatables-demo.js"></script>

@endpush
