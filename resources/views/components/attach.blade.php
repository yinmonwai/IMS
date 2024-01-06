@props([
    'file' => null,
])
@if ($file)
    <a class="col-auto mt-auto px-4 btn btn-primary" href="{{route('file', $file->FilePath ?? $file->file_path) }}" target="_blank">
        View
    </a>
@elseif ($profile->freezed)
    <span class="text-secondary">No Attachment</span>
@endif
