@extends("apps.layouts.main")

@push("apps_css")

<link href="{{ url('') }}/vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">

@endpush

@push("judul", "Riwayat Notifikasi")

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
        <a href="{{ url('/apps/master/notifikasi/export') }}" class="btn btn-outline-success btn-sm">
            <i class="fa fa-download"></i> Export Data
        </a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            @if (Auth::user()->role == "admin")
            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
            @else
            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0"
                data-wilayah="{{ Auth::user()->users_wilayah->wilayah_id }}">
            @endif
                <thead>
                    <tr>
                        <th class="text-center">No</th>
                        <th>Nama Mini PC</th>
                        <th>Wilayah</th>
                        <th class="text-center">Suhu</th>
                        <th class="text-center">Memori</th>
                        <th class="text-center">Hardisk</th>
                        <th class="text-center">Status</th>
                        <th class="text-center">Dibuat Tanggal</th>
                        <th>Petugas Penanganan</th>
                        <th class="text-center">Tanggal Penanganan</th>
                        <th class="text-center">Tanggal Solved</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                    $nomer = 0
                    @endphp
                    @foreach ($riwayat_notifikasi as $item)
                    <tr data-id="{{ $item->id }}">
                        <td class="text-center">{{ ++$nomer }}.</td>
                        <td>{{ $item['mini_pc']['nama_mini_pc'] }}</td>
                        <td>{{ $item['mini_pc']['wilayah']['daerah'] }} - {{ $item['mini_pc']['wilayah']['golongan'] }}
                        </td>
                        <td class="text-center">{{ $item['suhu'] }}</td>
                        <td class="text-center">{{ $item['memori'] }}</td>
                        <td class="text-center">{{ $item['hardisk'] }}</td>
                        <td class="text-center">
                            @if ($item['tipe'] == "kendala")
                            <span class="badge bg-danger text-white">
                                Kendala
                            </span>
                            @elseif($item['tipe'] == "sedang ditangani")
                            <span class="badge bg-warning text-white">
                                Sedang Ditangani
                            </span>
                            @elseif($item['tipe'] == "selesai")
                            <span class="badge bg-success text-white">
                                Selesai
                            </span>
                            @endif
                        </td>
                        <td class="text-center">
                            {{ \Carbon\Carbon::parse($item['tanggal_notifikasi'])->translatedFormat('d F Y H:i:s') }}
                        </td>
                        <td>
                            {{ empty($item['petugas']) ? '-' : $item['petugas']['nama'] }}
                        </td>
                        <td class="text-center">
                            @if (empty($item['tanggal_penanganan']))
                            -
                            @else
                            {{ \Carbon\Carbon::parse($item['tanggal_penanganan'])->translatedFormat('d F Y H:i:s') }}
                            @endif
                        </td>
                        <td class="text-center">
                            @if (empty($item['tanggal_solved']))
                            -
                            @else
                            {{ \Carbon\Carbon::parse($item['tanggal_solved'])->translatedFormat('d F Y H:i:s') }}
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

@if (Auth::user()->role == "admin")

@else
<script>
    channel.bind('notifikasi-event', function(data) {

        const wilayahSaya = document.getElementById('dataTable').getAttribute('data-wilayah');

        if (data.wilayah_id != wilayahSaya) {
            return;
        }

    fetch(`/apps/master/notifikasi/${data.id}/row`)
        .then(res => res.json())
        .then(res => {
            alert("Ada Pesan Notifikasi Baru");

            const tbody = document.querySelector('#dataTable tbody');
            const existingRow = tbody.querySelector(`tr[data-id="${data.id}"]`);

            if (existingRow) {
                existingRow.outerHTML = res.html;
            } else {
                tbody.insertAdjacentHTML('afterbegin', res.html);
            }

            document.querySelectorAll('#dataTable tbody tr').forEach((tr, index) => {
                if (tr.cells.length > 0) {
                    tr.cells[0].innerText = (index + 1) + '.';
                }
            });
        });
});

</script>
@endif

@endpush
