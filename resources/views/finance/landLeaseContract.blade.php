@extends('layouts.customLayout')


@section('navbar')
    <x-navbar />
@endsection


@section('content')
    <style>
        .tabcontent {
            padding: 16px 22px;
            border: 1px solid;
            border-width: 2px;
            border-color: #eae5e5;
        }

        <blade media|%20screen%20and%20(min-width%3A%20676px)%20%7B%0D>.modal-dialog {
            max-width: 700px;
            /* New width for default modal */
        }
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        /* Zebra striping */
        tr:nth-of-type(odd) {
            background: #eee;
        }

        th {
            color: black;
            font-weight: bold;
        }

        table.dataTable thead th,
        table.dataTable thead td {
            padding: 10px 18px;
            border-bottom: 1px solid #eae5e5;
        }

        table.dataTable tfoot td {
            padding: 10px 18px 6px 18px;
            border-top: 1px solid #eae5e5;
        }
    </style>

    <div class="container ">
        <div>
            <div class="row">
                <div class="col-6">
                    <p class="my-5 "><span class="mm">သို့</span><span class="en">To </span> <strong> <br /><br />
                            &nbsp; &nbsp; &nbsp; &nbsp;<span class="mm "> ဥက္ကဋ္ဌ</span> <span class="en">Chairman
                            </span> <br /> &nbsp; &nbsp; &nbsp; &nbsp;<span class="en"> Myanmar Investment
                                Commission</span><span class="mm ">မြန်မာနိုင်ငံရင်းနှီးမြှုပ်နှံကော်မရှင်</span>
                        </strong></p>
                </div>
                <div class="col-6">
                    <p class="my-5 fw-bold text-end">IA2</p>
                </div>
            </div>
            <p class="mt-4 "><span class="en mr-5">Subject:</span><span class="mm mr-5">အကြောင်းအရာ။</span>
                <span class="en"><b>Amend Land Lease Contract</b></span>
                <span class="mm"><b>မြေငှားစာချုပ်ပြင်ဆင်ခြင်း</b></span>
            </p>
            <p class="mt-3 fst-italic en">We hereby request for a letter of approval by the Myanmar Investment Commission
                (MIC) to amend land lease contract.</p>
            <p class="mt-3 fst-italic mm">မြေငှားစာချုပ်အား ပြင်ဆင်ခွင့်ပြုပါရန် တင်ပြအပ်ပါသည်။</p>
        </div>
        <form action="{{ route('submitlandLeaseContract') }}" enctype="multipart/form-data" method="POST">
            @csrf
            <div class="my-5 tabcontent">
                <p class="text-danger">
                    <span class="mm">စာချုပ်တွင် ပြင်ဆင်မည့် အချက်အလက်များသည် အဆိုပြုချက်ပါအချက်အလက်များတွင် ပါဝင်ပါသလား</span>
                    <span class="en">Is the information to be prepared in the contract included in the information in the proposal?</span>
                </p>
                <div class="form-check form-check-inline ms-2">
                    <input class="form-check-input" type="radio" name="landContract" id="landYes" value="1">
                    <label class="form-check-label" for="landYes">
                        Yes
                    </label>
                </div>
                <div class="form-check form-check-inline ms-2">
                    <input class="form-check-input" type="radio" name="landContract" id="landNo" value="0"
                        checked>
                    <label class="form-check-label" for="landNo">
                        No
                    </label>
                </div>
                <div class="d-none" id="landDiv">
                    <div class="my-3 bg-light py-2">
                        <div class="col-8 p-4 pb-4">
                            <p class="text-danger"><span class="en">Please choose land address for
                                    amendment. *</span><span class="mm">မြေငှားစာချုပ်တွင် ပြင်ဆင်မည့် မြေနေရာအား
                                    ရွေးချယ်ပါ။ *</span> </p>
                            <select class="form-control" name="land_id" id="land_id">
                                <option value="">Select</option>
                                @foreach ($lands as $val)
                                    <option value="{{ $val->id }}">{{ $val->DetailAddress }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div id="landInfo" class="d-none bg-light p-4 pb-4">
                        <p class="text-primary">
                            <span class="mm">ပြင်ဆင်လိုသည့် အချက်အလက်အား ရွေးချယ်ပြင်ဆင်ပါ။</span>
                            <span class="en">Choose and edit the information you want to.</span>
                        </p>
                        <div class="row">
                            <div class="col-4">
                                <fieldset class="form-group">
                                    <label class="required"><span class="mm">မြေငှားသက်တမ်း(စတင်)
                                        </span><span class="en">Land rights authorization period Start Date
                                        </span></label>
                                    <input type="date" class="form-control mt-2" name="landRentFrom" id="landRentFrom"
                                        onchange="calculateLandLeasePeriod()">
                                </fieldset>
                            </div>
                            <div class="col-4">
                                <fieldset class="form-group">
                                    <label class="required"><span class="mm">မြေငှားသက်တမ်း(ကုန်ဆုံး)
                                        </span><span class="en">Land rights authorization period End Date </span></label>
                                    <input type="date" class="form-control mt-2" name="landRentTo" id="landRentTo"
                                        onchange="calculateLandLeasePeriod()">
                                </fieldset>
                            </div>
                            <div class="col-4">
                                <fieldset class="form-group">
                                    <label class="required"><span class="mm">မြေငှားသက်တမ်းကာလ
                                        </span><span class="en">Land rights authorization period </span></label>
                                    <input type="text" class="form-control mt-2" name="leasePeriod" id="leasePeriod"
                                        readonly>
                                </fieldset>
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-6">
                                <fieldset class="form-group">
                                    <label class="required"><span class="mm">ပိုင်ရှင်အမျိုးအစား
                                        </span><span class="en">Owner of Land </span></label>
                                    <select class="form-control landOwnerType mt-2" name="landOwnerType" id="landOwnerType">
                                        <option value="1">Individual</option>
                                        <option value="2">Company</option>
                                        <option value="3">Govermment</option>
                                    </select>
                                </fieldset>
                            </div>
                            <div class="col-6 landIndividaul" id="LandInd">
                                <fieldset class="form-group">
                                    <label class="required"><span class="mm">မြေပိုင်ရှင်အမည်
                                        </span><span class="en">Name of current administrator of
                                            land/building </span></label>
                                    <input type="text" class="form-control mt-2" name="landIndName" id="landIndName">
                                </fieldset>
                            </div>
                        </div>
                        <div class="row landCompany mt-3">
                            <div class="col-6 ">
                                <fieldset class="form-group">
                                    <label class="required"><span class="mm">ကုမ္ပဏီအမည်
                                        </span><span class="en">Company Name </span></label>
                                    <input type="text" class="form-control mt-2" name="landComName" id="landComName">
                                </fieldset>
                            </div>
                            <div class="col-6">
                                <fieldset class="form-group">
                                    <label class="required"><span class="mm">ကုမ္ပဏီမှတ်ပုံတင်အမှတ်
                                        </span><span class="en">Company Registration No </span></label>
                                    <input type="text" class="form-control mt-2" name="landComReg" id="landComReg">
                                </fieldset>
                            </div>
                        </div>
                        <div class="row landGov mt-3">
                            <div class="col-12">
                                <fieldset class="form-group">
                                    <label class="required"><span class="mm">အစိုးရဌာနအမည်
                                        </span><span class="en">Government Name </span></label>
                                    <input type="text" class="form-control mt-2" name="landGovName" id="landGovName">
                                </fieldset>
                            </div>
                        </div>
                        <div class="row landContact mt-3">
                            <h6><span class="mm ">မြေ/အဆောက်အအုံနှင့်စပ်လျဉ်း၍ ဆက်သွယ်ရမည့် ပုဂ္ဂိုလ်</span><span
                                    class="en">Contact Information</span></h6>
                            <div class="col-6">
                                <fieldset class="form-group">
                                    <label class="required"><span class="mm">အမည်
                                        </span><span class="en">Name </span></label>
                                    <input type="text" class="form-control mt-2" name="landContactName"
                                        id="landContactName">
                                </fieldset>
                            </div>
                            <div class="col-6">
                                <fieldset class="form-group">
                                    <label class="required"><span class="mm">ရာထူး
                                        </span><span class="en">Position </span></label>
                                    <input type="text" class="form-control mt-2" name="landContactPosition"
                                        id="landContactPosition">
                                </fieldset>
                            </div>
                            <div class="col-6 mt-2">
                                <fieldset class="form-group">
                                    <label class="required"><span class="mm">ဖုန်းနံပါတ်
                                        </span><span class="en">Phone Number </span></label>
                                    <input type="text" class="form-control mt-2" name="landContactPhone"
                                        id="landContactPhone">
                                </fieldset>
                            </div>
                            <div class="col-6 mt-2">
                                <fieldset class="form-group">
                                    <label class="required"><span class="mm">အီးမေးလ်လိပ်စာ
                                        </span><span class="en">Email </span></label>
                                    <input type="text" class="form-control mt-2" name="landContactEmail"
                                        id="landContactEmail">
                                </fieldset>
                            </div>
                        </div>
                        <div class="row mt-2">
                            <h5><span class="mm"> မြေဧရိယာ</span><span class="en">Land Area</span></h5>
                            <div class="col-6">
                                <fieldset class="form-group">
                                    <label><span class="mm">ဧရိယာအကျယ်အဝန်း(ဧကနှင့်သာဖော်ပြရန်)</span><span
                                            class="en"> Land Area(In Acres) </span></label> <b
                                        class="text-danger">*</b>
                                    <input type="number" class="form-control mt-2" name="landArea" id="landArea">
                                </fieldset>
                            </div>
                            <div class="col-6">
                                <fieldset class="form-group">
                                    <label><span class="mm">မြေအမျိုးအစား</span><span class="en"> Type of Land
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
                                    <label><span class="mm">မြေငှားရမ်းခနှုန်းထား (တစ်နှစ်စာ)</span><span
                                            class="en"> Land/Building Lease Rate (Per Year)</span></label> <b
                                        class="text-danger">*</b>
                                    <input type="number" class="form-control mt-2" name="landLeasePriceYear"
                                        id="landLeasePriceYear">
                                </fieldset>
                            </div>
                            <div class="col-5">
                                <fieldset class="form-group">
                                    <label><span class="mm">မြေငှားရမ်းခနှုန်းထား (တစ်လစာ)</span><span class="en">
                                            Land/Building Lease Rate (Per Month) </span></label> <b
                                        class="text-danger">*</b>
                                    <input type="number" class="form-control mt-2" name="landLeasePriceMonth"
                                        id="landLeasePriceMonth">
                                </fieldset>
                            </div>
                            <div class="col-2">
                                <label class="required">
                                    <span class="mm">ငွေကြေး</span>
                                    <span class="en">Currency</span>
                                </label>
                                <select class="form-select mt-2" name="currency" id="currency">
                                    <option value="1">USD</option>
                                    <option value="2">MMK</option>
                                </select>
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-12">
                                <fieldset class="form-group">
                                    <label><span class="mm">လိပ်စာအသေးစိတ်</span><span class="en"> Address in
                                            Detail </span></label> <b class="text-danger">*</b>
                                    <br />
                                    <textarea class="form-control" name="landAddress" id="landAddress"></textarea>
                                </fieldset>
                            </div>
                        </div>
                        <div class="row mt-3">
                            <label class="mb-2"><span class="mm">ငှားရမ်းမည့် ပစ္စည်း</span><span class="en">
                                    Rent Types </span></label>
                            <div class="col-12">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" value="1" id="landCheck"
                                        name="rentTypeCheck">
                                    <label class="form-check-label" for="landCheck">
                                        <span class="en">Land</span><span class="mm">မြေ</span>
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" value="2" id="buildingCheck"
                                        name="rentTypeCheck">
                                    <label class="form-check-label" for="buildingCheck">
                                        <span class="en">Land and Building</span><span
                                            class="mm">မြေနှင့်အဆောက်အဦး</span>
                                    </label>
                                </div>
                            </div>
                        </div>
                        <label class="mt-2 text-danger"> <span class="en">Other Rental Items?</span><span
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
                            <div class="col-12">
                                <fieldset class="form-group">
                                    <label class="mb-2 required">
                                        <span class="en">Other Rental </span>
                                        <span class="mm">အခြားငှားရမ်းပစ္စည်း </span>
                                    </label>
                                    <textarea type="text" class="form-control mb-2" name="otherRental" id="others"></textarea>
                                </fieldset>
                            </div>
                        </div>
                        <div class="row d-none" id="buildingTable">
                            <div class="col-md-12 mt-3">
                                <h5><span class="mm"> အဆောက်အဦးအချက်အလက်</span><span class="en">Building
                                        Information</span></h5>
                                <button type="button" class="btn btn-sm btn-success my-1" data-bs-toggle="modal"
                                    data-bs-target="#building_info" id="buildingNewBtn"><i class="fa fa-plus-circle"></i>
                                    <span class="mm">အသစ်ထည့်ပါ</span><span class="en">Add</span></button>
                                <div class="form-group">
                                    <div class="row">
                                        <div class="col-sm-12">
                                            <table class="table table-bordered text-center">
                                                <thead>
                                                    <tr>
                                                        <th class="sorting" tabindex="0" aria-controls="DirectorTbl"
                                                            rowspan="1" colspan="1" style="width: 133px;">
                                                            <span class="mm">အရေအတွက်</span> <span
                                                                class="en">Quantity</span>
                                                        </th>
                                                        <th class="sorting" tabindex="0" aria-controls="DirectorTbl"
                                                            rowspan="1" colspan="1" style="width: 134px;">
                                                            <span class="mm">အတိုင်းအတာ</span> <span
                                                                class="en">Dimension</span>
                                                        </th>
                                                        <th class="sorting" tabindex="0" aria-controls="DirectorTbl"
                                                            rowspan="1" colspan="1" style="width: 134px;">
                                                            <span class="mm">ဧရိယာ</span> <span class="en">Area</span>
                                                        </th>
                                                        <th class="sorting" tabindex="0" aria-controls="DirectorTbl"
                                                            rowspan="1" colspan="1" style="width: 133px;">
                                                            <span class="mm">အလွှာ</span> <span
                                                                class="en">Floor</span>
                                                        </th>
                                                        <th width="10%" class="sorting sorting_asc" tabindex="0"
                                                            aria-controls="DirectorTbl" rowspan="1" colspan="1"
                                                            aria-sort="ascending" style="width: 48px;"
                                                            id="buildingActionCol">
                                                            <span class="mm">လုပ်ဆောင်ချက်</span> <span
                                                                class="en">Action</span>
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
                    </div>
                </div>
                <p class="my-4 text-danger"><span class="en">Please fill reson details of amendment in contract list
                        by list. *</span><span class="mm">စာချုပ်တွင် ပြင်ဆင်မည့် အချက်အလက်များကို အသေးစိတ်ပြည့်စုံစွာ
                        တင်ပြပါရန် *</span></p>
                <div class="border ms-1 mr-3">
                    @php
                        $i = 0;
                    @endphp
                    <div id="dynamic-attach-area" class="mt-3 px-2" value="{{ $i }}">
                        <div class="row">
                            <div class="col-md-6">
                                <label class="required" for=""><span class="en">Original </span><span
                                        class="mm">မူလ </span></label>
                                <textarea name="original[]" id="" class="form-control mt-1" required></textarea>
                            </div>
                            <div class="col-md-6">
                                <label class="required" for=""><span class="en">Amend </span><span
                                        class="mm">ယခုပြင်ဆင်ချက် </span></label>
                                <textarea name="amend[]" id="" class="form-control mt-1" required></textarea>
                            </div>
                        </div>
                        <div class="mt-3 d-flex justify-content-center">
                            <button type="button" onclick="addDynamicAttach()" id="dynamic-attach-add-more-btn"
                                class="btn btn-outline-green mb-3">+ Add More</button>
                        </div>
                    </div>
                </div>
                <div class="row mt-4">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <i class="fas fa-exclamation-triangle"></i> <!-- Font Awesome exclamation triangle icon -->
                            <ul class="list-unstyled">
                                @foreach ($errors->all() as $error)
                                    <li><i class="fas fa-caret-right"></i> {{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <div class="col-md-6">
                        <label class="required" for=""><span class="en">Cover letter (Completely written application
                                ) </span><span class="mm">ကုမ္ပဏီ၏တင်ပြစာ (ပြည့်စုံစွာရေးသားဖော်ပြထားသော
                                လျှောက်လွှာ) </span></label>
                        <input required type="file" accept="application/pdf" class="form-control mt-1" name="coverLetter">
                    </div>
                    <div class="col-md-6">
                        <label class="required" for=""><span class="en">BOD Resolution </span><span
                                class="mm">ဒါရိုက်တာအစည်းအဝေးဆုံးဖြတ်ချက် </span></label>
                        <input required type="file" accept="application/pdf" class="form-control mt-1" name="bod">
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col-md-6">
                        <label class="required" for=""><span class="en">Old Land Contract </span><span
                                class="mm">မူလစာချုပ် </span></label>
                        <input required type="file" accept="application/pdf" class="form-control mt-1" name="oldContract">
                    </div>
                    <div class="col-md-6">
                        <label class="required" for=""><span class="en">New Land Contract </span><span
                                class="mm">ပြင်ဆင်မည့်စာချုပ်(မူကြမ်း) </span></label>
                        <input required type="file" accept="application/pdf" class="form-control mt-1" name="newContract">
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col-md-6">
                        <label class="required" for=""><span class="en"> New land contract by MIC & Ministry of Law
                            </span><span class="mm">ပြည်ထောင်စုရှေ့နေချုပ်ရုံးနှင့် MIC တို့၏ သဘောထားမှတ်ချက်နှင့်အညီ
                                ပြင်ဆင်ထားသည့် ပြင်ဆင်မည့်စာချုပ် (အပြီးသတ်မူကြမ်း) </span></label>
                        <input required type="file" accept="application/pdf" class="form-control mt-1" name="micLandContract">
                    </div>
                    <div class="col-md-6">
                        <label class="required" for=""><span class="en">Application of amending contract by
                                government </span><span class="mm">အစိုးရဌာန၊ အစိုးရအဖွဲ့အစည်းနှင့် ချုပ်ဆိုထားသည့်
                                စာချုပ်ပြင်ဆင်ခြင်းကို သက်ဆိုင်ရာအစိုးရဌာန၊ အစိုးရအဖွဲ့အစည်းက ကော်မရှင်ထံတင်ပြသည့်
                                လျှောက်ထားလွှာ </span></label>
                        <input type="file" accept="application/pdf" required class="form-control mt-1" name="govLandContract">
                    </div>
                </div>
                <hr>
                <div class="d-flex justify-content-end mt-4">
                    <button class="btn btn-green me-2">Submit</button>
                    <a href="{{ route('applyForms') }}" class="btn btn-outline-danger">Cancel</a>
                </div>
            </div>
        </form>
        <br>
    </div>
    {{-- building information --}}
    <form class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" id="building_info" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel"><span class="mm">အဆောက်အအုံများ၏
                            အချက်အလက်များ</span><span class="en">Building Information </span></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body row">
                    <div id="errorBuilding">
                    </div>
                    <div class="col-6 form-group">
                        <fieldset class="form-group">
                            <label class="required"><span class="mm">အဆောက်အဦးအရေအတွက် </span><span class="en">Building
                                    Quantity </span></label>
                            <input type="number" min="0" step="any" class="form-control buildingInfoQty">
                        </fieldset>
                    </div>
                    <div class="col-6 form-group">
                        <fieldset class="form-group">
                            <label class="required"><span class="mm">အတိုင်းအတာ(အလွှာ) </span><span class="en">Dimensions
                                    (layers) </span></label>
                            <input min="0" type="number" class="form-control buildingInfoFloor">
                        </fieldset>
                    </div>
                    <div class="col-6 form-group mt-3">
                        <fieldset class="form-group">
                            <label class="required"><span class="mm">ယူနစ် </span><span class="en">Unit </span></label>
                            <select class="form-control form-select buildingUnit">
                                <option value="feet">စတုရန်းပေ</option>
                                <option value="meter">စတုရန်းမီတာ</option>
                            </select>
                        </fieldset>
                    </div>
                    <div class="col-6 form-group mt-3">
                        <fieldset class="form-group">
                            <label class="required"><span class="mm">ဧရိယာ </span><span class="en">Area </span></label>
                            <input min="0" type="number" step="any" class="form-control buildingHeight">
                        </fieldset>
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary addBuildingInfo">Save Changes</button>
                </div>
            </div>
        </div>
    </form>
    <script type="text/javascript">
        var addBuilding = "{{ URL::route('addBuilding') }}";
        var getBuilding = "{{ URL::route('getBuilding') }}";
        var deleteBuilding = "{{ URL::route('deleteBuilding') }}";
        var searchLand = "{{ URL::route('searchLand') }}";
        const noDataHTML =
            '<td class="text-center fw-bold text-secondary" style="height: 50px; vertical-align:middle;" colspan="9">No Data Added</td>';

        $('input[name="otherCheck"]').click(function(event) {
            if ($("#otherYes").is(":checked")) {
                $('#otherRental').removeClass('d-none');
                $('#others').prop('required',true);
            } else {
                $('#others').val("");
                $('#otherRental').addClass('d-none');
                $('#others').prop('required',false);
            }
        });
        $('input[name="rentTypeCheck"]').click(function() {
            if ($("#buildingCheck").is(":checked")) {
                $('#buildingTable').removeClass('d-none');
            } else {
                $('#buildingTable').addClass('d-none');
            }
        });

        $('input[name="landContract"]').click(function() {
            if ($("#landYes").is(":checked")) {
                $("#land_id").prop('required',true);
                $('#landDiv').removeClass('d-none');
            } else {
                $('#landDiv').addClass('d-none');
                $("#land_id").prop('required',false);
            }
        });
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $('#land_id').change(function(event) {
            if ($(this).val() == '') {
                $('#landInfo').addClass('d-none');
                $('#landRentFrom').prop('required',false);
                $('#landRentTo').prop('required',false);
                $('#landGovName').prop('required',false);
                $('#landContactName').prop('required',false);
                $('#landContactPosition').prop('required',false);
                $('#landContactPhone').prop('required',false);
                $('#landContactEmail').prop('required',false);
                $('#landArea').prop('required',false);
                $('#landType').prop('required',false);
                $('#landLeasePriceYear').prop('required',false);
                $('#landLeasePriceMonth').prop('required',false);
                $('#landAddress').prop('required',false);
                $('#landIndName').prop('required',false);
                $('#landComName').prop('required',false);
                $('#landComReg').prop('required',false);
            } else {
                $.ajax({
                    type: "get",
                    url: searchLand,
                    data: {
                        'id': $(this).val()
                    },
                    success: function(res) {
                        if (res.data['rentTypes'] == '1') {
                            $('#landCheck').prop('checked', true);
                            $('#buildingTable').addClass('d-none');
                        } else {
                            $('#buildingCheck').prop('checked', true);
                            $('#buildingTable').removeClass('d-none');
                        }
                        if (res.data['otherRental'] != null) {
                            $("#otherYes").prop('checked', true);
                            $('#otherRental').removeClass('d-none');
                            $('#others').prop('required',true);
                        } else {
                            $('#others').prop('required',false);
                            $("#otherNo").prop('checked', true);
                            $('#otherRental').addClass('d-none');
                        }
                        $('#landInfo').removeClass('d-none');
                        $('#landRentFrom').prop('required',true);
                        $('#landRentTo').prop('required',true);
                        $('#landContactName').prop('required',true);
                        $('#landContactPosition').prop('required',true);
                        $('#landContactPhone').prop('required',true);
                        $('#landContactEmail').prop('required',true);
                        $('#landArea').prop('required',true);
                        $('#landType').prop('required',true);
                        $('#landLeasePriceYear').prop('required',true);
                        $('#landLeasePriceMonth').prop('required',true);
                        $('#landAddress').prop('required',true);
                        $('#landRentFrom').val(res.data.leaseStartDate);
                        $('#landRentTo').val(res.data.leaseEndDate);
                        $('#leasePeriod').val(res.data.leasePeriod);
                        $(".landOwnerType option[value='" + res.data['OwnerType'] + "']").attr(
                            "selected", "selected");
                        $(".landOwnerType").val(res.data['OwnerType']);
                        $('#landIndName').val(res.data.Name);
                        $('#landComName').val(res.data.CompanyName);
                        $('#landComReg').val(res.data.CompanyRegistrationNo);
                        $('#landGovName').val(res.data.GovernmentName);
                        $('#landContactName').val(res.data.ContactName);
                        $('#landContactPosition').val(res.data.ContactPosition);
                        $('#landContactPhone').val(res.data.ContactPhone);
                        $('#landContactEmail').val(res.data.ContactEmail);
                        $('#landArea').val(res.data.landAreaAcres);
                        $('#landType').val(res.data.landType);
                        $('#landLeasePriceYear').val(res.data.leasePriceOneYear);
                        $('#landLeasePriceMonth').val(res.data.leasePriceOneMonth);
                        $("#currency option[value='" + res.data['currency_id'] + "']").attr("selected",
                            "selected");
                        $('#landAddress').val(res.data.DetailAddress);
                        $('#others').val(res.data.otherRental);

                        if (res.data['OwnerType'] == '1') {
                            $('.landCompany').hide();
                            $('.landGov').hide();
                            $('#landGovName').prop('required',false);
                            $('#landIndName').prop('required',true);
                            $('#landComName').prop('required',false);
                            $('#landComReg').prop('required',false);
                            $('.landContact').hide();
                            $('.landIndividaul').show();
                        } else if (res.data['OwnerType'] == '2') {
                            $('.landCompany').show();
                            $('.landGov').hide();
                            $('#landGovName').prop('required',false);
                            $('#landIndName').prop('required',false);
                            $('#landComName').prop('required',true);
                            $('#landComReg').prop('required',true);
                            $('.landContact').show();
                            $('.landIndividaul').hide();
                        } else if (res.data['OwnerType'] == '3') {
                            $('.landCompany').hide();
                            $('#landGovName').prop('required',true);
                            $('#landIndName').prop('required',false);
                            $('#landComName').prop('required',false);
                            $('#landComReg').prop('required',false);
                            $('.landGov').show();
                            $('.landContact').show();
                            $('.landIndividaul').hide();
                        }
                        $('#buildingInfo').html("");
                        if (res.buildings.length !== 0) {
                            $.each(res.buildings, function(key, item) {
                                $('#buildingInfo').append('<tr>\
                                           <td>' + item.qty + '</td>\
                                           <td>' + item.unit + '</td>\
                                           <td>' + item.area + '</td>\
                                           <td>' + item.floor + '</td>\
                                           <td><button class="btn btn-danger delete_buldingInfo btn-sm" type="button" value="' +
                                            item.id +
                                            '" ><i class="far fa-trash-alt"></i></button></td>\
                                       </tr>');
                            });
                        } else {
                            $('#buildingInfo').append(noDataHTML);
                        }
                    }
                });
            }
        });

        fetchBuildingInfo();
        $('.addBuildingInfo').click(function(e) {
            e.preventDefault();
            var data = {
                'land_id': $('#land_id').val(),
                'qty': $('.buildingInfoQty').val(),
                'unit': $('.buildingUnit').val(),
                'width': $('.buildingWidth').val(),
                'height': $('.buildingHeight').val(),
                'floor': $('.buildingInfoFloor').val(),
            };
            console.log(data);
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            $.ajax({
                type: "post",
                url: addBuilding,
                data: data,
                dataType: "json",
                success: function(response) {

                    if (response.status == 400) {
                        $('#errorBuilding').html("<ul class='alert alert-danger alert-dismissible'></ul>");
                        $.each(response.errors, function(key, err_values) {
                            $("#errorBuilding ul").append(
                            "<li>" + err_values  + "</li>"
                        );
                    });
                    $("#errorBuilding ul").append(
                        '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>'
                    );
                    } else {
                        $('#errorBuilding').html("");
                        alert(response.message);
                        $('#building_info').modal("hide");
                        building_info.reset();
                        fetchBuildingInfo();
                    }
                },
                error: function(response) {
                    console.log(response);
                }
            });
        });
        $("#building_info").on("hidden.bs.modal",function(){
            $('#errorBuilding').html("");
            this.reset();
        });

        function fetchBuildingInfo() {
            $.ajax({
                type: "get",
                url: getBuilding,
                data: {
                    'land_id': $('#land_id').val()
                },
                dataType: "json",
                success: function(response) {
                    $('#buildingInfo').html("");

                    if (response.buildingInfo.length !== 0) {
                        $.each(response.buildingInfo, function(key, item) {
                            $('#buildingInfo').append('<tr>\
                               <td>' + item.qty + '</td>\
                               <td>' + item.unit + '</td>\
                               <td>' + item.area + '</td>\
                               <td>' + item.floor + '</td>\
                               <td><button class="btn btn-danger delete_buldingInfo btn-sm" type="button" value="' + item
                                .id + '" ><i class="far fa-trash-alt"></i></button></td>\
                           </tr>');
                        });
                    } else {
                        $('#buildingInfo').append(noDataHTML);
                    }
                }
            });
        }
        $(document).on('click', '.delete_buldingInfo', function(e) {
            e.preventDefault();
            var buildingInfo = $(this).val();
            if (confirm("Are you sure you want to delete") == true) {
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });
                $.ajax({
                    type: "delete",
                    url: deleteBuilding,
                    data: {
                        buildingInfo: buildingInfo
                    },
                    success: function(response) {
                        alert(response.message);
                        fetchBuildingInfo();
                    }
                });
            }


        });
    </script>
    <script type="text/javascript">
        $('.landOwnerType').change(function(e) {
            e.preventDefault();
            var select = $(this).val();
            if (select == '1') {
                $('.landCompany').hide();
                $('#landGovName').prop('required',false);
                $('#landIndName').prop('required',true);
                $('#landComName').prop('required',false);
                $('#landComReg').prop('required',false);
                $('.landGov').hide();
                $('.landContact').hide();
                $('.landIndividaul').show();
            } else if (select == '2') {
                $('.landCompany').show();
                $('.landGov').hide();
                $('.landGov').find("input").val("");
                $('#landGovName').prop('required',false);
                $('#landIndName').prop('required',false);
                $('#landComName').prop('required',true);
                $('#landComReg').prop('required',true);
                $('.landContact').show();
                $('.landIndividaul').hide();
            } else {
                $('.landCompany').hide();
                $('.landGov').show();
                $('#landGovName').prop('required',true);
                $('#landIndName').prop('required',false);
                $('#landComName').prop('required',false);
                $('#landComReg').prop('required',false);
                $('.landContact').show();
                $('.landIndividaul').hide();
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
                alert('Start date must be before end date');
                $('#landRentTo').val('');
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
        // Dynamic Attachment Form 1
        var i = 0;
        const dynamicAttachArea = document.getElementById("dynamic-attach-area");
        const dynamicAttachAddMoreBtn = document.getElementById("dynamic-attach-add-more-btn");

        function addDynamicAttach() {
            dynamicAttachArea.insertAdjacentHTML("beforeend",
                `

    <div class="mt-3" id='dynamic-attach-input-${i}'>
    <hr>
    <div class="row mt-2">
        <div class="col-md-6">
            <label class="required" for=""><span class="en">Original </span><span class="mm">မူလ </span></label>
            <textarea name="original[]" id="" class="form-control mt-1" required></textarea>
        </div>
        <div class="col-md-6">
            <label class="required" for=""><span class="en">Amend </span><span class="mm">ယခုပြင်ဆင်ချက် </span></label>
            <textarea name="amend[]" id="" class="form-control mt-1" required></textarea>
        </div>
    </div>

    <div class="my-3 d-flex justify-content-center">
     <button type='button' onclick="deleteDyanmicAttach('dynamic-attach-input-${i}')" class="ms-2 btn btn-danger mb-3" style="text-align:center;">Delete</button>
    </div>

    </div>



    `);

            i++;
            dynamicAttachAddMoreBtn.scrollIntoView();
        }

        function deleteDyanmicAttach(id) {
            dynamicAttachArea.removeChild(document.getElementById(id));
        }
    </script>
@endsection
