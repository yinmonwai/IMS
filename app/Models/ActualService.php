<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ActualService extends Model
{
    use HasFactory;

    protected $fillable = [
        'desc',
        'remark',
        'unit',
        'qty',
        'total',
        'export_type',
        'currency_id',
        'user_id',
        'profile_id',
    ];

    public function currency()
    {
        return $this->belongsTo(Currency::class);
    }
}
