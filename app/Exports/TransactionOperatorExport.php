<?php

namespace App\Exports;

use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;

class TransactionOperatorExport implements FromCollection, WithMapping, WithHeadings, WithStyles, ShouldAutoSize
{
    protected $data;
    protected $canteen;
    protected $dateFirst;
    protected $dateLast;

    public function __construct($data,$canteen,$dateFirst,$dateLast)
    {
        $this->data = $data;
        $this->canteen = $canteen;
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
        switch ($data->role) {
            case '0':
                $role = 'Siswa';
                break;
            case '1':
                $role = 'Guru';
                break;
            case '2':
                $role = 'Pimpinan';
                break;
            case '3':
                $role = 'Lainnya';
                break;
            case '4':
                $role = 'Karyawan';
                break;
        }
        return [
            $date,
            $data->name,
            $role,
            $data->amount,
            $data->before_saldo,
            $data->after_saldo,
        ];
    }

    public function headings(): array
    {
        $canteen = strtoupper($this->canteen->canteen);
        return [
            [
                'TRANSAKSI KANTIN ('.$canteen.')',
            ],
            [' '],
            [$this->dateFirst.' s/d '.$this->dateLast],
            [' '],
            [
                'Update',
                'Nama',
                'Kelompok',
                'Bayar',
                'Saldo Sebelumnya',
                'Saldo',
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
