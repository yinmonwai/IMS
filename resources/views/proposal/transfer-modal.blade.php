<div id="transferModal" class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content" id="profitForm">
            <div class="modal-header text-white" style="background-color: #00ab46;">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="profitTransfererror"></div>
                <input type="hidden" name="transferId" id="transferId">
                <div class="row">
                    <div class="col-4">
                        <label class="required"><span class="en">Fiscal year transferred</span><span
                                class="mm">လွှဲပြောင်းခဲ့သည့် ဘဏ္ဍာနှစ်</span></label>
                        <input name="transferYear" id="transferYear" class="form-control mt-1" placeholder="2018-2019">
                    </div>
                    <div class="col-4">
                        <label class="required"><span class="en">Amount transferred</span><span class="mm">လွှဲပြောင်းခဲ့သည့်
                                ပမာဏ</span></label>
                        <input step="0.001" type="number" name="transferAmount" id="transferAmount" class="form-control mt-1">
                    </div>
                    <div class="col-4">
                        <label class="required"><span class="en">Currency</span><span class="mm">ငွေကြေး</span></label>
                        <select name="transferCurrency" id="transferCurrency" class="form-control mt-1">
                            @foreach ($currencies as $val)
                                <option value="{{ $val->id }}">{{ $val->type }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="row mt-2">
                    <div class="col-6">
                        <label class="required" for=""> <span class="en">Name of transferee</span> <span
                                class="mm">လွှဲပြောင်းလက်ခံ သူအမည်</span> </label>
                        <input type="text" name="transfereeName" id="transfereeName" class="form-control">
                    </div>
                    <div class="col-6">
                        <label class="required" for=""> <span class="en">Transfer receiving country</span> <span
                                class="mm">လွှဲပြောင်း လက်ခံသည့် နိုင်ငံ</span> </label>
                        <select class="form-control transferCountry" name="transferCountry" id="transferCountry">
                            <option value="">Select</option>
                            @foreach ($countries as $country)
                                <option value="{{ $country->id }}">
                                    {{ $country->CountryName }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>


            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-success " id="saveProfitTransfer">Save</button>
            </div>
        </div>
    </div>
</div>
