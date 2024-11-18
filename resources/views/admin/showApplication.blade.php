@extends('layouts.adminLayout')


@section('content')
    <link href="{{ asset('backend/css/lib/themify-icons.css') }}" rel="stylesheet">
    <link href="{{ asset('backend/css/lib/owl.carousel.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('backend/css/lib/owl.theme.default.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('backend/css/lib/weather-icons.css') }}" rel="stylesheet" />
    <link href="{{ asset('backend/css/lib/helper.css') }}" rel="stylesheet">
    <link href="{{ asset('backend/css/style.css') }}" rel="stylesheet">

    <h1 class="mb-4"> {{ $id == 0 ? 'NewCase' : '' }}</h1>
    <h1 class="mb-4"> {{ $id == 1 ? 'Inbox' : '' }}</h1>
    <h1 class="mb-4"> {{ $id == 2 ? 'Assign' : '' }}</h1>
    <h1 class="mb-4"> {{ $id == 3 ? 'Outbox' : '' }}</h1>
    <h1 class="mb-4"> {{ $id == 4 ? 'In-Process' : '' }}</h1>
    <h1 class="mb-4"> {{ $id == 5 ? 'Reject' : '' }}</h1>
    <h1 class="mb-4"> {{ $id == 6 ? 'Approve' : '' }}</h1>
    <h1 class="mb-4"> {{ $id == 7 ? 'Send Back' : '' }}</h1>
    <h1 class="mb-4"> {{ $id == 8 ? 'Filing History' : '' }}</h1>
    <h1 class="mb-4"> {{ $id == 10 ? 'Users' : '' }}</h1>
    {{-- <h1 class="mb-4"> {{$id == 8 ? 'Payment': ''}}</h1> --}}

    @if (session('approve'))
        <div class="alert alert-success alert-dismissible fade show w-100" role="alert">
            <strong>{{ session('approve') }}</strong>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">
            </button>
        </div>
    @endif

    @if (session('reject'))
        <div class="alert alert-warning alert-dismissible fade show w-100" role="alert">
            <strong>{{ session('reject') }}</strong>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">
            </button>
        </div>
    @endif

    <div class="mb-5">
        @if ($id == 2)
            <div class="form-group col-sm-2">
                <select class="form-select w-80" id="selectedAssign">
                    <option value="">All Assigned</option>
                    <option value="1">Assigned to other</option>
                    <option value="2">Assigned by other</option>
                </select>
            </div>
        @endif
        @if ($id == 10)
            <form action="{{ route('userStatusSearch') }}" method="post" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="status" value="{{ $status }}">
                <div class="form-group row">
                    <div class="col-8" class="text-right">
                        <div class="d-flex flex-row bd-highlight mb-3">
                            <div class="p-2 bd-highlight mt-2">
                                <label for="">Start Date</label>
                            </div>
                            <div class="p-2 bd-highlight">
                                <input type="date" class="form-control" id="startDate" name="startDate"
                                    value="{{ $startDate ?? '' }}" />
                            </div>
                            <div class="p-2 bd-highlight mt-2"><label for="">End Date</label></div>
                            <div class="p-2 bd-highlight">
                                <input type="date" class="form-control" id="endDate" name="endDate"
                                    value="{{ $endDate ?? '' }}" />
                            </div>
                            <div class="col-md mt-2">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fa fa-solid fa-search"></i> Search
                                </button>
                            </div>
                        </div>
                    </div>
                    {{-- <div class="col-4">
                            <div style="display:flex;justify-content:end;" class="mt-4">
                            </div>
                        </div> --}}
                </div>
            </form>
        @endif
        @if ($id == 8)
            <form action="{{ route('filingHistorySearch') }}" method="post" enctype="multipart/form-data">
                @csrf
                <div class="form-group row">
                    <div class="col-9" class="text-right">
                        <div class="d-flex flex-row bd-highlight mb-3">
                            <div class="p-2 bd-highlight">
                                <select class="form-select w-80" id="select_status" name="status">
                                    <option value="all" {{ $status == 'all' ? 'selected' : '' }}>All</option>
                                    @foreach ($status_lists as $list)
                                        <option value="{{ $list->id }}" {{ $status == $list->id ? 'selected' : '' }}>
                                            {{ $list->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="p-2 bd-highlight mt-2">
                                <label for="">Start Date</label>
                            </div>
                            <div class="p-2 bd-highlight">
                                <input type="date" class="form-control" id="first_apply_start" name="startDate"
                                    value="{{ $startDate ?? '' }}" />
                            </div>
                            <div class="p-2 bd-highlight mt-2"><label for="">End Date</label></div>
                            <div class="p-2 bd-highlight">
                                <input type="date" class="form-control" id="first_apply_end" name="endDate"
                                    value="{{ $endDate ?? '' }}" />
                            </div>
                            <div class="col-md mt-2">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fa fa-solid fa-search"></i> Search
                                </button>
                            </div>
                            <div class="col-md mt-2">
                                <button id="filingHistoryExcelReport" type="button" class="btn btn-success"><i
                                        class="fa fa-solid fa-download"></i> Export Excel</button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        @endif
        <table class="table w-100 table-bordered text-center" id="admin">
            @if ($id == 10)
                <ul class="nav nav-pills mb-2">
                    <li class="nav-item">
                        <a class="nav-link  @if ($status === 'registered') active @endif"
                            href="{{ route('user_status', ['status' => 'registered']) }}">Applied <span
                                class="badge badge-danger">{{ $registered_users }}</span></a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link  @if ($status === 'approved') active @endif"
                            href="{{ route('user_status', ['status' => 'approved']) }}">Approved <span
                                class="badge badge-danger">{{ $approved_users }}</span></a>
                    </li>
                </ul>

                <thead class="text-center">
                    <tr class="bg-light">
                        <th scope="col">No</th>
                        <th scope="col">Company Name</th>
                        <th scope="col">Company Registration No</th>
                        <th scope="col">Permit No</th>
                        <th scope="col">Permit Type</th>
                        <th scope="col">Investor Name</th>
                        <th scope="col">Phone No</th>
                        <th scope="col">Email</th>
                        <th scope="col">Apply Date</th>
                        <th scope="col">Approve Date</th>
                        <th scope="col">Approve By</th>
                        <th scope="col">Attachments</th>
                        @if ($status == 'registered')
                            <th scope="col">Action</th>
                        @endif
                    </tr>
                </thead>
            @else
                @if ($id == 0)
                    <a href="{{ route('new_case_excel') }}" class="btn btn-success">
                        Export Excel
                    </a>
                @elseif ($id == 6)
                    <a href="{{ route('approve_excel') }}" class="btn btn-success">
                        Export Excel
                    </a>
                @elseif($id == 5)
                    <a href="{{ route('reject_excel') }}" class="btn btn-success">
                        Export Excel
                    </a>
                @endif

                <thead class="text-center">
                    <tr class="bg-light">
                        <th scope="col">No</th>
                        <th scope="col">Reference ID</th>
                        <th scope="col">Company Name</th>
                        <th scope="col">First Applied Date</th>
                        @if ($id != 0)
                            <th scope="col" class="">Case Assign by</th>
                        @endif
                        <th scope="col">Subject</th>
                        <th scope="col">Status</th>
                        <th scope="col">Section</th>
                        <th scope="col">Action</th>
                    </tr>
                </thead>
            @endif
            @if ($id == 2)
                <tbody id="selectedAssignData">
                </tbody>
            @else
                <tbody>
                    @php
                        $i = 1;
                    @endphp
                    {{-- inbox --}}
                    @if ($id == 1)
                        @foreach ($app_head_inprocess as $app_inprocess)
                            <tr>
                                <th scope="row">{{ $i++ }}</th>
                                <td>{{ $app_inprocess->ReferenceID }}</td>
                                <td>{{ $app_inprocess->CompanyName }}</td>
                                <td>{{ \Carbon\Carbon::parse($app_inprocess->FirstApplyDate)->format('d-m-Y') }}</td>
                                <td>{{ $app_inprocess->caseAssignOfficer }} - {{ $app_inprocess->caseofficer }}</td>
                                <td> {{ $app_inprocess->subject }} <br>
                                    <small class="text-danger mt-5">Sent From - {{ $app_inprocess->UserName }}</small><br>
                                    <small class="text-danger mt-5">မှတ်ချက် - {{ $app_inprocess->comment }}</small>
                                </td>
                                <td><span class="badge bg-primary">{{ $app_inprocess->name }}</span></td>
                                <td>{{ $app_inprocess->SectionName }}</td>
                                <td>
                                    @if ($app_inprocess->applicationType_id == 1)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailLabour', ['id' => $app_inprocess->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_inprocess->applicationType_id == 2)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailLabourIncrease', ['id' => $app_inprocess->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_inprocess->applicationType_id == 3)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailMachineForm6', ['id' => $app_inprocess->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_inprocess->applicationType_id == 4)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailMachineInvoice', ['id' => $app_inprocess->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_inprocess->applicationType_id == 5)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailRawForm6', ['id' => $app_inprocess->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_inprocess->applicationType_id == 6)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailRawInvoice', ['id' => $app_inprocess->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_inprocess->applicationType_id == 7)
                                        <a class="btn btn-green"
                                            href="{{ route('admin.investor.amend', ['id' => $app_inprocess->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_inprocess->applicationType_id == 8)
                                        <a class="btn btn-green"
                                            href="{{ route('admin.company.amend', ['id' => $app_inprocess->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_inprocess->applicationType_id == 9)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailAnRawTax', ['id' => $app_inprocess->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_inprocess->applicationType_id == 10)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailRawTaxInvoice', ['id' => $app_inprocess->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_inprocess->applicationType_id == 11)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailInitialRawForm6', ['id' => $app_inprocess->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_inprocess->applicationType_id == 12)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailReExportMachine', ['id' => $app_inprocess->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_inprocess->applicationType_id == 13)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailReExportRaw', ['id' => $app_inprocess->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_inprocess->applicationType_id == 14)
                                        <a class="btn btn-green"
                                            href="{{ route('admin.parentCom.amend', ['id' => $app_inprocess->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_inprocess->applicationType_id == 15)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailReturnMachine', ['id' => $app_inprocess->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_inprocess->applicationType_id == 16 || $app_inprocess->applicationType_id == 17)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailReturnRaw', ['id' => $app_inprocess->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_inprocess->applicationType_id == 22)
                                        <a class="btn btn-green"
                                            href="{{ route('admin.formofInvest.amend', ['id' => $app_inprocess->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_inprocess->applicationType_id == 20 || $app_inprocess->applicationType_id == 52)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailMachineAmend', ['id' => $app_inprocess->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_inprocess->applicationType_id == 21)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailRawAmend', ['id' => $app_inprocess->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_inprocess->applicationType_id == 22)
                                        <a class="btn btn-green"
                                            href="{{ route('admin.formofInvest.amend', ['id' => $app_inprocess->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_inprocess->applicationType_id == 23)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailDrawbackTI', ['id' => $app_inprocess->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_inprocess->applicationType_id == 24)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailInvoiceAmend', ['id' => $app_inprocess->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_inprocess->applicationType_id == 25)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailRepairAndReturn', ['id' => $app_inprocess->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_inprocess->applicationType_id == 26)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailFinishGood', ['id' => $app_inprocess->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_inprocess->applicationType_id == 27)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailExportDrawbackTI', ['id' => $app_inprocess->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_inprocess->applicationType_id == 28)
                                        <a class="btn btn-green"
                                            href="{{ route('admin.saleRatio.amend', ['id' => $app_inprocess->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_inprocess->applicationType_id == 29)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailIncreaseInvPeriod', ['id' => $app_inprocess->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_inprocess->applicationType_id == 30)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailChangeTypeofBusiness', ['id' => $app_inprocess->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_inprocess->applicationType_id == 31)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailChangeLocOfInv', ['id' => $app_inprocess->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_inprocess->applicationType_id == 32)
                                        <a class="btn btn-green"
                                            href="{{ route('constructionPeriodExtend', ['id' => $app_inprocess->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_inprocess->applicationType_id == 33)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailCommercialDate', ['id' => $app_inprocess->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_inprocess->applicationType_id == 34)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailForeignCapitalExtend', ['id' => $app_inprocess->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_inprocess->applicationType_id == 35)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailInvestmentCapitalChange', ['id' => $app_inprocess->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_inprocess->applicationType_id == 36)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailConstructionPeriodRenew', ['id' => $app_inprocess->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_inprocess->applicationType_id == 37)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailStopEnterprise', ['id' => $app_inprocess->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_inprocess->applicationType_id == 38)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailLoanApproval', ['id' => $app_inprocess->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_inprocess->applicationType_id == 39)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailReinvestProfit', ['id' => $app_inprocess->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_inprocess->applicationType_id == 40)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailLandLeaseContract', ['id' => $app_inprocess->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_inprocess->applicationType_id == 41)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailAmendProduct', ['id' => $app_inprocess->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_inprocess->applicationType_id == 42)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailChangeBusinessSystem', ['id' => $app_inprocess->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_inprocess->applicationType_id == 43)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailShareTransfer', ['id' => $app_inprocess->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_inprocess->applicationType_id == 45)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailAmendContract', ['id' => $app_inprocess->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_inprocess->applicationType_id == 46)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailInvestmentPlanChange', ['id' => $app_inprocess->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_inprocess->applicationType_id == 47)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailForeignCurrencyTransfer', ['id' => $app_inprocess->id, 'formId' => $id]) }}">Show</a>
                                    @endif
                                </td>
                            </tr>
                        @endforeach

                        @foreach ($app_head_reapply as $app_reapply)
                            <tr>
                                <th scope="row">{{ $i++ }}</th>
                                <td>{{ $app_reapply->ReferenceID }}</td>
                                <td>{{ $app_reapply->CompanyName }}</td>
                                <td>{{ \Carbon\Carbon::parse($app_reapply->FirstApplyDate)->format('d-m-Y') }}</td>
                                <td>{{ $app_reapply->caseAssignOfficer }} - {{ $app_reapply->caseofficer }}</td>
                                <td> {{ $app_reapply->subject }}</td>
                                <td><span class="badge bg-warning text-dark">{{ $app_reapply->name }}</span></td>
                                <td>{{ $app_reapply->SectionName }}</td>
                                <td>
                                    @if ($app_reapply->applicationType_id == 1)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailLabour', ['id' => $app_reapply->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_reapply->applicationType_id == 2)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailLabourIncrease', ['id' => $app_reapply->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_reapply->applicationType_id == 3)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailMachineForm6', ['id' => $app_reapply->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_reapply->applicationType_id == 4)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailMachineInvoice', ['id' => $app_reapply->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_reapply->applicationType_id == 5)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailRawForm6', ['id' => $app_reapply->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_reapply->applicationType_id == 6)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailRawInvoice', ['id' => $app_reapply->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_reapply->applicationType_id == 7)
                                        <a class="btn btn-green"
                                            href="{{ route('admin.investor.amend', ['id' => $app_reapply->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_reapply->applicationType_id == 8)
                                        <a class="btn btn-green"
                                            href="{{ route('admin.company.amend', ['id' => $app_reapply->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_reapply->applicationType_id == 9)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailAnRawTax', ['id' => $app_reapply->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_reapply->applicationType_id == 10)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailRawTaxInvoice', ['id' => $app_reapply->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_reapply->applicationType_id == 11)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailInitialRawForm6', ['id' => $app_reapply->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_reapply->applicationType_id == 12)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailReExportMachine', ['id' => $app_reapply->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_reapply->applicationType_id == 13)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailReExportRaw', ['id' => $app_reapply->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_reapply->applicationType_id == 14)
                                        <a class="btn btn-green"
                                            href="{{ route('admin.parentCom.amend', ['id' => $app_reapply->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_reapply->applicationType_id == 15)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailReturnMachine', ['id' => $app_reapply->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_reapply->applicationType_id == 16 || $app_reapply->applicationType_id == 17)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailReturnRaw', ['id' => $app_reapply->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_reapply->applicationType_id == 20 || $app_reapply->applicationType_id == 52)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailMachineAmend', ['id' => $app_reapply->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_reapply->applicationType_id == 21)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailRawAmend', ['id' => $app_reapply->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_reapply->applicationType_id == 22)
                                        <a class="btn btn-green"
                                            href="{{ route('admin.formofInvest.amend', ['id' => $app_reapply->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_reapply->applicationType_id == 23)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailDrawbackTI', ['id' => $app_reapply->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_reapply->applicationType_id == 24)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailInvoiceAmend', ['id' => $app_reapply->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_reapply->applicationType_id == 25)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailRepairAndReturn', ['id' => $app_reapply->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_reapply->applicationType_id == 26)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailFinishGood', ['id' => $app_reapply->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_reapply->applicationType_id == 27)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailExportDrawbackTI', ['id' => $app_reapply->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_reapply->applicationType_id == 28)
                                        <a class="btn btn-green"
                                            href="{{ route('admin.saleRatio.amend', ['id' => $app_reapply->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_reapply->applicationType_id == 29)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailIncreaseInvPeriod', ['id' => $app_reapply->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_reapply->applicationType_id == 30)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailChangeTypeofBusiness', ['id' => $app_reapply->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_reapply->applicationType_id == 31)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailChangeLocOfInv', ['id' => $app_reapply->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_reapply->applicationType_id == 32)
                                        <a class="btn btn-green"
                                            href="{{ route('constructionPeriodExtend', ['id' => $app_reapply->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_reapply->applicationType_id == 33)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailCommercialDate', ['id' => $app_reapply->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_reapply->applicationType_id == 34)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailForeignCapitalExtend', ['id' => $app_reapply->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_reapply->applicationType_id == 35)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailInvestmentCapitalChange', ['id' => $app_reapply->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_reapply->applicationType_id == 36)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailConstructionPeriodRenew', ['id' => $app_reapply->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_reapply->applicationType_id == 37)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailStopEnterprise', ['id' => $app_reapply->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_reapply->applicationType_id == 38)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailLoanApproval', ['id' => $app_reapply->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_reapply->applicationType_id == 39)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailReinvestProfit', ['id' => $app_reapply->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_reapply->applicationType_id == 40)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailLandLeaseContract', ['id' => $app_reapply->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_reapply->applicationType_id == 41)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailAmendProduct', ['id' => $app_reapply->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_reapply->applicationType_id == 42)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailChangeBusinessSystem', ['id' => $app_reapply->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_reapply->applicationType_id == 43)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailShareTransfer', ['id' => $app_reapply->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_reapply->applicationType_id == 45)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailAmendContract', ['id' => $app_reapply->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_reapply->applicationType_id == 46)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailInvestmentPlanChange', ['id' => $app_reapply->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_reapply->applicationType_id == 47)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailForeignCurrencyTransfer', ['id' => $app_reapply->id, 'formId' => $id]) }}">Show</a>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    @elseif($id == 2)
                        {{-- this code moved to document.ready  --}}
                        {{-- @foreach ($app_head_assign as $app_assign)
                            <tr>
                                <th scope="row">{{ $i++ }}</th>
                                <td>{{ $app_assign->ReferenceID }}</td>
                                <td>{{ $app_assign->CompanyName }}</td>
                                <td>{{ \Carbon\Carbon::parse($app_assign->FirstApplyDate)->format('d-m-Y') }}</td>
                                <td>{{ $app_assign->caseAssignOfficer }} - {{ $app_assign->caseofficer }}</td>
                                <td> {{ $app_assign->subject }}</td>
                                <td><span class="badge bg-dark">{{ $app_assign->name }}</span></td>
                                <td>{{ $app_assign->SectionName }}</td>
                                <td>
                                    @if ($app_assign->applicationType_id == 1)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailLabour', ['id' => $app_assign->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_assign->applicationType_id == 2)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailLabourIncrease', ['id' => $app_assign->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_assign->applicationType_id == 3)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailMachineForm6', ['id' => $app_assign->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_assign->applicationType_id == 4)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailMachineInvoice', ['id' => $app_assign->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_assign->applicationType_id == 5)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailRawForm6', ['id' => $app_assign->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_assign->applicationType_id == 6)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailRawInvoice', ['id' => $app_assign->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_assign->applicationType_id == 7)
                                        <a class="btn btn-green"
                                            href="{{ route('admin.investor.amend', ['id' => $app_assign->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_assign->applicationType_id == 8)
                                        <a class="btn btn-green"
                                            href="{{ route('admin.company.amend', ['id' => $app_assign->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_assign->applicationType_id == 9)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailAnRawTax', ['id' => $app_assign->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_assign->applicationType_id == 10)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailRawTaxInvoice', ['id' => $app_assign->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_assign->applicationType_id == 11)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailInitialRawForm6', ['id' => $app_assign->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_assign->applicationType_id == 12)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailReExportMachine', ['id' => $app_assign->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_assign->applicationType_id == 13)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailReExportRaw', ['id' => $app_assign->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_assign->applicationType_id == 14)
                                        <a class="btn btn-green"
                                            href="{{ route('admin.parentCom.amend', ['id' => $app_assign->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_assign->applicationType_id == 15)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailReturnMachine', ['id' => $app_assign->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_assign->applicationType_id == 16 || $app_assign->applicationType_id == 17)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailReturnRaw', ['id' => $app_assign->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_assign->applicationType_id == 20 || $app_assign->applicationType_id == 52)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailMachineAmend', ['id' => $app_assign->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_assign->applicationType_id == 21)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailRawAmend', ['id' => $app_assign->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_assign->applicationType_id == 22)
                                        <a class="btn btn-green"
                                            href="{{ route('admin.formofInvest.amend', ['id' => $app_assign->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_assign->applicationType_id == 23)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailDrawbackTI', ['id' => $app_assign->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_assign->applicationType_id == 24)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailInvoiceAmend', ['id' => $app_assign->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_assign->applicationType_id == 25)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailRepairAndReturn', ['id' => $app_assign->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_assign->applicationType_id == 26)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailFinishGood', ['id' => $app_assign->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_assign->applicationType_id == 27)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailExportDrawbackTI', ['id' => $app_assign->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_assign->applicationType_id == 28)
                                        <a class="btn btn-green"
                                            href="{{ route('admin.saleRatio.amend', ['id' => $app_assign->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_assign->applicationType_id == 29)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailIncreaseInvPeriod', ['id' => $app_assign->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_assign->applicationType_id == 30)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailChangeTypeofBusiness', ['id' => $app_assign->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_assign->applicationType_id == 31)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailChangeLocOfInv', ['id' => $app_assign->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_assign->applicationType_id == 32)
                                        <a class="btn btn-green"
                                            href="{{ route('constructionPeriodExtend', ['id' => $app_assign->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_assign->applicationType_id == 33)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailCommercialDate', ['id' => $app_assign->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_assign->applicationType_id == 34)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailForeignCapitalExtend', ['id' => $app_assign->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_assign->applicationType_id == 35)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailInvestmentCapitalChange', ['id' => $app_assign->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_assign->applicationType_id == 36)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailConstructionPeriodRenew', ['id' => $app_assign->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_assign->applicationType_id == 37)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailStopEnterprise', ['id' => $app_assign->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_assign->applicationType_id == 38)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailLoanApproval', ['id' => $app_assign->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_assign->applicationType_id == 39)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailReinvestProfit', ['id' => $app_assign->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_assign->applicationType_id == 40)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailLandLeaseContract', ['id' => $app_assign->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_assign->applicationType_id == 41)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailAmendProduct', ['id' => $app_assign->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_assign->applicationType_id == 42)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailChangeBusinessSystem', ['id' => $app_assign->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_assign->applicationType_id == 43)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailShareTransfer', ['id' => $app_assign->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_assign->applicationType_id == 45)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailAmendContract', ['id' => $app_assign->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_assign->applicationType_id == 46)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailInvestmentPlanChange', ['id' => $app_assign->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_assign->applicationType_id == 47)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailForeignCurrencyTransfer', ['id' => $app_assign->id, 'formId' => $id]) }}">Show</a>
                                    @endif

                                </td>
                            </tr>
                        @endforeach --}}
                    @elseif ($id == 10)
                        @foreach ($users as $user)
                            <tr>
                                <th scope="row">{{ $i++ }}</th>
                                <td>'{{ $user->company_name }}'</td>
                                <td>{{ $user->registration_no }}</td>
                                <td>{{ $user->permit_no }}</td>
                                <td>{{ $user->permit_type_relation->nameENG }}</td>
                                <td>{{ $user->name }}</td>
                                <td>{{ $user->phone }}</td>
                                <td>{{ $user->email }}</td>
                                <td>{{ dmy($user->created_at) }}</td>
                                <td>{{ $user->approve_date ? dmy($user->approve_date) : '-' }}</td>
                                <td>{{ $user->approve_by ? $user->approve_by->UserName : '-' }}</td>
                                <td>
                                    @if ($user->profile)
                                        @foreach ($user->profile->profile_attaches as $attachment)
                                            @if (
                                                $attachment->profile_attach_description->tag_name === 'permit_attach' ||
                                                    $attachment->profile_attach_description->tag_name === 'company_registration_attach')
                                                <div class="mb-2">
                                                    <a class="btn btn-link text-primary"
                                                        href="{{ route('file', $attachment->FilePath) }}">
                                                        <i class="fas fa-file-pdf text-danger mr-2"></i>
                                                        {{ $attachment->profile_attach_description->tag_name === 'permit_attach' ? 'Permit Attachment' : 'Company Registration Attachment' }}
                                                    </a>
                                                </div>
                                            @endif
                                        @endforeach
                                    @endif
                                </td>
                                @if ($status == 'registered')
                                    <td>
                                        <div class="btn-group" role="group">
                                            <button type="button" class="btn btn-success approveButton"
                                                value="{{ $user->id }}">Approve</button>
                                            <button type="button" class="btn btn-danger rejectButton"
                                                value="{{ $user->id }}">Reject</button>
                                        </div>
                                    </td>
                                @endif
                            </tr>
                        @endforeach
                    @else
                        @foreach ($application_heads as $app_head)
                            <tr>
                                <th scope="row">{{ $i++ }}</th>
                                <td>{{ $app_head->ReferenceID }}</td>
                                <td>{{ $app_head->CompanyName }}</td>
                                <td>{{ dmy($app_head->FirstApplyDate) }}</td>
                                @if ($id != 0)
                                    <td>{{ $app_head->caseAssignOfficer }} - {{ $app_head->caseofficer }}</td>
                                @endif
                                <td>{{ $app_head->subject }}</td>

                                <td>
                                    @if ($app_head->status_id == 9)
                                        <span class="badge bg-success">{{ $app_head->name }}</span>
                                    @elseif($app_head->status_id == 8)
                                        <span class="badge bg-danger">{{ $app_head->name }}</span>
                                    @elseif($app_head->status_id == 7)
                                        <span class="badge bg-warning text-dark">{{ $app_head->name }}</span>
                                    @else
                                        <span class="badge bg-info text-dark">{{ $app_head->name }}</span>
                                    @endif
                                </td>
                                <td>{{ $app_head->SectionName }}</td>
                                {{-- {{ dd($app_head) }} --}}
                                <td>
                                    @if ($app_head->applicationType_id == 1)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailLabour', ['id' => $app_head->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_head->applicationType_id == 2)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailLabourIncrease', ['id' => $app_head->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_head->applicationType_id == 3)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailMachineForm6', ['id' => $app_head->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_head->applicationType_id == 4)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailMachineInvoice', ['id' => $app_head->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_head->applicationType_id == 5)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailRawForm6', ['id' => $app_head->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_head->applicationType_id == 6)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailRawInvoice', ['id' => $app_head->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_head->applicationType_id == 7)
                                        <a class="btn btn-green"
                                            href="{{ route('admin.investor.amend', ['id' => $app_head->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_head->applicationType_id == 8)
                                        <a class="btn btn-green"
                                            href="{{ route('admin.company.amend', ['id' => $app_head->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_head->applicationType_id == 9)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailAnRawTax', ['id' => $app_head->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_head->applicationType_id == 10)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailRawTaxInvoice', ['id' => $app_head->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_head->applicationType_id == 11)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailInitialRawForm6', ['id' => $app_head->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_head->applicationType_id == 12)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailReExportMachine', ['id' => $app_head->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_head->applicationType_id == 13)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailReExportRaw', ['id' => $app_head->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_head->applicationType_id == 14)
                                        <a class="btn btn-green"
                                            href="{{ route('admin.parentCom.amend', ['id' => $app_head->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_head->applicationType_id == 15)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailReturnMachine', ['id' => $app_head->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_head->applicationType_id == 16 || $app_head->applicationType_id == 17)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailReturnRaw', ['id' => $app_head->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_head->applicationType_id == 20 || $app_head->applicationType_id == 52)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailMachineAmend', ['id' => $app_head->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_head->applicationType_id == 21)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailRawAmend', ['id' => $app_head->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_head->applicationType_id == 22)
                                        <a class="btn btn-green"
                                            href="{{ route('admin.formofInvest.amend', ['id' => $app_head->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_head->applicationType_id == 23)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailDrawbackTI', ['id' => $app_head->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_head->applicationType_id == 24)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailInvoiceAmend', ['id' => $app_head->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_head->applicationType_id == 25)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailRepairAndReturn', ['id' => $app_head->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_head->applicationType_id == 26)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailFinishGood', ['id' => $app_head->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_head->applicationType_id == 27)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailExportDrawbackTI', ['id' => $app_head->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_head->applicationType_id == 28)
                                        <a class="btn btn-green"
                                            href="{{ route('admin.saleRatio.amend', ['id' => $app_head->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_head->applicationType_id == 29)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailIncreaseInvPeriod', ['id' => $app_head->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_head->applicationType_id == 30)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailChangeTypeofBusiness', ['id' => $app_head->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_head->applicationType_id == 31)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailChangeLocOfInv', ['id' => $app_head->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_head->applicationType_id == 32)
                                        <a class="btn btn-green"
                                            href="{{ route('constructionPeriodExtend', ['id' => $app_head->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_head->applicationType_id == 33)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailCommercialDate', ['id' => $app_head->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_head->applicationType_id == 34)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailForeignCapitalExtend', ['id' => $app_head->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_head->applicationType_id == 35)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailInvestmentCapitalChange', ['id' => $app_head->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_head->applicationType_id == 36)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailConstructionPeriodRenew', ['id' => $app_head->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_head->applicationType_id == 37)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailStopEnterprise', ['id' => $app_head->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_head->applicationType_id == 38)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailLoanApproval', ['id' => $app_head->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_head->applicationType_id == 39)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailReinvestProfit', ['id' => $app_head->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_head->applicationType_id == 40)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailLandLeaseContract', ['id' => $app_head->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_head->applicationType_id == 41)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailAmendProduct', ['id' => $app_head->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_head->applicationType_id == 42)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailChangeBusinessSystem', ['id' => $app_head->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_head->applicationType_id == 43)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailShareTransfer', ['id' => $app_head->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_head->applicationType_id == 45)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailAmendContract', ['id' => $app_head->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_head->applicationType_id == 46)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailInvestmentPlanChange', ['id' => $app_head->id, 'formId' => $id]) }}">Show</a>
                                    @elseif($app_head->applicationType_id == 47)
                                        <a class="btn btn-green"
                                            href="{{ route('appDetailForeignCurrencyTransfer', ['id' => $app_head->id, 'formId' => $id]) }}">Show</a>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    @endif
                </tbody>
            @endif
        </table>
        <!-- approve/reject Modal -->
        <form action="{{ route('approve_user') }}" method="POST">
            @csrf
            <div class="modal" id="approve_user_modal" tabindex="-1" role="dialog"
                aria-labelledby="approveUserLabel">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="approveUserLabel">Confirmation Alert!</h5>
                            <button type="button" class="btn btn-close" aria-label="Close" id="close_button_x">
                            </button>
                        </div>
                        <div class="modal-body">
                            Are you sure you want to approve this user?
                        </div>
                        <input type="hidden" id="user_id" name="user_id">
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary" id="approve_yes_btn">Yes</button>
                            <button type="button" class="btn btn-secondary" id="close_button">No</button>
                        </div>
                    </div>
                </div>
            </div>
        </form>

        <form action="{{ route('reject_user') }}" method="POST">
            @csrf
            <div class="modal" id="reject_user_modal" tabindex="-1" role="dialog" aria-labelledby="rejectUserLabel">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="rejectUserLabel">Confirmation Alert!</h5>
                            <button type="button" class="btn btn-close" aria-label="Close" id="reject_close_button_x">
                            </button>
                        </div>
                        <div class="modal-body">
                            <label>Are you sure you want to reject this user?</label>
                            <div>
                                <label class="form-label text-primary">Comment</label>
                                <textarea name="reject_comment" id="reject_comment" class="form-control"></textarea>
                            </div>
                        </div>
                        <input type="hidden" id="reject_user_id" name="user_id">
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary" id="reject_yes_btn">Yes</button>
                            <button type="button" class="btn btn-secondary" id="reject_close_button">No</button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    @endsection

    @section('scriptsAdmin')
        <script>
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            $(document).ready(function() {
                //approve reject modal control
                $('.approveButton').click(function() {
                    let user_id = $(this).val();
                    $('#user_id').val(user_id);
                    $('#approve_user_modal').modal('show');
                });

                $('.rejectButton').click(function() {
                    let user_id = $(this).val();
                    $('#reject_user_id').val(user_id);
                    $('#reject_user_modal').modal('show');
                });

                $('#close_button_x, #close_button').click(function() {
                    $('#approve_user_modal').modal('hide');
                });

                $('#reject_close_button_x, #reject_close_button').click(function() {
                    $('#reject_user_modal').modal('hide');
                });
                //end

                var id = <?php echo $id; ?>;
                console.log("ID check", id);
                if (id == 2) {
                    console.log('ID:', id);
                    var app = <?php echo json_encode($app_head_assign ?? ''); ?>;
                    console.log("App Head Assign", app);
                    // getAppHeadAssignData(app.data);
                    getAppHeadAssignData(app);
                }
                $('#admin').DataTable();

                //filing history excel report
                $(document).on('click', '#filingHistoryExcelReport', function(e) {
                    e.preventDefault();
                    let data = null;
                    let startDate = $('#first_apply_start').val();
                    let endDate = $('#first_apply_end').val();
                    let status = $('#select_status').val();

                    data = {
                        'start_date': startDate,
                        'end_date': endDate,
                        'status': status,
                    };

                    $.ajax({
                        method: 'GET',
                        url: route('filing_history_export'),
                        data: data,
                        xhrFields: {
                            responseType: 'blob'
                        },
                        success: function(blob) {
                            var url = URL.createObjectURL(blob);
                            var a = document.createElement('a');
                            a.href = url;
                            a.download = 'filing-history-report.xlsx';
                            a.style.display = 'none';
                            document.body.appendChild(a);
                            a.click();
                            URL.revokeObjectURL(url);
                            document.body.removeChild(a);
                        },
                    });
                });
            });

            document.addEventListener('DOMContentLoaded', function() {
                const selectElement = document.getElementById('selectedAssign');
                const noDataHTML =
                    '<td class="text-center fw-bold text-secondary" style="height: 50px; vertical-align:middle;" colspan="9">No Data Added</td>';

                selectElement.addEventListener('change', function() {
                    const selectedValue = selectElement.value;
                    // console.log("selected assign",selectedValue);
                    // let assignListTable = "";
                    $.ajax({
                        type: "GET",
                        url: route('relatedAssign'),
                        data: {
                            id: selectedValue
                        },
                        dataType: "json",
                        success: function(response) {
                            // console.log('Ajax resp',response.app_head_assign);
                            // console.log(response.app_head_assign.length);
                            getAppHeadAssignData(response.app_head_assign);
                        }
                    });
                });
            });

            function getAppHeadAssignData(data) {
                const noDataHTML =
                    '<td class="text-center fw-bold text-secondary" style="height: 50px; vertical-align:middle;" colspan="9">No data available in table</td>';
                let assignListTable = "";
                // console.log("App Head Assign Data in function",data);
                if (data.length !== 0) {
                    $("#selectedAssignData").html("");
                    var i = 1;
                    $.each(data, function(key, item) {
                        assignListTable +=
                            `<tr>
                        <td>${i++}</td>
                        <td>${item.ReferenceID}</td>
                        <td>${item.CompanyName}</td>
                        <td>${item.FirstApplyDate}</td>
                        <td>${ item.caseAssignOfficer } - ${ item.caseofficer }</td>
                        <td> ${ item.subject }</td>
                        <td><span class="badge bg-dark">${ item.name }</span></td>
                        <td>${ item.SectionName }</td>`;

                        assignListTable += '';
                        if (item.applicationType_id == 1) {
                            assignListTable += `<td>
                                <a class="btn btn-green"
                                    href="/appDetail/labour/${item.id}/2">Show</a>
                            </td>
                        `;
                        } else if (item.applicationType_id == 2) {
                            assignListTable += `<td>
                                <a class="btn btn-green"
                                    href="/appDetail/labourIncrease/${item.id}/2">Show</a>
                            </td>`;
                        } else if (item.applicationType_id == 3) {
                            assignListTable += `<td>
                                <a class="btn btn-green"
                                    href="/appDetailMachineForm6/${item.id}/2">Show</a>
                            </td>`;
                        } else if (item.applicationType_id == 4) {
                            assignListTable += `<td>
                                <a class="btn btn-green"
                                    href="/appDetailMachineInvoice/${item.id}/2">Show</a>
                            </td>`;
                        } else if (item.applicationType_id == 5) {
                            assignListTable += `<td>
                                <a class="btn btn-green"
                                    href="/appDetailRawForm6/${item.id}/2">Show</a>
                            </td>`;
                        } else if (item.applicationType_id == 6) {
                            assignListTable += `<td>
                                <a class="btn btn-green"
                                    href="/appDetailRawInvoice/${item.id}/2">Show</a>
                            </td>`;
                        } else if (item.applicationType_id == 7) {
                            assignListTable += `<td>
                                <a class="btn btn-green"
                                    href="/investorAmendment/${item.id}/2">Show</a>
                            </td>`;
                        } else if (item.applicationType_id == 8) {
                            assignListTable += `<td>
                                <a class="btn btn-green"
                                    href="/companyAmendment/${item.id}/2">Show</a>
                            </td>`;
                        } else if (item.applicationType_id == 9) {
                            assignListTable += `<td>
                                <a class="btn btn-green"
                                    href="/appDetailAnRawTax/${item.id}/2">Show</a>
                            </td>`;
                        } else if (item.applicationType_id == 10) {
                            assignListTable += `<td>
                                <a class="btn btn-green"
                                    href="/appDetailRawTaxInvoice/${item.id}/2">Show</a>
                            </td>`;
                        } else if (item.applicationType_id == 11) {
                            assignListTable += `<td>
                                <a class="btn btn-green"
                                    href="/appDetailInitialRawForm6/${item.id}/2">Show</a>
                            </td>`;
                        } else if (item.applicationType_id == 12) {
                            assignListTable += `<td>
                                <a class="btn btn-green"
                                    href="/appDetailReExportMachine/${item.id}/2">Show</a>
                            </td>`;
                        } else if (item.applicationType_id == 13) {
                            assignListTable += `<td>
                                <a class="btn btn-green"
                                    href="/appDetailReExportRaw/${item.id}/2">Show</a>
                            </td>`;
                        } else if (item.applicationType_id == 14) {
                            assignListTable += `<td>
                                <a class="btn btn-green"
                                    href="/parentComAmendment/${item.id}/2">Show</a>
                            </td>`;
                        } else if (item.applicationType_id == 15) {
                            assignListTable += `<td>
                                <a class="btn btn-green"
                                    href="/appDetailReturnMachine/${item.id}/2">Show</a>
                            </td>`;
                        } else if (item.applicationType_id == 16 || item.applicationType_id == 17) {
                            assignListTable += `<td>
                                <a class="btn btn-green"
                                    href="/appDetailReturnRaw/${item.id}/2">Show</a>
                            </td>`;
                        } else if (item.applicationType_id == 20 || item.applicationType_id == 52) {
                            assignListTable += `<td>
                                <a class="btn btn-green"
                                    href="/appDetailMachineAmend/${item.id}/2">Show</a>
                            </td>`;
                        } else if (item.applicationType_id == 21) {
                            assignListTable += `<td>
                                <a class="btn btn-green"
                                    href="/appDetailRawAmend/${item.id}/2">Show</a>
                            </td>`;
                        } else if (item.applicationType_id == 22) {
                            assignListTable += `<td>
                                <a class="btn btn-green"
                                    href="/formofInvestAmendment/${item.id}/2">Show</a>
                            </td>`;
                        } else if (item.applicationType_id == 23) {
                            assignListTable += `<td>
                                <a class="btn btn-green"
                                    href="/appDetailDrawbackTI/${item.id}/2">Show</a>
                            </td>`;
                        } else if (item.applicationType_id == 24) {
                            assignListTable += `<td>
                                <a class="btn btn-green"
                                    href="/appDetailInvoiceAmend/${item.id}/2">Show</a>
                            </td>`;
                        } else if (item.applicationType_id == 25) {
                            assignListTable += `<td>
                                <a class="btn btn-green"
                                    href="/appDetailRepairAndReturn/${item.id}/2">Show</a>
                            </td>`;
                        } else if (item.applicationType_id == 26) {
                            assignListTable += `<td>
                                <a class="btn btn-green"
                                    href="/appDetailFinishGood/${item.id}/2">Show</a>
                            </td>`;
                        } else if (item.applicationType_id == 27) {
                            assignListTable += `<td>
                                <a class="btn btn-green"
                                    href="/appDetailExportDrawbackTI/${item.id}/2">Show</a>
                            </td>`;
                        } else if (item.applicationType_id == 28) {
                            assignListTable += `<td>
                                <a class="btn btn-green"
                                    href="/saleRatioAmendment/${item.id}/2">Show</a>
                            </td>`;
                        } else if (item.applicationType_id == 29) {
                            assignListTable += `<td>
                                <a class="btn btn-green"
                                    href="/appDetailIncreaseInvPeriod/${item.id}/2">Show</a>
                            </td>`;
                        } else if (item.applicationType_id == 30) {
                            assignListTable += `<td>
                                <a class="btn btn-green"
                                    href="/appDetailChangeTypeofBusiness/${item.id}/2">Show</a>
                            </td>`;
                        } else if (item.applicationType_id == 31) {
                            assignListTable += `<td>
                                <a class="btn btn-green"
                                    href="/appDetailChangeLocOfInv/${item.id}/2">Show</a>
                            </td>`;
                        } else if (item.applicationType_id == 32) {
                            assignListTable += `<td>
                                <a class="btn btn-green"
                                    href="/constructionPeriodExtend/${item.id}/2">Show</a>
                            </td>`;
                        } else if (item.applicationType_id == 33) {
                            assignListTable += `<td>
                                <a class="btn btn-green"
                                    href="/appDetailCommercialDate/${item.id}/2">Show</a>
                            </td>`;
                        } else if (item.applicationType_id == 34) {
                            assignListTable += `<td>
                                <a class="btn btn-green"
                                    href="/appDetailForeignCapitalExtend/${item.id}/2">Show</a>
                            </td>`;
                        } else if (item.applicationType_id == 35) {
                            assignListTable += `<td>
                                <a class="btn btn-green"
                                    href="/appDetailInvestmentCapitalChange/${item.id}/2">Show</a>
                            </td>`;
                        } else if (item.applicationType_id == 36) {
                            assignListTable += `<td>
                                <a class="btn btn-green"
                                    href="/appDetailConstructionPeriodRenew/${item.id}/2">Show</a>
                            </td>`;

                        } else if (item.applicationType_id == 37) {
                            assignListTable += `<td>
                                <a class="btn btn-green"
                                    href="/appDetailStopEnterprise/${item.id}/2">Show</a>
                            </td>`;
                        } else if (item.applicationType_id == 38) {
                            assignListTable += `<td>
                                <a class="btn btn-green"
                                    href="/appDetailLoanApporval/${item.id}/2">Show</a>
                            </td>`;
                        } else if (item.applicationType_id == 39) {
                            assignListTable += `<td>
                                <a class="btn btn-green"
                                    href="/appDetailReinvestProfit/${item.id}/2">Show</a>
                            </td>`;
                        } else if (item.applicationType_id == 40) {
                            assignListTable += `<td>
                                <a class="btn btn-green"
                                    href="/appDetailLandLeaseContract/${item.id}/2">Show</a>
                            </td>`;
                        } else if (item.applicationType_id == 41) {
                            assignListTable += `<td>
                                <a class="btn btn-green"
                                    href="/appDetailAmendProduct/${item.id}/2">Show</a>
                            </td>`;
                        } else if (item.applicationType_id == 42) {
                            assignListTable += `<td>
                                <a class="btn btn-green"
                                    href="/appDetailChangeBusinessSystem/${item.id}/2">Show</a>
                            </td>`;
                        } else if (item.applicationType_id == 43) {
                            assignListTable += `<td>
                                <a class="btn btn-green"
                                    href="/appDetailShareTransfer/${item.id}/2">Show</a>
                            </td>`;
                        } else if (item.applicationType_id == 45) {
                            assignListTable += `<td>
                                <a class="btn btn-green"
                                    href="/appDetailAmendContract/${item.id}/2">Show</a>
                            </td>`;
                        } else if (item.applicationType_id == 46) {
                            assignListTable += `<td>
                                <a class="btn btn-green"
                                    href="/appDetailInvestmentPlanChange/${item.id}/2">Show</a>
                            </td>`;

                        } else if (item.applicationType_id == 47) {
                            assignListTable += `<td>
                                <a class="btn btn-green"
                                    href="/appDetailForeignCurrencyTransfer/${item.id}/2">Show</a>
                            </td>`;
                        }
                        assignListTable += `</tr>`;
                        $("#selectedAssignData").html(assignListTable);
                    });
                } else {
                    // console.log("no data html check");
                    assignListTable = noDataHTML;
                    $("#selectedAssignData").html(assignListTable);
                }
            }
        </script>
    @endsection
