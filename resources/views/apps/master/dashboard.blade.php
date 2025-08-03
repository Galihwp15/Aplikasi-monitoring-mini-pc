@extends("apps.layouts.main")

@push("judul", "Dashboard")

@push("apps_css")

<link href="{{ url('') }}/vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">

@endpush

@push("apps")

@if (session("error"))
<div class="alert alert-danger" role="alert">
    {{ session('error') }}
</div>
@elseif(session("success"))
<div class="alert alert-success" role="alert">
    {{ session('success') }}
</div>
@endif

{{-- <form method="POST" action="{{ secure_asset('/send-notification') }}">
    @csrf
    <input type="hidden" name="title" value="ACC Berhasil">
    <input type="hidden" name="body" value="Permintaanmu telah di ACC!">
    <button type="submit" class="btn btn-success">ACC Sekarang</button>
</form> --}}


<!-- Content Row -->
<div class="row">
    <!-- Earnings (Monthly) Card Example -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                            Data Administrator
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            {{ $admin }}
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-user fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Earnings (Monthly) Card Example -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-success shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                            Data Admin Wilayah
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            {{ $admin_wilayah }}
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-users fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-danger shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                            Data Teknisi
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            {{ $teknisi }}
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-users fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Pending Requests Card Example -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-warning shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                            Data Mini PC
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            {{ $mini_pc }}
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-laptop fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">
            <i class="fa fa-edit"></i> Aktifitas Riwayat Login
        </h6>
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
                        <td class="text-center">{{ $item->users->role }}</td>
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
