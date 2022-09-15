<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use App\Models\Township;

class District extends Model
{
    use HasFactory;
    protected $fillable = ['DistrictName', 'DistrictNameMM', 'region_id'];

    public function townships()
    {
        return $this->hasMany(Township::class, "district_id", "id");
    }
}
