<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TermRange extends Model
{
    use HasFactory;
    protected $fillable = [
        'termrange_en',
        'termrange_mm',
    ];
}
