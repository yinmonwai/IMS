<div id="export_country" class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog"
    aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><span class="mm">တင်ပို့မည့်နိုင်ငံ (များ)
                    </span><span class="en"> Export to Country </span></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <ul id="errorExport">

                </ul>
                <div class="row mt-2">
                    <div class="col-12">
                        <label class="modallabel col-md-12" style="padding:0px;"><span
                                class="mm">တင်ပို့သည့်နိုင်ငံ</span><span class="en">Export Country
                            </span></label>
                        <select class="form-control exportCountry mt-2">
                            <option value="">Select</option>
                            @foreach ($countries as $country)
                                <option value="{{ $country->id }}"> {{ $country->CountryName }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary addExportCountry">Save Changes</button>
            </div>
        </div>
    </div>
</div>
