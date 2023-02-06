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
                @if ($receiver != null && $receiver->SendTo != null)
                    {!! $receiver->SendTo !!}
                @else
                    <p style="margin-left:70px;">မန်နေဂျင်းဒါရိုက်တာ</p>
                    @if ($application_head->status_id == 9)
                        <p style="margin-left:70px;">{{ $application_head->CompanyName }}</p>
                    @else
                        <p style="margin-left:70px;">{{ $application_head->profile->CompanyName }}</p>
                    @endif
                @endif

                <div class="row">
                    <!-- <div class="col-md-2">
                      </div> -->
                    <div class="col-md-12">
                        <p style="display:inline-block;">အကြောင်းအရာ။</p>
                        <p style="display:inline-block;margin-left:40px;"><b>{{ $application_head->subject }}</b></p>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-2">
                    </div>
                    <div class="col-md-12">
                        <p style="display:inline-block;">ရည် ညွှန်း ချက်။</p>
                        @if ($receiver != null && $receiver->ApproveLetter != null)
                            <p style="display:inline-block;margin-left:35px;">{!! $receiver->ApproveLetter !!}</p>
                        @else
                            <p style="display:inline-block;margin-left:50px;">ကုမ္ပဏီ၏ <span class="finalApplyDate"></span>
                                ရက်စွဲပါစာအမှတ် {{ $application_head->ReferenceID }}</p>
                        @endif
                    </div>
                </div>

                <p style="display: inline-block;">၁။</p>
                <p style="display: inline-block;margin-left:5px;"><span class="ms-4">ကုမ္ပဏီ၏ အချက်အလက်များမှာ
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
                @if ($receiver != null && $receiver->Description != null)
                    <p>{!! $receiver->Description !!} </p>
                @else
                    <p>၂။ <span class="ms-4">
                            @if ($application_head->status_id == 9)
                                {{ $application_head->CompanyName }}
                            @else
                                {{ $application_head->profile->CompanyName }}
                            @endif
                            က ပြည်ပချေးငွေ ချေးယူခွင့်ပြုပါရန် ရည်ညွှန်းပါစာဖြင့် တင်ပြလာသည့်ကိစ္စနှင့်စပ်လျဉ်း၍
                            {{ $loanApproval->LoanOrganization }} ထံမှ အဆိုပြချက်တွင်
                            @if ($loanApproval->check_invest_amt_change == 1)
                                ပါဝင်
                            @else
                                ပါဝင်ခြင်းမရှိ
                            @endif သည့် Shareholder Loan အမေရိကန်ဒေါ်လာ
                            {{ $loanApproval->reply_usd_amt }} ကိုမြန်မာနိုင်ငံရင်းနှီးမြှုပ်နှံမှုဥပဒေပုဒ်မ ၅၇ နှင့်အညီ
                            ချေးယူခွင့်ပြုပါသည်။
                        </span></p>

                    <p>၃။ <span class="ms-4">ကုမ္ပဏီအနေဖြင့် အဆိုပြုချက်ပါပြည်ပချေးငွေ ဝင်ရောက်လာခြင်း၊ အရင်းနှင့်အတိုး
                            ပြန်လည်ပေးဆပ်ခြင်းတို့ ဆောင်ရွက်သည့်အခါတိုင်း ဘဏ်၏ Statements များ ပူးတွဲ၍
                            မြန်မာနိုင်ငံတော်ဗဟိုဘဏ်၊နိုင်ငံခြားသုံးငွေစီမံခန့်ခွဲမှုဌာနသို့ အချိန်နှင့်တစ်ပြေးညီ
                            တင်ပြသွားရန် အကြောင်းကြားပါသည်။
                        </span></p>
                @endif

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
                            @if ($receiver != null && $receiver->CopyTo != null)
                                <p class="ms-5">{!! $receiver->CopyTo !!} </p>
                            @else
                                <p class="ms-5">မြန်မာနိုင်ငံတော်ဗဟိုဘဏ်</p>
                                <p class="ms-5">ရန်ကုန်တိုင်းဒေသကြီးဉီးစီးမှုးရုံး ရင်းနှီးမြှုပ်နံမှုနှင့်
                                    ကုမ္ပဏီများညွှန်ကြားမှုဉီးစီးဌာန</p>
                                <p class="ms-5">ရုံးလက်ခံ</p>
                                <p class="ms-5">မျှောစာတွဲ </p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            <a href="{{ route('printLoanApproval', $application_head->id) }}" class="btn btn-primary my-5"
                style="margin-left:60px;" target="blank">Print</a>
        </div>
        <br><br><br>
    </div>

    <!-- ------------------------------------------------------------------------------------------------------------------------------ -->
@endsection
