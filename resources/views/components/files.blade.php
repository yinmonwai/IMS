@props([
    'item' => null,
    'id' => null,
])

@php
    $id ??= $item->tag_name;
    $btn = 'add_' . $id;
    $items = $attaches($item->tag_name);
@endphp

<div id="{{ $id }}" {{ $attributes->class([]) }}>
    <label class="form-label">
        <span class="mm">{{ $item->nameMM }}</span>
        <span class="en">{{ $item->name }}</span>
    </label>
    <div class="d-flex flex-column gap-2">
        @foreach ($items as $attach)
            <div class="d-flex gap-2 file">
                <input type="hidden" name="{{ $item->tag_name }}_id[]" value="{{ $attach->id }}" />
                <input type="file" accept="application/pdf" class="form-control" name="{{ $item->tag_name }}[]">
                <x-attach :file="$attach" />
                <button class="btn btn-danger" type="button" onclick="this.closest('.file').remove()"><i
                        class="fa fa-trash"></i></button>
            </div>
        @endforeach
        <button class="btn btn-outline-green me-auto" type="button" id="{{ $btn }}">Add New</button>
    </div>
</div>

<script>
    $('#{{ $btn }}').click(function() {
        $(this).before($(
            `<div class="file d-flex gap-2">
                <input type="hidden" name="{{ $item->tag_name }}_id[]" value="" />
                <input type="file" accept="application/pdf" class="form-control" name="{{ $item->tag_name }}[]">
                <button class="btn btn-danger" type="button" onclick="this.closest('.file').remove()"><i class="fa fa-trash"></i></button>
            </div>`
        ))
    }) @if (!count($items))
        .click()
    @endif
</script>
