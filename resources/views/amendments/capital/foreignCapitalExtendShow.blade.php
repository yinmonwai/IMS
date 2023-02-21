@extends('layouts.customLayout')


@section('navbar')
    <x-navbar />
@endsection


@section('content')
    <!-- ---------------------------------------------------------------------------------------------------------------------------- -->
    <style>
        .tabcontent {
            padding: 6px 12px;
            border: 1px solid #ccc;
            width: 80%;
            margin: auto;
        }
    </style>

    <div id="NoteSheet" class="tabcontent mb-5">

        <div class="container mt-3">
            <div class="row">
                <div class="col-md-10">

                </div>

                <div class="col-md-2">
                    <p>
                        <span class="mm">ရက်စွဲ : <span id="date1"></span></span>
                        <span class="en">Date : <span id="date2"><span></span>
                    </p>
                </div>

                <input type="text" hidden id="date_sourceID" value="{{ \Carbon\Carbon::parse(now())->format('d-m-Y') }}" />
                <script>
                    $(document).ready(function() {
                        var dd = document.getElementById("date_sourceID").value;
                        document.getElementById("date1").innerHTML = uniConvert(dd);
                        document.getElementById("date2").innerHTML = dd;
                    });
                </script>
            </div>

            <div class="row mt-3">
                <div class="col-md-2">
                    <p><span class="mm"> အကြောင်းအရာ ။</span><span class="en">Subject:</span></p>
                </div>
                <div class="col-md-10">
                    <span style="line-height:200%;" class="mm">
                        <strong>{{ $application_head->profile->CompanyName }} ၏ {{ $application_head->subject }} </strong>
                    </span>
                    <span class="en" style="line-height: 200%">
                        <strong>
                        The case of Unity's proposal to extend the period for bringing in foreign capital</strong>
                    </span>
                </div>
            </div>
            <br>

            <div class="row mt-3 ">
                <table class="table table-bordered table-responsive text-center" id="TableHeader">
                    <thead>
                        <tr>
                            <th></th>
                            <th>
                                <span class="mm">အဆိုပြုချက်ပါ</span>
                                <span class="en">Proposal</span>
                            </th>
                            <th>
                                <span class="mm">ယခု </span>
                                <span class="en">Now</span>
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                <span class="mm">နိုင်ငံခြားမတည်ငွေရင်းယူလာမည့်ကာလ</span>
                                <span class="en">The period of bringing in foreign capital</span>
                            </td>
                            {{-- <td>{{ $date }}</td> --}}
                            @foreach ($profile->capital_brought as $result)
                                <td>
                                    <span class="mm">{{ en2mmNumber(\Carbon\Carbon::parse($result->CapitalBroughtDateFrom)->format('d-m-Y')) }} မှ
                                        {{ en2mmNumber(\Carbon\Carbon::parse($result->CapitalBroughtDateTo)->format('d-m-Y')) }}
                                        အထိ
                                    </span>
                                    <span class="en">From {{ $result->CapitalBroughtDateFrom}} To {{ $result->CapitalBroughtDateTo }}
                                    </span>

                                </td>
                            @endforeach
                            <td>
                                <span class="mm">
                                    {{ en2mmNumber(\Carbon\Carbon::parse($foreignCapital->CapitalBroughtDateFrom)->format('d-m-Y')) }}
                                    မှ
                                    {{ en2mmNumber(\Carbon\Carbon::parse($foreignCapital->CapitalBroughtDateTo)->format('d-m-Y')) }}
                                    အထိ
                                </span>
                                <span class="en">
                                    From {{ $foreignCapital->CapitalBroughtDateFrom }} To {{ $foreignCapital->CapitalBroughtDateTo }}
                                </span>
                                </td>
                        </tr>
                        <tr>
                            <td>
                                <span class="mm">နိုင်ငံခြားမတည်ငွေရင်းယူလာမည့်သက်တမ်း</span>
                                <span class="en">The duration of foreign investment</span>
                            </td>
                            {{-- <td>{{ $year }}</td> --}}
                            @foreach ($profile->capital_brought as $result)
                                <td>
                                    @if ($result->capital_brought_year)
                                        <span class="mm">{{ en2mmNumber($result->capital_brought_year) }}နှစ်</span>
                                        <span class="en">{{ $result->capital_brought_year }} year</span>
                                    @endif
                                    @if ($result->capital_brought_month)
                                        <span class="mm">{{ en2mmNumber($result->capital_brought_month) }}လ</span>
                                        <span class="en">{{ $result->capital_brought_month }} month</span>
                                    @endif
                                </td>
                            @endforeach

                            @if ($foreignCapital->capital_brought_year != null && $foreignCapital->capital_brought_month != null)
                                <td>
                                    <span class="mm">
                                        {{ en2mmNumber($foreignCapital->capital_brought_year) }}နှစ်
                                        {{ en2mmNumber($foreignCapital->capital_brought_month) }}လ
                                    </span>
                                    <span class="en">
                                        {{ $foreignCapital->capital_brought_year }} year
                                        {{ $foreignCapital->capital_brought_month }} month
                                    </span>
                                    </td>
                            @elseif($foreignCapital->capital_brought_year != null && $foreignCapital->capital_brought_month == null)
                                <td>
                                    <span class="mm">
                                        {{ en2mmNumber($foreignCapital->capital_brought_year) }}နှစ်
                                    </span>
                                    <span class="en">
                                        {{ $foreignCapital->capital_brought_year }} year
                                    </span>
                                </td>
                            @elseif($foreignCapital->capital_brought_year == null && $foreignCapital->capital_brought_month != null)
                                <td><span class="mm">{{ en2mmNumber($foreignCapital->capital_brought_month) }}လ</span>
                                    <span class="en">{{ $foreignCapital->capital_brought_month }} month</span>
                                </td>
                            @endif
                        </tr>
                        <tr>
                            <td>
                                <span class="mm">နိုင်ငံခြားမတည်ငွေရင်းပမာဏ</span>
                                <span class="en">Amount of foreign capital</span>
                            </td>
                            <td>
                                <span class="mm">
                                {{ en2mmNumber($foreignCapital->ApproveInvestAmountUSD) }} ‌‌ဒေါ်လာ</span>
                                <span class="en">
                                    {{ $foreignCapital->ApproveInvestAmountUSD }} $
                                </span>
                            </td>
                            <td>
                                <span class="mm">
                                {{ en2mmNumber($foreignCapital->investAmountUSD) }}‌‌ဒေါ်လာ<span
                                    class="text-danger">({{ en2mmNumber($foreignCapital->ApproveInvestAmountUSD - $foreignCapital->investAmountUSD) }}‌‌ဒေါ်လာ
                                    ထည့်ရန်ကျန်) </span>
                                </span>
                                <span class="en">
                                    {{ $foreignCapital->investAmountUSD }} $ <span class="text-danger">(
                                        {{ $foreignCapital->ApproveInvestAmountUSD -  $foreignCapital->investAmountUSD}} $ Remaining to be added)
                                    </span>
                                </span>
                                </td>
                        </tr>
                    </tbody>
                    <table>
                        <div class="mt-3">
                            <label>
                                <span class="mm">ထည့်ဝင်မှုပြီးစီးမှုရာခိုင်နှုန်း - <span class="text-danger">
                                    {{ en2mmNumber($foreignCapital->investmentRatio) }} %</span></span>
                                <span class="en">Input completion percentage - <span class="text-danger">{{ $foreignCapital->investmentRatio }} %</span> </span>
                            </label>
                        </div>
                        <div class="mx-2 mt-3">
                            <h4 class="mb-4">
                                <span class="en">Attachments</span>
                                <span class="mm">ဖိုင်တွဲများ</span>
                            </h4>
                            @foreach ($attaches as $attach)
                                <div class="row">
                                    <div class="col">
                                        <p>
                                            <span class="en">{{ $attach->attach_description->name }}</span>
                                            <span class="mm">{{ $attach->attach_description->nameMM }}</span>
                                        </p>
                                    </div>
                                    <div class="col">
                                        <a href="{{ URL::to($attach->path) }}" class="btn btn-outline-green">View</a>
                                    </div>
                                </div>
                                <hr class="text-center" style="max-width: 95%;">
                            @endforeach
                            @foreach ($addAttaches as $attach)
                                <div class="row">
                                    <div class="col">
                                        <p>{{ $attach->description }}</p>
                                    </div>
                                    <div class="col">
                                        <a href="{{ URL::to($attach->path) }}" class="btn btn-outline-green">View</a>
                                    </div>
                                </div>
                                <hr class="text-center" style="max-width: 95%;">
                            @endforeach
                        </div>
                        <div class="col-md-6" style="align">
                            @if ($application_head->status_id == 11)
                                <a href="{{ route('amendment.payment', $application_head->id) }}"class="btn btn-success">Make
                                    A Payment</a>
                            @endif
                        </div>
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

    <!-- ------------------------------------------------------------------------------------------------------------------------------ -->
@endsection

@section('scripts')
@endsection
