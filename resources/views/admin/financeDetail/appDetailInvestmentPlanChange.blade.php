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
                                    <th rowspan="2" style="width: 20%">
                                        <span class="mm">အမျိုးအစား</span> <span class="eng">Categories</span>
                                    </th>
                                    <th rowspan="1" colspan="3" style="width: 40%">
                                        <span class="mm">မူလထည့်ဝင်မှုပုံစံ</span> <span class="eng">Original
                                            Investment Plan</span>
                                    </th>
                                    <th rowspan="1" colspan="3" style="width: 40%">
                                        <span class="mm">ပြင်ဆင်မည့်ထည့်ဝင်မှုပုံစံ</span> <span
                                            class="eng">Investment Plan to be Change</span>
                                    </th>

                                </tr>
                                <tr>
                                    <th colspan="1">
                                        <span class="mm">မြန်မာကျပ်ငွေပမာဏ </span> <span class="eng">Total Amount in
                                            MMK </span>
                                    </th>
                                    <th colspan="1">
                                        <span class="mm">အမေရိကန်ဒေါ်လာပမာဏ</span> <span class="eng">Total Amount in
                                            USD</span>
                                    </th>
                                    <th colspan="1">
                                        <span class="mm">စုစုပေါင်းပမာဏ
                                            {{ $capital->currency_id == 1 ? '(ဒေါ်လာ)' : '(မြန်မာကျပ်)' }} </span> <span
                                            class="eng">Total Amount
                                            {{ $capital->currency_id == 1 ? '(In USD)' : '(In MMK)' }} </span>
                                    </th>
                                    <th colspan="1">
                                        <span class="mm">မြန်မာကျပ်ငွေပမာဏ </span> <span class="eng">Total Amount in
                                            Myanmar</span>
                                    </th>
                                    <th colspan="1">
                                        <span class="mm">အမေရိကန်ဒေါ်လာပမာဏ </span> <span class="eng">Total Amount in
                                            Myanmar</span>
                                    </th>
                                    <th colspan="1">
                                        <span class="mm">စုစုပေါင်းပမာဏ
                                            {{ $capital->currency_id == 1 ? '(ဒေါ်လာ)' : '(မြန်မာကျပ်)' }} </span> <span
                                            class="eng">Total Amount
                                            {{ $capital->currency_id == 1 ? '(In USD)' : '(In MMK)' }} </span>
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>

                                    <td> <span class="mm">ငွေသား </span> <span class="eng">Cash and
                                            Equivalents</span> </td>
                                    <td>{{ $capitalHistory->cashMMK }}</td>
                                    <td>{{ $capitalHistory->cashUSD }}</td>
                                    <td>{{ $capitalHistory->cashTotal }}</td>
                                    <td>{{ $capital->cashMMK }}</td>
                                    <td>{{ $capital->cashUSD }}</td>
                                    <td>{{ $capital->cashTotal }}</td>
                                </tr>
                                <tr>
                                    <td> <span class="mm">စက်ပစ္စည်းများ နှင့် စက်ကိရိယာများ</span> <span
                                            class="eng"> Machinery and Equipment</span></td>
                                    <td>{{ $capitalHistory->machineMMK }}</td>
                                    <td>{{ $capitalHistory->machineUSD }}</td>
                                    <td>{{ $capitalHistory->machineTotal }}</td>
                                    <td>{{ $capital->machineMMK }}</td>
                                    <td>{{ $capital->machineMMK }}</td>
                                    <td>{{ $capital->machineTotal }}</td>
                                </tr>
                                <tr>
                                    <td> <span class="mm">ကုန်ကြမ်းပစ္စည်းများ</span> <span class="eng"> Raw
                                            Materials</span></td>
                                    <td>{{ $capitalHistory->rawMMK }}</td>
                                    <td>{{ $capitalHistory->rawUSD }}</td>
                                    <td>{{ $capitalHistory->rawTotal }}</td>
                                    <td>{{ $capital->rawMMK }}</td>
                                    <td>{{ $capital->rawUSD }}</td>
                                    <td>{{ $capital->rawTotal }}</td>
                                </tr>
                                <tr>
                                    <td> <span class="mm">ဆောက်လုပ်ရေးသုံးပစ္စည်းများ</span> <span
                                            class="eng">Construction Materials</span> </td>
                                    <td>{{ $capitalHistory->constructionMMK }}</td>
                                    <td>{{ $capitalHistory->constructionUSD }}</td>
                                    <td>{{ $capitalHistory->constructionTotal }}</td>
                                    <td>{{ $capital->constructionMMK }}</td>
                                    <td>{{ $capital->constructionUSD }}</td>
                                    <td>{{ $capital->constructionTotal }}</td>
                                </tr>
                                <tr>
                                    <td> <span class="mm">စက်တပ်ယာဉ်များ</span> <span class="eng">Vehicles</span>
                                    </td>
                                    <td>{{ $capitalHistory->vehicleMMK }}</td>
                                    <td>{{ $capitalHistory->vehicleUSD }}</td>
                                    <td>{{ $capitalHistory->vehicleTotal }}</td>
                                    <td>{{ $capital->vehicleMMK }}</td>
                                    <td>{{ $capital->vehicleUSD }}</td>
                                    <td>{{ $capital->vehicleTotal }}</td>
                                </tr>
                                <tr>
                                    <td> <span class="mm">မြေ/ အဆောက်အဦးငှားရမ်းခ သို့မဟုတ် တန်ဖိုး</span> <span
                                            class="eng">Land and Building</span></td>
                                    <td>{{ $capitalHistory->buildingMMK }}</td>
                                    <td>{{ $capitalHistory->buildingUSD }}</td>
                                    <td>{{ $capitalHistory->buildingTotal }}</td>
                                    <td>{{ $capital->buildingMMK }}</td>
                                    <td>{{ $capital->buildingUSD }}</td>
                                    <td>{{ $capital->buildingTotal }}</td>
                                </tr>
                                <tr>
                                    <td> <span class="mm">ပရိဘောဂနှင့် လုပ်ငန်းသုံးပစ္စည်းများ</span> <span
                                            class="eng">Furniture and Fixtures</span> </td>
                                    <td>{{ $capitalHistory->furnitureMMK }}</td>
                                    <td>{{ $capitalHistory->furnitureUSD }}</td>
                                    <td>{{ $capitalHistory->furnitureTotal }}</td>
                                    <td>{{ $capital->furnitureMMK }}</td>
                                    <td>{{ $capital->furnitureUSD }}</td>
                                    <td>{{ $capital->furnitureTotal }}</td>
                                </tr>
                                <tr>
                                    <td> <span class="mm">တီထွင်မှု ပိုင်ဆိုင်ခွင့် ၊ စက်မှုဒီဇိုင်း၊ ကုန်အမှတ်တံဆိပ်၊
                                            မူပိုင်ခွင့်
                                            စသည်တို့အပါအဝင်ဥပဒေများအရအသိဉာဏ်ဆိုင်ရာပစ္စည်းများကိုတန်ဖိုးဖြတ်နိုင်သောအခွင့်အရေးများ
                                            (intellectual property rights) ၏ တန်ဖိုးပမာဏ</span> <span
                                            class="eng">Itellectual property rights under any laws</span> </td>
                                    <td>{{ $capitalHistory->intellectualUSD }}</td>
                                    <td>{{ $capitalHistory->intellectualMMK }}</td>
                                    <td>{{ $capitalHistory->intellectualTotal }}</td>
                                    <td>{{ $capital->intellectualMMK }}</td>
                                    <td>{{ $capital->intellectualUSD }}</td>
                                    <td>{{ $capital->intellectualTotal }}</td>
                                </tr>

                                @foreach ($otherCapitalHistory as $otherCapHistory)
                                    @foreach ($otherCapital as $otherCap)
                                        @if ($otherCapHistory->other_proposal_capital_id === $otherCap->other_proposal_capital_id)
                                            <tr>
                                                <td>{{ $otherCapHistory->other_capital->description }} </td>
                                                <td>{{ $otherCapHistory->otherMMK }}</td>
                                                <td>{{ $otherCapHistory->otherUSD }}</td>
                                                <td>{{ $otherCapHistory->otherTotal }}</td>
                                                <td>{{ $otherCap->otherMMK }}</td>
                                                <td>{{ $otherCap->otherUSD }}</td>
                                                <td>{{ $otherCap->otherTotal }}</td>
                                            </tr>
                                        @endif
                                    @endforeach
                                @endforeach
                                @foreach ($otherCapital as $otherCap)
                                    @if ($otherCap->description)
                                        <tr>
                                            <td>{{ $otherCap->description }} </td>
                                            <td>-</td>
                                            <td>-</td>
                                            <td>-</td>
                                            <td>{{ $otherCap->otherMMK }}</td>
                                            <td>{{ $otherCap->otherUSD }}</td>
                                            <td>{{ $otherCap->otherTotal }}</td>
                                        </tr>
                                    @endif
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <br>
                <div class="row mb-3">
                    <div class="col-6">
                        <label for="">ပြောင်းလဲရသည့်အကြောင်းအရာ -<span class="text-danger">
                                {{ $application_head->reason }}</span> </label>
                    </div>
                </div>
                <div class="mx-2">
                    <h4>Attachments</h4>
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
                    <div class="my-5 {{ $formId > 1 || $application_head->status_id == 1 ? 'd-none' : '' }}">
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
                            class="btn btn-primary {{ $application_head->status_id == 1 || $application_head->status_id == 5 || $application_head->status_id == 9 || $application_head->status_id == 7 || $application_head->status_id == 11 ? 'd-none' : '' }}"
                            style="font-weight: lighter; font-size: 15px; width: 80px;" name="submit"
                            value="submit">Submit
                        </button>

                        @if (Auth::user()->rank_id >= 2)
                            <a href="" data-bs-toggle="modal" data-bs-target="#approveModal"
                                class="btn btn-success ml-3 my-4 {{ $application_head->status_id == 1 || $application_head->status_id == 5 || $application_head->status_id == 7 || $application_head->status_id == 9 ? 'd-none' : '' }}"
                                style="font-weight: lighter; font-size: 15px;">Approve</a>
                        @endif

                        @if (Auth::user()->rank_id >= 2)
                            <a href=""
                                class="btn btn-warning ml-3 my-4 {{ $application_head->status_id == 1 || $application_head->status_id == 5 || $application_head->status_id == 9 || $application_head->status_id == 7 || $application_head->status_id == 11 ? 'd-none' : '' }}"
                                data-bs-toggle="modal" data-bs-target="#sendBackModal"
                                style="font-weight: lighter; font-size: 15px;">Send Back</a>
                        @endif

                        @if (Auth::user()->rank_id >= 2)
                            <a href=""
                                class="btn btn-danger ml-3 my-4 {{ $application_head->status_id == 1 || $application_head->status_id == 5 || $application_head->status_id == 9 || $application_head->status_id == 7 || $application_head->status_id == 11 ? 'd-none' : '' }}"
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

                <!-- approve Modal -->
                <div class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" id="approveModal" tabindex="-1" role="dialog" aria-labelledby="approveModal"
                    aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered" role="document">
                        <div class="modal-content text-center">
                            <div class="modal-body">
                                <form action="{{ route('approve', $application_head->id) }}" method="POST">
                                    @csrf
                                    <img src="{{ asset('images/warning.png') }}" alt="" width="100px"
                                        height="100px"><br>
                                    <label style="font-size: 25px;"> <b>Are you sure ?</b> </label> <br>
                                    <span class="mt-4">Approve ပေးမှာသေချာပါသလား</span><br>
                                    <div class="mt-3">
                                        <button type="button" class="btn btn-secondary btn-lg me-3"
                                            data-bs-dismiss="modal">Cancel</button>
                                        <button type="submit" name="btnApprove" value="1"
                                            class="btn btn-lg bg-success text-white">Yes</button>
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
                                                <tr>
                                                    <td>
                                                        <input type="checkbox" name="checkCapital" class="mr-4"
                                                            id="capital">
                                                    </td>
                                                    <td>
                                                        <label for="capital">Capital</label>
                                                    </td>
                                                </tr>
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
                    <p class="headfont">{{ $micInfo->address }}‌</p>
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
            @if ($receiver != null && $receiver->SendTo != null)
                {!! $receiver->SendTo !!}
            @else
                <p style="margin-left:70px;">မန်နေဂျင်းဒါရိုက်တာ</p>
                <p style="margin-left:70px;">{{ $application_head->profile->CompanyName }}</p>
            @endif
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
            @if ($receiver != null && $receiver->Description != null)
                <p style="line-height: 2">{!! $receiver->Description !!}</p>
            @else
                <p style="display: inline;">၂၊၊</p>

                <p style="display: inline; margin-left:30px;"><span class="ms-2">ကုမ္ပဏီက စုစုပေါင်းမတည်ငွေရင်းပမာဏ
                        ပြောင်းလဲခြင်းမရှိပဲ ရင်းနှီးမြှုပ်နှံထည့်ဝင်သည့်ပုံစံ ပြင်ဆင်ခွင့်ပြုပါရန် ရည်ညွှန်းပါစာဖြင့်
                        တင်ပြလာသည့်ကိစ္စနှင့်စပ်လျဉ်း၍ ရင်းနှီးမြှုပ်နှံမှုကိုအောက်ပါအတိုင်း ပြင်ဆင်ခွင့်ပြုလိုက်သည်-
                    </span>
                </p>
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
                        <p>မိတ္တူကို <button
                                class="btn btn-sm btn-outline-primary ms-4 {{ Auth::user()->rank->IsCaseOfficer == 1 ? '' : 'd-none' }} {{ $application_head->status_id == 9 ? 'd-none' : '' }} "
                                data-bs-toggle="modal" data-bs-target="#sendToModal">Edit</button></p>
                        @if ($receiver != null && $receiver->CopyTo != null)
                            <p class="ms-5">{!! $receiver->CopyTo !!} </p>
                        @else
                            <p class="ms-5">မြန်မာနိုင်ငံတော်ဗဟိုဘဏ်</p>
                            <p class="ms-5">ရင်းနှီးမြှုပ်နှံမှုဌာနခွဲ(၁)၊
                                ရင်းနှီးမြှုပ်နှံမှုနှင့်ကုမ္ပဏီများညွှန်ကြားမှုဦးစီးဌာန </p>
                            <p class="ms-5">ကုမ္ပဏီရေးရာဌာနခွဲ၊ ရင်းနှီးမြှုပ်နှံမှုနှင့်ကုမ္ပဏီများညွှန်ကြားမှုဦးစီးဌာန
                            </p>
                            <p class="ms-5">ရန်ကုန်တိုင်းဒေသကြီးဦးစီးမှူးရုံး၊
                                ရင်းနှီးမြှုပ်နှံမှုနှင့်ကုမ္ပဏီများညွှန်ကြားမှုဦးစီးဌာန</p>
                            <p class="ms-5">ရုံးလက်ခံ</p>
                            <p class="ms-5">မျှောစာတွဲ</p>
                        @endif

                    </div>

                </div>
            </div>
        </div>
        <a href="{{ route('printInvestmentPlanChange', $application_head->id) }}" class="btn btn-primary my-5 "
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
                        <div class="form-group mt-3">
                            <label class="mb-1 text-primary">သို့</label>
                            <textarea class="form-control summernote" name="sendTo">
                @if ($receiver != null && $receiver->SendTo != null)
