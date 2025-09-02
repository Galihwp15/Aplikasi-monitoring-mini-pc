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

<div id="notifikasi-list" data-wilayah="{{ Auth::user()->teknisi_wilayah->wilayah_id }}">
    @forelse ($riwayat_notifikasi as $item)
        @include("apps.master.monitoring.riwayat-notifikasi.notifikasi-single")
    @empty
    <div id="empty-data" class="d-flex flex-column align-items-center justify-content-center" style="height: 50vh;">
        <i class="fas fa-bell-slash" style="font-size: 100px; color: #ccc;"></i>
        <p class="mt-3 mb-0" style="font-size: 22px;">Tidak Ada Riwayat Notifikasi</p>
    </div>
    @endforelse
</div>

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
<script>
    channel.bind('notifikasi-event', function (data) {
        const wilayahSaya = document.getElementById('notifikasi-list').getAttribute('data-wilayah');

        if (data.wilayah_id != wilayahSaya) {
            return;
        }

        fetch(`/apps/master/monitoring/riwayat-notifikasi/${data.id}/row_notifikasi`)
            .then(res => res.json())
            .then(res => {
                alert("Ada Pesan Notifikasi Baru");

                const container = document.getElementById('notifikasi-list');
                 const emptyMessage = document.getElementById('empty-data');
                if (emptyMessage) {
                    emptyMessage.remove();
                }
                const existingCard = container.querySelector(`.notif-item[data-id="${data.id}"]`);

                if (existingCard) {
                    existingCard.outerHTML = res.html;
                } else {
                    // tambahkan card baru di paling atas
                    container.insertAdjacentHTML('afterbegin', res.html);
                }
            })
            .catch(err => {
                console.error("Error fetch row_data:", err);
            });
    });
</script>
@endsection
