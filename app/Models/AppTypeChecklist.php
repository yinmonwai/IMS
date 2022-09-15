<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AppTypeChecklist extends Model
{
    use HasFactory;

    protected $fillable = ['applicationType_id', 'checklist'];
}
