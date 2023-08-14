<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomRemark extends Model
{
    use HasFactory;
    protected $fillable = ['id', 'remark', 'admin_id', 'rank_id', 'date', 'application_head_id'];

    public function rank()
    {
        return $this->belongsTo(Rank::class);
    }

    public function application_head()
    {
        return $this->belongsTo(ApplicationHead::class);
    }

    public function admin()
    {
        return $this->belongsTo(Admin::class);
    }
}
