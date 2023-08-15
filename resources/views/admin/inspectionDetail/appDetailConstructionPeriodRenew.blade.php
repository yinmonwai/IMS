@extends('layouts.adminLayout')
@section('content')
    <script type="text/javascript" src="{{ asset('wintouni/tlsDebug.js') }}"></script>
    <script type="text/javascript" src="{{ asset('wintouni/tlsMyanmarConverter.js') }}"></script>
    <script type="text/javascript" src="{{ asset('wintouni/tlsMyanmarConverterData.js') }}"></script>
    <script src="{{ mix('js/customJSFiles/amend/amendReplyLetter.js') }}"></script>
    <script src="{{ mix('js/customJSFiles/admins/constructionPeriod.js') }}"></script>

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
            {{-- <button class="tablinks replyletter btn btn-primary" onclick="openCity(event, 'ReplyLetter')" style="opacity: 0.8; border-radius:0; margin-left:-6px;">Reply Letter</button> --}}
            <button class="tablinks AmendCard btn btn-primary" onclick="openCity(event, 'AmendCard')"
                style="opacity: 0.8; border-radius:0; margin-left:-6px;">Reply Letter</button>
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
                                <th>ယခင်</th>
                                <th>ပြင်ဆင်ချက်</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>တည်ဆောက်ရေးကာလ</td>
                                <td>( {{ formatDateMM($constructionPeriodHistory->construction_date_from) }} )  မှ  ( {{ formatDateMM($constructionPeriodHistory->construction_date_to) }} ) အထိ</td>
                                <td>( {{ formatDateMM($constructionPeriod->construction_date_from) }} )  မှ  ( {{ formatDateMM($constructionPeriod->construction_date_to) }} ) အထိ</td>
                            </tr>
                            <tr>
                                <td>တည်ဆောက်ရေးကာလသက်တမ်း</td>
                                <td>{{formatPeriodMM($constructionPeriodHistory->ConstructionYear,$constructionPeriodHistory->ConstructionMonth, $constructionPeriodHistory->ConstructionDay)}}</td>
                                <td>{{formatPeriodMM($constructionPeriod->ConstructionYear,$constructionPeriod->ConstructionMonth, $constructionPeriod->ConstructionDay)}}</td>
                                {{-- @if ($constructionPeriodHistory->ConstructionYear != null &&
                                    $constructionPeriodHistory->ConstructionMonth != null &&
                                    $constructionPeriodHistory->ConstructionDay != null)
                                    <td>{{ $constructionPeriodHistory->ConstructionYear }}နှစ်
                                        {{ $constructionPeriodHistory->ConstructionMonth }}လ
                                        {{ $constructionPeriodHistory->ConstructionDay }}ရက်</td>
                                @elseif($constructionPeriodHistory->ConstructionYear != null &&
                                    $constructionPeriodHistory->ConstructionMonth != null &&
                                    $constructionPeriodHistory->ConstructionDay == null)
                                    <td>{{ $constructionPeriodHistory->ConstructionYear }}နှစ်
                                        {{ $constructionPeriodHistory->ConstructionMonth }}လ </td>
                                @elseif($constructionPeriodHistory->ConstructionYear != null &&
                                    $constructionPeriodHistory->ConstructionMonth == null &&
                                    $constructionPeriodHistory->ConstructionDay != null)
                                    <td>{{ $constructionPeriodHistory->ConstructionYear }}နှစ်
                                        {{ $constructionPeriodHistory->ConstructionDay }}ရက်</td>
                                @elseif($constructionPeriodHistory->ConstructionYear == null &&
                                    $constructionPeriodHistory->ConstructionMonth != null &&
                                    $constructionPeriodHistory->ConstructionDay != null)
                                    <td> {{ $constructionPeriodHistory->ConstructionMonth }}လ
                                        {{ $constructionPeriodHistory->ConstructionDay }}ရက်</td>
                                @elseif($constructionPeriodHistory->ConstructionYear != null &&
                                    $constructionPeriodHistory->ConstructionMonth == null &&
                                    $constructionPeriodHistory->ConstructionDay == null)
                                    <td>{{ $constructionPeriodHistory->ConstructionYear }}နှစ် </td>
                                @elseif($constructionPeriodHistory->ConstructionYear == null &&
                                    $constructionPeriodHistory->ConstructionMonth != null &&
                                    $constructionPeriodHistory->ConstructionDay == null)
                                    <td>{{ $constructionPeriodHistory->ConstructionMonth }}လ </td>
                                @endif
                                @if ($constructionPeriod->ConstructionYear != null &&
                                    $constructionPeriod->ConstructionMonth != null &&
                                    $constructionPeriod->ConstructionDay != null)
                                    <td>{{ $constructionPeriod->ConstructionYear }}နှစ်
                                        {{ $constructionPeriod->ConstructionMonth }}လ
                                        {{ $constructionPeriod->ConstructionDay }}ရက်</td>
                                @elseif($constructionPeriod->ConstructionYear != null &&
                                    $constructionPeriod->ConstructionMonth != null &&
                                    $constructionPeriod->ConstructionDay == null)
                                    <td>{{ $constructionPeriod->ConstructionYear }}နှစ်
                                        {{ $constructionPeriod->ConstructionMonth }}လ </td>
                                @elseif($constructionPeriod->ConstructionYear != null &&
                                    $constructionPeriod->ConstructionMonth == null &&
                                    $constructionPeriod->ConstructionDay != null)
                                    <td>{{ $constructionPeriod->ConstructionYear }}နှစ်
                                        {{ $constructionPeriod->ConstructionDay }}ရက်</td>
                                @elseif($constructionPeriod->ConstructionYear == null &&
                                    $constructionPeriod->ConstructionMonth != null &&
                                    $constructionPeriod->ConstructionDay != null)
                                    <td> {{ $constructionPeriod->ConstructionMonth }}လ
                                        {{ $constructionPeriod->ConstructionDay }}ရက်</td>
                                @elseif($constructionPeriod->ConstructionYear != null &&
                                    $constructionPeriod->ConstructionMonth == null &&
                                    $constructionPeriod->ConstructionDay == null)
                                    <td>{{ $constructionPeriod->ConstructionYear }}နှစ် </td>
                                @elseif($constructionPeriod->ConstructionYear == null &&
                                    $constructionPeriod->ConstructionMonth != null &&
                                    $constructionPeriod->ConstructionDay == null)
                                    <td>{{ $constructionPeriod->ConstructionMonth }}လ </td>
                                @endif --}}

                            </tr>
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
                                                <a href="{{ URL::to($ra->path) }}" class="btn btn-outline-green">View</a>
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
                        <h5>Attachments</h5>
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
                            class="btn btn-primary {{ $application_head->status_id == 1 || $application_head->status_id == 5 || $application_head->status_id == 9 || $application_head->status_id == 7 || $application_head->status_id == 11 || $application_head->status_id == 12 || ($formId == 2 && $application_head->caseOfficer_id != Auth::user()->id) ? 'd-none' : '' }}"
                            style="font-weight: lighter; font-size: 15px; width: 80px;" name="submit"
                            value="submit">Submit
                        </button>

                        @if (Auth::user()->rank_id >= 2)
                            <a href=""
                                class="btn btn-success ml-3 my-4 {{ $application_head->status_id == 1 || $application_head->status_id == 5 || $application_head->status_id == 9 || ($formId == 2 && $application_head->caseOfficer_id != Auth::user()->id) ? 'd-none' : '' }}"
                                data-bs-toggle="modal" data-bs-target="#approveModal"
                                style="font-weight: lighter; font-size: 15px;">Approve</a>
                        @endif

                        @if (Auth::user()->rank_id >= 2)
                            <a href=""
                                class="btn btn-warning ml-3 my-4 {{ $application_head->status_id == 1 || $application_head->status_id == 5 || $application_head->status_id == 9 || $application_head->status_id == 7 || $application_head->status_id == 11 || $application_head->status_id == 12 || ($formId == 2 && $application_head->caseOfficer_id != Auth::user()->id) ? 'd-none' : '' }}"
                                data-bs-toggle="modal" data-bs-target="#sendBackModal"
                                style="font-weight: lighter; font-size: 15px;">Send Back</a>
                        @endif

                        @if (Auth::user()->rank_id >= 2)
                            <a href=""
                                class="btn btn-danger ml-3 my-4 {{ $application_head->status_id == 1 || $application_head->status_id == 5 || $application_head->status_id == 9 || $application_head->status_id == 7 || $application_head->status_id == 11 || $application_head->status_id == 12 || ($formId == 2 && $application_head->caseOfficer_id != Auth::user()->id) ? 'd-none' : '' }}"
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


                <!-- approve request Modal -->
                <div class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" id="approveModal" tabindex="-1" role="dialog" aria-labelledby="requestModal"
                    aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="exampleModalLabel">အစည်းအဝေးမှတ်တမ်းဖြည့်သွင်းရန် နှင့်
                                    တည်ဆောက်ရေးကာလပြန်လည်သတ်မှတ်ရန်</h5>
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
                                    <div class="row mt-2">
                                        <div class="col-md-6">
                                            <label for=""><span class="">တည်ဆောက်ရေးကာလ(မှ)</span></label>
                                            <input type="date" class="form-control mt-2" id="constructStartDate" name="constructDateFrom"
                                                oninput="calculateConLastDate()" value="{{ $constructionPeriod->construction_date_from }}">
                                        </div>
                                        <div class="col-md-6">
                                            <label for=""><span class="">တည်ဆောက်ရေးကာလ(ထိ)</span></label>
                                            <input readonly id="constructEndDate" style="background-color:var(--bs-form-control-disabled-bg); opacity:1;" type="date" class="form-control mt-2" name="constructDateTo"
                                                value="{{ $constructionPeriod->construction_date_to }}">
                                        </div>
                                    </div>
                                    <div class="row mt-2">
                                        <div class="col-md-4">
                                            <label for=""><span class="">တည်ဆောက်ရေးကာလ(နှစ်)</span></label>
                                            <input type="number" id="conYear" min="0" class="form-control mt-2" name="constructYear"
                                                oninput="calculateConLastDate()" value="{{ $constructionPeriod->ConstructionYear }}">
                                        </div>
                                        <div class="col-md-4">
                                            <label for=""><span class="">တည်ဆောက်ရေးကာလ(လ)</span></label>
                                            <input type="number" id="conMonth" min="0" class="form-control mt-2" name="constructMonth"
                                                oninput="calculateConLastDate()" value="{{ $constructionPeriod->ConstructionMonth }}">
                                        </div>
                                        <div class="col-md-4">
                                            <label for=""><span class="">တည်ဆောက်ရေးကာလ(ရက်)</span></label>
                                            <input type="number" id="conDay" min="0" class="form-control mt-2" name="constructDay"
                                                oninput="calculateConLastDate()" value="{{ $constructionPeriod->ConstructionDay }}">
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
                                                            for="des{{ $attach->id }}">{{ $attach->attach_description->nameMM }}</label>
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

    <!-- ------------------------------Amend------------------------------------------------------------------- -->
    {{-- Card Amend --}}
    <div id="AmendCard" class="tabcontent mb-5 position-relative" style="">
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

            <input type="text" hidden id="constructionStartDate_Y"
                value="{{ \Carbon\Carbon::parse($constructionPeriod->construction_date_from)->format('Y') }}" />
            <input type="text" hidden id="constructionStartDate_M"
                value="{{ \Carbon\Carbon::parse($constructionPeriod->construction_date_from)->format('m') }}" />
            <input type="text" hidden id="constructionStartDate_D"
                value="{{ \Carbon\Carbon::parse($constructionPeriod->construction_date_from)->format('d') }}" />

            <input type="text" hidden id="constructionEndDate_Y"
                value="{{ \Carbon\Carbon::parse($constructionPeriod->construction_date_to)->format('Y') }}" />
            <input type="text" hidden id="constructionEndDate_M"
                value="{{ \Carbon\Carbon::parse($constructionPeriod->construction_date_to)->format('m') }}" />
            <input type="text" hidden id="constructionEndDate_D"
                value="{{ \Carbon\Carbon::parse($constructionPeriod->construction_date_to)->format('d') }}" />

            @php
                $year = 0;
                $month = 0;
                $day = 0;
                if ($constructionPeriod->ConstructionYear != null) {
                    $year = $constructionPeriod->ConstructionYear;
                }
                if ($constructionPeriod->ConstructionYear != null) {
                    $month = $constructionPeriod->ConstructionMonth;
                }
                if ($constructionPeriod->ConstructionYear != null) {
                    $day = $constructionPeriod->ConstructionDay;
                }
            @endphp
            <input type="text" hidden id="year" value="{{ $year }}" />
            <input type="text" hidden id="month" value="{{ $month }}" />
            <input type="text" hidden id="day" value="{{ $day }}" />
            <div style="display: flex;justify-content: center;">
                <img src="{{ asset('images/mm.png') }}" height="170">
            </div>


            <div class="text-center mb-5" style="font-size:19px;">
                <p class="headfont">{{ $micInfo->government }}</p>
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
                        ကုမ္ပဏီအချက်အလက် အား အောက်ပါအတိုင်း ပြောင်းလဲပြင်ဆင်လိုက်သည်-</span></p>
            </div>


            <div style="padding-left: 10%;" class="fSize">
                <table style="line-height:40px;">
                    <tr style="margin-left: 30px;">
                        <td style="width:300px;"><span style="margin-left: 13px;"><b>(ဋ)
                                    တည်ဆောက်မှု/ပြင်ဆင်မှုကာလ</b></span></td>
                        <td><span style="margin-left: 10px;">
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
                                (<span id="constractDateFrom"></span> မှ<span id="constractDateTo"></span> ထိ)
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

                    <span><b>မှတ်ချက်။</b></span><span> ({{ $application_head->meetingTimes }})
                        ကြိမ်မြောက်မြန်မာနိုင်ငံရင်းနှီးမြှုပ်နှံမှုကော်မရှင်အစည်းအဝေးဆုံးဖြတ်ချက်
                        <br><span style="margin-left: 66px;" id="meetingDate"></span>။</span></span>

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
        <a href="{{ route('printConstructionPeriodRenew', $application_head->id) }}" class="btn btn-primary my-5"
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
    <script>
        function calculateConLastDate() {
            var year = parseInt($('#conYear').val()) || 0;
            var month = parseInt($('#conMonth').val()) || 0;
            var day = parseInt($('#conDay').val()) || 0;

            if (year || month || day) {
                var noOfmonths = (year * 12) + month;
                dt = new Date($('#constructStartDate').val());

                dt.setMonth(dt.getMonth() + noOfmonths);
                dt.setDate(dt.getDate() + day);
                dt.setDate(dt.getDate() - 1);

                var con_endDate = dt.toISOString().split('T')[0];
                $('#constructEndDate').val(con_endDate);
            } else {
                $('#constructEndDate').val("");
            }
        }
    </script>

    <!-- ------------------------------------------------------------------------------------------------------------------------------ -->
