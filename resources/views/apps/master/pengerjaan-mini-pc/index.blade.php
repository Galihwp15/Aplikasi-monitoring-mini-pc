@extends("apps.layouts.main")

@push("apps_css")

<link href="{{ url('') }}/vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">

@endpush

@push("judul", "Pengerjaan Mini PC")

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
        <i class="fa fa-bell"></i> Data @stack("judul")
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th class="text-center">No</th>
                        <th>Nama Mini PC</th>
                        <th>Wilayah</th>
                        <th class="text-center">Suhu</th>
                        <th class="text-center">Memori</th>
                        <th class="text-center">Hardisk</th>
                        <th class="text-center">Status Penanganan</th>
                        <th>Petugas Penanganan</th>
                        <th class="text-center">Tanggal Penanganan</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                    $nomer = 0
                    @endphp
                    @foreach ($pengerjaan as $item)
                    <tr>
                        <td class="text-center">{{ ++$nomer }}.</td>
                        <td>{{ $item['mini_pc']['nama_mini_pc'] }}</td>
                        <td>{{ $item['mini_pc']['wilayah']['daerah'] }} - {{ $item['mini_pc']['wilayah']['golongan'] }}</td>
                        <td class="text-center">{{ $item['notifikasi']['suhu'] }}</td>
                        <td class="text-center">{{ $item['notifikasi']['memori'] }}</td>
                        <td class="text-center">{{ $item['notifikasi']['hardisk'] }}</td>
                        <td class="text-center">
                            @if ($item['status_penanganan'] == "pending")
                                <span class="badge bg-warning text-white">
                                    Pending
                                </span>
                            @elseif($item['status_penanganan'] == "solved")
                                <span class="badge bg-success text-white">
                                    Selesai
                                </span>
                            @endif
                        </td>
                        <td>
                            {{ empty($item['teknisi']) ? '-' : $item['teknisi']['nama'] }}
                        </td>
                        <td class="text-center">
                            @if (empty($item['tanggal_penanganan']))
                            -
                            @else
                            {{ \Carbon\Carbon::parse($item['tanggal_penanganan'])->translatedFormat('d F Y H:i:s') }}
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
