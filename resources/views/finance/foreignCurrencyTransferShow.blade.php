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
                        <p class="mm">
                            ရက်စွဲ : <span id="date1"></span>
                        </p>
                        <p class="en">
                            Date : <span id="date2"></span>
                        </p>
                    </div>

                    <input type="text" hidden id="date_sourceID"
                        value="{{ \Carbon\Carbon::parse(now())->format('d-m-Y') }}" />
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
                        <p class="mm">အကြောင်းအရာ ။</p>
                        <p class="en">Subject :</p>
                    </div>
                    <div class="col-md-10">
                        <span style="line-height:200%;">
                            <strong>
                                <span class="mm">{{ $application_head->profile->CompanyName }} မှ
                                    {{ $application_head->subject }}</span>
                                <span class="en">In the case of {{ $application_head->profile->CompanyName }}'s motion to authorize the transfer of funds</span>
                            </strong>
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
                <div class="row mt-3">
                    <div class="col-md-12">
                        <h6> <b>
                            <span class="mm">ကုမ္ပဏီတင်ပြချက်</span>
                            <span class="en">Company Presentation</span>
                        </b> </h6>
                        <table class="table table-bordered text-center mt-3">
                            <thead>
                                <tr>
                                    <th><span class="mm">အမျိုးအစားများ</span> <span class="en">Categories</span>
                                    </th>
                                    <th><span class="mm">တင်သွင်းချက်</span> <span class="en">Apply Data</span></th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><span class="en">Type of foreign currency mentioned in original proposal</span>
                                        <span class="mm">မူလအဆိုပြုလွှာတွင်ဖော်ပြခဲ့သည့်နိုင်ငံခြားငွေအမျိုးအစား</span>
                                    </td>
                                    <td>{{ $foreignCurrency->currency->description }}({{ $foreignCurrency->currency->type }})
                                    </td>
                                </tr>
                                <tr>
                                    <td><span class="en">Source of income for the repatriation </span> <span
                                            class="mm">လွှဲပြောင်းမည့်နိုင်ငံခြားငွေရရှိမှုအရင်းအမြစ်</span></td>
                                    <td>{{ $foreignCurrency->incomeSource }}</td>
                                </tr>
                                <tr>
                                    <td><span class="en">Bank balance of the company </span> <span
                                            class="mm">ကုမ္ပဏီ၏ဘဏ်လက်ကျန်</span> </td>
                                    <td>{{ $foreignCurrency->bankBalance }}</td>
                                </tr>
                                <tr>
                                    <td><span class="en">Commercial operation date</span> <span
                                            class="mm">စီးပွားဖြစ်စတင်သည့်နေ့ရက်</span> </td>
                                    <td>{{ $foreignCurrency->commercialDate }}</td>
                                </tr>
                                <tr>
                                    <td><span class="en">Operation period of the business </span> <span
                                            class="mm">လုပ်ငန်း၏အကောင်အထည်ပေါ်မှုကာလ </span></td>
                                    <td>{{ $foreignCurrency->operationPeriod }}</td>
                                </tr>
                                <tr>
                                    <td><span class="en">Funds repatriation period</span> <span
                                            class="mm">နိုင်ငံခြားငွေ လွဲပြောင်းမည့်အချိန်ကာလ</span> </td>
                                    <td>{{ $foreignCurrency->repatriationPeriod }}</td>
                                </tr>
                                <tr>
                                    <td> <span class="en">Funds repatriation frequency</span> <span
                                            class="mm">နိုင်ငံခြားငွေ လွဲပြောင်းမည့်အကြိမ်အရေအတွက်</span> </td>
                                    <td>{{ $foreignCurrency->repatriationFrequency }}</td>
                                </tr>
                                <tr>
                                    <td> <span class="en">Resolution of company Board of Director Meeting</span> <span
                                            class="mm">BOD အစည်းအဝေးမှသဘောတူညီမှု</span> </td>
                                    <td>{{ $foreignCurrency->bod_accept == 1 ? 'YES' : 'NO' }}</td>
                                </tr>

                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col-md-12">
                        <b><span class="mm">ဘဏ္ဍာငွေအချက်အလက်</span><span class="en"> Budget Information</span></b>
                        <br>
                        <table class="table table-bordered text-center mt-2">
                            <thead>
                                <tr>
                                    <th><span class="mm">ဘဏ္ဍာနှစ်</span> <span class="en">Budget Year</span> </th>
                                    <th><span class="mm">အသားတင်အမြတ်/(အရှုံး)</span> <span class="en">Gross Profit
                                            And Loss</span> </th>
                                    <th><span class="mm">ချန်ထားအမြတ်ငွေ</span> <span class="en">Remain
                                            Profit</span> </th>
                                    <th><span class="mm">ငွေကြေးပုံစံ</span> <span class="en">Currency </span> </th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($budgetInfo as $result)
                                    <tr>
                                        <td>{{ $result->budgetYear }}</td>
                                        <td>{{ $result->gross }}</td>
                                        <td>{{ $result->remainProfit }}</td>
                                        <td>{{ $result->currency->type }}</td>
                                    </tr>
                                @empty
                                    <td class="text-center fw-bold text-secondary" style="height: 50px; vertical-align:middle;" colspan="9">No Data Added</td>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col-md-12">
                        <b> <span class="mm">နိုင်ငံခြားငွေလွှဲပြောင်းမှုနှင့်ပတ်သက်သည့်အချက်အလက်များ</span><span
                                class="en">Information related to foreign capital repatriation</span></b>
                        <br>
                        <table class="table table-bordered text-center mt-3">
                            <thead>
                                <tr>
                                    <th><span class="mm">အစုရှယ်ယာရှင်အမည်</span> <span class="en">Shareholder
                                            Name</span> </th>
                                    <th><span class="mm">အစုရှယ်ယာပိုင်ဆိုင်မှု</span> <span class="en"></span>
                                    </th>
                                    <th><span class="mm">အမြတ်ငွေဝေစု</span> <span class="en">Profit </span> </th>
                                    <th><span class="mm">ငွေကြေးပုံစံ</span> <span class="en">Currency </span> </th>
                                    <th> <span class="mm">လက်ခံမည့်နိုင်ငံ</span> <span class="en">Country of
                                            beneficiary</span> </th>
                                    <th> <span class="mm">ဘဏ်အမည်</span> <span class="en">Name of receiving
                                            bank</span> </th>
                                    <th> <span class="mm">လွှဲပြောင်းမည့်ဘဏ်အမည်</span> <span class="en">Name of
                                            bank to be transferred </span> </th>
                                    <th> <span class="mm">ဘဏ်စာရင်းအမှတ်</span> <span class="en">Bank Account
                                            No.</span> </th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($fundInfo as $result)
                                    <tr>
                                        <td>{{ $result->name }}</td>
                                        <td>{{ $result->ratio }}</td>
                                        <td>{{ $result->repatriateAmount }}</td>
                                        <td>{{ $result->currency->id }}</td>
                                        <td>{{ $result->beneficiary_country->CountryName }}</td>
                                        <td>{{ $result->receiver_bank }}</td>
                                        <td>{{ $result->transfer_bank }}</td>
                                        <td>{{ $result->bank_account_no }}</td>
                                    </tr>
                                @empty
                                    <td class="text-center fw-bold text-secondary" style="height: 50px; vertical-align:middle;" colspan="9">No Data Added</td>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                <h4 class="my-4">
                    <span class="mm">ဖိုင်တွဲများ</span>
                    <span class="en">Attachments</span>
                </h4>
                @foreach ($attaches as $attach)
                    <div class="row border-bottom p-2">
                        <div class="col">
                            <p class="en">{{ $attach->attach_description->name }}</p>
                            <p class="mm">{{ $attach->attach_description->nameMM }}</p>
                        </div>
                        <div class="col">
                            <a href="{{ route('file', $attach->path) }}" class="btn btn-outline-green">View</a>
                        </div>
                    </div>
                @endforeach
                <div class="row">
                    <div class="col-md-6" style="align">
                        @if ($application_head->status_id == 11)
                            <a href="{{ route('amendment.payment', $application_head->id) }}"class="btn btn-success">Make A
                                Payment</a>
                        @endif
                    </div>
                </div>
            </div>
            <div class=" d-flex justify-content-start mt-3">
                <a href="{{ route('home') }}" class="btn btn-outline-dark">Back</a>
            </div>

        </div>

    </div>
    </div>
    <!-- ------------------------------------------------------------------------------------------------------------------------------ -->
@endsection
