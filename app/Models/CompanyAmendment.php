<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CompanyAmendment extends Model
{
    use HasFactory;

    protected $fillable = [
        'CompanyName',
        'applicationHead_id',
        'checkCompanyName'];
}
