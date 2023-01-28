@extends('layouts.customLayout')


@section('navbar')
    <x-navbar />
@endsection


@section('content')
    <style>
        #oldDiv {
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

        table {
            width: 100%;
            border-collapse: collapse;
        }

        /* Zebra striping */
        tr:nth-of-type(odd) {
            background: #f4f6f9;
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

    <div class="container">
        <div>
            <p class="mt-5 "><span class="mm">သို့</span><span class="eng">To </span> <strong> <br /><br /> &nbsp;
                    &nbsp; &nbsp; &nbsp;<span class="mm "> ဥက္ကဋ္ဌ</span> <span class="eng">Chairman </span> <br />
                    &nbsp; &nbsp; &nbsp; &nbsp;<span class="eng"> Myanmar Investment Commission</span><span
                        class="mm ">မြန်မာနိုင်ငံရင်းနှီးမြှုပ်နှံကော်မရှင်</span> </strong></p>
            <p class="mt-5 "><span class="eng mr-5">Subject:</span><span class="mm mr-5">အကြောင်းအရာ။</span>
                <span class="eng"><b>Locations of the investment project</b></span>
                <span class="mm"><b>ရင်းနှီးမြှုပ်နှံသည့် တည်နေရာ အရပ်ဒေသ ပြင်ဆင်၊ ပြောင်းလဲဆောင်ရွက်ခြင်း</b></span>
            </p>
            <p class="mt-3 fst-italic eng">We hereby request for a letter of approval by the Myanmar Investment Commission
                (MIC) to import items with invoice under a tax granted by MIC.</p>
            <p class="mt-3 fst-italic mm">ရင်းနှီးမြှုပ်နှံသည့် အရပ်ဒေသ ပြင်ဆင်၊ပြောင်းလဲဆောင်ရွက်ခွင့်ပြုပါရန် တင်ပြခြင်း
            </p>
        </div>

        @if (session()->has('error'))
            <div class="alert alert-danger ms-5 me-5">
                {{ session()->get('error') }}
            </div>
        @endif


        <form action="{{ route('submitChangeLocationofInv') }}" method="post" enctype="multipart/form-data">
            @csrf
            <div class="row my-5 bg-light">
                <div class="col-6 p-4 pb-3">
                    <p class="text-danger">ပြင်ဆင်လိုသည့် မြေကွက်အား ရွေးချယ်တင်ပြပါ။</p>
                    <label>Land</label>
                    <select class="form-control" name="land_id" id="landtype">
                        <option value="">Select</option>
                        @foreach ($lands as $val)
                            <option value="{{ $val->id }}">{{ $val->Address }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <button type="submit" class="btn btn-primary d-none" style="margin-left: 1050px; border-radius: 0;"
                id="applyBtn"> Apply </button>

            <div id="oldDiv" class="d-none">
                {{-- old data --}}
                <div class="row">
                    <div class="col-4">
                        <fieldset class="form-group">
                            <label><span class="mm">မြေငှားသက်တမ်း(စတင်)
                                </span><span class="eng">Validity of Land Grant Start Date </span></label>
                            <input type="date" class="form-control mt-2" id="landRentFrom" disabled>
                        </fieldset>
                    </div>
                    <div class="col-4">
                        <fieldset class="form-group">
                            <label><span class="mm">မြေငှားသက်တမ်း(ကုန်ဆုံး)
                                </span><span class="eng">Validity of Land Grant End Date</span></label>
                            <input type="date" class="form-control mt-2" id="landRentTo" disabled>
                        </fieldset>
                    </div>
                    <div class="col-4">
                        <fieldset class="form-group">
                            <label><span class="mm">ပိုင်ရှင်အမျိုးအစား
                                </span><span class="eng">Owner of Land</span></label>
                            <select class="form-control landOwnerType mt-2" id="landOwnerType" disabled>
                                <option value="Individual">Individual</option>
                                <option value="Company">Company</option>
                                <option value="Government">Govermment</option>
                            </select>
                        </fieldset>
                    </div>
                </div>
                <div class="row mt-3 landIndividaul" id="LandInd">
                    <div class="col-6 ">
                        <fieldset class="form-group">
                            <label><span class="mm">အမည်အပြည့်အစုံ
                                </span><span class="eng">Full Name</span></label>
                            <input type="text" class="form-control mt-2" id="landIndName" disabled>
                        </fieldset>
                    </div>
                    <div class="col-6">
                        <fieldset class="form-group">
                            <label><span class="mm">နိုင်ငံသားစိစစ်ရေးကတ် အမှတ်
                                </span><span class="eng">National Registration Card No</span></label>
                            <input type="text" class="form-control mt-2" id="landIndNRC" disabled>
                        </fieldset>
                    </div>
                    <div class="col-6 mt-2">
                        <fieldset class="form-group">
                            <label><span class="mm">ဖုန်းနံပါတ်
                                </span><span class="eng">Phone Number</span></label>
                            <input type="text" class="form-control mt-2" id="landIndPhone" disabled>
                        </fieldset>
                    </div>
                    <div class="col-6 mt-2">
                        <fieldset class="form-group">
                            <label><span class="mm">အီးမေးလ်လိပ်စာ
                                </span><span class="eng">Email</span></label>
                            <input type="email" class="form-control mt-2" id="landIndEmail" disabled>
                        </fieldset>
                    </div>
                </div>
                <div class="row landCompany mt-3">
                    <div class="col-6 ">
                        <fieldset class="form-group">
                            <label><span class="mm">ကုမ္ပဏီအမည်
                                </span><span class="eng">Company Name</span></label>
                            <input type="text" class="form-control mt-2" id="landComName" disabled>
                        </fieldset>
                    </div>
                    <div class="col-6">
                        <fieldset class="form-group">
                            <label><span class="mm">ကုမ္ပဏီမှတ်ပုံတင်အမှတ်
                                </span><span class="eng">Company Registration No</span></label>
                            <input type="text" class="form-control mt-2" id="landComReg" disabled>
                        </fieldset>
                    </div>
                </div>
                <div class="row landGov mt-3">
                    <div class="col-12">
                        <fieldset class="form-group">
                            <label><span class="mm">အစိုးရဌာနအမည်
                                </span><span class="eng">Government Name</span></label>
                            <input type="text" class="form-control mt-2" id="landGovName" disabled>
                        </fieldset>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12 mt-3">
                        <fieldset class="form-group">
                            <label><span class="mm">နေရပ်လိပ်စာအသေးစိတ် </span><span class="eng"> Detail
                                    Address</span></label>
                            <br />
                            <textarea class="form-control mt-2" id="landIndAddress" disabled></textarea>
                        </fieldset>
                    </div>
                </div>
                <div class="row mt-3">
                    <h5><span class="mm">တည်နေရာ</span><span class="eng">Location</span></h5>
                    <div class="col-3">
                        <fieldset class="form-group">
                            <label><span class="mm">ပြည်နယ်/ တိုင်းဒေသကြီး</span><span
                                    class="eng">Region/State</span></label>
                            <select class="form-control mt-2" data-val="2" id="region" disabled>
                                <option value="">Select</option>
                                @foreach ($region as $result)
                                    <option value="{{ $result->id }}">{{ $result->RegionName }}</option>
                                @endforeach
                            </select>
                        </fieldset>
                    </div>
                    <div class="col-3">
                        <fieldset class="form-group">
                            <label><span class="mm">ခရိုင် </span><span class="eng">District </span></label>
                            <select disabled class="form-control mt-2" disabled id="district">
                                <option value="">Select</option>
                                @foreach ($district as $result)
                                    <option value="{{ $result->id }}">{{ $result->DistrictName }}</option>
                                @endforeach
                            </select>
                        </fieldset>
                    </div>
                    <div class="col-3">
                        <fieldset class="form-group">
                            <label><span class="mm">မြို့နယ်</span><span class="eng">Township</span></label>
                            <select disabled class="form-control mt-2" id="township">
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
                            <input type="text" class="form-control mt-2" value="" disabled id="landWard">
                        </fieldset>
                    </div>
                    <div class="col-12 mt-3">
                        <fieldset class="form-group">
                            <label><span class="mm">လိပ်စာအသေးစိပ်</span><span class="eng"> Address in Detail
                                </span></label> <b class="text-danger">*</b>
                            <br />
                            <textarea class="form-control" id="landAddress" disabled></textarea>
                        </fieldset>
                    </div>
                </div>
                <div class="row mt-2">
                    <h5><span class="mm"> မြေဧရိယာ</span><span class="eng">Land Area</span></h5>
                    <div class="col-6">
                        <fieldset class="form-group">
                            <label><span class="mm">ဧရိယာအကျယ်အဝန်း(ဧကနှင့်သာဖော်ပြရန်)</span><span class="eng">
                                    Land Area(In Acres) </span></label> <b class="text-danger">*</b>
                            <input type="text" class="form-control mt-2" id="landArea" disabled>
                        </fieldset>
                    </div>
                    <div class="col-6">
                        <fieldset class="form-group">
                            <label><span class="mm">မြေအမျိုးအစား</span><span class="eng"> Area of Land
                                </span></label> <b class="text-danger">*</b>
                            <select class="form-control mt-2" disabled id="landType">
                                <option value="">Select</option>
                                @foreach ($landType as $result)
                                    <option value="{{ $result->id }}">{{ $result->name }}</option>
                                @endforeach
                            </select>
                        </fieldset>
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col-6">
                        <fieldset class="form-group">
                            <label><span class="mm">မြေငှားရမ်းခနှုန်းထား (တစ်နှစ်စာ)</span><span class="eng">
                                    Land/Building Lease Rate (Per Year)</span></label> <b class="text-danger">*</b>
                            <input type="number" class="form-control mt-2" disabled id="landLeasePriceYear">
                        </fieldset>
                    </div>
                    <div class="col-6">
                        <fieldset class="form-group">
                            <label><span class="mm">မြေငှားရမ်းခနှုန်းထား (တစ်လစာ)</span><span class="eng">
                                    Land/Building Lease Rate (Per Month) </span></label> <b class="text-danger">*</b>
                            <input type="number" class="form-control mt-2" disabled id="landLeasePriceMonth">
                        </fieldset>
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col-12">
                        <fieldset class="form-group">
                            <label><span class="mm">ငှားရမ်းမည့် ပစ္စည်း</span><span class="eng"> Rent Types
                                </span></label> <b class="text-danger">*</b>
                            <input type="text" class="form-control mt-2" id="rentTypes" disabled>
                        </fieldset>
                    </div>
                </div>
                <div class="form-check mt-5">
                    <input class="form-check-input" type="radio" name="changeType" id="allchange" value="all">
                    <label class="form-check-label" for="allchange">
                        ရင်းနှီးမြှုပ်နှံသည့် တည်နေရာအား ပြင်ဆင်၊ ပြောင်းလဲဆောင်ရွက်မည်လား
                    </label>
                </div>
                <div class="form-check mt-2">
                    <input class="form-check-input" type="radio" name="changeType" id="acrechange" value="acre">
                    <label class="form-check-label" for="acrechange">
                        ရင်းနှီးမြှုပ်နှံသည့် တည်နေရာအား တိုးချဲ့မည်လား
                    </label>
                </div>
            </div>
            <div id="amendDiv" class="d-none mt-4">
                {{-- amend data --}}
                <div id="landInfoDiv">
                    <div class="row">
                        <div class="col-4">
                            <fieldset class="form-group">
                                <label><span class="mm">မြေငှားသက်တမ်း(စတင်)
                                    </span><span class="eng">Validity of Land Grant Start Date </span></label>
                                <input type="date" class="form-control mt-2" name="landRentFrom">
                            </fieldset>
                        </div>
                        <div class="col-4">
                            <fieldset class="form-group">
                                <label><span class="mm">မြေငှားသက်တမ်း(ကုန်ဆုံး)
                                    </span><span class="eng">Validity of Land Grant End Date</span></label>
                                <input type="date" class="form-control mt-2" name="landRentTo">
                            </fieldset>
                        </div>
                        <div class="col-4">
                            <fieldset class="form-group">
                                <label><span class="mm">ပိုင်ရှင်အမျိုးအစား
                                    </span><span class="eng">Owner of Land</span></label>
                                <select class="form-control mt-2 landOwnerTypeNew" name="landOwnerType">
                                    <option value="">Select</option>
                                    <option value="Individual">Individual</option>
                                    <option value="Company">Company</option>
                                    <option value="Government">Govermment</option>
                                </select>
                            </fieldset>
                        </div>
                    </div>
                    <div class="row mt-3 landIndividaul" id="LandInd">
                        <div class="col-6 ">
                            <fieldset class="form-group">
                                <label><span class="mm">အမည်အပြည့်အစုံ
                                    </span><span class="eng">Full Name</span></label>
                                <input type="text" class="form-control mt-2" name="landIndName">
                            </fieldset>
                        </div>
                        <div class="col-6">
                            <fieldset class="form-group">
                                <label><span class="mm">နိုင်ငံသားစိစစ်ရေးကတ် အမှတ်
                                    </span><span class="eng">National Registration Card No</span></label>
                                <input type="text" class="form-control mt-2" name="landIndNRC">
                            </fieldset>
                        </div>
                        <div class="col-6 mt-2">
                            <fieldset class="form-group">
                                <label><span class="mm">ဖုန်းနံပါတ်
                                    </span><span class="eng">Phone Number</span></label>
                                <input type="text" class="form-control mt-2" name="landIndPhone">
                            </fieldset>
                        </div>
                        <div class="col-6 mt-2">
                            <fieldset class="form-group">
                                <label><span class="mm">အီးမေးလ်လိပ်စာ
                                    </span><span class="eng">Email</span></label>
                                <input type="email" class="form-control mt-2" name="landIndEmail">
                            </fieldset>
                        </div>
                    </div>
                    <div class="row landCompany mt-3">
                        <div class="col-6 ">
                            <fieldset class="form-group">
                                <label><span class="mm">ကုမ္ပဏီအမည်
                                    </span><span class="eng">Company Name</span></label>
                                <input type="text" class="form-control mt-2" name="landComName">
                            </fieldset>
                        </div>
                        <div class="col-6">
                            <fieldset class="form-group">
                                <label><span class="mm">ကုမ္ပဏီမှတ်ပုံတင်အမှတ်
                                    </span><span class="eng">Company Registration No</span></label>
                                <input type="text" class="form-control mt-2" name="landComReg">
                            </fieldset>
                        </div>
                    </div>
                    <div class="row landGov mt-3">
                        <div class="col-12">
                            <fieldset class="form-group">
                                <label><span class="mm">အစိုးရဌာနအမည်
                                    </span><span class="eng">Government Name</span></label>
                                <input type="text" class="form-control mt-2" name="landGovName">
                            </fieldset>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12 mt-3">
                            <fieldset class="form-group">
                                <label><span class="mm">နေရပ်လိပ်စာအသေးစိတ် </span><span class="eng"> Detail
                                        Address</span></label>
                                <br />
                                <textarea class="form-control mt-2" name="landAddressDetail"></textarea>
                            </fieldset>
                        </div>
                    </div>
                </div>
                <div class="my-3 d-none" id="increasedLoan">
                    <input type="checkbox" name="isIncreasedInv" id="isIncreased">
                    <label for="isIncreased">လုပ်ငန်းတည်နေရာ တိုးချဲ့ခြင်းကြောင့် မတည်ငွေရင်း ပမာဏတိုးမြှင့်ခြင်း ရှိ/မရှိ
                    </label>
                    <p id="increasedLoanAlert" class="d-none text-danger ms-3 mt-3">လုပ်ငန်းတည်နေရာ တိုးချဲ့ခြင်းကြောင့်
                        မတည်ငွေရင်း ပမာဏတိုးမြှင့်ခြင်းရှိပါက မတည်တိုးလျှောက်ထားလွှာတွင် ထပ်မံလျှောက်ထားရမည်ဖြစ်ပါသည်။</p>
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
                            <label><span class="mm">ခရိုင် </span><span class="eng">District </span></label>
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
                            <label><span class="mm">မြို့နယ်</span><span class="eng">Township</span></label>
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
                            <input type="text" class="form-control mt-2" name="landWard">
                        </fieldset>
                    </div>
                    <div class="col-12 mt-3">
                        <fieldset class="form-group">
                            <label><span class="mm">လိပ်စာအသေးစိပ်</span><span class="eng"> Address in Detail
                                </span></label> <b class="text-danger">*</b>
                            <br />
                            <textarea class="form-control" name="landAddress"></textarea>
                        </fieldset>
                    </div>
                </div>
                <div class="row mt-2">
                    <div class="col-6">
                        <fieldset class="form-group">
                            <label><span class="mm">ဧရိယာအကျယ်အဝန်း(ဧကနှင့်သာဖော်ပြရန်)</span><span class="eng">
                                    Land Area(In Acres) </span></label> <b class="text-danger">*</b>
                            <input type="text" class="form-control mt-2" name="landArea">
                        </fieldset>
                    </div>
                    <div class="col-6">
                        <fieldset class="form-group">
                            <label><span class="mm">မြေအမျိုးအစား</span><span class="eng"> Area of Land
                                </span></label> <b class="text-danger">*</b>
                            <select name="landType" class="form-control mt-2">
                                <option value="">Select</option>
                                @foreach ($landType as $result)
                                    <option value="{{ $result->id }}">{{ $result->name }}</option>
                                @endforeach
                            </select>
                        </fieldset>
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col-6">
                        <fieldset class="form-group">
                            <label><span class="mm">မြေငှားရမ်းခနှုန်းထား (တစ်နှစ်စာ)</span><span class="eng">
                                    Land/Building Lease Rate (Per Year)</span></label> <b class="text-danger">*</b>
                            <input type="number" class="form-control mt-2" name="landLeasePriceYear">
                        </fieldset>
                    </div>
                    <div class="col-6">
                        <fieldset class="form-group">
                            <label><span class="mm">မြေငှားရမ်းခနှုန်းထား (တစ်လစာ)</span><span class="eng">
                                    Land/Building Lease Rate (Per Month) </span></label> <b class="text-danger">*</b>
                            <input type="number" class="form-control mt-2" name="landLeasePriceMonth">
                        </fieldset>
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col-12">
                        <fieldset class="form-group">
                            <label><span class="mm">ငှားရမ်းမည့် ပစ္စည်း</span><span class="eng"> Rent Types
                                </span></label> <b class="text-danger">*</b>
                            <input type="text" class="form-control mt-2" name="rentTypes">
                        </fieldset>
                    </div>
                </div>
                <div class="my-4">
                    <span class="mm">အဆောက်အဦးအချက်အလက်</span><span class="eng"> Building Information</span>
                    <br>
                    <button type="button" class="btn btn-sm btn-success my-1" data-bs-toggle="modal"
                        data-bs-target="#building_info" id="buildingNewBtn"><i class="fa fa-plus-circle"></i>
                        New</button>
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th class="sorting" tabindex="0" aria-controls="DirectorTbl" rowspan="1"
                                    colspan="1" style="width: 133px;">
                                    <span class="mm">အရေအတွက်</span> <span class="eng">Quantity</span>
                                </th>
                                <th class="sorting" tabindex="0" aria-controls="DirectorTbl" rowspan="1"
                                    colspan="1" style="width: 134px;">
                                    <span class="mm">ပေ</span> <span class="eng">Feet</span>
                                </th>
                                <th class="sorting" tabindex="0" aria-controls="DirectorTbl" rowspan="1"
                                    colspan="1" style="width: 134px;">
                                    <span class="mm">မီတာ</span> <span class="eng">Meter</span>
                                </th>
                                <th class="sorting" tabindex="0" aria-controls="DirectorTbl" rowspan="1"
                                    colspan="1" style="width: 133px;">
                                    <span class="mm">အလွှာ</span> <span class="eng">Floor</span>
                                </th>
                                <th width="10%" class="sorting sorting_asc" tabindex="0"
                                    aria-controls="DirectorTbl" rowspan="1" colspan="1" aria-sort="ascending"
                                    style="width: 48px;" id="buildingActionCol">
                                    <span class="mm">လုပ်ဆောင်ချက်</span> <span class="eng">Action</span>
                                </th>
                            </tr>
                        </thead>
                        <tbody id="buildingInfo">
                        </tbody>
                    </table>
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
                                class="mm">ပြောင်းလဲသည့်လုပ်ငန်းတည်နေရာ၏ မြေပိုင်ဆိုင်ကြောင်း အထောက်အထား</span></label>
                        <input type="file" class="form-control mt-1" name="evidence">
                    </div>
                </div>
                <div class="row mt-3" id="acreChangeAtt">
                    <div class="row">
                        <div class="col-md-6">
                            <label for=""><span class="eng">Land Contract of Extended Location</span><span
                                    class="mm">တိုးချဲ့လုပ်ငန်းတည်နေရာ၏ မြေငှားစာချုပ် (သို့မဟုတ်)
                                    စာချုပ်မူကြမ်း</span></label>
                            <input type="file" class="form-control mt-1" name="extLandContract">
                        </div>
                        <div class="col-md-6">
                            <label for=""><span class="eng">Evidence of Extended location</span><span
                                    class="mm">တိုးချဲ့လုပ်ငန်းတည်နေရာ၏ မြေပိုင်ဆိုင်ကြောင်း အထောက်အထား</span></label>
                            <input type="file" class="form-control mt-1" name="extEvidence">
                        </div>
                    </div>
                </div>
                <div class="row mt-3 d-none" id="invIncrease">
                    <div class="row">
                        <div class="col-md-6">
                            <label for=""><span class="eng">Investment Increase Detail</span><span
                                    class="mm">မတည်တိုးထားသည့် အထောက်အထား (အသေးစိတ်ဖော်ပြရန်)</span></label>
                            <input type="file" class="form-control mt-1" name="invIncrease">
                        </div>
                    </div>
                </div>
            </div>
        </form>
        <br><br>
    </div>
    {{-- building information --}}
    <div class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" id="building_info" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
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
                            <input type="number" class="form-control buildingInfoQty">
                        </fieldset>
                    </div>
                    <div class="col-6 form-group ">
                        <fieldset class="form-group">
                            <label><span class="mm">အတိုင်းအတာ(ပေ)</span><span
                                    class="eng">အတိုင်းအတာ(ပေ)</span></label>
                            <input type="number" class="form-control buildingInfoFeet">
                        </fieldset>
                    </div>
                    <div class="col-6 form-group mt-3">
                        <fieldset class="form-group">
                            <label><span class="mm">အတိုင်းအတာ(မီတာ)</span><span
                                    class="eng">အတိုင်းအတာ(မီတာ)</span></label>
                            <input type="number" class="form-control buildingInfoMeter">
                        </fieldset>
                    </div>
                    <div class="col-6 form-group mt-3">
                        <fieldset class="form-group">
                            <label><span class="mm">အတိုင်းအတာ(အလွှာ)</span><span
                                    class="eng">အတိုင်းအတာ(အလွှာ)</span></label>
                            <input type="number" class="form-control buildingInfoFloor">
                        </fieldset>
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary saveBuildingBtn">Save Changes</button>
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

        $(document).ready(function() {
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

                        if (res.land['OwnerType'] == 'Individual') {
                            $('#LandInd').show();
                            $('.landGov').hide();
                            $('.landCompany').hide();
                        } else if (res.land['OwnerType'] == 'Company') {
                            $('#LandInd').hide();
                            $('.landGov').hide();
                            $('.landCompany').show();
                        } else if (res.land['OwnerType'] == 'Government') {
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
                    $('#amendDiv').removeClass('d-none');
                    $('#landInfoDiv').removeClass('d-none');
                    $('#attachDiv').removeClass('d-none');
                    $('#allChangeAtt').removeClass('d-none');
                    $('#acreChangeAtt').addClass('d-none');
                    $('#increasedLoan').addClass('d-none');
                    $('#applyBtn').removeClass('d-none');
                } else {
                    $('#amendDiv').removeClass('d-none');
                    $('#landInfoDiv').addClass('d-none');
                    $('#attachDiv').removeClass('d-none');
                    $('#allChangeAtt').addClass('d-none');
                    $('#acreChangeAtt').removeClass('d-none');
                    $('#increasedLoan').removeClass('d-none');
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

            $('.landOwnerTypeNew').change(function(e) {
                e.preventDefault();
                var select = $(this).val();
                if (select == 'Individual') {
                    $('.landCompany').hide();
                    $('.landCompany').find("input").val("");
                    $('.landGov').hide();
                    $('.landGov').find("input").val("");
                    $('.landContact').hide();
                    $('.landContact').find("input").val("");
                    $('.landIndividaul').show();
                } else if (select == 'Company') {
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
    <script src="{{ asset('js/customJSFiles/profile/landRegionDistrictTownship.js') }}"></script>
    <script src="{{ asset('js/customJSFiles/amend/changeLocationInv.js') }}"></script>
    <!-- ----------------------------------------------------------------------------------------------------------------------- -->
@endsection
