@props([
    'item' => null,
    'id' => null,
])

@php
    $id ??= $item->tag_name;
    $btn = 'add_' . $id;
    $items = $attaches($item->tag_name);
@endphp

<div id="{{ $id }}" {{ $attributes->class(['files']) }}>
    <label class="form-label">
        <span class="mm">{{ $item->nameMM }}</span>
        <span class="en">{{ $item->name }}</span>
    </label>
    <div @class(['d-flex gap-2', 'flex-column' => !$profile->freezed])>
        @if ($profile->freezed && !count($items))
            <span class="text-secondary">No Attachments</span>
        @endif
        @foreach ($items as $attach)
            <div class="d-flex gap-2 file">
                @unless($profile->freezed)
                    <input type="hidden" name="{{ $item->tag_name }}_id[]" value="{{ $attach->id }}" />
                    <input type="file" accept="application/pdf" class="form-control" name="{{ $item->tag_name }}[]">
                @endunless
                <x-attach :file="$attach" />
                @unless($profile->freezed)
                    <button class="btn btn-danger" type="button" onclick="this.closest('.file').remove()"><i
                            class="fa fa-trash"></i></button>
                @endunless
            </div>
        @endforeach
        @unless($profile->freezed)
            <button class="btn btn-outline-green me-auto" type="button" id="{{ $btn }}">Add New</button>
        @endunless
    </div>
</div>

@unless($profile->freezed)
    <style>
        .files .file:first-of-type .delete {
            display: none;
        }
    </style>
    <script>
        $('#{{ $btn }}').click(function() {
            $(this).before($(
                `<div class="file d-flex gap-2">
                    <input type="hidden" name="{{ $item->tag_name }}_id[]" value="" />
                    <input type="file" accept="application/pdf" class="form-control" name="{{ $item->tag_name }}[]">
                    <button class="delete btn btn-danger" type="button" onclick="this.closest('.file').remove()"><i class="fa fa-trash"></i></button>
                </div>`
            ))
        }) @if (!count($items))
            .click()
        @endif
    </script>
@endunless
