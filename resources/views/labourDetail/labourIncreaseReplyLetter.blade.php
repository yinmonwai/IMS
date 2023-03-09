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
    <script src="{{ asset('js/customJSFiles/admins/replyLetter.js') }}"></script>
    <style>
        .tabcontent {
            padding: 12px 40px;
            border: 1px solid black;
        }

        .headfont {
            font-size: 20px;
        }

        p {
            font-size: 18px;
        }
    </style>
    <div class="container" style="margin-top: 100px;">

        <div id="NoteSheet" class="tabcontent">
            <div class="container">
                <div class="row">
                    <div class="col-md-3 col-sm-2">
                        <img src="{{ asset('images/MIC-Logo.png') }}" height="170">
                    </div>
                    <div class="col-md-6 text-center col-sm-7 mt-5" style="font-size:18px;">
                        <p class="headfont">{{ $micInfo->government }}</p>
                        <p class="headfont"><b>{{ $micInfo->minestry }}</b></p>
                        <p class="headfont">{{ $micInfo->address }}</p>
                    </div>
                </div>
                <input type="text" hidden id="approveLetterNo" value="{{ $letter_head }}" />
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

                <input type="text" hidden id="final_Y"
                    value="{{ \Carbon\Carbon::parse($application_head->FinalApplyDate)->format('Y') }}" />
                <input type="text" hidden id="final_M"
                    value="{{ \Carbon\Carbon::parse($application_head->FinalApplyDate)->format('m') }}" />
                <input type="text" hidden id="final_D"
                    value="{{ \Carbon\Carbon::parse($application_head->FinalApplyDate)->format('d') }}" />

                <div class="row mt-2">
                    <div class="col-md-6">
                        <p>တယ်လီဖုန်း&nbsp;-{{ $micInfo->phone }}</p>
                    </div>
                    <div class="col-md-6" style="text-align: right;">
                        <p style="margin-right:50px;">စာအမှတ်၊<span id="ApproveLetterNo"></span></p>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <p>ဖက်(စ်)&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;-{{ $micInfo->fax }}</p>
                    </div>
                    <div class="col-md-6" style="text-align: right;">
                        <p style="margin-right:50px;">ရက်စွဲ၊ <span id="ApproveDate"></span></p>
                    </div>
                </div>
                <br>
                <p>သို့</p>
                <p style="margin-left:70px;">မန်နေဂျင်းဒါရိုက်တာ</p>
                @if ($application_head->status_id == 9)
                    <p style="margin-left:70px;">{{ $application_head->CompanyName }}</p>
                @else
                    <p style="margin-left:70px;">{{ $application_head->profile->CompanyName }}</p>
                @endif

                <div class="row">
                    <!-- <div class="col-md-2">
                      </div> -->
                    <div class="col-md-12">
                        <p style="display:inline-block;">အကြောင်းအရာ။</p>

                        <p style="display:inline-block;margin-left:40px;"><b>ဝန်ထမ်းတိုးမြှင့်ခွင့်ပြုကြောင်း
                                အကြောင်းကြားခြင်း</b></p>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-2">
                    </div>
                    <div class="col-md-12">
                        <p style="display:inline-block;">ရည် ညွှန်း ချက်။</p>

                        <p style="display:inline-block;margin-left:50px;">ကုမ္ပဏီ၏ <span class="finalApplyDate"></span>
                            ရက်စွဲပါစာ {{ $application_head->ReferenceID }}</p>
                    </div>
                </div>

                <p style="display: inline-block;">၁။</p>
                <p style="display: inline-block;margin-left:20px;"><span class="ms-4">ကုမ္ပဏီ၏ အချက်အလက်များမှာ
                        အောက်ပါအတိုင်းဖြစ်ပါသည်-</span></p>

                <div class="row" style="margin-left: 28px;">
                    <div class="col-md-3">
                        <p style="margin-left:20px;">(က) ကုမ္ပဏီအမည်</p>
                    </div>
                    <div class="col-md-9">
                        <p> {{ $application_head->CompanyName }} </p>
                    </div>

                    <div class="col-md-3">
                        <p style="margin-left:20px;">(ခ) ခွင့်ပြုမိန့်/အတည်ပြုမိန့် <br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;အမှတ်
                            နှင့် ရက်စွဲ</p>
                    </div>
                    <div class="col-md-9">
                        <p> {{ $application_head->PermitNo }} <span id="PermitDate"></span></p>
                    </div>

                    <div class="col-md-3">
                        <p style="margin-left:20px;">(ဂ) ရင်းနှီးမြှုပ်နှံမှုပုံစံ</p>
                    </div>
                    <div class="col-md-9">
                        <p> {{ $application_head->InvestmentType }}</p>
                    </div>

                    <div class="col-md-3">
                        <p style="margin-left:20px;">(ဃ) လုပ်ငန်းတည်နေရာ</p>
                    </div>
                    <div class="col-md-9">
                        <p> {{ $application_head->LocalAddress }}</p>
                    </div>

                    <div class="col-md-3">
                        <p style="margin-left:20px;">(င) လုပ်ငန်းအမျိုးအစား</p>
                    </div>
                    <div class="col-md-9">
                        <p> {{ $application_head->status_id == 9 ? $application_head->business_activity->nameMM : '' }}</p>
                    </div>
                </div>

                <p style="display: inline-block;">၂။ </p>
                <p style="display: inline-block;margin-left:15px;"><span class="ms-4">ကုမ္ပဏီက ရည်ညွှန်းပါစာဖြင့်
                        တင်ပြလာခြင်းအပေါ် အောက်ပါအတိုင်း ဝန်ထမ်းတိုးမြှင့် ခွင့်ပြုကြောင်းအကြောင်းကြားပါသည်-</span></p>
                <table class="table table-borderless" style="margin-left: 32px;border-color:white;">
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
                            <td>ပြည်တွင်း</td>
                            <td id="localProposal"></td>
                            <td id="localPreviouseIncrease"></td>
                            <td id="localIncrease"></td>
                            <td id="localTotal"></td>
                        </tr>
                        <tr>
                            <td>(ခ)</td>
                            <td>ပြည်ပ</td>
                            <td id="foreignProposal"></td>
                            <td id="foreignPreviouseIncrease"></td>
                            <td id="foreignIncrease"></td>
                            <td id="foreignTotal"></td>
                        </tr>
                    </tbody>
                </table>

                <div class="my-5 text-center" style="line-height:40px;">
                    <div class="row mt-3">
                        <div class="col">

                        </div>
                        <div class="col-md-3">
                            <img src="#" width="100">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col">

                        </div>
                        <div class="col-md-3">
                            <span>{{ $micInfo->adminPosition }}</span>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col">

                        </div>
                        <div class="col-md-3">
                            <span>({{ $micInfo->adminName }})</span>
                        </div>
                    </div>
                </div>
                <div class="my-5">
                    <div class="row mt-3 ms-2">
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
            <a href="{{ url()->previous() }}" class="ms-3 btn btn-outline-danger">Cancel</a>
        </div>
    </div>

    <!-- ------------------------------------------------------------------------------------------------------------------------------ -->
