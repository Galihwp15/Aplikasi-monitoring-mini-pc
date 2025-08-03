@extends("apps.layouts.pwa")

@section("pwa_content")

<a href="{{ url('/apps/master/dashboard') }}" class="btn btn-danger" style="width: 100%">
    <i class="fa fa-sign-out-alt"></i> Kembali
</a>

<hr>

<div class="row mt-3">
    <div class="col-md-12 mb-3">
        <div class="card shadow">
            <div class="card-body">
                <div class="text-center">
                    <i class="fa fa-book fa-3x mb-3"></i>
                    <h5 class="card-title">{{ $detail->nama_mini_pc }}</h5>
                </div>

                <hr>
                <div class="form-group">
                    <label for="">Status Mini PC</label>
                    <br>
                    <span class="badge bg-{{ $detail['status'] == "1" ? 'success' : 'danger' }}">
                        {{ $detail->status == "1" ? "Tidak Kendala" : "Terdapat Kendala" }}
                    </span>
                </div>
                <div class="form-group mt-3">
                    <label for="">Wilayah</label>
                    <br>
                    <span>
                        {{ $detail->wilayah->daerah }}
                    </span>
                </div>
                <div class="form-group mt-3">
                    <label for="">Tanggal Pembelian</label>
                    <br>
                    <span>
                        {{ \Carbon\Carbon::parse($detail['tanggal_pembelian'])->translatedFormat('d F Y H:i:s') }}
                    </span>
                </div>
                <div class="form-group mt-3">
                    <label for="">Spesifikasi</label>
                    <br>
                    <span>
                        {{ $detail->spesifikasi }}
                    </span>
                </div>
                <hr>
                <button style="width: 100%" type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal">
                    <i class="fa fa-book"></i> Riwayat Kendala Mini PC
                </button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="exampleModalLabel">
                    <i class="fa fa-book"></i> Riwayat Kendala Mini PC
                </h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <table class="table table-bordered table-striped table-responsive" style="width: 100%">
                    <thead>
                        <tr>
                            <th class="text-center">Tanggal Waktu</th>
                            <th class="text-center">Suhu</th>
                            <th class="text-center">Memori</th>
                            <th>Ditangani Oleh</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="text-center">20 Juli 2025</td>
                            <td class="text-center">40*</td>
                            <td class="text-center">50%</td>
                            <td>Mohammad Hamdan</td>
                        </tr>
                        <tr>
                            <td class="text-center">20 Juli 2025</td>
                            <td class="text-center">40*</td>
                            <td class="text-center">50%</td>
                            <td>Mohammad Hamdan</td>
                        </tr>
                        <tr>
                            <td class="text-center">20 Juli 2025</td>
                            <td class="text-center">40*</td>
                            <td class="text-center">50%</td>
                            <td>Mohammad Hamdan</td>
                        </tr>
                        <tr>
                            <td class="text-center">20 Juli 2025</td>
                            <td class="text-center">40*</td>
                            <td class="text-center">50%</td>
                            <td>Mohammad Hamdan</td>
                        </tr>
                        <tr>
                            <td class="text-center">20 Juli 2025</td>
                            <td class="text-center">40*</td>
                            <td class="text-center">50%</td>
                            <td>Mohammad Hamdan</td>
                        </tr>
                        <tr>
                            <td class="text-center">20 Juli 2025</td>
                            <td class="text-center">40*</td>
                            <td class="text-center">50%</td>
                            <td>Mohammad Hamdan</td>
                        </tr>
                        <tr>
                            <td class="text-center">20 Juli 2025</td>
                            <td class="text-center">40*</td>
                            <td class="text-center">50%</td>
                            <td>Mohammad Hamdan</td>
                        </tr>
                        <tr>
                            <td class="text-center">20 Juli 2025</td>
                            <td class="text-center">40*</td>
                            <td class="text-center">50%</td>
                            <td>Mohammad Hamdan</td>
                        </tr>
                        <tr>
                            <td class="text-center">20 Juli 2025</td>
                            <td class="text-center">40*</td>
                            <td class="text-center">50%</td>
                            <td>Mohammad Hamdan</td>
                        </tr>
                        <tr>
                            <td class="text-center">20 Juli 2025</td>
                            <td class="text-center">40*</td>
                            <td class="text-center">50%</td>
                            <td>Mohammad Hamdan</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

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
