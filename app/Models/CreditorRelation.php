<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CreditorRelation extends Model
{
    use HasFactory;
    protected $fillable = [
        'creditor_relation_mm',
        'creditor_relation_en',
    ];
}
