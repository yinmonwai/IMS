@props([
    'items' => [],
    'id' => null,
    'name' => null,
])

@php
    $id ??= $name;
    $btn = 'add_' . $id;
@endphp

<div id="{{ $id }}" {{ $attributes->class([]) }}>
    <label class="form-label">
        {{ $slot }}
    </label>
    <div @class(['d-flex gap-2', 'flex-column' => !$profile->freezed])>
        @if ($profile->freezed && !count($items))
            <span class="text-secondary">No Attachments</span>
        @endif
        @foreach ($items as $attach)
            <div class="d-flex gap-2 file">
                @unless($profile->freezed)
                    <input type="hidden" name="{{ $name }}_id[]" value="{{ $attach->id }}" />
                    <input class="form-control" name="{{ $name }}_desc[]" value="{{ $attach->description }}" />
                    <input type="file" accept="application/pdf" class="form-control" name="{{ $name }}[]">
                @endunless
                <x-attach :file="$attach" />
                @unless($profile->freezed)
                    <button class="btn btn-danger" type="button" onclick="this.closest('.file').remove()"><i
                            class="fa fa-trash"></i></button>
                @endunless
            </div>
        @endforeach
        @unless($profile->freezed)
            <button id="{{ $btn }}" class="btn btn-outline-green me-auto" type="button">Add New</button>
        @endunless
    </div>
</div>

@unless($profile->freezed)
    <style>
        .file:first-of-type .delete {
            display: none;
        }
    </style>
    <script>
        $('#{{ $btn }}').click(function() {
            $(this).before($(
                `<div class="file d-flex gap-2">
                    <input class="form-control" name="{{ $name }}_desc[]" />
                    <input type="hidden" name="{{ $name }}_id[]" />
                    <input type="file" accept="application/pdf" class="form-control" name="{{ $name }}[]">
                    <button class="delete btn btn-danger" type="button" onclick="this.closest('.file').remove()"><i class="fa fa-trash"></i></button>
                </div>`
            ))
        }) @if (!count($items))
            .click()
        @endif
    </script>
@endunless
