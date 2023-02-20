<div id="transfer_info" class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog"
    aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 id="exampleModalLabel" class="modal-title"><span class="mm">နိုင်ငံခြား
                        မတည်ငွေရင်းပေးပို့သည်အချက်အလက်
                    </span><span class="en">Foreign Capital Transfer Information </span></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="addCapitalinfo" method="POST" enctype="multipart/form-data">
                <div class="modal-body">
                    <ul id="errorTransfer">

                    </ul>
                    <div class="row">
                        <div class="col-4 form-group">
                            <fieldset class="form-group">
                                <label><span class="mm">ပေးပို့သူအမျိုးအစား</span> <span class="en">Type of
                                        Transferee</span></label>
                                <select class="form-control" name="TransfereeType">
                                    <option value="">Select</option>
                                    <option value="Bank">Bank</option>
                                    <option value="Company">Company</option>
                                </select>
                            </fieldset>
                        </div>
                        <div class="col-4 form-group">
                            <fieldset class="form-group">
                                <label><span class="mm">ပေးပို့သူအမည်</span> <span class="en"> Transferee
                                        Name</span></label>
                                <input class="form-control" name="TransfereeName">
                            </fieldset>
                        </div>
                        <div class="col-4 form-group">
                            <fieldset class="form-group">
                                <label><span class="mm">ပမာဏ(အမေရိကန်ဒေါ်လာ)</span> <span class="en">Amount
                                        (In USD)</span></label>
                                <input step="0.001" type="number" class="form-control" name="amount">
                            </fieldset>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>
