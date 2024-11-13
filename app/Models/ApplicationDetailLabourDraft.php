<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ApplicationDetailLabourDraft extends Model
{
    use HasFactory;

    protected $fillable = ['delegate_att', 'delegate_att_file_size', 'CurrentAppointedLabourLocal', 'CurrentAppointedLabourLocalFileSize', 'user_id', 'LabourName', 'PassportNo', 'phone', 'email', 'nationality_id', 'DateOfBirth', 'gender', 'MaritalStatus', 'CurrentSalary', 'currency_id', 'country_id', 'PassportIssueDate', 'PassportExpireDate', 'ArrivalDate', 'StayExpireDate', 'StayExtensionTime', 'LocalAddress', 'ForeignAddress', 'StartWorkingDate', 'EndWorkingDate', 'position_id', 'workInMyanmar', 'PreviousCompanyName', 'previous_position_id', 'PermitNo', 'PermitDate', 'salary', 'previous_currency_id', 'WorkDuration', 'Graduated', 'MICPermitAttach', 'MICPermitFileSize', 'CompanyResignAttach', 'CompanyResignFileSize', 'PassportCopyAttach', 'PassportCopyFileSize', 'CertificateAttach', 'CertificateFileSize', 'NotryAttach', 'NotryFileSize', 'LabourPhotoAttach', 'LabourPhotoFileSize', 'CompanyAgreementAttach', 'CompanyAgreementFileSize', 'PledgeAllegianceAttach', 'PledgeAllegianceFileSize', 'TaxReturnsAttach', 'TaxReturnsFileSize', 'LastQuarterlyReportAttach', 'LastQuarterlyReportFileSize', 'CompanyExtractAttach', 'CompanyExtractFileSize', 'listEmploymentAtt', 'listEmployFilesize', 'appointedListAtt', 'appointedListFilesize', 'cvFormAtt', 'cvFormFilesize', 'position_detail', 'working_year', 'working_month', 'visa_type', 'stay_duration', 'entry', 'receipt', 'receiptFileSize', 'form_12a', 'form12aFileSize'];

    public function nationality()
    {
        return $this->belongsTo(Nationality::class);
    }

    public function position()
    {
        return $this->belongsTo(Position::class);
    }

    public function country()
    {
        return $this->belongsTo(Country::class);
    }

    public function education_drafts()
    {
        return $this->hasMany(EducationDraft::class, 'labourDetailDraft_id', 'id');
    }

    public function other_attachment_drafts()
    {
        return $this->hasMany(LabourOtherAttachmentDraft::class, 'labourDraft_id', 'id');
    }
}
