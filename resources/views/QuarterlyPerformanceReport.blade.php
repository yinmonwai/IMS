@extends('layouts.customLayout')

@php
    $quarterlyCreate = Request::route()->getName() === 'quarterlyReport';
    $quarterlyShow = Request::route()->getName() === 'showQuarterlyReport';
@endphp
@section('navbar')
    <x-navbar />
@endsection


@section('content')
    <style>
        /* .border {
                padding: 10px 10px;
                border: 1px solid #7a7a52 !important;
            }

            .formborder {
                padding: 10px 10px;
                border: 1px solid #7a7a52 !important;
            } */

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

        .loan-select {
            width: 10.5em
        }

        .col-input {
            display: flex;
        }

        .col-width {
            width: 178px;
        }
    </style>
    <div style="padding:50px;">
        <div class="tabcontent" style="width:100%;">
            <form action="{{ route('storeQuarterlyReport') }}" enctype="multipart/form-data" method="post">
                @csrf
                @if (session()->has('error'))
                    <div class="alert alert-danger m-2">
                        {{ session()->get('error') }}
                    </div>
                @endif
                <h3 style="text-align: center;">
                    <span class="mm">သုံးလပတ်စွမ်းဆောင်ရည်အစီရင်ခံစာ</span>
                    <span class="en">Quarterly Performance Report</span>
                </h3>
                <hr style="height: 10px;color:green;">
                <div class="row">
                    <div>
                        <label for=""><span class="mm">ကုမ္ပဏီအမည်(အင်္ဂလိပ်)</span><span class="en">Company
                                Name</span></label>
                        <input type="text" name="comName" class="form-control" style="background-color:var(--bs-form-control-disabled-bg); opacity:1;"
                            @if ($quarterlyCreate) value="{{ $profile->CompanyName }}"
                            @elseif($quarterlyShow)
                            value="{{ $quarterlyReport->CompanyName }}" @endif
                                    readonly>
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="col-md-12">
                        <label class="required" for=""><span class="mm">ရုံးခန်းလိပ်စာအတိအကျ </span><span class="en"> Office
                                Address in Details </span></label>
                        <textarea class="form-control" id="" style="height: 70px;" name="officeAddress" required
                            @if ($quarterlyShow) disabled @endif>
