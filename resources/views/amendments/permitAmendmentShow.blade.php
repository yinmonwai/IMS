@php
    $isCompany = Request::route()->getName() === 'companyAmendShow';
    $isInvestor = Request::route()->getName() === 'investorAmendShow';
    $isParent = Request::route()->getName() === 'parentComAmendShow';
    $isFormOfInvest = Request::route()->getName() === 'formofInvestShow';
    $increaseInvPeriod = Request::route()->getName() === 'increaseInvPeriodShow';
    $changeBusinessShow = Request::route()->getName() === 'changeBusinessShow';
    $changeLocofInv='';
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
                            <span class="mm">ရက်စွဲ : {{ formatDateMM(now()) }}</span>
                            <span class="en">Date : {{ formatDateEN(now()) }}</span>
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
                        <span style="line-height:200%;" class="mm">
                            <strong>{{ $application_head->profile->CompanyName }} က
                                {{ $application_head->subject }}</strong>
                        </span>
                        <span style="line-height:200%;" class="en">
                            <strong>{{ $application_head->profile->CompanyName }}'s
                                application for extension of permit or approval</strong>
                        </span>
                    </div>
                </div>
                @if ($application_head->status_id == 11)
                    <div class="row mt-3">
                        <div class="col-md-2">
                            <p> MIC မှတ်ချက်။</p>
                        </div>
                        <div class="col-md-10">
                            <span style="line-height:200%;color: red">
                                <strong>{{ $application_head->paymentRemark }}</strong>
                            </span>
                        </div>
                    </div>
                @endif
                <br>
                <div class="row">
                    <div class="col-md-12">
                        <label>
                            <span class="mm">ပြင်ဆင်သည့်အကြောင်းအရာ</span>
                            <span class="en">Amended Information</span>
                        </label>
                    </div>
                </div>
                <div class="row mt-3 ">
                    @if($isInvestor)
                        @include('amendments.investorAmendmentTable',[
                            'header'=>"Original",
                            'header_mm'=>"မူလ",
                            'type'=>"Investor Type",
                            'type_mm'=>"ရင်းနှီးမြှုပ်နှံသူအမျိုးအစား"
                        ])

                        @include('amendments.investorAmendmentTable',[
                            'header'=>"Amendment",
                            'header_mm'=>"ယခု ပြင်ဆင်ချက်",
                            'type'=>"Investor Type",
                            'type_mm'=>"ရင်းနှီးမြှုပ်နှံသူအမျိုးအစား"
                        ])
                    @elseif($isCompany)
                        <table class="container table table-bordered text-center">
                            <tr>
                                <th>
                                    <span class="mm">ခေါင်းစဥ်</span>
                                    <span class="en">Title</span>
                                </th>
                                <th>
                                    <span class="mm">မူလ</span>
                                    <span class="en">Original</span>
                                </th>
                                <th>
                                    <span class="mm">ယခု ပြင်ဆင်ချက်</span>
                                    <span class="en">Amendment</span>
                                </th>
                            </tr>
                            <tr>
                                <td>
                                    <span class="mm">ကုမ္ပဏီအမည်</span>
                                    <span class="en">Company Name</span>
                                </td>
                                <td>{{ $companyAmendHistory->CompanyName }}</td>
                                <td>{{ $companyAmend->CompanyName }}</td>
                            </tr>
                        </table>
                    @elseif($isParent)
                        @include('amendments.investorAmendmentTable',[
                            'header_mm'=>"မူလ",
                            'header'=>"Original",
                            'type'=>"Organization Type",
                            'type_mm'=>"အဖွဲ့အစည်း အမျိုးအစား"
                        ])
                        @include('amendments.investorAmendmentTable',[
                            'header_mm'=>"ယခု ပြင်ဆင်ချက်",
                            'header'=>"Amendment",
                            'type'=>"Organization Type",
                            'type_mm'=>"အဖွဲ့အစည်း အမျိုးအစား"
                        ])
                        {{-- {{ $parentComAmendHistory->country->CountryName }}
                        {{ $parentComAmend->country->CountryName }} --}}

                    @elseif($isFormOfInvest)
                        <tr>
                            <td>
                                ရင်းနှီးမြှုပ်နှံမှုပုံစံ
                            </td>
                            <td>
                                {{ $investFormHistory->InvestmentType }}
                            </td>
                            <td>
                                {{ $investForm->InvestmentType }}
                            </td>
                        </tr>
                    @endif
                    @if ($increaseInvPeriod)
                        <table class="table table-bordered table-responsive text-center">
                            <thead>
                                <tr>
                                    <th></th>
                                    <th>
                                        <span class="en">Information</span>
                                        <span class="mm">အကြောင်းအရာ</span>
                                    </th>
                                    <th>
                                        <span class="en">Investment Start Date</span>
                                        <span class="mm">ရင်းနှီးမြှုပ်နှံမှုကာလ (မှ)</span>
                                    </th>
                                    <th>
                                        <span class="en">Investment End Date</span>
                                        <span class="mm">ရင်းနှီးမြှုပ်နှံမှုကာလ(အထိ)</span>
                                    </th>
                                    <th>
                                        <span class="en">Validity of Permit/Endorsement</span>
                                        <span class="mm">ရင်းနှီးမြှုပ်နှံမှုသက်တမ်း</span>
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($originperiod as $origin)
                                    @php
                                        if($origin->ApplyTimes == 0){
                                            $informationMM = "မူလ";
                                            $information = "As Per Proposal";
                                        }elseif ($origin->ApplyTimes == 1) {
                                            $informationMM = "ပထမအကြိမ်";
                                            $information = "First Time Extension";
                                        }elseif ($origin->ApplyTimes == 2) {
                                            $informationMM = "ဒုတိယအကြိမ်";
                                            $information = "Second Times Extension";
                                        }else {
                                            $informationMM = "ထပ်တိုး";
                                            $information = "Another Extension";
                                        }
                                    @endphp
                                    <tr>
                                        @if ($loop->index==0)
                                            <td rowspan="{{$loop->count}}">
                                                <span class="mm">မူလရင်းနှီးမြှုပ်နှံမှုသက်တမ်း</span>
                                                <span class="en">Original Investment Period</span>
                                            </td>
                                        @endif
                                        <td>
                                            <span class="mm">{{ $informationMM }}</span>
                                            <span class="en">{{ $information }}</span>
                                        </td>
                                        <td>
                                            <span class="mm">{{formatDateMM($origin->InvestmentStartDate)}}</span>
                                            <span class="en">{{formatDateEN($origin->InvestmentStartDate)}}</span>
                                        </td>
                                        <td>
                                            <span class="mm">{{formatDateMM($origin->InvestmentEndDate)}}</span>
                                            <span class="en">{{formatDateEN($origin->InvestmentEndDate)}}</span>
                                        </td>
                                        <td>
                                            <span class="mm">{{formatPeriodMM($origin->InvYear,$origin->InvMonth,$origin->InvDay)}}</span>
                                            <span class="en">{{formatPeriodEN($origin->InvYear,$origin->InvMonth,$origin->InvDay)}}</span>
                                        </td>
                                    </tr>
                                @endforeach
                                <tr>
                                    <td>
                                        <span class="en">Extended Investment Period</span>
                                        <span class="mm">ထပ်တိုးသည့်ရင်းနှီးမြှုပ်နှံမှုသက်တမ်း</span>
                                    </td>
                                    @php
                                        if($amend->ApplyTimes == 1){
                                            $information = "First Time Extension";
                                            $informationMM = "ပထမအကြိမ်";
                                        }elseif ($amend->ApplyTimes ==2) {
                                            $information = "Second Times Extension";
                                            $informationMM = "ဒုတိယအကြိမ်";
                                        }else{
                                            $information = "Another Extension";
                                            $informationMM = "ထပ်တိုး";
                                        }
                                    @endphp
                                    <td>
                                        <span class="mm">{{ $informationMM }}</span>
                                        <span class="en">{{ $information }}</span>
                                    </td>
                                    <td>
                                        <span class="mm">{{formatDateMM($amend->InvestmentStartDate)}}</span>
                                        <span class="en">{{formatDateEN($amend->InvestmentStartDate)}}</span>
                                    </td>
                                    <td>
                                        <span class="mm">{{formatDateMM($amend->InvestmentEndDate)}}</span>
                                        <span class="en">{{formatDateEN($amend->InvestmentEndDate)}}</span>
                                    </td>
                                    <td>
                                        <span class="mm">{{formatPeriodMM($amend->InvYear,$amend->InvMonth,$amend->InvDay)}}</span>
                                        <span class="en">{{formatPeriodEN($amend->InvYear,$amend->InvMonth,$amend->InvDay)}}</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <span class="en">Total Investment Period</span>
                                        <span class="mm">စုစုပေါင်းရင်းနှီးမြှုပ်နှံမှုသက်တမ်း</span>
                                    </td>
                                    <td>
                                        <span class="mm">-</span>
                                        <span class="en">-</span>
                                    </td>
                                    <td>
                                        <span class="en">{{formatDateEN($history->InvestmentStartDate)}}</span>
                                        <span class="mm">{{formatDateMM($history->InvestmentStartDate)}}</span>
                                    </td>
                                    <td>
                                        <span class="en">{{formatDateEN($amend->InvestmentStartDate)}}</span>
                                        <span class="mm">{{formatDateMM($amend->InvestmentStartDate)}}</span>
                                    </td>
                                    <td>
                                        @php
                                            $year = $history->InvYear + $amend->InvYear;
                                            $month = $history->InvMonth + $amend->InvMonth;
                                            $day = $history->InvDay + $amend->InvDay;
                                        @endphp
                                        <span class="en">{{formatPeriodEN($year,$month,$day)}}</span>
                                        <span class="mm">{{formatPeriodMM($year,$month,$day)}}</span>
                                    </td>
                                </tr>
                        </table>
                    @endif
                    @if ($changeBusinessShow)
                        @if ($amend->ChangeType == 0)
                            <tr>
                                <td>လုပ်ငန်းအမျိုးအစား(ISIC Code)</td>
                                <td>{{ $history->businessActivity->code }}|{{ $history->businessActivity->name }}
                                </td>
                                <td>{{ $amend->businessActivity->code }}|{{ $amend->businessActivity->name }}</td>
                            </tr>
                        @endif
                        <tr>
                            <td>လုပ်ငန်းအမျိုးအစား (အသေးစိတ်)</td>
                            <td>{{ $history->BusinessTypeDes }}</td>
                            <td>{{ $amend->BusinessTypeDes }}</td>
                        </tr>
                    @endif
                    <div class="row mt-3">
                        <div class=" {{ $isParent || $isInvestor ? 'col-12' : 'col-6' }}">
                            <label for="">
                                <span class="en">Amend Reason -</span>
                                <span class="mm">ပြောင်းလဲရသည့်အကြောင်းအရင်း -</span>
                                <span class="text-danger">
                                    {{ $application_head->reason }}</span> </label>
                        </div>
                    </div>
                    {{-- <table class="table table-bordered table-responsive text-center" id="TableHeader">
                        <thead>
                            <tr>
                                <th></th>
                                <th>မူလ</th>
                                <th>ယခုပြင်ဆင်ချက်</th>
                            </tr>
                        </thead>
                        <tbody>

                            @if ($isInvestor)
                                <tr>
                                    <td>
                                        ရင်းနှီးမြှုပ်နှံသူအမည်
                                    </td>
                                    <td>
                                        {{ $investorAmendHistory->InvestorName }}
                                    </td>
                                    <td>
                                        {{ $investorAmend->InvestorName }}
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        မှတ်ပုံတင်အမှတ်/နိုင်ငံကူးလက်မှတ်အမှတ်
                                    </td>
                                    <td>
                                        @if ($investorAmendHistory->InvestorNationality_id == 119)
                                            {{ $investorAmendHistory->NRC }}
                                        @else
                                            {{ $investorAmendHistory->InvestorPassport }}
                                        @endif
                                    </td>
                                    <td>
                                        @if ($investorAmend->InvestorNationality_id == 119)
                                            {{ $investorAmend->NRC }}
                                        @else
                                            {{ $investorAmend->InvestorPassport }}
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        နိုင်ငံသား
                                    </td>
                                    <td>
                                        {{ $investorAmendHistory->nationality?->NationalityName }}
                                    </td>
                                    <td>
                                        {{ $investorAmend->nationality?->NationalityName }}
                                    </td>
                                </tr>
                                @if ($investorAmend->InvestorNationality_id == 119)
                                    <tr>
                                        <td>
                                            လိပ်စာ
                                        </td>
                                        <td>
                                            {{ $investorAmendHistory->LocalAddress }}
                                        </td>
                                        <td>
                                            {{ $investorAmend->LocalAddress }}
                                        </td>
                                    </tr>
                                @else
                                    <tr>
                                        <td>
                                            ပြည်တွင်းလိပ်စာ
                                        </td>
                                        <td>
                                            {{ $investorAmendHistory->LocalAddress }}
                                        </td>
                                        <td>
                                            {{ $investorAmend->LocalAddress }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            ပြည်ပလိပ်စာ
                                        </td>
                                        <td>
                                            {{ $investorAmendHistory->ForeignAddress }}
                                        </td>
                                        <td>
                                            {{ $investorAmend->ForeignAddress }}
                                        </td>
                                    </tr>
                                @endif

                            @elseif($isCompany)
                                <tr>
                                    <td>
                                        ကုမ္ပဏီအမည်
                                    </td>
                                    <td>
                                        {{ $companyAmendHistory->CompanyName }}
                                    </td>
                                    <td>
                                        {{ $companyAmend->CompanyName }}
                                    </td>
                                </tr>
                            @elseif($isParent)
                                <tr>
                                    <td>
                                        ပင်မအဖွဲ့အစည်းအမည်
                                    </td>
                                    <td>
                                        {{ $parentComAmendHistory->ParentCompanyName }}
                                    </td>
                                    <td>
                                        {{ $parentComAmend->ParentCompanyName }}
                                    </td>
                                </tr>

                                <tr>
                                    <td>
                                        လိပ်စာ
                                    </td>
                                    <td>
                                        {{ $parentComAmendHistory->parentAddress }}
                                    </td>
                                    <td>
                                        {{ $parentComAmend->parentAddress }}
                                    </td>
                                </tr>`
                                <tr>
                                    <td>
                                        ဖွဲ့စည်းရာအရပ်
                                    </td>
                                    <td>
                                        {{ $parentComAmendHistory->country->CountryName }}
                                    </td>
                                    <td>
                                        {{ $parentComAmend->country->CountryName }}
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        ပင်မအဖွဲ့အစည်း၏ကုမ္ပဏီမှတ်ပုံတင်အမှတ်
                                    </td>
                                    <td>
                                        {{ $parentComAmendHistory->ParentRegistrationNo }}
                                    </td>
                                    <td>
                                        {{ $parentComAmend->ParentRegistrationNo }}
                                    </td>
                                </tr>
                            @elseif($isFormOfInvest)
                                <tr>
                                    <td>
                                        ရင်းနှီးမြှုပ်နှံမှုပုံစံ
                                    </td>
                                    <td>
                                        {{ $investFormHistory->InvestmentType }}
                                    </td>
                                    <td>
                                        {{ $investForm->InvestmentType }}
                                    </td>
                                </tr>
                            @endif
                            @if ($increaseInvPeriod)
                                <input type="text" hidden id="oldStartDate_Y"
                                    value="{{ \Carbon\Carbon::parse($history->InvestmentStartDate)->format('Y') }}" />
                                <input type="text" hidden id="oldStartDate_M"
                                    value="{{ \Carbon\Carbon::parse($history->InvestmentStartDate)->format('m') }}" />
                                <input type="text" hidden id="oldStartDate_D"
                                    value="{{ \Carbon\Carbon::parse($history->InvestmentStartDate)->format('d') }}" />

                                <input type="text" hidden id="oldEndDate_Y"
                                    value="{{ \Carbon\Carbon::parse($history->InvestmentEndDate)->format('Y') }}" />
                                <input type="text" hidden id="oldEndDate_M"
                                    value="{{ \Carbon\Carbon::parse($history->InvestmentEndDate)->format('m') }}" />
                                <input type="text" hidden id="oldEndDate_D"
                                    value="{{ \Carbon\Carbon::parse($history->InvestmentEndDate)->format('d') }}" />

                                <input type="text" hidden id="newStartDate_Y"
                                    value="{{ \Carbon\Carbon::parse($amend->InvestmentStartDate)->format('Y') }}" />
                                <input type="text" hidden id="newStartDate_M"
                                    value="{{ \Carbon\Carbon::parse($amend->InvestmentStartDate)->format('m') }}" />
                                <input type="text" hidden id="newStartDate_D"
                                    value="{{ \Carbon\Carbon::parse($amend->InvestmentStartDate)->format('d') }}" />

                                <input type="text" hidden id="newEndDate_Y"
                                    value="{{ \Carbon\Carbon::parse($amend->InvestmentEndDate)->format('Y') }}" />
                                <input type="text" hidden id="newEndDate_M"
                                    value="{{ \Carbon\Carbon::parse($amend->InvestmentEndDate)->format('m') }}" />
                                <input type="text" hidden id="newEndDate_D"
                                    value="{{ \Carbon\Carbon::parse($amend->InvestmentEndDate)->format('d') }}" />
                                <input type="hidden" name="" id="newStart1">
                                <input type="hidden" name="" id="newEnd1">
                                <tr>
                                    <td>
                                        ရင်းနှီးမြှုပ်နှံမှုသက်တမ်း
                                    </td>
                                    <td>
                                        {{ $history->InvestmentPeriod }}
                                    </td>
                                    <td>
                                        {{ $history->InvestmentPeriod }} + {{ $amend->InvestmentPeriod }}
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        ရင်းနှီးမြှုပ်နှံမှုကာလ
                                    </td>
                                    <td>
                                        <span id="oldStart"></span> မှ <span id="oldEnd"></span> အထိ
                                    </td>
                                    <td>
                                        <span id="newStart"></span> မှ <span id="newEnd"></span> အထိ
                                    </td>
                                </tr>
                            @endif
                            @if ($changeBusinessShow)
                                @if ($amend->ChangeType == 0)
                                    <tr>
                                        <td>လုပ်ငန်းအမျိုးအစား</td>
                                        <td>{{ $history->businessActivity->code }}|{{ $history->businessActivity->name }}
                                        </td>
                                        <td>{{ $amend->businessActivity->code }}|{{ $amend->businessActivity->name }}</td>
                                    </tr>
                                @endif
                                <tr>
                                    <td>လုပ်ငန်းအမျိုးအစား (အသေးစိတ်)</td>
                                    <td>{{ $history->BusinessTypeDes }}</td>
                                    <td>{{ $amend->BusinessTypeDes }}</td>
                                </tr>
                            @endif
                        </tbody>
                    </table> --}}
                    <div class="col-md-6" style="align">
                        @if ($application_head->status_id == 11)
                            <a href="{{ route('amendment.payment', $application_head->id) }}"class="btn btn-success">Make A
                                Payment</a>
                        @endif
                    </div>
                </div>
                <h4 class="my-4">
                    <span class="en">Attachments</span>
                    <span class="mm">ဖိုင်တွဲများ</span>
                </h4>
                @foreach ($attaches as $attach)
                    <div class="row border-bottom p-2">

                        <div class="col">
                            <p>
                                <span class="mm">{{ $attach->attach_description->nameMM }}</span>
                                <span class="en">{{ $attach->attach_description->name }}</span>
                            </p>
                        </div>
                        <div class="col">
                            <a href="{{ route('file',$attach->path) }}" class="btn btn-outline-green">View</a>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class=" d-flex justify-content-start mt-3">
                <a href="{{ route('home') }}" class="btn btn-outline-dark">Back</a>
            </div>

        </div>
    </div>
    <?php
    function en2mmNumber($content)
    {
        $en = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];
        $my = ['၀', '၁', '၂', '၃', '၄', '၅', '၆', '၇', '၈', '၉'];

        return str_replace($en, $my, (string) $content);
    }
    ?>
    <script src="{{ mix('js/customJSFiles/amend/increaseInvPeriod.js') }}"></script>
    <!-- ------------------------------------------------------------------------------------------------------------------------------ -->
@endsection
