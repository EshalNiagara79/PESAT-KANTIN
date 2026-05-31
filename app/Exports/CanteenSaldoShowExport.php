<?php

namespace App\Exports;

use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;

class CanteenSaldoShowExport implements FromCollection, WithMapping, WithHeadings, WithStyles, ShouldAutoSize, WithEvents
{
    protected $dataTop;
    protected $data;

    public function __construct($dataTop,$data)
    {
        $this->dataTop = $dataTop;
        $this->data = $data;
    }

    public function collection()
    {
        return $this->data;
    }

    public function map($data): array
    {
        $date = date_format(date_create($data->updated_at ?? $data->created_at), 'd-m-Y H:i:s');
        return [
            $data->name,
            $data->type,
            $data->price,
            '',
            $date,
        ];
    }

    public function setImage($workSheet) {
        $this->collection()->each(function($data,$index) use($workSheet) {
            $drawing = new Drawing();
            $drawing->setName($data->name);
            $drawing->setDescription($data->name);
            $drawing->setPath(public_path('images/menus/'.$data->image));
            $drawing->setHeight(40);
            $index+=9;
            $drawing->setCoordinates("D$index");
            $drawing->setWorksheet($workSheet);
        });
    }

    public function headings(): array
    {
        $saldo = number_format($this->dataTop->saldo,0,",",".");
        return [
            [
                'KANTIN ('.$this->dataTop->canteen.')',
            ],
            [' '],
            ['Nama',': '.$this->dataTop->name],
            ['Kantin',': '.$this->dataTop->canteen],
            ['HP',': '.$this->dataTop->hp],
            ['Saldo',': Rp'.$saldo],
            [' '],
            [
                'Nama',
                'Kategori',
                'Harga',
                'Gambar',
                'Update',
            ],
        ];
    }

    public function styles(Worksheet $sheet)
    {
        $sheet->getStyle('A1')->getFont()->setBold(true);
        $sheet->mergeCells('A1:E1');
        $sheet->getStyle('A1')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('A3:B6')->getFont()->setBold(true);
        $sheet->getStyle('A8:E8')->getFont()->setBold(true);
        $sheet->getStyle('A8:E8')->getAlignment()->setHorizontal('center');
    }

    public function registerEvents():array {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $this->collection()->each(function($data,$index) use($event) {
                    $index+=9;
                    $event->sheet->getDelegate()->getRowDimension("$index")->setRowHeight(40);
                });
                $workSheet = $event->sheet->getDelegate();
                $this->setImage($workSheet);
            },
        ];
    }
}
