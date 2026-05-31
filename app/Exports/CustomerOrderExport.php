<?php

namespace App\Exports;

use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use Maatwebsite\Excel\Sheet;

Sheet::macro('styleCells', function (Sheet $sheet, string $cellRange, array $style) {
    $sheet->getDelegate()->getStyle($cellRange)->applyFromArray($style);
});

class CustomerOrderExport implements FromCollection, WithMapping, WithHeadings, WithStyles, ShouldAutoSize, WithEvents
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
        return [
            $data['created_at'],
            $data['name'],
            $data['role'],
            $data['orderItem'],
            $data['statusOrderName'],
            $data['updated_at'],
        ];
    }

    public function headings(): array
    {
        return [
            [
                'PESANAN',
            ],
            [' '],
            [$this->dateFirst.' s/d '.$this->dateLast],
            [' '],
            [
                'Tgl Pesan',
                'Nama',
                'Kelompok',
                'Pesanan',
                'Status',
                'Update',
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
        $sheet->getStyle('A:F')->getAlignment()->setVertical('top');
        $sheet->getStyle('D')->getAlignment()->setWrapText(true);
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $event) {
                foreach ($this->data as $key => $d) {
                    $no = $key + 6;
                    if($d['statusOrderName'] === 'Belum') {
                        $event->sheet->styleCells(
                            'E'.$no,
                            [
                                'font' => [
                                    'color' => ['argb' => 'f9b115'],
                                ],
                            ]
                        );
                    }
                    if($d['statusOrderName'] === 'Selesai') {
                        $event->sheet->styleCells(
                            'E'.$no,
                            [
                                'font' => [
                                    'color' => ['argb' => '2eb85c'],
                                ],
                            ]
                        );
                    }
                    if($d['statusOrderName'] === 'Dibatalkan') {
                        $event->sheet->styleCells(
                            'E'.$no,
                            [
                                'font' => [
                                    'color' => ['argb' => 'e55353'],
                                ],
                            ]
                        );
                    }
                }
            }
        ];
    }
}
