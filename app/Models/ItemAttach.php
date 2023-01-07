<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ItemAttach extends Model
{
    use HasFactory;

    protected $fillable = ['applicationHead_id', 'status_id', 'path', 'attach_description_id', 'FileSize'];

    public function attach_description()
    {
        return $this->belongsTo(AttachDescription::class, 'attach_description_id', 'id');
    }
}
