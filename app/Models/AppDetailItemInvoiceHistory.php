<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AppDetailItemInvoiceHistory extends Model
{
    use HasFactory;

    protected $fillable = ['applicationHead_id', 'user_id', 'proposal_machine_id', 'proposal_raw_id', 'ApplyTimes', 'status_id', 'ImportQty', 'ImportPrice', 'ImportAmount'];
}
