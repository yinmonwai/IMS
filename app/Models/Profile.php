<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $hasDuplicatedConstruction
 * @property bool $phaseMissing
 */
class Profile extends Model
{
    use HasFactory;

    // protected $fillable=['user_id', 'CompanyName','PermitNo','PermitDate','CompanyRegistrationNo','CompanyRegistrationDate','CommercialDate', 'businessActivity_id', 'InvestmentType','ForeignAddress','LocalAddress','parentCompany_id','governmentOrg_id'
    //                     ,'ParentCompanyName','parentAddress','parentEstablishCountry','parentContactName','parentPhone','parentEmail',
    //                     'InvestorName','InvestorNationality_id','InvestorPassport','govShareAmt','NRC','formOfInvestment'
    //                     ,'ParentOrganizationType','ParentRegistrationNo','ParentGovName',
    //                     'companyType_id','companyStatus_id','ForeginCompany','SmallCompany',
    //                     'OfficeAddress','CompanyLogo','CompanyLogoFileSize','investorType','local_sale_ratio','foreign_sale_ratio', 'BusinessTypeDes', 'BusinessSystem', 'phoneNo','emailAddress','status','remark','approved_by','ApproveDate'];

    protected $guarded = [];
    protected $appends = ['hasDuplicatedConstruction', 'phaseMissing'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function businessActivity()
    {
        return $this->belongsTo(BusinessActivity::class, 'businessActivity_id', 'id');
    }

    public function businessSector()
    {
        return $this->hasOne(BusinessSector::class, 'id', 'business_sector_id');
    }

    public function business_system()
    {
        return $this->belongsTo(BusinessSystem::class);
    }

    public function other_business_system()
    {
        return $this->hasOne(BusinessSystem::class);
    }

    public function proposal_plans()
    {
        return $this->hasOne(ProposalEmploymentPlan::class, 'profile_id', 'id');
    }

    public function nationality()
    {
        return $this->belongsTo(Nationality::class, 'InvestorNationality_id', 'id');
    }

    public function establishCountry()
    {
        return $this->belongsTo(Country::class, 'parentEstablishCountry', 'id');
    }

    public function lands()
    {
        return $this->hasMany(ProposalLand::class, 'profile_id', 'id');
    }

    public function capital()
    {
        return $this->hasOne(ProposalCapital::class, 'profile_id', 'id');
    }

    public function share_holder()
    {
        return $this->hasMany(Shareholder::class, 'profile_id', 'id');
    }

    public function quarterly_report()
    {
        return $this->hasMany(QuarterlyPeriodReport::class, 'profile_id', 'id');
    }

    public function construction_period()
    {
        return $this->hasMany(ConstructionPeriodInformation::class, 'profile_id', 'id');
    }

    public function permit_land()
    {
        return $this->hasOne(PermitLand::class, 'profile_id', 'id');
    }

    public function other_capital()
    {
        return $this->hasMany(OtherProposalCapital::class, 'profile_id', 'id');
    }

    public function investment_type()
    {
        return $this->belongsTo(FormOfInvestment::class, 'InvestmentType', 'id');
    }

    public function profile_remark()
    {
        return $this->hasMany(ProfileRemark::class, 'profile_id', 'id');
    }

    public function profile_remark_history()
    {
        return $this->hasMany(ProfileRemarkHistory::class, 'profile_id', 'id');
    }

    public function profile_condition_remark()
    {
        return $this->hasMany(ProfileConditionRemark::class, 'profile_id', 'id');
    }

    public function capital_brought()
    {
        return $this->hasMany(ForeignCapitalBroughtInfo::class, 'profile_id', 'id');
    }

    public function loan()
    {
        return $this->hasMany(LoanInformation::class, 'profile_id', 'id');
    }

    public function proposal_inv_period()
    {
        return $this->hasMany(ProposalInvPeriod::class, 'profile_id', 'id');
    }

    public function attach($tag)
    {
        return $this->attaches($tag)->first();
    }

    public function attaches($tag)
    {
        return $this->profile_attaches()->tag($tag)->get();
    }

    public function profile_attaches()
    {
        return $this->hasMany(ProfileAttatchment::class, 'profile_id', 'id');
    }

    public function profile_additional_attaches()
    {
        return $this->hasMany(ProfileAdditionalAttachment::class, 'profile_id', 'id');
    }

    public function product_countries()
    {
        return $this->belongsToMany(Country::class, ExportCountry::class, 'profile_id', 'country_id')->wherePivot('type', 'product');
    }

    public function service_countries()
    {
        return $this->belongsToMany(Country::class, ExportCountry::class, 'profile_id', 'country_id')->wherePivot('type', 'service');
    }

    public function proposal_employees()
    {
        return $this->hasMany(ProposalEmployee::class);
    }

    public function proposal_labour_inc() {
        return $this->hasMany(LabourIncreaseOpening::class);
    }

    public function appointed_labour_openings()
    {
        return $this->hasMany(AppointedLabourOpening::class);
    }

    public function product_export_type()
    {
        return $this->belongsTo(ExportType::class);
    }

    public function service_export_type()
    {
        return $this->belongsTo(ExportType::class);
    }

    public function machines()
    {
        return $this->hasMany(ApprovedProposalMachine::class);
    }

    public function raw()
    {
        return $this->hasMany(ApprovedProposalRaw::class);
    }

    public function getFreezedAttribute()
    {
        return auth('admin')->check() || $this->status === 2;
    }

    public function remarked(Admin $admin)
    {
        return (bool) $this->profile_remark()->where('submitted_by', $admin->id)->count();
    }

    public function approvable()
    {
        return $this->profile_remark()->where('submitted_section_id', 1)->exists()
        || $this->profile_remark()->count() > 0;
        // || $this->profile_remark()->count() === 4; original condition
    }

    public function getHasDuplicatedConstructionAttribute() {
        return $this->construction_period()->groupBy('phase', 'ApplyTimes')->havingRaw('COUNT(*) > 1')->selectRaw('null')->count();
    }

    public function getPhaseMissingAttribute() {
        return $this->is_phase_construction && $this->construction_period()->whereNull('phase')->exists();
    }

    public function assign_admin(){
        return $this->belongsTo(Admin::class, 'assign_id', 'id');
    }

    public function assignby_admin(){
        return $this->belongsTo(Admin::class, 'assignby_id', 'id');
    }

    public function income_tax_free_period(){
        return $this->belongsTo(IncomeTaxFreePeriod::class);
    }
}
