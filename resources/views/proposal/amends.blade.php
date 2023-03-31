<div class="row mt-2 gap-1">
    <h5 class="col-12">
        <span class="mm">ပြင်ဆင်ချက်များ</span>
        <span class="en">Amendments</span>
        <button type="button" class="add_qty_amend col-auto m-1 ms-2 btn btn-sm btn-green">
            <i class="fa fa-plus-circle"></i> <span class="mm"> အသစ်ထည့်ပါ</span> <span class="en"> Add</span>
        </button>
    </h5>

    <div class="container qty_amends">
        <div class="row mt-2 qty_amends_header">
            <div class="col-3">
                <label class="form-label">
                    <span class="en">Amended Time</span>
                    <span class="mm">ပြင်ဆင်သည့်အကြိမ်</span>
                </label>
            </div>
            <div class="col-2">
                <span class="en">State</span>
                <span class="mm">အခြေအနေ</span>
            </div>
            <div class="col-3">
                <label class="form-label">
                    <span class="en">Amended Quantity</span>
                    <span class="mm">ပြင်ဆင်သည့်အရေအတွက်</span>
                </label>
            </div>
            <div class="col-3">
                <label class="form-label">
                    <span class="en">Amended Unit Price</span>
                    <span class="mm">ပြင်ဆင်သည့်ဈေးနှုန်း</span>
                </label>
            </div>
        </div>
    </div>
</div>
@push('scripts')
<script>
    const getQtyAmendTemplate = ({id, time = 0, qty = 0, price = 0}) => `\
<div class="row mt-2 qty_amend">
    <div class="col-3">
        <select class="form-control" name="time[]">
            <option value="">Select</option>
            @foreach (range(1, 10) as $time)
                <option value="{{ $time }}" ${time == {{$time}} ? 'selected' : '' }>
                    {{ ucfirst(num_to_word($time)) }} Amend
                </option>
            @endforeach
        </select>
    </div>
    <div class="col-2">
        <div class="mt-auto" aria-label="Action"">
            <select class="form-control text-center step" name="step[]">
                <option ${qty > 0 ? 'selected' : ''} value="1">Increased</option>
                <option ${qty < 0 ? 'selected' : ''} value="-1">Decreased</option>
            </select>
        </div>
    </div>
    <div class="col-3">
        <input type="number" class="form-control amend_qty" value="${Math.abs(qty)}" name="amend_qty[]">
    </div>
    <div class="col-3">
        <input type="number" class="form-control amend_price" value="${Math.abs(price)}" name="amend_price[]">
    </div>
    <div class="col-auto d-flex">
        <button type="button" class="btn btn-danger delete_qty_amend">
            <i class="fa fa-trash"></i>
        </button>
    </div>
</div>
`;
</script>
@endpush
