<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ApplicationType extends Model
{
    use HasFactory;

    protected $table = 'application_types';

    protected $fillable = ['name', 'nameMM', 'section_id', 'category_id', 'approveLetter_id', 'isMIC', 'isStateRegion', 'Fee', 'lateFee', 'mmFee', 'mmlateFee'];

    public function section()
    {
        return $this->belongsTo(Section::class, 'section_id', 'id');
    }

    public function approve_letter_no()
    {
        return $this->belongsTo(ApproveLetterNo::class, 'approveLetter_id', 'id');
    }

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id', 'id');
    }
}
