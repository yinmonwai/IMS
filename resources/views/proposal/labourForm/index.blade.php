@include('proposal.labourForm.modals.employeeInfoModal')

<div id="Labour" class="tabcontent" style="display: block;">
    <h4 class="text-center mt-4" style="text-transform: uppercase;"><span class="mm">ဆောင်ရွက်မည့် ရင်းနှီးမြှုပ်နှံမှု
            ၏ ပထမ (၁၀) နှစ် တွင် ခန့်အပ်ရန် စီစဉ်ထားသောဝန်ထမ်းအင်အား</span><span class="eng"> Employment plan for the
            first initial 10 years of investment</span></h4>
    <br />

    <div class="row">
        <div class="col-12">
            <button type="button" class="btn btn-sm btn-success" id="btnemp" data-bs-toggle="modal"
                data-bs-target="#emp_list">
                <i class="fa fa-plus-circle"></i>
                <span class="mm">အသစ်ထည့်ပါ</span><span class="eng">Add</span>
            </button>
            <div class="form-group">
                <div class="col-md-12" style="overflow-x:scroll;">
                    <div id="InitEmpTbl_wrapper" class="dataTables_wrapper form-inline dt-bootstrap">
                        <div class="row">
                            <div class="col-sm-12">
                                <table class="table table-bordered nowrap dataTable" id="InitEmpTbl"
                                    style="width: 100%; overflow-x: scroll;">
                                    <thead>
                                        <tr>
                                            <th rowspan="3" style="width: 48px;" class="sorting sorting_asc"
                                                tabindex="0" aria-controls="InitEmpTbl" colspan="1"
                                                aria-label="
                                                Action
                                            : activate to sort column descending"
                                                aria-sort="ascending">
                                                <span class="mm">လုပ်ဆောင်ချက်</span> <span
                                                    class="eng">Action</span>
                                            </th>
                                            <th rowspan="3" class="sorting" tabindex="0" aria-controls="InitEmpTbl"
                                                colspan="1"
                                                aria-label="
                                                No.
                                            : activate to sort column ascending"
                                                style="width: 31px;">
                                                <span class="mm">စဉ်</span> <span class="eng">No</span>
                                            </th>
                                            <th rowspan="3" class="sorting" tabindex="0" aria-controls="InitEmpTbl"
                                                colspan="1" style="width: 209px;">
                                                <span class="mm">ဝန်ထမ်းအမျိုးအစား <br> (according to
                                                    ISCO-08)</span> <span class="eng">Employment Classification
                                                    <br>(according to ISCO-08)</span>

                                            </th>
                                            <th colspan="8" style="text-align:center;" rowspan="1"><span
                                                    class="eng">Total Employees in 10 Years </span> <span
                                                    class="mm">ပထမနှစ်အတွက် စုစုပေါင်းဝန်ထမ်း</span></th>
                                        </tr>
                                        <tr>
                                            <th colspan="4" style="text-align:center;" rowspan="1">
                                                <span class="eng">Myanmar citizens </span> <span
                                                    class="mm">မြန်မာနိုင်ငံသား</span>
                                            </th>
                                            <th colspan="4" style="text-align:center;" rowspan="1">
                                                <span class="eng">Foreigners</span> <span
                                                    class="mm">နိုင်ငံခြားသား</span>
                                            </th>
                                        </tr>
                                        <tr>
                                            <th class="sorting" tabindex="0" aria-controls="InitEmpTbl" rowspan="1"
                                                colspan="1" style="width: 50px;">
                                                <span class="eng">Qty <br>(pax) </span> <span
                                                    class="mm">လူအရေအတွက် <br>(pax) </span>
                                            </th>
                                            <th class="sorting" tabindex="0" aria-controls="InitEmpTbl" rowspan="1"
                                                colspan="1" style="width: 100px;">
                                                <span class="eng">Rate of Salary <br>(MMK)</span> <span
                                                    class="mm">လစာနှုန်း ထား <br>(MMK) </span>
                                            </th>
                                            <th class="sorting" tabindex="0" aria-controls="InitEmpTbl" rowspan="1"
                                                colspan="1" style="width: 50px;">
                                                <span class="eng">Permitted Qty <br> </span> <span class="mm">
                                                    <br>(pax) </span>
                                            </th>
                                            <th class="sorting" tabindex="0" aria-controls="InitEmpTbl" rowspan="1"
                                                colspan="1" style="width: 100px;">
                                                <span class="eng">Increase Qty <br></span> <span class="mm">
                                                    <br>(MMK) </span>
                                            </th>
                                            <th class="sorting" tabindex="0" aria-controls="InitEmpTbl"
                                                rowspan="1" colspan="1" style="width: 50px;"><span
                                                    class="eng">Qty <br>(pax) </span> <span
                                                    class="mm">လူအရေအတွက် <br>(pax) </span></th>
                                            <th class="sorting" tabindex="0" aria-controls="InitEmpTbl"
                                                rowspan="1" colspan="1" style="width: 100px;">
                                                <span class="eng">Rate of Salary <br>(USD)</span> <span
                                                    class="mm">လစာနှုန်း ထား <br>(USD) </span>
                                            </th>
                                            <th class="sorting" tabindex="0" aria-controls="InitEmpTbl"
                                                rowspan="1" colspan="1" style="width: 50px;">
                                                <span class="eng">Permitted Qty <br> </span> <span class="mm">
                                                    <br> </span>
                                            </th>
                                            <th class="sorting" tabindex="0" aria-controls="InitEmpTbl"
                                                rowspan="1" colspan="1" style="width: 100px;">
                                                <span class="eng">Increase Qty <br></span> <span class="mm">
                                                    <br> </span>
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody class="empTable">


                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <th colspan="3" rowspan="1">
                                                <span class="mm">
                                                    နှစ်စဉ် စုစုပေါင်းဝန်ထမ်းခန့်ထားမှုနှင့် ပျမ်းမျှလစာ
                                                </span> <span class="eng"> Annual total employment and average
                                                    salary</span>
                                            </th>
                                            <th rowspan="1" colspan="1" id="mmtotal"></th>
                                            <th rowspan="1" colspan="1" class="mmSalary">0</th>
                                            <th rowspan="1" colspan="1 " class="mmTotalPermitted">0</th>
                                            <th rowspan="1" colspan="1" class="mmTotalInc">0</th>
                                            <th rowspan="1" colspan="1" class="forTotal">0</th>
                                            <th rowspan="1" colspan="1" class="forSalary">0</th>
                                            <th rowspan="1" colspan="1 " class="forTotalPermitted">0</th>
                                            <th rowspan="1" colspan="1" class="forTotalInc">0</th>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>


    </div>
    <div class="row">
        <div class="form-group">
            <div class="col-md-12">
                <table class="table table-bordered nowrap" id="EmpTbl" style="width: 100%">
                    <thead>
                        <tr>
                            <th rowspan="2">
                                <span class="mm">နှစ်</span><span class="eng">Year</span>
                            </th>
                            <th colspan="2" style="text-align:center;"><span
                                    class="mm">မြန်မာနိုင်ငံသား</span><span class="eng">Myanmar citizens</span>
                            </th>
                            <th colspan="2" style="text-align:center;">
                                <span class="mm">နိုင်ငံခြားသား</span><span class="eng">Foreigners</span>
                            </th>
                        </tr>
                        <tr>
                            <th>
                                <span class="mm">တိုးမြှင့်</span><span class="eng">Increase</span>
                            </th>
                            <th>
                                <span class="mm">လျှော့ချ</span><span class="eng">Reduce</span>
                            </th>

                            <th>
                                <span class="mm">တိုးမြှင့်</span><span class="eng">Increase</span>
                            </th>
                            <th>
                                <span class="mm">လျှော့ချ</span><span class="eng">Reduce</span>
                            </th>

                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <input value="2" data-val="true"
                                data-val-number="The field YearID must be a number."
                                data-val-required="The YearID field is required." id="estEmp10Yearslist_0__YearID"
                                name="estEmp10Yearslist[0].YearID" type="hidden">
                            <td>
                                <span class="mm">ပထမနှစ်</span> <span class="eng">
                                    1<sup>st</sup> Year </span>

                            </td>

                            <td>
                                <input class="form-control" data-val="true"
                                    data-val-number="The field MMNoOfInc must be a number."
                                    id="estEmp10Yearslist_0__MMNoOfInc" max="999999999999999" min="0"
                                    name="estEmp10Yearslist[0].MMNoOfInc" tabindex="40" type="number"
                                    value="">
                            </td>
                            <td>
                                <input class="form-control" data-val="true"
                                    data-val-number="The field MMNoOfDec must be a number."
                                    id="estEmp10Yearslist_0__MMNoOfDec" max="999999999999999" min="0"
                                    name="estEmp10Yearslist[0].MMNoOfDec" tabindex="41" type="number"
                                    value="">
                            </td>

                            <td><input class="form-control" data-val="true"
                                    data-val-number="The field ForeignNoOfInc must be a number."
                                    id="estEmp10Yearslist_0__ForeignNoOfInc" max="999999999999999" min="0"
                                    name="estEmp10Yearslist[0].ForeignNoOfInc" tabindex="43" type="number"
                                    value=""></td>
                            <td><input class="form-control" data-val="true"
                                    data-val-number="The field ForeignNoOfDec must be a number."
                                    id="estEmp10Yearslist_0__ForeignNoOfDec" max="999999999999999" min="0"
                                    name="estEmp10Yearslist[0].ForeignNoOfDec" tabindex="44" type="number"
                                    value=""></td>


                        </tr>
                        <tr>
                            <input value="2" data-val="true"
                                data-val-number="The field YearID must be a number."
                                data-val-required="The YearID field is required." id="estEmp10Yearslist_0__YearID"
                                name="estEmp10Yearslist[0].YearID" type="hidden">
                            <td>
                                <span class="mm">ဒုတိယနှစ်</span> <span class="eng">
                                    2<sup>nd</sup> Year </span>

                            </td>

                            <td>
                                <input class="form-control" data-val="true"
                                    data-val-number="The field MMNoOfInc must be a number."
                                    id="estEmp10Yearslist_0__MMNoOfInc" max="999999999999999" min="0"
                                    name="estEmp10Yearslist[0].MMNoOfInc" tabindex="40" type="number"
                                    value="">
                            </td>
                            <td>
                                <input class="form-control" data-val="true"
                                    data-val-number="The field MMNoOfDec must be a number."
                                    id="estEmp10Yearslist_0__MMNoOfDec" max="999999999999999" min="0"
                                    name="estEmp10Yearslist[0].MMNoOfDec" tabindex="41" type="number"
                                    value="">
                            </td>

                            <td><input class="form-control" data-val="true"
                                    data-val-number="The field ForeignNoOfInc must be a number."
                                    id="estEmp10Yearslist_0__ForeignNoOfInc" max="999999999999999" min="0"
                                    name="estEmp10Yearslist[0].ForeignNoOfInc" tabindex="43" type="number"
                                    value=""></td>
                            <td><input class="form-control" data-val="true"
                                    data-val-number="The field ForeignNoOfDec must be a number."
                                    id="estEmp10Yearslist_0__ForeignNoOfDec" max="999999999999999" min="0"
                                    name="estEmp10Yearslist[0].ForeignNoOfDec" tabindex="44" type="number"
                                    value=""></td>


                        </tr>
                        <tr>
                            <input value="3" data-val="true"
                                data-val-number="The field YearID must be a number."
                                data-val-required="The YearID field is required." id="estEmp10Yearslist_1__YearID"
                                name="estEmp10Yearslist[1].YearID" type="hidden">
                            <td>
                                <span class="mm">တတိယနှစ်</span> <span class="eng">
                                    3<sup>rd</sup> Year </span>
                            </td>
                            <td><input class="form-control" data-val="true"
                                    data-val-number="The field MMNoOfInc must be a number."
                                    id="estEmp10Yearslist_1__MMNoOfInc" max="999999999999999" min="0"
                                    name="estEmp10Yearslist[1].MMNoOfInc" tabindex="46" type="number"
                                    value=""></td>
                            <td><input class="form-control" data-val="true"
                                    data-val-number="The field MMNoOfDec must be a number."
                                    id="estEmp10Yearslist_1__MMNoOfDec" max="999999999999999" min="0"
                                    name="estEmp10Yearslist[1].MMNoOfDec" tabindex="47" type="number"
                                    value=""></td>

                            <td><input class="form-control" data-val="true"
                                    data-val-number="The field ForeignNoOfInc must be a number."
                                    id="estEmp10Yearslist_1__ForeignNoOfInc" max="999999999999999" min="0"
                                    name="estEmp10Yearslist[1].ForeignNoOfInc" tabindex="49" type="number"
                                    value=""></td>
                            <td><input class="form-control" data-val="true"
                                    data-val-number="The field ForeignNoOfDec must be a number."
                                    id="estEmp10Yearslist_1__ForeignNoOfDec" max="999999999999999" min="0"
                                    name="estEmp10Yearslist[1].ForeignNoOfDec" tabindex="50" type="number"
                                    value=""></td>

                        </tr>
                        <tr>
                            <input value="4" data-val="true"
                                data-val-number="The field YearID must be a number."
                                data-val-required="The YearID field is required." id="estEmp10Yearslist_2__YearID"
                                name="estEmp10Yearslist[2].YearID" type="hidden">
                            <td>
                                <span class="mm">စတုထ္ထနှစ်</span> <span class="eng">
                                    4<sup>th</sup> Year </span>
                            </td>
                            <td><input class="form-control" data-val="true"
                                    data-val-number="The field MMNoOfInc must be a number."
                                    id="estEmp10Yearslist_2__MMNoOfInc" max="999999999999999" min="0"
                                    name="estEmp10Yearslist[2].MMNoOfInc" tabindex="52" type="number"
                                    value=""></td>
                            <td><input class="form-control" data-val="true"
                                    data-val-number="The field MMNoOfDec must be a number."
                                    id="estEmp10Yearslist_2__MMNoOfDec" max="999999999999999" min="0"
                                    name="estEmp10Yearslist[2].MMNoOfDec" tabindex="53" type="number"
                                    value=""></td>

                            <td><input class="form-control" data-val="true"
                                    data-val-number="The field ForeignNoOfInc must be a number."
                                    id="estEmp10Yearslist_2__ForeignNoOfInc" max="999999999999999" min="0"
                                    name="estEmp10Yearslist[2].ForeignNoOfInc" tabindex="55" type="number"
                                    value=""></td>
                            <td><input class="form-control" data-val="true"
                                    data-val-number="The field ForeignNoOfDec must be a number."
                                    id="estEmp10Yearslist_2__ForeignNoOfDec" max="999999999999999" min="0"
                                    name="estEmp10Yearslist[2].ForeignNoOfDec" tabindex="56" type="number"
                                    value=""></td>

                        </tr>
                        <tr>
                            <input value="5" data-val="true"
                                data-val-number="The field YearID must be a number."
                                data-val-required="The YearID field is required." id="estEmp10Yearslist_3__YearID"
                                name="estEmp10Yearslist[3].YearID" type="hidden">
                            <td>
                                <span class="mm">ပဥ္စမနှစ်</span> <span class="eng">
                                    5<sup>th</sup> Year </span>
                            </td>
                            <td><input class="form-control" data-val="true"
                                    data-val-number="The field MMNoOfInc must be a number."
                                    id="estEmp10Yearslist_3__MMNoOfInc" max="999999999999999" min="0"
                                    name="estEmp10Yearslist[3].MMNoOfInc" tabindex="58" type="number"
                                    value=""></td>
                            <td><input class="form-control" data-val="true"
                                    data-val-number="The field MMNoOfDec must be a number."
                                    id="estEmp10Yearslist_3__MMNoOfDec" max="999999999999999" min="0"
                                    name="estEmp10Yearslist[3].MMNoOfDec" tabindex="59" type="number"
                                    value=""></td>

                            <td><input class="form-control" data-val="true"
                                    data-val-number="The field ForeignNoOfInc must be a number."
                                    id="estEmp10Yearslist_3__ForeignNoOfInc" max="999999999999999" min="0"
                                    name="estEmp10Yearslist[3].ForeignNoOfInc" tabindex="61" type="number"
                                    value=""></td>
                            <td><input class="form-control" data-val="true"
                                    data-val-number="The field ForeignNoOfDec must be a number."
                                    id="estEmp10Yearslist_3__ForeignNoOfDec" max="999999999999999" min="0"
                                    name="estEmp10Yearslist[3].ForeignNoOfDec" tabindex="62" type="number"
                                    value=""></td>

                        </tr>
                        <tr>
                            <input value="6" data-val="true"
                                data-val-number="The field YearID must be a number."
                                data-val-required="The YearID field is required." id="estEmp10Yearslist_4__YearID"
                                name="estEmp10Yearslist[4].YearID" type="hidden">
                            <td>
                                <span class="mm">ဆဌမနှစ်</span> <span class="eng">
                                    6<sup>th</sup> Year </span>
                            </td>
                            <td><input class="form-control" data-val="true"
                                    data-val-number="The field MMNoOfInc must be a number."
                                    id="estEmp10Yearslist_4__MMNoOfInc" max="999999999999999" min="0"
                                    name="estEmp10Yearslist[4].MMNoOfInc" tabindex="64" type="number"
                                    value=""></td>
                            <td><input class="form-control" data-val="true"
                                    data-val-number="The field MMNoOfDec must be a number."
                                    id="estEmp10Yearslist_4__MMNoOfDec" max="999999999999999" min="0"
                                    name="estEmp10Yearslist[4].MMNoOfDec" tabindex="65" type="number"
                                    value=""></td>

                            <td><input class="form-control" data-val="true"
                                    data-val-number="The field ForeignNoOfInc must be a number."
                                    id="estEmp10Yearslist_4__ForeignNoOfInc" max="999999999999999" min="0"
                                    name="estEmp10Yearslist[4].ForeignNoOfInc" tabindex="67" type="number"
                                    value=""></td>
                            <td><input class="form-control" data-val="true"
                                    data-val-number="The field ForeignNoOfDec must be a number."
                                    id="estEmp10Yearslist_4__ForeignNoOfDec" max="999999999999999" min="0"
                                    name="estEmp10Yearslist[4].ForeignNoOfDec" tabindex="68" type="number"
                                    value=""></td>

                        </tr>
                        <tr>
                            <input value="7" data-val="true"
                                data-val-number="The field YearID must be a number."
                                data-val-required="The YearID field is required." id="estEmp10Yearslist_5__YearID"
                                name="estEmp10Yearslist[5].YearID" type="hidden">
                            <td>
                                <span class="mm">သတ္တမနှစ်</span> <span class="eng">
                                    7<sup>th</sup> Year </span>
                            </td>
                            <td><input class="form-control" data-val="true"
                                    data-val-number="The field MMNoOfInc must be a number."
                                    id="estEmp10Yearslist_5__MMNoOfInc" max="999999999999999" min="0"
                                    name="estEmp10Yearslist[5].MMNoOfInc" tabindex="70" type="number"
                                    value=""></td>
                            <td><input class="form-control" data-val="true"
                                    data-val-number="The field MMNoOfDec must be a number."
                                    id="estEmp10Yearslist_5__MMNoOfDec" max="999999999999999" min="0"
                                    name="estEmp10Yearslist[5].MMNoOfDec" tabindex="71" type="number"
                                    value=""></td>

                            <td><input class="form-control" data-val="true"
                                    data-val-number="The field ForeignNoOfInc must be a number."
                                    id="estEmp10Yearslist_5__ForeignNoOfInc" max="999999999999999" min="0"
                                    name="estEmp10Yearslist[5].ForeignNoOfInc" tabindex="73" type="number"
                                    value=""></td>
                            <td><input class="form-control" data-val="true"
                                    data-val-number="The field ForeignNoOfDec must be a number."
                                    id="estEmp10Yearslist_5__ForeignNoOfDec" max="999999999999999" min="0"
                                    name="estEmp10Yearslist[5].ForeignNoOfDec" tabindex="74" type="number"
                                    value=""></td>

                        </tr>
                        <tr>
                            <input value="8" data-val="true"
                                data-val-number="The field YearID must be a number."
                                data-val-required="The YearID field is required." id="estEmp10Yearslist_6__YearID"
                                name="estEmp10Yearslist[6].YearID" type="hidden">
                            <td>
                                <span class="mm">အဋ္ဌမနှစ်</span>
                                <span class="eng">
                                    8<sup>th</sup> Year </span>
                            </td>
                            <td><input class="form-control" data-val="true"
                                    data-val-number="The field MMNoOfInc must be a number."
                                    id="estEmp10Yearslist_6__MMNoOfInc" max="999999999999999" min="0"
                                    name="estEmp10Yearslist[6].MMNoOfInc" tabindex="76" type="number"
                                    value=""></td>
                            <td><input class="form-control" data-val="true"
                                    data-val-number="The field MMNoOfDec must be a number."
                                    id="estEmp10Yearslist_6__MMNoOfDec" max="999999999999999" min="0"
                                    name="estEmp10Yearslist[6].MMNoOfDec" tabindex="77" type="number"
                                    value=""></td>

                            <td><input class="form-control" data-val="true"
                                    data-val-number="The field ForeignNoOfInc must be a number."
                                    id="estEmp10Yearslist_6__ForeignNoOfInc" max="999999999999999" min="0"
                                    name="estEmp10Yearslist[6].ForeignNoOfInc" tabindex="79" type="number"
                                    value=""></td>
                            <td><input class="form-control" data-val="true"
                                    data-val-number="The field ForeignNoOfDec must be a number."
                                    id="estEmp10Yearslist_6__ForeignNoOfDec" max="999999999999999" min="0"
                                    name="estEmp10Yearslist[6].ForeignNoOfDec" tabindex="80" type="number"
                                    value=""></td>

                        </tr>
                        <tr>
                            <input value="9" data-val="true"
                                data-val-number="The field YearID must be a number."
                                data-val-required="The YearID field is required." id="estEmp10Yearslist_7__YearID"
                                name="estEmp10Yearslist[7].YearID" type="hidden">
                            <td>
                                <span class="mm">နဝမနှစ်</span> <span class="eng">
                                    9<sup>th</sup> Year </span>
                            </td>
                            <td><input class="form-control" data-val="true"
                                    data-val-number="The field MMNoOfInc must be a number."
                                    id="estEmp10Yearslist_7__MMNoOfInc" max="999999999999999" min="0"
                                    name="estEmp10Yearslist[7].MMNoOfInc" tabindex="82" type="number"
                                    value=""></td>
                            <td><input class="form-control" data-val="true"
                                    data-val-number="The field MMNoOfDec must be a number."
                                    id="estEmp10Yearslist_7__MMNoOfDec" max="999999999999999" min="0"
                                    name="estEmp10Yearslist[7].MMNoOfDec" tabindex="83" type="number"
                                    value=""></td>

                            <td><input class="form-control" data-val="true"
                                    data-val-number="The field ForeignNoOfInc must be a number."
                                    id="estEmp10Yearslist_7__ForeignNoOfInc" max="999999999999999" min="0"
                                    name="estEmp10Yearslist[7].ForeignNoOfInc" tabindex="85" type="number"
                                    value=""></td>
                            <td><input class="form-control" data-val="true"
                                    data-val-number="The field ForeignNoOfDec must be a number."
                                    id="estEmp10Yearslist_7__ForeignNoOfDec" max="999999999999999" min="0"
                                    name="estEmp10Yearslist[7].ForeignNoOfDec" tabindex="86" type="number"
                                    value=""></td>

                        </tr>
                        <tr>
                            <input value="10" data-val="true"
                                data-val-number="The field YearID must be a number."
                                data-val-required="The YearID field is required." id="estEmp10Yearslist_8__YearID"
                                name="estEmp10Yearslist[8].YearID" type="hidden">
                            <td>
                                <span class="mm">ဒသမနှစ်</span> <span class="eng">
                                    10<sup>th</sup> Year </span>
                            </td>
                            <td><input class="form-control" data-val="true"
                                    data-val-number="The field MMNoOfInc must be a number."
                                    id="estEmp10Yearslist_8__MMNoOfInc" max="999999999999999" min="0"
                                    name="estEmp10Yearslist[8].MMNoOfInc" tabindex="88" type="number"
                                    value=""></td>
                            <td><input class="form-control" data-val="true"
                                    data-val-number="The field MMNoOfDec must be a number."
                                    id="estEmp10Yearslist_8__MMNoOfDec" max="999999999999999" min="0"
                                    name="estEmp10Yearslist[8].MMNoOfDec" tabindex="89" type="number"
                                    value=""></td>

                            <td><input class="form-control" data-val="true"
                                    data-val-number="The field ForeignNoOfInc must be a number."
                                    id="estEmp10Yearslist_8__ForeignNoOfInc" max="999999999999999" min="0"
                                    name="estEmp10Yearslist[8].ForeignNoOfInc" tabindex="91" type="number"
                                    value=""></td>
                            <td><input class="form-control" data-val="true"
                                    data-val-number="The field ForeignNoOfDec must be a number."
                                    id="estEmp10Yearslist_8__ForeignNoOfDec" max="999999999999999" min="0"
                                    name="estEmp10Yearslist[8].ForeignNoOfDec" tabindex="92" type="number"
                                    value=""></td>

                        </tr>
                    </tbody>

                </table>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="form-group">
            <div class="col-md-12">
                <table class="table table-bordered nowrap" id="Form2Tbl" style="width: 100%">
                    <thead>
                        <tr>
                            <th></th>
                            <th>
                                <span class="mm">မြန်မာနိုင်ငံသား</span> <span class="eng">Myanmar
                                    citizens</span>
                            </th>
                            <th>
                                <span class="mm">နိုင်ငံခြားသား</span> <span class="eng">Foreigner </span>
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><span class="mm">အမြင့်ဆုံးလစာ</span> <span class="eng">The Highest Salary
                                </span></td>
                            <td>
                                <div class="row">
                                    <div class="col-8">
                                        <input class="form-control" data-val="true"
                                            data-val-number="The field MinSalaryMM must be a number." id="MinSalaryMM"
                                            max="999999999999999" min="0" name="MinSalaryMM" tabindex="98"
                                            type="number" value="">
                                    </div>
                                    <div class="col-4">
                                        <select class="form-control input-sm tblselect2 select2-hidden-accessible"
                                            id="MinSalaryMMCurrency" name="MinSalaryMMCurrency" tabindex="-1"
                                            aria-hidden="true">
                                            <option value="MMK">MMK</option>
                                            <option value="USD">USD</option>
                                        </select>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="row">
                                    <div class="col-8">
                                        <input class="form-control" data-val="true"
                                            data-val-number="The field MinSalaryMM must be a number." id="MinSalaryMM"
                                            max="999999999999999" min="0" name="MinSalaryMM" tabindex="98"
                                            type="number" value="">
                                    </div>
                                    <div class="col-4">
                                        <select class="form-control input-sm tblselect2 select2-hidden-accessible"
                                            id="MinSalaryMMCurrency" name="MinSalaryMMCurrency" tabindex="-1"
                                            aria-hidden="true">
                                            <option value="MMK">MMK</option>
                                            <option value="USD">USD</option>
                                        </select>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td> <span class="mm">အနိမ့်ဆုံးလစာ </span> <span class="eng">The Lowest
                                    Salary</span></td>
                            <td>
                                <div class="row">
                                    <div class="col-8">
                                        <input class="form-control" data-val="true"
                                            data-val-number="The field MinSalaryMM must be a number." id="MinSalaryMM"
                                            max="999999999999999" min="0" name="MinSalaryMM" tabindex="98"
                                            type="number" value="">
                                    </div>
                                    <div class="col-4">
                                        <select class="form-control input-sm tblselect2 select2-hidden-accessible"
                                            id="MinSalaryMMCurrency" name="MinSalaryMMCurrency" tabindex="-1"
                                            aria-hidden="true">
                                            <option value="MMK">MMK</option>
                                            <option value="USD">USD</option>
                                        </select>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="row">
                                    <div class="col-8">
                                        <input class="form-control" data-val="true"
                                            data-val-number="The field MinSalaryMM must be a number." id="MinSalaryMM"
                                            max="999999999999999" min="0" name="MinSalaryMM" tabindex="98"
                                            type="number" value="">
                                    </div>
                                    <div class="col-4">
                                        <select class="form-control input-sm tblselect2 select2-hidden-accessible"
                                            id="MinSalaryMMCurrency" name="MinSalaryMMCurrency" tabindex="-1"
                                            aria-hidden="true">
                                            <option value="MMK">MMK</option>
                                            <option value="USD">USD</option>
                                        </select>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
