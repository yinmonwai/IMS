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
            border: 1px solid black;
        }
    </style>
    <div class="container" style="margin-top: 100px;">

        <div id="NoteSheet" class="tabcontent mb-5">
            <div class="container">
                <div class="row">
                    <div class="col-md-4 col-sm-2">
                        <img src="{{ asset('images/MIC-Logo.png') }}" height="150" style="margin: 25px 15px 20px 70px;">
                    </div>
                    <div class="col-md-5 text-center col-sm-7 mt-5" style="font-size: 17px;">
                        <p style="font-size: 25px;">ပြည်ထောင်စုသမ္မတမြန်မာနိုင်ငံတော်</p>
                        <p style="font-size: 25px;">မြန်မာနိုင်ငံရင်းနှီးမြှုပ်နှံမှုကော်မရှင်</p>
                        <p style="font-size: 20px;">အမှတ်(၁)၊သစ္စာလမ်း၊ရန်ကင်းမြို့နယ်၊ရန်ကုန်မြို့</p>
                    </div>
                    <div class="col-md-3 col-sm-2">
                        <!-- <p style="font-size: 17px; margin-top:70px; text-align:center;  padding:13px;"> MIC Work Permit </p> -->
                        <p style="font-size: 17px; margin-top:40px;margin-left:50px; text-align:center;  padding:13px;"> MIC
                            Work Permit </p>

                    </div>
                </div>

                <input type="text" hidden id="approveLetterNo_sourceID"
                    value="{{ $application_head->ApprovedLetterNo }}" />

                <input type="text" hidden id="approveDate_Y"
                    value="{{ \Carbon\Carbon::parse($application_head->ApprovedDate)->format('Y') }}" />
                <input type="text" hidden id="approveDate_M"
                    value="{{ \Carbon\Carbon::parse($application_head->ApprovedDate)->format('m') }}" />
                <input type="text" hidden id="approveDate_D"
                    value="{{ \Carbon\Carbon::parse($application_head->ApprovedDate)->format('d') }}" />

                <input type="text" hidden id="permit_Y"
                    value="{{ \Carbon\Carbon::parse($application_head->PermitDate)->format('Y') }}" />
                <input type="text" hidden id="permit_M"
                    value="{{ \Carbon\Carbon::parse($application_head->PermitDate)->format('m') }}" />
                <input type="text" hidden id="permit_D"
                    value="{{ \Carbon\Carbon::parse($application_head->PermitDate)->format('d') }}" />

                <script>
                    $(document).ready(function() {
                        var letter = @json($letter_head);
                        //console.log(letter);

                        var al = document.getElementById("approveLetterNo_sourceID").value;

                        var year = document.getElementById("approveDate_Y").value;
                        var month = document.getElementById("approveDate_M").value;
                        var day = document.getElementById("approveDate_D").value;
                        var day = day.replace(/^0+/, '');

                        var y = document.getElementById("permit_Y").value;
                        var m = document.getElementById("permit_M").value;
                        var m = m.replace(/^0+/, '');
                        var d = document.getElementById("permit_D").value;
                        var d = d.replace(/^0+/, '');

                        document.getElementById("ApproveLetterNo").innerHTML = letter + uniConvert(al);

                        document.getElementById("ApproveDate").innerHTML = uniConvert(year) + " ခုနှစ်၊ " + MonthNameMM(month) +
                            " " + uniConvert(day) + " ရက်";

                        document.getElementById("PermitDate").innerHTML = "(" + uniConvert(d) + "-" + uniConvert(m) + "-" +
                            uniConvert(y) + ")";
                    });

                    function MonthNameMM(n) {
                        switch (n) {
                            case '01':
                                return "ဇန်နဝါရီလ"
                                break;
                            case '02':
                                return "ဖေဖော်ဝါရီလ"
                                break;
                            case '03':
                                return "မတ်လ"
                                break;
                            case '04':
                                return "ဧပရယ်လ"
                                break;
                            case '05':
                                return "မေလ"
                                break;
                            case '06':
                                return "ဇွန်လ"
                                break;
                            case '07':
                                return "ဇူလိုင်လ"
                                break;
                            case '08':
                                return "ဩဂုတ်လ"
                                break;
                            case '09':
                                return "စက်တင်ဘာလ"
                                break;
                            case '10':
                                return "အောက်တိုဘာလ"
                                break;
                            case '11':
                                return "နိုဝင်ဘာလ"
                                break;
                            case '12':
                                return "ဒီဇင်ဘာလ"
                                break;
                        }
                    }
                </script>

                <table class="mt-5 table table-inverse table-responsive table-borderless"
                    style="margin-left: 60px;font-size:1.1em;">
                    <thead>
                        <tr>
                            <th width="5%"></th>
                            <th width="20%"></th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr style="height: 70px; vertical-align:start;">
                            <td>၁။</td>
                            <td>ခွင့်ပြုစာအမှတ်</td>
                            <td id="ApproveLetterNo"></td>
                        </tr>
                        <tr style="height: 70px; vertical-align:start;">
                            <td>၂။</td>
                            <td>ခွင့်ပြုရက်စွဲ</td>
                            <td id="ApproveDate"></td>
                        </tr>
                        <tr style="height: 70px; vertical-align:start;">
                            <td>၃။</td>
                            <td>ကုမ္ပဏီအမည်</td>
                            <td>{{ $application_head->CompanyName }}</td>
                        </tr>
                        <tr style="height: 70px; vertical-align:start;">
                            <td>၄။</td>
                            <td>ခွင့်ပြုမိန့်၊ အတည်ပြုမိန့်<br>အမှတ် နှင့် ရက်စွဲ</td>
                            <td>{{ $application_head->PermitNo }} <span id="PermitDate"></span></td>
                        </tr>
                        <tr style="height: 70px; vertical-align:start;">
                            <td>၅။</td>
                            <td>ရင်းနှီးမြှုပ်နှံမှုပုံစံ</td>
                            <td>{{ $application_head->InvestmentType }}</td>
                        </tr>
                        <tr style="height: 70px; vertical-align:start;">
                            <td>၆။</td>
                            <td>လုပ်ငန်းတည်နေရာ</td>
                            <td>{{ $application_head->LocalAddress }}</td>
                        </tr>
                        <tr style="height: 70px; vertical-align:start;">
                            <td>၇။</td>
                            <td>လုပ်ငန်းအမျိုးအစား</td>
                            <td>{{ $application_head->business_activity->nameMM }}</td>
                        </tr>
                        <tr style="height: 70px; vertical-align:start;">
                            <td>၈။</td>
                            <td colspan="2">နိုင်ငံခြားသားကျွမ်းကျင်သူ၏အချက်အလက်များ</td>
                            <td></td>
                        </tr>

                        <tr style="height: 100px; vertical-align:middle;">
                            <td colspan="3">
                                <table class="table table-inverse table-responsive table-borderless text-center"
                                    style="margin-left:35px;">
                                    <thead>
                                        <tr>
                                            <th>စဉ်</th>
                                            <th>အမည်</th>
                                            <th>နိုင်ငံကူးလက်မှတ်အမှတ်</th>
                                            <th>နိုင်ငံသား</th>
                                            <th>ရာထူး</th>
                                            <th>ခန့်ထားမည့်ကာလ</th>

                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php
                                            $i = 1;
                                        @endphp

                                        @foreach ($application_details as $ad)
                                            {{-- <h1>{{$vd->visa_detail_attachments}}</h1> --}}
                                            <tr>
                                                <td class="" style="width:60px;" id="no{{ $i }}"></td>
                                                <td>{{ $ad->LabourName }}</td>
                                                <td>{{ $ad->PassportNo }}</td>
                                                <td>{{ $ad->nationality->NationalityName }}</td>
                                                <td>{{ $ad->position->PositionName }}</td>
                                                <td>{{ $application_head->stay_extension->StayExtensionMM }} </td>

                                                <script type="text/javascript">
                                                    var i = <?php echo $i; ?>;
                                                    $('#no' + i + '').text(MMWord(i));

                                                    function MMWord(n) {
                                                        switch (n) {
                                                            case 1:
                                                                return "(က)"
                                                                break;
                                                            case 2:
                                                                return "(ခ)"
                                                                break;
                                                            case 3:
                                                                return "(ဂ)"
                                                                break;
                                                            case 4:
                                                                return "(ဃ)"
                                                                break;
                                                            case 5:
                                                                return "(င)"
                                                                break;

                                                        }
                                                    }
                                                </script>
                                            </tr>
                                        @endforeach

                                    </tbody>
                                </table>
                            </td>
                        </tr>
                        <tr style="height: 80px; vertical-align:middle;">
                            <td>၉။</td>
                            <td colspan="2">မြန်မာနိုင်ငံရင်းနှီးမြှုပ်နှံမှုဥပဒေပုဒ်မ ၅၁(က) နှင့်အညီ
                                ခန့်ထားခွင့်ပြုပါသည်။</td>
                            <td></td>
                        </tr>

                    </tbody>
                </table>

                <div class="my-5">
                    <div class="row mt-3">
                        <div class="col">

                        </div>

                    </div>
                    <div class="row">
                        <div class="col">

                        </div>
                        <div class="col-md-2 text-center">
                            <span style="font-size: 1.1em;">ဥက္ကဋ္ဌ(ကိုယ်စား)</span>

                        </div>
                    </div>

                    <div class="row">
                        <div class="col">

                        </div>
                        <div class="col-md-2 text-center mt-3">
                            <span style="font-size: 1.1em;">(အမည်၊ အတွင်းရေးမှူး)</span>
                        </div>
                    </div>
                </div>
                <div class="my-5">
                    <div class="row mt-3 ms-5">
                        <div class="col">
                            <p>ဖြန့်ဝေခြင်း</p>
                            <p class="ms-5">လူဝင်မှုကြီးကြပ်ရေးနှင့် ပြည်သူ့အင်အားဝန်ကြီးဌာန</p>
                            <p class="ms-5">အလုပ်သမားဝန်ကြီးဌာန</p>
                            <p class="ms-5">ညွှန်ကြားရေးမှူးချုပ်၊ လူဝင်မှုကြီးကြပ်ရေးဦးစီးဌာန</p>
                            <p class="ms-5">ညွှန်ကြားရေးမှူးချုပ်၊ အလုပ်သမားညွှန်ကြားရေးဦးစီးဌာန</p>
                            <p class="ms-5">ဌာနဆိုင်ရင်ပူးပေါင်းလုပ်ငန်းအဖွဲ့</p>
                            <p class="ms-5">ရန်ကုန်တိုင်းဒေသကြီး ဦးစီးမှူးရုံး၊ ရင်းနှီးမြှုပ်နှံမှုနှင့်ကုမ္ပဏီများ
                                ညွှန်ကြားမှုဦးစီးဌာန</p>
                        </div>

                    </div>
                    <div class="row mt-3 ms-5">
                        <div class="col">
                            <p>မိတ္တူကို</p>
                            <p class="ms-5">ရုံးလက်ခံ</p>
                            <p class="ms-5">မျှောစာတွဲ</p>

                        </div>

                    </div>
                </div>
            </div>
            <a href="{{ route('labour.print', $application_head->id) }}" class="btn btn-primary my-5"
                style="margin-left:60px;" target="blank">Print</a>
        </div>
    </div>

    <!-- ------------------------------------------------------------------------------------------------------------------------------ -->
@endsection

@section('scriptsAdmin')
@endsection
