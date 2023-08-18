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

        table {
            width: 100%;
            border-collapse: collapse;
        }

        /* Zebra striping */
        .tr:nth-of-type(odd) {
            background: #eee;
        }

        th {
            color: black;
            font-weight: bold;
        }

        table.dataTable thead th,
        table.dataTable thead td {
            padding: 10px 18px;
            border-bottom: 1px solid #eae5e5;
        }

        table.dataTable tfoot td {
            padding: 10px 18px 6px 18px;
            border-top: 1px solid #eae5e5;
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
            @if (\Session::has('success'))
                <div class="alert alert-success">
                    {!! \Session::get('success') !!}
                </div>
            @endif
            <div class="d-xl-flex justify-content-between align-items-start">
                <p class="mt-3 mb-2 ml-2">ရုံးတွင်းစာအကျဉ်းချုပ် <br>သို့မဟုတ် စာကြမ်းရေးရန်အတွက်</p>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#NoteSheetModal">Print</button>
            </div>


            <div class="container">
                <div class="row">
                    <div class="col-md-9">

                    </div>

                    <div class="col-md-3">
                        <p class="ms-5">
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

                <div class="mt-4 {{ $application_head->status_id == 8 ? 'd-none' : '' }}">
                    {{-- form Id (outbox, inprocess, turndown, reject) not allow to show  --}}
                    <form action="{{ route('applicationSend') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="application_head_id" value="{{ $application_head->id }}">
                        <table class="hover nowrap cell-border text-center compact" id="myTable" width="100%">
                            <thead style="vertical-align:middle; text-align:center;">
                                <tr class="tr">
                                    <th colspan="{{ Request::route()->getName() === 'appDetailRawForm6' ? 9 : 8 }}"><b><span
                                                style="margin-left: 20em;">ပြည်ပမှတင်သွင်းမည့် ကုန်ကြမ်းပစ္စည်းစာရင်း (Year
                                                {{ $application_head->Year }})</span></b></th>
                                </tr>
                                <tr>
                                    <th>စဉ်</th>
                                    <th>ကုန်ကြမ်းအမည်</th>
                                    <th>HS ကုတ်</th>
                                    <th>ရေတွက်ပုံ</th>
                                    <th>အရေအတွက်</th>
                                    <th>တစ်ခုချင်းတန်ဖိုး</th>
                                    <th>စုစုပေါင်းတန်ဖိုး</th>
                                    <th>တင်သွင်းသည့်<br> နိုင်ငံ</th>
                                    @if (Request::route()->getName() === 'appDetailRawForm6')
                                        <th></th>
                                    @endif
                                </tr>
                            </thead>

                            <tbody>
                                @php
                                    $i = 1;
                                    $total = 0;
                                    $total_all = 0;
                                @endphp
                                @foreach ($raws as $val)
                                    @php
                                        $subTotal = $val->TotalPrice;
                                        $total += $subTotal;
                                    @endphp
                                    <tr>
                                        <td>{{ $i++ }}</td>
                                        <td>{{ $val->Description }}</td>
                                        <td>{{ $val->sec_hs_code->code }}</td>
                                        <td>{{ $val->Unit }}</td>
                                        <td>{{ $val->Qty }}</td>
                                        <td>{{ $val->UnitPrice }} $</td>
                                        <td>{{ $subTotal }} $</td>
                                        <td>{{ $val->country->CountryName }}</td>
                                        @if (Request::route()->getName() === 'appDetailRawForm6')
                                            <td>
                                                @if ($val->IsActive != 0)
                                                    <input type="checkbox" name="isTaxCheck{{ $val->id }}"
                                                        {{ $val->IsTaxExemptedCO == 1 ? 'checked' : '' }}
                                                        {{ Auth::user()->rank->IsCaseOfficer == 1 ? '' : 'disabled' }}>
                                                @endif
                                            </td>
                                        @endif
                                    </tr>
                                @endforeach
                                @php
                                    $total_all += $total;
                                @endphp
                            </tbody>
                            <tfoot>
                                <tr class="tr">
                                    <td colspan="6" class="text-center">စုစုပေါင်းတန်ဖိုး</td>
                                    <td>{{ $total }} $</td>
                                    <td></td>
                                </tr>
                            </tfoot>
                        </table>
                        <br><br>
                        <table class="hover nowrap cell-border text-center compact" id="myTableProduct" width="100%">
                            <thead style="vertical-align:middle; text-align:center;">
                                <tr class="tr">
                                    <th colspan="7"><b><span style="margin-left: 20em;">ထုတ်ကုန်ပစ္စည်းစာရင်း</b></span>
                                    </th>
                                </tr>
                                <tr>
                                    <th>စဉ်</th>
                                    <th width="40%">ထုတ်ကုန်အမည်</th>
                                    <th>HS ကုတ်</th>
                                    <th>ရေတွက်ပုံ</th>
                                    <th>အရေအတွက်</th>
                                    <th>တစ်ခုချင်းတန်ဖိုး</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $i = 1;
                                @endphp
                                @foreach ($products as $val)
                                    @php
                                        $history = DB::table('specific_product_histories as am')
                                            ->join('hs_codes', 'hs_codes.id', 'am.proposalHsCode_id')
                                            ->select('am.*', 'hs_codes.code')
                                            ->where('am.applicationHead_id', $application_head->id)
                                            ->where('am.product_id', $val->proposal_id)
                                            ->first();
                                    @endphp
                                    {{-- add-3/ update-4/ delete-0 --}}
                                    @if ($val->IsActive == 3)
                                        <tr style="background-color: #76a9f3;">
                                        @elseif($val->IsActive == 0)
                                        <tr style="background-color: #f55c61;">
                                        @elseif($val->IsActive == 4)
                                        <tr style="background-color: yellowgreen;">
                                        @else
                                        <tr>
                                    @endif
                                    <td>{{ $i++ }}</td>
                                    <td>
                                        @if ($history != null)
                                            <a href="" title="View Origin" data-bs-toggle="modal"
                                                data-bs-target="#proposalModal" data-des="{{ $history->Description }}"
                                                data-hscode="{{ $history->code }}" data-unit="{{ $history->Unit }}"
                                                data-price="{{ $history->UnitPrice }}"
                                                data-qty="{{ $history->Qty }}"><u>{{ $val->Description }}</u></a>
                                        @else
                                            {{ $val->Description }}
                                        @endif
                                    </td>
                                    <td>{{ $val->hs_code->code }}</td>
                                    <td>{{ $val->Unit }}</td>
                                    <td>{{ $val->Qty }}</td>
                                    <td>{{ $val->UnitPrice }} $</td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot></tfoot>
                        </table>
                        <br><br>
                        <table class="hover cell-border text-center compact" id="rawHistoryTable" width="100%">
                            <thead>
                                <tr class="tr">
                                    <th colspan="11"><b><span
                                                style="margin-left: 20em;">ယခင်နှစ်တင်သွင်းခဲ့သည့်စာရင်း</span> </b></th>
                                </tr>
                                <tr>
                                    <th rowspan="2">ဘဏ္ဍာနှစ်</th>
                                    <th colspan="2">ကော်မရှင်မှ မူလတင်သွင်းခွင့်ပြုထားမှု</th>
                                    <th colspan="2">ကော်မရှင်မှ တင်သွင်းခွင့်ပြုခဲ့မှု</th>
                                    <th colspan="2">သွင်းကုန်လိုင်စင်လျှောက်ထားခဲ့မှု </th>
                                    <th colspan="2">အမှန်တင်သွင်းခဲ့မှု</th>
                                    <th colspan="2">ထုတ်လုပ်ပြီးစီးမှု</th>
                                </tr>
                                <tr>
                                    <th>ပမာဏ</th>
                                    <th>တန်ဖိုး</th>
                                    <th>ပမာဏ</th>
                                    <th>တန်ဖိုး</th>
                                    <th>ပမာဏ</th>
                                    <th>တန်ဖိုး</th>
                                    <th>ပမာဏ</th>
                                    <th>တန်ဖိုး</th>
                                    <th>ပမာဏ</th>
                                    <th>တန်ဖိုး</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($rawHistories as $val)
                                    <tr>
                                        <td>{{ $val->BudgetYear }}</td>
                                        <td>{{ $val->ApprovedQty }}</td>
                                        <td>{{ $val->ApprovedAmt }}</td>
                                        <td>{{ $val->ApprovedImportQty }}</td>
                                        <td>{{ $val->ApprovedImportAmt }}</td>
                                        <td>{{ $val->ImportLicenceQty }}</td>
                                        <td>{{ $val->ImportLicenceAmt }}</td>
                                        <td>{{ $val->ActualImportQty }}</td>
                                        <td>{{ $val->ActualImportAmt }}</td>
                                        <td>{{ $val->ActualManufactureQty }}</td>
                                        <td>{{ $val->ActualManufactureAmt }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>

                        <div class="m-3">
                            <p class="mt-4 mb-4" style="font-weight: bold;"><u>ကုမ္ပဏီမှ တင်ပြချက်များ</u></p>
                            @if (Request::route()->getName() === 'appDetailRawForm6')
                                <div class="row">
                                    <div class="col text-primary">
                                        ရင်းနှီးမြှုပ်နှံမှုလုပ်ငန်းမှ ရရှိမည့် တစ်နှစ်စာမျှော်မှန်းဝင်ငွေ -
                                        {{ $applyItemData->InvestmentIncome }} $
                                    </div>
                                    <div class="col text-primary">
                                        ပို့ကုန်များမှ ရရှိသောတစ်နှစ်စာ နိုင်ငံခြားဝင်ငွေ -
                                        {{ $applyItemData->ExportIncome }} $
                                    </div>
                                </div>
                                <div class="row mt-3">
                                    <div class="col text-primary">
                                        ပို့ကုန်မှရရှိသော နိုင်ငံခြားငွေ ရာခိုင်နှုန်း -
                                        {{ ($applyItemData->ExportIncome / $applyItemData->InvestmentIncome) * 100 }} %
                                    </div>
                                </div>
                                <hr class="text-center" style="max-width: 95%;">
                            @endif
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
                </div>
                <br>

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
                                id="toAdminID">
                                <option value="">Choose</option>
                                @foreach ($admins as $ad)
                                    <option value="{{ $ad->id }}">{{ $ad->UserName }}</option>
                                @endforeach
                            </select>
                            <small class="text-danger d-none" id="senderAlert">** ပေးပို့မည့်သူအားရွေးချယ်ပါ။</small>
                        </div>

                        <div class="col-md-1 mt-3">ရာထူး</div>
                        @if (Auth::user()->id == 1)
                            <div class="col-md-5 mt-3">System Adminstrator</div>
                        @else
                            <div class="col-md-5 mt-3">{{ Auth::user()->rank->RankNameMM }}</div>
                        @endif

                        <div class="col-md-1 mt-3">ရာထူး</div>
                        <div class="col-md-5 mt-3"><input type="text" class="" name="ToRankID" id="torank"
                                style="border: none; height: 30px;" readonly></div>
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
                                <option value="">Choose</option>

                                <option value="တင်ပြအပ်ပါသည်။" class="">တင်ပြအပ်ပါသည်။</option>
                                <option value="ဆက်လက်ဆောင်ရွက်ပါ။" class="">ဆက်လက်ဆောင်ရွက်ပါ။</option>
                                <option value="ခွင့်ပြုသည်။">ခွင့်ပြုသည်။</option>
                                <option value="ခွင့်မပြုပါ။">ခွင့်မပြုပါ။</option>
                            </select>

                            <div class="col-md-8">
                                <textarea name="Comment2" style="height: 200px; width: 800px;" class="form-control box option2"></textarea>
                            </div>
                            <small class="text-danger d-none" id="commentAlert">** မှတ်ချက်အားထည့်သွင်းမှ
                                တင်ပြပါရန်</small>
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
                            <input type="text" class="form-control ms-3" placeholder="description" name="addDesc[]">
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

                    @if ($formId == 1 || ($formId == 2 && $application_head->caseOfficer_id == Auth::user()->id ))

                        <button type="submit"
                            class="btn btn-primary {{ $application_head->status_id == 1 || $application_head->status_id == 5 ? 'd-none' : '' }}"
                            style="font-weight: lighter; font-size: 15px; width: 80px;" name="submit" value="submit"
                            id="submitButton">Submit
                        </button>

                        {{-- approve rank AD and above --}}
                        @if (Auth::user()->rank_id >= 4)
                            <a href=""
                                class="btn btn-success ml-3 my-4 {{ $application_head->status_id == 1 || $application_head->status_id == 5 ? 'd-none' : '' }}"
                                style="font-weight: lighter; font-size: 15px;" data-bs-toggle="modal"
                                data-bs-target="#approveModal">Approve</a>
                        @endif
                        @if (Auth::user()->rank->IsCaseOfficer == 1)
                            @if (Auth::user()->rank_id == 4)
                                @if ($application_head->caseOfficerRank_id == 4)
                                    <a href=""
                                        class="btn btn-warning ml-3 my-4 {{ $application_head->status_id == 1 || $application_head->status_id == 5 ? 'd-none' : '' }}"
                                        data-bs-toggle="modal" data-bs-target="#sendbackModal"
                                        style="font-weight: lighter; font-size: 15px;">Send Back</a>
                                @endif
                            @else
                                <a href=""
                                    class="btn btn-warning ml-3 my-4 {{ $application_head->status_id == 1 || $application_head->status_id == 5 ? 'd-none' : '' }}"
                                    data-bs-toggle="modal" data-bs-target="#sendbackModal"
                                    style="font-weight: lighter; font-size: 15px;">Send Back</a>
                            @endif
                        @endif

                        {{-- if CO is ad, only show case that caseOfficer rank is ad --}}
                        @if (Auth::user()->rank->IsCaseOfficer == 1)
                            @if (Auth::user()->rank_id == 4)
                                @if ($application_head->caseOfficerRank_id == 4)
                                    <a href=""
                                        class="btn btn-danger ml-3 my-4 {{ $application_head->status_id == 1 || $application_head->status_id == 5 ? 'd-none' : '' }}"
                                        data-bs-toggle="modal" data-bs-target="#rejectModal"
                                        style="font-weight: lighter; font-size: 15px;">Reject</a>
                                @endif
                            @else
                                <a href=""
                                    class="btn btn-danger ml-3 my-4 {{ $application_head->status_id == 1 || $application_head->status_id == 5 ? 'd-none' : '' }}"
                                    data-bs-toggle="modal" data-bs-target="#rejectModal"
                                    style="font-weight: lighter; font-size: 15px;">Reject</a>
                            @endif
                        @endif
                        @if (Auth::user()->rank->IsCaseOfficer == 1)
                            @if (Auth::user()->rank_id == 4)
                                @if ($application_head->caseOfficerRank_id == 4)
                                    <button type="submit"
                                        class="btn btn-secondary {{ $application_head->status_id == 1 || $application_head->status_id == 5 || $application_head->applicationType_id == 9 ? 'd-none' : '' }}"
                                        style="font-weight: lighter; font-size: 15px; width: 95px;" name="saveDraft"
                                        value="saveDraft" id="saveDraft">Save Draft
                                    </button>
                                @endif
                            @else
                                <button type="submit"
                                    class="btn btn-secondary {{ $application_head->status_id == 1 || $application_head->status_id == 5 || $application_head->applicationType_id == 9 ? 'd-none' : '' }}"
                                    style="font-weight: lighter; font-size: 15px; width: 95px;" name="saveDraft"
                                    value="saveDraft" id="saveDraft">Save Draft
                                </button>
                            @endif
                        @endif
                    @endif
                </div>
                <script type="text/javascript">
                    $('#submitButton').click(function(event) {
                        $('#senderAlert').addClass('d-none');
                        $('#commentAlert').addClass('d-none');

                        if ($('#toAdminID').val() == "") {
                            $('#senderAlert').removeClass('d-none');
                            return false;
                        } else if ($('.option1').val() == "" && $('.option2').val() == "") {
                            $('#commentAlert').removeClass('d-none');
                            return false;
                        } else {
                            $('#senderAlert').addClass('d-none');
                            $('#commentAlert').addClass('d-none');
                            return true;
                        }
                    });
                </script>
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

                {{-- Note Sheet Modal --}}
                <div class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" id="NoteSheetModal" tabindex="-1" role="dialog"
                    aria-labelledby="NoteSheetModal" aria-hidden="true">
                    <div class="modal-dialog modal-lg" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="exampleModalLabel">စီစစ်ချက်များ ထည့်သွင်းရန်</h5>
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
                                        <label class="mb-1">စီစစ်တင်ပြချက်များရေးပါ။</label>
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

                {{-- not allow apply state --}}
                {{-- form Id (outbox, inprocess, turndown, reject) not allow to show --}}
                @if ($formId == 1 || $formId == 2)
                    {{-- approve --}}
                    {{-- allow access from AD --}}


                    {{-- sendback modal --}}
                    <div class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" id="sendbackModal" tabindex="-1" role="dialog"
                        aria-labelledby="sendBackModal" aria-hidden="true">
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

                    {{-- reject --}}
                    {{-- allow access from AD --}}

                    <!-- reject Modal -->
                    <div class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" id="rejectModal" tabindex="-1" role="dialog"
                        aria-labelledby="rejectModal" aria-hidden="true">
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
                                        <div class="form-group mb-4">
                                            <p class="text-danger">* ယခု Case ကို သိမ်းထားမည်လား။</p>
                                            <input type="radio" id="rejectyes" name="IsRejectSave" value="SaveYes"
                                                checked>
                                            <label for="rejectyes">Yes</label>&nbsp;&nbsp;

                                            <input type="radio" id="rejectno" name="IsRejectSave" value="SaveNo">
                                            <label for="rejectno">No</label>
                                            <br>
                                        </div>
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
            <input type="text" hidden id="date_sourceID"
                value="{{ \Carbon\Carbon::parse(now())->format('d-m-Y') }}" />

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
            <div class="row mb-3">
                <p>သို့</p>
                @if ($receiver != null && $receiver->SendTo != null)
                    {!! $receiver->SendTo !!}
                @else
                    <p style="margin-left:50px;">မန်နေဂျင်းဒါရိုက်တာ</p>
                    <p style="margin-left:50px;">
                        @if ($application_head->status_id == 9)
                            {{ $application_head->CompanyName }}
                        @else
                            {{ $application_head->profile->CompanyName }}
                        @endif
                    </p>
                @endif
            </div>

            <div class="row">
                <div class="col-md-12">
                    <p style="display:inline-block;">အကြောင်းအရာ။</p>

                    <p style="display:inline-block;margin-left:40px;"><b>{{ $application_head->subject }}</b></p>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <p style="display:inline-block;">ရည်ညွှန်းချက်။</p>

                    <p style="display:inline-block;margin-left:40px;">ကုမ္ပဏီ၏ <span class="finalApplyDate"></span>
                        ရက်စွဲပါစာအမှတ် {{ $application_head->ReferenceID }}</p>
                </div>
            </div>
            <br>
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
            <p>၂။ <span class="ms-4">ကုမ္ပဏီက ရည်ညွှန်းပါစာဖြင့် တင်ပြလာခြင်းအပေါ် အောက်ပါအတိုင်းခွင့်ပြုကြောင်း
                    အကြောင်းကြားပါသည်-</span></p>
            <table class="table cell-border table-bordered border-dark mt-4">
                <tbody class="text-center">
                    <tr>
                        <th>စဉ်</th>
                        <th>ပစ္စည်းအရေအတွက်</th>
                        <th>တန်ဖိုး</th>
                        <th>မှတ်ချက်</th>
                    </tr>
                    @if (Request::route()->getName() == 'appDetailRawForm6')
                        <tr>
                            <td>(က)</td>
                            <td>{{ en2mmNumber($taxexempted[0]->count) }} မျိုး</td>
                            <td>{{ en2mmNumber($taxexempted[0]->amount) }} $</td>
                            <td>မြန်မာနိုင်ငံရင်းနှီးမြှုပ်နှံမှု ပုဒ်မ ၇၇ (ခ) အရ အခွန်အကောက် ကင်းလွတ်ခွင့်ဖြင့်
                                တင်သွင်းခွင့် ပြုသည်။</td>
                        </tr>
                    @endif
                    <tr class="{{ $tax[0]->count == 0 ? 'd-none' : '' }}">
                        <td>({{ Request::route()->getName() == 'appDetailRawForm6' ? 'ခ' : 'က' }})</td>
                        <td>{{ en2mmNumber($tax[0]->count) }} မျိုး</td>
                        <td>{{ en2mmNumber($tax[0]->amount) }} $</td>
                        @if (Request::route()->getName() == 'appDetailRawForm6')
                            <td>အခွန်အကောက်ပေးဆောင်တင်သွင်းရန်။</td>
                        @else
                            <td>အခွန်အကောက်ပေးဆောင်၍ တင်သွင်းခွင့်ပြုပါသည်။</td>
                        @endif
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
            <div class="mt-5">
                <div class="row mt-3 ms-2">
                    <div class="col">
                        <p>မိတ္တူကို <button
                                class="btn btn-sm btn-outline-primary ms-4 {{ Auth::user()->rank->IsCaseOfficer == 1 ? '' : 'd-none' }}"
                                data-bs-toggle="modal" data-bs-target="#sendToModal">Edit</button> </p>
                        @if ($receiver != null && $receiver->CopyTo != null)
                            {!! $receiver->CopyTo !!}
                        @else
                            <div style="margin-left:50px;">
                                <p>မန်နေဂျင်းဒါရိုက်တာ</p>
                                <p>ညွှန်ကြားရေးမှူးချုပ်၊ ကုန်သွယ်ရေးဦးစီးဌာန</p>
                                <p>ရန်ကုန်တိုင်းဒေသကြီးဦးစီးမှူးရုံး၊ ရင်းနှီးမြှုပ်နှံမှုနှင့်
                                    ကုမ္ပဏီများညွှန်ကြားမှုဦးစီးဌာန</p>
                                <p>ရုံးလက်ခံ</p>
                                <p>မျှောစာတွဲ </p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        <a href="{{ route('rawForm6.print', $application_head->id) }}" class="btn btn-primary mb-5 "
            style="margin-left:60px;" target="blank">Print</a>
    </div>

    <!-- approve Modal -->
    <div class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" id="approveModal" tabindex="-1" role="dialog" aria-labelledby="approveModal"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">တစ်နှစ်စာကုန်ကြမ်းတင်သွင်းမည့် ကာလ</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('approve', $application_head->id) }}" method="POST">
                        @csrf
                        <input type="hidden" name="application_head_id" value="application_head->id">

                        <label>မှ</label>
                        <input type="date" name="startDate" required class="form-control mt-1">

                        <label class="mt-3">အထိ</label>
                        <input type="date" name="endDate" required class="form-control mt-1">

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-success">Approve</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Proposal Modal -->
    <div class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" id="proposalModal" tabindex="-1" aria-labelledby="proposalModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="proposalModalLabel">Proposal Data</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <table class="table table-bordered text-center">
                        <tr>
                            <th>Description</th>
                            <th>HS Code</th>
                            <th>Unit</th>
                            <th>Qty</th>
                            <th>Unit Price</th>
                        </tr>
                        <tr>
                            <td id="des"></td>
                            <td id="code"></td>
                            <td id="unit"></td>
                            <td id="qty"></td>
                            <td id="unitPrice"></td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" id="sendToModal" tabindex="-1" role="dialog" aria-labelledby="sendToModal"
        aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document" style="min-width: 1000px;">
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
                  <span style="margin-left:70px;">မန်နေဂျင်းဒါရိုက်တာ </span><br>
                  <span style="margin-left:70px;">
                    @if ($application_head->status_id == 9)
{{ $application_head->CompanyName }}
@else
{{ $application_head->profile->CompanyName }}
@endif
                  </span><br>
                </p>
