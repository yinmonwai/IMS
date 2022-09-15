<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ApplicationDetailRawTax extends Model
{
    use HasFactory;

    protected $fillable = ['applicationHead_id', 'user_id', 'proposal_raw_id', 'ApplyTimes', 'status_id', 'ImportQty', 'ImportPrice', 'ImportAmount'];

    public function country()
    {
        return $this->belongsTo(Country::class, 'country_id', 'id');
    }
    
}
