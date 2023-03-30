@props([
    'name' => null,
    'value' => null,
    'yes' => null,
    'no' => null,
    'dynamic' => false,
])
<div {{ $attributes->class([]) }}>
    <label {{ $title->attributes->class(['text-danger form-label']) }}>
        {{ $title }}
    </label>

    <div class="d-flex gap-2">
        <div class="form-check form-check-inline">
            <input id="{{ $name }}_yes_input" type="radio" class="form-check-input" name="{{ $name }}"
                value="1" @checked($yes ?? $value) @disabled($profile->freezed)>
            <label class="form-check-label text-dark" for="{{ $name }}_yes_input">Yes</label>
        </div>
        <div class="form-check form-check-inline">
            <input id="{{ $name }}_no_input" type="radio" class="form-check-input" name="{{ $name }}"
                value="0" @checked($no ?? !$value) @disabled($profile->freezed)>
            <label class="form-check-label text-dark" for="{{ $name }}_no_input">
                No
            </label>
        </div>
    </div>
</div>
@isset($script)
    {{ $script }}
@elseif($dynamic || !$profile->freezed)
    <script type="module">
        const target_yes = @json($attributes['data-yes-target'] ?? $attributes['data-target'] ?? $name);
        const target_no = @json($attributes['data-no-target']);
        const freezed = @json($profile->freezed);

        $(document).on('change', 'input[type=radio][name="{{ $name }}"]:checked', function() {
            const value = Boolean(+this.value)
            $(`#${target_yes}`).toggleClass('d-none', !value).find('input, select, textarea').prop('disabled', freezed || !value)
            $(`#${target_yes}`).find('input[type=radio]').trigger('change')
            $(`#${target_no}`).toggleClass('d-none', value).find('input, select, textarea').prop('disabled', freezed || value)
            $(`#${target_no}`).find('input[type=radio]').trigger('change')
        })
        $('input[type=radio][name="{{ $name }}"]').trigger('change')
    </script>
@endisset