@endif
            </textarea>
                        </div>
                        <div class="form-group mt-3">
                            <label class="mb-1 text-primary">အမှတ်စဉ် ၂ အားပြင်လည်ပြင်ဆင်လိုပါက ထည့်သွင်းပါရန်</label>
                            <textarea class="form-control summernote" name="description">
              @if ($receiver != null && $receiver->Description != null)
{!! $receiver->Description !!}
@else
၂။ <span style="margin-left:40px;">ကုမ္ပဏီက ရည်ညွှန်းပါစာဖြင့် တင်ပြလာခြင်းအပေါ် အောက်ပါအတိုင်းခွင့်ပြုကြောင်း အကြောင်းကြားပါသည်- </span><br>
@endif
            </textarea>
                        </div>
                        <div class="form-group mt-3">
                            <label class="mb-1 text-primary">မိတ္တူ</label>
                            <textarea class="form-control summernote" name="copyTo">
              @if ($receiver != null && $receiver->CopyTo != null)
{!! $receiver->CopyTo !!}
@else
<p style="line-height: 2">
                  <span style="margin-left: 45px;">မန်နေဂျင်းဒါရိုက်တာ</span><br>
                  <span style="margin-left: 45px;">ညွှန်ကြားရေးမှူးချုပ်၊ ကုန်သွယ်ရေးဦးစီးဌာန </span><br>
                  <span style="margin-left: 45px;">ရန်ကုန်တိုင်းဒေသကြီးဦးစီးမှူးရုံး၊ ရင်းနှီးမြှုပ်နှံမှုနှင့် ကုမ္ပဏီများညွှန်ကြားမှုဦးစီးဌာန </span><br>
                  <span style="margin-left: 45px;">ရုံးလက်ခံ</span><br>
                  <span style="margin-left: 45px;">မျှောစာတွဲ</span><br>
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
    <script type="text/javascript">
        $(document).ready(function() {
            $('.summernote').summernote({
                height: 200,
                toolbar: false,
            }).on("summernote.enter", function(we, e) {
                $(this).summernote('pasteHTML', '<br>&VeryThinSpace;');
                e.preventDefault();
            });

            $('.summernote1').summernote({
                height: 350,
                toolbar: false,
            }).on("summernote.enter", function(we, e) {
                $(this).summernote('pasteHTML', '<br>&VeryThinSpace;');
                e.preventDefault();
            });
        });
    </script>
    <script type="text/javascript">
        $('#proposalModal').on('show.bs.modal', function(event) {
            var button = $(event.relatedTarget);

            var des = button.data('des');
            var code = button.data('hscode');
            var unit = button.data('unit');
            var unitPrice = button.data('price') + ' $';
            var qty = button.data('qty');
            var modal = $(this);

            modal.find('.modal-body #des').text(des);
            modal.find('.modal-body #code').text(code);
            modal.find('.modal-body #unit').text(unit);
            modal.find('.modal-body #unitPrice').text(unitPrice);
            modal.find('.modal-body #qty').text(qty);
        });
    </script>
    <script type="text/javascript">
        $(document).ready(function() {
            $('#myTable').DataTable({
                scrollX: true,
                "paging": false,
                dom: 'Bfrtip',
                buttons: [
                    'excel', 'pdf', 'print'
                ]
            });
            $('#myTableProduct').DataTable({
                scrollX: true,
                "paging": false,
                dom: 'Bfrtip',
                buttons: [
                    'excel', 'pdf', 'print'
                ]
            });
            $('#rawHistoryTable').DataTable({
                scrollX: true,
                "paging": false,
                dom: 'Bfrtip',
                buttons: [
                    'excel', 'pdf', 'print'
                ]
            });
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

    <!-- ------------------------------------------------------------------------------------------------------------------------------ -->
@endsection

@section('scriptsAdmin')
    <script src="{{ mix('js/customJSFiles/admins/replyLetter.js') }}"></script>
    <script src="{{ mix('js/customJSFiles/admins/admins.js') }}"></script>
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
    <?php
    function en2mmNumber($content)
    {
        $en = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];
        $my = ['၀', '၁', '၂', '၃', '၄', '၅', '၆', '၇', '၈', '၉'];

        return str_replace($en, $my, (string) $content);
    }
    ?>
@endsection
