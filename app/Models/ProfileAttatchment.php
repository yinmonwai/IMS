<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class ProfileAttatchment extends Model
{
    use HasFactory;

    protected static $file_path = 'FilePath';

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
        @Storage::disk('upload')->delete($path);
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

    public function scopeTag(Builder $query, $tag)
    {
        return $query->whereHas('profile_attach_description', fn ($q) => $q->whereIn('tag_name', Arr::wrap($tag)));
    }
}
