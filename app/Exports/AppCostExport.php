<?php

namespace App\Exports;

use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;

class AppCostExport implements FromCollection, WithMapping, WithHeadings, WithStyles, ShouldAutoSize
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
        $date  = date_format(date_create($data->created_at), 'd-m-Y H:i:s');
        return [
            $date,
            $data->cost,
            $data->before_cost,
            $data->after_cost,
        ];
    }

    public function headings(): array
    {
        return [
            [
                'BIAYA',
            ],
            [' '],
            [$this->dateFirst.' s/d '.$this->dateLast],
            [' '],
            [
                'Update',
                'Biaya',
                'Sebelum',
                'Sesudah',
            ],
        ];
    }

    public function styles(Worksheet $sheet)
    {
        $sheet->getStyle('A1')->getFont()->setBold(true);
        $sheet->mergeCells('A1:D1');
        $sheet->getStyle('A1')->getAlignment()->setHorizontal('center');
        $sheet->mergeCells('A3:B3');
        $sheet->getStyle('A3')->getFont()->setBold(true);
        $sheet->getStyle('A5:D5')->getFont()->setBold(true);
        $sheet->getStyle('A5:D5')->getAlignment()->setHorizontal('center');
    }
}
