<?php

namespace App\Http\Controllers\Proposal;

use App\Models\ProfileAdditionalAttachment;
use App\Models\ProfileAttachDescription;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

trait SaveUploads
{
    public function storeAttachments($attach)
    {
        $path = public_path().'/profile_attach/';
        $name = Str::random(40).'profile_attach'.time().'.'.$attach->getClientOriginalExtension();
        $attach->move($path, $name);
        $attachPath = '/profile_attach/'.$name;
        $fileSize = number_format(File::size(public_path($attachPath)) / 1048576, 3).' MB';

        return (object) compact('attachPath', 'fileSize');
    }

    public function validateUploads()
    {
        $upload_max_filesize = env('upload_max_filesize', 1024 * 15);
        $formatted = ($upload_max_filesize / 1024).'MB';
        validator(request()->allFiles(), [
            '*.*' => "file|max:{$upload_max_filesize}",
        ], [
            'max' => "The attachment :attribute exceed upload file size {$formatted}",
        ])->validate();
    }

    public function saveUploads()
    {
        $this->validateUploads();
        $profile = profile();
        $descs = ProfileAttachDescription::all();
        $descsForPage = $descs->filter(fn ($v) => request()->has(Str::remove('_attach', $v->tag_name)));

        $profile->profile_attaches()
            ->tag($descsForPage->pluck('tag_name')->toArray())
            ->whereNotIn(
                'id',
                $descsForPage->flatMap(fn ($d) => request($d->tag_name.'_id'))->filter()->toArray()
            )->delete();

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

        $groups = collect(['license', 'other', 'contract']);
        $profile->profile_additional_attaches()
            ->whereNotIn(
                'id',
                $groups->flatMap(fn ($d) => request($d.'_id'))->filter()->toArray()
            )->delete();
        foreach ($groups as $group) {
            $ids = request($group.'_id', []);
            $descs = request($group.'_desc', []);
            foreach (request()->file($group, []) as $index => $file) {
                $file = $this->storeAttachments($file);
                $profile->profile_additional_attaches()->updateOrCreate(['id' => $ids[$index]], [
                    'description' => $descs[$index] ?? '',
                    'user_id' => $profile->user_id,
                    'file_path' => $file->attachPath,
                    'file_size' => $file->fileSize,
                    'group' => $group,
                ]);
            }

            foreach ($descs as $index => $desc) {
                ProfileAdditionalAttachment::find($ids[$index])?->update(['description' => $desc ?? '']);
            }
        }
    }
}
