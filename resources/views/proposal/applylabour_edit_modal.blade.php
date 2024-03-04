<div class="modal fade" id="emp_edit_modal" tabindex="-1" role="dialog" aria-labelledby="empModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title text-primary" id="emp_del_title">Edit</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('form_emp_edit', $position->id) }}" method="POST" class="p-1">
                @csrf
                @method('PATCH')
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-12">
                            <label class="modallabel">
                                <span class="en">Employee Type</span>
                                <span class="mm required">ဝန်ထမ်းအမျိုးအစား (အနီးစပ်ဆုံးရာထူးကို ရွေးချယ်ပါ) </span>
                            </label>
                            <select class="form-select position" name="position" disabled>
                                <option value="">---select---</option>
                                @foreach ($_positions as $result)
                                    <option value="{{ $result->id }}" @if ($position->id == $result->id) selected @endif>{{ $result->PositionName }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="row g-3 mt-3">
                        <div class="col-md-12 font-weight-bold">
                            <b><span class="mm">မြန်မာနိုင်ငံသား</span><span class="en">Myanmar citizens</span></b>
                        </div>
                    </div>

                    <div class="row g-3 mt-3">
                        <div class="col-md-4">
                            <label class="modallabel"><span class="mm">အဆိုပြုချက်ပါအရေအတွက် </span><span class="en">Quantity</span></label>
                            <input class="form-control" type="number" disabled name="mm_pro_qty" value="{{$position->employee_local ? $position->employee_local->quantity : 0 }}">
                        </div>
                        <div class="col-md-4">
                            <label class="modallabel"><span class="mm">တိုးမြှင့်အရေအတွက်</span><span class="en">Increase List</span></label>
                            <input type="number" disabled class="form-control" name="mm_inc_qty" value="{{ $position->employee_inc_local ? $position->employee_inc_local->quantity : 0 }}">
                        </div>
                        <div class="col-md-4">
                            <label class="modallabel"><span class="mm">ခန့်ထားပြီး</span><span class="en">Permitted List</span></label>
                            <input type="number" class="form-control" name="mm_per_list" value="{{ $position->employee_local ? $position->employee_local->PermittedList : 0 }}">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>
