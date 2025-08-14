<tr data-id="{{ $item->id }}">
    <td class="text-center">
        {{ \Carbon\Carbon::parse($item['tanggal_notifikasi'])->translatedFormat('d F Y
        H:i:s') }}
    </td>
    <td class="text-center">{{ $item['suhu'] }}</td>
    <td class="text-center">{{ $item['memori'] }}</td>
    <td class="text-center">{{ $item['hardisk'] }}</td>
    <td>{{ empty($item["petugas"]) ? "-" : $item['petugas']['nama'] }}</td>
</tr>
