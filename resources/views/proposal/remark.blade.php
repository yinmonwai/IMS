<button type="button" class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#remark">
    <span class="en">View Remark</span>
    <span class="mm">မှတ်ချက်အားကြည့်ရန်</span>
</button>

@push('modal')
    <x-modal id="remark">
        <x-slot name="title" class="bg-warning">
            <span class="en">Remarks</span>
            <span class="mm">မှတ်ချက်များ</span>
        </x-slot>
        <div class="row">
            <div class="col-md-3">
                <label><b>Admin Comments:</b></label>
            </div>
            <div class="col-md-9">
                {{ $profile->remark }}
            </div>
        </div>
    </x-modal>
@endpush
