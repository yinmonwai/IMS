<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LabourDetailAttatchment extends Model
{
    use HasFactory;

    // protected $fillable=['labourDetail_id', 'PassportCopyAttach', 'CertificateAttach', 'PermitAttach', 'AirTicketAttach', 'LabourPhotoAttach', 'LabourSignAttach', 'FileSize'];

    protected $fillable = ['labourDetail_id', 'FilePath', 'description', 'FileSize'];
}
