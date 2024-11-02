<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Admin extends Authenticatable
{
    use HasFactory;

    protected $guard = 'admin';

    protected $table = 'admins';

    protected $fillable = ['UserID', 'UserName', 'password', 'rank_id', 'status', 'permitType_id'];

    public function rank()
    {
        return $this->belongsTo(Rank::class);
    }

    public function permit_type()
    {
        return $this->belongsTo(PermitEndorsementType::class, 'permitType_id', 'id');
    }

    public function sections()
    {
        return $this->belongsToMany(Section::class, 'admin_sections', 'admin_id', 'section_id');
    }

    public function profiles()
    {
        return $this->hasMany(Profile::class, 'assign_id', 'id');
    }

    public function application_heads(){
        return $this->hasMany(ApplicationHead::class, 'caseAssignOfficer_id', 'id');
    }
}
