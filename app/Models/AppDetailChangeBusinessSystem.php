<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AppDetailChangeBusinessSystem extends Model
{
    use HasFactory;

    protected $fillable = ['applicationHead_id', 'user_id', 'status_id', 'BusinessSystem', 'AmendType'];

    public function businessSystem()
    {
        return $this->belongsTo(BusinessSystem::class, 'BusinessSystem', 'id');
    }
}
