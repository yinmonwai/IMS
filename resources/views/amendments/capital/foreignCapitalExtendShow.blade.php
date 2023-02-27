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
                            <th>
                                <span class="mm">ခေါင်းစဥ်</span>
                                <span class="en">Title</span>
                            </th>
                            <th>
                                <span class="mm">အကြောင်းအရာ</span>
                                <span class="en">Information</span>
                            </th>
                            <th>
                                <span class="mm">နိုင်ငံခြားမတည်ငွေရင်းယူလာမည့်ကာလ</span>
                                <span class="en">The period of bringing in foreign capital</span>
                            </th>
                            <th>
                                <span class="mm">နိုင်ငံခြားမတည်ငွေရင်းယူလာမည့်သက်တမ်း</span>
                                <span class="en">The duration of foreign investment</span>
                            </th>
                            <th>
                                <span class="mm">နိုင်ငံခြားမတည်ငွေရင်းပမာဏ</span>
                                <span class="en">Amount of foreign capital</span>
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($profile->capital_brought as $result)
                            <tr>
                                @if ($loop->index==0)
                                    <td rowspan="{{$loop->count}}">
                                        <span class="mm">အဆိုပြုချက်ပါ</span>
                                        <span class="en">Proposal</span>
                                    </td>
                                @endif

                                <td>
                                    @if ($result->type == 0)
                                        <span class="mm">မူလ</span>
                                        <span class="en">As Per Proposal</span>
                                    @else
                                        <span class="mm">ထပ်တိုး</span>
                                        <span class="en">Another Extension</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="mm">( {{ formatDateMM($result->CapitalBroughtDateFrom) }} ) မှ
                                        ( {{ formatDateMM($result->CapitalBroughtDateTo) }} )
                                        အထိ
                                    </span>
                                    <span class="en"> From ( {{ formatDateEN($result->CapitalBroughtDateFrom)}} ) To ( {{ formatDateEN($result->CapitalBroughtDateTo) }} )
                                    </span>
                                </td>

                                <td>
                                    <span class="mm">{{ formatPeriodMM($result->capital_brought_year, $result->capital_brought_month, $result->capital_brought_day) }}</span>
                                    <span class="en">{{ formatPeriodEN($result->capital_brought_year, $result->capital_brought_month, $result->capital_brought_day) }}</span>
                                </td>
                                @if ($loop->index==0)
                                <td rowspan="{{$loop->count}}">
                                    <span class="mm">
                                    {{ en2mmNumber($foreignCapital->ApproveInvestAmountUSD) }} ‌‌ဒေါ်လာ</span>
                                    <span class="en">
                                        {{ $foreignCapital->ApproveInvestAmountUSD }} $
                                    </span>
                                </td>
                                @endif
                            </tr>
                        @endforeach
                        <tr>
                            <td>
                                <span class="mm">ယခု</span>
                                <span class="en">Now</span>
                            </td>
                            <td>
                                @if ($result->type == 0)
                                    <span class="mm">မူလ</span>
                                    <span class="en">As Per Proposal</span>
                                @else
                                    <span class="mm">ထပ်တိုး</span>
                                    <span class="en">Another Extension</span>
                                @endif
                            </td>
                            <td>
                                <span class="mm">
                                    ( {{formatDateMM($foreignCapital->CapitalBroughtDateFrom)}} )
                                    မှ
                                    ( {{formatDateMM($foreignCapital->CapitalBroughtDateTo) }} )
                                    အထိ
                                </span>
                                <span class="en">
                                    From ( {{ formatDateEN($foreignCapital->CapitalBroughtDateFrom) }} ) To ( {{ formatDateEN($foreignCapital->CapitalBroughtDateTo) }} )
                                </span>
                            </td>
                            <td>
                                <span class="mm">
                                    {{formatPeriodMM($foreignCapital->capital_brought_year,$foreignCapital->capital_brought_month)}}
                                </span>
                                <span class="en">
                                    {{formatPeriodEN($foreignCapital->capital_brought_year,$foreignCapital->capital_brought_month)}}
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
                </table>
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
                        <div class=" d-flex justify-content-start mt-3">
                            <a href="{{ route('home') }}" class="btn btn-outline-dark">Back</a>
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
