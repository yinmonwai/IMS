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
                            ရက်စွဲ : <span id="date1"></span>
                        </p>
                    </div>

                    <input type="text" hidden id="date_sourceID"
                        value="{{ \Carbon\Carbon::parse(now())->format('d-m-Y') }}" />
                    <script>
                        $(document).ready(function() {
                            var dd = document.getElementById("date_sourceID").value;

                            document.getElementById("date1").innerHTML = uniConvert(dd);
                        });
                    </script>
                </div>

                <div class="row mt-3">
                    <div class="col-md-2">
                        <p><span class="en">Subject :</span><span class="mm">အကြောင်းအရာ ။</span></p>
                    </div>
                    <div class="col-md-10">
                        <span style="line-height:200%;">
                            <strong>{{ $application_head->profile->CompanyName }} မှ
                                {{ $application_head->subject }}</strong>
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
                        <h6> <b> <span class="mm">ကုမ္ပဏီတင်ပြချက်</span> <span class="en">Company Amendment</span></b> </h6>
                        <table class="table table-bordered text-center mt-3">
                            <thead>
                                <tr>
                                    <th rowspan="2" style="width: 20%">
                                        <span class="mm">အမျိုးအစား</span> <span class="en">Categories</span>
                                    </th>
                                    <th rowspan="1" colspan="3" style="width: 40%">
                                        <span class="mm">မူလထည့်ဝင်မှုပုံစံ</span> <span class="en">Original
                                            Investment Plan</span>
                                    </th>
                                    <th rowspan="1" colspan="3" style="width: 40%">
                                        <span class="mm">ပြင်ဆင်မည့်ထည့်ဝင်မှုပုံစံ</span> <span
                                            class="en">Investment Plan to be Change</span>
                                    </th>

                                </tr>
                                <tr>
                                    <th colspan="1">
                                        <span class="mm">မြန်မာကျပ်ငွေပမာဏ </span> <span class="en">Total Amount in
                                            MMK </span>
                                    </th>
                                    <th colspan="1">
                                        <span class="mm">အမေရိကန်ဒေါ်လာပမာဏ</span> <span class="en">Total Amount in
                                            USD</span>
                                    </th>
                                    <th colspan="1">
                                        <span class="mm">စုစုပေါင်းပမာဏ

                                            {{ $capital->currency_id == 1 ? '(ဒေါ်လာ)' : '(မြန်မာကျပ်)' }} </span> <span
                                            class="en">Total Amount
                                            {{ $capital->currency_id == 1 ? '(In USD)' : '(In MMK)' }} </span>
                                    </th>
                                    <th colspan="1">
                                        <span class="mm">မြန်မာကျပ်ငွေပမာဏ </span> <span class="en">Total Amount in
                                            Myanmar</span>
                                    </th>
                                    <th colspan="1">
                                        <span class="mm">အမေရိကန်ဒေါ်လာပမာဏ </span> <span class="en">Total Amount in
                                            Myanmar</span>
                                    </th>
                                    <th colspan="1">
                                        <span class="mm">စုစုပေါင်းပမာဏ
                                            {{ $capital->currency_id == 1 ? '(ဒေါ်လာ)' : '(မြန်မာကျပ်)' }} </span> <span
                                            class="en">Total Amount
                                            {{ $capital->currency_id == 1 ? '(In USD)' : '(In MMK)' }} </span>
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>

                                    <td> <span class="mm">ငွေသား </span> <span class="en">Cash and
                                            Equivalents</span> </td>
                                    <td>{{ $capitalHistory->cashMMK }}</td>
                                    <td>{{ $capitalHistory->cashUSD }}</td>
                                    <td>{{ $capitalHistory->cashTotal }}</td>
                                    <td>{{ $capital->cashMMK }}</td>
                                    <td>{{ $capital->cashUSD }}</td>
                                    <td>{{ $capital->cashTotal }}</td>
                                </tr>
                                <tr>
                                    <td> <span class="mm">စက်ပစ္စည်းများ နှင့် စက်ကိရိယာများ</span> <span
                                            class="en"> Machinery and Equipment</span></td>
                                    <td>{{ $capitalHistory->machineMMK }}</td>
                                    <td>{{ $capitalHistory->machineUSD }}</td>
                                    <td>{{ $capitalHistory->machineTotal }}</td>
                                    <td>{{ $capital->machineMMK }}</td>
                                    <td>{{ $capital->machineMMK }}</td>
                                    <td>{{ $capital->machineTotal }}</td>
                                </tr>
                                <tr>
                                    <td> <span class="mm">ကုန်ကြမ်းပစ္စည်းများ</span> <span class="en"> Raw
                                            Materials</span></td>
                                    <td>{{ $capitalHistory->rawMMK }}</td>
                                    <td>{{ $capitalHistory->rawUSD }}</td>
                                    <td>{{ $capitalHistory->rawTotal }}</td>
                                    <td>{{ $capital->rawMMK }}</td>
                                    <td>{{ $capital->rawUSD }}</td>
                                    <td>{{ $capital->rawTotal }}</td>
                                </tr>
                                <tr>
                                    <td> <span class="mm">ဆောက်လုပ်ရေးသုံးပစ္စည်းများ</span> <span
                                            class="en">Construction Materials</span> </td>
                                    <td>{{ $capitalHistory->constructionMMK }}</td>
                                    <td>{{ $capitalHistory->constructionUSD }}</td>
                                    <td>{{ $capitalHistory->constructionTotal }}</td>
                                    <td>{{ $capital->constructionMMK }}</td>
                                    <td>{{ $capital->constructionUSD }}</td>
                                    <td>{{ $capital->constructionTotal }}</td>
                                </tr>
                                <tr>
                                    <td> <span class="mm">စက်တပ်ယာဉ်များ</span> <span class="en">Vehicles</span>
                                    </td>
                                    <td>{{ $capitalHistory->vehicleMMK }}</td>
                                    <td>{{ $capitalHistory->vehicleUSD }}</td>
                                    <td>{{ $capitalHistory->vehicleTotal }}</td>
                                    <td>{{ $capital->vehicleMMK }}</td>
                                    <td>{{ $capital->vehicleUSD }}</td>
                                    <td>{{ $capital->vehicleTotal }}</td>
                                </tr>
                                <tr>
                                    <td> <span class="mm">မြေ/ အဆောက်အဦးငှားရမ်းခ သို့မဟုတ် တန်ဖိုး</span> <span
                                            class="en">Land and Building</span></td>
                                    <td>{{ $capitalHistory->buildingMMK }}</td>
                                    <td>{{ $capitalHistory->buildingUSD }}</td>
                                    <td>{{ $capitalHistory->buildingTotal }}</td>
                                    <td>{{ $capital->buildingMMK }}</td>
                                    <td>{{ $capital->buildingUSD }}</td>
                                    <td>{{ $capital->buildingTotal }}</td>
                                </tr>
                                <tr>
                                    <td> <span class="mm">ပရိဘောဂနှင့် လုပ်ငန်းသုံးပစ္စည်းများ</span> <span
                                            class="en">Furniture and Fixtures</span> </td>
                                    <td>{{ $capitalHistory->furnitureMMK }}</td>
                                    <td>{{ $capitalHistory->furnitureUSD }}</td>
                                    <td>{{ $capitalHistory->furnitureTotal }}</td>
                                    <td>{{ $capital->furnitureMMK }}</td>
                                    <td>{{ $capital->furnitureUSD }}</td>
                                    <td>{{ $capital->furnitureTotal }}</td>
                                </tr>
                                <tr>
                                    <td> <span class="mm">တီထွင်မှု ပိုင်ဆိုင်ခွင့် ၊ စက်မှုဒီဇိုင်း၊ ကုန်အမှတ်တံဆိပ်၊
                                            မူပိုင်ခွင့်
                                            စသည်တို့အပါအဝင်ဥပဒေများအရအသိဉာဏ်ဆိုင်ရာပစ္စည်းများကိုတန်ဖိုးဖြတ်နိုင်သောအခွင့်အရေးများ
                                            (intellectual property rights) ၏ တန်ဖိုးပမာဏ</span> <span
                                            class="en">Itellectual property rights under any laws</span> </td>
                                    <td>{{ $capitalHistory->intellectualUSD }}</td>
                                    <td>{{ $capitalHistory->intellectualMMK }}</td>
                                    <td>{{ $capitalHistory->intellectualTotal }}</td>
                                    <td>{{ $capital->intellectualMMK }}</td>
                                    <td>{{ $capital->intellectualUSD }}</td>
                                    <td>{{ $capital->intellectualTotal }}</td>
                                </tr>

                                @foreach ($otherCapitalHistory as $otherCapHistory)
                                    @foreach ($otherCapital as $otherCap)
                                        @if ($otherCapHistory->other_proposal_capital_id === $otherCap->other_proposal_capital_id)
                                            <tr>
                                                <td>{{ $otherCapHistory->other_capital->description }} </td>
                                                <td>{{ $otherCapHistory->otherMMK }}</td>
                                                <td>{{ $otherCapHistory->otherUSD }}</td>
                                                <td>{{ $otherCapHistory->otherTotal }}</td>
                                                <td>{{ $otherCap->otherMMK }}</td>
                                                <td>{{ $otherCap->otherUSD }}</td>
                                                <td>{{ $otherCap->otherTotal }}</td>
                                            </tr>
                                        @endif
                                    @endforeach
                                @endforeach
                                @foreach ($otherCapital as $otherCap)
                                    @if ($otherCap->description)
                                        <tr>
                                            <td>{{ $otherCap->description }} </td>
                                            <td>-</td>
                                            <td>-</td>
                                            <td>-</td>
                                            <td>{{ $otherCap->otherMMK }}</td>
                                            <td>{{ $otherCap->otherUSD }}</td>
                                            <td>{{ $otherCap->otherTotal }}</td>
                                        </tr>
                                    @endif
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                <h4 class="my-4">Attachments</h4>
                @foreach ($attaches as $attach)
                    <div class="row border-bottom p-2">
                        <div class="col">
                            <p>{{ $attach->attach_description->name }}</p>
                        </div>
                        <div class="col">
                            <a href="{{ URL::to($attach->path) }}" class="btn btn-outline-green">View</a>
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
            <div class="mt-3">
                <a href="{{ url()->previous() }}" class="btn btn-success px-4">Back</a>
            </div>
        </div>
        
    </div>
    </div>
    <script src="{{ asset('js/customJSFiles/amend/increaseInvPeriod.js') }}"></script>
    <!-- ------------------------------------------------------------------------------------------------------------------------------ -->
@endsection
