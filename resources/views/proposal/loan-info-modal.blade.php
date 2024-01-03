<div id="loan_info" class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog"
    aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 id="exampleModalLabel" class="modal-title"><span class="mm">ချေးငွေဆိုင်ရာအချက်အလက်
                    </span><span class="en">Loan Information </span></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="addTransferInfo" method="POST" enctype="multipart/form-data">
                <div class="modal-body">
                    <div id="errorLoan">

                    </div>
                    <input type="hidden" id="loanId" name="loanId">
                    <div class="row">
                        <div class="col-6 form-group">
                            <fieldset class="form-group">
                                <label class="required"><span class="mm">ချေးငွေအမျိုးအစား</span> <span class="en">Loan
                                        Type</span></label>
                                <select class="form-control loanType" name="loanType" id="loanType">
                                    <option value="">Select</option>
                                    @foreach ($loanType as $result)
                                        <option value="{{ $result->id }}">{{ $result->name }}</option>
                                    @endforeach
                                </select>
                            </fieldset>
                        </div>
                        <div class="col-6 form-group">
                            <fieldset class="form-group">
                                <label class="required"><span class="mm">ပြည်တွင်း/ပြည်ပချေးငွေ</span> <span
                                        class="en">Foreign/Local Loan</span></label>
                                <select class="form-control" name="loanInfo" id="loanInfo">
                                    <option value="">Select</option>
                                    <option value="Local">Local</option>
                                    <option value="Foreign">Foreign</option>
                                </select>
                            </fieldset>
                        </div>

                    </div>
                    <div class="row mt-3">
                        <div class="col-6 form-group">
                            <fieldset class="form-group">
                                <label class="required"><span class="mm">ချေးယူမည့်အဖွဲ့အစည်း</span> <span class="en">Name of
                                        Lender</span></label>
                                <input class="form-control" name="loanOrg" id="loanOrg">
                            </fieldset>
                        </div>
                        <div class="col-6 form-group">
                            <fieldset class="form-group">
                                <label class="required">
                                    <span class="mm">ချေးယူသည့် နိုင်ငံ</span>
                                    <span class="en">Creditor's Country</span>
                                </label>
                                <select id="loancountry" class="form-control loancountry" name="loancountry">
                                    <option value="">Select</option>
                                    @foreach ($countries as $result)
                                        <option value="{{ $result->id }}">{{ $result->CountryName }}</option>
                                    @endforeach
                                </select>
                            </fieldset>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-6 form-group">
                            <fieldset class="form-group">
                                <label class="required">
                                    <span class="mm">အကြွေးရှင်နှင့် ဆက်နွယ်မှု</span>
                                    <span class="en">Relationship with Creditor</span>
                                </label>
                                <select id="creditorRelation" class="form-control creditorRelation" name="creditorRelation">
                                    <option value="">Select</option>
                                    @foreach ($creditorRelations as $result)
                                        <option value="{{ $result->id }}">{{ $result->creditor_relation_en }}</option>
                                    @endforeach
                                </select>
                            </fieldset>
                        </div>
                        <div class="col-6 form-group">
                            <fieldset class="form-group">
                                <label class="required">
                                    <span class="mm">ချေးယူသည့် ကာလအမျိုး အစား</span>
                                    <span class="en">Term Range</span>
                                </label>
                                <select id="loanTermRange" class="form-control loanTermRange" name="loanTermRange">
                                    <option value="">Select</option>
                                    @foreach ($termranges as $result)
                                        <option value="{{ $result->id }}">{{ $result->termrange_en }}</option>
                                    @endforeach
                                </select>
                            </fieldset>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-4 form-group">
                            <fieldset class="form-group">
                                <label class="required"><span class="mm">အတိုးနှုန်း</span> <span class="en">Interest Rate
                                        per annum</span></label>
                                <input step="0.001" type="number" class="form-control" name="loanInterest" id="loanInterest">
                            </fieldset>
                        </div>
                        <div class="col-5 form-group">
                            <fieldset class="form-group">
                                <label class="required"><span class="mm">ချေးငွေပမာဏ</span> <span class="en">Loan
                                        Amount</span></label>
                                <input step="0.001" type="number" class="form-control" name="loanAmount" id="loanAmount">
                            </fieldset>
                        </div>
                        <div class="col-3 form-group">
                            <label class="required"><span class="mm">ငွေကြေး</span><span class="en">Currency</span></label>
                            <select id="reinvestCurrency" class="form-control form-select" name="loanCurrency">
                                <option value="">Select</option>
                                @foreach ($currencies as $val)
                                    <option value="{{ $val->id }}">{{ $val->type }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div id="radiobuttonloan" class="mt-3">
                        <h6><span class="mm">ပြန်လည်ပေးဆပ်မည့်အစီအစဉ်ပါဝင်သည့် ချေးငွေစာချုပ် ရှိ/မရှိ</span>
                            <span class="en">Have Loan Agreement including Repayment schedule ?(Yes/No)</span>
                        </h6>
                        <div class="form-check form-check-inline">
                            <input id="loanYes" class="form-check-input" type="radio" name="loanRadio"
                                value="option1">
                            <label class="form-check-label" for="loanYes">Yes</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input id="loanNo" class="form-check-input" type="radio" name="loanRadio"
                                value="option2" checked>
                            <label class="form-check-label" for="loanNo">No</label>
                        </div>
                        <div class="row loanAttach">
                            <div class="col-10 form-group">
                                <fieldset class="form-group">
                                    <label class="required"><span class="mm">ပြန်လည်ပေးဆပ်မည့်အစီအစဉ်ပါဝင်သည့်
                                            ချေးငွေစာချုပ်</span> <span class="en">Loan Agreement including
                                            Repayment schedule</span></label>
                                    <input id="file" type="file" class="form-control" name="loanAtt" accept="application/pdf">
                                </fieldset>
                            </div>
                            <div id="attachView" class="col-1 mt-4">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button id="loanInformationButton" type="submit" class="btn btn-primary">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>
