<div class="mt-5 row {{ $appointedLetterAttachLink == '' ? 'd-none' : '' }}">
    <div class="pb-3 border-bottom d-flex col align-items-start justify-content-between">
        <p><span class="eng">Appointed Letter (MIC Permit)</span><span class="mm">ခန့်အပ်စာ</span></p>
        <a href="{{ URL::to($appointedLetterAttachLink) }}" class="btn btn-outline-green">View</a>
    </div>
    <div class="pb-3 border-bottom d-flex col align-items-start justify-content-between" style="margin-left: 200px;">
        <p><span class="eng">Resigned Letter</span><span class="mm">နှုတ်ထွက်စာ</span></p>
        <a href="{{ URL::to($resignedLetterAttachLink) }}" class="btn btn-outline-green">View</a>
    </div>
</div>
