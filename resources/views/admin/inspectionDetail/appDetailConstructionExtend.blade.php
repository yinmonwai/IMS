@extends('layouts.adminLayout')
@section('content')
    <script type="text/javascript" src="{{ asset('wintouni/tlsDebug.js') }}"></script>
    <script type="text/javascript" src="{{ asset('wintouni/tlsMyanmarConverter.js') }}"></script>
    <script type="text/javascript" src="{{ asset('wintouni/tlsMyanmarConverterData.js') }}"></script>
    <script src="{{ asset('js/customJSFiles/amend/amendReplyLetter.js') }}"></script>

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
    <div class="" style="margin-top: 100px;">
        <div class="tab">
            <button class="tablinks notesheet btn btn-primary" onclick="openCity(event, 'NoteSheet')" id="defaultOpen"
                style="opacity: 0.8; border-radius:0;">Note Sheet</button>
            <button class="tablinks replyletter btn btn-primary" onclick="openCity(event, 'ReplyLetter')"
                style="opacity: 0.8; border-radius:0; margin-left:-6px;">Reply Letter</button>
            <button class="tablinks AmendCard btn btn-primary" onclick="openCity(event, 'AmendCard')"
                style="opacity: 0.8; border-radius:0; margin-left:-6px;">Amend Card</button>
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
                        <p>
                            ရက်စွဲ : <span id="date1"></span>
                        </p>
                    </div>
                    <input type="text" hidden id="date_sourceID"
                        value="{{ \Carbon\Carbon::parse($application_head->ApprovedDate)->format('d-m-Y') }}" />
                    <script type="text/javascript">
                        $(document).ready(function() {
                            var dd = document.getElementById("date_sourceID").value;
                            document.getElementById("date1").innerHTML = uniConvert(dd);
                        });
                    </script>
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
                </div>

                <br>

                <p class="mt-4" style="font-weight: bold;">စိစစ်တင်ပြချက်</p>

                <div class="row mt-3">
                    <table class="table table-bordered table-responsive text-center" id="TableHeader">
                        <thead>
                            <tr>
                                <th>အကြောင်းအရာ</th>
                                <th>တည်ဆောက်ရေးကာလ</th>
                                <th>တည်ဆောက်ရေးကာလသက်တမ်း</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($application_head->construction_extend_history as $result)
                                @if ($result->ApplyTimes == 0)
                                    <tr>
                                        <td>မူလ</td>
                                        <td>{{ formatDateMM($result->construction_date_from) }} မှ {{ formatDateMM($result->construction_date_to) }} ထိ</td>
                                        <td>{{ formatPeriodMM($result->ConstructionYear,$result->ConstructionMonth,$result->ConstructionDay) }}</td>
                                        {{-- @if ($result->ConstructionYear != null && $result->ConstructionMonth != null && $result->ConstructionDay != null)
                                            <td>{{ $result->ConstructionYear }}နှစ် {{ $result->ConstructionMonth }}လ
                                                {{ $result->ConstructionDay }}ရက်</td>
                                        @elseif($result->ConstructionYear != null && $result->ConstructionMonth != null && $result->ConstructionDay == null)
                                            <td>{{ $result->ConstructionYear }}နှစ် {{ $result->ConstructionMonth }}လ
                                            </td>
                                        @elseif($result->ConstructionYear != null && $result->ConstructionMonth == null && $result->ConstructionDay != null)
                                            <td>{{ $result->ConstructionYear }}နှစ် {{ $result->ConstructionDay }}ရက်</td>
                                        @elseif($result->ConstructionYear == null && $result->ConstructionMonth != null && $result->ConstructionDay != null)
                                            <td> {{ $result->ConstructionMonth }}လ {{ $result->ConstructionDay }}ရက်</td>
                                        @elseif($result->ConstructionYear != null && $result->ConstructionMonth == null && $result->ConstructionDay == null)
                                            <td>{{ $result->ConstructionYear }}နှစ် </td>
                                        @elseif($result->ConstructionYear == null && $result->ConstructionMonth != null && $result->ConstructionDay == null)
                                            <td>{{ $result->ConstructionMonth }}လ </td>
                                        @endif --}}
                                    </tr>
                                @endif
                                @if ($result->ApplyTimes == 1)
                                    <tr>
                                        <td>ပထမအကြိမ်</td>
                                        <td>{{ formatDateMM($result->construction_date_from) }} မှ {{ formatDateMM($result->construction_date_to) }} ထိ</td>
                                        <td>{{ formatPeriodMM($result->ConstructionYear,$result->ConstructionMonth,$result->ConstructionDay) }}</td>
                                        {{-- @if ($result->ConstructionYear != null && $result->ConstructionMonth != null && $result->ConstructionDay != null)
                                            <td>{{ $result->ConstructionYear }}နှစ် {{ $result->ConstructionMonth }}လ
                                                {{ $result->ConstructionDay }}ရက်</td>
                                        @elseif($result->ConstructionYear != null && $result->ConstructionMonth != null && $result->ConstructionDay == null)
                                            <td>{{ $result->ConstructionYear }}နှစ် {{ $result->ConstructionMonth }}လ
                                            </td>
                                        @elseif($result->ConstructionYear != null && $result->ConstructionMonth == null && $result->ConstructionDay != null)
                                            <td>{{ $result->ConstructionYear }}နှစ် {{ $result->ConstructionDay }}ရက်</td>
                                        @elseif($result->ConstructionYear == null && $result->ConstructionMonth != null && $result->ConstructionDay != null)
                                            <td> {{ $result->ConstructionMonth }}လ {{ $result->ConstructionDay }}ရက်</td>
                                        @elseif($result->ConstructionYear != null && $result->ConstructionMonth == null && $result->ConstructionDay == null)
                                            <td>{{ $result->ConstructionYear }}နှစ် </td>
                                        @elseif($result->ConstructionYear == null && $result->ConstructionMonth != null && $result->ConstructionDay == null)
                                            <td>{{ $result->ConstructionMonth }}လ </td>
                                        @endif --}}
                                    </tr>
                                @endif
                                @if ($result->ApplyTimes == 2)
                                    <tr>
                                        <td>ဒုတိယအကြိမ်</td>
                                        <td>{{ formatDateMM($result->construction_date_from) }} မှ {{ formatDateMM($result->construction_date_to) }} ထိ</td>
                                        <td>{{ formatPeriodMM($result->ConstructionYear,$result->ConstructionMonth,$result->ConstructionDay) }}</td>
                                        {{-- @if ($result->ConstructionYear != null && $result->ConstructionMonth != null && $result->ConstructionDay != null)
                                            <td>{{ $result->ConstructionYear }}နှစ် {{ $result->ConstructionMonth }}လ
                                                {{ $result->ConstructionDay }}ရက်</td>
                                        @elseif($result->ConstructionYear != null && $result->ConstructionMonth != null && $result->ConstructionDay == null)
                                            <td>{{ $result->ConstructionYear }}နှစ် {{ $result->ConstructionMonth }}လ
                                            </td>
                                        @elseif($result->ConstructionYear != null && $result->ConstructionMonth == null && $result->ConstructionDay != null)
                                            <td>{{ $result->ConstructionYear }}နှစ် {{ $result->ConstructionDay }}ရက်</td>
                                        @elseif($result->ConstructionYear == null && $result->ConstructionMonth != null && $result->ConstructionDay != null)
                                            <td> {{ $result->ConstructionMonth }}လ {{ $result->ConstructionDay }}ရက်</td>
                                        @elseif($result->ConstructionYear != null && $result->ConstructionMonth == null && $result->ConstructionDay == null)
                                            <td>{{ $result->ConstructionYear }}နှစ် </td>
                                        @elseif($result->ConstructionYear == null && $result->ConstructionMonth != null && $result->ConstructionDay == null)
                                            <td>{{ $result->ConstructionMonth }}လ </td>
                                        @endif --}}
                                    </tr>
                                @endif
                                @if ($result->ApplyTimes == 3)
                                    <tr>
                                        <td>ထပ်တိုး</td>
                                        <td>{{ formatDateMM($result->construction_date_from) }} မှ {{ formatDateMM($result->construction_date_to) }} ထိ</td>
                                        <td>{{ formatPeriodMM($result->ConstructionYear,$result->ConstructionMonth,$result->ConstructionDay) }}</td>
                                        {{-- @if ($result->ConstructionYear != null && $result->ConstructionMonth != null && $result->ConstructionDay != null)
                                            <td>{{ $result->ConstructionYear }}နှစ် {{ $result->ConstructionMonth }}လ
                                                {{ $result->ConstructionDay }}ရက်</td>
                                        @elseif($result->ConstructionYear != null && $result->ConstructionMonth != null && $result->ConstructionDay == null)
                                            <td>{{ $result->ConstructionYear }}နှစ် {{ $result->ConstructionMonth }}လ
                                            </td>
                                        @elseif($result->ConstructionYear != null && $result->ConstructionMonth == null && $result->ConstructionDay != null)
                                            <td>{{ $result->ConstructionYear }}နှစ် {{ $result->ConstructionDay }}ရက်</td>
                                        @elseif($result->ConstructionYear == null && $result->ConstructionMonth != null && $result->ConstructionDay != null)
                                            <td> {{ $result->ConstructionMonth }}လ {{ $result->ConstructionDay }}ရက်</td>
                                        @elseif($result->ConstructionYear != null && $result->ConstructionMonth == null && $result->ConstructionDay == null)
                                            <td>{{ $result->ConstructionYear }}နှစ် </td>
                                        @elseif($result->ConstructionYear == null && $result->ConstructionMonth != null && $result->ConstructionDay == null)
                                            <td>{{ $result->ConstructionMonth }}လ </td>
                                        @endif --}}
                                    </tr>
                                @endif
                            @endforeach
                            @if ($constructionPeriod != null)
                                <tr>
                                    <td>ယခု</td>
                                    <td>{{ formatDateMM($constructionPeriod->construction_date_from) }} မှ {{ formatDateMM($constructionPeriod->construction_date_to) }} ထိ</td>
                                    <td>{{ formatPeriodMM($constructionPeriod->ConstructionYear,$constructionPeriod->ConstructionMonth,$constructionPeriod->ConstructionDay) }}</td>
                                    {{-- @if ($constructionPeriod->ConstructionYear != null && $constructionPeriod->ConstructionMonth != null)
                                        <td>{{ $constructionPeriod->ConstructionYear }}နှစ်
                                            {{ $constructionPeriod->ConstructionMonth }}လ</td>
                                    @elseif($constructionPeriod->ConstructionYear == null)
                                        <td>{{ $constructionPeriod->ConstructionMonth }}လ</td>
                                    @elseif($constructionPeriod->ConstructionMonth == null)
                                        <td>{{ $constructionPeriod->ConstructionYear }}နှစ်</td>
                                    @endif --}}
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
                <br>
                <div class="row mb-3">
                    <div class="col-6">
                        <label for="">တိုးမြှင့်ရသည့်အကြောင်းအရင်း -<span class="text-danger">
                                {{ $application_head->reason }}</span> </label>
                    </div>
                </div>
                <div class="mx-2">
                    <h4>ဖိုင်တွဲများ</h4>
                    @foreach ($attaches as $attach)
                        <div class="row">
                            <div class="col">
                                <p>{{ $attach->attach_description->nameMM }}</p>
                            </div>
                            <div class="col">
                                <a href="{{ URL::to($attach->path) }}" class="btn btn-outline-green">View</a>
                            </div>
                        </div>
                        <hr class="text-center" style="max-width: 95%;">
                    @endforeach
                </div>
                <div class="row {{ $application_head->status_id == 1 ? 'd-none' : '' }}">
                    <div class="col-md-12 mt-3">
                        <span>တည်ဆောက်ရေးကာလသတ်မှတ်ပေးရန်
                        </span>
                        <br>
                        <a class="btn btn-sm btn-success mt-2 @if ($application_head->status_id == 11 ||
                            $application_head->status_id == 12 ||
                            $application_head->status_id == 9) d-none @endif"
                            data-bs-toggle="modal" data-bs-target="#construction_info"><i class="fa fa-plus-circle"></i>
                            New</a>
                        <div class="form-group">
                            <div class="row mt-1">
                                <div class="col-sm-12">
                                    <table class="table table-bordered text-center">
                                        <thead>
                                            <tr>
                                                <th class="sorting">
                                                    <span class="">အကြောင်းအရာ</span>
                                                </th>
                                                <th class="sorting">
                                                    <span class="">တည်ဆောက်ရေးကာလ </span>
                                                </th>
                                                <th class="sorting">
                                                    <span class="">တည်ဆောက်ရေးကာလသက်တမ်း </span>
                                                </th>
                                                <th class="@if ($application_head->status_id == 11 ||
                                                    $application_head->status_id == 12 ||
                                                    $application_head->status_id == 9) d-none @endif">
                                                    <span class="">လုပ်ဆောင်ချက်</span>
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @if ($constructionPeriodAdmin->count() == 0)
                                                <tr>
                                                    <td colspan="4"> <b>There is no data. </b> </td>
                                                </tr>
                                            @else
                                                @foreach ($constructionPeriodAdmin as $result)
                                                    <tr>
                                                        @if ($result->ApplyTimes == 1)
                                                            <td>ပထမအကြိမ်</td>
                                                        @elseif($result->ApplyTimes == 2)
                                                            <td>ဒုတိယအကြိမ်</td>
                                                        @elseif($result->ApplyTimes == 3)
                                                            <td>ထပ်တိုး</td>
                                                        @endif
                                                        <td>{{ $result->construction_date_from }} မှ
                                                            {{ $result->construction_date_to }} ထိ</td>
                                                        @if ($result->ConstructionYear != null && $result->ConstructionMonth != null && $result->ConstructionDay != null)
                                                            <td>{{ $result->ConstructionYear }}နှစ်
                                                                {{ $result->ConstructionMonth }}လ
                                                                {{ $result->ConstructionDay }}ရက်</td>
                                                        @elseif($result->ConstructionYear != null && $result->ConstructionMonth != null && $result->ConstructionDay == null)
                                                            <td>{{ $result->ConstructionYear }}နှစ်
                                                                {{ $result->ConstructionMonth }}လ </td>
                                                        @elseif($result->ConstructionYear != null && $result->ConstructionMonth == null && $result->ConstructionDay != null)
                                                            <td>{{ $result->ConstructionYear }}နှစ်
                                                                {{ $result->ConstructionDay }}ရက်</td>
                                                        @elseif($result->ConstructionYear == null && $result->ConstructionMonth != null && $result->ConstructionDay != null)
                                                            <td> {{ $result->ConstructionMonth }}လ
                                                                {{ $result->ConstructionDay }}ရက်</td>
                                                        @elseif($result->ConstructionYear != null && $result->ConstructionMonth == null && $result->ConstructionDay == null)
                                                            <td>{{ $result->ConstructionYear }}နှစ် </td>
                                                        @elseif($result->ConstructionYear == null && $result->ConstructionMonth != null && $result->ConstructionDay == null)
                                                            <td>{{ $result->ConstructionMonth }}လ </td>
                                                        @endif
                                                        <td class="@if ($application_head->status_id == 11 ||
                                                            $application_head->status_id == 12 ||
                                                            $application_head->status_id == 9) d-none @endif">
                                                            <a class="btn btn-danger btn-sm" type="button"
                                                                href="{{ route('constructionPeriodDelete', ['id' => $result->id, 'headId' => $application_head->id]) }}"
                                                                onclick="return confirm('Are you sure you want to delete?')"><i
                                                                    class="far fa-trash-alt"></i>
                                                            </a>
                                                        </td>

                                                    </tr>
                                                @endforeach
                                            @endif

                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>


                {{-- form Id (outbox, inprocess, turndown, reject) not allow to show  --}}
                <form action="{{ route('applicationSend') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <input type="hidden" name="application_head_id" value="{{ $application_head->id }}">


                    {{-- Check List | only show for assign and reapply state(case officer) --}}
                    {{-- <div class="{{($formId > 1) ? 'd-none':''}}"> --}}
                    <div class="mt-3 {{ Auth::user()->id == $application_head->caseOfficer_id ? '' : 'd-none' }}"
                        style="margin-top: 5px;">
                        @foreach ($checklists as $cl)
                            <input type="checkbox" id="check{{ $cl->id }}" name="checkList{{ $cl->id }}"
                                value="{{ $cl->id }}" class="mb-3">
                            <label for="check{{ $cl->id }}" class="mb-3">
                                {{ $cl->checklist }}
                            </label>
                            <br>
                        @endforeach
                    </div>
                    {{-- </div> --}}

                    {{-- Selected Check List --}}
                    {{-- hide from assign and reapply state --}}
                    <div class="mt-3 {{ $application_head->status_id <= 2 || $application_head->status_id == 10 ? 'd-none' : '' }}"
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
                    </div>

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
                                                <a href="{{ URL::to($ra->path) }}"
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


                    <div
                        class="mt-3 {{ $application_head->status_id == 2 && $application_head->assign_mgs ? '' : 'd-none' }}">
                        <label for="" class="mt-2 text-danger">Assign Comment -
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



                        <button type="submit"
                            class="btn btn-primary {{ $application_head->status_id == 1 || $application_head->status_id == 5 || $application_head->status_id == 9 || $application_head->status_id == 7 || $application_head->status_id == 11 || $application_head->status_id == 12 ? 'd-none' : '' }}"
                            style="font-weight: lighter; font-size: 15px; width: 80px;" name="submit"
                            value="submit">Submit
                        </button>

                        @if (Auth::user()->rank_id >= 2)
                            <a href=""
                                class="btn btn-success ml-3 my-4 {{ $application_head->status_id != 12 ? 'd-none' : '' }}"
                                data-bs-toggle="modal" data-bs-target="#approveModal"
                                style="font-weight: lighter; font-size: 15px;">Approve</a>
                        @endif

                        @if (Auth::user()->rank_id >= 2)
                            <a href=""
                                class="btn btn-info ml-3 my-4 {{ $application_head->status_id == 11 || $application_head->status_id == 12 || $application_head->status_id == 9 || $application_head->status_id == 1 ? 'd-none' : '' }}"
                                data-bs-toggle="modal" data-bs-target="#paymentRequestModal"
                                style="font-weight: lighter; font-size: 15px;">Payment Request</a>
                        @endif

                        @if (Auth::user()->rank_id >= 2)
                            <a href=""
                                class="btn btn-warning ml-3 my-4 {{ $application_head->status_id == 1 || $application_head->status_id == 5 || $application_head->status_id == 9 || $application_head->status_id == 7 || $application_head->status_id == 11 || $application_head->status_id == 12 ? 'd-none' : '' }}"
                                data-bs-toggle="modal" data-bs-target="#sendBackModal"
                                style="font-weight: lighter; font-size: 15px;">Send Back</a>
                        @endif

                        @if (Auth::user()->rank_id >= 2)
                            <a href=""
                                class="btn btn-danger ml-3 my-4 {{ $application_head->status_id == 1 || $application_head->status_id == 5 || $application_head->status_id == 9 || $application_head->status_id == 7 || $application_head->status_id == 11 || $application_head->status_id == 12 ? 'd-none' : '' }}"
                                data-bs-toggle="modal" data-bs-target="#rejectModal"
                                style="font-weight: lighter; font-size: 15px;">Reject</a>
                        @endif

                    </div>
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

                <div class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" id="paymentRequestModal" tabindex="-1" role="dialog"
                    aria-labelledby="requestModal" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="exampleModalLabel">ငွေသွင်းရန်အကြောင်းကြားခြင်း</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <form action="{{ route('RequestPaymentAmend', $application_head->id) }}" method="POST">
                                    @csrf
                                    <div class="row mb-3">
                                        <div class=" col-12 mt-2">
                                            <textarea class="form-control" name="meetingComment" style="height: 200px;" placeholder="မှတ်ချက်ရေးပါ ...."
                                                required></textarea>
                                        </div>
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

                <!-- approve request Modal -->
                <div class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" id="approveModal" tabindex="-1" role="dialog" aria-labelledby="requestModal"
                    aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="exampleModalLabel">အစည်းအဝေးမှတ်တမ်းဖြည့်သွင်းရန်</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <form action="{{ route('approve', $application_head->id) }}" method="POST">
                                    @csrf
                                    <div class="row mb-3">
                                        <div class="col-6">
                                            <fieldset class="form-group">
                                                <label><span>အစည်းအဝေးကျင်းပသည့်ရက်စွဲ</span></label>
                                                <input type="date" class="form-control mt-3" name="meetingDate"
                                                    required>
                                            </fieldset>
                                        </div>
                                        <div class="col-6">
                                            <fieldset class="form-group">
                                                <label><span>အကြိမ်မြောက်</span></label>
                                                <input type="text" class="form-control mt-3" name="meetingTimes"
                                                    required>
                                            </fieldset>
                                        </div>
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

                {{-- construction period modal  --}}
                <div class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" id="construction_info" tabindex="-1" role="dialog"
                    aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-lg" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="exampleModalLabel"><span
                                        class="">တည်ဆောက်ရေးကာလသတ်မှတ်ရန်
                                    </span></h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <form method="POST" action="{{ route('constructionPeriodStore') }}"
                                enctype="multipart/form-data">
                                @csrf
                                <div class="modal-body ">
                                    <ul id="errorConstruction">

                                    </ul>
                                    <div class="row">
                                        <input type="text" hidden value="{{ $application_head->id }}"
                                            name="head_id">
                                        <div class="col-12 mt-3">
                                            <fieldset class="form-group">
                                                <label><span class="">တည်ဆောက်ရေးကာလနှင့်ပတ်သက်သည့်အချက်အလက်
                                                    </span>
                                                </label>
                                                <select class="form-control" name="constructionType" required>
                                                    <option value="">Select</option>
                                                    <option class="" value="1">ပထမအကြိမ်</option>
                                                    <option class="" value="2">ဒုတိယအကြိမ်</option>
                                                    <option class="" value="3">ထပ်တိုး</option>
                                                </select>
                                            </fieldset>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-6 mt-3">
                                            <fieldset class="form-group">
                                                <label><span class="">တည်ဆောက်ရေးကာလ (စတင်)
                                                    </span>
                                                </label>
                                                <input type="date" class="form-control mt-2" name="conStartDate"
                                                    required>
                                            </fieldset>
                                        </div>
                                        <div class="col-6 mt-3">
                                            <fieldset class="form-group">
                                                <label><span class="">တည်ဆောက်ရေးကာလ (ပြီဆုံး)
                                                    </span>
                                                </label>
                                                <input type="date" class="form-control mt-2" name="conEndDate"
                                                    required>
                                            </fieldset>
                                        </div>

                                    </div>
                                    <div class="row">
                                        <div class="col-4 mt-3">
                                            <fieldset class="form-group">
                                                <label><span class="">တည်ဆောက်ရေးကာလ (နှစ်)
                                                    </span>
                                                </label>
                                                <input type="number" class="form-control mt-2" min="0"
                                                    max="100" name="conYear">
                                            </fieldset>
                                        </div>
                                        <div class="col-4 mt-3">
                                            <fieldset class="form-group">
                                                <label><span class="">တည်ဆောက်ရေးကာလ (လ)
                                                    </span>
                                                </label>
                                                <input type="number" class="form-control mt-2" min="1"
                                                    max="12" name="conMonth">
                                            </fieldset>
                                        </div>
                                        <div class="col-4 mt-3">
                                            <fieldset class="form-group">
                                                <label><span class="">တည်ဆောက်ရေးကာလ (ရက်)
                                                    </span>
                                                </label>
                                                <input type="number" class="form-control mt-2" min="1"
                                                    max="31" name="conDay">
                                            </fieldset>
                                        </div>
                                    </div>

                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary"
                                        data-bs-dismiss="modal">Close</button>
                                    <button type="submit" class="btn btn-primary ">Save</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                {{-- form Id (outbox, inprocess, turndown, reject) not allow to show --}}
                @if ($formId == 1 || $formId == 2)
                    <!-- send back Modal -->
                    <div class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" id="sendBackModal" tabindex="-1" role="dialog"
                        aria-labelledby="sendBackModal" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered" role="document" style="max-width: 700px;">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalLabel">မှတ်ချက်ထည့်သွင်းရန်</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                        aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <form action="{{ route('sendback', $application_head->id) }}" method="POST">
                                        @csrf
                                        <label class="mb-2 text-danger">ပြန်လည်ပြင်ဆင်လိုသည့်ဖိုင်အား ရွေးချယ်ပါ။</label>
                                        @foreach ($attaches as $attach)
                                            <div class="row border-bottom p-2">
                                                <div class="col-10">
                                                    <p>
                                                        <input type="checkbox" name="attach{{ $attach->id }}"
                                                            class="mr-4" id="des{{ $attach->id }}">
                                                        <label
                                                            for="des{{ $attach->id }}">{{ $attach->attach_description->name }}</label>
                                                    </p>
                                                </div>
                                                <div class="col-2">
                                                    <a href="{{ URL::to($attach->path) }}"
                                                        class="btn btn-outline-green">View</a>
                                                </div>
                                            </div>
                                        @endforeach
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

            <input type="text" hidden id="approve_Y"
                value="{{ \Carbon\Carbon::parse($application_head->AmendApproveDate)->format('Y') }}" />
            <input type="text" hidden id="approve_M"
                value="{{ \Carbon\Carbon::parse($application_head->AmendApproveDate)->format('m') }}" />
            <input type="text" hidden id="approve_D"
                value="{{ \Carbon\Carbon::parse($application_head->AmendApproveDate)->format('d') }}" />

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

            <input type="text" hidden id="meeting_Y"
                value="{{ \Carbon\Carbon::parse($application_head->meetingDate)->format('Y') }}" />
            <input type="text" hidden id="meeting_M"
                value="{{ \Carbon\Carbon::parse($application_head->meetingDate)->format('m') }}" />
            <input type="text" hidden id="meeting_D"
                value="{{ \Carbon\Carbon::parse($application_head->meetingDate)->format('d') }}" />

            @if ($dateFrom != null)
                <input type="text" hidden id="constructionStartDate_Y"
                    value="{{ \Carbon\Carbon::parse($dateFrom->construction_date_from)->format('Y') }}" />
                <input type="text" hidden id="constructionStartDate_M"
                    value="{{ \Carbon\Carbon::parse($dateFrom->construction_date_from)->format('m') }}" />
                <input type="text" hidden id="constructionStartDate_D"
                    value="{{ \Carbon\Carbon::parse($dateFrom->construction_date_from)->format('d') }}" />

                <input type="text" hidden id="constructionEndDate_Y"
                    value="{{ \Carbon\Carbon::parse($dateTo->construction_date_to)->format('Y') }}" />
                <input type="text" hidden id="constructionEndDate_M"
                    value="{{ \Carbon\Carbon::parse($dateTo->construction_date_to)->format('m') }}" />
                <input type="text" hidden id="constructionEndDate_D"
                    value="{{ \Carbon\Carbon::parse($dateTo->construction_date_to)->format('d') }}" />
            @endif
            @php
                $year = 0;
                $month = 0;
                $day = 0;
                foreach ($constructionPeriodAdmin as $result) {
                    $year += $result->ConstructionYear;
                    $month += $result->ConstructionMonth;
                    $day += $result->ConstructionDay;
                }
                if ($month > 12) {
                    $month = $month - 12;
                    $year = $year + 1;
                } elseif ($month == 12) {
                    $year = $year + 1;
                }
            @endphp
            @php
                $historyYear = $history->year;
                $historyMonth = $history->month;
                $historyDay = $history->day;
                if ($historyMonth > 12) {
                    $historyMonth = $historyMonth - 12;
                    $historyYear = $historyYear + 1;
                } elseif ($historyMonth == 12) {
                    $historyYear = $historyYear + 1;
                }
            @endphp
            <input type="text" hidden id="historyYear" value="{{ $historyYear }}" />
            <input type="text" hidden id="historyMonth" value="{{ $historyMonth }}" />
            <input type="text" hidden id="historyDay" value="{{ $historyDay }}" />

            <input type="text" hidden id="year" value="{{ $year }}" />
            <input type="text" hidden id="month" value="{{ $month }}" />
            <input type="text" hidden id="day" value="{{ $day }}" />
            <script type="text/javascript">
                $(document).ready(function() {
                    var dd = document.getElementById("date_sourceID").value;
                    document.getElementById("date1").innerHTML = uniConvert(dd);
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
            <p style="margin-left:70px;">မန်နေဂျင်းဒါရိုက်တာ</p>
            <p style="margin-left:70px;">{{ $profile->CompanyName }}</p>

            <div class="row">
                <!-- <div class="col" style="width: 100px;">
                  </div> -->
                <div class="col-md-12">
                    <p style="display:inline-block;">အကြောင်းအရာ။</p>
                    <p style="display:inline-block;margin-left:40px;"><b>{{ $application_head->subject }}</b></p>
                </div>
            </div>

            <div class="row">
                <!-- <div class="col-md-2">
                  </div> -->
                <div class="col-md-12">
                    <p style="display:inline-block;">ရည် ညွှန်း ချက်။</p>

                    <p style="display:inline-block;margin-left:40px;">ကုမ္ပဏီ၏ <span class="finalApplyDate"></span>
                        ရက်စွဲပါစာအမှတ် {{ $application_head->ReferenceID }}</p>
                </div>
            </div>

            <p style="display: inline-block;">၁။</p>
            <p style="display: inline-block;margin-left:20px;"><span class="ms-4">ကုမ္ပဏီ၏ အချက်အလက်များမှာ
                    အောက်ပါအတိုင်းဖြစ်ပါသည်-</span></p>
            @if ($application_head->status_id == 9)
                <div class="row" style="margin-left: 28px;">
                    <div class="col-md-3">
                        <p style="margin-left:24px;">(က) ကုမ္ပဏီအမည်</p>
                    </div>
                    <div class="col-md-9">
                        <p> {{ $application_head->CompanyName }} </p>
                    </div>

                    <div class="col-md-3">
                        <p style="margin-left:24px;">(ခ) ခွင့်ပြုမိန့်/အတည်ပြုမိန့် <br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;အမှတ်
                            နှင့် ရက်စွဲ</p>
                    </div>
                    <div class="col-md-9">
                        <p> {{ $application_head->PermitNo }} <span id="PermitDate"></span></p>
                    </div>

                    <div class="col-md-3">
                        <p style="margin-left:24px;">(ဂ) ရင်းနှီးမြှုပ်နှံမှုပုံစံ</p>
                    </div>
                    <div class="col-md-9">
                        <p> {{ $application_head->InvestmentType }}</p>
                    </div>

                    <div class="col-md-3">
                        <p style="margin-left:24px;">(ဃ) လုပ်ငန်းတည်နေရာ</p>
                    </div>
                    <div class="col-md-9">
                        <p> {{ $application_head->LocalAddress }}</p>
                    </div>
                    <div class="col-md-3">
                        <p style="margin-left:24px;">(င) လုပ်ငန်းအမျိုးအစား</p>
                    </div>
                    <div class="col-md-9">
                        <p> {{ $application_head->status_id == 9 ? $application_head->business_activity->nameMM : '' }}
                        </p>
                    </div>
                </div>
            @else
                <div class="row" style="margin-left: 28px;">
                    <div class="col-md-3">
                        <p style="margin-left:24px;">(က) ကုမ္ပဏီအမည်</p>
                    </div>
                    <div class="col-md-9">
                        <p> {{ $application_head->profile->CompanyName }} </p>
                    </div>

                    <div class="col-md-3">
                        <p style="margin-left:24px;">(ခ) ခွင့်ပြုမိန့်/အတည်ပြုမိန့် <br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;အမှတ်
                            နှင့် ရက်စွဲ</p>
                    </div>
                    <div class="col-md-9">
                        <p> {{ $application_head->profile->PermitNo }} <span id="PermitDate"></span></p>
                    </div>

                    <div class="col-md-3">
                        <p style="margin-left:24px;">(ဂ) ရင်းနှီးမြှုပ်နှံမှုပုံစံ</p>
                    </div>
                    <div class="col-md-9">
                        <p> {{ $application_head->profile->InvestmentType }}</p>
                    </div>

                    <div class="col-md-3">
                        <p style="margin-left:24px;">(ဃ) လုပ်ငန်းတည်နေရာ</p>
                    </div>
                    <div class="col-md-9">
                        <p> {{ $application_head->profile->LocalAddress }}</p>
                    </div>

                    <div class="col-md-3">
                        <p style="margin-left:24px;">(င) လုပ်ငန်းအမျိုးအစား</p>
                    </div>
                    <div class="col-md-9">
                        <p> {{ $application_head->profile->businessActivity->nameMM }}</p>
                    </div>
                </div>
            @endif
            <br>

            <p style="display: inline;">၂၊၊</p>

            <p style="display: inline; margin-left:30px;"><span class="ms-2">ကုမ္ပဏီက ရည်ညွှန်းပါစာဖြင့် တင်ပြလာခြင်း
                    ကိစ္စနှင့်စပ်လျဉ်း၍ မြန်မာနိုင်ငံရင်းနှီးမြှုပ်နှံမှုနည်းဥပဒေ
                    @if ($constructionPeriodAdmin->count() == 2)
                        @foreach ($constructionPeriodAdmin as $result)
                            @if ($result->ApplyTimes == 1)
                                ၁၄၁
                                နှင့်
                            @endif
                            @if ($result->ApplyTimes == 2)
                                ၁၄၂
                            @elseif($result->ApplyTimes == 3)
                                ၁၄၂
                            @endif
                        @endforeach
                        တို့
                    @else
                        @foreach ($constructionPeriodAdmin as $result)
                            @if ($result->ApplyTimes == 1)
                                ၁၄၁
                            @elseif($result->ApplyTimes == 2)
                                ၁၄၂
                            @elseif($result->ApplyTimes == 3)
                                ၁၄၂
                            @endif
                        @endforeach
                    @endif
                    နှင့် အညီတည်ဆောက်ရေးကာလကို
                    @if ($constructionPeriodAdmin->count() == 2)
                        @foreach ($constructionPeriodAdmin as $result)
                            @if ($result->ApplyTimes == 1)
                                ပထမအကြိမ်
                                နှင့်
                            @endif
                            @if ($result->ApplyTimes == 2)
                                ဒုတိယအကြိမ်
                            @endif
                            @if ($result->ApplyTimes == 3)
                                နှင့် တတိယအကြိမ်
                            @endif
                        @endforeach
                        သက်တမ်းတိုးမြှင့်ခွင့်ကို
                    @else
                        @foreach ($constructionPeriodAdmin as $result)
                            @if ($result->ApplyTimes == 1)
                                ပထမအကြိမ် အဖြစ်
                            @elseif($result->ApplyTimes == 2)
                                ဒုတိယအကြိမ်အဖြစ်
                            @elseif($result->ApplyTimes == 3)
                                ထပ်တိုးအဖြစ်
                            @endif
                        @endforeach
                    @endif

                    <span id="constructionDateFrom"></span> မှ <span id="constructionDateTo"></span> အထိ
                    @if ($year != 0 && $month != 0 && $day != 0)
                        <span class="year"></span> နှစ် <span class="month"> </span>လ <span class="day"> </span>ရက်
                    @elseif($year != 0 && $month != 0 && $day == 0)
                        <span class="year"></span> နှစ် <span class="month"> </span>လ
                    @elseif($year != 0 && $month == 0 && $day != 0)
                        <span class="year"></span> နှစ် <span class="day"> </span>ရက်
                    @elseif($year == 0 && $month != 0 && $day != 0)
                        <span class="month"> </span>လ <span class="day"> </span>ရက်
                    @elseif($year == 0 && $month != 0 && $day == 0)
                        <span class="month"> </span>လ
                    @elseif($year != 0 && $month == 0 && $day == 0)
                        <span class="year"></span> နှစ်
                    @endif
                    ပြောင်းလဲခွင့်ပြုကြောင်းနှင့် လိုအပ်သလို ဆက်လက်ဆောင်ရွက်နိုင်ရန်
                    အကြောင်းကြားပါသည်။
                </span></p>
            <br>
            <br>
            <p style="display: inline;">၃၊၊</p>
            <p style="display: inline; margin-left:30px;">
                သို့ဖြစ်ပါ၍ တည်ဆောက်ရေးကာလ တိုးမြှင့်ခြင်းအတွက် ကော်မရှင် @if ($profile->formOfInvestment == 'Permit')
                    ခွင့်ပြုမိန့်
                @else
                    အတည်ပြုမိန့်
                    @endif တွင်ပြင်ဆင်ရန် ဝန်ဆောင်ခ ကျပ် @if ($profile->formOfInvestment == 'Permit')
                        ၅၀,၀၀၀(ကျပ်ငါးသောင်းတိတိ)
                    @else
                        ၂၅,၀၀၀(ကျပ်နှစ်သောင်းခွဲတိတိ)
                    @endif အားရင်းနှီးမြှုပ်နှံမှု နှင့်ကုမ္ပဏီများ ညွှန်ကြားမှုဦးစီးဌာနသို့
                    ပေးသွင်းထားသည့်ငွေသွင်းချလန်(မူရင်း)နှင်ကော်မရှင်ခွင့်ပြုမိန့်(မိတ္ထူ)ကိုပေးပို့ရန်နှင့်ခွင့်ပြုမိန့်တွင်တစ်လအတွင်းပြင်ဆင်ရန်အကြောင်းကြားပါသည်။
                    </span></p>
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
                        <p class="ms-5">ညွှန်ကြားရေးမှူးချုပ်၊ပြည်တွင်းအခွန်များဉီးစီးဌာန</p>
                        <p class="ms-5">ညွှန်ကြားရေးမှူးချုပ်၊အကောက်ခွန်ဉီးစီးဌာန</p>
                        <p class="ms-5">ညွှန်ကြားရေးမှူးချုပ်၊ကုန်သွယ်ရေးဉီးစီးဌာန</p>
                        <p class="ms-5">ဌာနဆိုင်ရာပူးပေါင်းလုပ်ငန်းအဖွဲ့</p>
                        <p class="ms-5">ရုံးလက်ခံ</p>
                        <p class="ms-5">မျှောစာတွဲ</p>

                    </div>

                </div>
            </div>
        </div>
        <a href="{{ route('constructionExtend.print', $application_head->id) }}" class="btn btn-primary my-5 "
            style="margin-left:60px;" target="blank">Print</a>
    </div>

    <!-- ------------------------------Amend------------------------------------------------------------------- -->
    {{-- Card Amend --}}
    <div id="AmendCard" class="tabcontent mb-5 position-relative" style="">
        <div class="container" style="line-height: 30px;">
            <div style="display: flex;justify-content: center;">
                <img src="{{ asset('images/mm.png') }}" height="170">
            </div>


            <div class="text-center mb-5" style="font-size:19px;">
                <p class="headfont">ပြည်ထောင်စုသမ္မတမြန်မာနိုင်ငံတော်</p>
                <p class="headfont"><b>မြန်မာနိုင်ငံရင်းနှီးမြှုပ်နှံမှုကော်မရှင်</b></p>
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
                        ကုမ္ပဏီအချက်အလက်အား အောက်ပါအတိုင်း ပြောင်းလဲပြင်ဆင်လိုက်သည်-</span></p>
            </div>


            <div style="padding-left: 10%;" class="fSize">
                <table style="line-height:40px;">
                    <tr style="margin-left: 30px;">
                        <td style="width:250px;"><span style="margin-left: 13px;"><b>(ဋ)
                                    တည်ဆောက်မှု/ပြင်ဆင်မှုကာလ</b></span></td>
                        <td><span style="margin-left: 20px;">
                                @if ($historyYear != 0 && $historyMonth != 0 && $historyDay != 0)
                                    <span class="historyYear"></span> နှစ် <span class="historyMonth"> </span>လ <span
                                        class="historyDay"> </span>ရက်
                                @elseif($historyYear != 0 && $historyMonth != 0 && $historyDay == 0)
                                    <span class="historyYear"></span> နှစ် <span class="historyMonth"> </span>လ
                                @elseif($historyYear != 0 && $historyMonth == 0 && $historyDay != 0)
                                    <span class="historyYear"></span> နှစ် <span class="historyDay"> </span>ရက်
                                @elseif($historyYear == 0 && $historyMonth != 0 && $historyDay != 0)
                                    <span class="historyMonth"> </span>လ <span class="historyDay"> </span>ရက်
                                @elseif($historyYear == 0 && $historyMonth != 0 && $historyDay == 0)
                                    <span class="historyMonth"> </span>လ
                                @elseif($historyYear != 0 && $historyMonth == 0 && $historyDay == 0)
                                    <span class="historyYear"></span> နှစ်
                                @endif
                                +
                                @if ($year != 0 && $month != 0 && $day != 0)
                                    <span class="year"></span> နှစ် <span class="month"> </span>လ <span
                                        class="day"> </span>ရက်
                                @elseif($year != 0 && $month != 0 && $day == 0)
                                    <span class="year"></span> နှစ် <span class="month"> </span>လ
                                @elseif($year != 0 && $month == 0 && $day != 0)
                                    <span class="year"></span> နှစ် <span class="day"> </span>ရက်
                                @elseif($year == 0 && $month != 0 && $day != 0)
                                    <span class="month"> </span>လ <span class="day"> </span>ရက်
                                @elseif($year == 0 && $month != 0 && $day == 0)
                                    <span class="month"> </span>လ
                                @elseif($year != 0 && $month == 0 && $day == 0)
                                    <span class="year"></span> နှစ်
                                @endif
                                (<span id="extendDateFrom"></span> မှ<span id="extendDateTo"></span> ထိ)
                            </span></td>
                    </tr>
                </table>
            </div>

            <div style="padding-left: 5%;" class="fSize">

                <p style="display: inline-block;">၂။</p>
                <p style="display: inline-block;margin-left:20px;"><span class="ms-4">ကုမ္ပဏီအနေဖြင့်
                        မူလကော်မရှင်ဆုံးဖြတ်ချက်တွင် ဖော်ပြထားသည့် စည်းကမ်းသတ်မှတ်ချက်များနှင့်အညီ လိုက်နာဆောင်‌ရွက်ရမည်။
                    </span></p>
            </div>

            <div style="padding-left: 5%;" class="fSize">
                <p style="margin-left:63px;">

                    <span><b>မှတ်ချက်။</b></span><span> ({{ $application_head->meetingTimes }})
                        ကြိမ်မြောက်မြန်မာနိုင်ငံရင်းနှီးမြှုပ်နှံမှုကော်မရှင်အစည်းအဝေးဆုံးဖြတ်ချက်<br><span
                            id="meetingDate" style="margin-left: 70px;"></span>။</span></span>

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
                        <span>ဥက္ကဋ္ဌ(ကိုယ်စား)</span>
                    </div>
                </div>

                <div class="row">
                    <div class="col">

                    </div>
                    <div class="col-md-3">
                        <span>(သန့်စင်လွင်၊ အတွင်းရေးမှူး)</span>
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
        <a href="{{ route('constructionAmend.print', $application_head->id) }}" class="btn btn-primary my-5"
            style="margin-left:60px;" target="blank">Print</a>
    </div>

    <!-- -------------------------------------------------------------------------------------------------- -->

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
    <script src="{{ asset('js/customJSFiles/admins/replyLetter.js') }}"></script>
    <script src="{{ asset('js/customJSFiles/admins/admins.js') }}"></script>
    <script src="{{ asset('js/customJSFiles/admins/constructionPeriod.js') }}"></script>
    <script src="https://unpkg.com/myanmar-num-to-word@latest"></script>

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
