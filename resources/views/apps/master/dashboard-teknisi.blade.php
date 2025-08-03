@extends("apps.layouts.pwa")

@section("css")
<style>
    .card-hover {
        transition: background-color 0.3s, color 0.3s;
    }

    .card-hover:hover {
        background-color: #0d6efd;
        /* Bootstrap primary color */
        color: white;
    }

    .card-hover:hover i,
    .card-hover:hover h5 {
        color: white;
    }

    .card-hover:hover .badge-status {
    color: #fff !important;
    border-color: #fff !important;
  }
</style>
@endsection

@section("pwa_content")

@if (session("success"))
<div class="alert alert-success">
    <strong>Berhasil</strong>,
    {{ session('success') }}
</div>
@elseif(session("error"))
<div class="alert alert-danger">
    <strong>Gagal</strong>,
    {{ session('error') }}
</div>
@endif

<div class="alert alert-success">
    <strong id="greeting"></strong> {{ Auth::user()->nama }}
    <br>
    <div class="mt-2">
        Selamat menjalankan aktivitas
    </div>
</div>

<p>
    Wilayah Penempatan :
    <strong>
        {{ Auth::user()->teknisi_wilayah->wilayah->daerah }}
    </strong>
</p>

<hr>

<h5>
    Data Mini PC Wilayah Anda
</h5>

<form action="#" method="POST">
    <div class="form-group">
        <label for="status_mini_pc" class="mb-1 mt-2">Status Mini PC</label>
        <select name="status_mini_pc" class="form-control" id="status_mini_pc">
            <option value="">- Pilih -</option>
            <option value="">Trouble</option>
            <option value="">Aktif</option>
            <option value="">Tidak Aktif</option>
        </select>
    </div>
</form>

<div class="row mt-3">
    <div class="col-md-6 mb-3">
        <a href="{{ url('/apps/master/monitoring/mini-pc/1') }}" style="text-decoration: none">
            <div class="card text-center shadow card-hover">
                <div class="card-body">
                    <i class="fa fa-book fa-3x mb-3"></i>
                    <h5 class="card-title">Mini PC A</h5>

                    <span class="badge badge-status border border-success text-success">
                        Tidak Kendala
                    </span>
                </div>
            </div>
        </a>
    </div>
    <div class="col-md-6 mb-3">
        <a href="{{ url('/apps/master/monitoring/mini-pc/1') }}" style="text-decoration: none">
            <div class="card text-center shadow card-hover">
                <div class="card-body">
                    <i class="fa fa-book fa-3x mb-3"></i>
                    <h5 class="card-title">Mini PC A</h5>

                    <span class="badge badge-status border border-danger text-danger">
                        Terdapat Kendala
                    </span>
                </div>
            </div>
        </a>
    </div>

    <div class="col-md-6 mb-3">
        <a href="{{ url('/apps/master/monitoring/mini-pc/1') }}" style="text-decoration: none">
            <div class="card text-center shadow card-hover">
                <div class="card-body">
                    <i class="fa fa-book fa-3x mb-3"></i>
                    <h5 class="card-title">Mini PC A</h5>

                    <span class="badge badge-status border border-danger text-danger">
                        Terdapat Kendala
                    </span>
                </div>
            </div>
        </a>
    </div>

    <div class="col-md-6 mb-3">
        <a href="{{ url('/apps/master/monitoring/mini-pc/1') }}" style="text-decoration: none">
            <div class="card text-center shadow card-hover">
                <div class="card-body">
                    <i class="fa fa-book fa-3x mb-3"></i>
                    <h5 class="card-title">Mini PC A</h5>

                    <span class="badge badge-status border border-success text-success">
                        Tidak Kendala
                    </span>
                </div>
            </div>
        </a>
    </div>

    <div class="col-md-6 mb-3">
        <a href="{{ url('/apps/master/monitoring/mini-pc/1') }}" style="text-decoration: none">
            <div class="card text-center shadow card-hover">
                <div class="card-body">
                    <i class="fa fa-book fa-3x mb-3"></i>
                    <h5 class="card-title">Mini PC A</h5>

                    <span class="badge badge-status border border-success text-success">
                        Tidak Kendala
                    </span>
                </div>
            </div>
        </a>
    </div>

    <div class="col-md-6 mb-3">
        <a href="{{ url('/apps/master/monitoring/mini-pc/1') }}" style="text-decoration: none">
            <div class="card text-center shadow card-hover">
                <div class="card-body">
                    <i class="fa fa-book fa-3x mb-3"></i>
                    <h5 class="card-title">Mini PC A</h5>

                    <span class="badge badge-status border border-danger text-danger">
                        Terdapat Kendala
                    </span>
                </div>
            </div>
        </a>
    </div>

    <div class="col-md-6 mb-3">
        <a href="{{ url('/apps/master/monitoring/mini-pc/1') }}" style="text-decoration: none">
            <div class="card text-center shadow card-hover">
                <div class="card-body">
                    <i class="fa fa-book fa-3x mb-3"></i>
                    <h5 class="card-title">Mini PC A</h5>

                    <span class="badge badge-status border border-danger text-danger">
                        Terdapat Kendala
                    </span>
                </div>
            </div>
        </a>
    </div>

    <div class="col-md-6 mb-3">
        <a href="{{ url('/apps/master/monitoring/mini-pc/1') }}" style="text-decoration: none">
            <div class="card text-center shadow card-hover">
                <div class="card-body">
                    <i class="fa fa-book fa-3x mb-3"></i>
                    <h5 class="card-title">Mini PC A</h5>

                    <span class="badge badge-status border border-success text-success">
                        Tidak Kendala
                    </span>
                </div>
            </div>
        </a>
    </div>

</div>

@endsection

@section("navigation")
    @include("apps.layouts.components.navigation")
@endsection

@section('js')
<script>
    function getGreeting() {
        const now = new Date();
        const hour = now.getHours();

        if (hour >= 4 && hour < 11) return "Selamat Pagi 🌤️";
        if (hour >= 11 && hour < 15) return "Selamat Siang ☀️";
        if (hour >= 15 && hour < 18) return "Selamat Sore 🌇";
        return "Selamat Malam 🌙";
    }

    document.getElementById("greeting").innerText = getGreeting();
</script>
@endsection
