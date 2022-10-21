<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AmendBalanceAmt extends Model
{
    use HasFactory;

    protected $fillable = ['applicationHead_id', 'user_id', 'AmendType', 'OriginBalanceAmt', 'AmendBalanceAmt'];
}
