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
            <option value="kendala">Kendala</option>
            <option value="aman">Aman</option>
        </select>
    </div>
</form>

<div class="row mt-3" id="mini-pc-list">
    @forelse ($mini_pc as $item)
    <div class="col-md-6 mb-3 mini-pc-item" data-status="{{ $item['status'] }}">
        <a href="{{ url('/apps/master/monitoring/mini-pc/' . $item['id']) }}" style="text-decoration: none">
            <div class="card text-center shadow card-hover">
                <div class="card-body">
                    <i class="fa fa-book fa-3x mb-3"></i>
                    <h5 class="card-title">{{ $item["nama_mini_pc"] }}</h5>

                    <span class="badge badge-status border border-{{ $item['status'] == '1' ? 'success' : 'danger' }} text-{{ $item['status'] == "1" ? 'success' : 'danger' }}">
                        {{ $item['status'] == "1" ? "Tidak" : "Terdapat" }} Kendala
                    </span>
                </div>
            </div>
        </a>
    </div>
    @empty
    <div class="d-flex flex-column align-items-center justify-content-center" style="height: 50vh;">
        <i class="fas fa-laptop" style="font-size: 100px; color: #ccc;"></i>
        <p class="mt-3 mb-0" style="font-size: 22px;">Tidak Ada Data Mini PC</p>
    </div>
    @endforelse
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
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function(){
    $("#status_mini_pc").on("change", function(){
        let selected = $(this).val();

        $(".mini-pc-item").show();

        if(selected === "kendala"){
            $(".mini-pc-item").filter(function(){
                return $(this).data("status") != 0;
            }).hide();
        }
        else if(selected === "aman"){
            $(".mini-pc-item").filter(function(){
                return $(this).data("status") != 1;
            }).hide();
        }
    });
});
</script>
@endsection
