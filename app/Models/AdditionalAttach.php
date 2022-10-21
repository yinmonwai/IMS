<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AdditionalAttach extends Model
{
    use HasFactory;

    protected $fillable = ['applicationHead_id', 'status_id', 'path', 'description', 'descriptionMM', 'FileSize'];
}
