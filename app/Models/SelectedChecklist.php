<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SelectedChecklist extends Model
{
    use HasFactory;

    protected $fillable = ['applicationHead_id', 'app_type_checklist_id', 'isChecked'];

    public function app_type_checklist()
    {
        return $this->belongsTo(AppTypeChecklist::class);
    }
}


