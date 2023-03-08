@extends('layouts.customLayout')


@section('navbar')
    <x-navbar />
@endsection


@section('content')
    <script src="{{ asset('js/customJSFiles/amend/amendReplyLetter.js') }}"></script>
    <script src="https://unpkg.com/myanmar-num-to-word@latest"></script>
    <script>
        $(document).ready(function() {
            var extendYear = document.getElementById("extendYear").value;
            var extendMonth = document.getElementById("extendMonth").value;
            $('.extendYear').text(myanmarNumToWord.convertToBurmeseNumber(extendYear));
            $('.extendMonth').text(myanmarNumToWord.convertToBurmeseNumber(extendMonth));
        });
    </script>
    <!-- ---------------------------------------------------------------------------------------------------------------------------- -->
    <style>
        .tabcontent {
            padding: 6px 12px;
            border: 1px solid #ccc;
            width: 80%;
            margin: auto;
        }
        .content {
            padding: 6px 0px;
            width: 80%;
            margin: auto;
        }
    </style>
    <?php
    function en2mmNumber($content)
    {
        $en = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];
        $my = ['၀', '၁', '၂', '၃', '၄', '၅', '၆', '၇', '၈', '၉'];

        return str_replace($en, $my, (string) $content);
    }
    ?>
{{-- Card Amend --}}
<div class="tab content">
    <button class="tablinks notesheet btn btn-primary" onclick="openCity(event, 'NoteSheet')" id="defaultOpen"
        style="opacity: 0.8; border-radius:0;">Applied Letter</button>
    {{-- <button class="tablinks replyletter btn btn-primary" onclick="openCity(event, 'ReplyLetter')" style="opacity: 0.8; border-radius:0; margin-left:-6px;">Reply Letter</button> --}}
    <button class="tablinks AmendCard btn btn-primary" onclick="openCity(event, 'AmendCard')"
        style="opacity: 0.8; border-radius:0; margin-left:-6px;">Approved Letter</button>
</div>
<div id="NoteSheet" class="tabcontent mb-3">
    @include('applyFormShow.showForm')
