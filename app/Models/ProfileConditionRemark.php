<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProfileConditionRemark extends Model
{
    use HasFactory;
    protected $guarded = [];

    public function director_name()
    {
        return $this->hasOne(Admin::class, 'id', 'admin_id');
    }
}
