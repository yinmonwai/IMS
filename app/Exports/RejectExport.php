<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class RejectExport implements FromView,WithStyles
{
    /**
    * @return \Illuminate\Support\Collection
    */
    // public function collection()
    // {
        
    // }
    public $heads;

    public function __construct($application_heads)
    {
        $this->heads = $application_heads;
    }

    public function view(): View
    {
        return view('admin.reports.reject_export_report', [
            'heads' => $this->heads,
            'i' => 1,
        ]);
    }

    public function styles(Worksheet $sheet)
    {
        $alignmentStyle = [
            'alignment' => [
                'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER
            ]
        ];
        $cellStyleLetter = 'A1:U1';
        $cellWidthRange = $this->generateRange('A', 'U');

        // Apply alignment and bold styling for headers and specific columns
        $sheet->getStyle($cellStyleLetter)->applyFromArray([
            'font' => ['bold' => true],
            'alignment' => [
                'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
            ],
        ]);

        foreach ($cellWidthRange as $column) {
            $sheet->getColumnDimension($column)->setWidth(30);
        }
    }

    protected function generateRange($start, $end)
    {
        return range($start, $end);
    }
}
