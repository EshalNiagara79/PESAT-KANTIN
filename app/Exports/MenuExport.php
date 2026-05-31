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

class MenuExport implements FromCollection, WithMapping, WithHeadings, WithStyles, ShouldAutoSize, WithEvents
{
    protected $data;
    protected $index = 0;

    public function __construct($data)
    {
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
            ++$this->index,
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
            $index+=4;
            $drawing->setCoordinates("E$index");
            $drawing->setWorksheet($workSheet);
        });
    }

    public function headings(): array
    {
        return [
            [
                'MENU',
            ],
            [' '],
            [
                'No',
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
        $c = $this->collection()->count() + 4;

        $sheet->getStyle('A1')->getFont()->setBold(true);
        $sheet->mergeCells('A1:F1');
        $sheet->getStyle('A1')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('A3:F3')->getFont()->setBold(true);
        $sheet->getStyle('A4:F'.$c)->getAlignment()->setHorizontal('center');
        $sheet->getStyle('A4:F'.$c)->getAlignment()->setVertical('center');
    }

    public function registerEvents():array {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $this->collection()->each(function($data,$index) use($event) {
                    $index+=4;
                    $event->sheet->getDelegate()->getRowDimension("$index")->setRowHeight(40);
                });
                $workSheet = $event->sheet->getDelegate();
                $this->setImage($workSheet);
            },
        ];
    }
}
