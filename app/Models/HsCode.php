<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HsCode extends Model
{
    use HasFactory;

    protected $fillable = ['code', 'name'];

    public function codes()
    {
        return $this->hasMany(FirstHsCodeGp::class, 'code_id');
    }
}
