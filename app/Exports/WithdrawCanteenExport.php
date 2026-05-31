<?php

namespace App\Exports;

use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;

class WithdrawCanteenExport implements FromCollection, WithMapping, WithHeadings, WithStyles, ShouldAutoSize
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
        $date = date_format(date_create($data->created_at), 'd-m-Y H:i:s');
        switch ($data->purpose) {
            case 'tahe':
                $purpose = 'TAHE';
                break;
            case 'buyer':
                $purpose = 'Fee Kantin';
                break;
            default:
                $purpose = null;
                break;
        }
        switch ($data->method) {
            case 'cash':
                $method = 'Tunai';
                break;
            case 'transfer':
                $method = 'Transfer';
                break;
            default:
                $method = null;
                break;
        }
        return [
            $date,
            $data->name,
            $data->canteen,
            $purpose,
            $method,
            $data->withdraw,
            $data->before_saldo,
            $data->after_saldo,
            $data->before_balance_app,
            $data->after_balance_app,
            $data->user,
        ];
    }

    public function headings(): array
    {
        return [
            [
                'PENARIKAN',
            ],
            [' '],
            [$this->dateFirst.' s/d '.$this->dateLast],
            [' '],
            [
                'Update',
                'Nama',
                'Posisi',
                'Tujuan',
                'Metode',
                'Penarikan',
                'Saldo Sebelum',
                'Saldo Sesudah',
                'Saldo TopUp Sebelum',
                'Saldo TopUp Sesudah',
                'User',
            ],
        ];
    }

    public function styles(Worksheet $sheet)
    {
        $sheet->getStyle('A1')->getFont()->setBold(true);
        $sheet->mergeCells('A1:K1');
        $sheet->getStyle('A1')->getAlignment()->setHorizontal('center');
        $sheet->mergeCells('A3:B3');
        $sheet->getStyle('A3')->getFont()->setBold(true);
        $sheet->getStyle('A5:K5')->getFont()->setBold(true);
        $sheet->getStyle('A5:K5')->getAlignment()->setHorizontal('center');
    }
}
