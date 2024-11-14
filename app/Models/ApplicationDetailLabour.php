<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ApplicationDetailLabour extends Model
{
    use HasFactory;

    protected $fillable = ['Passport', 'PassportFileSize', 'applicationHead_id', 'status_id', 'LabourName', 'PassportNo', 'phone', 'email', 'nationality_id', 'DateOfBirth', 'gender', 'MaritalStatus', 'CurrentSalary', 'currency_id', 'country_id', 'PassportIssueDate', 'PassportExpireDate', 'ArrivalDate', 'StayExpireDate', 'StayExtensionTime', 'LocalAddress', 'ForeignAddress', 'StartWorkingDate', 'EndWorkingDate', 'position_id', 'workInMyanmar', 'PreviousCompanyName', 'previous_position_id', 'PermitNo', 'PermitDate', 'salary', 'previous_currency_id', 'WorkDuration', 'Graduated', 'ResignStatus', 'CompanyResignDate', 'SystemResignDate', 'MICPermitAttach', 'MICPermitFileSize', 'CompanyResignAttach', 'CompanyResignFileSize', 'PassportCopyAttach', 'PassportCopyFileSize', 'CertificateAttach', 'CertificateFileSize', 'NotryAttach', 'NotryFileSize', 'LabourPhotoAttach', 'LabourPhotoFileSize', 'SystemResignFileSize', 'SystemResignAttach', 'MICPermitResign', 'MICResignFileSize', 'CompanyAgreementAttach', 'CompanyAgreementFileSize', 'PledgeAllegianceAttach', 'PledgeAllegianceFileSize', 'TaxReturnsAttach', 'TaxReturnsFileSize', 'LastQuarterlyReportAttach', 'LastQuarterlyReportFileSize', 'CompanyExtractAttach', 'CompanyExtractFileSize', 'position_detail', 'final', 'working_year', 'working_month', 'AirlineTicket', 'AirlineTicketFileSize', 'cvFormAtt', 'cvFormFilesize', 'visa_type', 'stay_duration', 'entry', 'receipt', 'receiptFileSize','departure_date','CurrentAppointedLabourLocal','CurrentAppointedLabourLocalFileSize', 'delegate_att', 'delegate_att_file_size', 'form_12a', 'form12aFileSize'];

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

    public function education()
    {
        return $this->hasMany(Education::class, 'labourDetail_id', 'id');
    }

    public function application_head()
    {
        return $this->belongsTo(ApplicationHead::class, 'applicationHead_id', 'id');
    }

    public function other_attachment()
    {
        return $this->hasMany(ApplicationLabourOtherAttachment::class, 'labour_id', 'id');
    }
}
