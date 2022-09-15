<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SecHsCodeGp extends Model
{
    use HasFactory;

    protected $fillable = ['code', 'name', 'firstCode_id'];
}
