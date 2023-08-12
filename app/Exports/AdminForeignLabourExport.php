<?php

namespace App\Exports;

use App\Models\ProposalEmployee;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class AdminForeignLabourExport implements FromCollection, WithHeadings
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
                    'ID' => $i++,
                    'Company Name' => $filtercompany->companyname,
                    'Labour Name' => $filtercompany->labourname,
                    'Country Name' => $filtercompany->CountryName,
                    'Gender' => $filtercompany->gender == 0 ? 'ကျား' : 'မ' ,
                    'Passport Number' => $filtercompany->PassportNo,
                    'Position Name' => $filtercompany->PositionName,
                    'Working Duration' => $workPeriod,
                    'Education' => $education_bg,
                    'Passport Expire Date' => $filtercompany->PassportExpireDate.' အထိ',
                    'Stay Expire Date' => $filtercompany->StayExpireDate.' အထိ',
                    'Arrival Date' => $filtercompany->ArrivalDate,
                    'First Apply Date' => $filtercompany->FirstApplyDate,
                    'Proposal Appointed Local Labours' => $proposal_local_labours[$filtercompany->profile_id],
                    'Proposal Appointed Foreign Labours' => $proposal_foreign_labours[$filtercompany->profile_id],
                    'Actual Appointed Local Labours' => $actual_local_labours[$filtercompany->profile_id],
                    'Actual Appointed Forieng Labours' => $actual_foreign_labours[$filtercompany->profile_id],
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
                    'ID' => $i++,
                    'Company Name' => $company->companyname,
                    'Labour Name' => $company->labourname,
                    'Country Name' => $company->CountryName,
                    'Gender' => $company->gender == 0 ? 'ကျား' : 'မ' ,
                    'Passport Number' => $company->PassportNo,
                    'Position Name' => $company->PositionName,
                    'Working Duration' => $workPeriod,
                    'Education' => $education_bg,
                    'Passport Expire Date' => $company->PassportExpireDate.' အထိ',
                    'Stay Expire Date' => $company->StayExpireDate.' အထိ',
                    'Arrival Date' => $company->ArrivalDate,
                    'First Apply Date' => $company->FirstApplyDate,
                    'Proposal Appointed Local Labours' => $proposal_local_labours[$company->profile_id],
                    'Proposal Appointed Foreign Labours' => $proposal_foreign_labours[$company->profile_id],
                    'Actual Appointed Local Labours' => $actual_local_labours[$company->profile_id],
                    'Actual Appointed Forieng Labours' => $actual_foreign_labours[$company->profile_id],
                ]);
            }
        }
        return $customizeData;
    }
    public function headings(): array
    {
        return [
            'ID',
            'Company Name',
            'Labour Name',
            'Country Name',
            'Gender',
            'Passport Number',
            'Position Name',
            'Working Duration',
            'Education',
            'Passport Expire Date',
            'Stay Expire Date',
            'Arrival Date',
            'First Apply Date',
            'Proposal Appointed Local Labours',
            'Proposal Appointed Foreign Labours',
            'Actual Appointed Local Labours',
            'Actual Appointed Forieng Labours',
        ];
    }
}
