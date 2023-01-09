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
                        ရက်စွဲ : <span id="date1"></span>
                    </p>
                </div>

                <input type="text" hidden id="date_sourceID" value="{{ \Carbon\Carbon::parse(now())->format('d-m-Y') }}" />
                <script>
                    $(document).ready(function() {
                        var dd = document.getElementById("date_sourceID").value;
                        document.getElementById("date1").innerHTML = uniConvert(dd);
                    });
                </script>
            </div>

            <div class="row mt-3">
                <div class="col-md-2">
                    <p>အကြောင်းအရာ ။</p>
                </div>
                <div class="col-md-10">
                    <span style="line-height:200%;">
                        <strong>{{ $application_head->profile->CompanyName }} ၏ {{ $application_head->subject }} </strong>
                    </span>
                </div>
            </div>
            <br>

            <div class="row mt-3 ">
                <table class="table table-bordered table-responsive text-center" id="TableHeader">
                    <thead>
                        <tr>
                            <th></th>
                            <th>အဆိုပြုချက်ပါ</th>
                            <th>ယခု </th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>နိုင်ငံခြားမတည်ငွေရင်းယူလာမည့်ကာလ</td>
                            <td>{{ $date }}</td>
                            <td>{{ en2mmNumber(\Carbon\Carbon::parse($foreignCapital->CapitalBroughtDateFrom)->format('d-m-Y')) }}
                                မှ
                                {{ en2mmNumber(\Carbon\Carbon::parse($foreignCapital->CapitalBroughtDateTo)->format('d-m-Y')) }}
                                အထိ</td>
                        </tr>
                        <tr>
                            <td>နိုင်ငံခြားမတည်ငွေရင်းယူလာမည့်သက်တမ်း</td>
                            <td>{{ $year }}</td>

                            @if ($foreignCapital->capital_brought_year != null && $foreignCapital->capital_brought_month != null)
                                <td>{{ en2mmNumber($foreignCapital->capital_brought_year) }}နှစ်
                                    {{ en2mmNumber($foreignCapital->capital_brought_month) }}လ </td>
                            @elseif($foreignCapital->capital_brought_year != null && $foreignCapital->capital_brought_month == null)
                                <td>{{ en2mmNumber($foreignCapital->capital_brought_year) }}နှစ် </td>
                            @elseif($foreignCapital->capital_brought_year == null && $foreignCapital->capital_brought_month != null)
                                <td>{{ en2mmNumber($foreignCapital->capital_brought_month) }}လ</td>
                            @endif
                        </tr>
                        <tr>
                            <td>နိုင်ငံခြားမတည်ငွေရင်းပမာဏ</td>
                            <td>{{ en2mmNumber($foreignCapital->ApproveInvestAmountUSD) }} $</td>
                            <td>{{ en2mmNumber($foreignCapital->investAmountUSD) }}$ <span
                                    class="text-danger">({{ en2mmNumber($foreignCapital->ApproveInvestAmountUSD - $foreignCapital->investAmountUSD) }}$
                                    ထည့်ရန်ကျန်) </span> </td>
                        </tr>
                    </tbody>
                    <table>
                        <div class="mt-3">
                            <label>ထည့်ဝင်မှုပြီးစီးမှုရာခိုင်နှုန်း - <span class="text-danger">
                                    {{ en2mmNumber($foreignCapital->investmentRatio) }} %</span> </label>
                        </div>
                        <div class="mx-2 mt-3">
                            <h4 class="mb-4">Attachments</h4>
                            @foreach ($attaches as $attach)
                                <div class="row">
                                    <div class="col">
                                        <p>{{ $attach->attach_description->nameMM }}</p>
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
