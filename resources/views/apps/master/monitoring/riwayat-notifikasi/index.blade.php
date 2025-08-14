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

    .badge-outline.kendala {
        border-color: #dc3545;
        /* merah */
        color: #dc3545;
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
    <i class="fa fa-book"></i> Data Riwayat Notifikasi
</h6>

<hr>

@if (session("error"))
<div class="alert alert-danger">
    <strong>Gagal,</strong> {{ session('error') }}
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
            Riwayat Notifikasi
        </li>
    </ol>
</nav>

<hr>

<form action="#" method="POST" class="mb-3">
    <div class="form-group">
        <label for="filter_status">Filter Status</label>
        <select name="filter_status" class="form-control" id="filter_status">
            <option value="">- Pilih -</option>
            <option value="kendala">Kendala</option>
            <option value="selesai">Selesai</option>
            <option value="sedang ditangani">Sedang Ditangani</option>
        </select>
    </div>
</form>

@forelse ($riwayat_notifikasi as $item)
<div class="card shadow mb-3 notif-item" data-tipe="{{ $item['tipe'] }}">
    <div class="card-body">
        <div class="row">
            <div class="col-12" style="margin-left: 5px">
                <div class="notification-header">
                    <strong class="{{ $item['tipe'] == 'kendala'
                        ? 'text-danger'
                        : ($item['tipe'] == 'sedang ditangani'
                            ? 'text-warning'
                            : 'text-success') }}">
                        {{ $item['tipe']
                        == "kendala" ? 'Notifikasi Permasalahan' : ($item['tipe'] == 'selesai' ? 'Notifikasi Selesai' :
                        'Notifikasi Perbaikan') }}</strong>
                    <span
                        class="badge-outline {{ $item['tipe'] == 'kendala' ? 'kendala' : ($item['tipe'] == 'selesai' ? '' : 'pending') }}">
                        {{ $item['tipe'] == 'kendala' ? 'Kendala' : ($item['tipe'] == "selesai" ? 'Selesai' : 'Sedang
                        Ditangani') }}
                    </span>
                </div>

                <div class="meta-line">
                    <span class="truncate" title="Mini PC Alpha-01">{{ $item['mini_pc']['nama_mini_pc'] }}</span>
                    <span>
                        {{ \Carbon\Carbon::parse($item['tanggal_notifikasi'])->translatedFormat('d F Y H:i:s') }}
                    </span>
                </div>

                <hr>

                <small>
                    <strong>Catatan:</strong>
                    <br>
                    Suhu : {{ $item['suhu'] }} Derajat, Memori : {{ $item['memori'] }}, Hardisk : {{ $item['hardisk'] }}
                    @if ($item['tipe'] == "selesai")
                    <hr>
                    Tanggal Penanganan :
                    <span class="badge-outline">
                        {{ \Carbon\Carbon::parse($item['tanggala_penanganan'])->translatedFormat('d F Y H:i:s') }}
                    </span>
                    @elseif($item['tipe'] == "kendala")
                    <hr>
                    <a onclick="return confirm('Apakah Anda Ingin Menangani Kendala Ini?')"
                        href="{{ url('/apps/master/monitoring/riwayat-notifikasi/' . $item['id'] . '/tangani') }}"
                        class="btn btn-outline-danger border-danger btn-sm" style="width: 100%">
                        <i class="fa fa-edit"></i> Tangani Kendala
                    </a>
                    @else
                    <hr>
                    <button class="btn btn-outline-warning btn-sm" style="width: 100%">
                        Ditangani Oleh :
                        <strong>
                            {{ $item["petugas"]["nama"] }}
                        </strong>
                    </button>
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
                return $(this).data("tipe") !== selected;
            }).fadeOut();
        }
    });
});
</script>
@endsection
