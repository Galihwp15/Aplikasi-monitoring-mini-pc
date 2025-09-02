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
            <option value="sedang_ditangani">Sedang Ditangani</option>
        </select>
    </div>
</form>

<div class="row mt-3" id="mini-pc-list" data-wilayah-saya="{{ Auth::user()->teknisi_wilayah->wilayah_id }}">
    @forelse ($mini_pc as $item)
    <div class="col-md-6 mb-3 mini-pc-item"
        data-id="{{ $item['id'] }}"
        data-wilayah="{{ $item['wilayah_id'] }}"
        data-is-kendala="{{ $item['is_kendala'] }}">
        <a href="{{ url('/apps/master/monitoring/mini-pc/' . $item['id']) }}" style="text-decoration: none">
            <div class="card text-center shadow card-hover">
                <div class="card-body">
                    <i class="fa fa-book fa-3x mb-3"></i>
                    <h5 class="card-title">{{ $item["nama_mini_pc"] }}</h5>

                    <span
                        class="badge badge-status
                        border border-{{ $item['is_kendala'] == '0' ? 'success' : ($item['is_kendala'] == '2' ? 'danger' : 'warning') }}
                        text-{{ $item['is_kendala'] == '0' ? 'success' : ($item['is_kendala'] == '2' ? 'danger' : 'warning') }}">
                        {{ $item['is_kendala'] == '0' ? 'Tidak Kendala' : ($item['is_kendala'] == '2' ? 'Terdapat
                        Kendala' : 'Sedang Ditangani') }}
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
                return $(this).data("is-kendala") == 0;
            }).hide();
        }
        else if(selected === "aman"){
            $(".mini-pc-item").filter(function(){
                return $(this).data("is-kendala") == 1;
            }).hide();
        } else if (selected === "sedang_ditangani") {
            $(".mini-pc-item").filter(function(){
                return $(this).data("is-kendala") == 2;
            }).hide();
        }
    });
});

channel.bind('notifikasi-event', function (data) {
    const wilayahSaya = document.getElementById('mini-pc-list').getAttribute('data-wilayah-saya');

    if (data.wilayah_id != wilayahSaya) {
        return;
    }

    fetch(`/apps/master/monitoring/riwayat-notifikasi/${data.mini_pc_id}/row_data`)
        .then(res => res.json())
        .then(res => {
            const container = document.getElementById('mini-pc-list');

            const selector = `.mini-pc-item[data-id="${data.mini_pc_id}"][data-wilayah="${res.wilayah_id}"]`;
            const existingCard = container.querySelector(selector);

            const tempDiv = document.createElement('div');
            tempDiv.innerHTML = res.html.trim();
            const newCard = tempDiv.querySelector('.mini-pc-item');
            const newStatus = newCard ? newCard.getAttribute('data-is-kendala') : null;

            if (existingCard) {
                existingCard.outerHTML = res.html;
            } else {
                if (newStatus === '0') {
                    const oldCard = container.querySelector(selector);
                    if (oldCard) oldCard.remove();
                } else {
                    container.insertAdjacentHTML('afterbegin', res.html);
                }
            }
        })
        .catch(err => {
            console.error("Error fetch row_data:", err);
        });
});

</script>
@endsection
