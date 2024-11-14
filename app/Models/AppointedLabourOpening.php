<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class AppointedLabourOpening extends Model implements HasMedia
{
    use HasFactory;
    use InteractsWithMedia;

    protected $fillable = ['user_id', 'LabourName', 'PassportNo', 'phone', 'email', 'nationality_id', 'DateOfBirth', 'gender', 'MartialStatus', 'CurrentSalary', 'currency_id', 'country_id', 'PassportIssueDate', 'PassportExpireDate', 'ArrivalDate', 'StayExpireDate', 'StayExtensionTime', 'LocalAddress', 'ForeignAddress', 'StartWorkingDate', 'EndWorkingDate', 'position_id', 'ApproveLetterNo', 'ApproveDate', 'PermitNo', 'PermitDate', 'salary', 'WorkDuration', 'Graduated', 'MICPermitAttach', 'MICPermitFileSize', 'CompanyResignAttach', 'CompanyResignFileSize', 'ResignStatus', 'PassportCopyAttach', 'PassportCopyFileSize', 'CertificateAttach', 'CertificateFileSize', 'NotryAttach', 'NotryFileSize', 'AirTicketAttach', 'AirTicketFileSize', 'LabourPhotoAttach', 'LabourPhotoFileSize', 'LabourSignAttach', 'LabourSignFileSize', 'profile_id', 'finish', 'CompanyResignDate', 'SystemResignDate', 'SystemResignFileSize', 'SystemResignAttach', 'stayExtension_id', 'PledgeAllegianceAttach', 'PledgeAllegianceFileSize', 'AirlineTicket', 'AirlineTicketFileSize','LabourCardAttach','LabourCardFileSize','MICPermitResign','MICResignFileSize','departure_date','PassportFileSize','Passport' ];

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

    public function appointed_education()
    {
        return $this->hasMany(AppointedEducation::class, 'labourOpening_id');
    }

    public function stay_extension()
    {
        return $this->belongsTo(StayExtension::class, 'stayExtension_id', 'id');
    }

    public function currency()
    {
        return $this->belongsTo(Currency::class, 'currency_id', 'id');
    }

    public function profile(){
        return $this->belongsTo(Profile::class);
    }
}
