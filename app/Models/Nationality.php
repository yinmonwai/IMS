<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Nationality extends Model
{
    use HasFactory;

    protected $table = 'nationalities';

    protected $fillable = [
        'NationalityName',
    ];

    protected static function booted()
    {
        static::addGlobalScope(function (Builder $builder) {
            $builder->orderBy('NationalityName');
        });
    }
}
