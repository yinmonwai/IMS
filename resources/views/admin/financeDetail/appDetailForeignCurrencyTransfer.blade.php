@extends('layouts.adminLayout')
@section('content')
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
                <div class="row mt-3">
                    <div class="col-md-12">
                        <h6> <b> <span>ကုမ္ပဏီတင်ပြချက်</span> </b> </h6>
                        <table class="table table-bordered text-center mt-3">
                            <thead>
                                <tr>
                                    <th><span class="">အမျိုးအစားများ</span> </th>
                                    <th><span class="">တင်သွင်းချက်</span></th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td> <span class="">မူလအဆိုပြုလွှာတွင်ဖော်ပြခဲ့သည့်နိုင်ငံခြားငွေအမျိုးအစား</span>
                                    </td>
                                    <td>{{ $foreignCurrency?->currency->description }}({{ $foreignCurrency?->currency->type }})
                                    </td>
                                </tr>
                                <tr>
                                    <td> <span class="">လွှဲပြောင်းမည့်နိုင်ငံခြားငွေရရှိမှုအရင်းအမြစ်</span></td>
                                    <td>{{ $foreignCurrency?->incomeSource }}</td>
                                </tr>
                                <tr>
                                    <td> <span class="">ကုမ္ပဏီ၏ဘဏ်လက်ကျန်</span> </td>
                                    <td>{{ $foreignCurrency?->bankBalance }}</td>
                                </tr>
                                <tr>
                                    <td> <span class="">စီးပွားဖြစ်စတင်သည့်နေ့ရက်</span> </td>
                                    <td>{{ $foreignCurrency?->commercialDate }}</td>
                                </tr>
                                <tr>
                                    <td><span class="">လုပ်ငန်း၏အကောင်အထည်ပေါ်မှုကာလ </span></td>
                                    <td>{{ $foreignCurrency?->operationPeriod }}</td>
                                </tr>
                                <tr>
                                    <td> <span class="">နိုင်ငံခြားငွေ လွဲပြောင်းမည့်အချိန်ကာလ</span> </td>
                                    <td>{{ $foreignCurrency?->repatriationPeriod }}</td>
                                </tr>
                                <tr>
                                    <td> <span class="">နိုင်ငံခြားငွေ လွဲပြောင်းမည့်အကြိမ်အရေအတွက်</span> </td>
                                    <td>{{ $foreignCurrency?->repatriationFrequency }}</td>
                                </tr>
                                <tr>
                                    <td> <span class="">BOD အစည်းအဝေးမှသဘောတူညီမှု</span> </td>
                                    <td>{{ $foreignCurrency?->bod_accept == 1 ? 'YES' : 'NO' }}</td>
                                </tr>

                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col-md-12">
                        <b><span class="">ဘဏ္ဍာငွေအချက်အလက်</span></b>
                        <br>
                        <table class="table table-bordered text-center mt-2">
                            <thead>
                                <tr>
                                    <th><span class="">ဘဏ္ဍာနှစ်</span> </th>
                                    <th><span class="">အသားတင်အမြတ်/(အရှုံး)</span> </th>
                                    <th><span class="">ချန်ထားအမြတ်ငွေ</span> </th>
                                    <th><span class="">ငွေကြေးပုံစံ</span></th>
                                    <th class=" {{ $application_head->status_id == 9 ? 'd-none' : '' }}">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($budgetInfo as $result)
                                    <tr>
                                        <td>{{ $result->budgetYear }}</td>
                                        <td>{{ $result->gross }}</td>
                                        <td>{{ $result->remainProfit }}</td>
                                        <td>{{ $result->currency->type }}</td>
                                        <td class="{{ $application_head->status_id == 9 ? 'd-none' : '' }}">
                                            <button type="button" class="btn btn-warning ms-1 btn-sm me-2 show_budgetInfo"
                                                value="{{ $result->id }}" data-bs-toggle="modal"
                                                data-bs-target="#budgetInfoModal">Edit</button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col-md-12">
                        <b> <span class="">နိုင်ငံခြားငွေလွှဲပြောင်းမှုနှင့်ပတ်သက်သည့်အချက်အလက်များ</span></b>
                        <br>
                        <table class="table table-bordered text-center mt-3">
                            <thead>
                                <tr>
                                    <th><span class="">အစုရှယ်ယာရှင်အမည်</span> </th>
                                    <th><span class="">အစုရှယ်ယာပိုင်ဆိုင်မှု</span> </th>
                                    <th><span class="">အမြတ်ငွေဝေစု</span> </th>
                                    <th><span class="">ငွေကြေးပုံစံ</span> </th>
                                    <th> <span class="">လက်ခံမည့်နိုင်ငံ</span> </th>
                                    <th> <span class="">ဘဏ်အမည်</span></th>
                                    <th> <span class="">လွှဲပြောင်းမည့်ဘဏ်အမည်</span> </th>
                                    <th> <span class="">ဘဏ်စာရင်းအမှတ်</span> </th>
                                    <th><span class="">ငွေကြေးပုံစံ</span></th>
                                    <th class="{{ $application_head->status_id == 9 ? 'd-none' : '' }}">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($fundInfo as $result)
                                    <tr>
                                        <td>{{ $result->name }}</td>
                                        <td>{{ $result->ratio }}</td>
                                        <td>{{ $result->repatriateAmount }}</td>
                                        <td>{{ $result->currency->id }}</td>
                                        <td>{{ $result->beneficiary_country->CountryName }}</td>
                                        <td>{{ $result->receiver_bank }}</td>
                                        <td>{{ $result->transfer_bank }}</td>
                                        <td>{{ $result->bank_account_no }}</td>
                                        <td>{{ $result->currency->type }}</td>
                                        <td class="{{ $application_head->status_id == 9 ? 'd-none' : '' }}">

                                            <button type="button" class="btn btn-warning show_fundInfo ms-1 btn-sm me-2"
                                                value="{{ $result->id }}" data-bs-toggle="modal"
                                                data-bs-target="#foreign_currency">Edit</button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>


                <div class="mx-2">
                    <h4>
                        ဖိုင်တွဲများ
                    </h4>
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
                    <div class="my-5 {{ $formId > 1 || $application_head->status_id == 1 ? 'd-none' : '' }}">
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
                            class="btn btn-primary {{ $application_head->status_id == 1 || $application_head->status_id == 5 || $application_head->status_id == 9 || $application_head->status_id == 7 || $application_head->status_id == 11 || ($formId == 2 && $application_head->caseOfficer_id != Auth::user()->id) ? 'd-none' : '' }}"
                            style="font-weight: lighter; font-size: 15px; width: 80px;" name="submit"
                            value="submit">Submit
                        </button>

                        @if (Auth::user()->rank_id >= 2)
                            <a href="{{ route('itemApprove', $application_head->id) }}"
                                class="btn btn-success ml-3 my-4 {{ $application_head->status_id == 1 || $application_head->status_id == 5 || $application_head->status_id == 7 || $application_head->status_id == 9 || ($formId == 2 && $application_head->caseOfficer_id != Auth::user()->id) ? 'd-none' : '' }}"
                                style="font-weight: lighter; font-size: 15px;">Approve</a>
                        @endif

                        @if (Auth::user()->rank_id >= 2)
                            <a href=""
                                class="btn btn-warning ml-3 my-4 {{ $application_head->status_id == 1 || $application_head->status_id == 5 || $application_head->status_id == 9 || $application_head->status_id == 7 || $application_head->status_id == 11 || ($formId == 2 && $application_head->caseOfficer_id != Auth::user()->id) ? 'd-none' : '' }}"
                                data-bs-toggle="modal" data-bs-target="#sendBackModal"
                                style="font-weight: lighter; font-size: 15px;">Send Back</a>
                        @endif

                        @if (Auth::user()->rank_id >= 2)
                            <a href=""
                                class="btn btn-danger ml-3 my-4 {{ $application_head->status_id == 1 || $application_head->status_id == 5 || $application_head->status_id == 9 || $application_head->status_id == 7 || $application_head->status_id == 11 || ($formId == 2 && $application_head->caseOfficer_id != Auth::user()->id) ? 'd-none' : '' }}"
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
                                <h5 class="modal-title" id="exampleModalLabel">မှတ်ချက်</h5>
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
                <div class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" id="budgetInfoModal" tabindex="-1" role="dialog" aria-hidden="true">
                    <div class="modal-dialog modal-lg" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="exampleModalLabel"><span
                                        class="mm">ဘဏ္ဍာငွေအချက်အလက်</span><span class="en"> Budget
                                        Information</span></h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <form action="{{ route('budgeInfoUpdate') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <input type="text" id="budget_id" name="budget_id" hidden>
                                <input type="text" hidden value="{{ $application_head->id }}" name="head_id">
                                <div class="modal-body ">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <label><span class="en">Budget Year </span> <span
                                                    class="mm">ဘဏ္ဍာနှစ်</span> </label>
                                            <input type="text" class="form-control" id="budgetYear" name="budgetYear"
                                                step="any" placeholder="၂၀၁၅-၂၀၁၆">
                                        </div>
                                        <div class="col-md-6">
                                            <label><span class="mm">အသားတင်အမြတ်/(အရှုံး)</span>
                                                <class class="en">Gross Profit And Loss</class>
                                            </label>
                                            <input type="number" class="form-control" step="any" name="gross"
                                                id="gross">
                                        </div>
                                    </div>
                                    <div class="row mt-3">
                                        <div class="col-md-6">
                                            <label> <span class="mm">ချန်ထားအမြတ်ငွေ</span>
                                                <class class="en">Remain Profit</class>
                                            </label>
                                            <input type="number" class="form-control" step="any"
                                                name="remainProfit" id="remainProfit">
                                        </div>
                                        <div class="col-md-6">
                                            <label> <span class="mm">ငွေကြေးပုံစံ</span>
                                                <class class="en">Currency</class>
                                            </label>
                                            <select name="currency_id" class="form-control" id="currency_id">
                                                <option value="">Select</option>
                                                @foreach ($currency as $result)
                                                    <option value="{{ $result->id }}"
                                                        id="budget_currency{{ $result->id }}">{{ $result->type }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary"
                                        data-bs-dismiss="modal">Close</button>
                                    <button type="submit" class="btn btn-primary ">Update</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                {{-- foreign currency modal  --}}
                <div class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" id="foreign_currency" tabindex="-1" role="dialog"
                    aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-lg" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="exampleModalLabel"> <span
                                        class="mm">နိုင်ငံခြားငွေလွှဲပြောင်းမှုနှင့်ပတ်သက်သည့်အချက်အလက်များ</span><span
                                        class="en">Information related to foreign capital repatriation</span></h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <form id="addFundInfo" method="POST" enctype="multipart/form-data"
                                action="{{ route('fundInfoUpdate') }}">
                                @csrf
                                <div class="modal-body ">
                                    <input type="text" id="fund_id" name="fund_id" hidden>
                                    <input type="text" hidden value="{{ $application_head->id }}" name="head_id">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <label> <span class="">လွှဲပြောင်းမည့်လူပုဂ္ဂိုလ်အမည်</span> </label>
                                            <input type="text" class="form-control mt-2" name="orgName"
                                                id="orgName">

                                        </div>
                                        <div class="col-md-6">
                                            <div class="row form-group">
                                                <label class="col-md-12"><span class="mm">လွဲပြောင်းလိုသည့်ပမာဏ
                                                        (သန်းဖြင့်ဖော်ပြရန်)</span> <span class="en">Amount to be
                                                        repatriated (In million)</span> </label>
                                                <div class="col-md-9 mt-2">
                                                    <input class="form-control " type="number" min="0"
                                                        step="any" name="repatriateAmount" id="repatriateAmount">
                                                </div>
                                                <div class="col-md-3 mt-2">
                                                    <select name="currency_id" class="form-control" id="currency_id">
                                                        <option value="">Select</option>
                                                        @foreach ($currency as $result)
                                                            <option value="{{ $result->id }}"
                                                                id="currency{{ $result->id }}">{{ $result->type }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                    <div class="row mt-3">
                                        <div class="col-md-6">
                                            <label> <span class="mm">လက်ခံမည့်နိုင်ငံ</span> <span
                                                    class="en">Country of beneficiary</span></label>
                                            <select name="country_id" class="form-control mt-2" id="country_id">
                                                <option value="">Select</option>
                                                @foreach ($countries as $result)
                                                    <option value="{{ $result->id }}" id="country{{ $result->id }}">
                                                        {{ $result->CountryName }}</option>
                                                @endforeach
                                            </select>

                                        </div>
                                        <div class="col-md-6">
                                            <label> <span class="mm">ဘဏ်အမည်</span> <span class="en">Name of
                                                    receiving bank</span></label>
                                            <input type="text" class="form-control mt-2" name="receiver_bank"
                                                id="receiver_bank">
                                        </div>
                                    </div>
                                    <div class="row mt-3">
                                        <div class="col-md-6">
                                            <label> <span class="mm">လွှဲပြောင်းမည့်ဘဏ်အမည်</span> <span
                                                    class="en">Name of bank to be transferred </span></label>
                                            <input type="text" class="form-control mt-2" name="transfer_bank"
                                                id="transfer_bank">
                                        </div>
                                        <div class="col-md-6">
                                            <label> <span class="mm">ဘဏ်စာရင်းအမှတ်</span> <span class="en">Bank
                                                    Account No.</span></label>
                                            <input type="text" class="form-control mt-2" name="bank_account_no"
                                                id="bank_account_no">
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary"
                                        data-bs-dismiss="modal">Close</button>
                                    <button type="submit" class="btn btn-primary ">Update</button>
                                </div>
                            </form>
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
                                        <small class="text-danger">ပြန်လည်ပြင်ဆင်ရမည့် အကြောင်းအရာ အားရွေးချယ်ပါ။</small>

                                        <table class="table table-bordered table-responsive text-center mt-3">
                                            <thead>
                                                <tr>
                                                    <th></th>
                                                    <th>အကြောင်းအရာ</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($attaches as $attach)
                                                    <tr>
                                                        <td>
                                                            <input type="checkbox" name="attach{{ $attach->id }}"
                                                                class="mr-4" id="des{{ $attach->id }}">
                                                        </td>
                                                        <td>
                                                            <label
                                                                for="des{{ $attach->id }}">{{ $attach->attach_description->name }}</label>
                                                        </td>
                                                    </tr>
                                                @endforeach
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
            <p style="margin-left:70px;">{{ $application_head->profile->CompanyName }}</p>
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
                        <p> {{ $application_head->profile->InvestmentType }}</p>
                    </div>

                    <div class="col-md-3">
                        <p style="margin-left:20px;">(ဃ) လုပ်ငန်းတည်နေရာ</p>
                    </div>
                    <div class="col-md-9">
                        <p> {{ $application_head->profile->LocalAddress }}</p>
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

            <p style="display: inline;">၂၊၊</p>
            <p style="display: inline; margin-left:30px;"><span class="ms-2">ကုမ္ပဏီက @if ($budgetInfo->count() == 1)
                        {{ $budgetYearStart }} ဘဏ္ဍာနှစ်တွင်
                    @else
                        {{ $budgetYearStart }} ဘဏ္ဍာနှစ်မှ {{ $budgetYearEnd }} ဘဏ္ဍာနှစ်အထိ
                        @endif ရရှိခဲ့သော အမြတ်ငွေများထဲမှ @if ($foreignCurrency?->currency_id == 1)
                            ဒေါ်လာ
                        @else
                            ကျပ်
                        @endif {{ en2mmNumber($fundTotal) }} သန်းကို ခွဲဝေလွှဲပြောင်းခွင့်ပြုပါရန်
                        တင်ပြလာခြင်းအပေါ် အောက်ပါအတိုင်း ခွင့်ပြုပါသည်-
                </span>
            </p>
            <div style="margin-left: 44px;">
                <table style="border-collapse: separate;border-spacing: 1em;">
                    <tr>
                        <td style="width:50px;vertical-align: top; vertical-align:top;">({{ en2mmWord(1) }}) </td>
                        <td>
                            @if ($fundInfo->count() == 1)
                                @foreach ($fundInfo as $result)
                                    အစုရှယ်ယာ {{ $result->ratio }}% ပိုင်ဆိုင်သော {{ $result->name }}
                                    ({{ $result->country?->CountryName }})
                                    သို့ @if ($result->currency_id == 1)
                                        ဒေါ်လာ
                                    @else
                                        ကျပ်
                                    @endif {{ en2mmNumber($result->repatriateAmount) }}သန်းကို
                                @endforeach
                            @else
                                @php
                                    $count = $fundInfo->count();
                                    $i = 0;
                                @endphp
                                @foreach ($fundInfo as $result)
                                    @if (++$i === $count)
                                        အစုရှယ်ယာ {{ $result->ratio }}% ပိုင်ဆိုင်သော {{ $result->name }}
                                        ({{ $result->country->CountryName }})
                                        သို့ @if ($result->currency_id == 1)
                                            ဒေါ်လာ
                                        @else
                                            ကျပ်
                                        @endif
                                        {{ en2mmNumber($result->repatriateAmount) }}သန်းကိုလည်းကောင်း
                                    @else
                                        အစုရှယ်ယာ {{ $result->ratio }}% ပိုင်ဆိုင်သော {{ $result->name }}
                                        ({{ $result->country->CountryName }}) သို့ @if ($result->currency_id == 1)
                                            ဒေါ်လာ
                                        @else
                                            ကျပ်
                                        @endif
                                        {{ en2mmNumber($result->repatriateAmount) }}သန်းကိုလည်းကောင်း၊
                                    @endif
                                @endforeach
                                ခွဲဝေခွင့်ပြုရန်၊
                            @endif
                        </td>
                    </tr>
                    @php
                        $i = 2;
                    @endphp
                    @foreach ($fundInfo as $result)
                        @if ($result->country_id != 151)
                            <tr>
                                <td style="width:50px;vertical-align: top; vertical-align:top;">({{ en2mmWord($i++) }})
                                </td>
                                <td> {{ $result->name }} ({{ $result->country?->CountryName }}) က ရရှိမည့် @if ($result->currency_id == 1)
                                        အမြတ်ငွေဒေါ်လာ {{ en2mmNumber($result->repatriateAmount) }}သန်းကို
                                    @else
                                        အမြတ်ငွေကျပ် {{ en2mmNumber($result->repatriateAmount) }}သန်း နှင့်ညီမျှသော
                                        အမေရိကန်ဒေါ်လာကို
                                    @endif {{ $result->transfer_bank }}. (Account No.
                                    {{ $result->bank_account_no }}) သို့ လွှဲပြောင်းခွင့်ပြုရန်။</td>
                            </tr>
                        @endif
                    @endforeach
                </table>
            </div>
            <p style="display: inline;">၃၊၊</p>
            <p style="display: inline; margin-left:30px;"><span class="ms-2">သို့ဖြစ်ပါ၍ ကော်မရှင်၏ ဆုံးဖြတ်ချက်ကို
                    သိရှိနိုင်ပါရန်နှင့် လိုအပ်သလို ဆက်လက်ဆောင်ရွက်နိုင်ပါရန် အကြောင်းကြားအပ်ပါသည်။
                </span>
            </p>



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
                        <p class="ms-5">မြန်မာနိုင်ငံတော်ဗဟိုဘဏ်</p>
                        <p class="ms-5">ပြည်ထောင်စုဝန်ကြီးရုံး၊ စီမံကိန်းနှင်းဘဏ္ဍာရေးဝန်ကြီးဌာန </p>
                        <p class="ms-5">ညွှန်ကြားရေးမှူးချုပ်၊ ပြည်တွင်းအခွန်များဦးစီးဌာန </p>
                        <p class="ms-5">မွန်ပြည်နယ်ဦးစီးမှူးရုံး၊
                            ရင်းနှီးမြှုပ်နှံမှုနှင့်ကုမ္ပဏီများညွှန်ကြားမှုဦးစီးဌာန</p>
                        <p class="ms-5">ရုံးလက်ခံ</p>
                        <p class="ms-5">မျှောစာတွဲ</p>
                    </div>

                </div>
            </div>
        </div>
        <a href="{{ route('printForeignCurrencyTransfer', $application_head->id) }}" class="btn btn-primary my-5 "
            style="margin-left:60px;" target="blank">Print</a>
    </div>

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
        var budgeInfoShow = "{{ URL::route('budgeInfoShow') }}";
        var fundInfoShow = "{{ URL::route('fundInfoShow') }}";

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

        $(document).on('click', '.show_budgetInfo', function(e) {
            e.preventDefault();
            var budget_info_id = $(this).val();
            console.log(budget_info_id);
            $.ajax({
                type: "GET",
                url: budgeInfoShow,
                data: {
                    budget_info_id: budget_info_id
                },
                dataType: "json",
                success: function(response) {
                    if (response.status == 404) {
                        $('#success_message').html("");
                        $('#success_message').addClass('alert alert-danger');
                        $('#success_message').text(response.message);
                    } else {
                        $("#budgetYear").val(response.budgetInfo.budgetYear);
                        $("#gross").val(response.budgetInfo.gross);
                        $("#remainProfit").val(response.budgetInfo.remainProfit);
                        $("#budget_id").val(response.budgetInfo.id);
                        document.getElementById('budget_currency' + response.budgetInfo.currency_id)
                            .selected = "true";
                    }
                }
            });
        });

        $(document).on('click', '.show_fundInfo', function(e) {
            e.preventDefault();
            var fund_info_id = $(this).val();
            $.ajax({
                type: "GET",
                url: fundInfoShow,
                data: {
                    fund_info_id: fund_info_id
                },
                dataType: "json",
                success: function(response) {
                    if (response.status == 404) {
                        $('#success_message').html("");
                        $('#success_message').addClass('alert alert-danger');
                        $('#success_message').text(response.message);
                    } else {
                        $("#orgName").val(response.fundInfo.name);
                        $("#repatriateAmount").val(response.fundInfo.repatriateAmount);
                        $("#receiver_bank").val(response.fundInfo.receiver_bank);
                        $("#transfer_bank").val(response.fundInfo.transfer_bank);
                        $("#bank_account_no").val(response.fundInfo.bank_account_no);
                        $("#fund_id").val(response.fundInfo.id);
                        document.getElementById('currency' + response.fundInfo.currency_id).selected =
                            "true";
                        document.getElementById('country' + response.fundInfo.beneficiary_country_id)
                            .selected = "true";

                    }
                }
            });
        });
    </script>


    <!-- ------------------------------------------------------------------------------------------------------------------------------ -->
@endsection

@section('scriptsAdmin')
    <script src="{{ mix('js/customJSFiles/admins/replyLetter.js') }}"></script>
    <script src="{{ mix('js/customJSFiles/admins/admins.js') }}"></script>
    {{-- <script>
  $(document).ready(function () {
    var totalAmt={{$fundTotal}};
    console.log(totalAmt);
    $('.totalAmt').val(uniConvert(totalAmt));
  });

</script> --}}
    <?php
    function en2mmNumber($content)
    {
        $en = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];
        $my = ['၀', '၁', '၂', '၃', '၄', '၅', '၆', '၇', '၈', '၉'];

        return str_replace($en, $my, (string) $content);
    }

    function en2mmWord($content)
    {
        $en = ['1', '2', '3', '4', '5', '6', '7', '8'];
        $my = ['က', 'ခ', 'ဂ', 'ဃ', 'င', 'စ', 'ဆ', 'ဇ'];

        return str_replace($en, $my, (string) $content);
    }
    ?>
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
