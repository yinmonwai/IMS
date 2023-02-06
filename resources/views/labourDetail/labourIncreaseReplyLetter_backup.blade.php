@extends('layouts.customLayout')

@section('navbar')
    <x-navbar />
@endsection

@section('content')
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



                    </div>
                    {{-- <div class="col-md-4 mr-5 col-sm-2 mt-4">
                    <p style="font-size: 18px; margin-top:20px; text-align:center; background-color: darkblue; color:white; padding:13px;"> {{$application_head->application_type->name}} </p>
                </div> --}}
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
                            <td>ခွင့်ပြုမိန့်/အတည်ပြုမိန့်<br>အမှတ် နှင့်ရက်စွဲ</td>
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
                            <td>{{ $application_head->business_activity->name }}</td>
                        </tr>
                        <tr style="height: 70px; vertical-align:start;">
                            <td>၈။</td>
                            <td colspan="2">အောက်ပါအတိုင်း ဝန်ထမ်းတိုးမြှင့်ခွင့်ပြုကြောင်း အကြောင်းကြားပါသည်။</td>
                            <td></td>
                        </tr>
                        <tr style="height: 100px; vertical-align:middle;">
                            <td colspan="3">
                                <table class="table table-inverse table-responsive table-borderless text-center"
                                    style="margin-left:20px;">
                                    <thead>
                                        <tr>
                                            <th>စဉ်</th>
                                            <th>ဝန်ထမ်း</th>
                                            <th>မူလအဆိုပြု</th>
                                            <th>ယခင်တိုးမြှင့်</th>
                                            <th>ယခုတိုးမြှင့်</th>
                                            <th>စုစုပေါင်း</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>(က)</td>
                                            <td>ပြည်ပ</td>
                                            <td id="foreignProposal"></td>
                                            <td id="foreignPreviouseIncrease"></td>
                                            <td id="foreignIncrease"></td>
                                            <td id="foreignTotal"></td>
                                        </tr>
                                        <tr>
                                            <td>(ခ)</td>
                                            <td>ပြည်တွင်း</td>
                                            <td id="localProposal"></td>
                                            <td id="localPreviouseIncrease"></td>
                                            <td id="localIncrease"></td>
                                            <td id="localTotal"></td>
                                        </tr>

                                    </tbody>
                                </table>
                            </td>
                        </tr>

                    </tbody>
                </table>

                <div class="mt-5 my-5">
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
                        <div class="col-md-2 text-center">
                            <span style="font-size:1.1em;">(အမည်၊ အတွင်းရေးမှူး)</span>
                        </div>
                    </div>
                </div>
                <div class="my-5">

                    <div class="row mt-3 ms-5">
                        <div class="col">
                            <p>မိတ္တူကို</p>
                            <p class="ms-5">ရုံးလက်ခံ</p>
                            <p class="ms-5">မျှောစာတွဲ</p>

                        </div>

                    </div>
                </div>
            </div>
            <a href="{{ route('labourIncrease.print', $application_head->id) }}" class="btn btn-primary my-5"
                style="margin-left:60px;" target="blank">Print</a>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        $(document).ready(function() {
            $('#foreignProposal').text(myanmarNumToWord.convertToBurmeseNumber({{ $proposalForeign }}) + ' ဦး');
            $('#foreignIncrease').text(myanmarNumToWord.convertToBurmeseNumber({{ $foreignIncreaseNow }}) + ' ဦး');
            $('#foreignPreviouseIncrease').text(myanmarNumToWord.convertToBurmeseNumber({{ $totalForeignInc }}) +
                ' ဦး');
            $('#foreignTotal').text(myanmarNumToWord.convertToBurmeseNumber({{ $totalForeign }}) + ' ဦး');

            $('#localPreviouseIncrease').text(myanmarNumToWord.convertToBurmeseNumber({{ $totalLocalInc }}) +
                ' ဦး');
            $('#localIncrease').text(myanmarNumToWord.convertToBurmeseNumber({{ $localIncreaseNow }}) + ' ဦး');
            $('#localProposal').text(myanmarNumToWord.convertToBurmeseNumber({{ $proposalLocal }}) + ' ဦး');
            $('#localTotal').text(myanmarNumToWord.convertToBurmeseNumber({{ $totalLocal }}) + ' ဦး');
        });
    </script>
@endsection
