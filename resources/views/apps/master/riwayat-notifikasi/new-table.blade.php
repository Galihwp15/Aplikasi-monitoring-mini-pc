<tr data-id="{{ $item->id }}">
    <td class="text-center">{{ ++$nomer }}.</td>
    <td>{{ $item['mini_pc']['nama_mini_pc'] }}</td>
    <td>{{ $item['mini_pc']['wilayah']['daerah'] }} - {{ $item['mini_pc']['wilayah']['golongan'] }}
    </td>
    <td class="text-center">{{ $item['suhu'] }}</td>
    <td class="text-center">{{ $item['memori'] }}</td>
    <td class="text-center">{{ $item['hardisk'] }}</td>
    <td class="text-center">
        @if ($item['tipe'] == "kendala")
        <span class="badge bg-danger text-white">
            Kendala
        </span>
        @elseif($item['tipe'] == "sedang ditangani")
        <span class="badge bg-warning text-white">
            Sedang Ditangani
        </span>
        @elseif($item['tipe'] == "selesai")
        <span class="badge bg-success text-white">
            Selesai
        </span>
        @endif
    </td>
    <td class="text-center">
        {{ \Carbon\Carbon::parse($item['tanggal_notifikasi'])->translatedFormat('d F Y H:i:s') }}
    </td>
    <td>
        {{ empty($item['petugas']) ? '-' : $item['petugas']['nama'] }}
    </td>
    <td class="text-center">
        @if (empty($item['tanggal_penanganan']))
        -
        @else
        {{ \Carbon\Carbon::parse($item['tanggal_penanganan'])->translatedFormat('d F Y H:i:s') }}
        @endif
    </td>
    <td class="text-center">
        @if (empty($item['tanggal_solved']))
        -
        @else
        {{ \Carbon\Carbon::parse($item['tanggal_solved'])->translatedFormat('d F Y H:i:s') }}
        @endif
    </td>
</tr>
