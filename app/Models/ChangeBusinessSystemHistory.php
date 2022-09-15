<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChangeBusinessSystemHistory extends Model
{
    use HasFactory;

    protected $fillable = ['applicationHead_id', 'user_id', 'BusinessSystem'];

    public function businessSystem()
    {
        return $this->belongsTo(BusinessSystem::class, 'BusinessSystem', 'id');
    }
}
