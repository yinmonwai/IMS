<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class AdminResignReport implements FromCollection,WithHeadings
{
    /**
    * @return \Illuminate\Support\Collection
    */
    protected $resings;
    public function __construct($resings)
    {
        $this->resings = $resings;
        // dd($this->resings);
    }
    public function collection()
    {
        $report = new Collection();

        foreach($this->resings as $index => $data){
            $report->push([
                'No' => ++$index,
                'Company Name' => $data->CompanyName,
                'Labour Name' => $data->LabourName,
                'Passport Number' => $data->PassportNo,
                'Email' =>$data->email,
                'Company Resign Date' => $data->CompanyResignDate,
                'System Resign Date' => $data->SystemResignDate
            ]);
        }
        return $report;
    }
    public function headings(): array
    {
        return [
            'No',
            'Company Name',
            'Labour Name',
            'Passport Number',
            'Email',
            'Company Resign Date',
            'System Resign Date'
        ];
    }
}
