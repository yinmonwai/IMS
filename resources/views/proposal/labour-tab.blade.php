<div id="Labour" class="tabcontent">
    <h4 class="mt-2 text-center" style="text-transform: uppercase;">
        <span class="mm">
            ဆောင်ရွက်မည့် ရင်းနှီးမြှုပ်နှံမှု၏ ပထမ (၁၀) နှစ်တွင် ခန့်အပ်ရန် စီစဉ်ထားသောဝန်ထမ်းအင်အား
        </span>
        <span class="en">Employment plan for the first initial 10 years of investment</span>
    </h4>
    <br />
    <div class="row">
        <div class="col-md-12">
            <button id="btnemp" type="button"
                class="btn btn-sm btn-success {{ $profile->status == 2 ? 'd-none' : '' }}" data-bs-toggle="modal"
                data-bs-target="#emp_list">
                <i class="fa fa-plus-circle"></i>
                <span class="mm">အသစ်ထည့်ပါ</span><span class="en">Add</span>
            </button>
        </div>

        @php
            $permittedList = DB::table('proposal_employees')
                ->where('user_id', Auth::user()->id)
                ->where('labourType_id', 1)
                ->sum('PermittedList');

            $appointed = DB::table('appointed_labour_openings')
                ->where('user_id', Auth::user()->id)
                ->where('finish', 'yes')
                ->count();
        @endphp
        <div class="{{ $profile->status == 2 ? 'd-none' : '' }}">
            <a class="btn btn-success btn-sm {{ $profile->status != 2 || $permittedList <= $appointed ? 'd-none' : '' }}"
                style="float: right" href="{{ route('applyOpeningLabour') }}">Add Appointed
                Employee</a>
        </div>
        <div class="col-md-12" style="overflow-x:scroll;">
            <div class="dataTables_wrapper form-inline dt-bootstrap">
                <table id="InitEmpTbl" class="table-bordered nowrap table text-center"
                    style="width: 100%; overflow-x: scroll;">
                    <thead>
                        <tr>
                            <th rowspan="3" class="sorting sorting_asc {{ $profile->status == 2 ? 'd-none' : '' }}">
                                <span class="mm">လုပ်ဆောင်ချက်</span> <span class="en">Action</span>
                            </th>
                            <th rowspan="3" class="sorting" colspan="1">
                                <span class="mm">စဉ်</span> <span class="en">No</span>
                            </th>
                            <th rowspan="3" class="sorting" tabindex="0" aria-controls="InitEmpTbl" colspan="1">
                                <span class="mm">ဝန်ထမ်းအမျိုးအစား <br> (according to
                                    ISCO-08)</span> <span class="en">Employment Classification
                                    <br>(according to ISCO-08)</span>
                            </th>
                            <th colspan="8" style="text-align:center;" rowspan="1"><span class="en">Maximum
                                    Employees in 10 Years </span> <span class="mm">၁၀နှစ်အတွင်းအများဆုံးခန့်ထားမည့်
                                    စုစုပေါင်းဝန်ထမ်း</span></th>
                        </tr>
                        <tr>
                            <th colspan="4" style="text-align:center;" rowspan="1">
                                <span class="en">Local Staff </span> <span class="mm">မြန်မာနိုင်ငံသား</span>
                            </th>
                            <th colspan="4" style="text-align:center;" rowspan="1">
                                <span class="en">Expatriates</span> <span class="mm">နိုင်ငံခြားသား</span>
                            </th>
                        </tr>
                        <tr>
                            <th style="width: 50px;text-align:center;">
                                <span class="en">MIC Approved Quantity </span> <span
                                    class="mm">အဆိုပြုချက်ပါအရေအတွက် </span>
                            </th>
                            <th style="width: 100px;text-align:center;">
                                <span class="en">Rate of Salary Per Month <br>(MMK)</span> <span
                                    class="mm">ပျမ်းမျှလစာနှုန်းထား <br>(MMK) </span>
                            </th>
                            <th style="width: 50px;text-align:center;">
                                <span class="en">Appointed Employees </span> <span
                                    class="mm">ခန့်ထားပြီး၀န်ထမ်းအရေအတွက် </span>
                            </th>
                            <th style="width: 100px;text-align:center;">
                                <span class="en">Increased Employees </span> <span
                                    class="mm">တိုးမြှင့်ပြီး၀န်ထမ်းအရေအတွက် </span>
                            </th>
                            <th style="width: 50px;text-align:center;">
                                <span class="en">MIC Approved Quantity </span> <span
                                    class="mm">အဆိုပြုချက်ပါအရေအတွက် </span>
                            </th>
                            <th style="width: 100px;text-align:center;">
                                <span class="en">Rate of Salary Per Month <br>(USD)</span> <span
                                    class="mm">ပျမ်းမျှလစာနှုန်းထား <br>(USD) </span>
                            </th>
                            <th style="width: 50px;text-align:center;">
                                <span class="en">Appointed Employees </span> <span
                                    class="mm">ခန့်ထားပြီး၀န်ထမ်းအရေအတွက် </span>
                            </th>
                            <th style="width: 100px;text-align:center;">
                                <span class="en">Increased Employees </span> <span
                                    class="mm">တိုးမြှင့်ပြီး၀န်ထမ်းအရေအတွက် </span>
                            </th>

                        </tr>
                    </thead>
                    <tbody class="empTable">

                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="3" rowspan="1" class="text-center">
                                <span class="mm">
                                    စုစုပေါင်း
                                </span> <span class="en">Total </span>
                            </th>
                            <th rowspan="1" colspan="1" style="border-color: white;" class="mmtotal"></th>
                            <th rowspan="1" colspan="1"></th>
                            <th rowspan="1" colspan="1" class="mmPermit"></th>
                            <th rowspan="1" colspan="1" class="mmIncrease"></th>

                            <th rowspan="1" colspan="1" style="border-color: white;" class="forTotal"></th>
                            <th rowspan="1" colspan="1"></th>
                            <th rowspan="1" colspan="1" class="forPermit"></th>
                            <th rowspan="1" colspan="1" class="forIncrease"></th>

                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
        <div class="col-md-12 pt-3">
            <h6 class="mt-2"> <span class="mm">မူလအဆိုပြုချက်နှင့်ခန့်ထားပြီးစာရင်း</span>
                <span class="en">MIC Approve List and Appointed List</span> <b> </b>
            </h6>
            <table class="table-bordered nowrap mt-3 table text-center">
                <thead>
                    <tr>
                        <th> <span class="mm">စဉ်</span> <span class="en">No</span> </th>
                        <th><span class="mm">ဝန်ထမ်း</span> <span class="en">Employees</span></th>
                        <th><span class="mm">မူလအဆိုပြု</span> <span class="en">MIC
                                Approved</span></th>
                        <th><span class="mm">ယခင်တိုးမြှင့်</span> <span class="en">Previous
                                Increased</span></th>
                        <th><span class="mm">စုစုပေါင်း</span> <span class="en">Total</span>
                        </th>
                        <th><span class="mm">ခန့်ထား</span> <span class="en">Appointed</span></th>
                        <th><span class="mm">ခန့်ရန်ကျန်</span> <span class="en">Appointed
                                Left</span></th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><span class="mm"> (က)</span> <span class="en">1</span></td>
                        <td><span class="mm">ပြည်တွင်း</span> <span class="en">Local</span>
                        </td>
                        <td class="mmtotal"></td>

                        <td class="mmIncrease"></td>
                        <td class="mmOverallTotal"></td>
                        <td class="mmPermit"></td>
                        <td class="mmPermitLeft"></td>
                    </tr>
                    <tr>
                        <td><span class="mm">(ခ)</span> <span class="en">2</span></td>
                        <td><span class="mm">ပြည်ပ</span> <span class="en">Expatriates</span> </td>
                        <td class="forTotal"></td>
                        <td class="forIncrease"></td>
                        <td class="forOverallTotal"></td>
                        <td class="forPermit"></td>
                        <td class="forPermitLeft"></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
    <input id="localTotal" type="number" hidden>
    <input id="foreignTotal" type="number" hidden>
    <div class="errorMsg">
    </div>
    <div class="row">
        <div class="col-md-12">
            <h6 class="mt-2 required">
                <b>
                    <span class="mm">၁၀နှစ်အတွင်းနှစ်အလိုက်ခန့်ထားမည့်လူဦးရေစာရင်း</span>
                    <span class="en">10 years Employment Plan</span>
                </b>
            </h6>
            <table id="EmpTbl" class="table-bordered nowrap mt-3 table" style="width: 100%">
                <thead>
                    <tr>
                        <th rowspan="2">
                            <span class="mm">နှစ်</span><span class="en">Year</span>
                        </th>
                        <th style="text-align:center;"><span class="mm">မြန်မာနိုင်ငံသား</span><span
                                class="en">Myanmar
                                citizens</span></th>
                        <th style="text-align:center;">
                            <span class="mm">နိုင်ငံခြားသား</span><span class="en">Foreigners</span>
                        </th>
                    </tr>

                </thead>
                <tbody>
                    <tr>
                        <input value="2" type="hidden">
                        <td>
                            <span class="mm">ပထမနှစ်</span> <span class="en">
                                1<sup>st</sup> Year </span>
                        </td>
                        <td>
                            <input class="form-control local" name="yearMM1" tabindex="40" type="number"
                                value="{{ $profile->proposal_plans->localYear1 }}"
                                {{ $profile->status == 2 ? 'disabled' : '' }}>
                        </td>
                        <td><input class="form-control foreign" name="yearFor1" tabindex="43" type="number"
                                value="{{ $profile->proposal_plans->foreignYear1 }}"
                                {{ $profile->status == 2 ? 'disabled' : '' }}></td>
                    </tr>
                    <tr>
                        <input value="2" type="hidden">
                        <td>
                            <span class="mm">ဒုတိယနှစ် </span> <span class="en">

                                2<sup>nd</sup> Year
                        </td>
                        <td>
                            <input class="form-control local" name="yearMM2" tabindex="40" type="number"
                                value="{{ $profile->proposal_plans->localYear2 }}"
                                {{ $profile->status == 2 ? 'disabled' : '' }}>
                        </td>
                        <td><input class="form-control foreign" name="yearFor2" tabindex="43" type="number"
                                value="{{ $profile->proposal_plans->foreignYear2 }}"
                                {{ $profile->status == 2 ? 'disabled' : '' }}></td>
                    </tr>
                    <tr>
                        <input value="2" type="hidden">
                        <td>
                            <span class="mm">တတိယနှစ် </span> <span class="en">
                                3<sup>rd</sup> Year </span>
                        </td>
                        <td>
                            <input class="form-control local" name="yearMM3" tabindex="40" type="number"
                                value="{{ $profile->proposal_plans->localYear3 }}"
                                {{ $profile->status == 2 ? 'disabled' : '' }}>
                        </td>
                        <td><input class="form-control foreign" name="yearFor3" tabindex="43" type="number"
                                value="{{ $profile->proposal_plans->foreignYear3 }}"
                                {{ $profile->status == 2 ? 'disabled' : '' }}></td>
                    </tr>
                    <tr>
                        <input value="2" type="hidden">
                        <td>
                            <span class="mm">စတုထ္ထနှစ် </span> <span class="en">
                                4<sup>th</sup> Year </span>
                        </td>
                        <td>
                            <input class="form-control local" name="yearMM4" tabindex="40" type="number"
                                value="{{ $profile->proposal_plans->localYear4 }}"
                                {{ $profile->status == 2 ? 'disabled' : '' }}>
                        </td>
                        <td><input class="form-control foreign" name="yearFor4" tabindex="43" type="number"
                                value="{{ $profile->proposal_plans->foreignYear4 }}"
                                {{ $profile->status == 2 ? 'disabled' : '' }}></td>
                    </tr>
                    <tr>
                        <input value="2" type="hidden">
                        <td>
                            <span class="mm">ပဥ္စမနှစ် </span> <span class="en">
                                5<sup>th</sup> Year</span>
                        </td>
                        <td>
                            <input class="form-control local" name="yearMM5" tabindex="40" type="number"
                                value="{{ $profile->proposal_plans->localYear5 }}"
                                {{ $profile->status == 2 ? 'disabled' : '' }}>
                        </td>
                        <td><input class="form-control foreign" name="yearFor5" tabindex="43" type="number"
                                value="{{ $profile->proposal_plans->foreignYear5 }}"
                                {{ $profile->status == 2 ? 'disabled' : '' }}></td>
                    </tr>
                    <tr>
                        <input value="2" type="hidden">
                        <td>
                            <span class="mm">ဆဌမနှစ်</span> <span class="en">
                                6<sup>th</sup> Year</span>
                        </td>
                        <td>
                            <input class="form-control local" name="yearMM6" tabindex="40" type="number"
                                value="{{ $profile->proposal_plans->localYear6 }}"
                                {{ $profile->status == 2 ? 'disabled' : '' }}>
                        </td>
                        <td><input class="form-control foreign" name="yearFor6" tabindex="43" type="number"
                                value="{{ $profile->proposal_plans->foreignYear6 }}"
                                {{ $profile->status == 2 ? 'disabled' : '' }}></td>
                    </tr>
                    <tr>
                        <input value="2" type="hidden">
                        <td>
                            <span class="mm">သတ္တမနှစ် </span> <span class="en">
                                7<sup>th</sup> Year</span>
                        </td>
                        <td>
                            <input class="form-control local" name="yearMM7" tabindex="40" type="number"
                                value="{{ $profile->proposal_plans->localYear7 }}"
                                {{ $profile->status == 2 ? 'disabled' : '' }}>
                        </td>
                        <td><input class="form-control foreign" name="yearFor7" tabindex="43" type="number"
                                value="{{ $profile->proposal_plans->foreignYear7 }}"
                                {{ $profile->status == 2 ? 'disabled' : '' }}></td>
                    </tr>
                    <tr>
                        <input value="2" type="hidden">
                        <td>
                            <span class="mm">အဋ္ဌမနှစ် </span> <span class="en">
                                8<sup>th</sup> Year</span>
                        </td>
                        <td>
                            <input class="form-control local" name="yearMM8" tabindex="40" type="number"
                                value="{{ $profile->proposal_plans->localYear8 }}"
                                {{ $profile->status == 2 ? 'disabled' : '' }}>
                        </td>
                        <td><input class="form-control foreign" name="yearFor8" tabindex="43" type="number"
                                value="{{ $profile->proposal_plans->foreignYear8 }}"
                                {{ $profile->status == 2 ? 'disabled' : '' }}> </td>
                    </tr>
                    <tr>
                        <input value="2" type="hidden">
                        <td>
                            <span class="mm">နဝမနှစ်</span> <span class="en">
                                9<sup>th</sup> Year </span>
                        </td>
                        <td>
                            <input class="form-control local" name="yearMM9" tabindex="40" type="number"
                                value="{{ $profile->proposal_plans->localYear9 }}"
                                {{ $profile->status == 2 ? 'disabled' : '' }}>
                        </td>
                        <td><input class="form-control foreign" name="yearFor9" tabindex="43" type="number"
                                value="{{ $profile->proposal_plans->foreignYear9 }}"
                                {{ $profile->status == 2 ? 'disabled' : '' }}></td>
                    </tr>
                    <tr>
                        <input value="2" type="hidden">
                        <td>
                            <span class="mm">ဒသမနှစ်</span> <span class="en">
                                10<sup>th</sup> Year </span>
                        </td>
                        <td>
                            <input class="form-control local" name="yearMM10" tabindex="40" type="number"
                                value="{{ $profile->proposal_plans->localYear10 }}"
                                {{ $profile->status == 2 ? 'disabled' : '' }}>
                            {{-- <input class="form-control" name="yearMM10" tabindex="40"
                            type="number" id="yearMM10"
                            value="{{ $profile->proposal_plans->localYear10 }}"> --}}
                        </td>
                        <td>
                            <input class="form-control foreign" name="yearFor10" tabindex="43" type="number"
                                value="{{ $profile->proposal_plans->foreignYear10 }}"
                                {{ $profile->status == 2 ? 'disabled' : '' }}>
                            {{-- <input class="form-control" name="yearFor10" id="yearFor10"
                            tabindex="43" type="number"
                            value="{{ $profile->proposal_plans->foreignYear10 }}"> --}}
                        </td>
                    </tr>
                    <tr>
                        @php
                            $avgLocal = 0;
                            $avgForeign = 0;
                            for ($i = 1; $i < 11; $i++) {
                                $local = 'localYear' . $i;
                                $foreign = 'foreignYear' . $i;
                                $avgLocal += (int) $profile->proposal_plans->$local;
                                $avgForeign += (int) $profile->proposal_plans->$foreign;
                            }

                        @endphp

                        <input value="2" type="hidden">
                        <td>
                            <b>
                                <span class="mm">ပျမ်းမျှဝန်ထမ်း</span> <span class="en">
                                    Average Total Employment </span>
                            </b>
                        </td>
                        <td>
                            <input id="avgLocal" class="form-control" tabindex="40" type="number"
                                value="{{ $avgLocal / 10 }}" disabled>
                        </td>
                        <td><input id="avgForeign" class="form-control" tabindex="43" type="number"
                                value="{{ $avgForeign / 10 }}" disabled></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
    <div class="row">
        <div class="col-md-12">
            <h6 class="mt-2">
                <b>
                    <span class="mm">လက်ရှိခန့်ထားပြီးနိုင်ငံခြားသားဝန်ထမ်းများ</span>
                    <span class="en">Appointed Expatriates</span>
                </b>
            </h6>
            <button id="btnemp" type="button"
                class="btn btn-sm btn-success {{ $profile->status == 2 ? 'd-none' : '' }} empCreate" value="0"
                data-bs-toggle="modal" data-bs-target="#appointed_list">
                <i class="fa fa-plus-circle"></i>
                <span class="mm">အသစ်ထည့်ပါ</span><span class="en">Add</span>
            </button>
            <table class="table-bordered nowrap mt-2 table text-center" style="width: 100%">
                <thead>
                    <tr>
                        <th><label for="" class="mm">စဉ်</label><label for=""
                                class="en">No</label> </th>
                        <th><label for="" class="mm">အမည်</label><label for=""
                                class="en">Name</label></th>
                        <th>
                            <span class="mm">ဝန်ထမ်းရာထူး</span>
                            <span class="en">Labour Position</span>
                        </th>
                        <th>
                            <span class="mm">အလုပ်လုပ်ခွင့်ကာလ</span>
                            <span class="en">Work Permit</span>
                        </th>

                        <th><label for="" class="mm">နိုင်ငံကူးလက်မှတ်အမှတ်</label><label for=""
                                class="en">Passport No</label></th>
                        <th><label for="" class="mm">နိုင်ငံသား</label><label for=""
                                class="en">Nationality</label></th>
                        <th class="{{ $profile->status == 2 ? 'd-none' : '' }}"><label for=""
                                class="mm">လုပ်ဆောင်ချက်</label><label for=""
                                class="en">Action</label></th>
                    </tr>
                </thead>
                <tbody id="appointedListTable">

                </tbody>
            </table>
        </div>
    </div>

    <div class="row mt-2">
        <x-file class="col" :item="$files->pull('employment_list_attach')" />
    </div>
    <div class="row mt-2">
        <x-files class="col" :item="$files->pull('appointed_employment_list_attach')" />
        <x-files class="col" :item="$files->pull('increased_employment_list_attach')" />
    </div>
</div>
