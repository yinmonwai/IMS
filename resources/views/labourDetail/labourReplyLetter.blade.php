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
    <script src="{{ mix('js/customJSFiles/admins/replyLetter.js') }}"></script>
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

        <div id="NoteSheet" class="tabcontent mb-5">
            {{-- <div class="container">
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

                <input type="text" hidden id="applicantCount"
                    value="{{ $application_head->application_detail_labours->count() }}" />

                <input type="text" hidden id="final_Y"
                    value="{{ \Carbon\Carbon::parse($application_head->FinalApplyDate)->format('Y') }}" />
                <input type="text" hidden id="final_M"
                    value="{{ \Carbon\Carbon::parse($application_head->FinalApplyDate)->format('m') }}" />
                <input type="text" hidden id="final_D"
                    value="{{ \Carbon\Carbon::parse($application_head->FinalApplyDate)->format('d') }}" />

                <script type="text/javascript">
                    $(document).ready(function() {
                        var count = document.getElementById("applicantCount").value;
                        document.getElementById("count").innerHTML = uniConvert(count);
                    });
                </script>

                <div class="row mt-3">
                    <div class="col-md-6">
                        <p>တယ်လီဖုန်း&nbsp;- {{ $micInfo->phone }}</p>
                    </div>
                    <div class="col-md-6" style="text-align: right;">
                        <!-- <p style="margin-right:50px;" id="ApproveLetterNo"></p> -->
                        <p>စာအမှတ်၊ <span id="ApproveLetterNo"></span></p>

                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <p>ဖက်(စ်)&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;- {{ $micInfo->fax }}</p>
                    </div>
                    <div class="col-md-6" style="text-align: right;">
                        <p>ရက်စွဲ၊ <span id="ApproveDate"></span></p>
                    </div>
                </div> --}}

                <br>
                <p>သို့</p>
                <p style="margin-left:70px;">တာဝန်ခံအရာရှိ</p>
                <p style="margin-left:70px;">လူဝင်မှုကြီးကြပ်ရေးဦးစီးဌာန</p>

                <p style="margin-left:70px;">တာဝန်ခံအရာရှိ</p>
                <p style="margin-left:70px;">အလုပ်သမားညွှန်ကြားရေးဦးစီးဌာန</p>

                <div class="row">
                    <!-- <div class="col" style="width: 100px;">
                      </div> -->
                    <div class="col-md-12">
                        <p style="display:inline-block;">အကြောင်းအရာ။</p>
                        <p style="display:inline-block;margin-left:40px;"><b>နိုင်ငံခြားသားကျွမ်းကျင်သူ <span
                                    id="count"></span> ဦး ခန့်အပ်ခွင့်ပြုကြောင်း အကြောင်းကြားခြင်း</b></p>
                    </div>
                </div>

                <div class="row">
                    <!-- <div class="col-md-2">
                      </div> -->
                    <div class="col-md-12">
                        <p style="display:inline-block;">ရည် ညွှန်း ချက်။</p>

                        <p style="display:inline-block;margin-left:40px;">ကုမ္ပဏီ၏ <span class="finalApplyDate"></span>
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
                        <p> {{ $application_head->investment_type->descriptionNameMM }}</p>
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
                <br>

                <p style="display: inline;">၂၊၊</p>
                {{-- @if ($application_head->application_detail_labours->count() == 1)
            @foreach ($application_head->application_detail_labours as $ad)
              <p style="display: inline; margin-left:30px;"><span class="ms-2">ကုမ္ပဏီက ရည်ညွှန်းပါစာဖြင့် တင်ပြလာခြင်းအပေါ် {{$ad->nationality->NationalityName}} နိုင်ငံသား၊ {{$ad->LabourName}} (P.P No - {{$ad->PassportNo}})၊ {{$ad->position->PositionName}} ကို မြန်မာနိုင်ငံရင်းနှီးမြှုပ်နှံမှုဥပဒေ ပုဒ်မ ၅၁၊ ပုဒ်မခွဲ(က) နှင့်အညီ {{ $application_head->stay_extension->StayExtensionMM }} ခန့်အပ်ခွင့်ပြုကြောင်းနှင့် လိုအပ်သလို ဆက်လက်ဆောင်ရွက်နိုင်ရန် အကြောင်းကြားပါသည်။</span></p>
            @endforeach
          @else --}}
                <p style="display: inline; margin-left:30px;"><span class="ms-2">ကုမ္ပဏီက ရည်ညွှန်းပါစာဖြင့်
                        တင်ပြလာခြင်းအပေါ် မြန်မာနိုင်ငံရင်းနှီးမြှုပ်နှံမှုဥပဒေ ပုဒ်မ ၅၁၊ ပုဒ်မခွဲ(က) နှင့်အညီ
                        အောက်ပါနိုင်ငံခြားသားများကို ခန့်အပ်ခွင့်ပြုကြောင်းနှင့် လိုအပ်သလို ဆက်လက်ဆောင်ရွက်နိုင်ရန်
                        အကြောင်းကြားပါသည်-</span></p>
                {{-- @endif --}}
                <table class="table table-borderless {{-- {{$application_head->application_detail_labours->count() == 1 ? 'd-none':''}} --}}"
                    style="margin-left: 50px;margin-top:10px;border-color:white;">
                    <thead>
                        <tr>
                            <th>စဉ်</th>
                            <th>နိုင်ငံခြားသားအမည်</th>
                            <th>နိုင်ငံသား</th>
                            <th>ရာထူး</th>
                            {{-- <th>ရာထူးအသေးစိတ်</th> --}}
                            <th>နိုင်ငံကူးလက်မှတ် </th>
                            <th>ခန့်ထားမည့်ကာလ</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $i = 1;
                        @endphp

                        @foreach ($application_head->application_detail_labours as $ad)
                            <tr>
                                <td id="no{{ $i }}"></td>
                                <td>{{ $ad->LabourName }}</td>
                                <td>{{ $ad->nationality->NationalityName }}</td>
                                <td>{{ $ad->position->PositionName }}</td>
                                {{-- <td>{{ $ad->position_detail }}</td> --}}
                                <td>{{ $ad->PassportNo }}</td>
                                @if ($application_head->stay_extension != null)
                                    <td>{{ $application_head->stay_extension->StayExtensionMM }} </td>
                                @endif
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
                            @php
                                $i++;
                            @endphp
                        @endforeach
                    </tbody>
                </table>

                {{-- <div class="my-5 text-center" style="line-height:40px;">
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
                            <p class="ms-5">ရန်ကုန်တိုင်းဒေသကြီးဦးစီးမှူးရုံး၊ ရင်းနှီးမြှုပ်နှံမှုနှင့်
                                ကုမ္ပဏီများညွှန်ကြားမှုဦးစီးဌာန</p>

                            <p class="ms-5">{{ $application_head->CompanyName }}</p>
                            <p class="ms-5">ရုံးလက်ခံ</p>
                            <p class="ms-5">မျှောစာတွဲ</p>

                        </div>

                    </div>
                </div> --}}
            </div>
            {{-- <a href="{{ route('labour.print', $application_head->id) }}" class="btn btn-primary my-5"
                style="margin-left:60px;" target="blank">Print</a> --}}
            <a href="{{ route('home') }}" class="ms-3 btn btn-outline-danger">Cancel</a>
        </div>
    </div>

    <!-- ------------------------------------------------------------------------------------------------------------------------------ -->
@endsection

@section('scriptsAdmin')
@endsection
