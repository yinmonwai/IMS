<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SpecificProductHistory extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'applicationHead_id', 'product_id', 'Description', 'proposalHsCode_id', 'firstHsCode_id', 'hsCode_id', 'Unit', 'UnitPrice', 'Qty', 'TotalPrice', 'Brand', 'country_id', 'ExportType'];
}
