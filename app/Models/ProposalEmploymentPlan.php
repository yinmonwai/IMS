<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProposalEmploymentPlan extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'profile_id',
        'localYear1',
        'foreignYear1',
        'localYear2',
        'foreignYear2',
        'localYear3',
        'foreignYear3',
        'localYear4',
        'foreignYear4',
        'localYear5',
        'foreignYear5',
        'localYear6',
        'foreignYear6',
        'localYear7',
        'foreignYear7',
        'localYear8',
        'foreignYear8',
        'localYear9',
        'foreignYear9',
        'localYear10',
        'foreignYear10'];
}
