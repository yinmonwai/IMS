<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InvestmentDivision extends Model
{
    use HasFactory;

    protected $table = 'investment_divisions';

    protected $fillable = ['name'];
}
