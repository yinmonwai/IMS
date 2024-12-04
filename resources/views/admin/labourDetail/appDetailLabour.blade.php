@extends('layouts.adminLayout')
@section('content')
    <script type="text/javascript" src="{{ asset('wintouni/tlsDebug.js') }}"></script>
    <script type="text/javascript" src="{{ asset('wintouni/tlsMyanmarConverter.js') }}"></script>
    <script type="text/javascript" src="{{ asset('wintouni/tlsMyanmarConverterData.js') }}"></script>
    <script src="{{ asset('js/tinymce/js/tinymce/tinymce.min.js') }}"></script>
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

        .center-column {
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .tox-promotion-link {
            display: none !important;
        }
    </style>
    <div class="" style="margin-top: 100px;">
        <div class="tab">
            <button class="tablinks notesheet btn btn-primary" onclick="openCity(event, 'NoteSheet')" id="defaultOpen"
                style="opacity: 0.8; border-radius:0;">Note Sheet</button>
            <button class="tablinks replyletter btn btn-primary" onclick="openCity(event, 'ReplyLetter')"
                style="opacity: 0.8; border-radius:0; margin-left:-6px;">Reply Letter</button>
            <a href="{{asset('/files/BO16.docx')}}" target="blank" class="btn btn-warning text-white "  style="opacity: 0.8; border-radius:0; margin-left:-6px;">BO16 Template</a>
        </div>

        <div id="NoteSheet" class="tabcontent mb-5">
            @if (session()->has('message'))
                <div class="alert alert-danger">
                    {{ session()->get('message') }}
                </div>
            @endif
            <div class="d-xl-flex justify-content-between align-items-start">
                <p class="mt-3 mb-2 ml-2">ရုံးတွင်းစာအကျဉ်းချုပ် <br>သို့မဟုတ် စာကြမ်းရေးရန်အတွက်</p>
            </div>

            <div class="container">
                <div class="row">
                    <div class="col-md-9">

                    </div>

                    <div class="col-md-3">
                        <p class="d-flex justify-content-end">
                            ရက်စွဲ : <span id="date1"></span>
                        </p>
                    </div>

                </div>

                <div class="row mt-3">
                    <div class="col-md-2">
                        <p>အကြောင်းအရာ ။</p>
                    </div>
                    <div class="col-md-10">
                        <span style="line-height:200%;">
                            <strong>{{ $application_head->profile->CompanyName }} က
                                {{ $application_head->subject }}</strong>
                        </span>
                    </div>

                    <div class="col-12 mt-3">
                        <table class="">
                            <tbody>
                                <tr class="lh-lg">
                                    <td>၁။</td>
                                    <td> ကုမ္ပဏီအမည်</td>
                                    <td class="ps-4"><span
                                              class="pe-3">-</span> {{ $application_head->profile->CompanyName }}</td>
                                </tr>
                                <tr class="lh-lg">
                                    <td>၂။</td>
                                    <td>ရင်းနှီးမြှုပ်နှံမှုပုံစံ</td>
                                    <td class="ps-4"><span
                                              class="pe-3">-</span> {{ $application_head->profile->investment_type->descriptionNameMM }}</td>
                                </tr>
                                <tr class="lh-lg">
                                    <td>၃။</td>
                                    <td>လုပ်ငန်းအမျိုးအစား</td>
                                    <td class="ps-4"><span
                                              class="pe-3">-</span> {{ $application_head->profile->BusinessTypeDes }}</td>
                                </tr>
                                <tr class="lh-lg">
                                    <td>၄။</td>
                                    <td>ခွင့်ပြုမိန့်/အတည်ပြုမိန့်အမှတ်နှင့်ရက်စွဲ</td>
                                    <td class="ps-4">
                                        <span class="pe-3">-</span>
                                        {{ en2mm($application_head->profile->PermitNo) }}
                                        <span>
                                            {{$application_head->profile->PermitDate ? '( '.en2mm(DateTime::createFromFormat('Y-m-d',  $application_head->profile->PermitDate)->format('d-m-Y')).')' : ''}}
                                        </span>
                                    </td>
                                </tr>

                                <tr class="lh-lg">
                                    <td>၅။</td>
                                    <td>ရင်းနှီးမြှုပ်နှံသည့်အရပ်ဒေသ</td>
                                    <td class="ps-4"><span
                                              class="pe-3">-</span> {{ $application_head->permit_land->LandName }}</td>

                                </tr>
                                <tr class="lh-lg">
                                    <td>၆။</td>
                                    <td>စုစုပေါင်းရင်းနှီးမြုပ်နှံမှုပမာဏ(ကျပ်)</td>
                                    <td class="ps-4">
                                        <span class="pe-3">-</span> {{ $application_head->profile->capital->TotalProposalInvestmentAmount ? $application_head->profile->capital->TotalProposalInvestmentAmount : 'မရှိပါ။' }}
                                        {{-- {{ $application_head->profile->capital->total_currency_id == 2 ? 'MMK' : 'USD' }} --}}
                                    </td>
                                </tr>
                                <tr class="lh-lg">
                                    <td>၇။</td>
                                    <td>တည်ဆောက်ရေးကာလ</td>
                                    <td class="ps-4">
                                        <span class="pe-3">-</span>
                                        @if ($finalYears == null && $finalMonths == null && $totalDays == null)
                                            မရှိသေးပါ။
                                        @else
                                            @if ($finalMonths != 0)
                                                {{ en2mm($finalYears) }}နှစ်၊
                                            @else
                                                {{ en2mm($finalYears) }}နှစ်
                                            @endif
                                            @if ($finalMonths != 0)
                                                {{ en2mm($finalMonths) }}လ၊
                                            @endif
                                            @if ($totalDays != 0)
                                                {{ en2mm($totalDays) }}ရက်
                                            @endif
                                            ({{ en2mm($formattedConstructionDate) }} အထိ)
                                        @endif
                                    </td>
                                </tr>
                                <tr class="lh-lg">
                                    <td>၈။</td>
                                    <td>စီးပွားဖြစ်စတင်သောနေ့</td>
                                    <td class="ps-4">
                                        <span class="pe-3">-</span>
                                         {{ $application_head->user->profile->CommercialDate ? en2mm(DateTime::createFromFormat('Y-m-d', $application_head->user->profile->CommercialDate)->format('d-m-Y')) : 'စီးပွားဖြစ်စတင်ခြင်းမရှိသေးပါ။' }}
                                    </td>
                                </tr>
                                <tr class="lh-lg">
                                    <td>၉။</td>
                                    <td>ရင်းနှီးမြုပ်နှံမှုသက်တမ်း</td>
                                    <td class="ps-4">
                                        <span class="pe-3">-</span>
                                        @if ($finalInvYears == null && $finalInvMonths == null && $invDays == null)
                                            မရှိသေးပါ။
                                        @else
                                            @if ($finalInvMonths != 0)
                                                {{ en2mm($finalInvYears) }}နှစ်၊
                                            @else
                                                {{ en2mm($finalInvYears) }}နှစ်
                                            @endif
                                            @if ($finalInvMonths != 0)
                                                {{ en2mm($finalInvMonths) }}လ၊
                                            @endif
                                            @if ($invDays != 0)
                                                {{ en2mm($invDays) }}ရက်
                                            @endif
                                            ({{ en2mm($formattedInvestmentDate) }} အထိ)
                                        @endif
                                    </td>
                                </tr>
                                <tr class="lh-lg">
                                    <td>၁၀။</td>
                                    <td>သုံးလပတ်တင်ပြခြင်း (ရှိ/မရှိ)</td>
                                    <td class="ps-4"><span
                                              class="pe-3">-</span> ရှိပါသည်။</td>
                                </tr>
                                <tr class="lh-lg">
                                    <td>၁၁။</td>
                                    <td>ယာယီရပ်/ အပြီးရပ် တင်ပြထားခြင်း (ရှိ/မရှိ)</td>
                                    @if (!$labourDetail)
                                        <td class="ps-4">
                                            <span class="pe-3">-</span> <span class="text-danger"> အချက်အလက်မရှိပါ။</span>
                                        </td>
                                    @else
                                        @if ($labourDetail->final == 0)
                                            <td class="ps-4">
                                                <span class="pe-3">-</span> မရှိပါ။
                                            </td>
                                        @else
                                            <td class="ps-4">
                                                <span class="pe-3">-</span> ရှိပါသည်။
                                            </td>
                                        @endif
                                    @endif
                                    {{-- @if($applicationHead->application_detail_labours->final==0)
                                        <td class="ps-4">
                                            <span class="pe-3">-</span> မရှိပါ။
                                        </td>
                                    @else
                                        <td class="ps-4">
                                            <span class="pe-3">-</span> ရှိပါသည်။
                                        </td>
                                    @endif --}}
                                </tr>
                                <tr class="lh-lg">
                                    <td>၁၂။</td>
                                    <td>အမည်မည်းစာရင်းတွင်ပါဝင်ခြင်း (ရှိ/မရှိ)</td>
                                    @if (!$labourDetail)
                                        <td class="ps-4">
                                            <span class="pe-3">-</span> <span class="text-danger"> အချက်အလက်မရှိပါ။</span>
                                        </td>
                                    @else
                                        @if ($labourDetail->blacklist == 0)
                                            <td class="ps-4">
                                                <span class="pe-3">-</span> မရှိပါ။
                                            </td>
                                        @else
                                            <td class="ps-4">
                                                <span class="pe-3">-</span> ရှိပါသည်။
                                            </td>
                                        @endif
                                    @endif
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <br>

                <div class="main">
                    <p class="mt-1" style="font-weight: bold;">စိစစ်တင်ပြချက်</p>
                    <div class="row">
                        <div style="width: 5%">၁။</div>
                        <div style="width: 95%">အောက်ပါအတိုင်း စိစစ်တင်ပြပါသည်။</div>
                    </div>
                    <div class="d-flex mt-4" style="width: 95%; margin-left: auto;">
                        <p class="me-2">(က)</p>
                        <div>
                            <p>ခန့်ထားမည့် နိုင်ငံခြားသား၏ အချက်အလက်များမှာအောက်ပါအတိုင်းဖြစ်ပါသည် - </p>
                            <table class="table table-bordered table-responsive text-center w-100" id="TableHeader">
                                <thead>
                                    <tr>
                                        <th>စဉ်</th>
                                        <th>ခန့်ထားမည့်<br>နိုင်ငံခြားသား<br>အမည်</th>
                                        <th>နိုင်ငံကူးလက်မှတ်</th>
                                        <th>နိုင်ငံကူးလက်မှတ်<br>သက်တမ်း ကုန်ဆုံးမည့်နေ့</th>
                                        <th>နေထိုင်ခွင့်<br>သက်တမ်း ကုန်ဆုံးမည့်နေ့</th>
                                        <th>ပညာအရည်အချင်း</th>
                                        <th>မြန်မာနိုင်ငံသို့<br>ရောက်ရှိသည့်နေ့</th>
                                        <th>တင်ပြသည့်နေ့</th>
                                        <th>ခန့်ထားမည့်ကာလ</th>
                                        <th>ဖိုင်တွဲများ</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        $i = 1;
                                    @endphp
                                    @if (count($application_head->application_detail_labours) != 0)
                                        @foreach ($application_head->application_detail_labours as $ad)
                                            <tr>
                                                <td class="col">{{ $i++ }}</td>
                                                <td class="col">
                                                    <a
                                                        href="{{ route('applicantDetail', $ad->id) }}"><u>{{ $ad->LabourName }}</u></a>
                                                </td>
                                                <td class="col">{{ $ad->PassportNo }}</td>
                                                <td class="col">
                                                    {{ en2mm(\Carbon\Carbon::parse($ad->PassportExpireDate)->format('d-m-Y')) }}</td>
                                                <td class="col">
                                                    {{ en2mm(\Carbon\Carbon::parse($ad->StayExpireDate)->format('d-m-Y')) }}</td>
                                                <td class="col">
                                                    {{-- <span>{{ $ad->education->education_background }}</span> --}}
                                                    @foreach ($ad->education as $education)
                                                            {{-- {{ $education->education_background?->edubackground }} of --}}
                                                            {{ $education->degreeName }},
                                                            {{-- {{ $education->certificateNumber }}, --}}
                                                            {{ $education->major }},
                                                            {{$education->InstitutionName}},
                                                            {{-- {{ $education->certificateNo }} --}}
                                                            @if ($loop->iteration < count($ad->education))
                                                                <hr>
                                                            @endif
                                                    @endforeach
                                                </td>
                                                @php
                                                    $arrivalAddOneMonth = \Carbon\Carbon::parse($ad->ArrivalDate)->addMonths(1);
                                                    $applyDate = \Carbon\Carbon::parse($application_head->FirstApplyDate);

                                                @endphp

                                                <td>{{ en2mm(\Carbon\Carbon::parse($ad->ArrivalDate)->format('d-m-Y')) }}
                                                </td>

                                                <td class="{{ $arrivalAddOneMonth < $applyDate ? 'text-danger' : '' }}">
                                                    {{ en2mm(\Carbon\Carbon::parse($application_head->FirstApplyDate)->format('d-m-Y')) }}
                                                </td>
                                                <td class="{{ $arrivalAddOneMonth < $applyDate ? 'text-danger' : '' }}">
                                                    {{$ad->working_year ? en2mm($ad->working_year). 'နှစ်' : ''}} {{$ad->working_month ? en2mm($ad->working_month).'လ' :''}}
                                                </td>
                                                <td>
                                                    <a data-toggle="modal" id="attachBtn" data-target="#attachModal"
                                                        data-attr="{{ route('appDetailLabourAttach', $ad->id) }}"
                                                        title="show" class="btn btn-sm btn-outline-primary"> ...
                                                    </a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="d-flex mt-4" style="width: 95%; margin-left: auto;">
                        <p class="me-2">(ခ)</p>
                        <div class="w-100">
                            <p>အဆိုပြုချက် နှင့် ခန့်ထားပြီး ပြည်တွင်း ပြည်ပ ဝန်ထမ်း စာရင်းမှာအောက်ပါအတိုင်းဖြစ်ပါသည် - </p>
                            <div>
                                <table class="table table-bordered table-responsive text-center w-100" id="TableHeader">
                                    <thead>
                                        <tr>
                                            <th>စဉ်</th>
                                            <th>ဝန်ထမ်း</th>
                                            <th>မူလ</th>
                                            <th>တိုးမြှင့်</th>
                                            <th>စုစုပေါင်း</th>
                                            <th>ခန့်ထားပြီး</th>
                                            <th>ခန့်ရန်ကျန်</th>
                                            <th>ခန့်ထားမှုအချိုး</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>(၁)</td>
                                            <td>ပြည်ပ</td>
                                            <td class="foreignProposal"></td>
                                            <td class="foreignIncrease"></td>
                                            <td class="foreignTotal"></td>
                                            <td>
                                                @if ($application_head->status_id == 9)
                                                    <span class="foreignAppointed"></span>
                                                @else
                                                    <a href="" class="foreignAppointed" data-bs-toggle="modal"
                                                    data-bs-target="#modal-appointed"></a>
                                                @endif
                                            </td>
                                            <td class="foreignAppointedLeft"></td>
                                            <td class='foreignRatio'></td>
                                        </tr>
                                        <tr>
                                            <td>(၂)</td>
                                            <td>ပြည်တွင်း</td>
                                            <td class="localProposal"></td>
                                            <td class="localIncrease"></td>
                                            <td class="localTotal"></td>
                                            <td>
                                                @if ($application_head->status_id == 9)
                                                    <span class="localAppointed"></span>
                                                @else
                                                    <a href="" class="localAppointed" data-bs-toggle="modal"
                                                    data-bs-target="#local-modal-appointed"></a>
                                                @endif
                                            <td class="localAppointedLeft"></td>
                                            <td class="localRatio"></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="mt-4" style="width: 95%; margin-left: auto;">
                        <div class="d-flex">
                            <span class="me-2">(ဂ)</span>
                            <p class="me-2 d-inline">ခန့်အပ်ခွင့်တင်ပြလာသော နိုင်ငံခြားသားဝန်ထမ်းကို
                                ဆန့်ကျင်ဘက်သတင်းစောင့်ကြည့်လေ့လာရေး အဖွဲ့မှ စီစစ်ပြီးဖြစ်ပါကြောင်းနှင့်
                                ပြည်ထောင်စုဝန်ကြီးရုံးသို့ စိစစ်တင်ပြခဲ့ရာ ဆက်လက်ဆောင်ရွက်ရန် မှတ်ချက်ပြုထားပါသည်။</p>
                        </div>
                        <div class="w-full">
                            <h6 style="font-weight: bold;">ဖိုင်တွဲများ</h6>
                        </div>
                        <div class="mt-4 row">
                            @if ($labourDetail)
                                @if ($labourDetail->LastQuarterlyReportAttach)
                                    <div class="pb-3  d-flex col align-items-start justify-content-between col-md-6">
                                        <p><span class="en">Last Quarterly Report</span><span class="mm">နောက်ဆုံးတင်ပြခဲ့သည့် သုံးလပတ်အစီရင်ခံစာ</span></p>
                                        <a href="{{ route('file', $labourDetail->LastQuarterlyReportAttach) }}"
                                            class="btn btn-outline-green">View</a>
                                    </div>
                                @endif
                                @if ($labourDetail->CompanyExtractAttach)
                                    <div class="pb-3  d-flex col align-items-start justify-content-between col-md-6">
                                        <p><span class="en">Extract Form</span><span class="mm">Extract Form</span></p>
                                        <a href="{{ route('file', $labourDetail->CompanyExtractAttach) }}"
                                            class="btn btn-outline-green">View</a>
                                    </div>
                                @endif
                            @endif
                            <div class="pb-3 d-flex col align-items-start justify-content-between col-md-6">
                                <p>
                                    <span class="en">Permit/Endorsement/Decision(Including Previous Amendments of Permit/Endorsement)</span>
                                    <span class="mm">ခွင့်ပြုမိန့်၊ အတည်ပြုမိန့် နှင့် ဆုံးဖြတ်ချက်စာရွက်စာတမ်း</span>
                                </p>
                                @if ($file)
                                    <a class="btn btn-outline-green" href="{{route('file', $file->FilePath) }}" target="_blank">
                                        View
                                    </a>
                                @else
                                    <span class="text-secondary">No Attachment</span>
                                @endif
                            </div>
                            <div class="pb-3 d-flex col align-items-start justify-content-between col-md-6">
                                <p><span class="en">Delegate Attachment</span><span class="mm">ကိုယ်စားလှယ်လွှဲစာ</span></p>
                                @if ($labourDetail)
                                    @if ($labourDetail->delegate_att)
                                        <a class="btn btn-outline-green" href="{{route('file', $labourDetail->delegate_att) }}" target="_blank">
                                            View
                                        </a>
                                    @endif
                                @else
                                    <span class="text-secondary">No Attachment</span>
                                @endif
                            </div>
                            {{-- <div class="pb-3  d-flex col align-items-start justify-content-between col-md-6">
                                <p><span class="en">Current Appointed Labour Local Attachment</span><span class="mm">လက်ရှိခန့်ထားပြီးပြည်တွင်းဝန်ထမ်းစာရင်း</span></p>
                                @if ($labourDetail)
                                    @if ($labourDetail->CurrentAppointedLabourLocal)
                                        <a href="{{ route('file', $labourDetail?->CurrentAppointedLabourLocal) }}"
                                            class="btn btn-outline-green">View</a>
                                    @endif
                                @else
                                    <span class="text-secondary">No Attachment</span>
                                @endif
                            </div> --}}
                        </div>
                        @foreach ($custom_remarks as $custom_remark)
                        <div class="d-flex">
                            <div class="me-2 d-inline mb-auto">
                                <p style="color: green; display: inline;">{{ $custom_remark->admin->UserName }}</p>
                                <p style="color: blue; display: inline;">({{ formatDateMM($custom_remark->date) }})</p>
                                {!! $custom_remark->remark !!}
                            </div>
                        </div>
                        <hr>
                        @endforeach
                    </div>
                </div>

                <x-appointed-labour-list-modal :appointedLabourOpening="$appointedLabourOpening" :applicationHead="$applicationHead" />
                <x-local-appointed-labour-list-modal :proposalLocalAppointed="$proposalLocalAppointed" />

                <br>

                <!-- attach modal -->
                <div class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" id="attachModal" tabindex="-1" role="dialog" aria-labelledby="attachModalLabel"
                    aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered" role="document">
                        <div class="modal-content">

                            <div class="modal-body" id="attachBody">
                                <div>
                                    <!-- the result to be displayed apply here -->
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- form Id (outbox, inprocess, turndown, reject) not allow to show  --}}
                <form action="{{ route('applicationSend') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="w-full">
                        <h6 class="mb-3" style="font-weight: bold;">စိစစ်တင်ပြချက် ထပ်တိုး</h6>
                        <textarea id="custom_remark" name="custom_remark"></textarea>
                    </div>
                    <input type="hidden" name="application_head_id" value="{{ $application_head->id }}">


                    {{-- Check List | only show for assign and reapply state(case officer) --}}
                    {{-- <div class="{{($formId > 1) ? 'd-none':''}}"> --}}
                    {{-- <div class="mt-3 {{ Auth::user()->id == $application_head->caseOfficer_id ? '' : 'd-none' }}"
                        style="margin-top: 5px;">
                        @foreach ($checklists as $cl)
                            <input type="checkbox" id="check{{ $cl->id }}" name="checkList{{ $cl->id }}"
                                value="{{ $cl->id }}" class="mb-3">
                            <label for="check{{ $cl->id }}" class="mb-3">
                                {{ $cl->checklist }}
                            </label>
                            <br>
                        @endforeach
                    </div> --}}
                    {{-- </div> --}}

                    {{-- Selected Check List --}}
                    {{-- hide from assign and reapply state --}}
                    {{-- <div class="mt-3 {{ $application_head->status_id <= 2 || $application_head->status_id == 10 ? 'd-none' : '' }}"
                        style="margin-top: 5px;">

                        @foreach ($selectedLists as $sl)
                            @if ($sl->isChecked == 1)
                                <input type="checkbox" id="check1" checked disabled>
                                <label for="check1" class="mb-3">
                                    {{ $sl->app_type_checklist->checklist }}
                                </label>
                                <br>
                            @else
                                <input type="checkbox" id="check1" disabled>
                                <label for="check1" class="mb-3 text-danger">
                                    {{ $sl->app_type_checklist->checklist }}
                                </label>
                                <br>
                            @endif
                        @endforeach
                    </div> --}}

                    <div class="container-fluid mt-5" style="border-bottom: 1px solid lightgrey;">

                        @for ($i = 1; $i <= $application_head->InvestorApplyTimes; $i++)
                            @php
                                $remarks = DB::select(DB::raw("SELECT remarks.*, a1.UserName as a1_name,a2.UserName as a2_name, r1.RankNameMM as r1_name, r2.RankNameMM as r2_name FROM remarks left join admins as a1 on remarks.fromAdmin_id=a1.id left join admins as a2 on remarks.toAdmin_id=a2.id left join ranks as r1 on remarks.fromRank_id=r1.id left join ranks as r2 on remarks.toRank_id=r2.id  WHERE remarks.applicationHead_id = $application_head->id and remarks.ApplyTimes = $i"));
                            @endphp
                            @foreach ($remarks as $r)
                                <div class="container-fluid mt-5" style="border-bottom: 1px solid lightgrey;">
                                    <div class="row">
                                        <div class="col-md-2">

                                        </div>
                                        <div class="col-md-4">
                                            <p style="text-decoration: underline;">
                                                @if ($loop->first || $r->fromRank_id == 2)
                                                    ရေးသွင်းသူ
                                                @elseif ($r->fromRank_id != 2 && $r->fromRank_id < 5)
                                                    ကြီးကြပ်သူ
                                                @elseif ($r->fromRank_id == 5)
                                                    စိစစ်သူ
                                                @endif
                                            </p>
                                        </div>
                                        <div class="col-md-4">
                                            <p style="text-decoration: underline;">
                                                @if ($r->toRank_id == 5)
                                                    စိစစ်သူ
                                                @elseif ($r->toRank_id != 2 && $r->toRank_id < 5)
                                                    ကြီးကြပ်သူ
                                                @else
                                                    ရေးသွင်းသူ
                                                @endif
                                            </p>
                                        </div>
                                    </div>

                                    <div class="row mt-3">
                                        <div class="col-md-2">
                                            အမည် -
                                        </div>
                                        <div class="col-md-4">
                                            <p>{{ $r->a1_name }}</p>
                                        </div>
                                        <div class="col-md-4">
                                            <p>{{ $r->a2_name }}</p>
                                        </div>
                                    </div>

                                    <div class="row mt-3">
                                        <div class="col-md-2">
                                            ရာထူး -
                                        </div>
                                        <div class="col-md-4">
                                            <p>{{ $r->r1_name }}</p>
                                        </div>
                                        <div class="col-md-4">
                                            <p>{{ $r->r2_name }}</p>
                                        </div>
                                    </div>

                                    <div class="row mt-3">
                                        <div class="col-md-2">
                                            မှတ်ချက် -
                                        </div>
                                        <div class="col-md-10">
                                            <p>{{ $r->comment }}</p>
                                        </div>
                                    </div>
                                    @php
                                        $remark_attachs = DB::table('remark_attachments')
                                            ->where('remark_id', $r->id)
                                            ->get();
                                    @endphp

                                    <div class="row mt-4">
                                        @foreach ($remark_attachs as $ra)
                                            <div class="col-md-3">
                                                {{ $ra->description }}
                                            </div>
                                            <div class="col-md-3">
                                                <a href="{{ route('file', $ra->path) }}" class="btn btn-outline-green">View</a>
                                            </div>
                                        @endforeach
                                    </div>

                                    <div class="row mt-3 mb-2">
                                        <div class="col-10">
                                            <small style="color: blue;">Sent :
                                                {{ Carbon\Carbon::parse($r->created_at)->format('d M Y H:i:s') }}</small>
                                        </div>
                                        {{-- <div class="col {{($formId > 1) ? 'd-none':''}}">
                    <a class="btn btn-sm rounded btn-danger button" href="" onclick="return confirm('Are you sure to delete?')">Delete</a>
                  </div> --}}
                                    </div>


                                </div>
                            @endforeach

                            @php
                                $sendback_history = DB::select(DB::raw("SELECT sb.*,admins.UserName FROM send_back_histories as sb join admins on admins.id=sb.sendbackAdmin_id WHERE sb.applicationHead_id = $application_head->id and sb.ApplyTimes = $i"));
                            @endphp
                            @foreach ($sendback_history as $sh)
                                <div style="background-color: lightcyan;">
                                    <div class="p-3">
                                        <p>Send Back by {{ $sh->UserName }}</p>
                                        <p>မှတ်ချက် - {{ $sh->SendBackComment }}</p>
                                    </div>
                                </div>
                            @endforeach
                        @endfor
                    </div>


                    <div
                        class="mt-3 {{ $application_head->status_id == 2 && $application_head->assign_mgs ? '' : 'd-none' }}">
                        <label for="" class="mt-2 text-danger">Assign Comment -
                            {{ $application_head->assign_mgs }}</label>
                    </div>

                    {{-- hide except from inbox form --}}
                    <div class="{{ $formId > 2 ? 'd-none' : '' }}">
                        <div class="row mt-3">
                            <div class="col-md-1 mt-3"></div>
                            <div class="col-md-5 mt-3"><strong><u>Case Assignment Officer</u></strong></div>

                            <div class="col-md-1 mt-3"></div>
                            <div class="col-md-5 mt-3"><strong><u>ပေးပို့မည့်သူ</u></strong></div>

                            <div class="col-md-1 mt-3">အမည်</div>
                            <div class="col-md-5 mt-3">{{ Auth::user()->UserName }}</div>

                            <div class="col-md-1 mt-3">အမည်</div>
                            <div class="col-md-5 mt-3">
                                <select class="form-control id" name="ToAdminID" style="font-size: 15px !important;"
                                    required>
                                    <option value="">Choose</option>
                                    @foreach ($admins as $ad)
                                        <option value="{{ $ad->id }}">{{ $ad->UserName }} - {{ $ad->application_heads->count() }} Case</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-1 mt-3">ရာထူး</div>
                            @if (Auth::user()->id == 1)
                                <div class="col-md-5 mt-3">System Adminstrator</div>
                            @else
                                <div class="col-md-5 mt-3">{{ Auth::user()->rank->RankNameMM }}</div>
                            @endif

                            <div class="col-md-1 mt-3">ရာထူး</div>
                            <div class="col-md-5 mt-3"><input type="text" class="" name="ToRankID"
                                    id="torank" style="border: none; height: 30px;" readonly></div>
                        </div>
                        <br>



                        {{-- hide in apply / instruction received (case officer assign state) --}}
                        <div class="row mt-5 {{ $application_head->status_id == 1 || $application_head->status_id == 5 ? 'd-none' : '' }}"
                            style="margin-top: 5px;">

                            <div class="col-md-2 lable">မှတ်ချက် : </div>
                            <div class="col-md-8 radio">
                                <input type="radio" id="choose" name="Remark" value="option1" checked>
                                <label for="choose">မှတ်ချက်ရွေးရန်</label>
                                &nbsp;&nbsp;

                                <input type="radio" id="write" name="Remark" value="option2">
                                <label for="write">မှတ်ချက်ထည့်သွင်းရန်</label>
                                <br>

                                <select class="form-control col-md-8 box option1" name="Comment1"
                                    style="font-size: 15px !important;">
                                    <option value="-">Choose</option>

                                    <option value="တင်ပြအပ်ပါသည်။" class="">တင်ပြအပ်ပါသည်။</option>
                                    <option value="ဆက်လက်ဆောင်ရွက်ပါ။" class="">ဆက်လက်ဆောင်ရွက်ပါ။</option>
                                    <option value="ခွင့်ပြုသည်။">ခွင့်ပြုသည်။</option>
                                    <option value="ခွင့်မပြုပါ။">ခွင့်မပြုပါ။</option>
                                </select>

                                <div class="col-md-8">
                                    <textarea name="Comment2" style="height: 200px; width: 800px;" class="form-control box option2"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- only for case assign officer assign state) --}}
                    <div class="row mt-5 {{ $application_head->status_id == 1 || $application_head->status_id == 5 ? '' : 'd-none' }}"
                        style="margin-top: 5px;">

                        <div class="col-md-2 lable">မှတ်ချက် : </div>
                        <div class="col-md-8">
                            <div class="col-md-8">
                                <textarea name="assign_mgs" style="height: 200px; width: 800px;" class="form-control box"
                                    placeholder="Enter Assign Comment"></textarea>
                            </div>
                        </div>
                    </div>
                    <br>

                    {{-- Dynamic Attachments --}}
                    <div class="my-5 {{ $formId > 2 || $application_head->status_id == 1 ? 'd-none' : '' }}">
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <i class="fas fa-exclamation-triangle"></i> <!-- Font Awesome exclamation triangle icon -->
                                <ul class="list-unstyled">
                                    @foreach ($errors->all() as $error)
                                        <li><i class="fas fa-caret-right"></i> {{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                        <h5>ဖိုင်တွဲများ</h5>
                        <div id="dynamic-attach-area" class="mt-3 px-2">
                            <div class="d-flex">
                                <input type="file" class="form-control" accept="application/pdf" name="addatt[]" />
                                <input type="text" class="form-control ms-3" placeholder="description"
                                    name="addDesc[]">
                                {{-- <button class="ms-2 btn btn-sm btn-danger" style="">Delete</button> --}}
                            </div>
                        </div>
                        <div class="mt-3 d-flex justify-content-center">
                            <button type="button" onclick="addDynamicAttach()" id="dynamic-attach-add-more-btn"
                                class="btn btn-outline-green">+ Add More</button>
                        </div>
                    </div>

                    {{-- BlackList Approve / Reject Text  --}}
                    @if ($application_head->blacklist_status && $application_head->blacklist_status == 1)
                        <div class="border border-success p-3 rounded">
                            <span class="text-success">ခန့်ထားမည့် နိုင်ငံခြားသားများသည် blacklist မဖြစ်ကြောင်း
                                အတည်ပြုပြီးဖြစ်သည်။</span>
                        </div>
                    @endif

                    @if ($application_head->blacklist_status && $application_head->blacklist_status == 2)
                        <div class="border border-danger p-3 rounded">
                            <span class="text-danger">ခန့်ထားမည့် နိုင်ငံခြားသားများတွင် blacklist ဖြစ်သည့်သူ
                                ပါဝင်နေပါသည်။</span><br>
                            <p class="mt-3">
                                {{ $application_head->blacklist_reject_comment }}
                            </p>
                        </div>
                    @endif


                    {{-- ----------------------- BUTTONS ------------------- --}}
                    <div id="buttons-section" class="my-4">

                        {{-- allow access case assignment officer (apply/ instruction received) --}}
                        @if (($application_head->status_id == 1 || $application_head->status_id == 5) &&
                            Auth::user()->rank->IsCaseAssignmentOfficer == 1)
                            <button type="submit" class="btn btn-primary d-inlne"
                                style="font-weight: lighter; font-size: 16px; width: 120px;" name="assign"
                                value="assign">Assign ချမည်</button>
                        @endif

                        {{-- Instruction Request --}}

                        <a href="" class="btn btn-info {{ $application_head->status_id == 1 ? '' : 'd-none' }}"
                            style="font-weight: lighter; font-size: 16px; width: 160px;" data-bs-toggle="modal"
                            data-bs-target="#requestModal">Request Instruction</a>

                        {{-- Instruction Return --}}
                        <a href=""
                            class="btn btn-info {{ $application_head->status_id == 4 && Auth::user()->rank_id == 8 ? '' : 'd-none' }}"
                            style="font-weight: lighter; font-size: 16px; width: 160px;" data-bs-toggle="modal"
                            data-bs-target="#returnModal">Return Instruction</a>

                        @if (!$application_head->checkingBlacklist)
                            @if ($formId == 1 || ($formId == 2 && $application_head->caseOfficer_id == Auth::user()->id))
                                <button type="submit"
                                    class="btn btn-primary {{ $application_head->status_id == 1 || $application_head->status_id == 5 ? 'd-none' : '' }}"
                                    style="font-weight: lighter; font-size: 15px; width: 80px;" name="submit"
                                    value="submit">Submit
                                </button>

                                @if (Auth::user()->rank_id >= 2)
                                    <a href=""
                                        class="btn btn-success ml-3 my-4 {{ $application_head->status_id == 1 || $application_head->status_id == 5 ? 'd-none' : '' }}"
                                        style="font-weight: lighter; font-size: 15px;" data-bs-toggle="modal"
                                        data-bs-target="#approveModal">Approve</a>
                                @endif

                                @if (Auth::user()->rank_id >= 2)
                                    <a href=""
                                        class="btn btn-warning ml-3 my-4 {{ $application_head->status_id == 1 || $application_head->status_id == 5 ? 'd-none' : '' }}"
                                        data-bs-toggle="modal" data-bs-target="#sendBackModal"
                                        style="font-weight: lighter; font-size: 15px;">Send Back</a>
                                @endif

                                @if (Auth::user()->rank_id >= 2)
                                    <a href=""
                                        class="btn btn-danger ml-3 my-4 {{ $application_head->status_id == 1 || $application_head->status_id == 5 ? 'd-none' : '' }}"
                                        data-bs-toggle="modal" data-bs-target="#rejectModal"
                                        style="font-weight: lighter; font-size: 15px;">Reject</a>
                                @endif

                                {{-- @if (Auth::user()->rank_id >= 2 && !$application_head->blacklist_status)
              <a href="{{ route('sendToCheck', $application_head->id) }}" class="btn btn-dark ml-3 my-4 {{($application_head->status_id == 1 || $application_head->status_id == 5) ? 'd-none':''}}"style="font-weight: lighter; font-size: 15px;">Check BlackList</a>
            @endif --}}
                            @endif
                        @else
                            <p class="alert alert-primary">ခန့်ထားမည့် နိုင်ငံခြားသားများသည် Blacklist ဖြစ်/မဖြစ်
                                စစ်ဆေးနေပါသည်။</p>
                        @endif

                    </div>



                    {{-- hide except from inbox form --}}
                    {{-- <div class="{{($formId > 1) ? 'd-none':''}}">

        <button type="submit" class="btn btn-primary {{($application_head->status_id == 1 || $application_head->status_id == 5) ? 'd-none':''}}" style="font-weight: lighter; font-size: 15px; width: 80px;" name="submit" value="submit">Submit
        </button>
      </div> --}}

                </form>


                <!-- instruction request Modal -->
                <div class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" id="requestModal" tabindex="-1" role="dialog" aria-labelledby="requestModal"
                    aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="exampleModalLabel">လမ်းညွှန်မှုတောင်းခံရန်</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <form action="{{ route('instructionRequest', $application_head->id) }}" method="POST">
                                    @csrf

                                    <div class="form-group">
                                        <textarea class="form-control" name="Comment" style="height: 300px;" placeholder="မှတ်ချက်ရေးပါ ...." required></textarea>
                                    </div>

                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary"
                                            data-bs-dismiss="modal">Close</button>
                                        <button type="submit" class="btn btn-primary">Submit</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>




                <!-- instruction retrun Modal -->
                <div class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" id="returnModal" tabindex="-1" role="dialog" aria-labelledby="returnModal"
                    aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="exampleModalLabel">လမ်းညွှန်မှုပြန်ပို့ရန်</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <form action="{{ route('instructionReturn', $application_head->id) }}" method="POST">
                                    @csrf

                                    <div class="form-group">
                                        <textarea class="form-control" name="Comment" style="height: 300px;" placeholder="မှတ်ချက်ရေးပါ ...." required></textarea>
                                    </div>

                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary"
                                            data-bs-dismiss="modal">Close</button>
                                        <button type="submit" class="btn btn-primary">Submit</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>


                {{-- not allow apply state --}}
                {{-- form Id (outbox, inprocess, turndown, reject) not allow to show --}}
                @if ($formId == 1 || $formId == 2)
                    {{-- approve --}}
                    {{-- allow access from AD --}}

                    <!-- approve Modal -->
                    <div class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" id="approveModal" tabindex="-1" role="dialog"
                        aria-labelledby="approveModal" aria-hidden="true">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalLabel">အလုပ်လုပ်ကိုင်ခွင့်ကာလ သတ်မှတ်ရန်</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                        aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <form action="{{ route('approve', $application_head->id) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="application_head_id" value="application_head->id">

                                        <label>အလုပ်လုပ်ကိုင်ခွင့်ကာလ</label>
                                        <select class="my-3 form-control" name="stay_extension" required>
                                            @foreach ($stay_extensions as $se)
                                                <option value="{{ $se->id }}">{{ $se->StayExtensionMM }}</option>
                                            @endforeach
                                        </select>

                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary"
                                                data-bs-dismiss="modal">Close</button>
                                            <button type="submit" class="btn btn-success">Approve</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- send back --}}
                    {{-- allow access from SO --}}


                    <!-- send back Modal -->
                    <div class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" id="sendBackModal" tabindex="-1" role="dialog"
                        aria-labelledby="sendBackModal" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered" role="document" style="max-width: 600px;">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalLabel">မှတ်ချက်ထည့်သွင်းရန်</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                        aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <form action="{{ route('sendback', $application_head->id) }}" method="POST">
                                        @csrf
                                        <small class="text-danger">ပြန်လည်ပြင်ဆင်ရမည့် လျှောက်ထားသူအား ရွေးချယ်ပါ။</small>

                                        <table class="table table-bordered table-responsive text-center mt-3">
                                            <thead>
                                                <tr>
                                                    <th></th>
                                                    <th>စဉ်</th>
                                                    <th>အမည်</th>
                                                    <th>Passport သက်တမ်း</th>

                                                </tr>
                                            </thead>
                                            <tbody>
                                                @php
                                                    $i = 1;
                                                @endphp

                                                @foreach ($application_head->application_detail_labours as $ad)
                                                    <tr>
                                                        <td>
                                                            <input type="checkbox" name="applicant{{ $ad->id }}"
                                                                value="{{ $ad->id }}">
                                                        </td>
                                                        <td>{{ $i++ }}</td>
                                                        <td>{{ $ad->LabourName }}</td>

                                                        <td>{{ \Carbon\Carbon::parse($ad->PassportExpireDate)->format('d-m-Y') }}
                                                        </td>

                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>

                                        <small class="text-danger">ပြန်လည်ပြင်ဆင်ရမည့် fileအား ရွေးချယ်ပါ။</small>
                                        <table class="table table-bordered table-responsive text-center mt-3">
                                            <thead>
                                                <tr>
                                                    <th></th>
                                                    <th>စဉ်</th>
                                                    <th>အမည်</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td>
                                                        <input type="checkbox" name="last_quarterly"
                                                            value="LastQuarterlyReportAttach">
                                                    </td>
                                                    <td>1</td>
                                                    <td>နောက်ဆုံးတင်ပြခဲ့သည့် သုံးလပတ်အစီရင်ခံစာ</td>
                                                </tr>

                                                <tr>
                                                    <td>
                                                        <input type="checkbox" name="extract"
                                                            value="CompanyExtractAttach">
                                                    </td>
                                                    <td>2</td>
                                                    <td>Extract Form</td>
                                                </tr>
                                                <tr>
                                                    <td>
                                                        <input type="checkbox" name="appointed_labour_local"
                                                            value="CurrentAppointedLabourLocal">
                                                    </td>
                                                    <td>3</td>
                                                    <td>ခွင့်ပြုမိန့်၊ အတည်ပြုမိန့် နှင့် ဆုံးဖြတ်ချက်စာရွက်စာတမ်း</td>
                                                </tr>
                                                <tr>
                                                    <td>
                                                        <input type="checkbox" name="delegate"
                                                            value="delegate_att">
                                                    </td>
                                                    <td>4</td>
                                                    <td>ကိုယ်စားလှယ်လွှဲစာ</td>
                                                </tr>
                                            </tbody>
                                        </table>

                                        <div class="form-group">
                                            <textarea class="form-control" name="Comment" style="height: 150px;" placeholder="မှတ်ချက်ရေးပါ ...." required></textarea>
                                        </div>

                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary"
                                                data-bs-dismiss="modal">Close</button>
                                            <button type="submit" class="btn btn-primary">Send Back</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>


                    {{-- reject --}}
                    {{-- allow access from AD --}}

                    <!-- reject Modal -->
                    <div class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" id="rejectModal" tabindex="-1" role="dialog"
                        aria-labelledby="rejectModal" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalLabel">မှတ်ချက်ထည့်သွင်းရန်</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                        aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <form action="{{ route('reject', $application_head->id) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="application_head_id" value="application_head->id">
                                        <div class="form-group">
                                            <textarea class="form-control" name="Comment" style="height: 300px;" placeholder="မှတ်ချက်ရေးပါ ...." required></textarea>
                                        </div>

                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary"
                                                data-bs-dismiss="modal">Close</button>
                                            <button type="submit" class="btn btn-primary">Submit</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

            </div>
            @endif

        </div>
    </div>


    <!-- ----------------------------------------------------------------------------------------------------------------------- -->
    {{-- reply letter --}}
    <div id="ReplyLetter" class="tabcontent mb-5 position-relative" style="">
        <div class="container">
            <div class="row">
                <div class="col-md-3 col-sm-2">
                    <img src="{{ asset('images/MIC-Logo.png') }}" height="170">
                </div>
                <div class="col-md-6 text-center col-sm-7 mt-5" style="font-size:18px;">
                    <p class="headfont">{{ $micInfo->government }}</p>
                    <p class="headfont"><b>{{ $micInfo->minestry }}</b></p>
                    <p class="headfont">{{ $micInfo->address }}‌</p>
                </div>
            </div>
            <input type="text" hidden id="approveLetterNo" value="{{ $letter_head }}" />
            <input type="text" hidden id="approveLetterNo_sourceID"
                value="{{ $application_head->ApprovedLetterNo }}" />
            <input type="text" hidden id="date_sourceID"
                value="{{ \Carbon\Carbon::parse($application_head->FinalApplyDate)->format('d-m-Y') }}" />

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
                    var dd = document.getElementById("date_sourceID").value;
                    document.getElementById("date1").innerHTML = uniConvert(dd);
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
            </div>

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
                        ရက်စွဲပါစာအမှတ် {{ en2mm($application_head->ReferenceID) }}</p>
                </div>
            </div>

            <p style="display: inline-block;">၁။</p>
            <p style="display: inline-block;margin-left:20px;"><span class="ms-4">ကုမ္ပဏီ၏ အချက်အလက်များမှာ
                    အောက်ပါအတိုင်းဖြစ်ပါသည်-</span></p>
            @if ($application_head->status_id == 9)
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
                        <p style="margin-left:20px;">(ဃ) ရင်းနှီးမြှုပ်နှံသည့်အရပ်‌ဒေသ</p>
                    </div>
                    <div class="col-md-9">
                        <p> {{ $application_head->LocalAddress }}</p>
                    </div>

                    <div class="col-md-3">
                        <p style="margin-left:20px;">(င) လုပ်ငန်းအမျိုးအစား</p>
                    </div>
                    <div class="col-md-9">
                        <p> {{ $application_head->status_id == 9 ? $application_head->profile->BusinessTypeDes : '' }}</p>
                    </div>
                </div>
            @else
                <div class="row" style="margin-left: 28px;">
                    <div class="col-md-3">
                        <p style="margin-left:20px;">(က) ကုမ္ပဏီအမည်</p>
                    </div>
                    <div class="col-md-9">
                        <p> {{ $application_head->profile->CompanyName }} </p>
                    </div>

                    <div class="col-md-3">
                        <p style="margin-left:20px;">(ခ) ခွင့်ပြုမိန့်/အတည်ပြုမိန့် <br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;အမှတ်
                            နှင့် ရက်စွဲ</p>
                    </div>
                    <div class="col-md-9">
                        <p>
                            {{ en2mm($application_head->profile->PermitNo) }}
                            <span>
                                {{$application_head->profile->PermitDate ? '( '.en2mm(DateTime::createFromFormat('Y-m-d',  $application_head->profile->PermitDate)->format('d-m-Y')).')' : ''}}
                             </span>
                        </p>
                    </div>

                    <div class="col-md-3">
                        <p style="margin-left:20px;">(ဂ) ရင်းနှီးမြှုပ်နှံမှုပုံစံ</p>
                    </div>
                    <div class="col-md-9">
                        <p> {{ $application_head->profile->investment_type->descriptionNameMM }}</p>
                    </div>

                    <div class="col-md-3">
                        <p style="margin-left:20px;">(ဃ) ရင်းနှီးမြှုပ်နှံသည့် <br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;အရပ်‌ဒေသ</p>
                    </div>
                    <div class="col-md-9">
                        <p> {{ $application_head->profile->permit_land->LandName }}</p>
                        {{-- <p> {{ $application_head->profile->LocalAddress }}</p> --}}
                    </div>

                    <div class="col-md-3">
                        <p style="margin-left:20px;">(င) လုပ်ငန်းအမျိုးအစား</p>
                    </div>
                    <div class="col-md-9">
                        <!-- changed -->
                        {{-- <p> {{ $application_head->profile->business_activity ? $application_head->profile->business_activity->nameMM : '' }} --}}
                        <p>{{ $application_head->profile->BusinessTypeDes }}</p>
                    </div>
                </div>
            @endif
            <br>

            <p style="display: inline;">၂၊၊</p>
            {{-- @if ($application_head->application_detail_labours->count() == 1)
        @foreach ($application_head->application_detail_labours as $ad)
          <p style="display: inline; margin-left:30px;"><span class="ms-2">ကုမ္ပဏီက ရည်ညွှန်းပါစာဖြင့် တင်ပြလာခြင်းအပေါ် {{$ad->nationality->NationalityName}} နိုင်ငံသား၊ {{$ad->LabourName}} (P.P No - {{$ad->PassportNo}})၊ {{$ad->position->PositionName}} ကို မြန်မာနိုင်ငံရင်းနှီးမြှုပ်နှံမှုဥပဒေ ပုဒ်မ ၅၁၊ ပုဒ်မခွဲ(က) နှင့်အညီ {{$application_head->stay_extension != null ? $application_head->stay_extension->StayExtensionMM : ' '}}ခန့်အပ်ခွင့်ပြုကြောင်းနှင့် လိုအပ်သလို ဆက်လက်ဆောင်ရွက်နိုင်ရန်
            အကြောင်းကြားပါသည်။</span></p>
        @endforeach
      @else --}}
            <p style="display: inline; margin-left:30px;"><span class="ms-2">ကုမ္ပဏီက ရည်ညွှန်းပါစာဖြင့်
                    တင်ပြလာခြင်းအပေါ် မြန်မာနိုင်ငံရင်းနှီးမြှုပ်နှံမှုဥပဒေ ပုဒ်မ ၅၁၊ ပုဒ်မခွဲ(က) နှင့်အညီ
                    အောက်ပါနိုင်ငံခြားသားများကို
                    {{ $application_head->stay_extension != null ? $application_head->stay_extension->StayExtensionMM : ' ' }}
                    ခန့်အပ်ခွင့်ပြုကြောင်းနှင့် လိုအပ်သလို ဆက်လက်ဆောင်ရွက်နိုင်ရန်
                    အကြောင်းကြားပါသည်-</span></p>
            {{-- @endif --}}
            <table class="table table-borderless {{-- {{$application_head->application_detail_labours->count() == 1 ? 'd-none':''}} --}}"
                style="margin-left: 50px;margin-top:10px;border-color:white;">
                <thead>
                    <tr>
                        <th>စဉ်</th>
                        <th>နိုင်ငံခြားသားအမည်</th>
                        <th>နိုင်ငံသား</th>
                        <th>နိုင်ငံကူးလက်မှတ် </th>
                        <th>ရာထူး</th>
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
                            <td>{{ $ad->PassportNo }}</td>
                            <td>{{ $ad->position->PositionName }}</td>
                            {{-- @if ($application_head->stay_extension != null)
                                <td>{{ $application_head->stay_extension->StayExtensionMM }} </td>
                            @endif --}}
                            <td>{{ $ad->application_head->stay_extension?->StayExtensionMM }}</td>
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
            <form action="{{ route('labour.print', $application_head->id) }}" method="POST">
                @csrf
                @method('PATCH')
                <div class="my-5">
                    <div class="row mt-3 ms-2">
                        <div class="col">
                            <p>မိတ္တူကို</p>
                            <textarea name="reply_letter_copy" id="reply_letter_copy"></textarea>
                            @if ($application_head->status_id != 9)
                                <p class="ms-5">{{ $application_head->profile->CompanyName }}</p>
                            @else
                                <p class="ms-5">{{ $application_head->CompanyName }}</p>
                            @endif
                            <p class="ms-5">ရုံးလက်ခံ</p>
                            <p class="ms-5">မျှောစာတွဲ</p>
                        </div>
                    </div>
                </div>
                <button style="margin-left:60px;" target="blank" type="submit" class="btn btn-primary my-5">Print</button>
            </form>
        </div>
    </div>
    <script>
        tinymce.init({
            selector: '#custom_remark',
            branding: false,
        });

        tinymce.init({
            selector: '#reply_letter_copy',
            branding: false,
        });
    </script>
    <script>
        var toname = "{{ URL::route('toAdminName') }}";
    </script>
    <script>
        $(document).ready(function() {
            $(document).on('change', '.id', function(e) {
                e.preventDefault();
                var id = $(this).val();
                //alert(id);

                if (id != 0) {
                    $.ajax({
                        url: toname,
                        data: {
                            "_token": "{{ csrf_token() }}",
                            "id": id
                        },
                        type: 'post',
                        dataType: 'json',
                        success: function(result) {
                            $('#torank').empty();
                            $.each(result, function(k, v) {
                                var torank = document.getElementById('torank');

                                torank.value = v.RankNameMM;

                            });

                        },
                        error: function() {
                            //handle errors
                            alert('error...');
                        }
                    });
                } else {
                    // $('#torank').empty();
                    $('#torank').val('');
                }
            });


            $(".option2").hide();

            $('input[type="radio"]').click(function() {
                var inputValue = $(this).attr("value");
                var targetBox = $("." + inputValue);
                $(".box").not(targetBox).hide();
                $(targetBox).show();
            });

            $(document).on("click", ".mytab11", function() {
                // alert('hello');
                $('#NoteSheet').hide();
                $('#ReplyLetter').show();

                $(".notesheet").removeClass("active");
                $(".replyletter").addClass("active");
            });

            $(document).on("click", ".mytab22", function() {
                // alert('hello');
                $('#NoteSheet').show();
                $('#ReplyLetter').hide();

                $(".replyletter").removeClass("active");
                $(".notesheet").addClass("active");
            });
        });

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

        // Get the element with id="defaultOpen" and click on it
        document.getElementById("defaultOpen").click();
    </script>

    {{-- attach modal --}}
    <script type="text/javascript">
        $(document).on('click', '#attachBtn', function(event) {
            event.preventDefault();
            let href = $(this).attr('data-attr');
            $.ajax({
                url: href,
                beforeSend: function() {
                    $('#loader').show();
                },
                // return the result
                success: function(result) {
                    $('#attachModal').modal("show");
                    $('#attachBody').html(result).show();
                },
                complete: function() {
                    $('#loader').hide();
                },
                error: function(jqXHR, testStatus, error) {
                    console.log(error);
                    alert("Page " + href + " cannot open. Error:" + error);
                    $('#loader').hide();
                },
                timeout: 8000
            })
        });
    </script>

    <!-- ------------------------------------------------------------------------------------------------------------------------------ -->
@endsection

@section('scriptsAdmin')
    <script src="{{ mix('js/customJSFiles/admins/replyLetter.js') }}"></script>
    <script src="{{ mix('js/customJSFiles/admins/admins.js') }}"></script>
    <script src="https://unpkg.com/myanmar-num-to-word@latest"></script>

    <script>
        $(document).ready(function() {
            let application_head_id = {{ $application_head->status_id }};

            //increase labour apphead
            let inc_local_approved = {{ $application_head->inc_local_approved ?? 0 }};
            let inc_foreign_approved = {{ $application_head->inc_foreign_approved ?? 0 }};
            //increase labour
            let localIncrease = {{ $totalLocalInc }};
            let totalForeignInc = {{ $totalForeignInc }};

            //appointed labour apphead
            let appointed_local_approved = {{ $application_head->appointed_local_approved ?? 0 }};
            let appointed_foreign_approved = {{ $application_head->appointed_foreign_approved ?? 0 }};
            //appointed labour
            let finishLabour = {{ $finishLabour }}; //foreign
            let permitList = {{ $permitList }}; //local

            //proposal
            $('.foreignProposal').text(myanmarNumToWord.convertToBurmeseNumber({{ $proposalForeign }}) + ' ဦး');
            $('.localProposal').text(myanmarNumToWord.convertToBurmeseNumber({{ $proposalLocal }}) + ' ဦး');

            if (application_head_id == 9 && (inc_local_approved || inc_foreign_approved || appointed_local_approved || appointed_foreign_approved)) {
                let total_apphead = appointed_local_approved + appointed_foreign_approved;
                let apphead_foreign_ratio = ((appointed_foreign_approved / total_apphead) * 100).toFixed(0);
                let apphead_local_ratio = ((appointed_local_approved / total_apphead) * 100).toFixed(0);
                apphead_foreign_ratio = myanmarNumToWord.convertToBurmeseNumber(apphead_foreign_ratio) + '%';
                apphead_local_ratio = myanmarNumToWord.convertToBurmeseNumber(apphead_local_ratio) + '%';
                $('.foreignIncrease').text(myanmarNumToWord.convertToBurmeseNumber(inc_foreign_approved == 0 ? '-' : inc_foreign_approved + ' ဦး'));
                $('.localIncrease').text(myanmarNumToWord.convertToBurmeseNumber(inc_local_approved == 0 ? '-' : inc_local_approved + ' ဦး'));
                $('.foreignTotal').text(myanmarNumToWord.convertToBurmeseNumber({{ $proposalForeign }} + inc_foreign_approved) + ' ဦး');
                $('.foreignAppointed').text(myanmarNumToWord.convertToBurmeseNumber(appointed_foreign_approved) + ' ဦး');
                $('.foreignAppointedLeft').text(myanmarNumToWord.convertToBurmeseNumber(({{ $proposalForeign }} + inc_foreign_approved) - appointed_foreign_approved) + ' ဦး');
                $('.foreignRatio').text(myanmarNumToWord.convertToBurmeseNumber(apphead_foreign_ratio));
                $('.localTotal').text(myanmarNumToWord.convertToBurmeseNumber({{ $proposalLocal }} + inc_local_approved) + ' ဦး');
                $('.localAppointed').text(myanmarNumToWord.convertToBurmeseNumber(appointed_local_approved) + ' ဦး');
                $('.localAppointedLeft').text(myanmarNumToWord.convertToBurmeseNumber(({{ $proposalLocal }} + inc_local_approved) - appointed_local_approved) + ' ဦး');
                $('.localRatio').text(myanmarNumToWord.convertToBurmeseNumber(apphead_local_ratio));
            } else {
                let total = finishLabour + permitList;
                let forRatio = ((finishLabour / total) * 100).toFixed(0);
                let localRatio = ((permitList / total) * 100).toFixed(0);
                localRatio = myanmarNumToWord.convertToBurmeseNumber(localRatio) + '%';
                forRatio = myanmarNumToWord.convertToBurmeseNumber(forRatio) + '%';
                $('.foreignIncrease').text(myanmarNumToWord.convertToBurmeseNumber(totalForeignInc == 0 ? '-' : totalForeignInc + ' ဦး'));
                $('.localIncrease').text(myanmarNumToWord.convertToBurmeseNumber(localIncrease == 0 ? '-' : localIncrease + ' ဦး'));
                $('.foreignTotal').text(myanmarNumToWord.convertToBurmeseNumber({{ $totalForeign }}) + ' ဦး');
                $('.foreignAppointed').text(myanmarNumToWord.convertToBurmeseNumber({{ $finishLabour }}) + ' ဦး');
                $('.foreignAppointedLeft').text(myanmarNumToWord.convertToBurmeseNumber({{ $totalForeign }} -
                    {{ $finishLabour }}) + ' ဦး');
                $('.foreignRatio').text(myanmarNumToWord.convertToBurmeseNumber(forRatio));
                $('.localTotal').text(myanmarNumToWord.convertToBurmeseNumber({{ $totalLocal }}) + ' ဦး');
                $('.localAppointed').text(myanmarNumToWord.convertToBurmeseNumber({{ $permitList }}) + ' ဦး ');
                $('.localAppointedLeft').text(myanmarNumToWord.convertToBurmeseNumber({{ $totalLocal }} -
                    {{ $permitList }}) + ' ဦး');
                $('.localRatio').text(myanmarNumToWord.convertToBurmeseNumber(localRatio));
            }
        });
    </script>
    <script>
        // Dynamic Attachment Form
        var i = 0;
        const dynamicAttachArea = document.getElementById("dynamic-attach-area");
        const dynamicAttachAddMoreBtn = document.getElementById("dynamic-attach-add-more-btn");

        function addDynamicAttach() {
            dynamicAttachArea.insertAdjacentHTML("beforeend",
                `
    <div class="d-flex mt-3" id='dynamic-attach-input-${i}'>
        <input type="file" class="form-control" accept="application/pdf" name="addatt[]" />
        <input type="text" class="form-control ms-3" placeholder="description" name="addDesc[]">
        <button type='button' onclick="deleteDyanmicAttach('dynamic-attach-input-${i}')" class="ms-2 btn btn-sm btn-danger" style="">Delete</button>
    </div>
    `);

            i++;
            dynamicAttachAddMoreBtn.scrollIntoView();
        }

        function deleteDyanmicAttach(id) {
            dynamicAttachArea.removeChild(document.getElementById(id));
        }
    </script>
@endsection
