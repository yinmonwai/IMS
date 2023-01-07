<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TypeofBusinessAmendHistory extends Model
{
    use HasFactory;

    protected $fillable = ['applicationHead_id', 'user_id', 'businessActivity_id', 'BusinessTypeDes'];

    public function businessActivity()
    {
        return $this->belongsTo(BusinessActivity::class, 'businessActivity_id', 'id');
    }
}
