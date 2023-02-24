<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\File;

class LoanInformation extends Model
{
    use HasFactory;

    protected static function booted()
    {
        static::updating([self::class,  'deleteFile']);
        static::deleting([self::class,  'deleteFile']);
    }

    public static function deleteFile(self $self)
    {
        $old_file = $self->getOriginal('LoanAttah');
        File::delete(public_path($old_file));
    }

    protected $fillable = [
        'user_id',
        'LoanType',
        'LoanOrganization',
        'interest',
        'LoanAttah',
        'LoanAttahFilSize',
        'LoanAmount',
        'currency',
        'LoanInfo',
    ];

    public function loan_type()
    {
        return $this->belongsTo(LoanType::class, 'LoanType', 'id');
    }
}
