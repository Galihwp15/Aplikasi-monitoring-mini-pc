<div class="card shadow mb-3 notif-item" data-id="{{ $item['id'] }}" data-tipe="{{ $item['tipe'] }}">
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
                        == "kendala" ? 'Notifikasi Permasalahan' : ($item['tipe'] == 'selesai' ? 'Notifikasi
                        Selesai' :
                        'Notifikasi Perbaikan') }}</strong>
                    <span
                        class="badge-outline {{ $item['tipe'] == 'kendala' ? 'kendala' : ($item['tipe'] == 'selesai' ? '' : 'pending') }}">
                        {{ $item['tipe'] == 'kendala' ? 'Kendala' : ($item['tipe'] == "selesai" ? 'Selesai' :
                        'Sedang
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
                    Suhu : {{ $item['suhu'] }} Derajat, Memori : {{ $item['memori'] }}, Hardisk : {{
                    $item['hardisk'] }}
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
