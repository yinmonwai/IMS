<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProfileRemarkHistory extends Model
{
    use HasFactory;

    protected $fillable = [
        'profile_id',
        'status',
        'remark',
        'submitted_by',
        'submitted_section_id',
    ];

    public function caseOfficer_name()
    {
        return $this->hasOne(Admin::class, 'id', 'submitted_by');
    }

    public function section()
    {
        return $this->hasOne(Section::class, 'id', 'submitted_section_id');
    }
}
