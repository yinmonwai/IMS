@extends('layouts.customLayout')


@section('navbar')
    <x-navbar />
@endsection


@section('content')
    <style>
        #form_div {
            padding: 10px;
            border: 1px solid #eae5e5;
        }

        #amendDiv {
            padding: 10px;
            border: 1px solid #eae5e5;
        }

        @media screen and (min-width: 676px) {
            .modal-dialog {
                max-width: 700px;
                /* New width for default modal */
            }
        }
    </style>
    <div class="container">
        <div>
            <div class="row">
                <div class="col-6">
                    <p class="mt-5 "><span class="mm">သို့</span><span class="eng">To </span> <strong> <br /><br />
                            &nbsp; &nbsp; &nbsp; &nbsp;<span class="mm "> ဥက္ကဋ္ဌ</span> <span class="eng">Chairman
                            </span> <br /> &nbsp; &nbsp; &nbsp; &nbsp;<span class="eng"> Myanmar Investment
                                Commission</span><span class="mm ">မြန်မာနိုင်ငံရင်းနှီးမြှုပ်နှံကော်မရှင်</span>
                        </strong></p>
                </div>
                <div class="col-6">
                    <p class="fw-bold text-end mt-5">BO23</p>
                </div>
            </div>
            <p class="mt-5 "><span class="eng mr-5">Subject:</span><span class="mm mr-5">အကြောင်းအရာ။</span>
                <span class="eng"><b>Locations of the investment project</b></span>
                <span class="mm"><b>ရင်းနှီးမြှုပ်နှံသည့် တည်နေရာ အရပ်ဒေသ ပြင်ဆင်၊ ပြောင်းလဲဆောင်ရွက်ခြင်း</b></span>
            </p>
        </div>

        @if (session()->has('error'))
            <div class="alert alert-danger ms-5 me-5">
                {{ session()->get('error') }}
            </div>
        @endif


        <form action="{{ route('submitChangeLocationofInv') }}" method="post" enctype="multipart/form-data">
            @csrf

            <div id="form_div">
                <div class="bg-light p-3 my-3">
                    <div class="form-check mt-2">
                        <input class="form-check-input" type="radio" name="changeType" id="allchange" value="all">
                        <label class="form-check-label" for="allchange">
                            ရင်းနှီးမြှုပ်နှံသည့် တည်နေရာအား ပြောင်းလဲဆောင်ရွက်မည်လား
                        </label>
                    </div>
                    <div class="form-check mt-2">
                        <input class="form-check-input" type="radio" name="changeType" id="locIncrease"
                            value="locIncrease">
                        <label class="form-check-label" for="locIncrease">
                            ရင်းနှီးမြှုပ်နှံသည့် တည်နေရာအား တိုးချဲ့မည်လား
                        </label>
                    </div>
                    <div class="form-check mt-2">
                        <input class="form-check-input" type="radio" name="changeType" id="locDecrease"
                            value="locDecrease">
                        <label class="form-check-label" for="locDecrease">
                            ရင်းနှီးမြှုပ်နှံသည့် တည်နေရာအား လျှော့ချမည်လား
                        </label>
                    </div>
                </div>

                <button type="button" id="btnAdd" class="btn btn-sm btn-success mb-1"><i class="fa fa-plus-circle"></i>
                    New</button>
                <table class="table table-bordered nowrap text-center" id="landTable"
                    style="width: 100%; overflow-x: scroll">
                    <thead>
                        <tr>
                            <td width="10%" rowspan="2" style="text-align:center;font-weight:bold;">
                                Action
                            </td>
                            <td colspan="2" style="text-align:center;font-weight:bold">
                                Period of land grant validity
                            </td>
                            <td rowspan="2" style="text-align:center;font-weight:bold">
                                Investment Period
                            </td>
                            <td rowspan="2" style="text-align:center;font-weight:bold;">
                                Detail Address
                            </td>
                            <td rowspan="2" style="text-align:center;font-weight:bold;">
                                Land Area(Acres)
                            </td>
                            <td rowspan="2" style="text-align:center;font-weight:bold;">
                                Lease Price per one year or one month
                            </td>
                        </tr>
                        <tr>
                            <td style="text-align:center;font-weight:bold;width:20%">
                                Start Date
                            </td>
                            <td style="text-align:center;font-weight:bold;width:20%">End Date</td>
                        </tr>
                    </thead>
                    <tbody id="landInfo">

                    </tbody>
                </table>

                <div class="row p-3" id="permitLandDiv">
                    <label>Permit တွင် ပြင်ဆင်၊ ဖြည့်စွက်မည့် မြေနေရာ အသေးစိတ် <small class="text-danger">**
                            မြေကွက်တစ်ကွက်ထက်ပိုပါက မြေကွက်အမှတ်အား အစဉ်လိုက် ပေါင်းရေးပေးပါရန် **</small></label>
                    <textarea name="permitLand" class="form-control mt-1" required></textarea>
                    <small class="text-danger">ဥပမာ။ အမှတ် ၁၅၀၊ ၁၅၄၊ ၁၅၆ မြောင်းတကာစက်မှုဇုန်၊ မှော်ဘီမြို့နယ်၊
                        ရန်ကုန်တိုင်းဒေသကြီး</small>
                </div>
                <div class="ms-2">
                    <div class="row mt-3">
                        <div class="col-md-12">
                            <p class="mb-3 text-danger">လုပ်ငန်းအမျိုးအစားပြောင်းလဲမှုကြောင့်
                                ရင်းနှီးမြှုပ်နှံမှုပြောင်းလဲခြင်းရှိ/ မရှိ?</p>
                            <input type="radio" name="isChangeInv" id="changeYes" value="1" class="form-check-input">
                            <label for="changeYes">Yes</label>
                            <input type="radio" name="isChangeInv" id="changeNo" class="ms-3 form-check-input" checked
                                value="0"> <label for="changeNo">No</label>
                            <p id="changeInvDiv" class="d-none mt-2 text-primary">ရင်းနှီးမြှုပ်နှံမှုပြောင်းလဲခြင်းရှိပါက
                                မတည်းတိုးချဲ့သည့် လျှောက်လွှာအား ထပ်မံလျှောက်ထားရမည် ဖြစ်ပါသည်။ <a
                                    href="{{ route('investmentCapital') }}">[Link]</a></p>
                        </div>
                    </div>

                    <div class="row mt-3">
                        <div class="col-md-12">
                            <p class="mb-3 text-danger">လုပ်ငန်းအမျိုးအစားပြောင်းလဲမှုကြောင့်
                                လုပ်သားအင်အားပြောင်းလဲခြင်းရှိ/ မရှိ?</p>
                            <input type="radio" name="isChangeEmp" id="empYes" value="1"
                                class="form-check-input"> <label for="empYes">Yes</label>
                            <input type="radio" name="isChangeEmp" id="empNo" class="ms-3 form-check-input"
                                checked value="0"> <label for="empNo">No</label>
                            <p id="changeEmpDiv" class="d-none mt-2 text-primary">လုပ်သားအင်အားပြောင်းလဲခြင်းရှိပါက
                                ဝန်ထမ်းတိုးချဲ့သည့် လျှောက်လွှာအား ထပ်မံလျှောက်ထားရမည် ဖြစ်ပါသည်။ <a
                                    href="{{ route('increaseLabour.index') }}">[Link]</a></p>
                        </div>
                    </div>
                    <div class="mt-3">
                        <p class="text-danger mb-3">လုပ်ငန်းအမျိုးအစားပြောင်းလဲမှုကြောင့် စက်ပစ္စည်းများ
                            တိုးမြှင့်တင်သွင်းရန် အစီအစဉ်ရှိပါသလား။ </p>
                        <input type="radio" name="changeMachine" id="machineYes" value="1"
                            class="form-check-input"> <label for="machineYes">Yes</label>
                        <input type="radio" name="changeMachine" id="machineNo" class="ms-3 form-check-input" checked
                            value="0"> <label for="machineNo">No</label>
                        <br>
                        <p class="text-primary d-none" id="machineChangeAlert">စက်ပစ္စည်းများ ထပ်မံတိုးချဲ့လိုပါက
                            မတည်တိုးလျှောက်လွှာတွင် တိုးချဲ့မည့် စက်ပစ္စည်းများကိုပါ လျှောက်ထားရမည်ဖြစ်ပါသည်။ <a
                                href="{{ route('investmentCapital') }}">[Link]</a></p>
                        <p class="text-danger my-3">လုပ်ငန်းအမျိုးအစားပြောင်းလဲမှုကြောင့်
                            ထုတ်ကုန်ပစ္စည်းနှင့်ကုန်ကြမ်းများပါ ပြောင်းလဲမှုရှိပါသလား။ </p>
                        <input type="radio" name="productChange" id="productYes" value="1"
                            class="form-check-input"> <label for="productYes">Yes</label>
                        <input type="radio" name="productChange" id="productNo" class="ms-3 form-check-input" checked
                            value="0"> <label for="productNo">No</label>
                        <br>
                        <p class="text-primary d-none" id="productChangeAlert">ထုတ်ကုန်နှင့်ကုန်ကြမ်းတိုးမြှင့်သည့်
                            လျှောက်လွှာအား သီးခြားလျှောက်ထားရမည် ဖြစ်ပါသည်။ <a
                                href="{{ route('amendProduct') }}">[Link]</a></p>
                    </div>
                </div>
                <div id="landDiv">
                    <div class="bg-green">
                        <span class="p-2 text-white">New Location</span>
                        <button type="button" id="cancelBtn" class="btn p-2" style="margin-left: 58em;"><i
                                class="fa fa-times"></i> </button>
                    </div>
                    <div class="p-4" style="border: 1px solid green;">
                        <ul id="landError">

                        </ul>
                        <div class="row">
                            <div class="col-4">
                                <fieldset class="form-group">
                                    <label><span class="mm">မြေငှားသက်တမ်း(စတင်)
                                        </span><span class="eng">Land rights authorization period Start Date
                                        </span></label>
                                    <input type="date" class="form-control mt-2" name="landRentFrom"
                                        id="landRentFrom" onchange="calculateLandLeasePeriod()">
                                </fieldset>
                            </div>
                            <div class="col-4">
                                <fieldset class="form-group">
                                    <label><span class="mm">မြေငှားသက်တမ်း(ကုန်ဆုံး)
                                        </span><span class="eng">Land rights authorization period End
                                            Date</span></label>
                                    <input type="date" class="form-control mt-2" name="landRentTo" id="landRentTo"
                                        onchange="calculateLandLeasePeriod()">
                                </fieldset>
                            </div>
                            <div class="col-4">
                                <fieldset class="form-group">
                                    <label><span class="mm">မြေငှားသက်တမ်းကာလ
                                        </span><span class="eng">Land rights authorization period</span></label>
                                    <input type="text" class="form-control mt-2" name="leasePeriod" id="leasePeriod"
                                        readonly>
                                </fieldset>
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-6">
                                <fieldset class="form-group">
                                    <label><span class="mm">ပိုင်ရှင်အမျိုးအစား
                                        </span><span class="eng">Owner of Land</span></label>
                                    <select class="form-control landOwnerType mt-2" name="landOwnerType"
                                        id="landOwnerType">
                                        @foreach ($ownerTypes as $val)
                                            <option value="{{ $val->id }}">{{ $val->name }}</option>
                                        @endforeach
                                    </select>
                                </fieldset>
                            </div>
                            <div class="col-6 landIndividaul" id="LandInd">
                                <fieldset class="form-group">
                                    <label><span class="mm">မြေပိုင်ရှင်အမည်
                                        </span><span class="eng">Name of current administrator of
                                            land/building</span></label>
                                    <input type="text" class="form-control mt-2" name="landIndName" id="landIndName">
                                </fieldset>
                            </div>
                        </div>
                        <div class="row landCompany mt-3">
                            <div class="col-6 ">
                                <fieldset class="form-group">
                                    <label><span class="mm">ကုမ္ပဏီအမည်
                                        </span><span class="eng">Company Name</span></label>
                                    <input type="text" class="form-control mt-2" name="landComName" id="landComName">
                                </fieldset>
                            </div>
                            <div class="col-6">
                                <fieldset class="form-group">
                                    <label><span class="mm">ကုမ္ပဏီမှတ်ပုံတင်အမှတ်
                                        </span><span class="eng">Company Registration No</span></label>
                                    <input type="text" class="form-control mt-2" name="landComReg" id="landComReg">
                                </fieldset>
                            </div>
                        </div>
                        <div class="row landGov mt-3">
                            <div class="col-12">
                                <fieldset class="form-group">
                                    <label><span class="mm">အစိုးရဌာနအမည်
                                        </span><span class="eng">Government Name</span></label>
                                    <input type="text" class="form-control mt-2" name="landGovName" id="landGovName">
                                </fieldset>
                            </div>
                        </div>
                        <div class="row landContact mt-3">
                            <h6><span class="mm ">မြေ/အဆောက်အအုံနှင့်စပ်လျဉ်း၍ ဆက်သွယ်ရမည့် ပုဂ္ဂိုလ်</span><span
                                    class="eng">Contact Information</span></h6>
                            <div class="col-6">
                                <fieldset class="form-group">
                                    <label><span class="mm">အမည်
                                        </span><span class="eng">Name</span></label>
                                    <input type="text" class="form-control mt-2" name="landContactName"
                                        id="landContactName">
                                </fieldset>
                            </div>
                            <div class="col-6">
                                <fieldset class="form-group">
                                    <label><span class="mm">ရာထူး
                                        </span><span class="eng">Position</span></label>
                                    <input type="text" class="form-control mt-2" name="landContactPosition"
                                        id="landContactPosition">
                                </fieldset>
                            </div>
                            <div class="col-6 mt-2">
                                <fieldset class="form-group">
                                    <label><span class="mm">ဖုန်းနံပါတ်
                                        </span><span class="eng">Phone Number</span></label>
                                    <input type="text" class="form-control mt-2" name="landContactPhone"
                                        id="landContactPhone">
                                </fieldset>
                            </div>
                            <div class="col-6 mt-2">
                                <fieldset class="form-group">
                                    <label><span class="mm">အီးမေးလ်လိပ်စာ
                                        </span><span class="eng">Email</span></label>
                                    <input type="text" class="form-control mt-2" name="landContactEmail"
                                        id="landContactEmail">
                                </fieldset>
                            </div>
                        </div>
                        <div class="row mt-3">
                            <h5><span class="mm">တည်နေရာ</span><span class="eng">Location</span></h5>
                            <div class="col-3">
                                <fieldset class="form-group">
                                    <label><span class="mm">ပြည်နယ်/ တိုင်းဒေသကြီး</span><span
                                            class="eng">Region/State</span></label>
                                    <select name="landRegion" class="form-control mt-2" data-val="2" id="region-land">
                                        <option value="">Select</option>
                                        @foreach ($region as $result)
                                            <option value="{{ $result->id }}">{{ $result->RegionName }}</option>
                                        @endforeach
                                    </select>
                                </fieldset>
                            </div>
                            <div class="col-3">
                                <fieldset class="form-group">
                                    <label><span class="mm">ခရိုင် </span><span class="eng">District
                                        </span></label>
                                    <select disabled name="landDistrict" class="form-control mt-2" id="district-land">
                                        <option value="">Select</option>
                                        @foreach ($district as $result)
                                            <option value="{{ $result->id }}">{{ $result->DistrictName }}</option>
                                        @endforeach
                                    </select>
                                </fieldset>
                            </div>
                            <div class="col-3">
                                <fieldset class="form-group">
                                    <label><span class="mm">မြို့နယ်</span><span
                                            class="eng">Township</span></label>
                                    <select disabled name="landTownship" class="form-control mt-2" id="township-land">
                                        <option value="">Select</option>
                                        @foreach ($township as $result)
                                            <option value="{{ $result->id }}">{{ $result->TownshipName }}</option>
                                        @endforeach
                                    </select>
                                </fieldset>
                            </div>
                            <div class="col-3 ">
                                <fieldset class="form-group">
                                    <label><span class="mm">ရပ်ကွက်
                                        </span><span class="eng">Ward</span></label>
                                    <input type="text" class="form-control mt-2" name="landWard" id="landWard">
                                </fieldset>
                            </div>
                            <div class="col-12 mt-3">
                                <fieldset class="form-group">
                                    <label><span class="mm">လိပ်စာအသေးစိတ်</span><span class="eng"> Address in
                                            Detail </span></label> <b class="text-danger">*</b>
                                    <br />
                                    <textarea class="form-control" name="landAddress" id="landAddress"></textarea>
                                </fieldset>
                            </div>
                        </div>
                        <br>
                        <h6><span class="mm ">တည်နေရာသည် သက်ဆိုင်ရာ ဇုန်အတွင်း ရှိ၊ မရှိ ဖော်ပြပါ။</span>
                            <span class="eng">Industrial zone </span>
                        </h6>
                        <div class="form-check form-check-inline my-2">
                            <input class="form-check-input checkZone" type="radio" name="checkZone" id="zoneYes"
                                value="1">
                            <label class="form-check-label" for="zoneYes">Yes</label>
                        </div>
                        <div class="form-check form-check-inline my-2">
                            <input class="form-check-input checkZone" type="radio" name="checkZone" id="zoneNo"
                                checked value="0">
                            <label class="form-check-label" for="zoneNo">No</label>
                        </div>
                        <div class="row mt-1 d-none" id="zoneDiv">
                            <div class="col-6 mt-2">
                                <fieldset class="form-group">
                                    <label><span class="mm">ပြည်နယ်/ တိုင်းဒေသကြီး</span><span
                                            class="eng">Region/State</span></label>
                                    <select name="businessRegion" class="form-control mt-2 businessRegion">
                                        <option value="">Select</option>
                                        @foreach ($region as $result)
                                            <option value="{{ $result->id }}">{{ $result->RegionName }}</option>
                                        @endforeach
                                    </select>
                                </fieldset>
                            </div>
                            <div class="col-6 mt-2 BZone">
                                <fieldset class="form-group">
                                    <label><span class="mm">စီးပွားရေး ဇုန်</span><span class="eng">Zoning
                                            Area</span></label>
                                    <select name="businessZone" class="form-control mt-2 businessZone" disabled
                                        id="businessZone">
                                    </select>
                                </fieldset>
                            </div>
                        </div>
                        <br>
                        <div class="row mt-2">
                            <h5><span class="mm"> မြေဧရိယာ</span><span class="eng">Land Area</span></h5>
                            <div class="col-6">
                                <fieldset class="form-group">
                                    <label><span class="mm">ဧရိယာအကျယ်အဝန်း(ဧကနှင့်သာဖော်ပြရန်)</span><span
                                            class="eng"> Land Area(In Acres) </span></label> <b
                                        class="text-danger">*</b>
                                    <input type="number" class="form-control mt-2" name="landArea" id="landArea"
                                        step="any">
                                </fieldset>
                            </div>
                            <div class="col-6">
                                <fieldset class="form-group">
                                    <label><span class="mm">မြေအမျိုးအစား</span><span class="eng"> Area of Land
                                        </span></label> <b class="text-danger">*</b>
                                    <select name="landType" class="form-control mt-2" id="landType">
                                        <option value="">Select</option>
                                        @foreach ($landType as $result)
                                            <option value="{{ $result->id }}">{{ $result->name }}</option>
                                        @endforeach
                                    </select>
                                </fieldset>
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-5">
                                <fieldset class="form-group">
                                    <label><span class="mm">မြေငှားရမ်းခနှုန်းထား (တစ်နှစ်စာ) ဖြစ်ပါက</span><span
                                            class="eng"> Land/Building Lease Rate (Per Year)</span></label> <b
                                        class="text-danger">*</b>
                                    <input type="number" class="form-control mt-2" name="landLeasePriceYear"
                                        id="landLeasePriceYear">
                                </fieldset>
                            </div>
                            <div class="col-2">
                                <label></label>
                                <select class="form-select mt-2" name="paymentType" id="paymentType">
                                    <option value="1">Per Year</option>
                                    <option value="2">Per Month</option>
                                </select>
                            </div>
                            <div class="col-2">
                                <label></label>
                                <select class="form-select mt-2" name="currency" id="currency">
                                    @foreach ($currencies as $val)
                                        <option value="{{ $val->id }}">{{ $val->type }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="row mt-3">
                            <label class="mb-2"><span class="mm">ငှားရမ်းမည့် ပစ္စည်း</span><span class="eng">
                                    Rent Types </span></label>
                            <div class="col-12">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" value="1" id="landCheck"
                                        name="rentTypeCheck">
                                    <label class="form-check-label" for="landCheck">
                                        <span class="eng">Land</span><span class="mm">မြေ</span>
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" value="2" id="buildingCheck"
                                        name="rentTypeCheck">
                                    <label class="form-check-label" for="buildingCheck">
                                        <span class="eng">Land and Building</span><span
                                            class="mm">မြေနှင့်အဆောက်အဦး</span>
                                    </label>
                                </div>
                            </div>
                        </div>
                        <label class="mt-2 text-danger"> <span class="eng">Others</span><span
                                class="mm">အခြားငှားရမ်းပစ္စည်းများရှိပါသလား</span></label><br>
                        <div class="form-check form-check-inline my-2">
                            <input class="form-check-input" type="radio" name="otherCheck" id="otherYes">
                            <label class="form-check-label" for="otherYes">Yes</label>
                        </div>
                        <div class="form-check form-check-inline my-2">
                            <input class="form-check-input" type="radio" name="otherCheck" id="otherNo" checked>
                            <label class="form-check-label" for="otherNo">No</label>
                        </div><br>
                        <div class="row d-none" id="otherRental">
                            <label class="mb-2">အခြားငှားရမ်းပစ္စည်း</label>
                            <input type="text" class="form-control mb-2" name="otherRental" id="others">
                        </div>
                        <div class="row d-none" id="buildingTable">
                            <div class="col-md-12 mt-3">
                                <h5><span class="mm"> အဆောက်အဦးအချက်အလက်</span><span class="eng">Building
                                        Information</span></h5>
                                <button type="button" class="btn btn-sm btn-success my-1" data-bs-toggle="modal"
                                    data-bs-target="#building_info" id="buildingNewBtn"><i class="fa fa-plus-circle"></i>
                                    <span class="mm">အသစ်ထည့်ပါ</span><span class="eng">Add</span></button>
                                <div class="form-group">
                                    <div class="row">
                                        <div class="col-sm-12">
                                            <table class="table table-bordered text-center">
                                                <thead>
                                                    <tr>
                                                        <th class="sorting" tabindex="0" aria-controls="DirectorTbl"
                                                            rowspan="1" colspan="1" style="width: 133px;">
                                                            <span class="mm">အရေအတွက်</span> <span
                                                                class="eng">Quantity</span>
                                                        </th>
                                                        <th class="sorting" tabindex="0" aria-controls="DirectorTbl"
                                                            rowspan="1" colspan="1" style="width: 134px;">
                                                            <span class="mm">အတိုင်းအတာ</span> <span
                                                                class="eng">Dimension</span>
                                                        </th>
                                                        <th class="sorting" tabindex="0" aria-controls="DirectorTbl"
                                                            rowspan="1" colspan="1" style="width: 134px;">
                                                            <span class="mm">ဧရိယာ</span> <span
                                                                class="eng">Area</span>
                                                        </th>
                                                        <th class="sorting" tabindex="0" aria-controls="DirectorTbl"
                                                            rowspan="1" colspan="1" style="width: 133px;">
                                                            <span class="mm">အလွှာ</span> <span
                                                                class="eng">Floor</span>
                                                        </th>
                                                        <th width="10%" class="sorting sorting_asc" tabindex="0"
                                                            aria-controls="DirectorTbl" rowspan="1" colspan="1"
                                                            aria-sort="ascending" style="width: 48px;"
                                                            id="buildingActionCol">
                                                            <span class="mm">လုပ်ဆောင်ချက်</span> <span
                                                                class="eng">Action</span>
                                                        </th>
                                                    </tr>
                                                </thead>
                                                <tbody id="buildingInfo">
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <button type="button" class="btn btn-success mt-2" id="landSave">Save</button>
                    </div>
                </div>
                <div class="my-3 d-none" id="increasedLoan">
                    <input type="checkbox" name="isIncreasedInv" id="isIncreased">
                    <label for="isIncreased" class="text-danger">လုပ်ငန်းတည်နေရာ တိုးချဲ့ခြင်းကြောင့် မတည်ငွေရင်း
                        ပမာဏတိုးမြှင့်ခြင်း ရှိ/မရှိ </label>
                    <p id="increasedLoanAlert" class="d-none ms-3 mt-3">လုပ်ငန်းတည်နေရာ တိုးချဲ့ခြင်းကြောင့် မတည်ငွေရင်း
                        ပမာဏတိုးမြှင့်ခြင်းရှိပါက မတည်တိုးလျှောက်ထားလွှာတွင် ထပ်မံလျှောက်ထားရမည်ဖြစ်ပါသည်။ <a
                            href="{{ route('investmentCapital') }}">[link]</a></p>
                    <div class="row ms-3 mt-3 d-none" id="invIncrease">
                        <div class="form-check form-check my-2">
                            <input class="form-check-input" type="radio" name="isApplied" id="applied"
                                value="1">
                            <label class="form-check-label" for="applied"><span class="eng">Have you already applied
                                    investment increment?</span><span
                                    class="mm">မတည်တိုးလျှောက်ထားပြီးဖြစ်ပါသလား။</span></label>
                        </div>
                        <div class="form-check form-check my-2">
                            <input class="form-check-input" type="radio" name="isApplied" id="applying" checked
                                value="2">
                            <label class="form-check-label" for="applying"><span class="eng">Do you still apply
                                    investment increment?</span><span
                                    class="mm">မတည်တိုးလျှောက်ထားဆဲဖြစ်ပါသလား။</span></label>
                        </div><br>
                    </div>
                </div>
                <div id="attachDiv" class="d-none">
                    <div class="row mt-3" id="commonAtt">
                        <div class="col-md-6">
                            <label for=""><span class="eng">Cover Letter (Reason Details)</span><span
                                    class="mm">ကုမ္ပဏီတင်ပြစာ</span></label>
                            <input type="file" class="form-control mt-1" name="coverLetter">
                        </div>
                        <div class="col-md-6">
                            <label for=""><span class="eng">Board of Direcotrs' resolution</span><span
                                    class="mm">ဒါရိုက်တာအဖွဲ့အစည်းအဝေးဆုံးဖြတ်ချက်</span></label>
                            <input type="file" class="form-control mt-1" name="bod">
                        </div>
                    </div>
                    <div class="row mt-3" id="allChangeAtt">
                        <div class="col-md-6">
                            <label for=""><span class="eng">Land Contract of Changed location</span><span
                                    class="mm">ပြောင်းလဲသည့် လုပ်ငန်းတည်နေရာ၏ မြေငှားစာချုပ် (သို့မဟုတ်)
                                    စာချုပ်မူကြမ်း</span></label>
                            <input type="file" class="form-control mt-1" name="landContract">
                        </div>
                        <div class="col-md-6">
                            <label for=""><span class="eng">Evidence of changed location</span><span
                                    class="mm">ပြောင်းလဲသည့်လုပ်ငန်းတည်နေရာ၏ မြေပိုင်ဆိုင်ကြောင်း
                                    အထောက်အထား</span></label>
                            <input type="file" class="form-control mt-1" name="evidence">
                        </div>
                        <div class="col-md-6 mt-3">
                            <label for=""><span class="eng">Land lease payment list</span><span
                                    class="mm">မြေငှားရမ်းခပေးချေမှုဇယား</span></label>
                            <input type="file" class="form-control mt-1" name="paymentTable">
                        </div>
                    </div>
                    <div class="row mt-3" id="locIncreaseAtt">
                        <div class="row">
                            <div class="col-md-6">
                                <label for=""><span class="eng">Land Contract of Extended Location</span><span
                                        class="mm">တိုးချဲ့လုပ်ငန်းတည်နေရာ၏ မြေငှားစာချုပ် (သို့မဟုတ်)
                                        စာချုပ်မူကြမ်း</span></label>
                                <input type="file" class="form-control mt-1" name="extLandContract">
                            </div>
                            <div class="col-md-6">
                                <label for=""><span class="eng">Evidence of Extended location</span><span
                                        class="mm">တိုးချဲ့လုပ်ငန်းတည်နေရာ၏ မြေပိုင်ဆိုင်ကြောင်း
                                        အထောက်အထား</span></label>
                                <input type="file" class="form-control mt-1" name="extEvidence">
                            </div>
                            <div class="col-md-6 mt-3">
                                <label for=""><span class="eng">Map of distance</span><span
                                        class="mm">အကွာအဝေးမြေပုံ</span></label>
                                <input type="file" class="form-control mt-1" name="distanceMap">
                            </div>
                        </div>
                    </div>
                    <div class="row mt-3" id="locDecreaseAtt">
                        <div class="row">
                            <div class="col-md-6">
                                <label for=""><span class="eng">Agreement letter of land owner</span><span
                                        class="mm"> မြေပိုင်ရှင်၏ သဘောတူညီချက်</span></label>
                                <input type="file" class="form-control mt-1" name="landOwnerAgree">
                            </div>
                        </div>
                    </div>
                    <div class="row d-none" id="invIncreaseAtt">
                        <div class="col-md-6 mt-3">
                            <label for=""><span class="eng">Investment Increase Detail</span><span
                                    class="mm">မတည်တိုးထားသည့် အထောက်အထား (အသေးစိတ်ဖော်ပြရန်)</span></label>
                            <input type="file" class="form-control mt-1" name="invIncrease">
                        </div>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-end mt-4" id="applyBtn">
                        <button class="btn btn-green me-2">Submit</button>
                        <button class="btn btn-outline-danger">Cancel</button>
                    </div>
                </div>
            </div>
        </form>
        <br><br>
    </div>
    {{-- building information --}}
    <div class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" id="building_info" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel"><span class="mm">အဆောက်အအုံများ၏
                            အချက်အလက်များ</span><span class="eng">Building Information </span></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body row">
                    <ul id="errorBuilding">
                    </ul>
                    <div class="col-6 form-group">
                        <fieldset class="form-group">
                            <label><span class="mm">အဆောက်အဦးအရေအတွက်</span><span class="eng">Building
                                    Quantity</span></label>
                            <input type="number" min="0" step="any" class="form-control buildingInfoQty">
                        </fieldset>
                    </div>
                    <div class="col-6 form-group">
                        <fieldset class="form-group">
                            <label><span class="mm">အတိုင်းအတာ(အလွှာ)</span><span class="eng">Dimensions
                                    (layers)</span></label>
                            <input type="number" class="form-control buildingInfoFloor">
                        </fieldset>
                    </div>
                    <div class="col-6 form-group mt-3">
                        <fieldset class="form-group">
                            <label><span class="mm">ယူနစ်</span><span class="eng">Unit</span></label>
                            <select class="form-control form-select buildingUnit">
                                <option value="feet">စတုရန်းပေ</option>
                                <option value="meter">စတုရန်းမီတာ</option>
                            </select>
                        </fieldset>
                    </div>
                    <div class="col-6 form-group mt-3">
                        <fieldset class="form-group">
                            <label><span class="mm">ဧရိယာ</span><span class="eng">Area</span></label>
                            <input type="number" step="any" class="form-control buildingArea">
                        </fieldset>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary addBuildingInfo">Save Changes</button>
                </div>
            </div>
        </div>
    </div>
    <!-- ------------------------------------------------------------------------------------------------ -->

    <!-- ------------------------------------------------------------------------- -->
    <script type="text/javascript">
        var addBuildingAmend = "{{ URL::route('addBuildingAmend') }}";
        var fetchBuildingAmend = "{{ URL::route('fetchBuildingAmend') }}";
        var deleteBuildingAmend = "{{ URL::route('deleteBuildingAmend') }}";

        var showByLandtype = "{{ route('showByLandtype') }}";

        var addLandFormInfo = "{{ URL::route('addLandFormInfo') }}";
        var fetchLandFormInfo = "{{ URL::route('fetchLandFormInfo') }}";
        var viewLandFormInfo = "{{ URL::route('viewLandFormInfo') }}";
        var deleteLandFormInfo = "{{ URL::route('deleteLandFormInfo') }}";
        var fetchBusinessZone = "{{ URL::route('fetchBusinessZone') }}";

        $(document).ready(function() {
            $('input[name="isChangeInv"]').click(function(event) {
                if ($('#changeYes').prop('checked')) {
                    $('#changeInvDiv').removeClass('d-none');
                    $('#increaseInv').removeClass('d-none');
                } else {
                    $('#changeInvDiv').addClass('d-none');
                    $('#increaseInv').addClass('d-none');
                }
            });
            $('input[name="isChangeEmp"]').click(function(event) {
                if ($('#empYes').is(':checked')) {
                    $('#changeEmpDiv').removeClass('d-none');
                } else {
                    $('#changeEmpDiv').addClass('d-none');
                }
            });
            $('input[name="changeMachine"]').click(function(event) {
                if ($('#machineYes').is(':checked')) {
                    $('#machineChangeAlert').removeClass('d-none');
                } else {
                    $('#machineChangeAlert').addClass('d-none');
                }
            });
            $('input[name="productChange"]').click(function(event) {
                if ($('#productYes').is(':checked')) {
                    $('#productChangeAlert').removeClass('d-none');
                } else {
                    $('#productChangeAlert').addClass('d-none');
                }
            });
            $('#landDiv').hide();

            $('#landtype').change(function(event) {
                event.preventDefault();
                var id = $(this).val();
                $.ajax({
                    url: showByLandtype,
                    type: 'GET',
                    dataType: 'json',
                    data: {
                        'id': id
                    },
                    success: function(res) {
                        console.log(res);
                        $('#landRentFrom').val(res.land['leaseStartDate']);
                        $('#landRentTo').val(res.land['leaseEndDate']);
                        $(".landOwnerType option[value='" + res.land['OwnerType'] + "']").attr(
                            "selected", "selected");
                        $('#landIndName').val(res.land['Name']);
                        $('#landIndNRC').val(res.land['NRC']);
                        $('#landIndPhone').val(res.land['phone']);
                        $('#landIndEmail').val(res.land['email']);
                        $('#landIndAddress').val(res.land['Address']);
                        $('#landComName').val(res.land['CompanyName']);
                        $('#landComReg').val(res.land['CompanyRegistrationNo']);
                        $('#landGovName').val(res.land['GovernmentName']);
                        $('#landAddress').val(res.land['Address']);
                        $("#region option[value='" + res.land['region_id'] + "']").attr(
                            "selected", "selected");
                        $("#district option[value='" + res.land['district_id'] + "']").attr(
                            "selected", "selected");
                        $("#township option[value='" + res.land['township_id'] + "']").attr(
                            "selected", "selected");
                        $('#landWard').val(res.land['ward']);
                        $('#landAddress').val(res.land['DetailAddress']);
                        $(".businessRegion option[value='" + res.regionId + "']").attr(
                            "selected", "selected");
                        $('#businessZone').append(`<option value="">${res.zone}</option>`);
                        $('#landArea').val(res.land['landAreaAcres']);
                        $('#landType').val(res.land['landType']);
                        $('#landLeasePriceYear').val(res.land['leasePriceOneYear']);
                        $('#landLeasePriceMonth').val(res.land['leasePriceOneMonth']);
                        $('#rentTypes').val(res.land['rentTypes']);

                        if (res.land['OwnerType'] == '1') {
                            $('#LandInd').show();
                            $('.landGov').hide();
                            $('.landCompany').hide();
                        } else if (res.land['OwnerType'] == '2') {
                            $('#LandInd').hide();
                            $('.landGov').hide();
                            $('.landCompany').show();
                        } else if (res.land['OwnerType'] == '3') {
                            $('#LandInd').hide();
                            $('.landGov').show();
                            $('.landCompany').hide();
                        }

                        $('#oldDiv').removeClass('d-none')
                    }
                });
            });
            $('input[name="changeType"]').click(function() {
                if ($("#allchange").prop("checked")) {
                    $('#attachDiv').removeClass('d-none');
                    $('#allChangeAtt').removeClass('d-none');
                    $('#locIncreaseAtt').addClass('d-none');
                    $('#locDecreaseAtt').addClass('d-none');
                    $('#increasedLoan').addClass('d-none');
                    $('#applyBtn').removeClass('d-none');
                } else if ($("#locIncrease").prop("checked")) {
                    $('#attachDiv').removeClass('d-none');
                    $('#allChangeAtt').addClass('d-none');
                    $('#locIncreaseAtt').removeClass('d-none');
                    $('#locDecreaseAtt').addClass('d-none');
                    $('#increasedLoan').removeClass('d-none');
                    $('#applyBtn').removeClass('d-none');
                } else {
                    $('#attachDiv').removeClass('d-none');
                    $('#allChangeAtt').addClass('d-none');
                    $('#locIncreaseAtt').addClass('d-none');
                    $('#increasedLoan').addClass('d-none');
                    $('#locDecreaseAtt').removeClass('d-none');
                    $('#applyBtn').removeClass('d-none');
                }
            });
            $('input[name="isIncreasedInv"]').click(function() {
                if ($("#isIncreased").is(":checked")) {
                    $('#increasedLoanAlert').removeClass('d-none');
                    $('#invIncrease').removeClass('d-none');
                } else {
                    $('#increasedLoanAlert').addClass('d-none');
                    $('#invIncrease').addClass('d-none');
                }
            });
            $('input[name="isApplied"]').click(function(event) {
                if ($("#applied").is(":checked")) {
                    $('#invIncreaseAtt').removeClass('d-none');
                } else {
                    $('#invIncreaseAtt').addClass('d-none');
                }
            });
        });

        //land data
        $('.landOwnerType').change(function(e) {
            e.preventDefault();
            var select = $(this).val();
            if (select == '1') {
                $('.landCompany').hide();
                $('.landCompany').find("input").val("");
                $('.landGov').hide();
                $('.landGov').find("input").val("");
                $('.landContact').show();
                $('.landContact').find("input").val("");
                $('.landIndividaul').show();
            } else if (select == '2') {
                $('.landCompany').show();
                $('.landGov').hide();
                $('.landGov').find("input").val("");
                $('.landIndividaul').find("input").val("");
                $('.landContact').show();
                $('.landContact').find("input").val("");
                $('.landIndividaul').hide();
            } else {
                $('.landCompany').hide();
                $('.landCompany').find("input").val("");
                $('.landGov').show();
                $('.landContact').show();
                $('.landContact').find("input").val("");
                $('.landIndividaul').hide();
                $('.landIndividaul').find("input").val("");
            }
        });
        $('#btnAdd').click(function() {
            $('#landDiv input[type="text"],input[type="date"], input[type="number"]').val('');
            $('#currency').val(1);
            $('#landOwnerType').val('1');
            $('#LandInd').show();
            $('.landGov').hide();
            $('.landCompany').hide();
            $('#landSave').removeClass('d-none');
            $('#buildingNewBtn').removeClass('d-none');
            $('#buildingActionCol').removeClass('d-none');
            $('#landTable').hide(200);
            $('#permitLandDiv').hide(200);
            $('#landDiv').show(600);
            $('#buildingTable').addClass('d-none');
            $('#otherRental').addClass('d-none');
            $("#otherNo").prop('checked', true);
            $('#zoneNo').prop('checked', true);
            $('#zoneDiv').addClass('d-none');
            $('#region-land').val("");
            $('#district-land').val("");
            $('#township-land').val("");
            $('#landAddress').val("");
            $('.businessRegion').val("");
            $('.businessZone').val("");
            $('#landType').val("");
            $('#landCheck').prop('checked', true);
            $('#otherNo').prop('checked', true);
        });
        $('#cancelBtn').click(function() {
            $('#landDiv').hide(300);
            $('#landTable').show(600);
            $('#permitLandDiv').show(600);
        })
        $('input[name="otherCheck"]').click(function(event) {
            if ($("#otherYes").is(":checked")) {
                $('#otherRental').removeClass('d-none');
            } else {
                $('#others').val("");
                $('#otherRental').addClass('d-none');
            }
        });
        $('input[name="rentTypeCheck"]').click(function() {
            if ($("#buildingCheck").is(":checked")) {
                $('#buildingTable').removeClass('d-none');
            } else {
                $('#buildingTable').addClass('d-none');
            }
        });
        $('input[name="checkZone"]').click(function() {
            if ($('#zoneYes').is(":checked")) {
                $('#zoneDiv').removeClass('d-none');
            } else {
                $('#zoneDiv').addClass('d-none');
            }
        });

        function calculateLandLeasePeriod() {
            var fromDate = document.getElementById('landRentFrom').value;
            var toDate = document.getElementById('landRentTo').value;

            try {
                var result = getDateDifference(new Date(fromDate), new Date(toDate));
                var period = '';
                if (result.years != 0) {
                    period = period.concat(uniConvert(result.years) + 'နှစ် ');
                }
                if (result.months != 0) {
                    period = period.concat(uniConvert(result.months) + 'လ ');
                }
                $("#leasePeriod").val(period);

            } catch (e) {
                console.error(e);
            }
        }

        function getDateDifference(startDate, endDate) {
            if (startDate > endDate) {
                console.log('Start date must be before end date');
                return null;
            }
            var startYear = startDate.getFullYear();
            var startMonth = startDate.getMonth();
            var startDay = startDate.getDate();

            var endYear = endDate.getFullYear();
            var endMonth = endDate.getMonth();
            var endDay = endDate.getDate();

            // We calculate February based on end year as it might be a leep year which might influence the number of days.
            var february = (endYear % 4 == 0 && endYear % 100 != 0) || endYear % 400 == 0 ? 29 : 28;
            var daysOfMonth = [31, february, 31, 30, 31, 30, 31, 31, 30, 31, 30, 31];

            var startDateNotPassedInEndYear = (endMonth < startMonth) || endMonth == startMonth && endDay < startDay;
            var years = endYear - startYear - (startDateNotPassedInEndYear ? 1 : 0);

            var months = (12 + endMonth - startMonth - (endDay < startDay ? 1 : 0)) % 12;

            // (12 + ...) % 12 makes sure index is always between 0 and 11
            var days = startDay <= endDay ? endDay - startDay : daysOfMonth[(12 + endMonth - 1) % 12] - startDay + endDay;

            return {
                years: years,
                months: months,
                days: days
            };
        }
    </script>
    <script>
        $(document).ready(function() {
            $('.businessRegion').change(function(e) {
                e.preventDefault();
                if ($(this).val() != '') {
                    var select = $(this).val();
                    var businessZone = '';
                    $.ajax({
                        type: "get",
                        url: fetchBusinessZone,
                        data: {
                            select: select
                        },
                        dataType: "json",
                        success: function(response) {
                            // console.log(response.businessZone);
                            if (response.businessZone.length !== 0) {
                                $.each(response.businessZone, function(key, item) {
                                    businessZone +=
                                        `<option value="${item.id}"> ${item.name}</option>`
                                });
                                $('.businessZone').removeAttr('disabled');
                                $('.businessZone').html(businessZone);
                            } else {
                                businessZone = `<option value=""> ဇုန်မရှိသေးပါ</option>`;
                                $('.businessZone').html(businessZone);
                                $(".businessZone").attr('disabled', 'true');
                            }
                        }
                    })
                } else {
                    businessZone = `<option value=""> </option>`;
                    $('.businessZone').html(businessZone);
                    $(".businessZone").attr('disabled', 'true');
                }
            });

            $('#isicBtype').change(function(e) {
                e.preventDefault();

                if ($(this).find(':selected').attr('data-id') != '') {
                    var select = $(this).find(':selected').attr('data-id');
                    $.ajax({
                        type: "get",
                        url: fetchBusinessSector,
                        data: {
                            id: select
                        },
                        dataType: "json",
                        success: function(response) {
                            businessSector =
                                `<option value="${response.businessSector.id}" selected> ${response.businessSector.name}</option>`
                            $('#isicSector').html(businessSector);
                        }
                    });
                } else {
                    businessSector = `<option value="">Select</option>`
                    $('#isicSector').html(businessSector);
                }
            });

        });
    </script>
    <script>
        //All Districts for select options
        const ALL_DISTRICTS = [];
        @foreach ($district as $d)
            ALL_DISTRICTS.push({
                id: "{{ $d->id }}",
                name: "{{ $d->DistrictName }}",
            })
        @endforeach

        // All Townships for select options
        const ALL_TOWNSHIP = [];
        @foreach ($township as $t)
            ALL_TOWNSHIP.push({
                id: "{{ $t->id }}",
                name: "{{ $t->TownshipName }}",
            })
        @endforeach

        // Related region, district and township for select value change
        const REGION_DISTRICT_TOWNSHIP = [];
        @foreach ($region as $r)
            var region = {
                id: "{{ $r->id }}",
                name: '{{ $r->RegionName }}',
                districts: [],
            }

            @foreach ($r->districts as $d)
                var district = {
                    id: "{{ $d->id }}",
                    name: "{{ $d->DistrictName }}",
                    townships: []
                };

                @foreach ($d->townships as $t)
                    district.townships.push({
                        id: "{{ $t->id }}",
                        name: "{{ $t->TownshipName }}"
                    });
                @endforeach

                region.districts.push(district);
            @endforeach

            REGION_DISTRICT_TOWNSHIP.push(region);
        @endforeach
    </script>

    <script src="{{ asset('js/customJSFiles/amend/changeLocationInv.js') }}"></script>
    <!-- ----------------------------------------------------------------------------------------------------------------------- -->
@endsection