@endsection
@section('scripts')
    <script>
        $(document).ready(function() {

            let foreignIncreaseNow = {{ $foreignIncreaseNow }};
            let localIncreaseNow = {{ $localIncreaseNow }};

            let totalLocalInc = {{ $totalLocalInc }};
            let totalForeignInc = {{ $totalForeignInc }};
            if (foreignIncreaseNow == 0) {
                $('#foreignIncrease').text('-');
            } else {
                $('#foreignIncrease').text(myanmarNumToWord.convertToBurmeseNumber({{ $foreignIncreaseNow }}) +
                    ' ဦး');
            }
            if (localIncreaseNow == 0) {
                $('#localIncrease').text('-');
            } else {
                $('#localIncrease').text(myanmarNumToWord.convertToBurmeseNumber({{ $localIncreaseNow }}) + ' ဦး');
            }

            if (totalLocalInc == 0) {
                $('#localPreviouseIncrease').text('-');
            } else {
                $('#localPreviouseIncrease').text(myanmarNumToWord.convertToBurmeseNumber({{ $totalLocalInc }}) +
                    ' ဦး');

            }
            if (totalForeignInc == 0) {
                $('#foreignPreviouseIncrease').text('-');
            } else {
                $('#foreignPreviouseIncrease').text(myanmarNumToWord.convertToBurmeseNumber(
                    {{ $totalForeignInc }}) + ' ဦး');
            }

            $('#foreignProposal').text(myanmarNumToWord.convertToBurmeseNumber({{ $proposalForeign }}) + ' ဦး');
            $('#foreignTotal').text(myanmarNumToWord.convertToBurmeseNumber({{ $totalForeign }}) + ' ဦး');

            $('#localProposal').text(myanmarNumToWord.convertToBurmeseNumber({{ $proposalLocal }}) + ' ဦး');
            $('#localTotal').text(myanmarNumToWord.convertToBurmeseNumber({{ $totalLocal }}) + ' ဦး');
        });
    </script>
@endsection
