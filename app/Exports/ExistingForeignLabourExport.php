<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ExistingForeignLabourExport implements FromView,WithStyles
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public $appointed;
    public $headAppointed;

    public function __construct($appointedEmployee, $BO16_approved_labours){
        $this->appointed = $appointedEmployee;
        $this->headAppointed = $BO16_approved_labours;
    }

    public function view(): View
    {
        return view('admin.reports.existing_foreign_labour_report',[
            'appointed' => $this->appointed,
            'headAppointed' => $this->headAppointed,
            'i' => 1,
        ]);
    }

    public function styles(Worksheet $sheet)
    {
        $alignmentStyle = ['alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER]];
        $cellStyleLetter = 'A1:B1';
        $cellWidthRange = $this->generateRange('A', 'F');

        $cellStyleLetter = 'A1:U1';
        $cellWidthRange = $this->generateRange('A', 'U');
        foreach (['A','C','F','H','I','K','L','N','O','P','Q','R','S','T','U'] as $column) {
            $sheet->getStyle($column . '2:' . $column . $sheet->getHighestRow())->applyFromArray($alignmentStyle);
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

      /**
     * Generate a range of columns from start to end.
     *
     * @param string $start
     * @param string $end
     * @return array
     */
    protected function generateRange($start, $end)
    {
        $range = [];
        $startChar = $start;
        $endChar = $end;

        for ($char = $startChar; $char <= $endChar; $char++) {
            $range[] = $char;
        }

        return $range;
    }

}
