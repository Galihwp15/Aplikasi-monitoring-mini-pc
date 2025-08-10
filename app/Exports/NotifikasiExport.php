<?php

namespace App\Exports;

use App\Models\Notifikasi;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithHeadings;

class NotifikasiExport implements FromCollection, WithHeadings, WithColumnWidths
{
    protected $notifikasi;

    public function __construct()
    {
        $this->notifikasi = new Notifikasi();
    }

    public function collection()
    {
        $notifikasi = $this->notifikasi->get();

        $mapped = $notifikasi->map(function ($item) {
            return [
                'nama_mini_pc' => $item->mini_pc->nama_mini_pc,
                'wilayah'      => $item->wilayah->golongan . " - " . $item->wilayah->daerah,
                'suhu'         => $item->suhu,
                'memori'       => $item->memori,
                'hardisk'      => $item->hardisk,
                'status'       => $item->status,
                'tanggal_notifikasi'   => $item->tanggal_notifikasi,
            ];
        });

        return $mapped;
    }

    public function headings(): array
    {
        return [
            'Nama Mini PC',
            'Wilayah',
            'Suhu',
            'Memori',
            'Hardisk',
            'Status',
            'Tanggal Notifikasi'
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 30,
            'B' => 20,
            'C' => 10,
            'D' => 15,
            'E' => 15,
            'F' => 15,
            'G' => 25,
        ];
    }
}
