<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\Pivot;

class ExportCountry extends Pivot
{
    use HasFactory;

    protected $table = 'export_countries';

    protected $fillable = [
        'type',
        'country_id',
        'user_id',
        'profile_id',
    ];

    public function country()
    {
        return $this->belongsTo(Country::class, 'country_id', 'id');
    }
}
