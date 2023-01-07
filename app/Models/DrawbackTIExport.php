<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DrawbackTIExport extends Model
{
    use HasFactory;

    protected $fillable = [
        'applicationHead_id',
        'user_id',
        'status_id',
        'drawback_id',
        'Qty'];

    public function drawback()
    {
        return $this->belongsTo(ApplicationDetailDrawbackTI::class, 'drawback_id', 'id');
    }
}
