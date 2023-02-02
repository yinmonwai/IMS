<div id="construction_info" class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
    role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 id="exampleModalLabel" class="modal-title"><span class="mm">တည်ဆောက်ရေးကာလ
                    </span><span class="en">Construction Period
                    </span></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="addConstructionInfo" method="POST" enctype="multipart/form-data">
                <div class="modal-body">
                    <div id="errorConstruction">

                    </div>
                    <div class="row">
                        <div class="col-12 mt-3">
                            <fieldset class="form-group">
                                <label><span class="mm">တည်ဆောက်ရေးကာလနှင့်ပတ်သက်သည့်အချက်အလက်
                                    </span><span class="en">Information of Construction Period </span>
                                </label>
                                <select class="form-control" name="constructionType">
                                    <option value="">Select</option>
                                    <option class="en" value="0">As Per Proposal</option>
                                    <option class="mm" value="0">မူလ</option>
                                    <option class="en" value="1">First Time Extenstion</option>
                                    <option class="mm" value="1">ပထမအကြိမ်</option>
                                    <option class="en" value="2">Second Times Extenstion</option>
                                    <option class="mm" value="2">ဒုတိယအကြိမ်</option>
                                    <option class="en" value="3">Another Extension</option>
                                    <option class="mm" value="3">ထပ်တိုး</option>
                                </select>
                            </fieldset>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-6 mt-3">
                            <fieldset class="form-group">
                                <label><span class="mm">တည်ဆောက်ရေးကာလ (စတင်)
                                    </span><span class="en">Construction Period (Start Date)</span>
                                </label>
                                <input id="conStartDate" type="date" class="form-control mt-2" name="conStartDate"
                                    onchange="calculateConLastDate()">
                            </fieldset>
                        </div>
                        <div class="col-6 mt-3">
                            <fieldset class="form-group">
                                <label><span class="mm">တည်ဆောက်ရေးကာလ (ပြီဆုံး)
                                    </span><span class="en">Construction Period (End Date)</span>
                                </label>
                                <input id="conEndDate" type="date" class="form-control mt-2" readonly
                                    name="conEndDate">
                            </fieldset>
                        </div>

                    </div>
                    <div class="row">
                        <div class="col-4 mt-3">
                            <fieldset class="form-group">
                                <label><span class="mm">တည်ဆောက်ရေးကာလ (နှစ်)
                                    </span><span class="en">Construction Period (In Year)</span>
                                </label>
                                <input id="conYear" type="number" class="form-control mt-2" min="0"
                                    max="100" name="conYear" onchange="calculateConLastDate()">
                            </fieldset>
                        </div>
                        <div class="col-4 mt-3">
                            <fieldset class="form-group">
                                <label><span class="mm">တည်ဆောက်ရေးကာလ (လ)
                                    </span><span class="en">Construction Period (In Month)</span>
                                </label>
                                <input id="conMonth" type="number" class="form-control mt-2" min="0"
                                    max="12" name="conMonth" onchange="calculateConLastDate()">
                            </fieldset>
                        </div>
                        <div class="col-4 mt-3">
                            <fieldset class="form-group">
                                <label><span class="mm">တည်ဆောက်ရေးကာလ (ရက်)
                                    </span><span class="en">Construction Period (In Days)</span>
                                </label>
                                <input id="conDay" type="number" class="form-control mt-2" min="0"
                                    max="31" name="conDay" onchange="calculateConLastDate()">
                            </fieldset>
                        </div>
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button id="constructionPeriodButton" type="submit" class="btn btn-primary">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>
