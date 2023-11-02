@props([
    'item' => null,
    'file' => null,
    'requiredClass' => null,
])
@php
    $file ??= $attach($item?->tag_name);
    $parts = ['file', $item->tag_name];
    $file && array_push($parts, $file->id);
    $input_id = implode('_', $parts);
    $name = $item->tag_name . ($file?->id ? "[$file->id]" : '');
@endphp
<div {{ $attributes->class([]) }}>
    <label for="{{ $input_id }}" class="form-label {{ $requiredClass }}">
        <span class="mm">{{ $item->nameMM }}</span>
        <span class="en">{{ $item->name }}</span>
    </label>
    <div class="d-flex gap-2">
        @unless($profile->freezed)
            <input type="hidden" name="{{ $item->tag_name }}_id[]" value="{{ $file?->id }}" />
            <input id="{{ $input_id }}" type="file" accept="application/pdf" class="form-control"
                name="{{ $item->tag_name }}[]">
        @endunless
        <x-attach :file="$file" />
    </div>
</div>