@if ($quarterlyShow) {{ $quarterlyReport->OfficeAddress }}  @endif
</textarea>
                    </div>

                </div>

                <div class="row mt-3">
                    <div class="col-md-4">
                        <label for=""><span class="mm">DICA
                                မှတ်ပုံတင်စာရင်းရှိကုမ္ပဏီမှတ်ပုံတင်အမှတ်</span><span class="en"> Company Registration
                                Number in DICA Register</span></label>
                        <input readonly type="text" class="form-control" style="background-color:var(--bs-form-control-disabled-bg); opacity:1;"
                            @if ($quarterlyCreate) value="{{ $profile->CompanyRegistrationNo }}" @elseif($quarterlyShow) value="{{ $quarterlyReport->CompanyRegistrationNo }}" @endif
                            name="comRegNo">
                    </div>
                    <div class="col-md-4">
                        <label for=""><span class="mm">MIC ခွင့်ပြုမိန့် သို့မဟုတ် အတည်ပြုမိန့်အမှတ်</span><span
                                class="en"> MIC Permit or Endorsement Number</span></label>
                        <input readonly type="text" class="form-control" required style="background-color:var(--bs-form-control-disabled-bg); opacity:1;"
                            @if ($quarterlyCreate) value="{{ $profile->PermitNo }}" @elseif($quarterlyShow) value="{{ $quarterlyReport->PermitNo }}" @endif
                            name="permitNo">
                    </div>
                    <div class="col-md-4">
                        <label for=""><span class="mm">MIC ခွင့်ပြုမိန့် သို့မဟုတ်
                                အတည်ပြုမိန့်ထုတ်ပေးသည့်ရက်စွဲ</span><span class="en"> Date of MIC Permit or
                                Endorsement</span></label>
                        <input readonly type="date" class="form-control" style="background-color:var(--bs-form-control-disabled-bg); opacity:1;"
                            @if ($quarterlyCreate) value="{{ $profile->PermitDate }}" @elseif($quarterlyShow) value="{{ $quarterlyReport->PermitDate }}" @endif
                            name="permitDate">
                    </div>
                </div>

                <div class="row mt-3">

                    <div class="col-md-6">
                        <fieldset class="form-group">
                            <label class="required"><span class="mm">ရင်းနှီးမြှုပ်နံမှုပုံစံ </span><span class="en">Form of Investment </span></label>
                            <select name="comFormOfInvest" class="form-control comFormOfInvest" required
                                @if ($quarterlyShow) disabled @endif>
                                <option value="">Select</option>
                                <option value="မြန်မာနိုင်ငံသားရင်းနှီးမြှုပ်နှံမှု" data-lang_mm="မြန်မာနိုင်ငံသားရင်းနှီးမြှုပ်နှံမှု" data-lang_en="Myanmar Citizen Investment"
                                    @if ($quarterlyShow) @if ($quarterlyReport->formOfInvestment == 'မြန်မာနိုင်ငံသားရင်းနှီးမြှုပ်နှံမှု') selected @endif
                                    @endif>မြန်မာနိုင်ငံသား ရင်းနှီးမြှုပ်နှံမှု</option>
                                <option value="နိုင်ငံခြားရင်းနှီးမြှုပ်နှံမှု" data-lang_mm="နိုင်ငံခြားရင်းနှီးမြှုပ်နှံမှု" data-lang_en="Foreign Investment"
                                    @if ($quarterlyShow) @if ($quarterlyReport->formOfInvestment == 'နိုင်ငံခြားရင်းနှီးမြှုပ်နှံမှု') selected @endif
                                    @endif>နိုင်ငံခြား ရင်းနှီးမြှုပ်နှံမှု</option>
                                <option value="ဖက်စပ်ရင်းနှီးမြှုပ်နှံမှု" data-lang_mm="ဖက်စပ်ရင်းနှီးမြှုပ်နှံမှု" data-lang_en="Joint Venture Investment"
                                    @if ($quarterlyShow) @if ($quarterlyReport->formOfInvestment == 'ဖက်စပ်ရင်းနှီးမြှုပ်နှံမှု') selected @endif
                                    @endif>ဖက်စပ် ရင်းနှီးမြှုပ်နှံမှု</option>
                            </select>
                        </fieldset>
                    </div>
                    <div class="col-md-6">
                        <label class="required" for=""><span class="mm">အစီရင်ခံစာတင်ပြသည့်သုံးလပတ်ကိုရွေးချယ်ပါ </span><span
                                class="en">Select Quarterly Period </span></label>
                        <select name="quarterlyPeriod" id="quarterlyPeriod" class="form-control " required
                            @if ($quarterlyShow) disabled @endif>
                            <option value="">Choose</option>
                            <option value="1" data-lang_mm="ဇန်န၀ါရီလမှ မတ်လအထိ (ဧပြီလ 30 ရက်နေ့ နောက်ဆုံးထားပြီး သတင်းပို့ပါ)" data-lang_en="January - March (Report due 30 April)"
                                @if ($quarterlyShow) @if ($quarterlyReport->quarterlyPeriod == '1') selected @endif
                                @endif>January - March (Report due 30 April)</option>

                            <option data-lang_mm="ဧပြီလမှ ဇွန်လအထိ (ဇူလိုင် ၃၁ ရက်နေ့ နောက်ဆုံးထားပြီး သတင်းပို့ပါ)" data-lang_en="April - June (Report due 31 July)" value="2"
                                @if ($quarterlyShow) @if ($quarterlyReport->quarterlyPeriod == '2') selected @endif
                                @endif>April - June (Report due 31 July)</option>

                            <option data-lang_mm="ဇူလိုင်လမှ စက်တင်ဘာလအထိ(အောက်တိုဘာ ၃၁ ရက်နေ့ နောက်ဆုံးထားပြီး သတင်းပို့ပါ)" data-lang_en="July - September (Report due 31 October)" value="3"
                                @if ($quarterlyShow) @if ($quarterlyReport->quarterlyPeriod == '3') selected @endif
                                @endif>July - September (Report due 31 October)</option>

                            <option data-lang_mm="အောက်တိုဘာလမှ ဒီဇင်ဘာလအထိ(ဇန်နဝါရီ ၃၁ ရက်နေ့ နောက်ဆုံးထားပြီး သတင်းပို့ပါ)" data-lang_en="October - December (Report due 31 January)" value="4"
                                @if ($quarterlyShow) @if ($quarterlyReport->quarterlyPeriod == '4') selected @endif
                                @endif>October - December (Report due 31 January)</option>
                        </select>
                    </div>
                </div>

                <div class="row mt-3 tabcontent">
                    <div class="col-md-6">
                        <label for=""><span class="mm">အဓိကစီးပွားရေးလုပ်ငန်း(ISIC Class Code
                                ပါသည့်အတိုင်း)</span><span class="en">Main Economic Activity (as per ISIC
                                Code)</span></label>
                        <select class="form-control " style="background-color:var(--bs-form-control-disabled-bg); opacity:1; pointer-events: none;" required readonly name="businessType">
                            <option value="">Select</option>
                            @foreach ($businessType as $result)
                                <option value="{{ $result->id }}"
                                    @if ($quarterlyCreate) @if ($result->id == $profile->businessActivity_id) selected @endif
                                @elseif($quarterlyShow)
                                    @if ($result->id == $quarterlyReport->businessActivity_id) selected @endif @endif
                                    >{{ $result->code }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for=""><span class="mm">လုပ်ငန်းအမျိုးအစား(MIC
                                ခွင့်ပြုမိန့်ပါအတိုင်း)</span><span class="en">Type of Business(as per MIC
                                Approval)</span></label>
                        <select class="form-control " style="background-color:var(--bs-form-control-disabled-bg); opacity:1; pointer-events: none;" required readonly>
                            <option value="">Select</option>
                            @foreach ($businessType as $result)
                                <option data-lang_mm="{{ $result->nameMM }}" data-lang_en="{{ $result->name }}"
                                    value="{{ $result->id }}"@if ($quarterlyCreate) @if ($result->id == $profile->businessActivity_id) selected @endif
                                @elseif($quarterlyShow)
                                    @if ($result->id == $quarterlyReport->businessActivity_id) selected @endif @endif
                                    >{{ $result->nameMM }}</option>
                            @endforeach
                        </select>
                    </div>
                    <p style="color: red;" class="en mt-2"> Note: the Main Economic Activity is based on the ISIC Code -
                        Revision 4. Please
                        refer
                        to the Annex on ISIC.Activities to choose your company's main industrial activity at the 'class'
                        level,
                        which will be a 4-digit classification. If your activities can be found in two or more of the
                        classes,
                        use the classification of your main activity.

                    </p>
                    <p style="color: red;" class="mm mt-2"> မှတ်ချက်: အဓိကစီးပွားရေးလုပ်ငန်းများမှာ (၄) ကြိမ်မြောက်
                        ပြန်လည်ပြင်ဆင်ထားသည့် ISIC Codeတွင်အခြေခံသည်။မိမိကုမ္ပဏီ၏ အဓိကစက်မှုလုပ်ငန်း၏ 'အမျိုးအစား' တွင်
                        တွင် ရွေးချယ်ရန် နောက်ဆက်တွဲဖြင့်ဖော်ပြထားသည့် ISIC လုပ်ငန်းများကို ကိုးကားနိုင်သည်။အကယ်၍ မိမိ၏
                        အဓိကလုပ်ငန်း များကိုနှစ်မျိုး သို့မဟုတ် နှစ်မျိုးထက်ပိုသည့်အမျိုးအစားစာရင်းတွင်
                        ဖော်ပြထားသည်ကိုတွေ့ရှိပါက မိမိ၏ အဓိကစီးပွားရေးလုပ်ငန်း နှင့်ပတ်သက်
                        အမျိုးအစားကိုရေးသွင်းပါ။<br>
                        လုပ်ငန်းအမျိုးအစားကို ကုမ္ပဏီ၏ ရင်းနှီးမြှုပ်နှံမှုကော်မရှင်ခွင့်ပြုမိန့်တွင်ဖော်ပြထားပါသည်။

                    </p>
                </div>
                <div class="row mt-3 tabcontent">
                    <div class="ml-3">
                        <label for="">
                            <span class="en">Commencement Date</span>
                            <span class="mm">စီးပွားဖြစ်စတင်လုပ်ကိုင်သောနေ့ကိုသတ်မှတ်ပြီးဖြစ်ပါသလား။</span>
                        </label>
                        <div class="form-check mt-2">
                            <input type="radio" class="form-check-input" name="commencementDate" id="yes"
                                @if ($quarterlyShow) @isset($quarterlyReport->CommencementDate) checked  @endisset disabled @endif>
                            <label for="" class="form-check-label">Yes</label>
                        </div>
                        <div class="form-check mt-1">
                            <input type="radio" class="form-check-input" name="commencementDate" id="no"
                                @if ($quarterlyShow) @isset($quarterlyReport->expected_commence_date) checked  @endisset  disabled @endif>
                            <label for="" class="form-check-label">No.<span class="en"> The investment company has not yet achieved
                                its
                                Commencement Date </span><span class="mm">ရင်းနှီးမြုပ်နှံမှုကုမ္ပဏီသည် စတင်သည့်နေ့စွဲကို မပြီးမြောက်သေးပါ</span></label>
                        </div>
                        @if ($quarterlyCreate)
                            <div class="mt-3" style="display: none;" id="ifno">
                                <label class="required" for=""> <span class="en">The Commencement Date is expected </span> <span
                                        class="mm">စီးပွားဖြစ်စတင်လုပ်ကိုင်ရန်မျော်မှန်းထားသောနေ့ </span> </label>
                                <input type="date" class="form-control" name="expectedCommencement"
                                    id="expectedCommencement"
                                    @if ($quarterlyShow) @isset($quarterlyPeriod->expected_commence_date) value="{{ $quarterlyReport->expected_commence_date }}"  @endisset @endif>
                            </div>
                            <div class="mt-3" style="display: none;" id="ifyes">
                                <label class="required" for=""><span class="mm">စီးပွားဖြစ်စတင်လုပ်ကိုင်သောနေ့ </span><span
                                        class="en">The commencement date of the investment company </span> </label>
                                <input type="date" class="form-control" name="commencement" id="commencement"
                                    @if ($quarterlyShow) @isset($quarterlyReport->expected_commence_date) value="{{ $quarterlyReport->CommencementDate }}"  @endisset @endif>
                            </div>
                        @elseif($quarterlyShow)
                            @if (isset($quarterlyReport->expected_commence_date))
                                <div class="mt-3">
                                    <label for=""> <span class="en">The Commencement Date is expected</span>
                                        <span class="mm">စီးပွားဖြစ်စတင်လုပ်ကိုင်ရန်မျော်မှန်းထားသောနေ့</span> </label>
                                    <input type="date" class="form-control" name="expectedCommencement"
                                        id="expectedCommencement" value="{{ $quarterlyReport->expected_commence_date }}"
                                        disabled>
                                </div>
                            @elseif(isset($quarterlyReport->CommencementDate))
                                <div class="mt-3">
                                    <label for=""><span class="mm">စီးပွားဖြစ်စတင်လုပ်ကိုင်သောနေ့</span><span
                                            class="en">The commencement date of the investment company </span> </label>
                                    <input type="date" class="form-control" name="commencement" id="commencement"
                                        value="{{ $quarterlyReport->CommencementDate }}" disabled>
                                </div>
                            @endif
                        @endif
                        <p style="color: red;" class="mt-2 en">Note: Rule 146 of the Myanmar Investment Rules specifies
                            when an
                            investment has officia lly commenced . </p>
                        <p style="color: red;" class="mt-2 mm">မှတ်ချက် : မြန်မာနိုင်ငံရင်းနှီးမြှုပ်နှံမှု နည်းဥပ‌ဒေများ။
                            နည်းဥပ‌ဒေ ၁၄၆ တွင်မည်သည့်အချိန်၌ တရားဝင် ရင်းနှီးမြှုပ်နှံမှု
                            တစ်ခုစီးပွားဖြစ်စတင်ကြောင်းသတ်မှတ်ဖော်ပြထားသည်။ ၎င်းကို 'စီးပွားဖြစ်စတင်လုပ်ကိုင်သောနေ့'
                            ဟုသတ်မှတ်သည်။ </p>
                    </div>
                </div>
                <div class="row mt-3 tabcontent">
                    <p style="font-size:18px;"><span class="mm">ရင်းနှီးမြှုပ်နံမှုစီမံကိန်း၏
                            တိုးတက်ဖြစ်ပေါ်မှုနှင့်စပ်လျဉ်းသည့်အောက်ပါတို့ကိုရွေးချယ်ပါ။</span><span class="en">Please
                            complete the following question regarding the progress of the investment project:</span></p>
                    <div class="col-md-12">
                        <label class="required" for="">
                            <span class="mm">မြေ (ကျေးဇူးပြု၍ တစ်ခုရွေးပါ) </span>
                            <span class="en">LAND(Please Select One) </span>
                        </label>
                        <select name="land" id="" class="form-control" required
                            @if ($quarterlyShow) disabled @endif>
                            <option value="">Choose</option>
                            <option value="1" data-lang_mm="ဤလုပ်ဆောင်ချက်သည် မြေယာမလိုအပ်ပါ။" data-lang_en="This activity does not require land."
                                @if ($quarterlyShow) @if ($quarterlyReport->landProgress == '1') selected @endif
                                @endif>This activity does not require land.</option>
                            <option value="2" data-lang_mm="မြေကွက်အငှား/အဝယ် ပြီးစီးနေပါပြီ။" data-lang_en="Land rent/purchase already completed."
                                @if ($quarterlyShow) @if ($quarterlyReport->landProgress == '2') selected @endif
                                @endif>Land rent/purchase already completed.</option>
                            <option value="3" data-lang_mm="မြေကွက်အငှား/အဝယ် မပြီးပြတ်သေးပါ။" data-lang_en="Land rent/purchase not yet completed."
                                @if ($quarterlyShow) @if ($quarterlyReport->landProgress == '3') selected @endif
                                @endif>Land rent/purchase not yet completed.</option>
                        </select>
                    </div>
                    <hr class="my-3">
                    <div class="col-md-12">
                        <label class="required" for="">
                            <span class="mm">စက်ရုံ/အဆောက်အဦး (ကျေးဇူးပြု၍ တစ်ခုရွေးပါ) </span>
                            <span class="en">Factory/Building(Please Select One) </span>
                        </label>
                        <select name="factoryBuilding" id="FactoryBuilding" class="form-control"
                            onchange="ShowCommencedDateForm()" required
                            @if ($quarterlyShow) disabled @endif>
                            <option value="">Choose</option>
                            <option value="1" data-lang_mm="ဤလုပ်ဆောင်ချက်သည် စက်ရုံ သို့မဟုတ် အဆောက်အဦး မလိုအပ်ပါ။" data-lang_en="This activity does not require a factory or building."
                                @if ($quarterlyShow) @if ($quarterlyReport->buildingProgress == '1') selected @endif
                                @endif>This activity does not require a factory or building.</option>
                            <option value="2" data-lang_mm="တည်ဆောက်မှုစတင်ခဲ့ပြီး" data-lang_en="Construction commenced"
                                @if ($quarterlyShow) @if ($quarterlyReport->buildingProgress == '2') selected @endif
                                @endif>Constration commenced</option>
                            <option value="3" data-lang_mm="ဆောက်လုပ်ရေလုပ်ငန်း မစရသေးပါ" data-lang_en="Construction has not commenced"
                                @if ($quarterlyShow) @if ($quarterlyReport->buildingProgress == '3') selected @endif
                                @endif>Construction has not commenced</option>
                        </select>
                    </div>
                    @if ($quarterlyCreate)
                        <div class="row mt-3" style="display:none;" id="ConstructionCommencedDate">
                            <div class="col-md-3">
                                <label class="required" for="">
                                    <span class="mm">စတင်တည်ဆောက်သည့်ရက် </span>
                                    <span class="en">Construction commenced date </span>
                                </label>
                            </div>
                            <div class="col-md-9">
                                <input type="date" class="form-control" name="constructionCommence" id="constructionCommence">
                            </div>
                        </div>
                    @elseif($quarterlyShow)
                        @if ($quarterlyReport->buildingProgress == '2')
                            <div class="row mt-3" id="ConstructionCommencedDate">
                                <div class="col-md-3">
                                    <label for="">
                                        <span class="mm">စတင်တည်ဆောက်မည့်ရက်</span>
                                        <span class="en">Construction commenced date</span>
                                    </label>
                                </div>
                                <div class="col-md-9">
                                    <input type="date" class="form-control" name="constructionCommence"
                                        value="{{ $quarterlyReport->building_progress_date }}" disabled>
                                </div>
                            </div>
                        @endif
                    @endif
                    <hr class="my-3">
                    <div class="col-md-12">
                        <label class="required" for="">
                            <span class="mm">စက်ယန္တရား (ကျေးဇူးပြု၍ တစ်ခုကို ရွေးပါ) </span>
                            <span class="en">Machinery(Please Select One) </span>
                        </label>
                        <select name="machinery" id="Machinery" class="form-control" onchange="MachCommenceDate()"
                            required @if ($quarterlyShow) disabled @endif>
                            <option value="">Choose</option>
                            <option value="1" data-lang_mm="ဤလုပ်ဆောင်ချက်သည် စက်ယန္တရားမလိုအပ်ပါ။" data-lang_en="This activity does not require machinery."
                                @if ($quarterlyShow) @if ($quarterlyReport->machineProgress == '1') selected @endif
                                @endif>This activity does not require machinery.</option>
                            <option value="2" data-lang_mm="သော့၊ စက်ပစ္စည်းများ စတင်ဝယ်ယူနေပါပြီ။" data-lang_en="Purchase of key machinery commenced"
                                @if ($quarterlyShow) @if ($quarterlyReport->machineProgress == '2') selected @endif
                                @endif>Purchase of key machinery commenced</option>
                            <option value="3" data-lang_mm="သော့၊ စက်များ ဝယ်ယူမှု မစတင်သေးပါ။" data-lang_en="Purchased of key machinery has not yet commenced"
                                @if ($quarterlyShow) @if ($quarterlyReport->machineProgress == '3') selected @endif
                                @endif>Purchased of key machinery has not yet commenced</option>
                        </select>
                    </div>
                    @if ($quarterlyCreate)
                        <div class="row mt-3" style="display:none;" id="MachCommenceDate">
                            <div class="col-md-3">
                                <label class="required" for="">
                                    <span class="mm">စတင်သည့်ရက်စွဲ </span>
                                    <span class="en">Commenced date </span>
                                </label>
                            </div>
                            <div class="col-md-9">
                                <input type="date" class="form-control" name="machCommenceDate" id="machCommenceDate">
                            </div>
                        </div>
                    @elseif($quarterlyShow)
                        @if ($quarterlyReport->machineProgress == '2')
                            <div class="row mt-3" id="MachCommenceDate">
                                <div class="col-md-3">
                                    <label for="">
                                        <span class="mm">စတင်သည့်ရက်စွဲ</span>
                                        <span class="en">Commenced date</span>
                                    </label>
                                </div>
                                <div class="col-md-9">
                                    <input type="date" class="form-control" name="machCommenceDate"
                                        value="{{ $quarterlyReport->machine_progress_date }}" disabled>
                                </div>
                            </div>
                        @endif
                    @endif
                </div>
                <div class="row mt-3 tabcontent">
                    <p style="font-size: 18px;"><span class="mm">ရင်းနှီးမြှုပ်နှံမှု ပြုလုပ်သည့် ကုမ္ပဏီ၏ လက်ရှိ
                            အစုရှယ်ယာပိုင်ဆိုင်မှု</span><span class="en">Shareholding </span></p>
                    <div class="col-md-12">
                        {{-- <button type="button"
                            class="btn btn-sm btn-success @if ($quarterlyShow) d-none @endif "
                            data-bs-toggle="modal" data-bs-target="#quarterly_shareholder"><i
                                class="fa fa-plus-circle"></i><span class="mm">အသစ်ထည့်ပါ</span><span class="en">New</span></button> --}}
                        <table class="table table-bordered mt-1" style="text-align: center;border-color:black;">
                            <thead>
                                <tr>
                                    <th><span class="mm">စဉ်</span><span class="en">No </span> </th>
                                    <th><span class="mm">အစုရှယ်ယာပိုင်ဆိုင်သူ၏အမည်</span><span class="en">Name of
                                            Shareholder </span> </th>
                                    <th><span class="mm">ပိုင်ဆိုင်သည့်ရာခိုင်နှုန်း</span><span class="en">% of
                                            Investment company </span></th>
                                    <th><span class="mm">ပင်ရင်းနိုင်ငံ</span><span class="en">Country of Origin
                                        </span></th>
                                    {{-- @if ($quarterlyCreate)
                                        <th><span class="mm">လုပ်ဆောင်ချက်</span> <span class="en">Action</span></th>
                                    @endif --}}
                                </tr>
                            </thead>
                            {{-- @if ($quarterlyCreate)
                                <tbody id="quarterlyShare">

                                </tbody>
                            @elseif($quarterlyShow)
                                <tbody>
                                    @php $i=1; @endphp
                                    @foreach ($quarterlyCreate->quarterly_share as $result)
                                        <tr>
                                            <td>{{ $i++ }}</td>
                                            <td>{{ $result->name }}</td>
                                            <td>{{ $result->ratio }}</td>
                                            <td>{{ $result->country->CountryName }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            @endif --}}
                            <tbody>
                                @php $i=1; @endphp
                                @foreach ($profile->share_holder as $share)
                                    <tr>
                                        <td>{{$i++}}</td>
                                        <td>{{$share?->name ?? $share?->CompanyName ?? $share?->GovernmentName}}</td>
                                        <td>{{$share->ratio}}</td>
                                        <td>{{$share->country?->CountryName ?? $share->nationality?->NationalityName}}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="row mt-3 tabcontent">
                    <p style="font-size:18px;"><span class="mm">မြန်မာနိုင်ငံရင်းနှီးမြှုပ်နှံမှု ဥပဒေအရ ကုမ္ပဏီမှ
                            အာမခံထားရှိမှုများကိုအသေးစိတ်မှတ်ချက်တွင်ဖော်ပြထားပါသည်။</span><span class="en">Insurances
                            taken out by the company </span></p>
                    {{-- <form action="">
                    <div class="col-md-8">
                        <label for=""><span class="mm">အာမခံအမျိုးအစား</span><span class="en">Type of insurance</span></label>
                        <input type="text" class="form-control">
                    </div>
                    <div class="col-md-4"></div>

                    <div class="col-md-8 mt-3">
                        <label for=""><span class="mm">အာမခံကုမ္ပဏီ၏အမည်</span><span class="en">Name of Insurer</span></label>
                        <input type="text" class="form-control">
                    </div>
                    <div class="col-md-4">
                        <button class="btn btn-green" style="margin-top:40px;">Add</button>
                    </div>
                </form> --}}

                    <div>
                        <button type="button"
                            class="btn btn-sm btn-success @if ($quarterlyShow) d-none @endif"
                            data-bs-toggle="modal" data-bs-target="#quarterly_insurance"><i
                                class="fa fa-plus-circle"></i> <span class="mm">အသစ်ထည့်ပါ</span><span class="en">New</span></button>
                        <table class="table table-bordered mt-1" style="border-color:black;text-align:center;">
                            <thead>
                                <tr>
                                    <th><span class="mm">စဥ်</span> <span class="en">No</span></th>
                                    <th><span class="mm">အာမခံအမျိုးအစားများ</span><span class="en">Type of
                                            insurance</span></th>
                                    <th><span class="mm">အာမခံကုမ္ပဏီ၏အမည်များ</span><span class="en">Name of
                                            Insurer</span></th>
                                    @if ($quarterlyCreate)
                                        <th><span class="mm">လုပ်ဆောင်ချက်</span> <span class="en">Action</span></th>
                                    @endif
                                </tr>
                            </thead>
                            @if ($quarterlyCreate)
                                <tbody id="insuranceTable">

                                </tbody>
                            @elseif($quarterlyShow)
                                <tbody>
                                    @php $i=1; @endphp
                                    @foreach ($quarterlyReport->quarterly_insurace as $result)
                                    <tr>
                                        <td>{{ $i++ }}</td>
                                        <td>{{ $result->insuranceType }}</td>
                                        <td>{{ $result->insuranceName }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            @endif
                        </table>
                    </div>
                    <p style="color:red;" class="my-3">
                        <span class="mm">မှတ်ချက် - မြန်မာနိုင်ငံရင်းနှီးမြှုပ်နှံမှု ဥပဒေ ပုဒ်မ၇၃ ၊ နည်းဥပ‌ဒေ ၂၁၂ အရ
                            ရင်းနှီးမြှုပ်နှံမှု ပြုလုပ်သည့် ကုမ္ပဏီအနေဖြင့် ၎င်းတို့၏ လုပ်ငန်သဘာဝပေါ်မူတည်၍
                            သက်ဆိုင်သည့်အာမခံအမျိုးအစားကိုအာမခံထားရှိရန်လိုအပ်သည်။</span>
                        <span class="en"> Note: Section 73 of the Myanmar Investment Law and Rule 212 of the
                            Myanmar Investment Rules require
                            that investment companies have appropriate insurances, depending on their business type. </span>
                    </p>
                </div>

                <div class="row mt-3 tabcontent">
                    <p style="font-size:18px;"><span class="mm">ရင်းနှီးမြှုပ်နှံမှုပြုလုပ်သည့်
                            ကုမ္ပဏီ၏ဝန်ထမ်းအရေအတွက်ကို ဖြည့်စွက်ပါ</span><span class="en">Employees</span></p>
                    <p style="font-size:15px;"><span
                            class="mm">ယခုလက်ရှိခန့်ထားသည့်ပြည်တွင်းလူအ‌ရေအတွက်ကိုထည့်သွင်းပေးပါ၊</span><span
                            class="en">Appointed Local Employees</span></p>
                    <div>
                        <button type="button"
                            class="btn btn-sm btn-success @if ($quarterlyShow) d-none @endif"
                            data-bs-toggle="modal" data-bs-target="#quarterly_localEmp"><i class="fa fa-plus-circle"></i>
                            <span class="mm">အသစ်ထည့်ပါ</span>
                            <span class="en">New</span>
                        </button>
                        <table class="table table-bordered mt-1" style="border-color: black;text-align:center;">
                            <thead>
                                <tr>
                                    <th><span class="mm">စဥ်</span><span class="en">No</span></th>
                                    <th><span class="mm">ရာထူး</span><span class="en">Position</span></th>
                                    <th><span class="mm">ခန့်ထားသည့်အရေအတွက်</span><span class="en">Appointed
                                            Quantity</span></th>
                                    @if ($quarterlyCreate)
                                        <th><span class="mm">လုပ်ဆောင်ချက်</span><span class="en">Action</span></th>
                                    @endif
                                </tr>
                            </thead>
                            @php
                                $total = 0;
                            @endphp

                            @if ($quarterlyCreate)
                                <tbody id="localEmpTable">

                                </tbody>
                            @elseif($quarterlyShow)
                                <tbody>
                                    @php$i = 1;
                                                                         @endphp ?>
                                    @foreach ($quarterlyReport->quarterly_localEmployee as $result)
                                        <tr>
                                            <td>{{ $i++ }}</td>
                                            <td>{{ $result->position->PositionName }}</td>
                                            <td>{{ $result->appointedQty }}</td>
                                        </tr>
                                        @php $total +=$result->appointedQty @endphp
                                    @endforeach
                                </tbody>
                            @endif
                        </table>
                    </div>
                    <div>
                        <table class="table table-bordered" style="border-color: black;text-align:center;">
                            <thead>
                                <tr>
                                    <th></th>
                                    <th colspan="2"><span class="mm"> MIC မှခွင့်ပြုချက် </span><span
                                            class="en">Per MIC Approval </span></th>
                                    <th colspan="2"><span class="mm">အစီရင်ခံစာတင်ပြချိန်</span> <span
                                            class="en">At Time of report</span> </th>
                                </tr>
                            </thead>
                            <thead>
                                <tr>
                                    <th></th>
                                    <th><span class="mm">ပြည်တွင်း</span><span class="en">Local</span></th>
                                    <th><span class="mm">ပြည်ပရောက်</span><span class="en">Expatriate</span></th>
                                    <th><span class="mm">ပြည်တွင်း</span><span class="en">Local</span></th>
                                    <th><span class="mm">ပြည်ပရောက်</span><span class="en">Expatriate</span></th>
                                </tr>
                            </thead>
                            <tbody>
                                @if ($quarterlyCreate)
                                    <tr>
                                        <td><span class="mm">ဝန်ထမ်းများ</span><span class="en">Employees</span></td>
                                        <td>{{ $totalLocal }}</td>
                                        <td>{{ $totalForeign }}</td>
                                        <td id="localEmp"></td>
                                        <td>{{ $finishLabour }}</td>
                                    </tr>
                                @elseif($quarterlyShow)
                                    <td><span class="mm">ဝန်ထမ်းများ</span><span class="en">Employees</span></td>
                                    <td>{{ $quarterlyReport->mic_approve_local_emp }}</td>
                                    <td>{{ $quarterlyReport->mic_approve_foreign_emp }}</td>
                                    <td>{{ $total }}</td>
                                    <td>{{ $quarterlyReport->appointed_emp }}</td>
                                @endif
                            </tbody>
                        </table>
                        @if ($quarterlyCreate)
                            <input type="text" hidden name="localEmpMICApprove" value="{{ $totalLocal }}">
                            <input type="text" hidden name="foreignEmpMICApprove" value="{{ $totalForeign }}">
                            <input type="text" hidden name="appointedForeign" value="{{ $finishLabour }}">
                        @endif
                    </div>
                    <p style="color: red;"> <span class="mm">မှတ်ချက် - ကနဦးအဆိုပြုချက်တွင် ဖော်ပြထားသည့်
                            ဝန်ထမ်းအရေအတွက် နှင့်လက်ရှိခန့်ထားသည့်ဝန်ထမ်းအရေအတွက်တို့ကိုဖော်ပြရပါမည်။</span> <span
                            class="en">Note: the answer should include the employees as per the initial proposal, and
                            also
                            the current employment.</span> </p>
                </div>
                <div class="tabcontent row mt-3">

                    <div class=" mt-3 " style="overflow-x:auto;">
                        <p style="font-size:18px;" class="en">Equity (data reported in millions of MMK)</p>
                        <p style="font-size:18px;" class="mm">စုစုပေါင်းထည့်ဝင်ပြီးရင်းနှီးမြှုပ်နှံမှုပမာဏ (မြန်မာကျပ်ငွေသန်းပေါင်းဖြင့်သာ ဖော်ပြရန်)</p>
                        <table class="table w-100 table-bordered"
                            style="text-align: center;border-color:black;vertical-align:middle;">
                            <thead style="width:50%;">
                                <tr>
                                    <th>
                                        <span class="en"> Investor's Name </span>
                                        <span class="mm"> ရင်းနှီးမြှုပ်နှံသူ </span>
                                    </th>

                                    <th>
                                        <span class="en"> Investor's Country </span>
                                        <span class="mm"> ရင်းနှီးမြှုပ်နှံသူ၏ နိုင်ငံ </span>
                                    </th>

                                    <th>
                                        <span class="en"> Ultimate Investor's Name </span>
                                        <span class="mm"> မူရင်းအစုများ ပိုင်ဆိုင်သည့် ကုမ္ပဏီအမည် </span>
                                    </th>

                                    <th>
                                        <span class="en"> Ultimate Investor's Country </span>
                                        <span class="mm"> မူရင်းအစုများ ပိုင်ဆိုင်သည့် ကုမ္ပဏီ၏ နိုင်ငံ </span>
                                    </th>

                                    <th>
                                        <span class="en"> Investor's % Share (% of equity shareholding) </span>
                                        <span class="mm"> ရင်းနှီးမြှုပ်နှံသူ၏ အစုယာ (% ) </span>
                                    </th>

                                    <th>
                                        <span class="en"> Beginning Stock (stock @ pervious quarter) </span>
                                        <span class="mm"> ထည့်ဝင်ခဲ့ပြီး ရင်းနှီးငွေ (ယခင်အစီရင်ခံခဲ့သည့် ကာလအထိ) </span>
                                    </th>

                                    <th>
                                        <span class="en"> Increase in Investment (during this quarter) </span>
                                        <span class="mm"> ထည့်ဝင်သည့် ရင်းနှီးငွေ (အစီရင်ခံသည့် ကာလအတွင်း) </span>
                                    </th>

                                    <th style="width:50px;">
                                        <span class="en"> Decrease in Investment (during this quarter) </span>
                                        <span class="mm"> လျော့ချသည့် ရင်းနှီးငွေ (အစီရင်ခံသည့် ကာလအတွင်း) </span>
                                    </th>

                                    <th>
                                        <span class="en"> Ending Stock (stock @ this quarter) </span>
                                        <span class="mm"> ထည့်ဝင်ပြီး ရင်းနှီးငွေ (အစီရင်ခံသည့် ကာလအထိ) </span>
                                    </th>

                                    <th>
                                        <span class="en"> Currency Type </span>
                                        <span class="mm"> ငွေအမျိုးအစား </span>
                                    </th>
                                </tr>
                            </thead>
                            @if ($quarterlyCreate)
                                {{-- <tbody id="capitalAmt">

                                </tbody> --}}
                                <tbody>
                                    @php
                                        $totalRatio = 0;
                                    @endphp
                                    @foreach ($profile->share_holder as $share)
                                        <tr>
                                            <td>{{ $share?->name ?? $share?->CompanyName ?? $share?->GovernmentName }}</td>
                                            <td>{{ $share->country?->CountryName ?? $share->nationality?->NationalityName }}</td>
                                            <td>{{ $share->ultiInvest }}</td>
                                            <td>{{ $share->ulticountry?->CountryName }}</td>
                                            <td>{{ $share->ratio }}%</td>
                                            <td><input type="number" required class="text-center beginningstock" value="0" name="beginningstock{{$share->id}}"></td>
                                            <td><input type="number" required class="text-center increaseininvestment" value="0" name="increaseininvestment{{$share->id}}"></td>
                                            <td><input type="number" required class="text-center decreaseininvestment" value="0" name="decreaseininvestment{{$share->id}}"></td>
                                            <td><input type="number" required readonly style="background-color:var(--bs-form-control-disabled-bg); opacity:1;" value="0" class="text-center endingstock" name="endingstock{{$share->id}}"></td>
                                            <td>
                                                MMK
                                            </td>
                                        </tr>
                                        @php
                                            $totalRatio += $share->ratio;
                                        @endphp
                                    @endforeach
                                    <tr>
                                        <td colspan="4">Total</td>
                                        <td>{{ $totalRatio }}%</td>
                                        <td><span class="totalbstock" ></span></td>
                                        <td><span class="totaliinvest" ></span></td>
                                        <td><span class="totaldinvest" ></span></td>
                                        <td><span class="totalestock" ></span></td>
                                        <td>MMK</td>
                                    </tr>
                                </tbody>
                            @elseif($quarterlyShow)
                                <tbody>
                                    @php
                                        $totalRatio = 0;
                                        $totalbstock = 0;
                                        $totaliinvest = 0;
                                        $totaldinvest = 0;
                                        $totalestock = 0;
                                    @endphp
                                    @foreach ($quarterlyPeriodCapital as $share)
                                        <tr>
                                            <td>{{ $share->shareholder?->name ?? $share->shareholder?->CompanyName ?? $share->shareholder?->GovernmentName }}</td>
                                            <td>{{ $share->shareholder->country?->CountryName ?? $share->shareholder->nationality?->NationalityName }}</td>
                                            <td>{{ $share->shareholder->ultiInvest }}</td>
                                            <td>{{ $share->shareholder->ulticountry?->CountryName ?? '-' }}</td>
                                            <td>{{ $share->shareholder->ratio }}%</td>
                                            <td>{{ $share->beginningStock }}</td>
                                            <td>{{ $share->increaseInInvestment }}</td>
                                            <td>{{ $share->decreaseInInvestment }}</td>
                                            <td>{{ $share->endingStock }}</td>
                                            <td>
                                                MMK
                                            </td>
                                        </tr>
                                        @php
                                            $totalRatio += $share->shareholder->ratio;
                                            $totalbstock += $share->beginningStock;
                                            $totaliinvest += $share->increaseInInvestment;
                                            $totaldinvest += $share->decreaseInInvestment;
                                            $totalestock += $share->endingStock;
                                        @endphp
                                    @endforeach
                                    <tr>
                                        <td colspan="4">Total</td>
                                        <td>{{ $totalRatio }}%</td>
                                        <td><span>{{$totalbstock}}</span></td>
                                        <td><span>{{$totaliinvest}}</span></td>
                                        <td><span>{{$totaldinvest}}</span></td>
                                        <td><span>{{$totalestock}}</span></td>
                                        <td>MMK</td>
                                    </tr>
                                </tbody>
                            @endif

                        </table>
                    </div>
                    @if ($quarterlyCreate)
                        <div class="row">
                            <div class="col-6">
                                <fieldset class="form-group">
                                    <label class="required"><span class="mm">ယခင်သုံးလပတ်‌အထိ ငွေ‌ကြေးထည့်ဝင်မှုအထောက်အထား </span><span
                                            class="en">Previous Quarter Capital Contribution Attachment </span></label>
                                    <input type="file" class="form-control mt-2" name="lastQuarterCapital" required
                                        accept="application/pdf">
                                </fieldset>
                            </div>
                            <div class="col-6">
                                <fieldset class="form-group">
                                    <label class="required"><span class="mm">ယခုသုံးလပတ်‌ငွေ‌ကြေးထည့်ဝင်မှုအထောက်အထား </span>
                                        <span class="en">At time of this Quarter Capital Contribution Attachment </span>
                                    </label>
                                    <input type="file" class="form-control mt-2" name="QuarterCapital"
                                        accept="application/pdf" required>
                                </fieldset>
                            </div>
                        </div>
                        <div class="row mt-2">
                            <div class="col-6">
                                <fieldset class="form-group">
                                    <label class="required"><span class="mm">ယခင်သုံးလပတ်‌အထိငွေ‌ကြေးမဟုတ်သည့်ထည့်ဝင်မှုအထောက်အထား </span>
                                        <span class="en">Previous Quarter Non-Capital Contribution Attachment </span></label>
                                    <input type="file" class="form-control mt-2" name="lastQuarterNonCapital" required
                                        accept="application/pdf">
                                </fieldset>
                            </div>
                            <div class="col-6">
                                <fieldset class="form-group">
                                    <label class="required"><span class="mm">ယခုသုံးလပတ်‌ငွေ‌ကြေးမဟုတ်သည့်ထည့်ဝင်မှုအထောက်အထား
                                        </span><span class="en">At time of this Quarter Non-Capital Contribution
                                            Attachment </span></label>
                                    <input type="file" class="form-control mt-2" name="QuarterNonCapital"
                                        accept="application/pdf" required>
                                </fieldset>
                            </div>
                        </div>
                    @elseif($quarterlyShow)
                        <div class="row">
                            @foreach ($quarterlyReport->quarterly_attachments as $result)
                                @for ($i = 13; $i <= 16; $i++)
                                    @if ($result->attach_description_id == $i)
                                        <div class="row mt-2">
                                            <div class="col-md-6">
                                                <label for=""><span
                                                        class="en">{{ $result->description->name }}</span><span
                                                        class="mm">{{ $result->description->nameMM }}</span></label>
                                            </div>
                                            <div class="col-md-6">
                                                <a href="{{ URL::to($result->path) }}" class="btn btn-info btn-info">View</a>
                                            </div>
                                        </div>
                                    @endif
                                @endfor
                            @endforeach
                        </div>
                    @endif
                    <p style="color: red;" class="mt-2"> <span class="mm">မှတ်ချက်။ ငွေ‌ကြေးထည့်ဝင်မှုဆိုသည်မှာ
                            ရင်းနှီးမြှုပ်နှံမှုစီမံကိန်းသို့ ထည့်ဝင်ထားသည့် ငွေသားပမာဏ ကိုဆိုလိုပြီး ငွေသားကို ချေးငွေ
                            သို့မဟုတ် အခြားငွေကြေးများဖြင့် ထည့်ဝင်နိုင်သည်။ငွေ‌ကြေးမဟုတ်သည့် ကတိကဝတ်
                            ဆိုသည်မှာရင်းနှီးမြုပ်နှံမှု စီမံကိန်းတွင်
                            ငွေသားမဟုတ်သောထည့်ဝင်မှုများအားလုံးကိုဆိုလိုသည်။မြန်မာနိုင်ငံသားပိုင်ဆိုင်သည့် ကုမ္ပဏီဖြစ်ပါက
                            မြန်မာကျပ်ငွေဖြင့် ဖော်ပြ၍ နိုင်ငံခြားသားပိုင်နှင့် ဖက်ဆက်လုပ်ငန်းဖြစ်ပါက
                            အမေရိကန်ဒေါ်လာဖြင့်ဖော်ပြရမည်။</span>
                        <span class="en">Note: Capital Contribution refers to cash contributions to the investment
                            project,
                            whether the cash has been provided through loans or other capital. Non-Capital Commitment refers
                            to
                            all
                            non-cash contributions to the investment project. Wholly-owned Myanmar companies should use MMK.
                            Foreign-owned and JV companies should use USO.</span>
                    </p>
                </div>
                <div class="tabcontent row mt-3">
                    <div class=" mt-3 " style="overflow-x:auto;">
                        <p style="font-size: 18px;"> <span class="en">Borrowings with affiliated companies, e.g. parent company, fellow companies (please report in MILLIONS OF the original currency in which debt is denominated)</span> <span class="mm">
                            ချေးငွေပမာဏ ဖော်ပြရန်</span> </p>
                        <table class="table w-100 table-bordered"
                            style="text-align: center;border-color:black;vertical-align:middle;">
                            <thead style="width:100%;">
                                <tr>
                                    <th>
                                        <span class="mm">အကြွေးရှင် (ထုတ်ချေးသူ)</span>
                                        <span class="en">Creditor's Name</span>
                                    </th>

                                    <th>
                                        <span class="mm">ချေးယူသည့် နိုင်ငံ</span>
                                        <span class="en">Creditor's Country</span>
                                    </th>

                                    <th>
                                        <span class="mm">အကြွေးရှင်နှင့် ဆက်နွယ်မှု</span>
                                        <span class="en">Relationship with Creditor</span>
                                    </th>

                                    <th>
                                        <span class="en">Type of Debt Instrument</span>
                                        <span class="mm">ချေးငွေ အမျိုးအစား</span>
                                    </th>

                                    <th>
                                        <span class="en">Term Range</span>
                                        <span class="mm"> ချေးယူသည့် ကာလအမျိုး အစား</span>
                                    </th>

                                    <th>
                                        <span class="en"></span> Currency of Debt Incurred
                                        <span class="mm"></span> ချေးယူသည့် ငွေအမျိုးအစား
                                    </th>

                                    <th style="width:50px;">
                                        <span class="mm">စုစုပေါင်း ချေးယူခဲ့ပြီးသည့် ပမာဏ (ယခင်အစီရင်ခံခဲ့သည့် ကာလအထိ)</span>
                                        <span class="en">Beginning Stock (stock @ previous quarter)</span>
                                    </th>
                                    <th>
                                        <span class="en"> Disbursement (during this quarter)</span>
                                        <span class="mm"> ချေးငွေယူသည့် ပမာဏ (အစီရင်ခံသည့် ကာလအတွင်း)</span>
                                    </th>

                                    <th>
                                        <span class="en"> Repayment (during this quarter)</span>
                                        <span class="mm"> ပြန်ဆပ်ငွေ (အစီရင်ခံသည့် ကာလအတွင်း)</span>
                                    </th>

                                    <th>
                                        <span class="en"> Interest Payment (during this quarter)</span>
                                        <span class="mm"> အတိုးနှုန်း (အစီရင်ခံသည့် ကာလအတွင်း)</span>
                                    </th>

                                    <th>
                                        <span class="en"> Ending Stock (stock @ this quarter)</span>
                                        <span class="mm"> စုစုပေါင်း ချေးယူခဲ့ပြီးသည့် ပမာဏ (အစီရင်ခံသည့် ကာလအထိ)</span>
                                    </th>
                                </tr>
                            </thead>
                            @if ($quarterlyCreate)
                                {{-- <tbody id="loanAmt">

                                </tbody> --}}
                                {{-- @php
                                    $totalinterest = 0
                                @endphp --}}
                                <tbody>
                                    @foreach ($profile->loan as $result)
                                        <tr>
                                            <td>{{ $result->LoanOrganization }}</td>
                                            <td>{{ $result->country?->CountryName ?? '-' }}</td>
                                            <td>{{ $result->creditor_relation?->creditor_relation_en ?? '-' }}</td>
                                            <td>{{ $result->loan_type?->name ?? '-' }}</td>
                                            <td>{{ $result->term_range?->termrange_en ?? '-' }}</td>
                                            <td>
                                                {{$result->currency?->type ?? '-'}}
                                            </td>
                                            <td><input type="number" required value="0" name="loanbeginningstock{{$result->id}}" class="text-center loanbstock"></td>
                                            <td><input type="number" required value="0" name="disbursement{{$result->id}}" class="text-center disbursement"></td>
                                            <td><input type="number" required value="0" name="repayment{{$result->id}}" class="text-center repayment"></td>
                                            <td>{{ $result->interest }}</td>
                                            <td><input type="number" required readonly style="background-color:var(--bs-form-control-disabled-bg); opacity:1;" name="loanendingstock{{$result->id}}" value="0" class="text-center loanestock"></td>
                                        </tr>
                                        {{-- @php
                                        $totalinterest += $result->interest;
                                        @endphp --}}
                                    @endforeach
                                    {{-- <tr>
                                        <td colspan="6">Total</td>
                                        <td class="loanTotalBstock"></td>
                                        <td class="totalDisbursement"></td>
                                        <td class="totalRepayment"></td>
                                        <td class="">{{$totalinterest}}</td>
                                        <td class="loanTotalEstock"></td>
                                    </tr> --}}
                                </tbody>
                            @elseif($quarterlyShow)
                                <tbody>
                                    @foreach ($quarterlyPeriodLoan as $result)
                                    <tr>
                                        <td>{{ $result->loan?->LoanOrganization ?? '-' }}</td>
                                        <td>{{ $result->loan?->country?->CountryName ?? '-' }}</td>
                                        <td>{{ $result->loan?->creditor_relation?->creditor_relation_en ?? '-' }}</td>
                                        <td>{{ $result->loan?->loan_type?->name ?? '-' }}</td>
                                        <td>{{ $result->loan?->term_range?->termrange_en ?? '-' }}</td>
                                        <td>
                                            {{$result->loan?->currency?->type ?? '-'}}
                                        </td>
                                        <td>{{$result->loanBeginningStock}}</td>
                                        <td>{{$result->disbursement}}</td>
                                        <td>{{$result->repayment}}</td>
                                        <td>{{$result->loan?->interest ?? '-' }}</td>
                                        <td>{{$result->loanEndingStock}}</td>
                                    </tr>
                                </tbody>
                                @endforeach
                            @endif
                        </table>
                    </div>
                    @if ($quarterlyCreate)
                        <div class="row">
                            <div class="col-6">
                                <fieldset class="form-group">
                                    <label class="required">
                                        <span class="mm">ယခင်သုံးလပတ်‌အထိပြည်တွင်းချေးငွေအထောက်အထား </span>
                                        <span class="en">Previous Local Loan Attachment </span>
                                    </label>
                                    <input type="file" class="form-control mt-2" name="lastQuarterLocalLoan" required
                                        accept="application/pdf">
                                </fieldset>
                            </div>
                            <div class="col-6">
                                <fieldset class="form-group">
                                    <label class="required"><span class="mm">ယခုသုံးလပတ်‌ပြည်တွင်းချေးငွေအထောက်အထား </span><span
                                            class="en">At time of this Quarter Local Loan Attachment </span></label>
                                    <input type="file" class="form-control mt-2" name="QuarterLocalLoan"
                                        accept="application/pdf" required>
                                </fieldset>
                            </div>
                        </div>
                        <div class="row mt-2">
                            <div class="col-6">
                                <fieldset class="form-group">
                                    <label class="required"><span class="mm">ယခင်သုံးလပတ်‌အထိ နိုင်ငံခြားချေးငွေအထောက်အထား </span><span
                                            class="en">Previous Quarter Foreign Loan Attachment </span></label>
                                    <input type="file" class="form-control mt-2" name="lastQuarterForeignLoan" required
                                        accept="application/pdf">
                                </fieldset>
                            </div>
                            <div class="col-6">
                                <fieldset class="form-group">
                                    <label class="required"><span class="mm">ယခုသုံးလပတ်‌ နိုင်ငံခြားချေးငွေအထောက်အထား </span><span
                                            class="en">At time of this Quarter Foreign Loan Attachment </span></label>
                                    <input type="file" class="form-control mt-2" name="QuarterForeignLoan"
                                        accept="application/pdf" required>
                                </fieldset>
                            </div>
                        </div>
                    @elseif($quarterlyShow)
                        <div class="row">
                            @foreach ($quarterlyReport->quarterly_attachments as $result)
                                @for ($i = 17; $i <= 20; $i++)
                                    @if ($result->attach_description_id == $i)
                                        <div class="row mt-2">
                                            <div class="col-md-6">
                                                <label for="">
                                                    <span class="en">{{ $result->description->name }}</span>
                                                    <span class="mm">{{ $result->description->nameMM }}</span>
                                                </label>
                                            </div>
                                            <div class="col-md-6">
                                                <a href="{{ URL::to($result->path) }}" class="btn btn-info btn-info">View</a>
                                            </div>
                                        </div>
                                    @endif
                                @endfor
                            @endforeach
                        </div>
                    @endif
                    <p style="color: red;" class="mt-2"><span class="en">Note: Wholly-owned Myanmar companies
                            should use MMK. Foreign-owned and JV
                            companies
                            should use USD.</span>
                        <span class="mm">မှတ်ချက်- မြန်မာနိုင်ငံသားပိုင်ဆိုင်သည့် ကုမ္ပဏီဖြစ်ပါက မြန်မာကျပ်ငွေဖြင့်
                            ဖော်ပြ၍ နိုင်ငံခြားသားပိုင်နှင့် ဖက်ဆက်လုပ်ငန်းဖြစ်ပါက အမေရိကန်ဒေါ်လာဖြင့်ဖော်ပြရမည်။</span>
                    </p>
                </div>

                <div class="row mt-3 tabcontent">
                    <p style="font-size: 18px;"><span class="mm">အမြတ်ငွေ ပြန်လည်ခွဲမှုနှင့် ပြန်လည်ရင်းနှီးမြှုပ်နှံမှု (မြန်မာကျပ်သန်းပေါင်းဖြင့်သာ ဖော်ပြပါရန်)</span><span
                            class="en">Operating Profit after Tax</span></p>
                    <div class="col-md-12">
                        <div class="row">
                            <div class="col">
                                <label class="mb-1">
                                    <span class="mm">အခွန်ပေးမဆောင်မီ အမြတ်/ (အရှုံး) <br> (အစီရင်ခံသည့် ကာလအတွင်း)</span>
                                    <span class="en">Operating Profit after Tax <br> (during this quarter)</span>
                                </label>
                                <input type="number" min="0" step="0.001" name="profitAfterTax" required class="form-control profitAfterTax"
                                    @if($quarterlyShow)
                                        value="{{$dividend->profitAfterTax}}"
                                        disabled
                                    @endif>
                            </div>
                            <div class="col">
                                <label class="mb-1">
                                    <span class="mm">အမြတ်ငွေခွဲဝေမှု <br> (အစီရင်ခံသည့် ကာလအတွင်း)</span>
                                    <span class="en">Dividend <br> (during this quarter)</span>
                                </label>
                                <input type="number" min="0" step="0.001" name="dividend" required class="form-control dividend"
                                    @if($quarterlyShow)
                                        value="{{$dividend->dividend}}"
                                        disabled
                                    @endif>
                            </div>
                            <div class="col">
                                <label class="mb-1">
                                    <span class="mm">ပြန်လည်ရင်းနှီးမြှုပ်နှံငွေ <br> (အစီရင်ခံသည့် ကာလအတွင်း)</span>
                                    <span class="en">Retained Earnings <br> (during this quarter)</span>
                                </label>
                                <input type="number" min="0" step="0.001" name="retainedEarnings" required class="form-control retainedEarnings" readonly
                                 style="background-color:var(--bs-form-control-disabled-bg); opacity:1;"
                                    @if($quarterlyShow)
                                        value="{{$dividend->retainedEarnings}}"
                                        disabled
                                    @endif>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row mt-3 tabcontent">
                    <p style="font-size: 18px;"><span class="mm">ထုတ်လုပ်သည့်ပစ္စည်းများ</span><span
                            class="en">Products</span></p>
                    <div class="col-md-12">
                        <button type="button"
                            class="btn btn-sm btn-success @if ($quarterlyShow) d-none @endif"
                            data-bs-toggle="modal" data-bs-target="#quarterly_product"><i class="fa fa-plus-circle"></i>
                            <span class="mm">အသစ်ထည့်ပါ</span><span class="en">New</span></button>
                        <table class="table table-bordered mt-1" style="text-align: center;border-color:black;">
                            <thead>
                                <tr>
                                    <th><span class="mm">စဉ်</span><span class="en">No </span> </th>
                                    <th><span class="mm">ပစ္စည်းအမည်</span><span class="en">Product
                                            Description</span> </th>
                                    <th><span class="mm">အမှတ်တံဆိပ်</span><span class="en">Brand</span> </th>
                                    <th><span class="mm">အရေအတွက်</span><span class="en">Quantity </span></th>
                                    <th><span class="mm">တစ်ခုခြင်းတန်ဖိုး</span><span class="en">Unit
                                            Price</span></th>
                                    <th><span class="mm">စုစုပေါင်းတန်ဖိုး</span><span class="en">Total
                                            Amount</span></th>
                                    <th><span class="mm">စျေးကွက်အမျိုးအစား</span><span class="en">Type of
                                            Market</span></th>
                                    <th><span class="mm">တင်ပို့သည့်နိုင်ငံ</span><span class="en">Export
                                            Country</span></th>
                                    @if ($quarterlyCreate)
                                        <th><span class="mm">လုပ်ဆောင်ချက်</span><span class="en">Action</span></th>
                                    @endif
                                </tr>
                            </thead>
                            @if ($quarterlyCreate)
                                <tbody id="quarterlyProduct">

                                </tbody>
                            @elseif($quarterlyShow)
                                <tbody>
                                    @php $i=1; @endphp
                                    @foreach ($quarterlyReport->quarterly_product as $result)
                                        <tr>
                                            <td>{{ $i++ }}</td>
                                            <td>{{ $result->product_description }}</td>
                                            <td>{{ $result->brand }}</td>
                                            <td>{{ $result->qty }}</td>
                                            <td>{{ $result->unitPrice }}</td>
                                            <td>{{ $result->qty * $result->unitPrice }}</td>
                                            <td>{{ $result->market_type }}</td>
                                            <td>{{ $result->country->CountryName }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            @endif
                        </table>
                    </div>
                </div>

                <div class="row mt-3 tabcontent">
                    <div class="col-md-6 mt-3">
                        <label class="required" for=""><span class="mm">သုံးလပတ်အတွင်း ကုမ္ပဏီမ၏ စုစုပေါင်းရောင်းရငွေ </span>
                            <span class="en">Total Revenue for Quarter </span> </label>
                        <div class="row mt-3">
                            <div class="col-8"> <input type="number" name="totalRevenue" id="" required
                                    class="form-control"
                                    @if ($quarterlyShow) value="{{ $quarterlyReport->total_revenue_quarter }}" disabled @endif>
                            </div>
                            <div class="col-3">
                                <select disabled name="" id="" class="form-control currency">
                                    <option value=""></option>
                                    <option value="USD">USD</option>
                                    <option value="MMK">MMK</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 mt-3">
                        <label class="required" for=""><span class="mm">ဤသုံးလပတ်အတွင်း ပို့ကုန်စုစုပေါင်းတန်ဖိုး </span> <span
                                class="en">Total Value of Exports for Quarter </span></label>
                        <div class="row mt-3">
                            <div class="col-8"> <input type="number" name="totalExportQuarter" id="" required
                                    class="form-control"
                                    @if ($quarterlyShow) value="{{ $quarterlyReport->total_value_export_quarter }}" disabled @endif>
                            </div>
                            <div class="col-3">
                                <select disabled name="" id="" class="form-control currency">
                                    <option value=""></option>
                                    <option value="USD">USD</option>
                                    <option value="MMK">MMK</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 mt-3">
                        <label class="required" for=""><span class="mm">ဤသုံးလပတ်အတွင်း သွင်းကုန်စုစုပေါင်းတန်ဖိုး </span> <span
                                class="en"> Total Value of Imports for Quarter </span></label>
                        <div class="row mt-3">
                            <div class="col-8"> <input type="number" name="totalImportQuarter" id="" required
                                    class="form-control"
                                    @if ($quarterlyShow) value="{{ $quarterlyReport->total_value_import_quarter }}" disabled @endif>
                            </div>
                            <div class="col-3">
                                <select disabled name="" id="" class="form-control currency">
                                    <option value=""></option>
                                    <option value="USD">USD</option>
                                    <option value="MMK">MMK</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 mt-3">
                        <label class="required" for="">
                            <span class="mm">ဤသုံးလပတ်အတွင်း ကုန်ကြမ်းပစ္စည်းများတင်သွင်းမှုတန်ဖိုး </span>
                            <span class="en"> Value of Raw Materials Imports for Quarter </span>
                        </label>
                        <div class="row mt-3">
                            <div class="col-8"> <input type="number" name="rawImportQuarter" id="" required
                                    class="form-control"
                                    @if ($quarterlyShow) value="{{ $quarterlyReport->value_raw_import_quarter }}" disabled @endif>
                            </div>
                            <div class="col-3">
                                <select disabled name="" id="" class="form-control currency" disabled>
                                    <option value=""></option>
                                    <option value="USD">USD</option>
                                    <option value="MMK">MMK</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <p style="color:red;" class="mt-3"><span class="mm">မှတ်ချက်- မြန်မာနိုင်ငံသားပိုင်ဆိုင်သည့်
                            ကုမ္ပဏီဖြစ်ပါက မြန်မာကျပ်ငွေဖြင့် ဖော်ပြ၍ နိုင်ငံခြားသားပိုင်နှင့် ဖက်ဆက်လုပ်ငန်းဖြစ်ပါက
                            အမေရိကန်ဒေါ်လာဖြင့်ဖော်ပြရမည်။</span> <span class="en">Note: Wholly-owned Myanmar companies
                            should use MMK. Foreign-owned and JV
                            companies
                            should use USD.</span> </p>
                </div>

                <div class="mt-3 d-flex justify-content-end">

                    <button class="btn btn-green me-2 @if ($quarterlyShow) d-none @endif"
                        id="submitBtn">Submit</button>
                    <a href="{{ url()->previous() }}" class="btn btn-outline-danger">
                        @if ($quarterlyShow) Back
                        @elseif($quarterlyCreate)
                            Cancel @endif
                    </a>



                </div>
            </form>

        </div>
    </div>
    {{-- shareholder quarterly --}}
    <div class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" id="quarterly_shareholder" tabindex="-1" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel"><span class="mm"> အစုရှယ်ယာရှင် ၏
                            အချက်အလက်များ</span><span class="en"> Shareholder Information</span></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" id="addQuarterShare" enctype="multipart/form-data">
                    <div class="modal-body ">
                        <div id="errorQuareterlyShare">

                        </div>
                        <div class="row">
                            <div class="col form-group" id="individualName">
                                <fieldset class="form-group">
                                    <label><span class="mm">အမည်</span><span class="en">Name </span></label>
                                    <input type="text" class="form-control  mt-1" name="shareHolderName">
                                </fieldset>
                            </div>
                            <div class="col-3">
                                <fieldset class="form-group">
                                    <label><span class="mm">ရှယ်ယာပိုင်ဆိုင်မှုအချိုး</span><span class="en">Share
                                            Ratio </span></label>
                                    <input type="number" class="form-control   mt-1" name="shareRatio" min="1"
                                        max="100">
                                </fieldset>
                            </div>
                            <div class="col form-group ">
                                <fieldset class="form-group">
                                    <label><span class="mm">ပင်ရင်းနိုင်ငံ </span><span class="en">Country of
                                            Origin </span></label>
                                    <select class="form-control mt-1" name="country">
                                        <option value="">Select</option>
                                        @foreach ($countries as $result)
                                            <option value="{{ $result->id }}">{{ $result->CountryName }}</option>
                                        @endforeach
                                    </select>
                                </fieldset>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary add_shareHolder">Save changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" id="edit_quarterly_shareholder" tabindex="-1" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel"><span class="mm"> အစုရှယ်ယာရှင် ၏
                            အချက်အလက်များ</span><span class="en"> Shareholder Information</span></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" id=editQuarterShare" enctype="multipart/form-data">
                    <div class="modal-body ">
                        <div id="errorQuareterlyShareEdit">

                        </div>
                        <div class="row">
                            <input type="text" id="share_id" name="share_id" hidden>
                            <div class="col form-group">
                                <fieldset class="form-group">
                                    <label><span class="mm">အမည်</span><span class="en">Name </span></label>
                                    <input type="text" class="form-control mt-1" id="shareName"
                                        name="shareHolderName">
                                </fieldset>
                            </div>
                            <div class="col-3">
                                <fieldset class="form-group">
                                    <label><span class="mm">ရှယ်ယာပိုင်ဆိုင်မှုအချိုး</span><span class="en">Share
                                            Ratio </span></label>
                                    <input type="number" class="form-control mt-1" id="shareRatio" name="shareRatio"
                                        min="1" max="100">
                                </fieldset>
                            </div>
                            <div class="col form-group ">
                                <fieldset class="form-group">
                                    <label><span class="mm">ပင်ရင်းနိုင်ငံ </span><span class="en">Country of
                                            Origin </span></label>
                                    <select class="form-control mt-1" name="country" id="country">
                                        <option value="">Select</option>
                                        @foreach ($countries as $result)
                                            <option value="{{ $result->id }}">{{ $result->CountryName }}</option>
                                        @endforeach
                                    </select>
                                </fieldset>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary edit_share">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- insurance quarterly --}}
    <div class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" id="quarterly_insurance" tabindex="-1" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel"><span class="mm"> အာမခံထားရှိမှုဆိုင်ရာ
                            အချက်အလက်များ</span><span class="en"> Insurance Information</span></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" id="addQuarterInsurance" enctype="multipart/form-data">
                    <div class="modal-body ">
                        <div id="errorQuareterlyInsurance">

                        </div>
                        <input type="text" hidden id="ins_id" name="id">
                        <div class="row">
                            <div class="col form-group">
                                <fieldset class="form-group">
                                    <label class="required"><span class="mm">အာမခံအမျိုးအစားများ </span><span class="en">Type of
                                            insurance </span></label>
                                    <input type="text" class="form-control insuranceType mt-1" name="insuranceType">
                                </fieldset>
                            </div>
                            <div class="col">
                                <fieldset class="form-group">
                                    <label class="required"><span class="mm">အာမခံကုမ္ပဏီ၏အမည်များ </span><span class="en">Insurance
                                            Company Name </span></label>
                                    <input type="text" class="form-control insuranceCom  mt-1" name="insuranceCom" min="1"
                                        max="100">
                                </fieldset>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary add_shareHolder">Save changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- local employee quarterly --}}
    <div class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" id="quarterly_localEmp" tabindex="-1" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel"><span class="mm">
                            ပြည်တွင်းဝန်ထမ်းခန့်ထားမှုဆိုင်ရာ အချက်အလက်များ</span><span class="en"> Local Employee
                            Information</span></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" id="addQuarterLocalEmp" enctype="multipart/form-data">
                    <div class="modal-body ">
                        <div id="errorQuareterlyLocalEmp">

                        </div>
                        <div class="row">
                            <input type="text" hidden id="quarterlocalemp_id" name="id">
                            <div class="col form-group">
                                <fieldset class="form-group">
                                    <label class="required"><span class="mm">ရာထူး </span><span class="en">Position </span></label>
                                    <select class="form-control position mt-1" name="position">
                                        <option value="">Select</option>
                                        @foreach ($position as $result)
                                            <option value="{{ $result->id }}">{{ $result->PositionName }}</option>
                                        @endforeach
                                    </select>
                            </div>
                            <div class="col">
                                <fieldset class="form-group">
                                    <label class="required"><span class="mm">ယခုခန့်အပ်ထားသည့်အရေအတွက် </span><span
                                            class="en">Appointed Quantity </span></label>
                                    <input type="number" class="form-control appointedEmp mt-1" name="appointedEmp"
                                        min="1">
                                </fieldset>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary add_shareHolder">Save </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- product quarterly --}}
    <div class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" id="quarterly_product" tabindex="-1" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel"><span
                            class="mm">ထုတ်လုပ်သည့်ပစ္စည်းများ</span><span class="en">Products</span></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" id="addQuarterProduct" enctype="multipart/form-data">
                    <div class="modal-body ">
                        <ul id="errorQuareterlyProduct">

                        </ul>
                        <div class="row">
                            <div class="col-6 form-group" id="individualName">
                                <input type="text" hidden id="q-product_id" name="id">
                                <fieldset class="form-group">
                                    <label class="required"><span class="mm">ပစ္စည်းအမည် </span><span class="en">Product
                                            Description </span></label>
                                    <input type="text" class="form-control productName mt-1" name="productName" required>
                                </fieldset>
                            </div>
                            <div class="col-6">
                                <fieldset class="form-group">
                                    <label class="required"><span class="mm">အမှတ်တံဆိပ် </span><span
                                            class="en">Brand </span></label>
                                    <input type="text" class="form-control brand mt-1" name="brand" required>
                                </fieldset>
                            </div>
                        </div>
                        <div class="row mt-2">
                            <div class="col-6 form-group">
                                <fieldset class="form-group">
                                    <label class="required"><span class="mm">တင်ပို့သည့်နိုင်ငံ </span><span class="en">Export
                                            Country </span></label>
                                    <select class="form-control exportCountry mt-1" name="exportCountry" required>
                                        <option value="">Select</option>
                                        @foreach ($countries as $result)
                                            <option value="{{ $result->id }}">{{ $result->CountryName }}</option>
                                        @endforeach
                                    </select>
                                </fieldset>
                            </div>
                            <div class="col-6 form-group">
                                <fieldset class="form-group">
                                    <label class="required"><span class="mm">မားကတ်အမျိုးအစား </span><span class="en">Type of
                                            Market </span></label>
                                    <select class="form-control productMarket mt-1" name="productMarket" required>
                                        <option value="">Select</option>
                                        <option data-lang_mm="ကိုယ်ပိုင်စျေးကွက်" data-lang_en="Own Market" value="Own Market">Own Market</option>
                                        <option data-lang_mm="တခြားစျေးကွက်" data-lang_en="Other Market" value="Other Market">Other Market</option>
                                    </select>
                                </fieldset>
                            </div>
                        </div>
                        <div class="row mt-2">
                            <div class="col-4">
                                <fieldset class="form-group">
                                    <label class="required"><span class="mm">အရေအတွက် </span><span class="en">Quantity
                                        </span></label>
                                    <input type="number" class="form-control mt-1 productQty" name="productQty" required
                                        min="0" step="any">
                                </fieldset>
                            </div>
                            <div class="col-4">
                                <fieldset class="form-group">
                                    <label class="required"><span class="mm">တစ်ခုခြင်းတန်ဖိုး </span><span class="en">Unit
                                            Price </span></label>
                                    <input type="number" class="form-control mt-1 productUnit" name="productUnit"
                                        required min="0" step="any">
                                </fieldset>
                            </div>
                            <div class="col-4">
                                <fieldset class="form-group">
                                    <label><span class="mm">စုစုပေါင်းတန်ဖိုး</span><span class="en">Total
                                            Amount</span></label>
                                    <input type="number" class="form-control mt-1 productTotal" disabled>
                                </fieldset>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary product_save">Save changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- <div style="height: 100px;">

        </div> -->
@endsection

@section('scripts')
    <script>
        $('.productQty, .productUnit').on('input', function() {
            var qty = parseFloat($('.productQty').val());
            var price = parseFloat($('.productUnit').val());
            $('.productTotal').val((qty * price ? qty * price : 0));
            //console.log(price);
        });
    </script>

    @if ($quarterlyCreate)
        <script>
            function calculateTotal(numb1, numb2, numb3, numb4, total, lastEquityTotal, totalEquityLast) {
                var numb1 = parseFloat(document.getElementById(numb1).value);
                var numb2 = parseFloat(document.getElementById(numb2).value);
                var numb3 = parseFloat(document.getElementById(numb3).value);
                var numb4 = parseFloat(document.getElementById(numb4).value);
                var totalNumber = numb1 + numb2 + numb3 + numb4;
                document.getElementById(total).value = totalNumber;
                totalAmount(lastEquityTotal, totalEquityLast);
            }

            function totalAmount(lastEquityTotal, totalEquityLast) {
                var totalEquityLast = document.getElementsByClassName(totalEquityLast);

                var total = 0;
                for (i = 0; i < totalEquityLast.length; i++) {
                    total += parseFloat(totalEquityLast[i].value);
                };
                document.getElementById(lastEquityTotal).innerHTML = total;
            }

            function calculateRowTotal(lastCapital, lastCapitalTotal) {
                var lastCapital = document.getElementsByClassName(lastCapital);
                var sum = 0;
                for (i = 0; i < lastCapital.length; i++) {
                    sum += parseFloat(lastCapital[i].value);
                };
                console.log(sum);
                document.getElementById(lastCapitalTotal).innerHTML = sum;
            }
        </script>
        {{-- <script>
        var lastCapital=parseFloat({{$preQuarterCapitalTotal}});
        var lastNonCapital=parseFloat({{$preQuarterNonCapitalTotal}});
        var lastLocalLoan=parseFloat({{$preQuarterLocalLoan}});
        var lastForeignLoan=parseFloat({{$preQuarterFoeignLoan}});

        $('#capital').on('input',function() {
	    var amount = parseFloat($('#capital').val());
	    $('#totalCapital').html((amount + lastCapital ? amount + lastCapital : 0));
	    });
        $('#nonCapital').on('input',function() {
	    var amount = parseFloat($('#nonCapital').val());
	    $('#totalNonCapital').html((amount + lastNonCapital ? amount + lastNonCapital : 0));
	    });
        $('#loanLocal').on('input',function() {
	    var amount = parseFloat($('#loanLocal').val());
	    $('#totalLocalLoan').html((amount + lastLocalLoan ? amount + lastLocalLoan : 0));
	    });
        $('#loanForegin').on('input',function() {
	    var amount = parseFloat($('#loanForegin').val());
	    $('#totalForeignLoan').html((amount + lastForeignLoan ? amount + lastForeignLoan : 0));
	    });

    </script> --}}
        <script src="js/quarterlyPerformance.js"></script>
        <script src="{{ asset('js/customJSFiles/report/quarterlyPeriod.js') }}"></script>
        <script>
            $('.comFormOfInvest').change(function(e) {
                e.preventDefault();
                var select = $(this).val();
                if (select == 'မြန်မာနိုင်ငံသားရင်းနှီးမြှုပ်နှံမှု') {
                    $(".currency").val("MMK").change();
                } else if (select == "") {
                    $(".currency").val("").change();
                } else {
                    $(".currency").val("USD").change();
                }
            });

            $('#quarterlyPeriod').change(function(e) {
                e.preventDefault();
                var period = $(this).val();
                const d = new Date();
                var month = d.getMonth();
                var btn = document.getElementById('submitBtn');
                console.log(month);
                if (period == 1) {
                    if (month == 3 || month == 4 || month == 5) {
                        btn.disabled = false;
                        btn.style.background = '#00ab46';
                        $('#Alert').empty();
                    } else {
                        $('#Alert').empty();
                        btn.disabled = true;
                        btn.style.background = 'darkgrey';
                        document.getElementById('quarterlyPeriod').insertAdjacentHTML(
                            "afterend",
                            "<span class='text-danger en' id='Alert'>Choose the right Quareterly Period </span>"
                        );

                    }
                } else if (period == 2) {
                    if (month == 6 || month == 7 || month == 8) {
                        btn.disabled = false;
                        btn.style.background = '#00ab46';
                        $('#Alert').empty();
                    } else {
                        $('#Alert').empty();
                        btn.disabled = true;
                        btn.style.background = 'darkgrey';
                        document.getElementById('quarterlyPeriod').insertAdjacentHTML(
                            "afterend",
                            "<span class='text-danger' id='Alert'>Choose the right period </span>"
                        );

                    }
                } else if (period == 3) {
                    if (month == 9 || month == 10 || month == 11) {
                        btn.disabled = false;
                        btn.style.background = '#00ab46';
                        $('#Alert').empty();
                    } else {
                        $('#Alert').empty();
                        btn.disabled = true;
                        btn.style.background = 'darkgrey';
                        document.getElementById('quarterlyPeriod').insertAdjacentHTML(
                            "afterend",
                            "<span class='text-danger' id='Alert'>Choose the right period </span>"
                        );

                    }
                } else if (period == 4) {
                    if (month == 0 || month == 1 || month == 2) {
                        btn.disabled = false;
                        btn.style.background = '#00ab46';
                        $('#Alert').empty();
                    } else {
                        $('#Alert').empty();
                        btn.disabled = true;
                        btn.style.background = 'darkgrey';
                        document.getElementById('quarterlyPeriod').insertAdjacentHTML(
                            "afterend",
                            "<span class='text-danger' id='Alert'>Choose the right period </span>"
                        );

                    }
                }
            });
        </script>
    @endif
    @if ($quarterlyShow)
        <script>
            $(document).ready(function() {
                if ($('.comFormOfInvest').val() == "မြန်မာနိုင်ငံသားရင်းနှီးမြှုပ်နှံမှု") {
                    $(".currency").val("MMK").change();
                } else {
                    $(".currency").val("USD").change();
                }
            });
        </script>
    @endif
    <script>
        //Equity (data reported in millions of MMK)
        $('table').on('input','.beginningstock', function(){

            let totalbstock = 0;

            $('.beginningstock').each(function(){
                totalbstock += parseFloat($(this).val()) || 0;
            });

            $('.totalbstock').text(totalbstock);

        }).on('input','.increaseininvestment', function(){

            let totaliinvest = 0;

            $('.increaseininvestment').each(function(){
                totaliinvest += parseFloat($(this).val()) || 0;
            });

            $('.totaliinvest').text(totaliinvest);

        }).on('input','.decreaseininvestment', function(){

            let totaldinvest = 0

            $('.decreaseininvestment').each(function(){
                totaldinvest += parseFloat($(this).val()) || 0;
            });

            $('.totaldinvest').text(totaldinvest);

        }).on('input','.increaseininvestment, .beginningstock, .decreaseininvestment', function(){

            const tr = $(this).closest('tr');
            let totalestock = 0;
            let totalincrease = parseFloat(tr.find('.increaseininvestment').val()) || 0;
            let totalbegin = parseFloat(tr.find('.beginningstock').val()) || 0;
            let totaldecrease = parseFloat(tr.find('.decreaseininvestment').val()) || 0;
            let totalend = totalincrease + totalbegin - totaldecrease;

            tr.find('.endingstock').val(totalend);

            $('.endingstock').each(function(){
                totalestock += parseFloat($(this).val()) || 0
            });

            $('.totalestock').text(totalestock);

        });

        //Borrowings with affiliated companies, e.g. parent company, fellow companies (please report in MILLIONS OF the original currency in which debt is denominated)
        $('table').on('input', '.loanbstock', function(){

            let totalloanbstock = 0;

            $('.loanbstock').each(function(){
                totalloanbstock += parseFloat($(this).val()) || 0;
            });

            $('.loanTotalBstock').text(totalloanbstock);

        }).on('input', '.disbursement', function(){

            let totaldisbursement = 0;

            $('.disbursement').each(function(){
                totaldisbursement += parseFloat($(this).val()) || 0
            });

            $('.totalDisbursement').text(totaldisbursement);

        }).on('input', '.repayment', function(){

            let totalrepayment = 0;

            $('.repayment').each(function(){
                totalrepayment += parseFloat($(this).val()) || 0;
            });

            $('.totalRepayment').text(totalrepayment);

        }).on('input', '.loanestock', function(){

            let totalloanestock = 0;

            $('.loanestock').each(function(){
                totalloanestock += parseFloat($(this).val()) || 0;
            });

            $('.loanTotalEstock').text(totalloanestock);

        }).on('input', '.loanbstock, .disbursement, .repayment', function(){

            const tr = $(this).closest('tr');
            let loanbstock = parseFloat(tr.find('.loanbstock').val()) || 0;
            let disbursement = parseFloat(tr.find('.disbursement').val()) || 0;
            let repayment = parseFloat(tr.find('.repayment').val()) || 0;

            let loanestock = loanbstock + disbursement - repayment;

            tr.find('.loanestock').val(loanestock);

        })

        //Operating Profit after Tax
        $('.profitAfterTax, .dividend').on('input', function(){

            let profitaftertax = parseFloat($('.profitAfterTax').val()) || 0;
            let dividend = parseFloat($('.dividend').val()) || 0;

            let retainedearnings = profitaftertax - dividend;

            $('.retainedEarnings').val(retainedearnings);

        });
    </script>
@endsection
