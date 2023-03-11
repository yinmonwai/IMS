<div class="col-md-6 ">
    <label class="required" for="{{ $id }}"><span class="en">{{ $labelEng }} </span><span
            class="mm">{{ $labelMM }} </span></label>
    <input type="{{ $type }}" {{ $attributes }} class="form-control mt-2 " id="{{ $id }}" name="{{ $name }}"
        value="{{ $value }}" @if ($accept !== null) accept="{{ $accept }}" @endif
        @if ($required) required @endif>
</div>
