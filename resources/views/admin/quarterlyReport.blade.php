@extends('layouts.adminLayout')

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
    <div class="container" style="padding-bottom: 50px;">
        <div class="formborder">
            <form action="{{ route('storeQuarterlyReport') }}" enctype="multipart/form-data" method="post">
                @csrf
                <h3 style="text-align: center;">Quarterly Performance Report</h3>
                <hr style="height: 10px;color:green;">
                <div class="row">
                    <div>
                        <label for="">ကုမ္ပဏီအမည်(အင်္ဂလိပ်)</label>
                        <input type="text" name="comName" class="form-control"
                            value="{{ $quarterlyReport->CompanyName }}" disabled>
                    </div>
                </div>
                <div class="row mt-4">
                    <div class="col-md-4">
                        <label for="">ပြည်နယ်/ တိုင်းဒေသကြီး</label>
                        <select name="officeRegion" class="form-control abc" id="office-region" data-val="1" required
                            disabled>
                            <option value="">Select</option>
                            @foreach ($region as $result)
                                <option value="{{ $result->id }}" @if ($result->id == $quarterlyReport->office_region_id) selected @endif>
                                    {{ $result->RegionName }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="">ခရိုင် </label>
                        <select disabled name="officeDistrict" class="form-control" id="office-district" required>
                            <option value="">Select</option>
                            @foreach ($district as $result)
                                <option value="{{ $result->id }}" @if ($result->id == $quarterlyReport->office_district_id) selected @endif>
                                    {{ $result->DistrictName }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="">မြို့နယ်</label>
                        <select disabled name="officeTownship" class="form-control" id="office-township" required>
                            <option value="">Select</option>
                            @foreach ($township as $result)
                                <option value="{{ $result->id }}" @if ($result->id == $quarterlyReport->office_township_id) selected @endif>
                                    {{ $result->TownshipName }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col-md-12">
                        <label for="">လိပ်စာ</label>
                        <textarea class="form-control" id="" style="height: 70px;" name="officeAddress" disabled>{{ $quarterlyReport->OfficeAddress }}  </textarea>
                    </div>

                </div>

                <div class="row mt-3">
                    <div class="col-md-4">
                        <label for="">DICA မှတ်ပုံတင်စာရင်းရှိကုမ္ပဏီမှတ်ပုံတင်အမှတ်</label>
                        <input disabled type="text" class="form-control"
                            value="{{ $quarterlyReport->CompanyRegistrationNo }}" name="comRegNo">
                    </div>
                    <div class="col-md-4">
                        <label for="">MIC ခွင့်ပြုမိန့် သို့မဟုတ် အတည်ပြုမိန့်အမှတ်</label>
                        <input disabled type="text" class="form-control" value="{{ $quarterlyReport->PermitNo }}"
                            name="permitNo">
                    </div>
                    <div class="col-md-4">
                        <label for="">MIC ခွင့်ပြုမိန့် သို့မဟုတ် အတည်ပြုမိန့်ထုတ်ပေးသည့်ရက်စွဲ</label>
                        <input disabled type="date" class="form-control" value="{{ $quarterlyReport->PermitDate }}"
                            name="permitDate">
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col-md-6">
                        <fieldset class="form-group">
                            <label>ရင်းနှီးမြှုပ်နံမှုပုံစံ</label>
                            <select name="comFormOfInvest" class="form-control comFormOfInvest" required disabled>
                                <option value="">Select</option>
                                <option value="မြန်မာနိုင်ငံသားရင်းနှီးမြှုပ်နှံမှု"
                                    @if ($quarterlyReport->formOfInvestment == 'မြန်မာနိုင်ငံသားရင်းနှီးမြှုပ်နှံမှု') selected @endif>မြန်မာနိုင်ငံသား ရင်းနှီးမြှုပ်နှံမှု
                                </option>
                                <option value="နိုင်ငံခြားရင်းနှီးမြှုပ်နှံမှု"
                                    @if ($quarterlyReport->formOfInvestment == 'နိုင်ငံခြားရင်းနှီးမြှုပ်နှံမှု') selected @endif>နိုင်ငံခြား ရင်းနှီးမြှုပ်နှံမှု
                                </option>
                                <option value="ဖက်စပ်ရင်းနှီးမြှုပ်နှံမှု"
                                    @if ($quarterlyReport->formOfInvestment == 'ဖက်စပ်ရင်းနှီးမြှုပ်နှံမှု') selected @endif>ဖက်စပ် ရင်းနှီးမြှုပ်နှံမှု</option>
                            </select>
                        </fieldset>
                    </div>
                    <div class="col-md-6">
                        <label for="">အစီရင်ခံစာတင်ပြသည့်သုံးလပတ်ကိုရွေးချယ်ပါ</label>
                        <select name="quarterlyPeriod" id="" class="form-control" disabled>
                            <option value="">Choose</option>
                            <option value="1" @if ($quarterlyReport->quarterlyPeriod == '1') selected @endif>January - March (Report
                                due 30 April)</option>
                            <option value="2" @if ($quarterlyReport->quarterlyPeriod == '2') selected @endif>April - June (Report
                                due 31 July)</option>
                            <option value="3" @if ($quarterlyReport->quarterlyPeriod == '3') selected @endif>July - September
                                (Report due 31 October)</option>
                            <option value="4" @if ($quarterlyReport->quarterlyPeriod == '4') selected @endif>October - December
                                (Report due 31 January)</option>
                        </select>
                    </div>
                </div>

                <div class="row mt-3 border">
                    <div class="col-md-6">
                        <label for="">အဓိကစီးပွားရေးလုပ်ငန်း(ISIC Class Code ပါသည့်အတိုင်း)</label>
                        <select class="form-control " disabled name="businessType">
                            <option value="">Select</option>
                            @foreach ($businessType as $result)
                                <option value="{{ $result->id }}" @if ($result->id == $quarterlyReport->businessActivity_id) selected @endif>
                                    {{ $result->code }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="">လုပ်ငန်းအမျိုးအစား(MIC ခွင့်ပြုမိန့်ပါအတိုင်း)</label>
                        <select class="form-control " disabled>
                            <option value="">Select</option>
                            @foreach ($businessType as $result)
                                <option value="{{ $result->id }}") @if ($result->id == $quarterlyReport->businessActivity_id) selected @endif>
                                    {{ $result->nameMM }}</option>
                            @endforeach
                        </select>
                    </div>
                    {{-- <p style="color: red;" class="eng mt-2">  Note: the Main Economic Activity is based on the ISIC Code - Revision 4. Please
                    refer
                    to the Annex on ISIC.Activities to choose your company's main industrial activity at the 'class'
                    level,
                    which will be a 4-digit classification. If your activities can be found in two or more of the
                    classes,
                    use the classification of your main activity.
                   
                </p> --}}
                    <p style="color: red;" class=" mt-2"> မှတ်ချက်: အဓိကစီးပွားရေးလုပ်ငန်းများမှာ (၄) ကြိမ်မြောက်
                        ပြန်လည်ပြင်ဆင်ထားသည့် ISIC Codeတွင်အခြေခံသည်။မိမိကုမ္ပဏီ၏ အဓိကစက်မှုလုပ်ငန်း၏ 'အမျိုးအစား' တွင်
                        တွင် ရွေးချယ်ရန် နောက်ဆက်တွဲဖြင့်ဖော်ပြထားသည့် ISIC လုပ်ငန်းများကို ကိုးကားနိုင်သည်။အကယ်၍ မိမိ၏
                        အဓိကလုပ်ငန်း များကိုနှစ်မျိုး သို့မဟုတ် နှစ်မျိုးထက်ပိုသည့်အမျိုးအစားစာရင်းတွင်
                        ဖော်ပြထားသည်ကိုတွေ့ရှိပါက မိမိ၏ အဓိကစီးပွားရေးလုပ်ငန်း နှင့်ပတ်သက်
                        အမျိုးအစားကိုရေးသွင်းပါ။<br>
                        လုပ်ငန်းအမျိုးအစားကို ကုမ္ပဏီ၏ ရင်းနှီးမြှုပ်နှံမှုကော်မရှင်ခွင့်ပြုမိန့်တွင်ဖော်ပြထားပါသည်။

                    </p>
                </div>
                <div class="row mt-3 border">
                    <div class="ml-3">
                        <label for=""> စီးပွားဖြစ်စတင်လုပ်ကိုင်သောနေ့ကိုသတ်မှတ်ပြီးဖြစ်ပါသလား။ </label>
                        <div class="form-check mt-2">
                            <input type="radio" class="form-check-input" name="commencementDate" id="yes"
                                @isset($quarterlyReport->CommencementDate) checked  @endisset disabled>
                            <label for="" class="form-check-label">Yes</label>
                        </div>
                        <div class="form-check mt-1">
                            <input type="radio" class="form-check-input" name="commencementDate" id="no"
                                @isset($quarterlyReport->expected_commence_date) checked  @endisset disabled>
                            <label for="" class="form-check-label">No.The investment company has not yet achieved
                                its
                                Commencement Date</label>
                        </div>
                        @if (isset($quarterlyReport->expected_commence_date))
                            <div class="mt-3" id="ifno">
                                <label for=""> <span class="eng">The Commencement Date is expected</span>
                                    စီးပွားဖြစ်စတင်လုပ်ကိုင်ရန်မျော်မှန်းထားသောနေ့</span> </label>
                                <input type="date" class="form-control" name="expectedCommencement"
                                    id="expectedCommencement" value="{{ $quarterlyReport->expected_commence_date }}"
                                    disabled>
                            </div>
                        @elseif(isset($quarterlyReport->CommencementDate))
                            <div class="mt-3" id="ifyes">
                                <label for="">စီးပွားဖြစ်စတင်လုပ်ကိုင်သောနေ့</label>
                                <input type="date" class="form-control" name="commencement" id="commencement"
                                    value="{{ $quarterlyReport->CommencementDate }}" disabled>
                            </div>
                        @endif
                        {{-- <p style="color: red;" class="mt-2 eng">Note: Rule 146 of the Myanmar Investment Rules specifies when an
                        investment has officia lly commenced . </p> --}}
                        <p style="color: red;" class="mt-2">မှတ်ချက် : မြန်မာနိုင်ငံရင်းနှီးမြှုပ်နှံမှု နည်းဥပ‌ဒေများ။
                            နည်းဥပ‌ဒေ ၁၄၆ တွင်မည်သည့်အချိန်၌ တရားဝင် ရင်းနှီးမြှုပ်နှံမှု
                            တစ်ခုစီးပွားဖြစ်စတင်ကြောင်းသတ်မှတ်ဖော်ပြထားသည်။ ၎င်းကို 'စီးပွားဖြစ်စတင်လုပ်ကိုင်သောနေ့'
                            ဟုသတ်မှတ်သည်။ </p>
                    </div>
                </div>
                <div class="row mt-3 border">
                    <p style="font-size:18px;">ရင်းနှီးမြှုပ်နံမှုစီမံကိန်း၏
                        တိုးတက်ဖြစ်ပေါ်မှုနှင့်စပ်လျဉ်းသည့်အောက်ပါတို့ကိုရွေးချယ်ပါ။</p>
                    <div class="col-md-12">
                        <label for="">LAND(Please Select One)</label>
                        <select name="land" id="" class="form-control" disabled>
                            <option value="">Choose</option>
                            <option value="1" @if ($quarterlyReport->landProgress == '1') selected @endif>This activity does
                                not require land.</option>
                            <option value="2" @if ($quarterlyReport->landProgress == '2') selected @endif>Land rent/purchase
                                already completed.</option>
                            <option value="3" @if ($quarterlyReport->landProgress == '3') selected @endif>Land rent/purchase
                                not yet completed.</option>
                        </select>
                    </div>
                    <hr class="my-3">
                    <div class="col-md-12">
                        <label for="">Factory/Building(Please Select One)</label>
                        <select name="factoryBuilding" id="FactoryBuilding" class="form-control"
                            onchange="ShowCommencedDateForm()" required disabled>
                            <option value="">Choose</option>
                            <option value="1" @if ($quarterlyReport->buildingProgress == '1') selected @endif>This activity does
                                not require a factory or building.</option>
                            <option value="2" @if ($quarterlyReport->buildingProgress == '2') selected @endif>Constration
                                commenced</option>
                            <option value="3" @if ($quarterlyReport->buildingProgress == '3') selected @endif>Constration has not
                                commenced</option>
                        </select>
                    </div>
                    @if ($quarterlyReport->buildingProgress == '2')
                        <div class="row mt-3" style="display:none;" id="ConstructionCommencedDate">
                            <div class="col-md-3">
                                <label for="">Construction commenced date</label>
                            </div>
                            <div class="col-md-9">
                                <input type="date" class="form-control" name="constructionCommence"
                                    value="{{ $quarterlyReport->building_progress_date }}">
                            </div>
                        </div>
                    @endif
                    <hr class="my-3">
                    <div class="col-md-12">
                        <label for="">Machinery(Please Select One)</label>
                        <select name="machinery" id="Machinery" class="form-control" onchange="MachCommenceDate()" )
                            disabled>
                            <option value="">Choose</option>
                            <option value="1" @if ($quarterlyReport->machineProgress == '1') selected @endif>This activity does
                                not require machinery.</option>
                            <option value="2" @if ($quarterlyReport->machineProgress == '2') selected @endif>Purchase of key
                                machinery commenced</option>
                            <option value="3" @if ($quarterlyReport->machineProgress == '3') selected @endif>Purchased of key
                                machinery has not yet commenced</option>
                        </select>
                    </div>
                    @if ($quarterlyReport->machineProgress == '2')
                        <div class="row mt-3" style="display:none;" id="MachCommenceDate">
                            <div class="col-md-3">
                                <label for="">Commenced date</label>
                            </div>
                            <div class="col-md-9">
                                <input type="date" class="form-control" name="machCommenceDate"
                                    value="{{ $quarterlyReport->machine_progress_date }}">
                            </div>
                        </div>
                    @endif
                </div>

                <div class="row mt-3 border">
                    <p style="font-size: 18px;">ရင်းနှီးမြှုပ်နှံမှု ပြုလုပ်သည့် ကုမ္ပဏီ၏ လက်ရှိ
                        အစုရှယ်ယာပိုင်ဆိုင်မှုကိုဖော်ပြပါ။</p>
                    <div class="col-md-12">
                        <table class="table table-bordered mt-1" style="text-align: center;border-color:black;">
                            <thead>
                                <tr>
                                    <th>စဉ်</span><span class="eng">No </span> </th>
                                    <th>အစုရှယ်ယာပိုင်ဆိုင်သူ၏အမည်</th>
                                    <th>ပိုင်ဆိုင်သည့်ရာခိုင်နှုန်း</th>
                                    <th>ပင်ရင်းနိုင်ငံ</th>

                                </tr>
                            </thead>
                            <tbody>
                                @php $i=1; @endphp
                                @foreach ($quarterlyReport->quarterly_share as $result)
                                    <tr>
                                        <td>{{ $i++ }}</td>
                                        <td>{{ $result->name }}</td>
                                        <td>{{ $result->ratio }}</td>
                                        <td>{{ $result->country->CountryName }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="row mt-3 border">
                    <p style="font-size:18px;">မြန်မာနိုင်ငံရင်းနှီးမြှုပ်နှံမှု ဥပဒေအရ ကုမ္ပဏီမှ
                        အာမခံထားရှိမှုများကိုအသေးစိတ်မှတ်ချက်တွင်ဖော်ပြထားပါသည်။</p>
                    <div>
                        <table class="table table-bordered mt-1" style="border-color:black;text-align:center;">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>အာမခံအမျိုးအစားများ</th>
                                    <th>အာမခံကုမ္ပဏီ၏အမည်များ</th>

                                </tr>
                            </thead>
                            <tbody>
                                @php $i=1; @endphp
                                @foreach ($quarterlyReport->quarterly_insurace as $result)
                                    <td>{{ $i++ }}</td>
                                    <td>{{ $result->insuranceType }}</td>
                                    <td>{{ $result->insuranceName }}</td>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <p style="color:red;" class="my-3">
                        မှတ်ချက် - မြန်မာနိုင်ငံရင်းနှီးမြှုပ်နှံမှု ဥပဒေ ပုဒ်မ၇၃ ၊ နည်းဥပ‌ဒေ ၂၁၂ အရ ရင်းနှီးမြှုပ်နှံမှု
                        ပြုလုပ်သည့် ကုမ္ပဏီအနေဖြင့် ၎င်းတို့၏ လုပ်ငန်သဘာဝပေါ်မူတည်၍
                        သက်ဆိုင်သည့်အာမခံအမျိုးအစားကိုအာမခံထားရှိရန်လိုအပ်သည်။
                    </p>
                </div>

                <div class="row mt-3 border">
                    <p style="font-size:18px;">ရင်းနှီးမြှုပ်နှံမှုပြုလုပ်သည့် ကုမ္ပဏီ၏ဝန်ထမ်းအရေအတွက်ကို ဖြည့်စွက်ပါ</p>
                    <p style="font-size:15px;">ယခုလက်ရှိခန့်ထားသည့်ပြည်တွင်းလူအ‌ရေအတွက်ကိုထည့်သွင်းပေးပါ၊</p>
                    <div>
                        <table class="table table-bordered mt-1" style="border-color: black;text-align:center;">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>ရာထူး</th>
                                    <th>ခန့်ထားသည့်အရေအတွက်</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php$i = 1;
                                                                $total = 0; @endphp ?>
                                @foreach ($quarterlyReport->quarterly_localEmployee as $result)
                                    <tr>
                                        <td>{{ $i++ }}</td>
                                        <td>{{ $result->position->PositionName }}</td>
                                        <td>{{ $result->appointedQty }}</td>
                                    </tr>
                                    @php $total +=$result->appointedQty @endphp
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div>
                        <table class="table table-bordered" style="border-color: black;text-align:center;">
                            <thead>
                                <tr>
                                    <th></th>
                                    <th colspan="2"> MIC မှခွင့်ပြုချက် </th>
                                    <th colspan="2">အစီရင်ခံစာတင်ပြချိန် </th>
                                </tr>
                            </thead>
                            <thead>
                                <tr>
                                    <th></th>
                                    <th>Local</th>
                                    <th>Expatriate</th>
                                    <th>Local</th>
                                    <th>Expatriate</th>
                                </tr>
                            </thead>
                            <tbody>
                                <td>Employees</td>
                                <td>{{ $quarterlyReport->mic_approve_local_emp }}</td>
                                <td>{{ $quarterlyReport->mic_approve_foreign_emp }}</td>
                                <td>{{ $total }}</td>
                                <td>{{ $quarterlyReport->appointed_emp }}</td>
                            </tbody>
                        </table>
                    </div>
                    <p style="color: red;"> မှတ်ချက် - ကနဦးအဆိုပြုချက်တွင် ဖော်ပြထားသည့် ဝန်ထမ်းအရေအတွက်
                        နှင့်လက်ရှိခန့်ထားသည့်ဝန်ထမ်းအရေအတွက်တို့ကိုဖော်ပြရပါမည်။</span> <span class="eng">Note: the
                            answer should include the employees as per the initial proposal, and
                            also
                            the current employment.</span> </p>
                </div>

                <div class="row mt-3 border">
                    <p style="font-size:18px;">The amount of capital and non-capital contribution</p>
                    <div>
                        <table class="table table-bordered" style="text-align: center;border-color:black;">
                            <thead>
                                <tr>
                                    <th></th>
                                    <th style="width: 272px">MIC မှခွင့်ပြုချက် </th>
                                    <th> နောက်ဆုံးသုံးလပတ် အစီရင်ခံစာတင်သွင်းသည့်အချိန်အထိ</th>
                                    <th style="width: 272px"> ဤသုံးလပတ် အစီရင်ခံစာတင်သွင်းသည့်အချိန်အတွင်း </th>
                                    <th> စုစုပေါင်းတန်ဖိုး </th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td> ငွေ‌ကြေးထည့်ဝင်မှု </td>
                                    <td>
                                        <div class="row">
                                            <div class="col-8"> <input type="text" id=""
                                                    class="form-control" name="capitalMicApproved"
                                                    value="{{ $quarterlyReport->capital_MIC_approved }}" disabled></div>
                                            <div class="col-4">
                                                <select disabled class="form-control currency">
                                                    <option value=""></option>
                                                    <option value="USD">USD</option>
                                                    <option value="MMK">MMK</option>
                                                </select>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="row">
                                            <div class="col-6"> <input type="text" id=""
                                                    class="form-control" name="capitalLastQuarter"
                                                    value="{{ $quarterlyReport->capital_last_quarter }}" disabled></div>
                                            <div class="col-6">
                                                <select disabled name="" id=""
                                                    class="form-control currency">
                                                    <option value=""></option>
                                                    <option value="USD">USD</option>
                                                    <option value="MMK">MMK</option>
                                                </select>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="row">
                                            <div class="col-8"> <input type="text" id="capital"
                                                    class="form-control" name="capital"
                                                    value="{{ $quarterlyReport->capital_quarter }}" disabled></div>
                                            <div class="col-4">
                                                <select disabled class="form-control currency">
                                                    <option value=""></option>
                                                    <option value="USD">USD</option>
                                                    <option value="MMK">MMK</option>
                                                </select>
                                            </div>
                                        </div>
                                    </td>
                                    <td>{{ $quarterlyReport->capital_last_quarter + $quarterlyReport->capital_quarter }}
                                    </td>
                                </tr>
                                <tr>
                                    <td>ငွေ‌ကြေး မဟုတ်သည့်ထည့်ဝင်မှု</td>
                                    <td>
                                        <div class="row">
                                            <div class="col-8"> <input type="text" id=""
                                                    class="form-control" name="nonCapitalMicApproved"
                                                    value="{{ $quarterlyReport->nonCapital_MIC_approved }}" disabled>
                                            </div>
                                            <div class="col-4">
                                                <select disabled name="" id=""
                                                    class="form-control currency">
                                                    <option value=""></option>
                                                    <option value="USD">USD</option>
                                                    <option value="MMK">MMK</option>
                                                </select>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="row">
                                            <div class="col-6"> <input type="text" id=""
                                                    class="form-control" name="nonCapitalLastQuarter"
                                                    value="{{ $quarterlyReport->nonCapital_last_quarter }}" disabled>
                                            </div>
                                            <div class="col-6">
                                                <select disabled name="" id=""
                                                    class="form-control currency">
                                                    <option value=""></option>
                                                    <option value="USD">USD</option>
                                                    <option value="MMK">MMK</option>
                                                </select>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="row">
                                            <div class="col-8"> <input type="text" id="nonCapital"
                                                    class="form-control" name="nonCapital"
                                                    value="{{ $quarterlyReport->nonCapital_quarter }}" disabled></div>
                                            <div class="col-4">
                                                <select disabled name="" id=""
                                                    class="form-control currency">
                                                    <option value=""></option>
                                                    <option value="USD">USD</option>
                                                    <option value="MMK">MMK</option>
                                                </select>
                                            </div>
                                        </div>
                                    </td>
                                    <td> {{ $quarterlyReport->nonCapital_last_quarter + $quarterlyReport->nonCapital_quarter }}
                                    </td>
                                </tr>
                            </tbody>
                        </table>

                    </div>
                    <div class="row">
                        @foreach ($quarterlyReport->quarterly_attachments as $result)
                            @for ($i = 13; $i <= 16; $i++)
                                @if ($result->attach_description_id == $i)
                                    <div class="col-md-4">
                                        <label for="">{{ $result->description->nameMM }}</label>
                                    </div>
                                    <div class="col-md-2">
                                        <a href="{{ URL::to($result->path) }}" class="btn btn-info btn-info">View</a>
                                    </div>
                                @endif
                            @endfor
                        @endforeach
                    </div>
                    <p style="color: red;" class="mt-2"> ငွေ‌ကြေးထည့်ဝင်မှုဆိုသည်မှာ ရင်းနှီးမြှုပ်နှံမှုစီမံကိန်းသို့
                        ထည့်ဝင်ထားသည့် ငွေသားပမာဏ ကိုဆိုလိုပြီး ငွေသားကို ချေးငွေ သို့မဟုတ် အခြားငွေကြေးများဖြင့်
                        ထည့်ဝင်နိုင်သည်။ငွေ‌ကြေးမဟုတ်သည့် ကတိကဝတ် ဆိုသည်မှာရင်းနှီးမြုပ်နှံမှု စီမံကိန်းတွင်
                        ငွေသားမဟုတ်သောထည့်ဝင်မှုများအားလုံးကိုဆိုလိုသည်။မြန်မာနိုင်ငံသားပိုင်ဆိုင်သည့် ကုမ္ပဏီဖြစ်ပါက
                        မြန်မာကျပ်ငွေဖြင့် ဖော်ပြ၍ နိုင်ငံခြားသားပိုင်နှင့် ဖက်ဆက်လုပ်ငန်းဖြစ်ပါက
                        အမေရိကန်ဒေါ်လာဖြင့်ဖော်ပြရမည်။
                        {{-- <span class="eng">Note: Capital Contribution refers to cash contributions to the investment
                    project,
                    whether the cash has been provided through loans or other capital. Non-Capital Commitment refers to
                    all
                    non-cash contributions to the investment project. Wholly-owned Myanmar companies should use MMK.
                    Foreign-owned and JV companies should use USO.</span>  </p> --}}
                </div>

                <div class="row mt-3 border">
                    <p style="font-size: 18px;"> ချေးငွေ </p>
                    <div>
                        <table class="table table-bordered" style="text-align: center;border-color:black;">
                            <thead>
                                <tr>
                                    <th></th>
                                    <th> MIC မှအတည်ပြုထားသည့်ပမာဏ</th>
                                    <th style="width: 200px;"> နောက်ဆုံးသုံးလပတ် အစီရင်ခံစာတင်သွင်းသည့်အချိန်အထိ</th>
                                    <th> ဤသုံးလပတ် အစီရင်ခံစာတင်သွင်းသည့်အချိန်အတွင်း</th>
                                    <th> စုစုပေါင်းတန်ဖိုး </th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>စုစုပေါင်းပြည်တွင်းမှချေးငွေ</td>
                                    <td>
                                        <div class="row">
                                            <div class="col-8"> <input type="text" id=""
                                                    class="form-control" name="loanLocalMICApprove"
                                                    value="{{ $quarterlyReport->local_loan_MIC_approved }}" disabled>
                                            </div>
                                            <div class="col-4">
                                                <select disabled name="" id=""
                                                    class="form-control currency">
                                                    <option value=""></option>
                                                    <option value="USD">USD</option>
                                                    <option value="MMK">MMK</option>
                                                </select>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="row">
                                            <div class="col-6"> <input type="text" class="form-control"
                                                    name="lastQuarterLoanLocal"
                                                    value="{{ $quarterlyReport->local_loan_last_quarter }}" disabled>
                                            </div>
                                            <div class="col-6">
                                                <select disabled name="" id=""
                                                    class="form-control currency">
                                                    <option value=""></option>
                                                    <option value="USD">USD</option>
                                                    <option value="MMK">MMK</option>
                                                </select>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="row">
                                            <div class="col-8"> <input type="text" id="loanLocal"
                                                    class="form-control" name="loanLocal"
                                                    value="{{ $quarterlyReport->local_loan_quarter }}" disabled></div>
                                            <div class="col-4">
                                                <select disabled name="" id=""
                                                    class="form-control currency">
                                                    <option value=""></option>
                                                    <option value="USD">USD</option>
                                                    <option value="MMK">MMK</option>
                                                </select>
                                            </div>
                                        </div>
                                    </td>
                                    <td> {{ $quarterlyReport->local_loan_last_quarter + $quarterlyReport->local_loan_quarter }}
                                    </td>
                                </tr>
                                <tr>
                                    <td>စုစုပေါင်းနိုင်ငံခြားမှချေးငွေ</td>
                                    <td>
                                        <div class="row">
                                            <div class="col-8"> <input type="text" id=""
                                                    class="form-control" name="loanForeignMICApproved"
                                                    value="{{ $quarterlyReport->foreign_loan_MIC_approved }}" disabled>
                                            </div>
                                            <div class="col-4">
                                                <select disabled name="" id=""
                                                    class="form-control currency">
                                                    <option value=""></option>
                                                    <option value="USD">USD</option>
                                                    <option value="MMK">MMK</option>
                                                </select>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="row">
                                            <div class="col-6"> <input type="text" class="form-control"
                                                    name="lastQuarterForeignLocal"
                                                    value="{{ $quarterlyReport->foreign_loan_last_quarter }}" disabled>
                                            </div>
                                            <div class="col-6">
                                                <select disabled name="" id=""
                                                    class="form-control currency">
                                                    <option value=""></option>
                                                    <option value="USD">USD</option>
                                                    <option value="MMK">MMK</option>
                                                </select>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="row">
                                            <div class="col-8"> <input type="text" id="loanForegin"
                                                    class="form-control" name="loanForegin"
                                                    value="{{ $quarterlyReport->foreign_loan_quarter }}" disabled></div>
                                            <div class="col-4">
                                                <select disabled name="" id=""
                                                    class="form-control currency">
                                                    <option value=""></option>
                                                    <option value="USD">USD</option>
                                                    <option value="MMK">MMK</option>
                                                </select>
                                            </div>
                                        </div>
                                    </td>
                                    <td> {{ $quarterlyReport->foreign_loan_last_quarter + $quarterlyReport->foreign_loan_quarter }}
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="row">
                        @foreach ($quarterlyReport->quarterly_attachments as $result)
                            @for ($i = 17; $i <= 20; $i++)
                                @if ($result->attach_description_id == $i)
                                    <div class="col-md-4">
                                        <label for="">{{ $result->description->nameMM }}</label>
                                    </div>
                                    <div class="col-md-2">
                                        <a href="{{ URL::to($result->path) }}" class="btn btn-info btn-info">View</a>
                                    </div>
                                @endif
                            @endfor
                        @endforeach
                    </div>
                    <p style="color: red;" class="mt-2">
                        မှတ်ချက်- မြန်မာနိုင်ငံသားပိုင်ဆိုင်သည့် ကုမ္ပဏီဖြစ်ပါက မြန်မာကျပ်ငွေဖြင့် ဖော်ပြ၍
                        နိုင်ငံခြားသားပိုင်နှင့် ဖက်ဆက်လုပ်ငန်းဖြစ်ပါက အမေရိကန်ဒေါ်လာဖြင့်ဖော်ပြရမည်။ </p>
                </div>
                <div class="row mt-3 border">
                    <p style="font-size: 18px;">ထုတ်လုပ်သည့်ပစ္စည်းများ</p>
                    <div class="col-md-12">
                        <table class="table table-bordered mt-1" style="text-align: center;border-color:black;">
                            <thead>
                                <tr>
                                    <th>စဉ် </th>
                                    <th>ပစ္စည်းအမည် </th>
                                    <th>အမှတ်တံဆိပ် </th>
                                    <th>အရေအတွက်</th>
                                    <th>တစ်ခုခြင်းတန်ဖိုး</th>
                                    <th>စုစုပေါင်းတန်ဖိုး</th>
                                    <th>မားကတ်အမျိုးအစား</th>
                                    <th>တင်ပို့သည့်နိုင်ငံ</th>
                                </tr>
                            </thead>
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
                        </table>
                    </div>
                </div>

                <div class="row mt-3 border">
                    <div class="col-md-6 mt-3">
                        <label for="">သုံးလပတ်အတွင်း ကုမ္ပဏီမ၏ စုစုပေါင်းရောင်းရငွေ </label>
                        <div class="row mt-3">
                            <div class="col-8"> <input type="text" name="totalRevenue" id=""
                                    class="form-control" value="{{ $quarterlyReport->total_revenue_quarter }}" disabled>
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
                        <label for="">ဤသုံးလပတ်အတွင်း ပို့ကုန်စုစုပေါင်းတန်ဖိုး</label>
                        <div class="row mt-3">
                            <div class="col-8"> <input type="text" name="totalExportQuarter" id=""
                                    class="form-control" value="{{ $quarterlyReport->total_value_export_quarter }}"
                                    disabled></div>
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
                        <label for="">ဤသုံးလပတ်အတွင်း သွင်းကုန်စုစုပေါင်းတန်ဖိုး</label>
                        <div class="row mt-3">
                            <div class="col-8"> <input type="text" name="totalImportQuarter" id=""
                                    class="form-control" value="{{ $quarterlyReport->total_value_import_quarter }}"
                                    disabled></div>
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
                        <label for="">ဤသုံးလပတ်အတွင်း ကုန်ကြမ်းပစ္စည်းများတင်သွင်းမှုတန်ဖိုး</label>
                        <div class="row mt-3">
                            <div class="col-8"> <input type="text" name="rawImportQuarter" id=""
                                    class="form-control" value="{{ $quarterlyReport->value_raw_import_quarter }}"
                                    disabled></div>
                            <div class="col-3">
                                <select disabled name="" id="" class="form-control currency" disabled>
                                    <option value=""></option>
                                    <option value="USD">USD</option>
                                    <option value="MMK">MMK</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <p style="color:red;" class="mt-3">မှတ်ချက်- မြန်မာနိုင်ငံသားပိုင်ဆိုင်သည့် ကုမ္ပဏီဖြစ်ပါက
                        မြန်မာကျပ်ငွေဖြင့် ဖော်ပြ၍ နိုင်ငံခြားသားပိုင်နှင့် ဖက်ဆက်လုပ်ငန်းဖြစ်ပါက
                        အမေရိကန်ဒေါ်လာဖြင့်ဖော်ပြရမည်။ </p>
                </div>
                <div class="mt-3 d-flex justify-content-end">
                    <a href="{{ url()->previous() }}" class="btn btn-outline-danger"> Back </a>
                </div>
        </div>
        </form>

    </div>
    </div>

    <!-- <div style="height: 100px;">

        </div> -->
@endsection

@section('scriptsAdmin')
    <script>
        $(document).ready(function() {
            if ($('.comFormOfInvest').val() == "မြန်မာနိုင်ငံသားရင်းနှီးမြှုပ်နှံမှု") {
                $(".currency").val("MMK").change();
            } else {
                $(".currency").val("USD").change();
            }
        });
    </script>
@endsection
