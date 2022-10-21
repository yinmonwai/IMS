<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ApplicationDetailMachine extends Model
{
    use HasFactory;

    protected $fillable = ['applicationHead_id', 'user_id', 'proposal_machine_id', 'status_id', 'ImportQty', 'ImportPrice', 'ImportAmount', 'LetterNo', 'InvoiceNo', 'SerialNo'];

    public function country()
    {
        return $this->belongsTo(Country::class, 'country_id', 'id');
    }
    
    public function hs_code()
    {
        return $this->belongsTo(HsCode::class, 'hsCode_id','id');
    }
}
