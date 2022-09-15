<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use App\Models\District;

class Region extends Model
{
    use HasFactory;
     protected $fillable=['RegionName','RegionNameMM'];

     public function districts(){
         return $this->hasMany(District::class, "region_id","id");
     }
}
