<?php

namespace App\Exports;

use App\Models\ProposalEmployee;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class AdminForeignLabourExport implements FromCollection, WithHeadings,WithStyles
{
    /**
    * @return \Illuminate\Support\Collection
    */
    protected $filterCompanies;

    public function __construct($companies)
    {
        $this->filterCompanies = $companies;
    }

    public function collection()
    {
        $i = 1;
        $companies = DB::table('application_detail_labours')
            ->join('application_heads', 'application_heads.id', 'application_detail_labours.applicationHead_id')
            ->join('profiles', 'application_heads.profile_id', 'profiles.id')
            ->join('countries', 'countries.id', 'country_id')
            ->join('positions', 'positions.id', 'position_id')
            ->join('education', 'labourDetail_id', 'application_detail_labours.id')
            ->join('education_backgrounds', 'education.education_background_id', 'education_backgrounds.id')
            ->select(
                'application_detail_labours.id',
                'profiles.companyname',
                'labourname',
                'countries.CountryName',
                'gender',
                'PassportNo',
                'positions.PositionName',
                'application_detail_labours.working_year',
                'application_detail_labours.working_month',
                'education_backgrounds.edubackground',
                'education.degreeName',
                'education.major',
                'education.certificateNo',
                'education.InstitutionName',
                'PassportExpireDate',
                'StayExpireDate',
                'ArrivalDate',
                'application_heads.FirstApplyDate',
                'profiles.id AS profile_id',
            )
            ->get();
        $proposal_local_labours = [];
        $proposal_foreign_labours = [];
        $actual_local_labours = [];
        $actual_foreign_labours = [];
        $customizeData = new Collection();
        if($this->filterCompanies){
            foreach ($this->filterCompanies as $filtercompany) {
                $workPeriod = '';
                if ($filtercompany->working_year) {
                    $workPeriod .= $filtercompany->working_year . ' နှစ်';
                }
                if ($filtercompany->working_month) {
                    $workPeriod .= $workPeriod ? ' ' . $filtercompany->working_month . ' လ' : $filtercompany->working_month . ' လ';
                }
                $proposal_local_labours[$filtercompany->profile_id] = ProposalEmployee::where('labourType_id', 2)
                ->where('profile_id', $filtercompany->profile_id)
                ->sum('quantity');

                $proposal_foreign_labours[$filtercompany->profile_id] = ProposalEmployee::where('labourType_id', 1)
                    ->where('profile_id', $filtercompany->profile_id)
                    ->sum('quantity');
                $actual_local_labours[$filtercompany->profile_id] = ProposalEmployee::where('labourType_id', 2)
                    ->where('profile_id', $filtercompany->profile_id)
                    ->sum('PermittedList');

                $actual_foreign_labours[$filtercompany->profile_id] = ProposalEmployee::where('labourType_id', 1)
                    ->where('profile_id', $filtercompany->profile_id)
                    ->sum('PermittedList');
                $education = $filtercompany->edubackground.', '.$filtercompany->degreeName.', '. $filtercompany->major.', '.$filtercompany->certificateNo.', '.$filtercompany->InstitutionName.'|';
                $education_bg = rtrim($education, '|');
                $customizeData->push([
                    $i++,
                    $filtercompany->companyname,
                    $filtercompany->labourname,
                    $filtercompany->CountryName,
                    $filtercompany->gender == 0 ? 'ကျား' : 'မ' ,
                    $filtercompany->PassportNo,
                    $filtercompany->PositionName,
                    $workPeriod,
                    $education_bg,
                    $filtercompany->PassportExpireDate.' အထိ',
                    $filtercompany->StayExpireDate.' အထိ',
                    $filtercompany->ArrivalDate,
                    $filtercompany->FirstApplyDate,
                    $proposal_local_labours[$filtercompany->profile_id],
                    $proposal_foreign_labours[$filtercompany->profile_id],
                    $actual_local_labours[$filtercompany->profile_id],
                    $actual_foreign_labours[$filtercompany->profile_id],
                ]);
            }
        } else {
            foreach ($companies as $company) {
                $workPeriod = '';
                if ($company->working_year) {
                    $workPeriod .= $company->working_year . ' နှစ်';
                }
                if ($company->working_month) {
                    $workPeriod .= $workPeriod ? ' ' . $company->working_month . ' လ' : $company->working_month . ' လ';
                }
                $proposal_local_labours[$company->profile_id] = ProposalEmployee::where('labourType_id', 2)
                ->where('profile_id', $company->profile_id)
                ->sum('quantity');

                $proposal_foreign_labours[$company->profile_id] = ProposalEmployee::where('labourType_id', 1)
                    ->where('profile_id', $company->profile_id)
                    ->sum('quantity');
                $actual_local_labours[$company->profile_id] = ProposalEmployee::where('labourType_id', 2)
                    ->where('profile_id', $company->profile_id)
                    ->sum('PermittedList');

                $actual_foreign_labours[$company->profile_id] = ProposalEmployee::where('labourType_id', 1)
                    ->where('profile_id', $company->profile_id)
                    ->sum('PermittedList');
                $education = $company->edubackground.', '.$company->degreeName.', '. $company->major.', '.$company->certificateNo.', '.$company->InstitutionName.'|';
                $education_bg = rtrim($education, '|');
                $customizeData->push([
                    $i++,
                    $company->companyname,
                    $company->labourname,
                    $company->CountryName,
                    $company->gender == 0 ? 'ကျား' : 'မ' ,
                    $company->PassportNo,
                    $company->PositionName,
                    $workPeriod,
                    $education_bg,
                    $company->PassportExpireDate.' အထိ',
                    $company->StayExpireDate.' အထိ',
                    $company->ArrivalDate,
                    $company->FirstApplyDate,
                    $proposal_local_labours[$company->profile_id],
                    $proposal_foreign_labours[$company->profile_id],
                    $actual_local_labours[$company->profile_id],
                    $actual_foreign_labours[$company->profile_id],
                ]);
            }
        }
        return $customizeData;
    }
    public function headings(): array
    {
        return [
            'စဥ်',
            'ကုမ္ပဏီအမည်',
            'အလုပ်သမားအမည်',
            'နိုင်ငံ',
            'လိင်',
            'ပတ်စ်ပို့ နံပါတ်',
            'ရာထူး',
            'အလုပ်လုပ်ကိုင်သည့်ကာလ',
            'ပညာအရည်အချင်း',
            'ပတ်စ်ပို့ ကုန်ဆုံးရက်',
            'နေထိုင့်ခွင့် ကုန်ဆုံးရက်',
            'မြန်မာနိုင်ငံသို့ရောက်ရှိသည့်နေ့',
            'ပထမအကြိမ် လျှောက်သည့်ရက်စွဲ',
            'အဆိုပြုချက်ပါ ပြည်တွင်းအလုပ်သမား',
            'အဆိုပြုချက်ပါ နိုင်ငံခြားသားအလုပ်သမား',
            'လက်ရှိ ပြည်တွင်းအလုပ်သမား',
            'လက်ရှိ နိုင်ငံခြားသားအလုပ်သမား',
        ];
    }
    public function styles(Worksheet $sheet)
    {
        // Apply styling to the header row
        $sheet->getStyle('A1:Q1')->applyFromArray([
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
        foreach (range('B', 'Q') as $column) {
            $sheet->getColumnDimension($column)->setWidth(30);
        }
        // Apply styling to specific cells in the body

        $columnsToCenter = ['A', 'E', 'F', 'H', 'J', 'K', 'L', 'N', 'O', 'P', 'Q'];

        $alignmentStyle = ['alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER]];

        foreach ($columnsToCenter as $column) {
            $sheet->getStyle($column . '2:' . $column . $sheet->getHighestRow())->applyFromArray($alignmentStyle);
        }
    }
}
