@php
    $isCompany = Request::route()->getName() === 'company.amendment.sendback';
    $isInvestor = Request::route()->getName() === 'investor.amendment.sendback';
    $isParent = Request::route()->getName() === 'parentCom.amendment.sendback';
    $isFormofInvest = Request::route()->getName() === 'formofInvest.amendment.sendback';
    $increaseInvPeriod = Request::route()->getName() === 'increaseInvPeriodSendbackShow';
    $changeBusinessShow = Request::route()->getName() === 'changeBusinessSendbackShow';
@endphp

@extends('layouts.customLayout')


@section('navbar')
    <x-navbar />
@endsection


@section('content')
    <!-- ---------------------------------------------------------------------------------------------------------------------------- -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.3/jquery.min.js" integrity="sha512-STof4xm1wgkfm7heWqFJVn58Hm3EtS31XFaagaa8VMReCXAkQnJZ+jEy8PCC/iT18dFy95WcExNHFTqLyp72eQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script type="text/javascript" src="{{ asset('wintouni/tlsDebug.js') }}"></script>
    <script type="text/javascript" src="{{ asset('wintouni/tlsMyanmarConverter.js') }}"></script>
    <script type="text/javascript" src="{{ asset('wintouni/tlsMyanmarConverterData.js') }}"></script>

    <style>
        .tabcontent {
            padding: 6px 12px;
            border: 1px solid #ccc;
        }

        .button1 {
            background-color: blue;
            color: white;
        }

        .button2 {
            background-color: green;
            color: white;
        }

        .button3 {
            background-color: purple;
            color: white;
        }

        .deletebutton {
            width: 100px;
            background-color: red;
            color: white;
            border: none;
            margin-bottom: 5px;
        }
    </style>
    <div class="container" style="margin-top: 100px;">

        <div id="NoteSheet" class="tabcontent mb-5">

            <div class="container mt-3">
                <div class="row">
                    <div class="col-md-10">

                    </div>

                    <div class="col-md-2">
                        <p>
                            <span class="mm">ရက်စွဲ : {{formatDateMM(now())}}</span>
                            <span class="en">Date : {{formatDateEN(now())}}</span>
                        </p>
                    </div>

                    <input type="text" hidden id="date_sourceID"
                        value="{{ \Carbon\Carbon::parse(now())->format('d-m-Y') }}" />
                    {{-- <script>
                        $(document).ready(function() {
                            var dd = document.getElementById("date_sourceID").value;

                            document.getElementById("date1").innerHTML = uniConvert(dd);
                        });
                    </script> --}}
                </div>

                <div class="row mt-3">
                    <div class="col-md-2">
                        <p>
                            <span class="mm">အကြောင်းအရာ ။</span>
                            <span class="en">Content -</span>
                        </p>
                    </div>
                    <div class="col-md-10">
                        <span style="line-height:200%;">
                            <strong>
                                <span class="en">{{ $application_head->profile->CompanyName }}'s amendment of Investor details and Address </span>
                                <span class="mm"><span class="mm">{{ $application_head->profile->CompanyName }} မှ
                                    {{ $application_head->subject }}</span></span>
                                <span class="en">{{ $application_head->profile->CompanyName }}'s amendment of principle organization's name, address and other details</span>
                            </strong>
                        </span>
                    </div>
                </div>

                <br>
                <label class="my-3 text-danger ms-2">
                    <span class="mm">ပြန်လည်ပြင်ဆင်ရမည့် အချက်အလက်များ</span>
                    <span class="en">Information that needs to be amended</span>
                </label>

                @if (count($errors) > 0)
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        @foreach ($errors->all() as $error)
                            <li>
                                <strong>{{ $error }}</strong>
                            </li>
                        @endforeach
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <div class="container formborder">
                    <form action="{{ route('amendment.update', $application_head->id) }} " enctype="multipart/form-data"
                        method="POST">
                        @csrf

                        @if ($isInvestor)
                            <div id="nameBox" class="">
                                <div class="row mt-3">
                                    <div class="col-md-6 {{ $investorAmend->checkInvestorName == null ? 'd-none' : '' }}"
                                        id="investorName">
                                        <label for=""><span class="en"> Investor Name</span><span
                                                class="mm">အမည်</span></label>
                                        <input type="text" class="form-control mt-1" name="newName"
                                            value="{{ $investorAmend->InvestorName }}">
                                    </div>
                                    <div class="col-md-6 {{ $investorAmend->checkNationality == null ? 'd-none' : '' }}"
                                        id="nationality">
                                        <label for=""><span class="en"> Nationality</span><span
                                                class="mm">နိုင်ငံသား </span></label>
                                        <select name="newInvestorNationality" class="form-control ">
                                            <option value="">Select</option>
                                            @foreach ($nationality as $result)
                                                <option value="{{ $result->id }}"
                                                    {{ $result->id == $investorAmend->InvestorNationality_id ? 'selected' : '' }}>
                                                    {{ $result->NationalityName }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                            @if ($investorAmend->InvestorNationality_id != 119)
                                <div class="row  {{ $investorAmend->checkAddress == null ? 'd-none' : '' }}">
                                    <div class="col-12 mt-3">
                                        <fieldset class="form-group">
                                            <label><span class="mm">ပြည်ပလိပ်စာ</span><span class="en">Detail
                                                    Address in Foreign </span></label> <b class="text-danger">*</b>
                                            <br />
                                            <textarea class="form-control" name="newForeignAddress">{{ $investorAmend->ForeignAddress }}</textarea>
                                        </fieldset>
                                    </div>
                                </div>
                                <div id="addressBox" class="{{ $investorAmend->checkAddress == null ? 'd-none' : '' }}">

                                    <div class="row  " id="address">
                                        <div class="col-12 mt-3">
                                            <fieldset class="form-group" id="local">
                                                <label><span class="mm">ပြည်တွင်းလိပ်စာ</span><span class="en">
                                                        Address in Local</span></label> <b class="text-danger">*</b>
                                                <br />
                                                <textarea class="form-control" name="newLocalAddress">{{ $investorAmend->LocalAddress }}</textarea>
                                            </fieldset>
                                        </div>
                                    </div>
                                </div>
                            @else
                                <!-- Address -->
                                <div id="addressBox" class="{{ $investorAmend->checkAddress == null ? 'd-none' : '' }}">
                                    <div class="row  " id="address">
                                        <div class="col-12 mt-3">
                                            <fieldset class="form-group" id="local">
                                                <label><span class="mm">ပြည်တွင်းလိပ်စာ</span><span class="en">
                                                        Address in Local</span></label> <b class="text-danger">*</b>
                                                <br />
                                                <textarea class="form-control" name="newLocalAddress">{{ $investorAmend->LocalAddress }}</textarea>
                                            </fieldset>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        @elseif($isCompany)
                            <div class="row {{ $companyAmend->checkCompanyName == null ? 'd-none' : '' }}">
                                <div class="col-md-6">
                                    <label for=""><span class="en"> Company Name</span><span
                                            class="mm">ကုမ္ပဏီအမည်</span></label>
                                    <input type="text" class="form-control mt-1" name="comName"
                                        value="{{ $companyAmend->CompanyName }}">
                                </div>
                            </div>
                        @elseif($isParent)
                            <div class="row ">
                                <div
                                    class="col-md-4 {{ $parentComAmend->checkParentCompanyName == null ? 'd-none' : '' }}">
                                    <label for=""><span class="en"> Parent Company Name</span><span
                                            class="mm">မိခင်ကုမ္ပဏီအမည်</span></label>
                                    <input type="text" class="form-control mt-1" name="newParentName"
                                        value="{{ $parentComAmend->ParentCompanyName }}">
                                </div>
                                <div
                                    class="col-md-4 {{ $parentComAmend->checkParentCompanyRegNo == null ? 'd-none' : '' }}">
                                    <label for=""><span class="en"> Company Registration No</span><span
                                            class="mm">ကုမ္ပဏီမှတ်ပုံတင်အမှတ်</span></label>
                                    <input type="text" class="form-control mt-1" name="newComReg"
                                        value="{{ $parentComAmend->ParentRegistrationNo }}">
                                </div>
                                <div class="col-md-4 {{ $parentComAmend->checkParentCountry == null ? 'd-none' : '' }}">
                                    <label for=""><span class="en"> Incorporated Country</span><span
                                            class="mm">ဖွဲ့စည်းတည်ထောင်သည့်နိုင်ငံ</span></label>
                                    <select class="form-control" name="newParentCountry">
                                        <option value="">Select</option>
                                        @foreach ($country as $result)
                                            <option value="{{ $result->id }}"
                                                {{ $parentComAmend->parentEstablishCountry == $result->id ? 'selected' : '' }}>
                                                {{ $result->CountryName }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="row mt-3 {{ $parentComAmend->checkParentAddress == null ? 'd-none' : '' }}">
                                <div class="col-md-12">
                                    <label for=""><span class="en"> Parent Company Address</span><span
                                            class="mm">မိခင်ကုမ္ပဏီလိပ်စာ</span></label>
                                    <br />
                                    <textarea class="form-control" name="newParentAddress">{{ $parentComAmend->parentAddress }}</textarea>
                                </div>
                            </div>
                        @elseif($isFormofInvest)
                            <div class="row">
                                <div class="col  {{ $investForm->checkFormOfInvest == null ? 'd-none' : '' }} ">
                                    <fieldset class="form-group">
                                        <label><span class="mm">ရင်းနှီးမြှုပ်နံမှုအမျိုးအစား</span><span
                                                class="en"> Investment Type</span></label>
                                        <select name="comFormOfInvest" class="form-control"
                                            {{ $application_head->formOfInvest_amendment->checkFormOfInvest != null ? 'required' : '' }}>
                                            <option value="">Select</option>
                                            <option value="မြန်မာနိုင်ငံသားရင်းနှီးမြှုပ်နှံမှု"
                                                {{ $application_head->formOfInvest_amendment->InvestmentType == 'မြန်မာနိုင်ငံသားရင်းနှီးမြှုပ်နှံမှု' ? 'selected' : '' }}>
                                                မြန်မာနိုင်ငံသားရင်းနှီးမြှုပ်နှံမှု</option>
                                            <option value="နိုင်ငံခြားရင်းနှီးမြှုပ်နှံမှု"
                                                {{ $application_head->formOfInvest_amendment->InvestmentType == 'နိုင်ငံခြားရင်းနှီးမြှုပ်နှံမှု' ? 'selected' : '' }}>
                                                နိုင်ငံခြားရင်းနှီးမြှုပ်နှံမှု</option>
                                            <option value="ဖက်စပ်ရင်းနှီးမြှုပ်နှံမှု"
                                                {{ $application_head->formOfInvest_amendment->InvestmentType == 'ဖက်စပ်ရင်းနှီးမြှုပ်နှံမှု' ? 'selected' : '' }}>
                                                ဖက်စပ်ရင်းနှီးမြှုပ်နှံမှု</option>
                                        </select>
                                    </fieldset>
                                </div>
                            </div>
                        @elseif($increaseInvPeriod && $amend?->count() != 0)
                            <div class="row">
                                <div class="col-md-6 mt-4">
                                    <label for=""><span class="en">Investment Period Start
                                            Date(New)</span><span
                                            class="mm">ရင်းနှီးမြှုပ်နှံမှုကာလ(စတင်)</span></label>
                                    <input type="date" class="form-control mt-1" name="investmentStartDate" required
                                        id="investmentStartDate" oninput="calculateInvPeriod()"
                                        value="{{ $amend->InvestmentStartDate }}">
                                </div>
                                <div class="col-md-6 mt-4">
                                    <label for=""><span class="en">Investment Period End Date(New)</span><span
                                            class="mm">ရင်းနှီးမြှုပ်နှံမှုကာလ(ကုန်ဆုံး)</span></label>
                                    <input type="date" class="form-control mt-1" name="investmentEndDate" required
                                        id="investmentEndDate" oninput="calculateInvPeriod()" readonly style="background-color:var(--bs-form-control-disabled-bg); opacity:1;"
                                        value="{{ $amend->InvestmentEndDate }}">
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-4">
                                    <fieldset class="form-group">
                                        <label><span class="mm">နှစ်</span><span class="en">Year</span>
                                        </label>
                                        <input min="0" type="number" class="form-control mt-2" name="invYear"
                                            oninput="calculateInvLastDate()" id="invYear"
                                            value="{{ $amend->InvYear }}">
                                    </fieldset>
                                </div>
                                <div class="col-4">
                                    <fieldset class="form-group">
                                        <label><span class="mm">လ</span><span class="en">Month</span>
                                        </label>
                                        <input type="number" min="0" class="form-control mt-2" name="invMonth"
                                            oninput="calculateInvLastDate()" id="invMonth"
                                            value="{{ $amend->InvMonth }}">
                                    </fieldset>
                                </div>
                                <div class="col-4">
                                    <fieldset class="form-group">
                                        <label><span class="mm">ရက်</span><span class="en">Day</span>
                                        </label>
                                        <input type="number" min="0" class="form-control mt-2" name="invDay"
                                            oninput="calculateInvLastDate()" id="invDay"
                                            value="{{ $amend->InvDay }}">
                                    </fieldset>
                                </div>
                            </div>
                        @elseif($changeBusinessShow)
                            <div class="row">
                                <div class="col-md-12">
                                    <label for=""><span class="en"> Type of Business</span><span
                                            class="mm">လုပ်ငန်းအမျိုးအစား (အသေးစိတ်)</span></label>
                                    <input type="text" class="form-control mt-1" name="businessType"
                                        value="{{ $amend->BusinessTypeDes }}">
                                </div>
                            </div>
                        @endif
                        <div class="row mt-3">
                            <label class="my-2 text-danger">
                                <span class="mm">ပြန်လည်ပြင်ဆင်ရမည့်ဖိုင်များ</span>
                                <span class="en">Files that need to be amended</span>
                            </label>
                            @foreach ($attaches as $attach)
                                <div class="row mb-2 border-bottom p-2">
                                    <div class="col mb-2">
                                        <label>
                                            <span class="mm">{{ $attach->attach_description->nameMM }}</span>
                                            <span class="en">{{ $attach->attach_description->name }}</span>
                                        </label>
                                        <div class="row mt-2">
                                            <div class="col-md-6">
                                                <input type="file" class="form-control" required
                                                    name="attach{{ $attach->id }}" accept=".pdf">
                                                @error('attach' . $attach->id)
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                            <div class="col-md-2">
                                                <a href="{{ route('file', $attach->path) }}" class="btn btn-outline-green">View
                                                    Old File</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <!-- Name -->
                        <div class=" d-flex justify-content-end my-5">
                            <button class="btn btn-green me-2">Submit</button>
                            <a href="{{ route('home') }}" class="btn btn-outline-danger">Cancel</a>
                        </div>
                    </form>
                </div>


            </div>
        </div>
    </div>
    @if ($increaseInvPeriod)
        <script type="text/javascript">
            function calculateInvLastDate() {
                    var year = parseInt(document.getElementById('invYear').value);
                    var month = parseInt(document.getElementById('invMonth').value);
                    var day = parseInt(document.getElementById('invDay').value);
                    var noOfmonths = (year * 12) + month;
                    dt = new Date(document.getElementById('investmentStartDate').value);
                    dt.setMonth(dt.getMonth() + noOfmonths);
                    dt.setDate(dt.getDate() + day);
                    dt.setDate(dt.getDate() - 1)
                    $('#investmentEndDate').val(dt.toISOString().split('T')[0]);
                }
        </script>
    @endif


    <!-- ------------------------------------------------------------------------------------------------------------------------------ -->
@endsection

@section('scripts')
@endsection
