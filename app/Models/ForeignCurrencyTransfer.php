<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ForeignCurrencyTransfer extends Model
{
    use HasFactory;
    protected $fillable = [
        'applicationHead_id',
        'currency_id',
        'bankBalance',
        'commercialDate',
        'incomeSource',
        'operationPeriod',
        'repatriationPeriod',
        'repatriationFrequency',
        'bod_accept',
        ];
        public function currency()
        {
            return $this->belongsTo(Currency::class, 'currency_id', 'id');
        }

        
}
