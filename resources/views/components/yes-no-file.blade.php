@props([
    'name' => null,
    'value' => null,
    'multiple' => false,
])
@php
    $attach = $name . '_attach';
    $value ??= $attaches($attach)->count() ?: old($name);
@endphp
<div {{ $attributes->class(['row gap-2']) }}>
    <x-yes-no class="col-12" :name="$name" :value="$value">
        <x-slot name="title" class="d-block">
            {{ $slot }}
        </x-slot>
    </x-yes-no>
    <x-dynamic-component :component="$multiple ? 'files' : 'file'" :id="$name" :class="css(['col-12', 'd-none' => !$value])" :item="$files->pull($attach)">
    </x-dynamic-component>
</div>
