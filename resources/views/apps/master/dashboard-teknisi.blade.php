@extends("apps.layouts.pwa")

@section("pwa_content")



<h6>Selamat Datang 👋</h6>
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
<p>Ini adalah tampilan aplikasi web yang didesain khusus seperti aplikasi mobile.</p>
<button class="btn btn-primary w-100 mb-2">Mulai Sekarang</button>
<button class="btn btn-outline-secondary w-100">Pelajari Lebih Lanjut</button>

@endsection
