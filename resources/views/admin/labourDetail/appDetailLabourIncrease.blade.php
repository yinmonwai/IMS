@extends('layouts.adminLayout')
@section('content')
    <!-- ---------------------------------------------------------------------------------------------------------------------------- -->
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
                <a href="{{asset('/files/BO17.docx')}}" target="blank" class="btn btn-warning text-white "  style="opacity: 0.8; border-radius:0; margin-left:-6px;">BO17 Template</a>
        </div>

        <div id="NoteSheet" class="tabcontent mb-5">
            @if (session()->has('message'))
                <div class="alert alert-danger">
                    {{ session()->get('message') }}
                </div>
            @endif
            <div class="d-xl-flex justify-content-between align-items-start">
                <p class="mt-3 mb-2 ml-2">ရုံးတွင်းစာအကျဉ်းချုပ် <br>သို့မဟုတ် စာကြမ်းရေးရန်အတွက် </p>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#NoteSheetModal">Print</button>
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
                                    <td>အတည်ပြုအမိန့်</td>
                                    <td class="ps-4"><span
                                              class="pe-3">-</span> {{ en2mm($application_head->profile->PermitNo) }}</td>
                                </tr>

                                <tr class="lh-lg">
                                    <td>၅။</td>
                                    <td>ရင်းနှီးမြှုပ်နှံသည့်အရပ်ဒေသ</td>
                                    <td class="ps-4"><span
                                              class="pe-3">-</span> {{ $application_head->permit_land->LandName }}</td>
                                </tr>
                                <tr class="lh-lg">
                                    <td>၆။</td>
                                    <td>စုစုပေါင်းရင်းနှီးမြုပ်နှံမှု</td>
                                    <td class="ps-4">
                                        <span
                                              class="pe-3">-</span> {{ $application_head->profile->capital->TotalProposalInvestmentAmount }}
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
                                                {{ $finalYears }}နှစ်၊
                                            @else
                                                {{ $finalYears }}နှစ်
                                            @endif
                                            @if ($finalMonths != 0)
                                                {{ $finalMonths }}လ၊
                                            @endif
                                            @if ($totalDays != 0)
                                                {{ $totalDays }}ရက်
                                            @endif
                                            ({{ $formattedConstructionDate }} အထိ)
                                        @endif
                                    </td>
                                </tr>
                                <tr class="lh-lg">
                                    <td>၈။</td>
                                    <td>စီးပွားဖြစ်စတင်သောနေ့</td>
                                    <td class="ps-4">
                                        <span class="pe-3">-</span>
                                        {{ $application_head->user->profile->CommercialDate ? formatPeriodMM(DateTime::createFromFormat('Y-m-d', $application_head->user->profile->CommercialDate)->format('d-m-Y')) : 'စီးပွားဖြစ်စတင်ခြင်းမရှိသေးပါ။' }}
                                    </td>
                                </tr>
                                <tr class="lh-lg">
                                    <td>၉။</td>
                                    <td>ရင်းနှီးမြုပ်နှံမှုသက်တမ်း</td>
                                    <td class="ps-4">
                                        <span class="pe-3">-</span>
                                        @if ($finalInvYears != null && $finalInvMonths != null && $invDays != null )
                                                @if ($finalInvMonths != 0)
                                                    {{ $finalInvYears }}နှစ်၊
                                                @else
                                                    {{ $finalInvYears }}နှစ်
                                                @endif
                                                @if ($finalInvMonths != 0)
                                                    {{ $finalInvMonths }}လ၊
                                                @endif
                                                @if ($invDays != 0)
                                                    {{ $invDays }}ရက်
                                                @endif
                                                ({{ $formattedInvestmentDate }} အထိ)
                                        @else
                                         မရှိသေးပါ။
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
                                    @if ($application_head->increase_attachment->final == 0)
                                        <td class="ps-4">
                                            <span class="pe-3">-</span> မရှိပါ။
                                        </td>
                                    @else
                                        <td class="ps-4">
                                            <span class="pe-3">-</span> ရှိပါသည်။
                                        </td>
                                    @endif
                                </tr>
                                <tr class="lh-lg">
                                    <td>၁၂။</td>
                                    <td>ယခင်ဝန်ထမ်းတိုးမြှင့်ထားခြင်း(ရှိ/မရှိ)</td>
                                    @if ($application_head->increase_attachment->IncreasePermitPath==0)
                                        <td class="ps-4">
                                            <span class="pe-3">-</span> မရှိပါ။
                                        </td>
                                    @else
                                        <td class="ps-4">
                                            <span class="pe-3">-</span> ရှိပါသည်။
                                        </td>
                                    @endif
                                </tr>
                                <tr class="lh-lg">
                                    <td>၁၃။</td>
                                    <td>အမည်မည်းစာရင်းတွင်ပါဝင်ခြင်း (ရှိ/မရှိ)</td>
                                    @if ($application_head->increase_attachment->blacklist==0)
                                        <td class="ps-4">
                                            <span class="pe-3">-</span> မရှိပါ။
                                        </td>
                                    @else
                                        <td class="ps-4">
                                            <span class="pe-3">-</span> ရှိပါသည်။
                                        </td>
                                    @endif
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>


                <br>

                <p class="mt-4" style="font-weight: bold;">စိစစ်တင်ပြချက်</p>

                <div class="row mt-3">
                    <div class="d-flex mt-4" style="width: 95%; margin-left: auto;">
                        <p class="me-2">(က)</p>
                        <div class="w-100">
                            <p>အဆိုပြုချက် နှင့် ခန့်ထားပြီး ပြည်တွင်း ပြည်ပ ဝန်ထမ်း စာရင်းမှာအောက်ပါအတိုင်းဖြစ်ပါသည် - </p>
                            <div>
                                <table class="table table-bordered table-responsive text-center" id="TableHeader">
                                    <thead>
                                        <tr>
                                            <th>စဉ်</th>
                                            <th>ဝန်ထမ်း</th>
                                            <th>မူလအဆိုပြု</th>
                                            <th>တိုးမြှင့်ခွင့်ပြုပြီး</th>
                                            <th>ယခုတိုးမြှင့်</th>
                                            <th>စုစုပေါင်း</th>
                                            <th>ခန့်ထားပြီး</th>
                                            <th>ခန့်ရန်ကျန်</th>
                                            <th>ခန့်ထားမှုအချိုး</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>၁</td>
                                            <td>ပြည်ပ</td>
                                            <td>{{ $proposalForeign ? en2mm($proposalForeign).' ဦး' : '-' }}</td>
                                            <td>{{ $totalForeignInc ? en2mm($totalForeignInc).' ဦး' : '-' }}</td>
                                            <td>{{ $foreignIncreaseNow ? en2mm($foreignIncreaseNow).' ဦး' : '-' }}</td>
                                            <td>{{ $totalForeign ? en2mm($totalForeign).' ဦး' : '-' }}</td>
                                            <td> <a href="" id="foreignAppointed" data-bs-toggle="modal"
                                                    data-bs-target="#modal-appointed">{{ $finishLabour ? en2mm($finishLabour).' ဦး' : '-' }}</a></td>
                                            <td>{{ $totalForeign || $finishLabour ? en2mm($totalForeign - $finishLabour).' ဦး' : '-' }}</td>
                                            <td>
                                                @php
                                                    $total = $finishLabour + $permitList;
                                                    $foreignRatio = round(($finishLabour / $total) * 100)
                                                @endphp
                                                    {{$foreignRatio ? en2mm($foreignRatio).' %' : '-'}}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>၂</td>
                                            <td>ပြည်တွင်း</td>
                                            <td>{{ $proposalLocal ? en2mm($proposalLocal).' ဦး' : '-' }}</td>
                                            <td>{{ $totalLocalInc ? en2mm($totalLocalInc).' ဦး' : '-' }}</td>
                                            <td>{{ $localIncreaseNow ? en2mm($localIncreaseNow).' ဦး' : '-' }}</td>
                                            <td>{{ $totalLocal ? en2mm($totalLocal).' ဦး' : '-' }}</td>
                                            <td><a href="" id="localAppointed" data-bs-toggle="modal"
                                                    data-bs-target="#local-modal-appointed">{{ $permitList ? en2mm($permitList).' ဦး' : '-' }}</a></td>
                                            <td>{{ $totalLocal || $permitList ? en2mm($totalLocal - $permitList).' ဦး' : '-' }}</td>
                                            <td>
                                                @php
                                                    $total = $finishLabour + $permitList;
                                                    $localRatio = round(($permitList / $total) * 100)
                                                @endphp
                                                {{$localRatio ? en2mm($localRatio).' %' : '-'}}
                                            </td>
                                        </tr>

                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <x-appointed-labour-list-modal :appointedLabourOpening="$appointedLabourOpening" :applicationHead="$applicationHead" />

                        <x-local-appointed-labour-list-modal :proposalLocalAppointed="$proposalLocalAppointed" />
                    </div>
                </div>
                    {{-- <div class="row">
                        <div class="col-md-12">
                            <label>တိုးမြှင့်သည့်လူဦးရေအသေးစိတ်</label>
                        </div>
                    </div>
                <h5></h5> --}}
                <div class="row mt-3">
                    <div class="d-flex mt-2" style="width: 95%; margin-left: auto;">
                        <p class="me-2">(ခ)</p>
                        <div class="w-100">
                            <p>တိုးမြှင့်သည့်လူဦးရေအသေးစိတ် </p>
                            <div>
                                <table class="table table-bordered table-responsive" id="TableHeader">
                                    <thead>
                                        <tr>
                                        <tr>
                                            <th class="mm">စဉ်</th>
                                            <th class="mm">ရာထူး</th>
                                            <th class="mm">ပြည်ပ</th>
                                            <th class="mm">ပြည်တွင်း</th>
                                            <th class="mm">စုစုပေါင်း</th>
                                        </tr>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php
                                            $i = 1;
                                        @endphp
                                        @foreach ($local_foreign_quantities as $result)
                                            <tr>
                                                <td>{{ $i++ }}</td>
                                                <td>{{ $result->position->PositionName }}</td>
                                                <td>{{ $result->foreign_quantity }}</td>
                                                <td>{{ $result->local_quantity }}</td>
                                                <td>{{ $result->foreign_quantity + $result->local_quantity }}</td>
                                            </tr>
                                        @endforeach

                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="d-flex mt-2" style="width: 95%; margin-left: auto;">
                        <span class="me-2">(ဂ)</span>
                        <p class="me-2 d-inline">တင်ပြလာသော ဝန်ထမ်းအရေအတွက်တိုးမြှင့်ခွင့်ကို
                            ဆန့်ကျင်ဘက်သတင်းစောင့်ကြည့်လေ့လာရေး အဖွဲ့မှ စီစစ်ပြီးဖြစ်ပါကြောင်းနှင့်
                            ပြည်ထောင်စုဝန်ကြီးရုံးသို့ စိစစ်တင်ပြခဲ့ရာ ဆက်လက်ဆောင်ရွက်ရန် မှတ်ချက်ပြုထားပါသည်။</p>
                    </div>
                </div>
                <div class="mt-4" style="width: full; margin-left: auto;">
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
                <div class="row mt-3">
                    <div class="col-md-12">
                        <p class="text-danger">၀န်ထမ်းတိုးမြှင့်ရသည့်အကြောင်းအရင်း - {{ $application_head->reason }}</p>
                    </div>

                </div>
                {{-- {{$application_head->attachments}} --}}
                <div class="mt-4 row">
                    <div class="pb-3  d-flex col align-items-start justify-content-between col-md-6">
                        <p><span class="">Company Letter</span>{{-- <span class="mm">ကုမ္ပဏီ တင်ပြစာ</span> --}}</p>
                            <a href="{{route('file',$application_head->increase_attachment->companyLetterPath) }}"
                            class="btn btn-outline-green">View</a>
                    </div>
                    <div class="pb-3  d-flex col align-items-start justify-content-between  col-md-6">
                        <p><span class="">BOD Resolution</span>{{-- <span class="mm">BOD ထောက်ခံစာ</span> --}}</p>
                        <a href="{{ route('file',$application_head->increase_attachment->BODPermitPath) }}"
                            class="btn btn-outline-green">View</a>
                    </div>
                    <div
                        class="pb-3  d-flex col align-items-start justify-content-between  col-md-6 @if ($application_head->increase_attachment->IncreasePermitPath == null) d-none @endif">
                        <p><span class="">Previous MIC Increase</span>{{-- <span class="mm">BOD ထောက်ခံစာ</span> --}}</p>
                        <a href="{{route('file', $application_head->increase_attachment->IncreasePermitPath != null ? $application_head->increase_attachment->IncreasePermitPath : '#' ) }}" class="btn btn-outline-green">View</a>
                    </div>
                    <div
                        class="pb-3  d-flex col align-items-start justify-content-between  col-md-6 @if ($application_head->increase_attachment->IssuedCapitalPath == null) d-none @endif">
                        <p><span class="">Issued capital Attachment</span>{{-- <span class="mm">BOD ထောက်ခံစာ</span> --}}</p>
                        <a href="{{ route('file', $application_head->increase_attachment->IssuedCapitalPath != null ? $application_head->increase_attachment->IssuedCapitalPath : '#' ) }}" class="btn btn-outline-green">View</a>
                    </div>
                    <div
                        class="pb-3  d-flex col align-items-start justify-content-between  col-md-6 @if ($application_head->increase_attachment->LastQuarterlyReportAttach == null) d-none @endif">
                        <p><span class="">Last Quarterly Report</span>{{-- <span class="mm">BOD ထောက်ခံစာ</span> --}}</p>
                        <a href="{{ route('file',$application_head->increase_attachment->LastQuarterlyReportAttach) }}"
                            class="btn btn-outline-green">View</a>
                    </div>

                    @if ($application_head->attachments)
                        @foreach ($application_head->attachments as $result)
                            <div class="pb-3  d-flex col align-items-start justify-content-between  col-md-6">
                                <p><span class="">{{ $result->description }}</span>{{-- <span class="mm">BOD ထောက်ခံစာ</span> --}}</p>
                                <a href="{{ route('file',$result->path != null ? $result->path : '#') }}" class="btn btn-outline-green">View</a>
                            </div>
                        @endforeach
                    @endif

                </div>

                {{-- form Id (outbox, inprocess, turndown, reject) not allow to show  --}}
                <form action="{{ route('applicationSend') }}" method="POST" enctype="multipart/form-data" >
                    @csrf
                    <div class="w-full">
                        <h6 class="mb-3" style="font-weight: bold;">စိစစ်တင်ပြချက် ထပ်တိုး</h6>
                        <textarea id="custom_remark" name="custom_remark"></textarea>
                    </div>
                    <input type="hidden" name="application_head_id" value="{{ $application_head->id }}">
                    {{-- Check List | only show for assign and reapply state(case officer) --}}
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
                    {{-- Remark --}}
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
                                            <p style="text-decoration: underline;">ရေးသွင်းသူ</p>
                                        </div>
                                        <div class="col-md-4">
                                            <p style="text-decoration: underline;">ကြီးကြပ်သူ</p>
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
                                                <a href="{{ route('file',$ra->path) }}"
                                                    class="btn btn-outline-green">View</a>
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

                    <div class="mt-3 {{ $application_head->status_id == 2 ? '' : 'd-none' }}">
                        <label for="" class="mt-2 text-primary">Assign Comment -
                            {{ $application_head->assign_mgs }}</label>
                    </div>

                    {{-- hide except from inbox form --}}
                    <div class="{{ $formId > 2 ? 'd-none' : '' }}">
                        <div class="row mt-3">
                            <div class="col-md-1 mt-3"></div>
                            <div class="col-md-5 mt-3"><strong><u>စိစစ်သူ</u></strong></div>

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
                                        <option value="{{ $ad->id }}">{{ $ad->UserName }}</option>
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
                        </div><br>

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
                        <h5>ဖိုင်တွဲများ</h5>
                        @if ($errors->any())
                            @foreach ($errors->all() as $value)
                                <div class="alert alert-danger">{{ $value }}</div>
                            @endforeach
                        @endif
                        <div id="dynamic-attach-area" class="mt-3 px-2">
                            <div class="d-flex">
                                <input type="file" class="form-control" accept="application/pdf" name="addatt[]"/>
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


                    {{-- ----------------------- BUTTONS ------------------- --}}
                    <div id="buttons-section" class="my-4">
                        @if (($application_head->status_id == 1 || $application_head->status_id == 5) &&
                            Auth::user()->rank->IsCaseAssignmentOfficer == 1)
                            <button type="submit" class="btn btn-primary"
                                style="font-weight: lighter; font-size: 16px; width: 120px;" name="assign"
                                value="assign">Assign ချမည်</button>
                        @endif

                        <a href="" class="btn btn-info {{ $application_head->status_id == 1 ? '' : 'd-none' }}"
                            style="font-weight: lighter; font-size: 16px; width: 160px;" data-bs-toggle="modal"
                            data-bs-target="#requestModal">Request Instruction</a>

                        <a href=""
                            class="btn btn-info {{ $application_head->status_id == 4 && Auth::user()->rank_id == 8 ? '' : 'd-none' }}"
                            style="font-weight: lighter; font-size: 16px; width: 160px;" data-bs-toggle="modal"
                            data-bs-target="#returnModal">Return Instruction</a>

                        @if ($formId == 1 || ($formId == 2 && $application_head->caseOfficer_id == Auth::user()->id ))
                            <button type="submit"
                                class="btn btn-primary {{ $application_head->status_id == 1 || $application_head->status_id == 5 ? 'd-none' : '' }}"
                                style="font-weight: lighter; font-size: 15px; width: 80px;" name="submit"
                                value="submit">Submit </button>

                            @if (Auth::user()->rank_id >= 4)
                                <a data-bs-toggle="modal" data-bs-target="#approveModal"
                                    class="btn btn-success ml-3 my-4 {{ $application_head->status_id == 1 || $application_head->status_id == 5 ? 'd-none' : '' }}"
                                    style="font-weight: lighter; font-size: 15px;">Approve</a>
                            @endif

                            @if (Auth::user()->rank_id >= 2)
                                <a href=""
                                    class="btn btn-warning ml-3 my-4 {{ $application_head->status_id == 1 || $application_head->status_id == 5 ? 'd-none' : '' }}"
                                    data-bs-toggle="modal" data-bs-target="#sendBackModal"
                                    style="font-weight: lighter; font-size: 15px;">Send Back</a>
                            @endif

                            @if (Auth::user()->rank_id >= 4)
                                <a href=""
                                    class="btn btn-danger ml-3 my-4 {{ $application_head->status_id == 1 || $application_head->status_id == 5 ? 'd-none' : '' }}"
                                    data-bs-toggle="modal" data-bs-target="#rejectModal"
                                    style="font-weight: lighter; font-size: 15px;">Reject</a>
                            @endif
                        @endif
                    </div>
                    {{-- allow access case assignment officer (apply/ instruction received) --}}
                </form>
                {{-- Instruction Request --}}

                {{-- Note Sheet Modal --}}
                <div class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" id="NoteSheetModal" tabindex="-1" role="dialog"
                    aria-labelledby="NoteSheetModal" aria-hidden="true">
                    <div class="modal-dialog modal-lg" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="exampleModalLabel">စိစစ်ချက်များ ထည့်သွင်းရန်</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <form action=" {{ route('printAmendNotesheet', $application_head->id) }}" method="POST">
                                    @csrf
                                    <div class="row form-group">
                                        <div class="col-md-4">
                                            <label class="mb-1 ">ရေးသွင်းသူ</label>
                                            <select name="written_by" class="form-control">
                                                @foreach ($adminPerson as $admin)
                                                    <option value="{{ $admin->id }}"
                                                        @if ($notesheet != null) {{ $notesheet->writtenBy_id == $admin->id ? 'selected' : '' }} @endif>
                                                        {{ $admin->UserName }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="mb-1 ">စိစစ်သူ</label>
                                            <select name="check_by" id="" class="form-control">
                                                @foreach ($adminPerson as $admin)
                                                    <option value="{{ $admin->id }}"
                                                        @if ($notesheet != null) {{ $notesheet->checkBy_id == $admin->id ? 'selected' : '' }} @endif>
                                                        {{ $admin->UserName }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="mb-1 ">ကြီးကြပ်သူ</label>
                                            <select name="manage_by" id="" class="form-control">
                                                @foreach ($adminPerson as $admin)
                                                    <option value="{{ $admin->id }}"
                                                        @if ($notesheet != null) {{ $notesheet->manageBy_id == $admin->id ? 'selected' : '' }} @endif>
                                                        {{ $admin->UserName }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="form-group mt-3">
                                        <label class="mb-1">စိစစ်တင်ပြချက်များရေးပါ။</label>
                                        <textarea class="form-control summernote1" name="Comment" style="height: 300px;" required>
                @if ($notesheet != null && $notesheet->ChecklistComment != null)
{!! $notesheet->ChecklistComment !!}
@endif
              </textarea>
                                    </div>


                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary"
                                            data-bs-dismiss="modal">Close</button>
                                        <button type="submit" class="btn btn-primary" name="noteSheetSubmit"
                                            value="{{ $notesheet != null ? '1' : '' }}">Submit</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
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

                <!-- instruction request Modal -->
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


                    {{-- send back --}}
                    {{-- allow access from SO --}}


                    <!-- send back Modal -->
                    <div class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" id="sendBackModal" tabindex="-1" role="dialog"
                        aria-labelledby="sendBackModal" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalLabel">မှတ်ချက်ထည့်သွင်းရန်</h5>
                                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <form action="{{ route('sendback', $application_head->id) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="application_head_id" value="application_head->id">
                                        <div class="form-group">
                                            <textarea class="form-control" name="Comment" style="height: 300px;" placeholder="Send back Reasons go here...."
                                                required></textarea>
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
                    <div class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" id="approveModal" tabindex="-1" aria-labelledby="approveModal"
                        aria-hidden="true">
                        <div class="modal-dialog modal-lg modal-dialog-centered">

                            <div class="modal-content">
                                <form action="{{ route('approve', $application_head->id) }}" method="post"
                                    enctype='multipart/form-data'>
                                    @csrf
                                    <div class="modal-header">
                                        <label class="modal-title "
                                            id="exampleModalLabel">{{ $application_head->subject }}</label>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <table class="table table-bordered table-responsive" id="TableHeader">
                                            <thead>
                                                <tr>
                                                <tr>
                                                    <th class="mm"></th>
                                                    <th class="mm">ရာထူး</th>
                                                    <th class="mm">ပြည်တွင်း / ပြည်ပ</th>
                                                    <th class="mm">စုစုပေါင်း</th>
                                                    <th class="mm">ပြန်လည်ပြင်ဆင်ရန်</th>
                                                </tr>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @php
                                                    $i = 1;
                                                @endphp
                                                @foreach ($application_head->app_detail_labour_increases as $result)
                                                    <tr>
                                                        <td>
                                                            <div class="form-check">
                                                                <input class="form-check-input" type="checkbox"
                                                                    value="{{ $result->id }}"
                                                                    name="check{{ $result->id }}" checked>
                                                            </div>
                                                        </td>
                                                        <td>{{ $result->position->PositionName }}</td>
                                                        <td>{{ $result->labourtype->name }}</td>
                                                        <td>{{ $result->quantity }}</td>
                                                        <td> <input type="text" name="increase{{ $result->id }}"
                                                                class="form-control check-{{ $result->id }}"
                                                                id="increaseNew{{ $result->id }}" disabled></td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>

                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary"
                                            data-bs-dismiss="modal">Close</button>
                                        <button type="submit" class="btn btn-primary">Approve</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- reject Modal -->
                    <div class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" id="rejectModal" tabindex="-1" role="dialog"
                        aria-labelledby="rejectModal" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalLabel">မှတ်ချက်ထည့်သွင်းရန်</h5>
                                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <form action="{{ route('reject', $application_head->id) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="application_head_id" value="application_head->id">
                                        <div class="form-group">
                                            <textarea class="form-control" name="Comment" style="height: 300px;" placeholder="Reject Reasons go here...."
                                                required></textarea>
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



    {{-- reply letter --}}
    <div id="ReplyLetter" class="tabcontent mb-5" style="">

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
            <input type="text" hidden id="date_sourceID"
                value="{{ \Carbon\Carbon::parse(now())->format('d-m-Y') }}" />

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
            <script type="text/javascript">
                $(document).ready(function() {
                    var dd = document.getElementById("date_sourceID").value;
                    document.getElementById("date1").innerHTML = uniConvert(dd);
                });
            </script>

            <div class="row mt-2">
                <div class="col-md-6">
                    <p>တယ်လီဖုန်း&nbsp;-{{ $micInfo->phone }}</p>
                </div>
                <div class="col-md-6" style="text-align: right;">
                    <p style="margin-right:50px;">စာအမှတ်၊ <span id="ApproveLetterNo"></span></p>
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
                        <p> {{ en2mm($application_head->PermitNo) }} <span id="PermitDate"></span></p>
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
                        <p> {{ $application_head->status_id == 9 ? $application_head->profile->BusinessTypeDes : '' }}
                        </p>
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
                                {{$application_head->profile->PermitDate ? '( '.formatPeriodMM(DateTime::createFromFormat('Y-m-d',  $application_head->profile->PermitDate)->format('d-m-Y')).')' : ''}}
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
                        <p style="margin-left:20px;">(ဃ) လုပ်ငန်းတည်နေရာ</p>
                    </div>
                    <div class="col-md-9">
                        {{-- <p> {{ $application_head->profile->LocalAddress }}</p> --}}
                        <p>{{ $application_head->profile->permit_land->LandName }}</p>
                    </div>

                    <div class="col-md-3">
                        <p style="margin-left:20px;">(င) လုပ်ငန်းအမျိုးအစား</p>
                    </div>
                    <div class="col-md-9">
                        <p> {{ $application_head->profile->BusinessTypeDes }}</p>
                    </div>
                </div>
            @endif

            <p style="display: inline-block;">၂။ </p>
            <p style="display: inline-block;margin-left:15px;"><span class="ms-4">ကုမ္ပဏီက ရည်ညွှန်းပါစာဖြင့်
                    တင်ပြလာခြင်းအပေါ် အောက်ပါအတိုင်း ဝန်ထမ်းတိုးမြှင့် ခွင့်ပြုကြောင်းအကြောင်းကြားပါသည်-</span></p>
            <table class="table table-borderless" style="margin-left: 50px;border-color:white;">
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
                        <td>{{ $proposalForeign ? en2mm($proposalForeign).' ဦး' : '-' }}</td>
                        <td>{{ $totalForeignInc ? en2mm($totalForeignInc).' ဦး' : '-' }}</td>
                        <td>{{ $foreignIncreaseNow ? en2mm($foreignIncreaseNow).' ဦး' : '-' }}</td>
                        <td>{{ $totalForeign ? en2mm($totalForeign).' ဦး' : '-' }}</td>

                    </tr>
                    <tr>
                        <td>(ခ)</td>
                        <td>ပြည်တွင်း</td>
                        <td>{{ $proposalLocal ? en2mm($proposalLocal).' ဦး' : '-' }}</td>
                        <td>{{ $totalLocalInc ? en2mm($totalLocalInc).' ဦး' : '-' }}</td>
                        <td>{{ $localIncreaseNow ? en2mm($localIncreaseNow).' ဦး' : '-' }}</td>
                        <td>{{ $totalLocal ? en2mm($totalLocal).' ဦး' : '-' }}</td>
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
                        <p>မိတ္တူကို <button
                                class="btn btn-sm btn-outline-primary ms-4 {{ Auth::user()->rank->IsCaseOfficer == 1 ? '' : 'd-none' }} {{ $application_head->status_id == 9 ? 'd-none' : '' }}"
                                data-bs-toggle="modal" data-bs-target="#sendToModal">Edit</button></p>
                        @if ($receiver != null && $receiver->CopyTo != null)
                            <p class="ms-5">{!! $receiver->CopyTo !!} </p>
                        @else
                            <p class="ms-5">ရုံးလက်ခံ</p>
                            <p class="ms-5">မျှောစာတွဲ</p>
                        @endif

                    </div>

                </div>
            </div>
        </div>

        <a href="{{ route('labourIncrease.print', $application_head->id) }}" class="btn btn-primary my-5"
            style="margin-left:60px;" target="blank">Print</a>
    </div>
    </div>
    </div>
    <div class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" id="sendToModal" tabindex="-1" role="dialog" aria-labelledby="sendToModal"
        aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <p class="modal-title text-danger" id="exampleModalLabel">ပေးပို့မည့်တာဝန်ခံ/ ဌာနများ နှင့် မိတ္တူကို
                        ထည့်သွင်းပြင်ဆင်ပါ။</p>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('replyLetterSendTo', $application_head->id) }}" method="POST">
                        <input type="hidden" name="formId" value="{{ $formId }}">
                        @csrf
                        {{-- <div class="form-group mt-3">
            <label class="mb-1 text-primary">သို့</label>
            <textarea class="form-control summernote" name="sendTo">
              @if ($receiver != null && $receiver->SendTo != null)
                <p style="line-height:2;">{!! $receiver->SendTo !!}</p>
              @else
              <p style="line-height: 2">
                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;မန်နေဂျင်းဒါရိုက်တာ <br>
                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;{{$application_head->profile->CompanyName}} <br>
              </p>
              @endif
            </textarea>
          </div>
          <div class="form-group">
            <label class="mb-1 text-primary">အမှတ်စဉ် ၂ နှင့် ၃ အားပြင်လည်ပြင်ဆင်လိုပါက ထည့်သွင်းပါရန်</label>
            <textarea class="form-control summernote" name="description">
              @if ($receiver != null && $receiver->Description != null)
                {!! $receiver->Description !!}
              @else
                ၂။&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;ကုမ္ပဏီက ရည်ညွှန်းပါစာဖြင့် တင်ပြလာခြင်း ကိစ္စနှင့်စပ်လျဉ်း၍ ထုတ်လုပ်ရောင်းချမှုအချိုးကို <span class="localReplySale"> </span> <span class="foreignReplySale"></span> ပြောင်းလဲခွင့်ပြုကြောင်းနှင့် လိုအပ်သလို ဆက်လက်ဆောင်ရွက်နိုင်ရန်အကြောင်းကြားပါသည်။
              @endif
            </textarea>
          </div> --}}
                        <div class="form-group mt-3">
                            <label class="mb-1 text-primary">မိတ္တူကို</label>
                            <textarea class="form-control summernote" name="copyTo">
              @if ($receiver != null && $receiver->CopyTo != null)
{!! $receiver->CopyTo !!}
@else
<p style="line-height:2;">
                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;ရန်ကုန်တိုင်းဒေသကြီးဦးစီးမှူးရုံး၊ ရင်းနှီးမြှုပ်နှံမှုနှင့် ကုမ္ပဏီများညွှန်ကြားမှုဦးစီးဌာန<br>
                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;@if ($application_head->status_id != 9)
{{ $application_head->profile->CompanyName }}
@else
{{ $application_head->CompanyName }}
@endif <br>
                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;ရုံးလက်ခံ<br>
                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;မျှောစာတွဲ <br>
              </p>
@endif
            </textarea>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="submit" name="btnSubmit" class="btn btn-primary"
                                value="{{ $receiver != null ? '1' : '' }}">Submit</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <script>
        // $(document).ready(function() {

        //     let finishLabour = {{ $finishLabour }};
        //     let permitList = {{ $permitList }};
        //     let total = finishLabour + permitList;

        //     let foreignIncreaseNow = {{ $foreignIncreaseNow }};
        //     let localIncreaseNow = {{ $localIncreaseNow }};

        //     let totalLocalInc = {{ $totalLocalInc }};
        //     let totalForeignInc = {{ $totalForeignInc }};

        //     let forRatio = ((finishLabour / total) * 100).toFixed(0);
        //     let localRatio = ((permitList / total) * 100).toFixed(0);
        //     localRatio = myanmarNumToWord.convertToBurmeseNumber(localRatio) + '%';
        //     forRatio = myanmarNumToWord.convertToBurmeseNumber(forRatio) + '%';

        //     if (foreignIncreaseNow == 0) {
        //         $('.foreignIncrease').text('-');
        //     } else {
        //         $('.foreignIncrease').text(myanmarNumToWord.convertToBurmeseNumber({{ $foreignIncreaseNow }}) +
        //             ' ဦး');
        //     }
        //     if (localIncreaseNow == 0) {
        //         $('.localIncrease').text('-');
        //     } else {
        //         $('.localIncrease').text(myanmarNumToWord.convertToBurmeseNumber({{ $localIncreaseNow }}) +
        //             ' ဦး');
        //     }

        //     if (totalLocalInc == 0) {
        //         $('.localPreviouseIncrease').text('-');
        //     } else {
        //         $('.localPreviouseIncrease').text(myanmarNumToWord.convertToBurmeseNumber({{ $totalLocalInc }}) +
        //             ' ဦး');

        //     }
        //     if (totalForeignInc == 0) {
        //         $('.foreignPreviouseIncrease').text('-');
        //     } else {
        //         $('.foreignPreviouseIncrease').text(myanmarNumToWord.convertToBurmeseNumber(
        //             {{ $totalForeignInc }}) + ' ဦး');
        //     }


        //     $('#foreignAppointed').text(myanmarNumToWord.convertToBurmeseNumber({{ $finishLabour }}) + ' ဦး ');
        //     $('#foreignAppointedLeft').text(myanmarNumToWord.convertToBurmeseNumber({{ $totalForeign }} -
        //         {{ $finishLabour }}) + ' ဦး');
        //     $('#foreignRatio').text(myanmarNumToWord.convertToBurmeseNumber(forRatio));

        //     $('#localAppointed').text(myanmarNumToWord.convertToBurmeseNumber({{ $permitList }}) + ' ဦး ');
        //     $('#localAppointedLeft').text(myanmarNumToWord.convertToBurmeseNumber({{ $totalLocal }} -
        //         {{ $permitList }}) + ' ဦး');
        //     $('#localRatio').text(myanmarNumToWord.convertToBurmeseNumber(localRatio));

        //     $('.foreignProposal').text(myanmarNumToWord.convertToBurmeseNumber({{ $proposalForeign }}) + ' ဦး');
        //     $('.foreignTotal').text(myanmarNumToWord.convertToBurmeseNumber({{ $totalForeign }}) + ' ဦး');
        //     $('.localProposal').text(myanmarNumToWord.convertToBurmeseNumber({{ $proposalLocal }}) + ' ဦး');
        //     $('.localTotal').text(myanmarNumToWord.convertToBurmeseNumber({{ $totalLocal }}) + ' ဦး');
        // });
    </script>
    <script>
        var toname = "{{ URL::route('toAdminName') }}";
    </script>
    <script>
        tinymce.init({
            selector: '#custom_remark',
            branding: false,
        });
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

@endsection

@section('scriptsAdmin')
    <script src="{{ mix('js/customJSFiles/admins/replyLetter.js') }}"></script>
    <script src="{{ mix('js/customJSFiles/admins/admins.js') }}"></script>

    <script>
        $(document).ready(function() {
            $('.summernote').summernote({
                height: 250,
                toolbar: false,
            }).on("summernote.enter", function(we, e) {
                $(this).summernote('pasteHTML', '<br>&VeryThinSpace;');
                e.preventDefault();
            });

        });
    </script>
    <script>
        $(document).ready(function() {
            $("input[type='checkbox']").change(function() {
                if (this.checked == true) {
                    $(".check-" + this.value).attr('disabled', true);
                } else {
                    $(".check-" + this.value).attr('disabled', false);
                }
            })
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
