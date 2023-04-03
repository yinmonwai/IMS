<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\File;

class LoanInformation extends Model
{
    use HasFactory;

    protected static $file_path = 'LoanAttah';

    protected static function booted()
    {
        static::updating(function (self $self) {
            $original = $self->getOriginal(self::$file_path);
            $self->file_path !== $original && self::deleteFile($original);
        });
        static::deleting(function (self $self) {
            self::deleteFile($self->getOriginal(self::$file_path));
        });
    }

    public static function deleteFile($path)
    {
        info('deleting '.$path);
        File::delete(public_path($path));
    }

    protected $fillable = [
        'user_id',
        'LoanType',
        'LoanOrganization',
        'interest',
        'LoanAttah',
        'LoanAttahFilSize',
        'LoanAmount',
        'country_id',
        'currency_id',
        'term_range_id',
        'creditor_relation_id',
        'LoanInfo',
        'profile_id',
    ];

    public function profile()
    {
        return $this->belongsTo(Profile::class);
    }

    public function loan_type()
    {
        return $this->belongsTo(LoanType::class, 'LoanType', 'id');
    }

    public function country()
    {
        return $this->belongsTo(Country::class, 'country_id', 'id');
    }

    public function term_range()
    {
        return $this->belongsTo(TermRange::class, 'term_range_id', 'id');
    }

    public function creditor_relation()
    {
        return $this->belongsTo(CreditorRelation::class, 'creditor_relation_id', 'id');
    }

    public function currency()
    {
        return $this->belongsTo(Currency::class, 'currency_id', 'id');
    }
}
