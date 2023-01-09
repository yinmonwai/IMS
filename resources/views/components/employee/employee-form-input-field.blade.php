<div class="col-md-6 ">
    <label for="{{ $id }}"><span class="eng">{{ $labelEng }}</span><span
            class="mm">{{ $labelMM }}</span></label>
    <input type="{{ $type }}" class="form-control mt-2 " id="{{ $id }}" name="{{ $name }}"
        value="{{ $value }}" @if ($accept !== null) accept="{{ $accept }}" @endif
        @if ($required) required @endif>
</div>
