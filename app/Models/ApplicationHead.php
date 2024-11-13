<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ApplicationHead extends Model
{
    const PAYMENT_REQUIRED = 11;
    const PAYMENT_COMPLETED = 1;
    use HasFactory;

    protected $fillable = ['applicationType_id', 'sendback_attachments', 'section_id', 'user_id', 'profile_id', 'status_id', 'Year', 'reRegisterStatus', 'InvestorApplyTimes', 'ReferenceID', 'CompanyName', 'PermitNo', 'PermitDate', 'CompanyRegistrationNo', 'CommercialDate', 'InvestmentType',  'LocalAddress', 'businessActivity_id', 'subject', 'FirstApplyDate', 'FinalApplyDate', 'ApprovedDate', 'approveLetter_id', 'ApprovedLetterNo', 'stayExtension_id', 'AnnualRawStartDate', 'AnnualRawEndDate', 'RejectDate', 'RejectComment', 'reason', 'meetingDate', 'meetingTimes', 'rejectAdmin_id', 'rejectRank_id', 'SendBackDate', 'SendBackComment', 'sendbackAdmin_id', 'sendbackRank_id', 'requestAdmin_id', 'requestAdminRank_id', 'caseAssignOfficer_id', 'caseAssignOfficerRank_id', 'caseOfficer_id', 'caseOfficerRank_id', 'assign_mgs', 'approvedAdmin_id', 'approvedAdminRank_id', 'paymentRemark', 'AmendApproveDate', 'AmmendType', 'IsIncreaseInv', 'permitType_id', 'inc_local_approved', 'appointed_local_approved', 'inc_foreign_approved', 'appointed_foreign_approved', 'reply_letter_copy_desc'];

    public function application_detail_labours()
    {
        return $this->hasMany(ApplicationDetailLabour::class, 'applicationHead_id', 'id');
    }

    public function app_detail_labour_increases()
    {
        return $this->hasMany(ApplicationDetailLabourIncrease::class, 'applicationHead_id', 'id');
    }

    public function increase_attachment()
    {
        return $this->hasOne(LabourIncreaseAttachment::class, 'applicationHead_id', 'id');
    }

    public function attachments()
    {
        return $this->hasMany(Attachment::class, 'applicationHead_id', 'id');
    }

    public function approved_proposal_machines()
    {
        return $this->hasMany(ApprovedProposalMachine::class, 'applicationHead_id', 'id');
    }

    public function profile()
    {
        return $this->belongsTo(Profile::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function approve_letter_no()
    {
        return $this->belongsTo(ApproveLetterNo::class);
    }

    public function application_type()
    {
        return $this->belongsTo(ApplicationType::class, 'applicationType_id', 'id');
    }

    public function business_activity()
    {
        return $this->belongsTo(BusinessActivity::class, 'businessActivity_id', 'id');
    }

    public function stay_extension()
    {
        return $this->belongsTo(StayExtension::class, 'stayExtension_id', 'id');
    }

    public function formOfInvest_amendment()
    {
        return $this->hasOne(InvestmentFormAmendment::class, 'applicationHead_id', 'id');
    }

    public function formOfInvest_amendment_history()
    {
        return $this->hasOne(InvestmentFormAmendmentHistory::class, 'applicationHead_id', 'id');
    }

    public function investor_amendment_history()
    {
        return $this->hasOne(InvestorAmendmentHistory::class, 'applicationHead_id', 'id');
    }

    public function company_amendment_history()
    {
        return $this->hasOne(CompanyAmendmentHistory::class, 'applicationHead_id', 'id');
    }

    public function parent_amendment_history()
    {
        return $this->hasOne(ParentCompanyAmendmentHistory::class, 'applicationHead_id', 'id');
    }

    public function construction_extend_history()
    {
        return $this->hasMany(ConstructionPeriodExtendHistory::class, 'applicationHead_id', 'id');
    }

    public function reject_admin()
    {
        return $this->belongsTo(Admin::class, 'rejectAdmin_id', 'id');
    }

    public function investment_type()
    {
        return $this->belongsTo(FormOfInvestment::class, 'InvestmentType', 'id');
    }

    public function permit_land()
    {
        return $this->belongsTo(PermitLand::class, 'user_id', 'user_id');
    }

    //labour increase now
    public function scopeLabourincrease($query, $headId, $labourType_id)
    {
        return $query->join('application_detail_labour_increases as appIncrese', 'application_heads.id', '=', 'appIncrese.applicationHead_id')
            ->where('application_heads.id', $headId)
            ->groupBy('appIncrese.labourType_id')
            ->where('appIncrese.labourType_id', $labourType_id)
            ->sum('appIncrese.quantity');
    }

    //previous labour increase
    public function scopePreviouslabourincrease($query, $headId, $user_id, $labourType_id)
    {
        return $query->join('application_detail_labour_increases as appIncrese', 'application_heads.id', '=', 'appIncrese.applicationHead_id')
            ->where('application_heads.id', '<', $headId)
            ->where('application_heads.user_id', $user_id)
            ->where('appIncrese.labourType_id', $labourType_id)
            ->where('application_heads.status_id', 9)
            ->groupBy('appIncrese.labourType_id')
            ->sum('appIncrese.quantity');
    }

    //individual local and foreign labour
    public function scopeIndividualLabour($query, $headId, $labourType_id)
    {
        return $query->join('application_detail_labour_increases as ai', 'ai.applicationHead_id', 'application_heads.id')
            ->join('positions as p', 'p.id', 'ai.position_id')
            ->join('labour_types as lt', 'lt.id', 'ai.labourType_id')
            ->select('ai.*', 'p.PositionName', 'lt.name')
            ->where('ai.applicationHead_id', $headId)
            ->where('labourType_id', $labourType_id)
            ->get();
    }
}
