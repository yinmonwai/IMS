<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NotesheetHistory extends Model
{
    use HasFactory;

    protected $fillable = [
        'applicationHead_id',
        'ChecklistDate',
        'ChecklistComment',
        'writtenBy_id',
        'writtenBy_rank_id',
        'checkBy_id',
        'checkBy_rank_id',
        'manageBy_id',
        'manageBy_rank_id'];

    public function written_rank()
    {
        return $this->belongsTo(Rank::class, 'writtenBy_rank_id', 'id');
    }

    public function check_rank()
    {
        return $this->belongsTo(Rank::class, 'checkBy_rank_id', 'id');
    }

    public function manage_rank()
    {
        return $this->belongsTo(Rank::class, 'manageBy_rank_id', 'id');
    }

    public function written_name()
    {
        return $this->belongsTo(Admin::class, 'writtenBy_id', 'id');
    }

    public function check_name()
    {
        return $this->belongsTo(Admin::class, 'checkBy_id', 'id');
    }

    public function manage_name()
    {
        return $this->belongsTo(Admin::class, 'manageBy_id', 'id');
    }
}
