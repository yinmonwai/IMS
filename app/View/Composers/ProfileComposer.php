<?php

namespace App\View\Composers;

use App\Models\AppDetailReinvestmentAmount;
use App\Models\BusinessActivity;
use App\Models\BusinessSystem;
use App\Models\BusinessTypeBySector;
use App\Models\CompanyStatus;
use App\Models\CompanyType;
use App\Models\Country;
use App\Models\CreditorRelation;
use App\Models\Currency;
use App\Models\District;
use App\Models\ExportType;
use App\Models\FormOfInvestment;
use App\Models\HsCode;
use App\Models\LandType;
use App\Models\LoanType;
use App\Models\MachineType;
use App\Models\Nationality;
use App\Models\OwnerType;
use App\Models\PermitEndorsementType;
use App\Models\Position;
use App\Models\ProfileAttachDescription;
use App\Models\ProfitTransfer;
use App\Models\Region;
use App\Models\TermRange;
use App\Models\Township;
use App\Models\WorkPermitDuration;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ProfileComposer
{
    public function compose(View $view): void
    {
        $user = user();
        /** @var Profile */
        $profile = $user->profile()->firstOrCreate([], ['status' => 0]);
        $profile->capital()->firstOrCreate(['user_id' => $user->id], [
            'local_currency_id' => 2, // MMK
            'foreign_currency_id' => 1, // USD
        ]);
        $profile->permit_land()->firstOrCreate(['user_id' => $user->id]);
        $profile->proposal_plans()->firstOrCreate(['user_id' => $user->id]);

        view()->share([
            'profile' => $profile,
            'files' => ProfileAttachDescription::whereNotIn('tag_name', [
                'amend_machinery_list_attach',
                'amend_constrction_list_attach',
                'amend_raw_list_attach',
            ])->get()->keyBy('tag_name'),
            'attach' => [$profile, 'attach'],
            'attaches' => [$profile, 'attaches'],
        ]);

        $view->with([
            'user' => $user,
            'profile' => $profile,

            'nationality' => Nationality::orderBy('NationalityName', 'asc')->get(),
            'countries' => Country::orderBy('CountryName', 'asc')->get(),
            'position' => Position::all(),
            'work_permit_durations' => WorkPermitDuration::all(),

            'region' => Region::all(),
            'district' => District::all(),
            'township' => Township::all(),

            'currencies' => Currency::all(),
            'foreignCurrency' => Currency::find(1),
            'localCurrency' => Currency::find(2),
            'creditorRelations' => CreditorRelation::all(),
            'termranges' => TermRange::all(),
            'reinvest' => AppDetailReinvestmentAmount::where('user_id', $user->id)->where('applicationHead_id', null)->count(),
            'transfer' => ProfitTransfer::where('user_id', $user->id)->count(),
            'loanType' => LoanType::all(),

            'businessSystems' => BusinessSystem::whereNull('profile_id')->get(),
            'formOfInvest' => FormOfInvestment::all(),
            'permitType' => PermitEndorsementType::all(),
            'ownerTypes' => OwnerType::all(),

            'companyType' => CompanyType::all(),
            'companyStatus' => CompanyStatus::all(),
            'ISICBtype' => BusinessTypeBySector::all(),
            'businessType' => BusinessActivity::all(),

            'investDiv' => DB::table('profiles')
                ->join('business_activities', 'business_activities.id', '=', 'profiles.businessActivity_id')
                ->join('investment_divisions', 'investment_divisions.id', '=', 'business_activities.investDiv_id')
                ->select('investment_divisions.name')
                ->where('user_id', '=', $user->id)
                ->first(),

            'landType' => LandType::all(),
            'hsCode' => HsCode::all(),
            'machine_types' => MachineType::all(),
            'export_types' => ExportType::all(),
            'more_attaches' => $profile->profile_additional_attaches()->get()->groupBy('group'),
        ]);
    }
}
