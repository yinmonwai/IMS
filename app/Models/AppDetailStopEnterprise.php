<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AppDetailStopEnterprise extends Model
{
    use HasFactory;

    protected $fillable = ['applicationHead_id', 'user_id', 'status_id', 'FromDate', 'ToDate', 'Peroid'];
}
