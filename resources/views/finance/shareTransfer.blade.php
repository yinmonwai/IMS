@extends('layouts.customLayout')

@section('navbar')
    <x-navbar />
@endsection


@section('content')
    <style>
        .border {
            padding: 10px 12px;
            border: 1px solid #7a7a52 !important;
        }

        .formborder {
            padding: 10px 25px;
            border: 1px solid #7a7a52 !important;
        }
    </style>

    <div class="container">
        <div class="mb-5">
            <div class="row">
                <div class="col-6">
                    <p class="my-5 "><span class="mm">သို့</span><span class="en">To </span> <strong> <br /><br />
                            &nbsp; &nbsp; &nbsp; &nbsp;<span class="mm "> ဥက္ကဋ္ဌ</span> <span class="en">Chairman
                            </span> <br /> &nbsp; &nbsp; &nbsp; &nbsp;<span class="en"> Myanmar Investment
                                Commission</span><span class="mm ">မြန်မာနိုင်ငံရင်းနှီးမြှုပ်နှံကော်မရှင်</span>
                        </strong></p>
                </div>
                <div class="col-6">
                    <p class="my-5 text-end fw-bold">IC3</p>
                </div>
            </div>
            <p class="mt-4 "><span class="en mr-5">Subject:</span><span class="mm mr-5">အကြောင်းအရာ။</span>
                <span class="en"><b>Change Share Transfer</b></span>
                <span class="mm"><b>အစုရှယ်ယာလွှဲပြောင်းခွင့်ပြုပါရန် တင်ပြခြင်း ။</b></span>
            </p>
            {{-- <p class="mt-3 fst-italic en">We hereby request for a letter of approval by the Myanmar Investment Commission (MIC) to define commercial date.</p>
        <p class="mt-3 fst-italic mm">စီးပွားဖြစ်စတင်ဆောင်ရွက်သည့်နေ့အား သတ်မှတ်ပေးပါရန်နှင့် ဝင်ငွေခွန်ကင်းလွတ်ခွင့်ပြုပါရန် တင်ပြအပ်ပါသည်။</p> --}}
        </div>
        <form action="{{ route('shareTransferStore') }}" class="formborder" method="post" enctype="multipart/form-data">
            @csrf
            <br>
            <label>
                <span class="mm"><b> မူလ </b></span>
                <span class="en"><b> As Per Proposal </b></span>
            </label><br>
            <div class="row">
                <div class="col-md-12 mt-1">

                    <span class="mm">ရှယ်ယာရှင်များ</span><span class="en"> Shareholders</span>
                    <br>
                    {{-- <table class="table table-bordered text-center mt-2">
                        <thead>
                            <tr>
                                <th><span class="mm">အမည်</span> <span class="en"> Name</span></th>
                                <th><span class="mm">ရင်းနှီးမြှုပ်နှံသူအမျိုးအစား</span> <span
                                        class="en">Shareholder Type</span></th>
                                <th><span class="mm">ဖွဲ့စည်းတည်ထောင်သည့်နိုင်ငံ/နိုင်ငံသား</span> <span
                                        class="en">Incorporated Country</span></th>
                                <th><span class="mm">ရင်နှီးမြှုပ်နှံသည့်အချိုး</span> <span class="en">Investment
                                        Ratio</span></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($shareHolder as $result)
                                <tr>
                                    @if ($result->name != null)
                                        <td>{{ $result->name }}</td>
                                    @elseif($result->CompanyName != null)
                                        <td>{{ $result->CompanyName }}</td>
                                    @elseif($result->GovernmentName != null)
                                        <td>{{ $result->GovernmentName }}</td>
                                    @endif
                                    <td>{{ $result->type }}</td>
                                    <td>{{ $result->nationality?->NationalityName }}{{$result->country?->CountryName}}</td>
                                    <td>{{ $result->ratio }}</td>
                                </tr>
                            @endforeach

                        </tbody>
                    </table> --}}
                    @include('proposal.shareholder-table',[
                        'class'=>'shareHolderTable1',// shareHolder table from form
                        'actionOrNot'=> 0, // hide action column
                    ])
                </div>
            </div>
            <h6 class="mt-2">
                <span class="mm"><b> ယခုပြောင်းလဲမည့်အကြောင်းအရာ</b></span>
                <span class="en"><b> Information to be changed now</b></span>
            </h6>
            @error('information')
                <div class="alert alert-danger alert-dismissible">
                        {{ $message }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @enderror
            <div class="row">
                <div class="col-md-12 mt-1">
                    <span class="mm">ရှယ်ယာရှင်များ</span><span class="en"> Shareholders</span>
                    <br>
                    <button type="button" class="btn btn-sm btn-success mt-3" data-bs-toggle="modal"
                        data-bs-target="#investment_company"><i class="fa fa-plus-circle"></i> New</button>
                    <div class="form-group">
                        <div class="row">
                            <div class="col-sm-12">
                                {{-- <table class="table table-bordered text-center">
                                    <thead>
                                        <tr>
                                            <th><span class="mm">အမည်</span> <span class="en"> Name</span></th>
                                            <th><span class="mm">ရင်းနှီးမြှုပ်နှံသူအမျိုးအစား</span> <span
                                                    class="en">Shareholder Type</span></th>
                                            <th><span class="mm">ဖွဲ့စည်းတည်ထောင်သည့်နိုင်ငံ/နိုင်ငံသား </span> <span
                                                    class="en">Incorporated Country</span></th>
                                            <th><span class="mm">ရင်းနှီးမြှုပ်နှံသည့်အချိုး</span> <span
                                                    class="en">Investment Ratio</span></th>
                                            <th width="10%" class="sorting sorting_asc" tabindex="0"
                                                aria-controls="DirectorTbl" rowspan="1" colspan="1"
                                                aria-sort="ascending" style="width: 48px;">
                                                <span class="mm">လုပ်ဆောင်ချက်</span> <span class="en">Action</span>
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody id="investComTable">
                                    </tbody>
                                </table> --}}
                                @include('proposal.shareholder-table',[
                                    'class' => 'investComTable',
                                    'actionOrNot' => 1 //show action column
                                ])
                            </div>
                        </div>
                    </div>
                </div>
            </div>


            <div class="row mt-2">
                <div class="col-12 ">
                    <fieldset class="form-group">
                        <label class="required"><span class="mm">ပြောင်းလဲရသည့်အကြောင်းအရင်း </span><span class="en">Amend Reason
                            </span></label>
                        <br />
                        <textarea class="form-control" name="amendReason" required>{{old('amendReason')}}</textarea>
                    </fieldset>
                </div>
            </div>
            <div>
                <h4 style="font-size: 18px;" class="mt-3"><span class="en">Change Form of Investment ?</span><span
                        class="mm">ရှယ်ရာလွှဲပြောင်းခြင်းကြောင့်ရင်နှီးမြုပ်နှံမှုပုံစံပြောင်းပါသလား?</span></h4>
                <input type="radio" id="shareYes" name="shareType" value="1" style="width: 15px; height:15px;">
                <label for="shareYes" style="margin-right: 20px;"><span class="en">Yes </span><span
                        class="mm">Yes</span></label>

                <input type="radio" id="shareNo" name="shareType" value="1" style="width: 15px; height:15px;"
                    checked>
                <label for="shareNo"><span class="en">No </span><span class="mm">No</span></label>
            </div>
            <div class="row parentCom">
                <div class="col  ">
                    <label for="" class=" text-danger">ရှယ်ရာလွှဲပြောင်းခြင်းကြောင့် ရင်နှီးမြုပ်နှံမှုပုံစံ
                        ပြောင်းလဲမှုရှိပါက ရင်နှီးမြုပ်နှံမှုပုံစံပြောင်းလဲခြင်းကို ထပ်မံလျှောက်ထားရန်လိုအပ်ပါသည်။ </label>
                    {{-- <label for="" class="en text-danger">If yes, please notify or request approval from MIC to change particulars related to the investment type. You can do this in the Permit Amendment section of the Investor Portal </label> --}}
                </div>
            </div>
            <div class=" mt-3">
                <div class="row">
                    <div class="col-md-4">
                        <label class="required" for=""><span class="en">Cover Letter </span><span
                                class="mm">ကုမ္ပဏီမှလျှောက်ထားသည့်စာ
                            </span></label>
                        <input type="file" class="form-control mt-1" name="CVAttach" required>
                    </div>
                    <div class="col-md-4">
                        <label for="" class="required"><span class="en">Board of Directors' resolution </span><span
                                class="mm">ဒါရိုက်တာအဖွဲ့အစည်းအဝေးဆုံးဖြတ်ချက် </span></label>
                        <input type="file" class="form-control mt-1" name="bod" required>
                    </div>
                    <div class="col-md-4">
                        <label class="required" for=""><span class="en">Company Extract </span><span
                                class="mm">ကုမ္ပဏီအချက်အလက်အကျဉ်းချုပ် </span></label>
                        <input type="file" class="form-control mt-1" name="extract" required>
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col-md-4">
                        <label for=""><span
                                class="mm">ယခင်ရှယ်ယာလွှဲပြောင်းလဲခဲ့သောစာရွက်စာတမ်းများ</span><span
                                class="en">Previous Share Transfer </span></label>
                        <input type="file" class="form-control mt-1" name="preAmend">
                        <small style="color: red;"><span
                                class="mm">တစ်ကြိမ်မှပြောင်းလဲခဲ့ခြင်းမရှိပါကထည့်ရန်မလိုပါ</span><span
                                class="en">If no previous form of investment amend (No need to attach a
                                file)</span></small>
                    </div>

                    <div class="col-md-4">
                        <label for="" class="required"><span class="en">Share Transfer Agreement (Draft is acceptable)
                            </span><span class="mm">အစုရှယ်ယာလွှဲပြောင်းစာချုပ် (မူကြမ်း) </span></label>
                        <input type="file" class="form-control mt-1" name="shareTransfer" required>

                    </div>
                    <div class="col-md-4">
                        <label for="" class="required"><span class="en">Form 8 (attached required documents) </span><span
                                class="mm">ပုံစံ (၈) (လိုအပ်သည့်အထောက်အထားများပူးတွဲရန်) </span></label>
                        <input type="file" class="form-control mt-1" name="form8" required>
                    </div>
                    <div class="col-md-4 mt-3">
                        <label for="" class="required"><span class="en">Recommendation letter </span><span
                                class="mm">အခွန်ကင်းရှင်းကြောင်းထောက်ခံချက်
                            </span></label>
                        <input type="file" class="form-control mt-1" name="taxFree" required>
                        <small class="form-text" style="color: red;">*<span class="en">Recommendation letter for the
                                clearance of taxes(including commitment letter for capital gain tax if necessary)</span>
                            <span class="mm">အခွန်ကင်းရှင်းကြောင်းထောက်ခံချက်(လိုအပ်ပါကအခြေပစ္စည်းလွှဲပြောင်းရောင်းချ
                                ခြင်း၊ လဲလှယ်ခြင်းမှ ရရှိသည့် မြတ်စွန်းငွေအပေါ် ပေးဆောင်ရသည့် အခွန်ကို ပေး
                                ဆောင်မည်ဖြစ်ကြောင်း ကတိခံဝန်ချက်) *</span></small>
                    </div>

                </div>
                <div class="mt-1 d-flex justify-content-center">
                    <label>
                        <b>
                            <span class="en">Any Additional Attachments ?</span>
                            <span class="mm">နောက်ထပ် ပူးတွဲပါဖိုင်များ ရှိပါသလား ။</span>
                        </b>
                    </label>
                    <div class="ms-3">
                        <input name="add-more-attach" onclick="return showHideMoreAttach(true)" type="radio">
                        <label for="">Yes</label>
                    </div>
                    <div class="ms-3">
                        <input name="add-more-attach" onclick="return showHideMoreAttach(false)" id="more-attach-no"
                            type="radio" checked>
                        <label for="">No</label>
                    </div>
                </div>
                <div id="more-attach" class="mt-3 d-none">
                    <p class="fs-5">
                        <span class="en">Additional Attachments</span>
                        <span class="mm">နောက်ထပ် ပူးတွဲပါဖိုင်များ</span>
                    </p>
                    <div id="more-attach-append-area">
                        <div class="d-flex px-1 mt-2">
                            <input class="form-control addattach" type="file" name="addAttach[]">
                            <input placeholder="description" class="form-control ms-2 desc" type="text"
                                name="descAttach[]">
                        </div>
                    </div>

                    <div class="d-flex justify-content-center mt-3" id="add-more-attachs-btn">
                        <button type="button" onclick="addMoreAttachment()" class="btn btn-outline-green btn-sm">+ Add
                            More</button>
                    </div>
                </div>
                <hr class="mt-3">
                <div class=" d-flex justify-content-end">
                    <button class="btn btn-green me-2">Submit</button>
                    <a href="{{ route('applyForms') }}" class="btn btn-outline-danger">Cancel</a>
                </div>
            </div>
        </form>
    </div>

    {{-- share holder information --}}
    <div class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" id="investment_company" tabindex="-1" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content ">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel"><span class="mm"> အစုရှယ်ယာရှင် ၏
                            အချက်အလက်များ</span><span class="en"> Shareholder Information</span></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="addInvestCom" method="POST">
                    @csrf
                    <div class="modal-body ">
                        <div id="errorInvest">
                        </div>
                        <div class="row">
                            <div class="col form-group">
                                <fieldset class="form-group">
                                    <label class="required"><span class="mm"> အဖွဲ့အစည်း အမျိုးအစား </span><span class="en">
                                            Organization Type </span></label>
                                    <select class="form-control shareHolderType" name="type">
                                        <option value="Individual">Individual</option>
                                        <option value="Company">Company</option>
                                        <option value="Government">Government</option>
                                    </select>

                                </fieldset>
                            </div>
                            <div class="col form-group" id="individualName">
                                <fieldset class="form-group">
                                    <label class="required"><span class="mm">အမည် </span><span class="en">Name </span></label>
                                    <input type="text" class="form-control shareHolderName" name="shareHolderName">
                                </fieldset>
                            </div>

                            <div class="col form-group d-none" id="shareComName">
                                <fieldset class="form-group">
                                    <label class="required"><span class="mm">ကုမ္ပဏီအမည်</span><span class="en">Company Name
                                        </span></label>
                                    <input type="text" class="form-control " name="shareCompanyName">
                                </fieldset>
                            </div>

                            <div class="col form-group d-none" id="shareGovName">
                                <fieldset class="form-group">
                                    <label class="required"><span class="mm">အစိုးရဌာနအမည်</span><span class="en">Government
                                            Department/Organization</span></label>
                                    <input type="text" class="form-control" name="shareGovernmentName">
                                </fieldset>
                            </div>
                        </div>
                        <div class="row mt-3 " id="shareIndividual">
                            <div class="col-6 form-group ">
                                <fieldset class="form-group">
                                    <label class="required"><span class="mm"> နိုင်ငံသား </span><span class="en">
                                            Nationality</span></label>
                                    <select class="form-control sharenationality " name="shareNationality">
                                        <option value="">Select</option>
                                        @foreach ($nationality as $result)
                                            <option value="{{ $result->id }}">{{ $result->NationalityName }}</option>
                                        @endforeach
                                    </select>

                                </fieldset>
                            </div>
                            <div class="col-6 form-group">
                                <fieldset class="form-group">
                                    <label class="required"><span class="mm">
                                            နိုင်ငံသားမှတ်ပုံတင်အမှတ်/နိုင်ငံကူးလက်မှတ်အမှတ်</span><span class="en">NRC
                                            No./Passport No.</span></label>
                                    <input type="text" class="form-control " name="sharePassport">
                                </fieldset>
                            </div>
                        </div>
                        <div class="row d-none mt-3" id="shareComRegNo">
                            <div class="col-4 form-group">
                                <fieldset class="form-group">
                                    <label class="required"><span class="mm">ကုမ္ပဏီမှတ်ပုံတင်အမှတ်</span><span
                                            class="en">Registration Number </span></label>
                                    <input type="text" class="form-control " name="shareCompanyRegNo">
                                </fieldset>
                            </div>
                            <div class="col-4 form-group">
                                <fieldset class="form-group">
                                    <label class="required"><span class="mm">ကုမ္ပဏီမှတ်ပုံတင်ရသည့်ရက်စွဲ</span><span
                                            class="en">Company Registration Date </span></label>
                                    <input type="date" class="form-control " name="shareCompanyRegDate">
                                </fieldset>
                            </div>
                            <div class="col-4 form-group ">
                                <fieldset class="form-group">
                                    <label class="required"><span class="mm"> နိုင်ငံ </span><span class="en">
                                            Country</span></label>
                                    <select class="form-control Country2 " name="country2">
                                        <option value="">Select</option>
                                        @foreach ($countries as $result)
                                            <option value="{{ $result->id }}">{{ $result->CountryName }}</option>
                                        @endforeach
                                    </select>

                                </fieldset>
                            </div>
                        </div>
                        <div class="row mt-3 d-none" id="shareGov">
                            <div class="col-12 mt-3">
                                <fieldset class="form-group">
                                    <label><span class="mm">နေရပ်လိပ်စာအသေးစိတ် (အမှတ်၊ လမ်း၊ ရပ်ကွက်၊ မြို့နယ်၊ မြို့၊
                                            နိုင်ငံ)</span><span class="en"> Detail Address</span></label> <b
                                        class="text-danger">*</b>
                                    <br />
                                    <textarea class="form-control " name="shareGovAddress"></textarea>
                                </fieldset>
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-6">
                                <fieldset class="form-group">
                                    <label class="required"><span class="mm">အရေအတွက်</span><span class="en">Number of
                                            Share</span></label>
                                    <input type="number" min="0" step="0.01" class="form-control shareqty mt-2" name="shareQty">
                                </fieldset>
                            </div>

                            <div class="col-6">
                                <fieldset class="form-group">
                                    <label class="required"><span class="mm">ရှယ်ယာအချိုး</span><span class="en">Share Ratio
                                        </span></label>
                                    <input type="number" min="0" step="0.01" class="form-control shareratio mt-2" name="shareRatio">
                                </fieldset>
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-4">
                                <fieldset class="form-group">
                                    <label class="required"><span class="mm">တစ်စုနှုန်းထား</span><span class="en">Share issued
                                            price</span></label>
                                    <input type="number" min="0" step="0.01" class="form-control sharerate  mt-2" name="shareRate">
                            </div>
                            <div class="col-4">
                                <fieldset class="form-group">
                                    <label class="required"><span class="mm">စုစုပေါင်းတန်ဖိုး</span><span class="en">Total
                                            Amount</span></label>
                                    <input type="number" min="0" step="0.01" class="form-control sharetotal mt-2" name="shareTotal">
                                </fieldset>
                            </div>
                            <div class="col-4">
                                <label class="required"><span class="mm"> ငွေကြေးပုံစံ </span><span class="en">
                                        Currency</span></label>
                                <select class="form-control currency mt-2" name="currency">
                                    <option value="">Select</option>
                                    @foreach ($currencies as $result)
                                        <option value="{{ $result->id }}">{{ $result->type }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div id="ultimate_shareholder">
                            <div class="row mt-3">
                                <div class="col-12 mt-3">
                                    <fieldset class="form-group">
                                        <h5>
                                            <span class="mm">အဆင့်အမြင့်ဆုံး ရင်းနှီးမြှုပ်နှံသူ အချက်အလက်</span>
                                            <span class="en">Ultimate Investor's Information</span>
                                        </h5>
                                        <hr style="color: green;" />
                                    </fieldset>
                                </div>
                            </div>
                            <div class="row mt-3">
                                <div class="col-6 mt-3">
                                    <fieldset class="form-group">
                                        <label class="required"><span class="mm">အဆင့်အမြင့်ဆုံးရင်းနှီးမြှုပ်နှံသူအမည် </span><span class="en">Ultimate Investor Name </span></label>
                                        <input type="text" class="form-control ultiInvest" name="ultiInvest" required>
                                    </fieldset>
                                </div>
                                <div class="col-6 mt-3">
                                    <fieldset class="form-group">
                                        <label class="required"><span class="mm">အဆင့်အမြင့်ဆုံးရင်းနှီးမြှုပ်နှံသူနိုင်ငံ</span><span class="en">Ultmate Investor Country</span></label>
                                        <select class="form-control ultiCountry" name="ultiCountry" required>
                                            <option value="">Select</option>
                                            @foreach ($countries as $result)
                                                <option value="{{ $result->id }}">{{ $result->CountryName }}</option>
                                            @endforeach
                                        </select>
                                    </fieldset>
                                </div>
                            </div>
                        </div>

                        <div class="row mt-3">
                            <div class="col-12 mt-3">
                                <fieldset class="form-group">
                                    <h5>
                                        <span class="mm">အစုရှယ်ယာရှင်၏ ရင်းနှီးမြှုပ်နှံမှု ထည့်ဝင်မှု စာရင်း</span>
                                        <span class="en">List of shareholder's investment contributions</span>
                                    </h5>
                                    <hr style="color: green;" />
                                </fieldset>
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-4 mt-3">
                                <fieldset class="form-group totalForm">
                                    <label><span class="mm">ငွေသားထည့်ဝင်မှု</span><span class="en">In
                                            Cash</span></label>
                                    <input type="number" class="form-control amout" name="incash">
                                </fieldset>
                            </div>
                            <div class="col-4 mt-3">
                                <fieldset class="form-group totalForm">
                                    <label><span class="mm">ငွေ​သားမဟုတ်သည့် ထည့်ဝင်မှု</span><span class="en">In
                                            Kind</span></label>
                                    <input type="number" class="form-control amout" name="inkind">
                                </fieldset>
                            </div>
                            <div class="col-4 mt-3">
                                <fieldset class="form-group totalForm">
                                    <label><span class="mm">ချေး​ငွေထည့်ဝင်မှု</span><span
                                            class="en">Loan</span></label>
                                    <input type="number" class="form-control amout" name="loan">
                                </fieldset>
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-4 mt-3">
                                <fieldset class="form-group">
                                    <label><span class="mm">စုစု​ပေါင်းရင်းနှီးမြှုပ်နှံ​ငွေ</span><span
                                            class="en">Total Currency</span></label>
                                    <input id="ckltotal" class="form-control total" disabled type="number" name="ckltotal">
                                    <input id="ckltotal1" class="total" type="hidden" name="ckltotal1">
                                </fieldset>
                            </div>
                            <div class="col-4 mt-2">
                                <fieldset class="form-group">
                                    <label><span class="mm">ငွေကြေးပုံစံ</span><span class="en">Currency
                                        </span></label>
                                    <select class="form-control currency2 mt-2" name="currency2_id">
                                        <option value="">Select</option>
                                        @foreach ($currencies as $result)
                                            <option value="{{ $result->id }}">{{ $result->type }}</option>
                                        @endforeach
                                    </select>
                                </fieldset>
                            </div>
                            <div class="col-4 mt-3">
                                <fieldset class="form-group">
                                    <label><span class="mm">စုစု​ပေါင်းရင်းနှီးမြှုပ်နှံ​မှု(%)</span><span
                                            class="en">Total %</span></label>
                                    <input type="number" oninput="Percentvalidate()" class="form-control total"
                                        name="totalpercent">
                                </fieldset>
                            </div>
                            <div class="mt-2">
                                <p id="overText" class="float-end text-danger" style="font-size: 0.8rem;"></p>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Save changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- share holder information show --}}
    <div class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" id="shareholderDetail" tabindex="-1" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel"><span class="mm"> အစုရှယ်ယာရှင် ၏
                            အချက်အလက်များ</span><span class="en"> Shareholder Information</span></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body ">
                    <div class="row first_shareHolder">


                    </div>
                    <div class="row second_shareHolder  mt-3">

                    </div>
                    <div class="row third_shareHolder  mt-3">

                    </div>
                    <div class="row mt-3">
                        <div class="col-6">
                            <fieldset class="form-group">
                                <label><span class="mm">အရေအတွက်</span><span class="en">Number of
                                        Share</span></label>
                                <input type="number" id="shareQty" class="form-control  mt-2" disabled>
                            </fieldset>
                        </div>

                        <div class="col-6">
                            <fieldset class="form-group">
                                <label><span class="mm">ရှယ်ယာအချိုး</span><span class="en">Share Ratio
                                    </span></label>
                                <input type="number" id="shareRatio" class="form-control   mt-2" disabled>
                            </fieldset>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-4">
                            <fieldset class="form-group">
                                <label><span class="mm">တစ်စုနှုန်းထား</span><span class="en">Share issued
                                        price</span></label>
                                <input type="text" class="form-control   mt-2" id="shareRate" disabled>
                        </div>
                        <div class="col-4">
                            <fieldset class="form-group">
                                <label><span class="mm">စုစုပေါင်းတန်ဖိုး</span><span class="en">Total
                                        Amount</span></label>
                                <input type="text" class="form-control  mt-2" id="shareTotal" disabled>
                            </fieldset>
                        </div>
                        <div class="col-4">
                            <label><span class="mm"> ငွေကြေးပုံစံ </span><span class="en"> Currency</span></label>
                            <select class="form-control mt-2" name="currency" id="currency" disabled>
                                <option value="">Select</option>
                                @foreach ($currencies as $result)
                                    <option value="{{ $result->id }}">{{ $result->type }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div id="ultimate_shareholder">
                        <div class="row mt-3">
                            <div class="col-12 mt-3">
                                <fieldset class="form-group">
                                    <h5>
                                        <span class="mm">အဆင့်အမြင့်ဆုံး ရင်းနှီးမြှုပ်နှံသူ အချက်အလက်</span>
                                        <span class="en">Ultimate Investor's Information</span>
                                    </h5>
                                    <hr style="color: green;" />
                                </fieldset>
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-6 mt-3">
                                <fieldset class="form-group">
                                    <label class="required"><span class="mm">အဆင့်အမြင့်ဆုံးရင်းနှီးမြှုပ်နှံသူအမည်</span><span class="en">Ultimate Investor Name</span></label>
                                    <input id="ultiInvest" type="text" class="form-control ultiInvest" name="ultiInvest" disabled>
                                </fieldset>
                            </div>
                            <div class="col-6 mt-3">
                                <fieldset class="form-group">
                                    <label class="required"><span class="mm">အဆင့်အမြင့်ဆုံးရင်းနှီးမြှုပ်နှံသူနိုင်ငံ</span><span class="en">Ultmate Investor Country</span></label>
                                    <select id="ultiCountry" class="form-control ultiCountry" name="ultiCountry" disabled>
                                        <option value="">Select</option>
                                        @foreach ($countries as $result)
                                            <option value="{{ $result->id }}">{{ $result->CountryName }}</option>
                                        @endforeach
                                    </select>
                                </fieldset>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-12 mt-3">
                            <fieldset class="form-group">
                                <h5>
                                    <span class="mm">အစုရှယ်ယာရှင်၏ ရင်းနှီးမြှုပ်နှံမှု ထည့်ဝင်မှု စာရင်း</span>
                                    <span class="en">List of shareholder's investment contributions</span>
                                </h5>
                                <hr style="color: green;" />
                            </fieldset>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-4 mt-3">
                            <fieldset class="form-group totalForm">
                                <label><span class="mm">ငွေသားထည့်ဝင်မှု</span><span class="en">In
                                        Cash</span></label>
                                <input id="incash" type="number" class="form-control amout" name="incash" disabled>
                            </fieldset>
                        </div>
                        <div class="col-4 mt-3">
                            <fieldset class="form-group totalForm">
                                <label><span class="mm">ငွေ​သားမဟုတ်သည့် ထည့်ဝင်မှု</span><span class="en">In
                                        Kind</span></label>
                                <input id="inkind" type="number" class="form-control amout" name="inkind" disabled>
                            </fieldset>
                        </div>
                        <div class="col-4 mt-3">
                            <fieldset class="form-group totalForm">
                                <label><span class="mm">ချေး​ငွေထည့်ဝင်မှု</span><span
                                        class="en">Loan</span></label>
                                <input id="loan" type="number" class="form-control amout" name="loan" disabled>
                            </fieldset>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-4 mt-3">
                            <fieldset class="form-group">
                                <label><span class="mm">စုစု​ပေါင်းရင်းနှီးမြှုပ်နှံ​ငွေ</span><span
                                        class="en">Total Currency</span></label>
                                <input id="ckltotal2" class="form-control total" type="number" name="ckltotal" disabled>
                            </fieldset>
                        </div>
                        <div class="col-4 mt-2">
                            <fieldset class="form-group">
                                <label><span class="mm">ငွေကြေးပုံစံ</span><span class="en">Currency
                                    </span></label>
                                <select id="currency2_id" class="form-control currency mt-2" name="currency" disabled>
                                    <option value="">Select</option>
                                    @foreach ($currencies as $result)
                                        <option value="{{ $result->id }}">{{ $result->type }}</option>
                                    @endforeach
                                </select>
                            </fieldset>
                        </div>
                        <div class="col-4 mt-3">
                            <fieldset class="form-group">
                                <label><span class="mm">စုစု​ပေါင်းရင်းနှီးမြှုပ်နှံ​မှု(%)</span><span
                                        class="en">Total %</span></label>
                                <input id="totalpercent" type="number" class="form-control total" name="totalpercent" disabled>
                            </fieldset>
                        </div>
                        <div class="mt-2">
                            <p id="overText" class="float-end text-danger" style="font-size: 0.8rem;"></p>
                        </div>
                    </div>


                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        var nationality = @json($nationality);
        var country = @json($countries);
        var investComAmendAdd = "{{ URL::route('addAmendInvestCompany') }}";
        var investComAmendGet = "{{ URL::route('getInvestCompanyAmend') }}";
        var investComAmendDel = "{{ URL::route('deleteInvestCompanyAmend') }}";
        var investComDetail = "{{ URL::route('detailInvestCom') }}";
    </script>
    <script src="{{ asset('js/customJSFiles/profile/amendFormofInvest.js') }}"></script>

    <script>
        function Percentvalidate() {
            $('#totalpercent').val();
            let totalValue = $('#totalpercent').val();
            let Over100 = "* Total value of In Cash, In Kind and Loan must not exceed 100%"
            if (totalValue > 100) {
                $('#overText').html(Over100);
                $('#button100').prop('disabled', true);
            } else {
                console.log("Lower the 100");
                $('#overText').html('');
                $('#button100').prop('disabled', false);
            }
        };
        $('.totalForm').on('input', '.amout', function() {
            var totalSum = 0;
            $('.totalForm .amout').each(function() {
                var inputValue = $(this).val();
                if ($.isNumeric(inputValue)) {
                    totalSum += parseFloat(inputValue);
                }
            });
            $('#ckltotal').val(totalSum);
            $('#ckltotal1').val(totalSum);
            // let totalValue = $('#ckltotal').val();
            // let totalValue1 = $('#ckltotal1').val();
            $('#overText').html('');
            $('#button100').prop('disabled', false);
        });
        $(document).ready(function() {
            const noDataHTML =
                '<td class="text-center fw-bold text-secondary" style="height: 50px; vertical-align:middle;" colspan="9">No Data Added</td>';

            $('.shareHolderType').change(function(e) {
                e.preventDefault();
                var select = $(this).val();
                if (select == 'Individual') {
                    $("#shareGovName,#shareComName,#shareGov,#shareComRegNo").addClass('d-none');
                    $('#shareGovName,#shareComName,#shareComRegNo').find("input").val("");
                    $('#shareGov').find("textarea").val("");
                    $('.Country2').val("");
                    $("#shareIndividual,#individualName").removeClass('d-none');
                    $('.shareqty').val("");
                    $('.shareratio').val("");
                    $('.sharerate').val("");
                    $('.sharetotal').val("");
                    $('.currency').val("");
                } else if (select == 'Company') {
                    $("#shareIndividual,#individualName,#shareGovName,#shareGov").addClass('d-none');
                    $('#shareIndividual,#shareGovName,#individualName').find("input").val("");
                    $('#shareIndividual').find("select").val("");
                    $('#shareGov').find("textarea").val("");
                    $("#shareComName,#shareComRegNo").removeClass('d-none');
                    $('.shareqty').val("");
                    $('.shareratio').val("");
                    $('.sharerate').val("");
                    $('.sharetotal').val("");
                    $('.currency').val("");
                } else if (select == 'Government') {
                    $("#shareComName,#shareComRegNo,#shareIndividual,#individualName").addClass('d-none');
                    $('#shareIndividual').find("select").val("");
                    $("#shareGovName,#shareGov").removeClass('d-none');
                    $('.Country2').val("");
                    $('#shareIndividual,#shareComName,#individualName,#shareComRegNo').find("input").val("");
                    $('.shareqty').val("");
                    $('.shareratio').val("");
                    $('.sharerate').val("");
                    $('.sharetotal').val("");
                    $('.currency').val("");
                }

            });
            $(".parentCom").hide();
            $("input[name='shareType']").click(function() {
                if ($("#shareYes").is(":checked")) {
                    $(".parentCom").show(1000);
                    $('.comFormOfInvest').attr('required', '');
                } else {
                    $(".parentCom").hide(1000);
                    $(".parentCom").find("select").val("");
                }
            });
        });
    </script>
    <script>
        var i = 2;
        const moreAttach = document.getElementById("more-attach");
        const moreAttachAppendArea = document.getElementById("more-attach-append-area");

        function showHideMoreAttach(show) {
            if (show) {
                moreAttach.classList.remove("d-none");
                $('.desc, .addattach').prop('required', true);
                moreAttach.scrollIntoView();
            } else {
                moreAttach.classList.add("d-none");
                $('.desc, .addattach').prop('required', false);
            }
        }

        function addMoreAttachment() {
            moreAttachAppendArea.insertAdjacentHTML("beforeend", `
        <div id='more-attach-div-${i}' class="d-flex px-1 mt-2">
            <input required class="form-control" type="file" name='addAttach[]'  required >
            <input required placeholder="description" class="form-control ms-2" type="text" name='descAttach[]' required>
            <button onclick='deleteAttach(${i})' class='ms-2 btn btn-outline-danger btn-sm'><i class="fas fa-trash"></i></button>
        </div>`);
            i++;
        }

        function deleteAttach(id) {
            const input = document.getElementById(`more-attach-div-${id}`);
            moreAttachAppendArea.removeChild(input);
        }
    </script>
@endsection
