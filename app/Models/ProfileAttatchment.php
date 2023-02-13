<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;

class ProfileAttatchment extends Model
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

    protected $fillable = ['profile_id', 'user_id', 'profile_attach_description_id', 'attach_description_id', 'FilePath', 'FileSize'];

    public function attach_description()
    {
        return $this->belongsTo(AttachDescription::class, 'attach_description_id', 'id');
    }

    public function profile_attach_description()
    {
        return $this->belongsTo(ProfileAttachDescription::class, 'profile_attach_description_id', 'id');
    }

    public function scopeTag($query, $tag)
    {
        return $query->whereRelation('profile_attach_description', 'tag_name', $tag);
    }
}
