<?php

namespace App\Exports;

use Illuminate\Database\Eloquent\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class AdminEducationReport implements FromCollection,WithHeadings,WithStyles
{
    /**
    * @return \Illuminate\Support\Collection
    */
    protected $educationLabour;
    public function __construct($educationLabour)
    {
        $this->educationLabour = $educationLabour;
    }
    public function headings(): array
    {
        return[
            'စဉ်',
            'အကြောင်းအရာ',
            'အရေအတွက်(ဦးရေ)',
            'ပညာရေးလုပ်ငန်း(ဦးရေ)'
        ];
    }
    public function collection()
    {
        $report = new Collection();
        foreach($this->educationLabour as $index => $data){
            $report->push([
                ++$index,
                $data->edubackground,
                $data->total,
                $data->edu_total ? $data->edu_total : '-',
            ]);
        }
        return $report;
    }
    public function styles(Worksheet $sheet)
    {
        $sheet->getStyle('A1:D1')->applyFromArray([
            'font' => [
                'bold' => true,
            ],
            'alignment' => [
                'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
            ],
        ]);
        // Set the same width for columns A to H
        $sheet->getColumnDimension('A')->setWidth(10); // Set width for column A
        $sheet->getRowDimension('1')->setRowHeight(35);
        foreach (range('B', 'D') as $column) {
            $sheet->getColumnDimension($column)->setWidth(30);
        }

        // Apply styling to specific cells in the body
        $columnsToCenter = ['A','B','C','D'];
        $alignmentStyle = ['alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER]];

        foreach ($columnsToCenter as $column) {
            $sheet->getStyle($column . '2:' . $column . $sheet->getHighestRow())->applyFromArray($alignmentStyle);
        }
    }
}
