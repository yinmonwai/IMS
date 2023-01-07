<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LabourDetailAttachmentDraft extends Model
{
    use HasFactory;

    // protected $fillable=['labourDetailDraft_id', 'PassportCopyAttach', 'PassportCopyFileSize' 'CertificateAttach', 'CertificateFileSize', 'PermitAttach', 'PermitFileSize', 'AirTicketAttach', 'AirTicketFileSize', 'LabourPhotoAttach', 'LaboutPhotoFileSize', 'LabourSignAttach', 'LabourSignFileSize'];

    protected $fillable = ['labourDetailDraft_id', 'FilePath', 'description', 'FileSize'];
}
