<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ForeignCapitalBroughtInfo extends Model
{
    use HasFactory;

    protected $fillable = [
        'profile_id',
        'user_id',
        'type',
        'CapitalBroughtDateFrom',
        'CapitalBroughtDateTo',
        'capital_brought_year',
        'capital_brought_month'];
}
