@props(['title', 'footer'])
<div {{ $attributes->class(['modal fade']) }} tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            @isset($title)
                <div {{ $title->attributes->class(['modal-header']) }}>
                    <h5 class="modal-title">
                        {{ $title }}
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
            @endisset
            <div class="modal-body">
                {{ $slot }}
            </div>
            @isset($footer)
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    {{ $footer ?? '' }}
                </div>
            @endisset
        </div>
    </div>
</div>
