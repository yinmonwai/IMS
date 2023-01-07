<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Remark extends Model
{
    use HasFactory;

    protected $fillable = ['applicationHead_id', 'ApplyTimes', 'fromAdmin_id', 'fromRank_id', 'toAdmin_id', 'toRank_id', 'SubmittedStatus', 'comment', 'CommentDate'];
}
