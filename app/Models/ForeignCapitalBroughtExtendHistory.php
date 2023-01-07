<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ForeignCapitalBroughtExtendHistory extends Model
{
    use HasFactory;

    protected $fillable = [
        'capital_brought_info_id',
        'applicationHead_id',
        'profile_id'];

    public function foreign_capital()
    {
        return $this->belongsTo(ForeignCapitalBroughtInfo::class, 'capital_brought_info_id', 'id');
    }
}
