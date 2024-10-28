<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class FilingHistoryExport implements FromView,WithStyles
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public $startDate;
    public $endDate;
    public $status;

    public function __construct($startDate, $endDate, $status)
    {
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        $this->status = $status;
    }

    public function view(): View
    {
        $section = collect(Auth::user()->sections);
        $startDate = $this->startDate;
        $endDate = $this->endDate;
        $status = $this->status;

        $heads = DB::table('application_heads')
        ->join('profiles', 'application_heads.profile_id', '=', 'profiles.id')
        ->join('application_types', 'application_heads.applicationType_id', '=', 'application_types.id')
        ->join('sections', 'application_types.section_id', '=', 'sections.id')
        ->join('status', 'application_heads.status_id', '=', 'status.id')
        ->leftjoin('admins as a1', 'application_heads.caseOfficer_id', '=', 'a1.id')
        ->leftjoin('admins as a2', 'application_heads.caseAssignOfficer_id', '=', 'a2.id')
        ->select('application_heads.*', 'profiles.CompanyName', 'sections.SectionName', 'status.name', 'a1.UserName as caseofficer', 'a2.UserName as caseAssignOfficer')
        ->whereNotNull('application_heads.status_id')
        // ->where('application_heads.permitType_id', Auth::user()->permitType_id);
        ->when(auth()->user()->permitType_id != 1 && auth()->user()->permitType_id != 2, function($q){
            return $q->where('application_heads.permitType_id', auth()->user()->permitType_id);
        })
        ->when(auth()->user()->permitType_id == 1 || auth()->user()->permitType_id == 2, function($q){
            return $q->whereIn('application_heads.permitType_id', [1, 2]);
        })
        ->when($status != 'all' && $status != null, function($q) use($status){
            return $q->where('application_heads.status_id', $status);
        })
        ->when($startDate, function($q) use($startDate){
            $q->where('FirstApplyDate', '>=', $startDate);
        })
        ->when($endDate, function($q) use($endDate){
            $q->where('FirstApplyDate', '<=', $endDate);
        });

        // AD, DD, SO, DSO with section
        if (! Auth::user()->sections->isEmpty()) {
            $heads->whereIn('application_heads.section_id', $section->pluck('id')->all());
        }

        $application_heads = $heads->orderBy('created_at', 'desc')
            ->get();

        return view('admin.reports.filingHistoryReport',[
            'application_heads' => $application_heads,
        ]);
    }
    public function styles(Worksheet $sheet)
    {
        $alignmentStyle = ['alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER]];
        $cellStyleLetter = 'A1:B1';
        $cellWidthRange = $this->generateRange('A', 'F');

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
