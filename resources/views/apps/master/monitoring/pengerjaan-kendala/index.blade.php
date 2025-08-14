@extends("apps.layouts.pwa")

@section('css')
<style>
    .badge-outline {
        border: 1px solid #198754;
        /* hijau */
        color: #198754;
        padding: 2px 8px;
        border-radius: 10px;
        font-size: 0.75rem;
        font-weight: 600;
    }

    .badge-outline.pending {
        border-color: orange;
        /* merah */
        color: orange;
    }

    .notification-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    /* Baris meta: nama device kiri, tanggal kanan */
    .meta-line {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        margin-top: 4px;
        font-size: 0.9rem;
        color: #6c757d;
        /* abu-abu */
    }

    /* Biar nama panjang tidak nabrak tanggal */
    .truncate {
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
</style>
@endsection

@section("pwa_content")

<h6>
    <i class="fa fa-book"></i> Data Penanganan Yang Dilakukan
</h6>

<hr>

@if (session("error"))
    <div class="alert alert-danger">
        <strong>Gagal,</strong> {{ session('error') }}
    </div>
@elseif(session("success"))
    <div class="alert alert-success">
        <strong>Berhasil,</strong> {{ session('success') }}
    </div>
@endif

<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item">
            <a style="text-decoration: none" href="{{ url('/apps/master/dashboard') }}">
                Beranda
            </a>
        </li>
        <li class="breadcrumb-item active" aria-current="page">
            Pengerjaan Penanganan
        </li>
    </ol>
</nav>

<hr>

<form action="#" method="POST" class="mb-3">
    <div class="form-group">
        <label for="filter_status">Filter Status</label>
        <select name="filter_status" class="form-control" id="filter_status">
            <option value="">- Pilih -</option>
            <option value="solved">Solved</option>
            <option value="pending">Pending</option>
        </select>
    </div>
</form>

@forelse ($penanganan as $item)
<div class="card shadow mb-3 notif-item" data-status-penanganan="{{ $item['status_penanganan'] }}">
    <div class="card-body">
        <div class="row">
            <div class="col-12" style="margin-left: 5px">
                <div class="notification-header">
                    <strong class="{{ $item['status_penanganan'] == 'pending' ? 'text-warning' : 'text-success' }}">{{ $item['status_penanganan']
                        == "pending" ? 'Sedang Dilakukan Perbaikan' : 'Sudah Selesai Ditangani' }}</strong>
                    <span class="badge-outline {{ $item['status_penanganan'] == 'pending' ? 'pending' : '' }}">
                        <i>
                            {{ $item['status_penanganan'] == 'pending' ? 'Pending' : 'Solved' }}
                        </i>
                    </span>
                </div>

                <div class="meta-line">
                    <span class="truncate" title="Mini PC Alpha-01">{{ $item['mini_pc']['nama_mini_pc'] }}</span>
                    <span>
                        {{ \Carbon\Carbon::parse($item['tanggal_penanganan'])->translatedFormat('d F Y H:i:s') }}
                    </span>
                </div>

                <hr>

                <small>
                    <strong>Catatan:</strong>
                    <br>
                    Suhu : {{ $item['notifikasi']['suhu'] }} Derajat, Memori : {{ $item['notifikasi']['memori'] }}, Hardisk : {{ $item['notifikasi']['hardisk'] }}
                    @if ($item['status_penanganan'] == "solved")
                    <hr>
                    Tanggal Selesai :
                    <span class="badge-outline">
                        {{ \Carbon\Carbon::parse($item['notifikasi']['tanggal_solved'])->translatedFormat('d F Y H:i:s') }}
                    </span>
                    @else
                    <hr>
                    <a onclick="return confirm('Apakah Anda Sudah Selesai Melakukan Penanganan Ini?')" href="{{ url('/apps/master/monitoring/pengerjaan-kendala/' . $item['id'] . '/selesai-ditangani') }}" class="btn btn-outline-success border-success btn-sm" style="width: 100%">
                        <i class="fa fa-check"></i> Selesaikan Penanganan
                    </a>
                    @endif
                </small>
            </div>
        </div>
    </div>
</div>
@empty
<div class="d-flex flex-column align-items-center justify-content-center" style="height: 50vh;">
    <i class="fas fa-bell-slash" style="font-size: 100px; color: #ccc;"></i>
    <p class="mt-3 mb-0" style="font-size: 22px;">Tidak Ada Riwayat Notifikasi</p>
</div>
@endforelse

@endsection

@section("navigation")
@include("apps.layouts.components.navigation")
@endsection

@section("js")
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function(){
    $("#filter_status").on("change", function(){
        let selected = $(this).val();

        $(".notif-item").fadeIn();

        if(selected){
            $(".notif-item").filter(function(){
                return $(this).data("status-penanganan") !== selected;
            }).fadeOut();
        }
    });
});
</script>
@endsection
