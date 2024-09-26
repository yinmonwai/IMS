<?php

namespace App\Exports;

use App\Models\Profile;
use Illuminate\Database\Eloquent\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class AdminProfileReport implements FromCollection,WithHeadings,WithStyles
{
    /**
    * @return \Illuminate\Support\Collection
    */

    protected $profiles;
    public function __construct($profiles)
    {
        $this->profiles = $profiles;
    }

    public function headings(): array
    {
        return[
            'စဉ်',
            'ကုမ္ပဏီအမည်',
            'ပါမစ်နံပတ်',
            'လျှောက်ထားသည့်ရက်စွဲ',
        ];
    }
    public function collection()
    {
        $report = new Collection();
        foreach($this->profiles as $index => $data){
            $report->push([
                ++$index,
                $data->CompanyName,
                $data->PermitNo,
                $data->apply_date ? \Carbon\Carbon::parse($data->apply_date)->format('d-m-Y') : '-',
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
