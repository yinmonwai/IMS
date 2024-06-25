<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FormRankManagement extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function rank(){
        return $this->belongsTo(Rank::class);
    }

    public function applicationType(){
        return $this->belongsTo(ApplicationType::class);
    }

    public function section(){
        return $this->belongsTo(Section::class);
    }

    public function permitEndorsementType(){
        return $this->belongsTo(PermitEndorsementType::class);
    }
}
