<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Section extends Model
{
    use HasFactory;

    protected $table = 'sections';

    protected $fillable = ['SectionName', 'SectionNameMM'];

    public function admins()
    {
        return $this->belongsToMany(Admin::class, 'admin_sections', 'section_id', 'admin_id');
    }
}
