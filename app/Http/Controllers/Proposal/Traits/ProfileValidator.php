<?php

namespace App\Http\Controllers\Proposal\Traits;

use App\Models\PermitLand;
use App\Models\ProposalCapital;
use App\Models\SpecificProduct;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

trait ProfileValidator
{
    public function profileValidator()
    {
        /** @var Profile */
        $profile = profile();
        /** @var ProposalCapital */
        $capital = $profile->capital;
        /** @var PermitLand */
        $permit_land = $profile->permit_land;
        /** @var SpecificProduct */
        $product = SpecificProduct::where('user_id', auth()->user()->id);

        $proposalEmp = $profile->proposal_employees()->foreign()->sum('PermittedList');
        $appointedLabour = $profile->appointed_labour_openings()->count();

        $local_capital = $capital->cashLocal + $capital->loanLocal;
        $local_capital_usd = $capital->localEquityUSD + $capital->localLoanUSD;
        $foreign_capital = $capital->cashForeign + $capital->loanForeign;

        $total_capital_in_mmk = $capital->LocalCapitalAmount + $capital->ForeignCapitalAmount * $capital->exchange_rate;
        $total_investment_in_mmk = $capital->TotalInvestmentAmount * ($capital->total_currency_id == 1 ? $capital->exchange_rate : 1);

        $attach_required = fn ($tag) => $profile->profile_attaches()->tag($tag)->doesntExist();
        $epsilon = 0.000001;
        return validator(
            [
                'exchange_rate' => $capital->exchange_rate,
                ...$profile->getAttributes()
            ],
            collect([
                'permit_attach',
                'investment_plan_attach',
                'company_extract_attach',
                'company_registration_attach',
                // 'investment_plan_approved_attach',
                'employment_list_attach',
                // 'machinery_list_attach',
                // 'construction_list_attach',
                // 'raw_list_attach',
                // 'production_list_attach',
                // 'service_list_attach',

            ])->mapWithKeys(fn ($v) => [$v => Rule::requiredIf($attach_required($v))])->merge([
                'exchange_rate' => 'required|numeric|gt:0',
                'PermitNo' => 'required',
                'PermitDate' => 'date|required',
                'businessActivity_id' => ['required', 'exists:business_activities,id'],
                'BusinessTypeDes' => 'required',
                'CommercialDate' => [$profile->commercialChecked ? 'required' : 'nullable', 'date'],
                'CommercialDatePre' => [$profile->commercialChecked ? 'nullable' : 'required', 'date'],
                'amend_business_type' => [$profile->is_business_type_amend ? 'required' : 'nullable'],
                'commencement_date_attach' => '',
                'clarification_no_commencement_attach' => Rule::requiredIf(!$profile->commercialChecked && $attach_required('clarification_no_commencement_attach')),
            ])->merge(collect([

                'investment_extension_attach',
                'construction_extension_attach',
                'appointed_employment_list_attach',
                'increased_employment_list_attach',
                // 'amend_machinery_list_attach',
                'updated_machinery_list_attach',
                // 'amend_constrction_list_attach',
                'updated_construction_list_attach',
                // 'amend_raw_list_attach',
                'updated_raw_list_attach',
                'amend_production_list_attach',
                'amend_service_list_attach',

            ])->mapWithKeys(fn ($v) => [$v => Rule::requiredIf($profile->{Str::remove('_attach', $v)} && $attach_required($v))]))->toArray()
        )->after(fn (Validator $v) => $v->errors()
            ->addIf(
                $proposalEmp != $appointedLabour,
                'appointed_labour',
                'Appointed List must be equal to Foregin Technician List'
            )->addIf(
                $capital->LocalCapitalAmount != $local_capital,
                'LocalCapitalAmount',
                'Local Capital Contributed does not match Local Capital Amount'
            )->addIf(
                $capital->localCapitalUSD != $local_capital_usd,
                'localCapitalUSD',
                'Local Capital Contributed USD does not match Local Capital Total Amount'
            )->addIf(
                abs($capital->ForeignCapitalAmount - $foreign_capital) > $epsilon,
                'ForeignCapitalAmount',
                'Foreign Capital Contributed does not match Foreign Capital Amount'
            )->addIf(
                $capital->localtotalUSD != $local_capital_usd,
                'localtotalUSD',
                'Approved Local Total (USD) does not match Local Capital Amount'
            )
            // ->addIf(
            //     $total_investment_in_mmk != $total_capital_in_mmk,
            //     'TotalInvestmentAmount',
            //     'Total Capital Amount does not match Total Investment Amount'
            // )
            ->addIf(
                $capital->totalMMK != $local_capital,
                'totalMMK',
                'Approved Local Total does not match Local Capital Amount'
            )->addIf(
                abs($capital->totalUSD - $foreign_capital) > $epsilon,
                'totalUSD',
                'Approved Foreign Total does not match Foreign Capital Amount'
            )
            // ->addIf(
                // 1 => Wholly Myanmar Citizen Investment
                // $profile->InvestmentType != 1 && ! $profile->proposal_inv_period()->count(),
                // 'investment_period',
                // 'Investment Period is required')
            ->addIf(
                $profile->machines()->where('IsTaxExempted', 1)->sum('ImportAmount') > $profile->machines()->where('IsTaxExempted', 1)->sum('TotalPrice'),
                'imported_exempt_machine_total',
                'Total Imported Exempt Machines Amount must be less than or equal to Total Exempt Machines Amount'
            )->addIf(
                $product->count() == 0,
                'product_count',
                'You need to fill proposal products or services information',
            )->addIf(
                !$permit_land->is_whole_myanmar && empty($permit_land->LandName),
                'LandName',
                'You need to fill land detail information',
            )->addIf(
                !$capital->TotalProposalInvestmentAmount,
                'TotalProposalInvestmentAmount',
                'Total Proposal Investment Amount field is required',
            )
        );
    }
}
