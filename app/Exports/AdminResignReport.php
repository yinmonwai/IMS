<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class AdminResignReport implements FromCollection,WithHeadings,WithStyles
{
    /**
    * @return \Illuminate\Support\Collection
    */
    protected $resings;
    public function __construct($resings)
    {
        $this->resings = $resings;
    }
    public function headings(): array
    {
        return [
            'စဥ်',
            'ကုမ္ပဏီအမည်',
            'ခွင့်ပြုမိန့်/အတည်ပြုမိန့် အမှတ် နှင့်ရက်စွဲ',
            'အမည်',
            'နိုင်ငံသား',
            'နိုင်ငံကူး လက်မှတ်အမှတ်',
            'ရာထူး','ခန့်ထားသည့် ကာလ',
            'ကော်မရှင်ခွင့်ပြုစာ အမှတ်နှင့် ရက်စွဲ',
            'နေထိုင်ခွင့်သက်တမ်း တိုးမြှင့်ခဲ့သည့် အကြိမ်အရေအတွက်',
            'နေထိုင်ခွင့်သက်တမ်း ကုန်ဆုံးမည့်နေ့ရက်',
            'နှုတ်ထွက်ခွင့်ပြုသည့်ရက်စွဲ',
            'ပြည်ပသို့ ထွက်ခွာသည့်နေ့'
        ];
    }
    public function collection()
    {
        $report = new Collection();
        foreach($this->resings as $index => $data){
            $workingPeriod = '';
            if($data->working_year){
                $workingPeriod .= $data->working_year.'နှစ်';
            }
            if($data->working_month){
                $workingPeriod .= $data->working_month.'လ';
            }
            $report->push([
                ++$index,
                $data->CompanyName,
                $data->PermitNo.'/'.$data->PermitDate,
                $data->LabourName,
                $data->NationalityName,
                $data->PassportNo,
                $data->PositionName,
                $workingPeriod,
                $data->approvedLetterNo.'/'.$data->approvedDate,
                $data->StayExtensionTime ? $data->StayExtensionTime : 'မရှိ',
                $data->stayExpireDate,
                $data->CompanyResignDate,
                $data->departure_date
            ]);
        }
        return $report;
    }
    public function styles(Worksheet $sheet)
    {
        // Apply styling to the header row
        $sheet->getStyle('A1:M1')->applyFromArray([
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
        foreach (range('B', 'M') as $column) {
            $sheet->getColumnDimension($column)->setWidth(30);
        }

        // Apply styling to specific cells in the body
        $columnsToCenter = ['A','C','F','H','I','J','K','L','M'];
        $alignmentStyle = ['alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER]];

        foreach ($columnsToCenter as $column) {
            $sheet->getStyle($column . '2:' . $column . $sheet->getHighestRow())->applyFromArray($alignmentStyle);
        }
    }
}
