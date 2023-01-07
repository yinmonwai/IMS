<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CapitalTransferInformation extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'profile_id',
        'TransfereeType',
        'TransfereeName',
        'AmountUSD'];
}
