<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AppDetailTypeofBusinessAmend extends Model
{
    use HasFactory;

    protected $fillable = ['applicationHead_id', 'user_id', 'status_id', 'businessActivity_id', 'BusinessTypeDes', 'ChangeType', 'IsChangeInv', 'IsChangeEmployee'];

    public function businessActivity()
    {
        return $this->belongsTo(BusinessActivity::class, 'businessActivity_id', 'id');
    }
}
