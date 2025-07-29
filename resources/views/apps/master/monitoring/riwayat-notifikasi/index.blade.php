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
    <i class="fa fa-book"></i> Riwayat Notifikasi
</h6>

<hr>

<form action="" method="POST" class="mb-3">
    <div class="form-group">
        <label for="">Filter Status</label>
        <select name="" class="form-control" id="">
            <option value="">- Pilih -</option>
            <option value="kendala">Kendala</option>
            <option value="selesai">Selesai</option>
        </select>
    </div>
</form>

<div class="card shadow mb-3">
    <div class="card-body">
        <div class="row">
            <div class="col-12" style="margin-left: 5px">
                <div class="notification-header">
                    <strong class="text-danger">Notifikasi Permasalahan</strong>
                    <span class="badge-outline kendala">Kendala</span>
                </div>

                <!-- Baris meta: nama device (kiri) & tanggal (kanan) -->
                <div class="meta-line">
                    <span class="truncate" title="Mini PC Alpha-01">Mini PC Alpha-01</span>
                    <span>29 September 2002, 19:00:00 WIB</span>
                </div>

                <hr>

                <small>
                    <strong>Catatan:</strong>
                    <br>
                    Suhu : 50 Derajat, Memori : 100, Hardisk : 10
                </small>
            </div>
        </div>
    </div>
</div>

<div class="card shadow mb-3">
    <div class="card-body">
        <div class="row">
            <div class="col-12" style="margin-left: 5px">
                <div class="notification-header">
                    <strong class="text-success">Notifikasi Perbaikan</strong>
                    <span class="badge-outline">Selesai</span>
                    <!-- atau: <span class="badge-outline kendala">Kendala</span> -->
                </div>

                <!-- Baris meta: nama device (kiri) & tanggal (kanan) -->
                <div class="meta-line">
                    <span class="truncate" title="Mini PC Alpha-01">Mini PC Alpha-01</span>
                    <span>29 September 2002, 19:00:00 WIB</span>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card shadow mb-3">
    <div class="card-body">
        <div class="row">
            <div class="col-12" style="margin-left: 5px">
                <div class="notification-header">
                    <strong class="text-danger">Notifikasi Permasalahan</strong>
                    <span class="badge-outline kendala">Kendala</span>
                </div>

                <!-- Baris meta: nama device (kiri) & tanggal (kanan) -->
                <div class="meta-line">
                    <span class="truncate" title="Mini PC Alpha-01">Mini PC Alpha-01</span>
                    <span>29 September 2002, 19:00:00 WIB</span>
                </div>

                <hr>

                <small>
                    <strong>Catatan:</strong>
                    <br>
                    Suhu : 50 Derajat, Memori : 100, Hardisk : 10
                </small>
            </div>
        </div>
    </div>
</div>

<div class="card shadow mb-3">
    <div class="card-body">
        <div class="row">
            <div class="col-12" style="margin-left: 5px">
                <div class="notification-header">
                    <strong class="text-success">Notifikasi Perbaikan</strong>
                    <span class="badge-outline">Selesai</span>
                    <!-- atau: <span class="badge-outline kendala">Kendala</span> -->
                </div>

                <!-- Baris meta: nama device (kiri) & tanggal (kanan) -->
                <div class="meta-line">
                    <span class="truncate" title="Mini PC Alpha-01">Mini PC Alpha-01</span>
                    <span>29 September 2002, 19:00:00 WIB</span>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card shadow mb-3">
    <div class="card-body">
        <div class="row">
            <div class="col-12" style="margin-left: 5px">
                <div class="notification-header">
                    <strong class="text-danger">Notifikasi Permasalahan</strong>
                    <span class="badge-outline kendala">Kendala</span>
                </div>

                <!-- Baris meta: nama device (kiri) & tanggal (kanan) -->
                <div class="meta-line">
                    <span class="truncate" title="Mini PC Alpha-01">Mini PC Alpha-01</span>
                    <span>29 September 2002, 19:00:00 WIB</span>
                </div>

                <hr>

                <small>
                    <strong>Catatan:</strong>
                    <br>
                    Suhu : 50 Derajat, Memori : 100, Hardisk : 10
                </small>
            </div>
        </div>
    </div>
</div>

<div class="card shadow mb-3">
    <div class="card-body">
        <div class="row">
            <div class="col-12" style="margin-left: 5px">
                <div class="notification-header">
                    <strong class="text-success">Notifikasi Perbaikan</strong>
                    <span class="badge-outline">Selesai</span>
                    <!-- atau: <span class="badge-outline kendala">Kendala</span> -->
                </div>

                <!-- Baris meta: nama device (kiri) & tanggal (kanan) -->
                <div class="meta-line">
                    <span class="truncate" title="Mini PC Alpha-01">Mini PC Alpha-01</span>
                    <span>29 September 2002, 19:00:00 WIB</span>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card shadow mb-3">
    <div class="card-body">
        <div class="row">
            <div class="col-12" style="margin-left: 5px">
                <div class="notification-header">
                    <strong class="text-danger">Notifikasi Permasalahan</strong>
                    <span class="badge-outline kendala">Kendala</span>
                </div>

                <!-- Baris meta: nama device (kiri) & tanggal (kanan) -->
                <div class="meta-line">
                    <span class="truncate" title="Mini PC Alpha-01">Mini PC Alpha-01</span>
                    <span>29 September 2002, 19:00:00 WIB</span>
                </div>

                <hr>

                <small>
                    <strong>Catatan:</strong>
                    <br>
                    Suhu : 50 Derajat, Memori : 100, Hardisk : 10
                </small>
            </div>
        </div>
    </div>
</div>

<div class="card shadow mb-3">
    <div class="card-body">
        <div class="row">
            <div class="col-12" style="margin-left: 5px">
                <div class="notification-header">
                    <strong class="text-success">Notifikasi Perbaikan</strong>
                    <span class="badge-outline">Selesai</span>
                    <!-- atau: <span class="badge-outline kendala">Kendala</span> -->
                </div>

                <!-- Baris meta: nama device (kiri) & tanggal (kanan) -->
                <div class="meta-line">
                    <span class="truncate" title="Mini PC Alpha-01">Mini PC Alpha-01</span>
                    <span>29 September 2002, 19:00:00 WIB</span>
                </div>
            </div>
        </div>
    </div>
</div>


@endsection

@section("navigation")
@include("apps.layouts.components.navigation")
@endsection
