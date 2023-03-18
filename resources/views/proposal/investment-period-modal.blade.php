<div id="invPeriod_info" class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog"
    aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 id="exampleModalLabel" class="modal-title"><span class="mm">ရင်းနှီးမြှုပ်နှံမှုသက်တမ်း
                    </span><span class="en">Investment Period
                    </span></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" enctype="multipart/form-data">
                <div class="modal-body">
                    <div id="errorInvPeriod"></div>
                    <div class="row">
                        <input type="text" hidden id="invest_id" name="invest_id">

                        <div class="col-12 mt-3">
                            <fieldset class="form-group">
                                <label class="required"><span class="mm">ရင်းနှီးမြုပ်နှံမှုသက်တမ်းနှင့်ပတ်သက်သည့်အချက်အလက်
                                    </span><span class="en">Information of Investment Period </span>
                                </label>
                                <select id="investmentType" class="form-control" name="investmentType">
                                    <option value="">Select</option>
                                    <option data-lang_en="As Per Proposal" data-lang_mm="မူလ" value="0">As Per Proposal</option>
                                    <option data-lang_en="First Time Extenstion" data-lang_mm="ပထမအကြိမ်" value="1">First Time Extenstion</option>
                                    <option data-lang_en="Second Times Extenstion" data-lang_mm="ဒုတိယအကြိမ်" value="2">Second Times Extenstion</option>
                                    <option data-lang_en="Another Extension" data-lang_mm="ထပ်တိုး" value="3">Another Extension</option>
                                </select>
                            </fieldset>
                        </div>
                        <div class="col-6 mt-3">
                            <fieldset class="form-group">
                                <label class="required"><span class="mm">ရင်းနှီးမြှုပ်နှံမှုကာလ (မှ)
                                    </span><span class="en">Investment Start Date</span>
                                </label>
                                <input id="investmentStartDate" type="date" class="form-control mt-2" min="0"
                                    max="100" name="investmentStartDate" oninput="calculateInvLastDate()">
                            </fieldset>
                        </div>
                        <div class="col-6 mt-3">
                            <fieldset class="form-group">
                                <label class="required"><span class="mm">ရင်းနှီးမြှုပ်နှံမှုကာလ(အထိ)
                                    </span><span class="en">Investment End Date</span>
                                </label>
                                <input disabled id="investmentEndDate" type="date" class="form-control mt-2" min="0"
                                    max="100" name="investmentEndDate" >
                            </fieldset>
                        </div>
                        <p class="mt-3"><span class="mm">ရင်းနှီးမြှုပ်နှံမှုသက်တမ်း</span><span
                                class="en">Validity of Permit/Endorsement</span></p>
                        <div class="col-4">
                            <fieldset class="form-group">
                                <label><span class="mm">နှစ်</span><span class="en">Year</span>
                                </label>
                                <input id="invYear" type="number" class="form-control mt-2" name="invYear"
                                    oninput="calculateInvLastDate()">
                            </fieldset>
                        </div>
                        <div class="col-4">
                            <fieldset class="form-group">
                                <label><span class="mm">လ</span><span class="en">Month</span>
                                </label>
                                <input id="invMonth" type="number" class="form-control mt-2" name="invMonth"
                                oninput="calculateInvLastDate()">
                            </fieldset>
                        </div>
                        <div class="col-4">
                            <fieldset class="form-group">
                                <label><span class="mm">ရက်</span><span class="en">Day</span>
                                </label>
                                <input id="invDay" type="number" class="form-control mt-2" name="invDay"
                                oninput="calculateInvLastDate()">
                            </fieldset>
                        </div>
                    </div>
                </div>
                <div class="modal-footer mt-2">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button id="btnSaveInvPeriod" type="submit" class="btn btn-primary">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>