@endsection

@section('scriptsAdmin')
    <script src="{{ mix('js/customJSFiles/admins/admins.js') }}"></script>
    <script src="https://unpkg.com/myanmar-num-to-word@latest"></script>
    <script>
        $(document).ready(function() {
            var year = document.getElementById("year").value;
            var month = document.getElementById("month").value;
            var day = document.getElementById("day").value;
            $('.year').text(myanmarNumToWord.convertToBurmeseNumber(year));
            $('.month').text(myanmarNumToWord.convertToBurmeseNumber(month));
            $('.day').text(myanmarNumToWord.convertToBurmeseNumber(day));

            var constructStartYear = document.getElementById("constructionStartDate_Y").value;
            var constructStartMonth = document.getElementById("constructionStartDate_M").value;
            constructStartMonth = constructStartMonth.replace(/^0+/, '');
            var constructStartDay = document.getElementById("constructionStartDate_D").value;
            constructStartDay = constructStartDay.replace(/^0+/, '');
            var constructEndYear = document.getElementById("constructionEndDate_Y").value;
            var constructEndMonth = document.getElementById("constructionEndDate_M").value;
            constructEndMonth = constructEndMonth.replace(/^0+/, '');
            var constructEndDay = document.getElementById("constructionEndDate_D").value;
            constructEndDay = constructEndDay.replace(/^0+/, '');
            document.getElementById("constractDateFrom").innerHTML = uniConvert(constructStartDay) + "-" +
                uniConvert(constructStartMonth) + "-" + uniConvert(constructStartYear);
            document.getElementById("constractDateTo").innerHTML = uniConvert(constructEndDay) + "-" + uniConvert(
                constructEndMonth) + "-" + uniConvert(constructEndYear);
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
