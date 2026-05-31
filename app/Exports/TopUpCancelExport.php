<?php

namespace App\Exports;

use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;

class TopUpCancelExport implements FromCollection, WithMapping, WithHeadings, WithStyles, ShouldAutoSize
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
        switch ($data->method) {
            case 'cash':
                $method = 'Tunai';
                break;
            case 'transfer':
                $method = 'Transfer';
                break;
            case 'qris':
                $method = 'Qris';
                break;
            case 'savings':
                $method = 'Tabungan';
                break;
        }
        return [
            $date,
            $data->name,
            $role,
            $data->position,
            $data->user,
            $method,
            $data->topup,
            $data->before_topup,
            $data->after_topup,
            $data->price,
            $data->before_saldo_app,
            $data->after_saldo_app,
            $data->profit,
            $data->profit_dept_it,
            $data->profit_coop,
            $data->before_dept_it,
            $data->after_dept_it,
            $data->before_coop,
            $data->after_coop,
        ];
    }

    public function headings(): array
    {
        return [
            [
                'TOP UP CANCEL',
            ],
            [' '],
            [$this->dateFirst.' s/d '.$this->dateLast],
            [' '],
            [
                'Update',
                'Nama',
                'Kelompok',
                'Posisi',
                'User',
                'Metode',
                'Top Up',
                'Saldo Pembeli (Sebelum)',
                'Saldo Pembeli (Sesudah)',
                'Harga',
                'Saldo App (Sebelum)',
                'Saldo App (Sesudah)',
                'Keuntungan',
                'Keuntungan (Dept.TIK)',
                'Keuntungan (Koperasi)',
                'Saldo Dept.TIK (Sebelum)',
                'Saldo Dept.TIK (Sesudah)',
                'Saldo Koperasi (Sebelum)',
                'Saldo Koperasi (Sesudah)',
            ],
        ];
    }

    public function styles(Worksheet $sheet)
    {
        $sheet->getStyle('A1')->getFont()->setBold(true);
        $sheet->mergeCells('A3:B3');
        $sheet->getStyle('A3')->getFont()->setBold(true);
        $sheet->getStyle('A5:S5')->getFont()->setBold(true);
        $sheet->getStyle('A5:S5')->getAlignment()->setHorizontal('center');
    }
}
