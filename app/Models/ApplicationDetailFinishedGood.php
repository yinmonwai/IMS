<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ApplicationDetailFinishedGood extends Model
{
    use HasFactory;

    protected $fillable = ['applicationHead_id', 'user_id', 'product_id', 'ApplyTimes', 'status_id', 'ExportQty', 'ExportPrice', 'ExportAmount','Description','code'];

    public function country()
    {
        return $this->belongsTo(Country::class, 'country_id', 'id');
    }

    public function hs_code()
    {
        return $this->belongsTo(HsCode::class, 'hsCode_id', 'id');
    }
}