</div>
<div id="AmendCard" class="tabcontent mb-3 position-relative" style="">
    <div class="container" style="line-height: 30px;">
        @if ($application_head->PermitDate == null)
            <input type="text" hidden id="permit_Y"
                value="{{ \Carbon\Carbon::parse($profile->PermitDate)->format('Y') }}" />
            <input type="text" hidden id="permit_M"
                value="{{ \Carbon\Carbon::parse($profile->PermitDate)->format('m') }}" />
            <input type="text" hidden id="permit_D"
                value="{{ \Carbon\Carbon::parse($profile->PermitDate)->format('d') }}" />
        @else
            <input type="text" hidden id="permit_Y"
                value="{{ \Carbon\Carbon::parse($application_head->PermitDate)->format('Y') }}" />
            <input type="text" hidden id="permit_M"
                value="{{ \Carbon\Carbon::parse($application_head->PermitDate)->format('m') }}" />
            <input type="text" hidden id="permit_D"
                value="{{ \Carbon\Carbon::parse($application_head->PermitDate)->format('d') }}" />
        @endif
        <input type="text" hidden id="approve_Y"
            value="{{ \Carbon\Carbon::parse($application_head->ApprovedDate)->format('Y') }}" />
        <input type="text" hidden id="approve_M"
            value="{{ \Carbon\Carbon::parse($application_head->ApprovedDate)->format('m') }}" />
        <input type="text" hidden id="approve_D"
            value="{{ \Carbon\Carbon::parse($application_head->ApprovedDate)->format('d') }}" />

        <input type="text" hidden id="meeting_Y"
            value="{{ \Carbon\Carbon::parse($application_head->meetingDate)->format('Y') }}" />
        <input type="text" hidden id="meeting_M"
            value="{{ \Carbon\Carbon::parse($application_head->meetingDate)->format('m') }}" />
        <input type="text" hidden id="meeting_D"
            value="{{ \Carbon\Carbon::parse($application_head->meetingDate)->format('d') }}" />

        @php
            $extendYear = 0;
            $extendMonth = 0;
            if ($foreignCapital->capital_brought_year) {
                $extendYear = $foreignCapital->capital_brought_year;
            }
            if ($foreignCapital->capital_brought_month) {
                $extendMonth = $foreignCapital->capital_brought_month;
            }
        @endphp
        <input type="text" hidden id="extendYear" value="{{ $extendYear }}" />
        <input type="text" hidden id="extendMonth" value="{{ $extendMonth }}" />
        <div style="display: flex;justify-content: center;">
            <img src="{{ asset('images/mm.png') }}" height="170">
        </div>


        <div class="text-center mb-5" style="font-size:19px;">
            <p class="headfont">{{ $micInfo->government }}</p>
            <p class="headfont"><b>{{ $micInfo->minestry }}</b></p>
            <p style="headfont"><b><span id="permitDate"></span>ပါ @if ($profile->formOfInvestment == 'Permit')
                        ခွင့်ပြုမိန့်
                    @else
                        အတည်ပြုမိန့်
                    @endif အမှတ်
                    {{ $application_head->PermitNo == null ? $profile->PermitNo : $application_head->PermitNo }} တွင်
                    ပြင်ဆင်ချက်</b></p>
            <p class="headfont"><b>
                    {{ $profile->CompanyName }}
                </b>
            </p>
        </div>

        <div style="padding-left:5%;" class="fSize">
            <p style="display: inline-block;">၁။</p>
            <p style="display: inline-block;margin-left:20px;"><span class="ms-4">
                    ကုမ္ပဏီအချက်အလက်ကို အောက်ပါအတိုင်း ပြောင်းလဲပြင်ဆင်လိုက်သည်-</span></p>
        </div>

        <div style="padding-left: 10%;" class="fSize">
            <table style="line-height:40px;">
                <tr style="margin-left: 30px;">
                    <td style="width:400px;"><span
                            style="margin-left: 13px;"><b>(ဈ)နိုင်ငံခြားမတည်ငွေရင်းယူဆောင်လာရမည့်ကာလ</b></span></td>
                    <td><span style="margin-left: 10px;">
                            {{ $permit }} +
                            @if ($extendYear != 0 && $extendMonth != 0)
                                <span class="extendYear"></span> နှစ် <span class="extendMonth"> </span>လ
                            @elseif($extendYear != 0 && $extendMonth == 0)
                                <span class="extendYear"></span> နှစ်
                            @elseif($extendYear == 0 && $extendMonth != 0)
                                <span class="extendMonth"> </span> လ
                            @endif
                            (
                            {{ en2mmNumber(\Carbon\Carbon::parse($foreignCapital->CapitalBroughtDateFrom)->format('d-m-Y')) }}
                            မှ
                            {{ en2mmNumber(\Carbon\Carbon::parse($foreignCapital->CapitalBroughtDateTo)->format('d-m-Y')) }}
                            အထိ )
                        </span></td>
                </tr>
            </table>
        </div>

        <div style="padding-left: 5%;" class="fSize">
            <p style="display: inline-block;">၂။</p>
            <p style="display: inline-block;margin-left:20px;"><span class="ms-4">ကုမ္ပဏီအနေဖြင့်
                    မူလကော်မရှင်ဆုံးဖြတ်ချက်တွင် ဖော်ပြထားသည့် စည်းကမ်းသတ်မှတ်ချက် များနှင့်အညီလိုက်နာဆောင်‌ရွက်ရမည်။
                </span></p>
        </div>

        <div style="padding-left: 5%;" class="fSize">
            <p style="margin-left:63px;">
                <span><b>မှတ်ချက်။</b></span><span style="margin-left: 27px"> ({{ $application_head->meetingTimes }})
                    ကြိမ်မြောက်မြန်မာနိုင်ငံရင်းနှီးမြှုပ်နှံမှုကော်မရှင်အစည်းအဝေးဆုံးဖြတ်ချက်<br><span
                        id="meetingDate" style="margin-left: 97px;"></span>။</span></span>
            </p>
        </div>
        <div class="my-5 text-center fSize" style="line-height:40px;">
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
        <div class="my-2 fSize" style="padding-left: 5%;">
            <div class="row ms-2">
                <div class="col">

                    <p class="ms-5">ရက်စွဲ၊ <span id="approveDate"></span> </p>
                    <p class="ms-5">နေရာ၊ ရန်ကုန်မြို့ </p>

                </div>

            </div>
        </div>
    </div>
    <a href="{{ route('printForeignCapitalExtend', $application_head->id) }}" class="btn btn-primary my-5"
        style="margin-left:60px;" target="blank">Print
    </a>
</div>
<div class=" d-flex justify-content-start content mb-5">
    <a href="{{ route('home') }}" class="btn btn-outline-dark">Back</a>
</div>
<script>
    function openCity(evt, cityName) {
        var i, tabcontent, tablinks;
        tabcontent = document.getElementsByClassName("tabcontent");
        for (i = 0; i < tabcontent.length; i++) {
            tabcontent[i].style.display = "none";
        }
        tablinks = document.getElementsByClassName("tablinks");
        for (i = 0; i < tablinks.length; i++) {
            tablinks[i].className = tablinks[i].className.replace(" active", "");
        }
        document.getElementById(cityName).style.display = "block";
        evt.currentTarget.className += " active";
    }
    document.getElementById("defaultOpen").click();

</script>
@endsection
