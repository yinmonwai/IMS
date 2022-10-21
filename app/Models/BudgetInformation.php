<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BudgetInformation extends Model
{
    use HasFactory;
    protected $fillable = [
        'applicationHead_id',
        'profile_id',
        'budgetYear',
        'gross',
        'remainProfit',
        'currency_id',
                    ];
    public function currency()
    {
        return $this->belongsTo(Currency::class, 'currency_id', 'id');
    }

}
