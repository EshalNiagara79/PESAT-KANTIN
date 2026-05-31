<?php

namespace App\Exports;

use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;

class TransactionShowOperatorExport implements FromCollection, WithMapping, WithHeadings, WithStyles, ShouldAutoSize
{
    protected $titleTr;
    protected $canteen;
    protected $data;
    protected $no = 1;

    public function __construct($titleTr,$canteen,$data)
    {
        $this->titleTr = $titleTr;
        $this->canteen = $canteen;
        $this->data = $data;
    }

    public function collection()
    {
        return $this->data;
    }

    public function map($data): array
    {
        $date  = date_format(date_create($data->created_at), 'd-m-Y H:i:s');
        return [
            $this->no++,
            $data->name,
            $data->price,
            $data->quantity,
            $data->amount,
            $date,
        ];
    }

    public function headings(): array
    {
        switch ($this->titleTr->role) {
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
        }
        $amount = number_format($this->titleTr->amount,0,",",".");
        $beforeSaldo = number_format($this->titleTr->before_saldo,0,",",".");
        $afterSaldo = number_format($this->titleTr->after_saldo,0,",",".");
        $update = date('d-m-Y H:i:s', strtotime($this->titleTr->created_at));
        return [
            [
                'DETAIL TRANSAKSI ('.$this->titleTr->name.' - Rp'.$amount.')',
            ],
            [' '],
            ['Kantin',': '.$this->canteen->canteen],
            ['Nama',': '.$this->titleTr->name],
            ['Kelompok',': '.$role],
            ['Bayar',': Rp'.$amount],
            ['Saldo Sebelumnya',': Rp'.$beforeSaldo],
            ['Saldo',': Rp'.$afterSaldo],
            ['Update',': '.$update],
            [' '],
            [
                'No',
                'Menu',
                'Harga',
                'Jumlah',
                'Total',
                'Update',
            ],
        ];
    }

    public function styles(Worksheet $sheet)
    {
        $sheet->getStyle('A1')->getFont()->setBold(true);
        $sheet->mergeCells('A1:F1');
        $sheet->getStyle('A1')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('A3:B9')->getFont()->setBold(true);
        $sheet->getStyle('A11:F11')->getFont()->setBold(true);
        $sheet->getStyle('A11:F11')->getAlignment()->setHorizontal('center');
    }
}
