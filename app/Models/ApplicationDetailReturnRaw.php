<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ApplicationDetailReturnRaw extends Model
{
    use HasFactory;

    protected $fillable = ['applicationHead_id', 'invoice_raw_id', 'user_id', 'status_id', 'proposal_raw_id', 'ReturnQty', 'ReturnPrice', 'ReturnAmount', 'LetterNo', 'InvoiceNo', 'SerialNo'];
}
