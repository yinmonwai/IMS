<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;

class ProfileAdditionalAttachment extends Model
{
    use HasFactory;

    protected static function booted()
    {
        static::updating([self::class,  'deleteFile']);
        static::deleting([self::class,  'deleteFile']);
    }

    public static function deleteFile(self $self)
    {
        $old_file = $self->getOriginal('FilePath');
        Log::info('deleting '.$old_file);
        File::delete(public_path($old_file));
    }

    protected $fillable = [
        'profile_id',
        'user_id',
        'description',
        'file_path',
        'file_size',
        'group',
    ];
}
