<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class AdminForeignLabourExport implements FromView,WithStyles
{
    /**
    * @return \Illuminate\Support\Collection
    */
    protected $filterCompanies;
    public $year;
    public $month;
    public $report_no;
    public $data;
    public $headers;

    public function __construct($year,$month,$report_no,$data,$headers)
    {
        $this->report_no = $report_no;
        $this->year = $year;
        $this->month = $month;
        $this->data = $data;
        $this->headers = $headers;
    }

    public function view(): View
    {
        return view('admin.reports.general-excel-report',[
            'year' => $this->year,
            'month' => $this->month,
            'report_no' => $this->report_no,
            'data' => $this->data,
            'headers' => $this->headers
        ]);
    }
    public function styles(Worksheet $sheet)
    {
        $alignmentStyle = ['alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER]];
        $cellStyleLetter = 'A1:B1';
        $cellWidthRange = range('A2', 'F2');

        if($this->report_no == 0){
            $cellStyleLetter = 'A1:U1';
            $cellWidthRange = range('A2', 'U2');
            foreach (['A','C','F','H','I','K','L','N','O','P','Q','R','S','T','U'] as $column) {
                $sheet->getStyle($column . '2:' . $column . $sheet->getHighestRow())->applyFromArray($alignmentStyle);
            }
        }
        if($this->report_no == 1){
            $cellStyleLetter = 'A1:F3';
            $cellWidthRange = range('B2', 'F2');
            foreach (['A','B','C','D','E','F'] as $column) {
                $sheet->getStyle($column . '4:' . $column . $sheet->getHighestRow())->applyFromArray($alignmentStyle);
            }
        }
        if($this->report_no == 2 || $this->report_no == 3){
            $cellStyleLetter = 'A1:D2';
            foreach (['A','B','C','D'] as $column) {
                $sheet->getStyle($column . '3:' . $column . $sheet->getHighestRow())->applyFromArray($alignmentStyle);
            }
            if($this->report_no == 2){
                $cellWidthRange = range('A2', 'D2');
                $sheet->getColumnDimension('A')->setWidth(10);
            }
            if($this->report_no == 3){
                $cellWidthRange = range('B2', 'D2');
            }
        }

        $sheet->getStyle($cellStyleLetter)->applyFromArray([
            'font' => [
                'bold' => true,
            ],
            'alignment' => [
                'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
            ],
        ]);

        foreach ($cellWidthRange as $column) {
            $sheet->getColumnDimension($column)->setWidth(30);
        }
    }
}
