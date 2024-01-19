@extends('layouts.adminLayout')



@section('content')
    <!-- ---------------------------------------------------------------------------------------------------------------------------- -->
    <script type="text/javascript" src="{{ asset('wintouni/tlsDebug.js') }}"></script>
    <script type="text/javascript" src="{{ asset('wintouni/tlsMyanmarConverter.js') }}"></script>
    <script type="text/javascript" src="{{ asset('wintouni/tlsMyanmarConverterData.js') }}"></script>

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

        .tb_price {
            width: 100%;
            margin-left: 30px;
            margin-bottom: 30px;
            text-align: center;
            border: 1px solid black;
            border-collapse: collapse;
        }

        .tb_price th,
        .tb_price td {
            border: 1px solid black;
            border-collapse: collapse;
            padding: 5px;
        }
    </style>

    <div class="" style="margin-top: 100px;">
        <div class="tab">
            <button class="tablinks notesheet btn btn-primary" onclick="openCity(event, 'NoteSheet')" id="defaultOpen"
                style="opacity: 0.8; border-radius:0;">Note Sheet</button>
            <button class="tablinks replyletter btn btn-primary" onclick="openCity(event, 'ReplyLetter')"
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
                <p class="mt-4" style="font-weight: bold;">ကုမ္ပဏီတင်ပြချက်</p>

                <input type="text" hidden id="oldStartDate_Y"
                    value="{{ \Carbon\Carbon::parse($history->landRentFrom)->format('Y') }}" />
                <input type="text" hidden id="oldStartDate_M"
                    value="{{ \Carbon\Carbon::parse($history->landRentFrom)->format('m') }}" />
                <input type="text" hidden id="oldStartDate_D"
                    value="{{ \Carbon\Carbon::parse($history->landRentFrom)->format('d') }}" />

                <input type="text" hidden id="oldEndDate_Y"
                    value="{{ \Carbon\Carbon::parse($history->landRentTo)->format('Y') }}" />
                <input type="text" hidden id="oldEndDate_M"
                    value="{{ \Carbon\Carbon::parse($history->landRentTo)->format('m') }}" />
                <input type="text" hidden id="oldEndDate_D"
                    value="{{ \Carbon\Carbon::parse($history->landRentTo)->format('d') }}" />

                <input type="text" hidden id="newStartDate_Y"
                    value="{{ \Carbon\Carbon::parse($amend->landRentFrom)->format('Y') }}" />
                <input type="text" hidden id="newStartDate_M"
                    value="{{ \Carbon\Carbon::parse($amend->landRentFrom)->format('m') }}" />
                <input type="text" hidden id="newStartDate_D"
                    value="{{ \Carbon\Carbon::parse($amend->landRentFrom)->format('d') }}" />

                <input type="text" hidden id="newEndDate_Y"
                    value="{{ \Carbon\Carbon::parse($amend->landRentTo)->format('Y') }}" />
                <input type="text" hidden id="newEndDate_M"
                    value="{{ \Carbon\Carbon::parse($amend->landRentTo)->format('m') }}" />
                <input type="text" hidden id="newEndDate_D"
                    value="{{ \Carbon\Carbon::parse($amend->landRentTo)->format('d') }}" />

                <table class="table table-bordered m-2 text-center {{ $history->count() == 0 ? 'd-none' : '' }}">
                    <thead>
                        <th><span class="en">Description</span><span class="mm">အကြောင်းအရာ</span></th>
                        <th><span class="en">Old Land Contract by MIC</span><span
                                class="mm">ကော်မရှင်မှခွင့်ပြုခဲ့သည့် ယခင်မြေငှားစာချုပ်</span></th>
                        <th><span class="en">New Land Contract</span><span class="mm">ယခုပြင်ဆင်ချုပ်ဆိုခဲ့သည့်
                                စာချုပ်</span></th>
                    </thead>
                    <tbody>
                        <tr>
                            <td>ငှားရမ်းမည့်မြေနေရာ</td>
                            <td>{{ $history->DetailAddress }}</td>
                            <td>{{ $amend->DetailAddress }}</td>
                        </tr>
                        <tr>
                            <td>ငှားရမ်းသည့်ပစ္စည်း</td>
                            <td>{{ $history->rentTypes == 1 ? 'မြေ' : 'မြေနှင့်အဆောက်အဦး' }}</td>
                            <td>{{ $amend->rentTypes == 1 ? 'မြေ' : 'မြေနှင့်အဆောက်အဦး' }}</td>
                        </tr>
                        <tr>
                            <td>မြေငှားကာလ</td>
                            <td>{{ $history->leasePeriod }} <br> (<span id="oldStart"></span> မှ <span
                                    id="oldEnd"></span> ထိ)</td>
                            <td>{{ $amend->leasePeriod }} <br> (<span id="newStart"></span> မှ <span
                                    id="newEnd"></span> ထိ)</td>
                        </tr>
                        <tr>
                            <td>မြေဧရိယာအကျယ်အဝန်း</td>
                            <td><?php echo en2mmNumber($history->landAreaAcres); ?> ဧက</td>
                            <td><?php echo en2mmNumber($amend->landAreaAcres); ?> ဧက</td>
                        </tr>
                        <tr>
                            <td>မြေငှားရမ်းခ</td>
                            <td>တစ်နှစ်လျှင် {{ $history->currency_id == 1 ? 'ကျပ် ' : '$ ' }} <?php echo en2mmNumber($history->leasePriceOneYear); ?></td>
                            <td>တစ်နှစ်လျှင် {{ $amend->currency_id == 1 ? 'ကျပ် ' : '$ ' }} <?php echo en2mmNumber($amend->leasePriceOneYear); ?></td>
                        </tr>
                        <tr>
                            <td>မြေပိုင်ရှင်အမည်</td>
                            <td>{{ $history->Name }}{{ $history->CompanyName }}{{ $history->GovernmentName }}</td>
                            <td>{{ $amend->Name }}{{ $history->CompanyName }}{{ $history->GovernmentName }}</td>
                        </tr>
                    </tbody>
                </table>

                <table class="table table-bordered m-2 mt-5 text-center {{ $amendList->count() == 0 ? 'd-none' : '' }}">
                    <thead>
                        <tr>
                            <th colspan="2">စာချုပ်ပါအချက်များ ပြင်ဆင်ချက်ပြ ဇယား</th>
                        </tr>
                        <tr>
                            <th width="50%"><span class="en">Original</span><span class="mm">မူလ</span></th>
                            <th><span class="en">Amend</span><span class="mm">ယခုပြင်ဆင်ချက်</span></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($amendList as $val)
                            <tr>
                                <td>{{ $val->Original }}</td>
                                <td>{{ $val->Amend }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <?php
                function en2mmNumber($content)
                {
                    $en = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];
                    $my = ['၀', '၁', '၂', '၃', '၄', '၅', '၆', '၇', '၈', '၉'];

                    return str_replace($en, $my, (string) $content);
                }
                ?>
                <br>
                <div class="text-primary">
                    <u>ပြင်ဆင်မည့်အချက်အလက်များ</u>
                    <p class="my-3">{{ $application_head->reason }}</p>
                </div>
                <div class="mx-2">
                    <h4>Attachments</h4>
                    @foreach ($attaches as $attach)
                        <div class="row">
                            <div class="col">
                                <p>{{ $attach->attach_description->nameMM }}</p>
                            </div>
                            <div class="col">
                                <a href="{{ route('file', $attach->path) }}" class="btn btn-outline-green">View</a>
                            </div>
                        </div>
                        <hr class="text-center" style="max-width: 95%;">
                    @endforeach
                </div>
                {{-- form Id (outbox, inprocess, turndown, reject) not allow to show  --}}
                <form action="{{ route('applicationSend') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="application_head_id" value="{{ $application_head->id }}">


                    {{-- Check List | only show for case officer of each case --}}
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
                    @if ($application_head->status_id == 8)
                        <div style="background-color: lightcyan;">
                            <div class="p-3">
                                <p class="text-danger">Rejected by {{ $application_head->reject_admin->UserName }}</p>
                                <p class="text-danger">မှတ်ချက် - {{ $application_head->RejectComment }}</p>
                            </div>
                        </div>
                    @endif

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
                        <h5>Attachments</h5>
                        <div id="dynamic-attach-area" class="mt-3 px-2">
                            <div class="d-flex">
                                <input type="file" class="form-control" accept="application/pdf" name="addatt[]" />
                                <input type="text" class="form-control ms-3" placeholder="description"
                                    name="addDesc[]">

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

                        @if ($formId == 1 || ($formId == 2 && $application_head->caseOfficer_id == Auth::user()->id))
                            <button type="submit"
                                class="btn btn-primary {{ $application_head->status_id == 1 || $application_head->status_id == 5 ? 'd-none' : '' }}"
                                style="font-weight: lighter; font-size: 15px; width: 80px;" name="submit"
                                value="submit">Submit
                            </button>

                            @if (Auth::user()->rank_id >= 2)
                                <a href="" class="btn btn-success ml-3 my-4" data-bs-toggle="modal"
                                    data-bs-target="#approveModal"
                                    style="font-weight: lighter; font-size: 15px;">Approve</a>
                            @endif

                            @if (Auth::user()->rank_id >= 2)
                                <a href=""
                                    class="btn btn-warning ml-3 my-4 {{ $application_head->status_id == 1 || $application_head->status_id == 5 ? 'd-none' : '' }}"
                                    data-bs-toggle="modal" data-bs-target="#sendbackModal"
                                    style="font-weight: lighter; font-size: 15px;">Send Back</a>
                            @endif

                            @if (Auth::user()->rank_id >= 2)
                                <a href=""
                                    class="btn btn-danger ml-3 my-4 {{ $application_head->status_id == 1 || $application_head->status_id == 5 ? 'd-none' : '' }}"
                                    data-bs-toggle="modal" data-bs-target="#rejectModal"
                                    style="font-weight: lighter; font-size: 15px;">Reject</a>
                            @endif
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
                    <div class="modal-dialog" role="document">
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
                    <div class="modal-dialog" role="document">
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
                    <div class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" id="approveModal" tabindex="-1" role="dialog"
                        aria-labelledby="approveModal" aria-hidden="true">
                        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
                            <div class="modal-content ">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalLabel">မြေငှားသက်တမ်းအားပြန်လည်ပြင်ဆင်လိုပါက
                                        ပြင်ဆင်ရန်</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                        aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <form action="{{ route('approve', $application_head->id) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="land_id" value="{{ $amend->land_id }}">
                                        <div class="row">
                                            <div class="col-6">
                                                <fieldset class="form-group">
                                                    <label>မြေငှားသက်တမ်း(စတင်)</label>
                                                    <input type="date" class="form-control mt-2" name="landRentFrom"
                                                        id="landRentFrom" value="{{ $amend->leaseStartDate }}"
                                                        onchange="calculateLandLeasePeriod()">
                                                </fieldset>
                                            </div>
                                            <div class="col-6">
                                                <fieldset class="form-group">
                                                    <label>မြေငှားသက်တမ်း(ကုန်ဆုံး)</label>
                                                    <input type="date" class="form-control mt-2" name="landRentTo"
                                                        id="landRentTo" value="{{ $amend->leaseEndDate }}"
                                                        onchange="calculateLandLeasePeriod()">
                                                </fieldset>
                                            </div>
                                            <div class="col-6 mt-3">
                                                <fieldset class="form-group">
                                                    <label>မြေငှားသက်တမ်းကာလ</label>
                                                    <input type="text" class="form-control mt-2" name="leasePeriod"
                                                        id="leasePeriod" value="{{ $amend->leasePeriod }}">
                                                </fieldset>
                                            </div>
                                        </div>
                                </div>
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

            {{-- reject --}}
            {{-- allow access from AD --}}

            <!-- reject Modal -->
            <div class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" id="rejectModal" tabindex="-1" role="dialog" aria-labelledby="rejectModal"
                aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">မှတ်ချက်ထည့်သွင်းရန်</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <form action="{{ route('reject', $application_head->id) }}" method="POST">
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

            <!-- send back Modal -->
            <div class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" id="sendbackModal" tabindex="-1" role="dialog" aria-labelledby="sendBackModal"
                aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document" style="max-width: 780px;">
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
                                                <input type="checkbox" name="attach{{ $attach->id }}" class="mr-4"
                                                    id="des{{ $attach->id }}">
                                                <label
                                                    for="des{{ $attach->id }}">{{ $attach->attach_description->name }}</label>
                                            </p>
                                        </div>
                                        <div class="col-2">
                                            <a href="{{ route('file', $attach->path) }}" class="btn btn-outline-green">View</a>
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

        </div>
        @endif

    </div>
    </div>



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

            {{-- <input type="text" hidden id="totalAmount" value="{{ $amount}}" /> --}}
            <input type="text" hidden id="date_sourceID"
                value="{{ \Carbon\Carbon::parse(now())->format('d-m-Y') }}" />

            <script type="text/javascript">
                $(document).ready(function() {
                    var dd = document.getElementById("date_sourceID").value;
                    document.getElementById("date1").innerHTML = uniConvert(dd);

                    var py = document.getElementById("form6_Y").value;
                    var pm = document.getElementById("form6_M").value;
                    var pd = document.getElementById("form6_D").value;
                    var pd = pd.replace(/^0+/, '');
                    document.getElementById("Form6PermitDate").innerHTML = uniConvert(pd) + "-" + uniConvert(pm) + "-" +
                        uniConvert(py);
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
            @if ($application_head->status_id == 9)
                <p style="margin-left:70px;">{{ $application_head->CompanyName }}</p>
            @else
                <p style="margin-left:70px;">{{ $application_head->profile->CompanyName }}</p>
            @endif

            <div class="row">
                <div class="col-md-12">
                    <p style="display:inline-block;">အကြောင်းအရာ။</p>
                    <p style="display:inline-block;margin-left:40px;"><b>{{ $application_head->subject }}</b></p>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <p style="display:inline-block;">ရည် ညွှန်း ချက်။</p>
                    <p style="display:inline-block;margin-left:40px;">ကုမ္ပဏီ၏ <span class="finalApplyDate"></span>
                        ရက်စွဲပါစာအမှတ် {{ $application_head->ReferenceID }}</p>
                </div>
            </div>
            <br>
            <p>၁။<span class="ms-4">ကုမ္ပဏီ၏ အချက်အလက်များမှာ အောက်ပါအတိုင်းဖြစ်ပါသည်-</span></p>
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
                        <p style="margin-left:20px;">(ဃ) လုပ်ငန်းတည်နေရာ</p>
                    </div>
                    <div class="col-md-9">
                        <p> {{ $application_head->LocalAddress }}</p>
                    </div>

                    <div class="col-md-3">
                        <p style="margin-left:20px;">(င) လုပ်ငန်းအမျိုးအစား</p>
                    </div>
                    <div class="col-md-9">
                        <p> {{ $application_head->status_id == 9 ? $application_head->business_activity->nameMM : '' }}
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
                        <p> {{ $application_head->profile->PermitNo }} <span id="PermitDate"></span></p>
                    </div>

                    <div class="col-md-3">
                        <p style="margin-left:20px;">(ဂ) ရင်းနှီးမြှုပ်နှံမှုပုံစံ</p>
                    </div>
                    <div class="col-md-9">
                        <p> {{ $application_head->profile->investment_type->descriptionNameMM }}</p>
                    </div>

                    <div class="col-md-3">
                        <p style="margin-left:20px;">(ဃ) ရင်းနှီးမြှုပ်နှံသည့်အရပ်ဒေသ</p>
                    </div>
                    <div class="col-md-9">
                        <p> {{ $application_head->permit_land->LandName }}</p>
                    </div>

                    <div class="col-md-3">
                        <p style="margin-left:20px;">(င) လုပ်ငန်းအမျိုးအစား</p>
                    </div>
                    <div class="col-md-9">
                        <p> {{ $application_head->profile->businessActivity->nameMM }}</p>
                    </div>
                </div>
            @endif
            <br>
            @if ($receiver != null && $receiver->Description != null)
                <p style="line-height: 2">{!! $receiver->Description !!}</p>
            @else
                <p style="line-height: 2">၂။ <span class="ms-4"> ကုမ္ပဏီက ရည်ညွှန်းပါစာဖြင့်
                        တင်ပြလာခြင်းကိစ္စနှင့်စပ်လျဉ်း၍ မြေငှားစာချုပ်အား ပြင်ဆင်ခွင့်ပြုကြောင်း အကြောင်းကြားပါသည်။ </span>
                </p>
            @endif
            <p style="line-height: 2">၃။ <span class="ms-4"> သို့ဖြစ်ပါ၍ နှစ်ဦးသဘောတူမြေနှင့် အဆောက်အအုံငှားရမ်းခြင်း
                    ကတိစာချုပ်ကို ဤကော်မရှင်ရုံးသို့ မိတ္တူ ၅ စုံပေးပို့ရန် အကြောင်းကြားပါသည်။ </span> </p>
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
                                class="btn btn-sm btn-outline-primary ms-4 {{ Auth::user()->rank->IsCaseOfficer == 1 ? '' : 'd-none' }}"
                                data-bs-toggle="modal" data-bs-target="#sendToModal">Edit</button>
                        </p>
                        @if ($receiver != null && $receiver->CopyTo != null)
                            {!! $receiver->CopyTo !!}
                        @else
                            <p class="ms-5">ရင်းနှီးမြှုပ်နှံမှုဌာနခွဲ(၂)၊
                                ရင်းနှီးမြှုပ်နှံမှုကုမ္ပဏီများညွှန်ကြားမှုဦးစီးဌာန</p>
                            <p class="ms-5">ရန်ကုန်တိုင်းဒေသကြီးဦးစီးမှူးရုံး၊
                                ရင်းနှီးမြှုပ်နှံမှုနှင့်ကုမ္ပဏီများညှန်ကြားမှုဦးစီးဌာန</p>
                            <p class="ms-5">ရုံးလက်ခံ</p>
                            <p class="ms-5">မျှောစာတွဲ</p>
                        @endif
                    </div>

                </div>
            </div>
        </div>
        <a href="{{ route('printLandLeaseContract', $application_head->id) }}" class="btn btn-primary my-5"
            style="margin-left:60px;" target="blank">Print</a>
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
                        <div class="form-group">
                            <label class="mb-1 text-primary">အမှတ်စဉ် ၂ အားပြင်လည်ပြင်ဆင်လိုပါက ထည့်သွင်းပါရန်</label>
                            <textarea class="form-control summernote" name="description">
                @if ($receiver != null && $receiver->Description != null)
{!! $receiver->Description !!}
@else
၂။<span style="margin-left:40px;">ကုမ္ပဏီက ရည်ညွှန်းပါစာဖြင့် တင်ပြလာခြင်းကိစ္စနှင့်စပ်လျဉ်း၍ မြေငှားစာချုပ်အား ပြင်ဆင်ခွင့်ပြုကြောင်း အကြောင်းကြားပါသည်။</span>
@endif
              </textarea>
                        </div>
                        <div class="form-group mt-3">
                            <label class="mb-1 text-primary">မိတ္တူ</label>
                            <textarea class="form-control summernote" name="copyTo">
                @if ($receiver != null && $receiver->CopyTo != null)
{!! $receiver->CopyTo !!}
@else
<p style="line-height:2;">
                    <span style="margin-left: 45px;">ရင်းနှီးမြှုပ်နှံမှုဌာနခွဲ(၂)၊ ရင်းနှီးမြှုပ်နှံမှုကုမ္ပဏီများညွှန်ကြားမှုဦးစီးဌာန </span><br>
                    <span style="margin-left: 45px;">ရန်ကုန်တိုင်းဒေသကြီးဦးစီးမှူးရုံး၊ ရင်းနှီးမြှုပ်နှံမှုနှင့်ကုမ္ပဏီများညှန်ကြားမှုဦးစီးဌာန </span><br>
                    <span style="margin-left: 45px;">ရုံးလက်ခံ </span><br>
                    <span style="margin-left: 45px;">မျှောစာတွဲ </span><br>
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
        var toname = "{{ URL::route('toAdminName') }}";

        $(document).ready(function() {
            $('.summernote').summernote({
                height: 250,
                toolbar: false,
            }).on("summernote.enter", function(we, e) {
                $(this).summernote('pasteHTML', '<br>&VeryThinSpace;');
                e.preventDefault();
            });

            $('.summernote1').summernote({
                height: 250,
                toolbar: false,
            });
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


    <!-- ------------------------------------------------------------------------------------------------------------------------------ -->
@endsection

@section('scriptsAdmin')
    <script src="{{ mix('js/customJSFiles/admins/replyLetter.js') }}"></script>
    <script src="{{ mix('js/customJSFiles/admins/admins.js') }}"></script>
    <script src="{{ mix('js/customJSFiles/amend/landLeaseContract.js') }}"></script>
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

        function calculateLandLeasePeriod() {
            var fromDate = document.getElementById('landRentFrom').value;
            var toDate = document.getElementById('landRentTo').value;

            try {
                var result = getDateDifference(new Date(fromDate), new Date(toDate));
                var period = '';
                if (result.years != 0) {
                    period = period.concat(uniConvert(result.years) + 'နှစ် ');
                }
                if (result.months != 0) {
                    period = period.concat(uniConvert(result.months) + 'လ ');
                }
                $("#leasePeriod").val(period);

            } catch (e) {
                console.error(e);
            }
        }

        function getDateDifference(startDate, endDate) {
            if (startDate > endDate) {
                console.log('Start date must be before end date');
                return null;
            }
            var startYear = startDate.getFullYear();
            var startMonth = startDate.getMonth();
            var startDay = startDate.getDate();

            var endYear = endDate.getFullYear();
            var endMonth = endDate.getMonth();
            var endDay = endDate.getDate();

            // We calculate February based on end year as it might be a leep year which might influence the number of days.
            var february = (endYear % 4 == 0 && endYear % 100 != 0) || endYear % 400 == 0 ? 29 : 28;
            var daysOfMonth = [31, february, 31, 30, 31, 30, 31, 31, 30, 31, 30, 31];

            var startDateNotPassedInEndYear = (endMonth < startMonth) || endMonth == startMonth && endDay < startDay;
            var years = endYear - startYear - (startDateNotPassedInEndYear ? 1 : 0);

            var months = (12 + endMonth - startMonth - (endDay < startDay ? 1 : 0)) % 12;

            // (12 + ...) % 12 makes sure index is always between 0 and 11
            var days = startDay <= endDay ? endDay - startDay : daysOfMonth[(12 + endMonth - 1) % 12] - startDay + endDay;

            return {
                years: years,
                months: months,
                days: days
            };
        }
    </script>
@endsection
