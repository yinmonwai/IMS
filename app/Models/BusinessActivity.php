<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BusinessActivity extends Model
{
    use HasFactory;

    protected $table = 'business_activities';

    protected $fillable = ['code', 'name', 'investDiv_id', 'nameMM'];

    public function investmentDiv()
    {
        return $this->hasOne(InvestmentDivision::class, 'investDiv_id', 'id');
    }
}
