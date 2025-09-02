<div class="card shadow mb-3 notif-item" data-status-penanganan="{{ $item['status_penanganan'] }}">
    <div class="card-body">
        <div class="row">
            <div class="col-12" style="margin-left: 5px">
                <div class="notification-header">
                    <strong class="{{ $item['status_penanganan'] == 'pending' ? 'text-warning' : 'text-success' }}">{{
                        $item['status_penanganan']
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
                    Suhu : {{ $item['notifikasi']['suhu'] }} Derajat, Memori : {{ $item['notifikasi']['memori'] }},
                    Hardisk : {{ $item['notifikasi']['hardisk'] }}
                    @if ($item['status_penanganan'] == "solved")
                    <hr>
                    Tanggal Selesai :
                    <span class="badge-outline">
                        {{ \Carbon\Carbon::parse($item['notifikasi']['tanggal_solved'])->translatedFormat('d F Y
                        H:i:s') }}
                    </span>
                    @else
                    <hr>
                    <a onclick="return confirm('Apakah Anda Sudah Selesai Melakukan Penanganan Ini?')"
                        href="{{ url('/apps/master/monitoring/pengerjaan-kendala/' . $item['id'] . '/selesai-ditangani') }}"
                        class="btn btn-outline-success border-success btn-sm" style="width: 100%">
                        <i class="fa fa-check"></i> Selesaikan Penanganan
                    </a>
                    @endif
                </small>
            </div>
        </div>
    </div>
</div>
