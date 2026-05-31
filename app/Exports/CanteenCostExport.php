<?php

namespace App\Exports;

use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;

class CanteenCostExport implements FromCollection, WithMapping, WithHeadings, WithStyles, ShouldAutoSize
{
    protected $data;
    protected $monthName;

    public function __construct($data,$monthName)
    {
        $this->data = $data;
        $this->monthName = $monthName;
    }

    public function collection()
    {
        return $this->data;
    }

    public function map($data): array
    {
        $monthxx = date('m-Y', strtotime($data->month));
        $monthx = array (
            1 => 'Januari',
            'Februari',
            'Maret',
            'April',
            'Mei',
            'Juni',
            'Juli',
            'Agustus',
            'September',
            'Oktober',
            'November',
            'Desember'
        );
        $split = explode('-', $monthxx);
        $month = $monthx[ (int)$split[0] ] . ' ' . $split[1];
        if($data->paid === 'Y') { $paid = 'Ya'; } else { $paid = 'Tidak'; }
        switch ($data->method) {
            case '0':
                $method = 'Saldo';
                break;
            case '1':
                $method = 'Uang Tunai';
                break;
            case '2':
                $method = 'Tahe';
                break;
            default:
                $method = NULL;
                break;
        }
        if($data->updated_at) { $date = date('d-m-Y H:i:s', strtotime($data->updated_at)); } else { $date = date('d-m-Y H:i:s', strtotime($data->created_at)); }
        return [
            $month,
            $data->canteen,
            $data->cost,
            $paid,
            $method,
            $data->before_saldo_canteen,
            $data->after_saldo_canteen,
            $data->user,
            $date,
        ];
    }

    public function headings(): array
    {
        return [
            [
                'TAGIHAN KANTIN',
            ],
            [' '],
            ['Bulan : '.$this->monthName],
            [' '],
            [
                'Bulan',
                'Kantin',
                'Tagihan',
                'Dibayar',
                'Metode',
                'Saldo Sebelumnya',
                'Saldo Saat ini',
                'User',
                'Update',
            ],
        ];
    }

    public function styles(Worksheet $sheet)
    {
        $sheet->getStyle('A1')->getFont()->setBold(true);
        $sheet->mergeCells('A1:I1');
        $sheet->getStyle('A1')->getAlignment()->setHorizontal('center');
        $sheet->mergeCells('A3:B3');
        $sheet->getStyle('A3')->getFont()->setBold(true);
        $sheet->getStyle('A5:I5')->getFont()->setBold(true);
        $sheet->getStyle('A5:I5')->getAlignment()->setHorizontal('center');
    }
}
