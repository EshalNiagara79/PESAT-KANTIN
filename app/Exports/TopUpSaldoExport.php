<?php

namespace App\Exports;

use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;

class TopUpSaldoExport implements FromCollection, WithMapping, WithHeadings, WithStyles, ShouldAutoSize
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
        switch ($data->transaction) {
            case 'topup':
                $transaction = 'Top Up';
                break;
            case 'topup_cancel':
                $transaction = 'Pembatalan Top Up';
                break;
            case 'withdraw':
                $transaction = 'Penarikan';
                break;
            case 'canteen_cost':
                $transaction = 'Biaya Kantin';
                break;
        }
        switch ($data->type) {
            case 'K':
                $type = 'Masuk';
                break;
            case 'D':
                $type = 'Keluar';
                break;
        }
        $date = date_format(date_create($data->created_at), 'd-m-Y H:i:s');
        return [
            $date,
            $transaction,
            $type,
            $data->nominal,
            $data->saldo,
            $data->user,
        ];
    }

    public function headings(): array
    {
        return [
            [
                'SALDO TOPUP',
            ],
            [' '],
            [$this->dateFirst.' s/d '.$this->dateLast],
            [' '],
            [
                'Tanggal',
                'Transaksi',
                'Tipe',
                'Nominal',
                'Saldo',
                'User',
            ],
        ];
    }

    public function styles(Worksheet $sheet)
    {
        $sheet->getStyle('A1')->getFont()->setBold(true);
        $sheet->mergeCells('A1:F1');
        $sheet->getStyle('A1')->getAlignment()->setHorizontal('center');
        $sheet->mergeCells('A3:B3');
        $sheet->getStyle('A3')->getFont()->setBold(true);
        $sheet->getStyle('A5:F5')->getFont()->setBold(true);
        $sheet->getStyle('A5:F5')->getAlignment()->setHorizontal('center');
    }
}
