<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ApplicationDetailReturnMachine extends Model
{
    use HasFactory;

    protected $fillable = ['applicationHead_id', 'invoice_machine_id', 'user_id', 'status_id', 'proposal_machine_id', 'ReturnQty', 'ReturnPrice', 'ReturnAmount', 'LetterNo', 'InvoiceNo', 'SerialNo'];
}