<p style="line-height:2;">{!! $receiver->SendTo !!}</p>
@else
<p style="line-height: 2">
                  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;မန်နေဂျင်းဒါရိုက်တာ <br>
                  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;{{ $application_head->profile->CompanyName }} <br>
                </p>
@endif
              </textarea>
                        </div>
                        <div class="form-group">
                            <label class="mb-1 text-primary">အမှတ်စဉ် ၂ နှင့် ၃ အားပြင်လည်ပြင်ဆင်လိုပါက
                                ထည့်သွင်းပါရန်</label>
                            <textarea class="form-control summernote" name="description">
                @if ($receiver != null && $receiver->Description != null)
{!! $receiver->Description !!}
@else
၂။ &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;ကုမ္ပဏီက စုစုပေါင်းမတည်ငွေရင်းပမာဏ ပြောင်းလဲခြင်းမရှိပဲ ရင်းနှီးမြှုပ်နှံထည့်ဝင်သည့်ပုံစံ ပြင်ဆင်ခွင့်ပြုပါရန် ရည်ညွှန်းပါစာဖြင့် တင်ပြလာသည့်ကိစ္စနှင့်စပ်လျဉ်း၍ ရင်းနှီးမြှုပ်နှံမှုကိုအောက်ပါအတိုင်း ပြင်ဆင်ခွင့်ပြုလိုက်သည်-
@endif
              </textarea>
                        </div>
                        <div class="form-group mt-3">
                            <label class="mb-1 text-primary">မိတ္တူကို</label>
                            <textarea class="form-control summernote" name="copyTo">
                @if ($receiver != null && $receiver->CopyTo != null)
{!! $receiver->CopyTo !!}
@else
<p style="line-height:2;">
                  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;မြန်မာနိုင်ငံတော်ဗဟိုဘဏ်<br>
                  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;ရင်းနှီးမြှုပ်နှံမှုဌာနခွဲ(၁)၊ ရင်းနှီးမြှုပ်နှံမှုနှင့်ကုမ္ပဏီများညွှန်ကြားမှုဦးစီးဌာန ကုမ္ပဏီများညွှန်ကြားမှုဉီးစီးဌာန<br>
                  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;ကုမ္ပဏီရေးရာဌာနခွဲ၊ ရင်းနှီးမြှုပ်နှံမှုနှင့်ကုမ္ပဏီများညွှန်ကြားမှုဦးစီးဌာန<br>
                  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;ရန်ကုန်တိုင်းဒေသကြီးဦးစီးမှူးရုံး၊ ရင်းနှီးမြှုပ်နှံမှုနှင့်ကုမ္ပဏီများညွှန်ကြားမှုဦးစီးဌာန<br>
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
    <script src="https://unpkg.com/myanmar-num-to-word@latest"></script>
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
