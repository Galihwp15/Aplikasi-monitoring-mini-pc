<div class="col-md-6 mb-3 mini-pc-item"
     data-id="{{ $item['id'] }}"
     data-wilayah="{{ $item['wilayah_id'] }}"
     data-is-kendala="{{ $item['is_kendala'] }}">
    <a href="{{ url('/apps/master/monitoring/mini-pc/' . $item['id']) }}" style="text-decoration: none">
        <div class="card text-center shadow card-hover">
            <div class="card-body">
                <i class="fa fa-book fa-3x mb-3"></i>
                <h5 class="card-title">{{ $item["nama_mini_pc"] }}</h5>

                <span class="badge badge-status
                    border border-{{ $item['is_kendala'] == '0' ? 'success' : ($item['is_kendala'] == '2' ? 'danger' : 'warning') }}
                    text-{{ $item['is_kendala'] == '0' ? 'success' : ($item['is_kendala'] == '2' ? 'danger' : 'warning') }}">
                    {{ $item['is_kendala'] == '0' ? 'Tidak Kendala' : ($item['is_kendala'] == '2' ? 'Terdapat Kendala' : 'Sedang Ditangani') }}
                </span>
            </div>
        </div>
    </a>
</div>
