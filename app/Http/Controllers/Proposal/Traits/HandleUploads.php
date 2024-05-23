<?php

namespace App\Http\Controllers\Proposal\Traits;

use App\Models\ProfileAttachDescription;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

trait HandleUploads
{
    protected $desc_tag_names = [];

    public function storeAttachments($attach)
    {
        $path = storage_path('app/upload').'/profile_attach/';
        $name = Str::random(40).'profile_attach'.time().'.'.$attach->getClientOriginalExtension();
        $attach->move($path, $name);
        $attachPath = '/profile_attach/'.$name;
        $fileSize = number_format(File::size($path.$name) / 1048576, 3).' MB';

        return (object) compact('attachPath', 'fileSize');
    }

    public function validateUploads()
    {
        $upload_max_filesize = env('upload_max_filesize', 1024 * 15);
        $formatted = ($upload_max_filesize / 1024).'MB';
        // validator(request()->allFiles(), [
        //     '*.*' => [
        //         'file',
        //         "max:{$upload_max_filesize}",
        //         'mimes:jpg,jpeg,png,pdf',
        //     ],
        // ], [
        //     'mimes' => 'Only images and documents are allowed',
        //     '*' => "The attachment :attribute exceed upload file size {$formatted}",
        // ])->validate();
    }

    public function handleUploads()
    {
        $this->validateUploads();
        $profile = profile();
        $descs = ProfileAttachDescription::whereIn('tag_name', $this->desc_tag_names)->get();

        // map->delete() is required to fire model events https://github.com/laravel/framework/issues/2536
        $profile->attaches($this->desc_tag_names)->except(collect($this->desc_tag_names)->flatMap(fn ($d) => request($d.'_id'))->filter()->toArray())->map->delete();

        foreach ($descs as $desc) {
            $ids = request($desc->tag_name.'_id', []);
            foreach (request()->file($desc->tag_name, []) as $index => $file) {
                $file = $this->storeAttachments($file);
                $profile->profile_attaches()->updateOrCreate(['id' => $ids[$index]], [
                    'FilePath' => $file->attachPath,
                    'FileSize' => $file->fileSize,
                    'profile_attach_description_id' => $desc->id,
                ]);
            }
        }
    }
}
