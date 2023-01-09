@include('proposal.machineWithTaxForm.modals.machineAddModal')

<div id="machinewithtax" class="tabcontent">
    <h4 class="text-center mt-4" style="text-transform: uppercase;">
        <span class="mm">အခွန်ပေးဆောင်၍ တင်သွင်းသည့် စက်ပစ္စည်းနှင့် စက်ကိရိယာများစာရင်း</span> <span
            class="eng">List of machines and equipment imported with tax</span>
    </h4>
    <br />

    <div class="row">

        <div class="col-md-12 mt-3">
            <span class="mm">ပြည်ပဝယ်ယူမှု</span><span class="eng"> Foreign Purchase</span>
            <br>
            <button type="button" class="btn btn-sm btn-success mt-3" data-bs-toggle="modal"
                data-bs-target="#machinewith_tax"><i class="fa fa-plus-circle"></i> <span
                    class="mm">အသစ်ထည့်ပါ</span><span class="eng">Add</span></button>
            <div class="form-group row">
                <div class="col-md-12" style="overflow-x:scroll;">
                    <div id="DirectorTbl_wrapper" class="dataTables_wrapper form-inline dt-bootstrap no-footer">
                        <div class="row">
                            <div class="col-sm-12">
                                <table class="table table-bordered nowrap" id="ForeignFTaxMachineTbl"
                                    style="width: 100%; overflow-x: scroll">
                                    <thead>
                                        <tr>
                                            <th style="width:10%"> <span class="mm">လုပ်ဆောင်ချက် </span> <span
                                                    class="eng">Action</span></th>
                                            <th> <span class="mm">စဉ် </span> <span class="eng">No.</span> </th>
                                            <th><span class="mm"> HS Code</span> <span class="eng">HS Code
                                                </span></th>
                                            <th> <span class="mm">ရေတွက် </span> <span class="eng">Unit</span>
                                            </th>
                                            <th> <span class="mm"> တစ်ခုချင်းတန်ဖိုး </span> <span
                                                    class="eng">Unit Price (1 item)</span></th>
                                            <th><span class="mm">အရေအတွက် </span> <span class="eng">Quantity
                                                </span></th>
                                            <th> <span class="mm">စုစုပေါင်း တန်ဖိုး </span> <span
                                                    class="eng">Total Value</span></th>
                                            <th> <span class="mm"> ဝယ်ယူမည့် နိုင်ငံ/ နိုင်ငံများ</span> <span
                                                    class="eng">Country(s) procured from</span></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td colspan="8" style="text-align:center">No data.</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
