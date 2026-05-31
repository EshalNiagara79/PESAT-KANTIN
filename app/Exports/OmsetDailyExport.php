<?php

namespace App\Exports;

use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;

class OmsetDailyExport implements FromCollection, WithMapping, WithHeadings, WithStyles, ShouldAutoSize
{
    protected $data;
    protected $dateFirst;
    protected $dateLast;

    public function __construct($data,$dateFirst,$dateLast)
    {
        $this->data = $data;
        $this->dateFirst = $dateFirst;
        $this->dateLast = $dateLast;
    }

    public function collection()
    {
        return $this->data;
    }

    public function map($data): array
    {
        if($data->updated_at) {
            $ca = date('d-m-Y H:i:s', strtotime($data->updated_at));
        } else {
            $ca = date('d-m-Y H:i:s', strtotime($data->created_at));
        }
        $date = date('d-m-Y', strtotime($data->date));
        return [
            $date,
            $data->name,
            $data->canteen,
            $data->omset,
            $data->user,
            $ca,
        ];
    }

    public function headings(): array
    {
        if($this->dateFirst === $this->dateLast) {
            $dateShow = $this->dateFirst;
        } else {
            $dateShow = $this->dateFirst.' s.d. '.$this->dateLast;
        }
        return [
            [
                'OMSET HARIAN',
            ],
            [' '],
            [$dateShow],
            [' '],
            [
                'Tanggal',
                'Nama',
                'Kantin',
                'Omset',
                'User',
                'Update',
            ],
        ];
    }

    public function styles(Worksheet $sheet)
    {
        $sheet->getStyle('A1')->getFont()->setBold(true);
        $sheet->mergeCells('A3:B3');
        $sheet->getStyle('A3')->getFont()->setBold(true);
        $sheet->getStyle('A5:F5')->getFont()->setBold(true);
        $sheet->getStyle('A5:F5')->getAlignment()->setHorizontal('center');
    }
}
