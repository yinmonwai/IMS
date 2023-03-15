<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QtyAmend extends Model
{
    use HasFactory;
    protected $fillable = ['time', 'qty', 'item_id', 'item_type', 'price'];
}
