<link rel="stylesheet" href="{{ asset('css/lang.css') }}">
<div {{ $attributes->class(["d-flex gap-2 align-items-center"]) }}>
    <img style="cursor: pointer" src="{{ asset('images/myanmar.png') }}" width="35" height="35"
        data-language-change="mm" />
    /
    <img style="cursor: pointer" src="{{ asset('images/uk.png') }}" width="35" height="35"
        data-language-change="en" />
</div>
