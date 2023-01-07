<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BusinessTypeBySector extends Model
{
    use HasFactory;

    protected $fillable = ['code',
        'name', 'nameMM', 'sector_id'];

    public function sector()
    {
        return $this->belongsTo(Sector::class, 'sector_id', 'id');
    }
}
