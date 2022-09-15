<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FirstHsCodeGp extends Model
{
    use HasFactory;

    protected $fillable = ['code', 'name', 'code_id'];
}
