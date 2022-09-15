<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AppDetailCommercialDate extends Model
{
    use HasFactory;

    protected $fillable = ['applicationHead_id', 'user_id', 'CommercialDate', 'Reason', 'TaxExemptedTerm', 'TaxExemptedDate', 'Law', 'TaxExemptedLaw'];
}
