@extends('layouts.customLayout')

@section('navbar')
    <x-navbar />
@endsection

@section('content')
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.2/css/dataTables.bootstrap5.min.css">
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.13.2/js/jquery.dataTables.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.13.2/js/dataTables.bootstrap5.min.js"></script>
    {{-- Title --}}

    @php
        $r_from_date = request()->from_date === null ? '' : request()->from_date;
        $r_to_date = request()->to_date === null ? '' : request()->to_date;
        $reference_id = request()->referenceId === null ? '' : request()->referenceId;
        $searchStatus = request()->status === null ? '' : request()->status;
        $searchSection = request()->section === null ? '' : request()->section;
        $searchType = request()->formType === null ? '' : request()->formType;
        if (old()) {
            $r_from_date = old('from_date');
            $r_to_date = old('to_date');
            $reference_id = old('referenceId');
            $searchStatus = old('status');
            $searchSection = old('section');
            $searchType = old('formType');
        }
    @endphp


    @if (session('applied_success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert" class="mx-auto" style="width: 95%;">
            {{ session('applied_success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    <div id="headers-section" class="mx-auto" style="width: 95%;">
        <h4 class="text-secondary"><span class="en">Home</span><span class="mm">မူလစာမျက်နှာ</span></h4>
    </div>

    {{-- Search Filters --}}
    <form class="mt-5 d-flex flex-wrap justify-content-evenly align-items-end" action="{{ route('home') }}" method="GET">
        <div class="container">
            <div class="row">
                <div class="col-3">
                    <label for="reference-id" class="form-label">Reference ID</label>
                    <input name="referenceId" type="text" class="form-control" id="reference-id"
                        value="{{ $reference_id }}">
                </div>

                <div class="col-3">
                    <label for="applied-date-from" class="form-label"><span class="en">Applied Date (From)</span><span
                            class="mm">လျှောက်ထားသည့်ရက် (မှ)</span></label>
                    <input name="from_date" type="date" class="form-control" id="applied-date-from"
                        value="{{ $r_from_date }}">
                </div>
                <div class="col-3">
                    <label for="applied-date-to" class="form-label"><span class="en">Applied Date (To)</span><span
                            class="mm">လျှောက်ထားသည့်ရက် (ထိ)</span></label>
                    <input name="to_date" type="date" class="form-control" id="applied-date-to"
                        value="{{ $r_to_date }}">
                </div>

                <div class="col-3">
                    <label for="status-select" class="form-label"><span class="en">Status</span><span
                            class="mm">အဆင့်</span></label>
                    <select class="form-select" id="status-select" name="status">
                        <option @if (0 == $searchStatus) selected @endif>Choose</option>
                        <option value="1" @if (1 == $searchStatus) selected @endif>In-Process</option>
                        <option value="7" @if (7 == $searchStatus) selected @endif>Send Back</option>
                        <option value="9" @if (9 == $searchStatus) selected @endif>Approve</option>
                        <option value="8" @if (8 == $searchStatus) selected @endif>Reject</option>
                    </select>
                </div>
                <div class="col-6 mt-2">
                    <label for="status-select" class="form-label"><span class="en">Form Type</span><span
                            class="mm">လျှောက်လွှာအမျိုးအစား</span></label>
                    <select class="form-select" id="status-select" name="formType">
                        <option @if (0 == $searchStatus) selected @endif>Choose</option>
                        @foreach ($applicationType as $result)
                            <option value="{{ $result->id }}" @if ($result->id == $searchType) selected @endif>
                                {{ $result->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-5 mt-2">
                    <label for="section-select" class="form-label"><span class="en">Section</span><span
                            class="mm">ကဏ္ဍ</span></label>
                    <select name="section" class="form-select" id="section-select">
                        @foreach ($section as $result)
                            <option value="{{ $result->id }}" @if ($result->id == $searchSection) selected @endif>
                                {{ $result->SectionName }}</option>
                        @endforeach

                    </select>
                </div>


                <div class="col-1">
                    <button type="submit" class="btn btn-green" style="margin-top: 2.5rem;">Search</button>
                </div>
            </div>
        </div>
    </form>
    {{-- Data Table --}}
    <div id="data-table-section" class="mx-auto"
        style="width: 97%; max-width:1800px; margin-top: 40px; margin-bottom:40px;">
        <table class="table row-border hover" id="home">
            <thead>
                <tr>
                    <th scope="col" style="width: 10%;"><span class="en">No.</span><span class="mm">စဉ်</span>
                    </th>
                    <th scope="col" style="width: 20%;">Reference ID</th>
                    <th scope="col" style="width: 20%;"><span class="en">Applied Date</span><span
                            class="mm">လျှောက်ထားသည့်ရက်</span></th>
                    <th scope="col" style="width: 30%;"><span class="en">Subject</span><span
                            class="mm">အကြောင်းအရာ</span></th>
                    <th scope="col" style="width: 10%;"><span class="en">Status</span><span
                            class="mm">အဆင့်</span></th>
                    <th scope="col" style="width: 7%;"><span class="en">Section</span><span
                            class="mm">ကဏ္ဍ</span></th>
                    <th scope="col" style="width: 20%;">Action</th>

                </tr>
            </thead>

            <tbody>
                @php
                    $i = 1;
                @endphp
                @foreach ($application_heads as $app_head)
                    <tr>
                        <th scope="row">{{ $i++ }}</th>
                        <td>{{ $app_head->ReferenceID }}</td>
                        <td>{{ \Carbon\Carbon::parse($app_head->FirstApplyDate)->format('d-m-Y') }}</td>
                        <td>
                            {{ $app_head->CompanyName }} <br> {{ $app_head->subject }}
                            <p class="text-danger mt-2">
                                @if ($app_head->status_id == 11)
                                    <small>{{ $app_head->paymentRemark }}</small>
                                @endif
                                <small>{{ $app_head->RejectComment }}</small>
                                <small
                                    class="{{ $app_head->status_id == 9 || $app_head->status_id == 10 || $app_head->status_id == 11 ? 'd-none' : '' }}">{{ $app_head->SendBackComment }}</small>
                            </p>
                        </td>

                        <td>
                            @if ($app_head->status_id == 7)
                                <span class="badge bg-warning text-dark">Sendback</span>
                            @elseif($app_head->status_id == 9)
                                <span class="badge bg-success">Approve</span>
                            @elseif($app_head->status_id == 8)
                                <span class="badge bg-danger">Reject</span>
                            @elseif($app_head->status_id == 12)
                                <span class="badge bg-warning">Payment Rejected</span>
                            @else
                                <span class="badge bg-primary">In-Process</span>
                            @endif
                            {{-- <span class="badge bg-primary  ">{{ $app_head->status_id < 7 ? 'In-Process': $app_head->name }}</span> --}}
                        </td>
                        <td>{{ $app_head->SectionName }}</td>
                        <td>
                            {{-- Sendback reply --}}

                            @if ($app_head->status_id == 7)
                                @if ($app_head->applicationType_id == 1)
                                    <a class="btn btn-warning"
                                        href="{{ route('labourSendBack', $app_head->id) }}">ReApply</a>
                                @elseif($app_head->applicationType_id == 2)
                                    <a class="btn btn-warning"
                                        href="{{ route('increaseLabourSendBack', $app_head->id) }}">ReApply</a>
                                @elseif($app_head->applicationType_id == 3 || $app_head->applicationType_id == 50)
                                    <a class="btn btn-warning"
                                        href="{{ route('machineForm6SendBackShow', $app_head->id) }}">ReApply</a>
                                @elseif($app_head->applicationType_id == 4 || $app_head->applicationType_id == 49)
                                    <a class="btn btn-warning"
                                        href="{{ route('machineInvoiceSendBackShow', $app_head->id) }}">ReApply</a>
                                @elseif($app_head->applicationType_id == 5 || $app_head->applicationType_id == 9)
                                    <a class="btn btn-warning"
                                        href="{{ route('rawForm6SendBackShow', $app_head->id) }}">ReApply</a>
                                @elseif($app_head->applicationType_id == 6 || $app_head->applicationType_id == 10)
                                    <a class="btn btn-warning"
                                        href="{{ route('rawInvoiceSendBackShow', $app_head->id) }}">ReApply</a>
                                @elseif($app_head->applicationType_id == 7)
                                    <a class="btn btn-warning"
                                        href="{{ route('investor.amendment.sendback', $app_head->id) }}">ReApply</a>
                                @elseif($app_head->applicationType_id == 8)
                                    <a class="btn btn-warning"
                                        href="{{ route('company.amendment.sendback', $app_head->id) }}">ReApply</a>
                                @elseif($app_head->applicationType_id == 11)
                                    <a class="btn btn-warning"
                                        href="{{ route('initialRawForm6SendBackShow', $app_head->id) }}">ReApply</a>
                                @elseif($app_head->applicationType_id == 12)
                                    <a class="btn btn-warning"
                                        href="{{ route('reexportMachineSendbackShow', $app_head->id) }}">ReApply</a>
                                @elseif($app_head->applicationType_id == 13)
                                    <a class="btn btn-warning"
                                        href="{{ route('reexportRawSendbackShow', $app_head->id) }}">ReApply</a>
                                @elseif($app_head->applicationType_id == 14)
                                    <a class="btn btn-warning"
                                        href="{{ route('parentCom.amendment.sendback', $app_head->id) }}">ReApply</a>
                                @elseif($app_head->applicationType_id == 15)
                                    <a class="btn btn-warning"
                                        href="{{ route('returnMachineSendbackShow', $app_head->id) }}">ReApply</a>
                                @elseif($app_head->applicationType_id == 16 || $app_head->applicationType_id == 17)
                                    <a class="btn btn-warning"
                                        href="{{ route('returnRawSendbackShow', $app_head->id) }}">ReApply</a>
                                @elseif($app_head->applicationType_id == 20 || $app_head->applicationType_id == 52)
                                    <a class="btn btn-warning"
                                        href="{{ route('machineAmendSendbackShow', $app_head->id) }}">ReApply</a>
                                @elseif($app_head->applicationType_id == 21 || $app_head->applicationType_id == 51)
                                    <a class="btn btn-warning"
                                        href="{{ route('rawAmendSendbackShow', $app_head->id) }}">ReApply</a>
                                @elseif($app_head->applicationType_id == 22)
                                    <a class="btn btn-warning"
                                        href="{{ route('formofInvest.amendment.sendback', $app_head->id) }}">ReApply</a>
                                @elseif($app_head->applicationType_id == 23)
                                    <a class="btn btn-warning"
                                        href="{{ route('drawbackTISendbackShow', $app_head->id) }}">ReApply</a>
                                @elseif($app_head->applicationType_id == 24)
                                    <a class="btn btn-warning"
                                        href="{{ route('invoiceAmendSendbackShow', $app_head->id) }}">ReApply</a>
                                @elseif($app_head->applicationType_id == 25)
                                    <a class="btn btn-warning"
                                        href="{{ route('repairSendbackShow', $app_head->id) }}">ReApply</a>
                                @elseif($app_head->applicationType_id == 26)
                                    <a class="btn btn-warning"
                                        href="{{ route('finishGoodSendbackShow', $app_head->id) }}">ReApply</a>
                                @elseif($app_head->applicationType_id == 27)
                                    <a class="btn btn-warning"
                                        href="{{ route('drawbackTIExportSendbackShow', $app_head->id) }}">ReApply</a>
                                @elseif($app_head->applicationType_id == 28)
                                    <a class="btn btn-warning"
                                        href="{{ route('saleRatio.amendment.sendback', $app_head->id) }}">ReApply</a>
                                @elseif($app_head->applicationType_id == 29)
                                    <a class="btn btn-warning"
                                        href="{{ route('increaseInvPeriodSendbackShow', $app_head->id) }}">ReApply</a>
                                @elseif($app_head->applicationType_id == 30)
                                    <a class="btn btn-warning"
                                        href="{{ route('changeBusinessSendbackShow', $app_head->id) }}">ReApply</a>
                                @elseif($app_head->applicationType_id == 31)
                                    <a class="btn btn-warning"
                                        href="{{ route('changeLocationOfInvSendbackShow', $app_head->id) }}">ReApply</a>
                                @elseif($app_head->applicationType_id == 32)
                                    <a class="btn btn-warning"
                                        href="{{ route('constructionExtendSendback', $app_head->id) }}">ReApply</a>
                                @elseif($app_head->applicationType_id == 33)
                                    <a class="btn btn-warning"
                                        href="{{ route('commercialDateSendbackShow', $app_head->id) }}">ReApply</a>
                                @elseif($app_head->applicationType_id == 34)
                                    <a class="btn btn-warning"
                                        href="{{ route('foreignCapitalExtendSendback', $app_head->id) }}">ReApply</a>
                                @elseif($app_head->applicationType_id == 35)
                                    <a class="btn btn-warning"
                                        href="{{ route('investmentCapitalSendback', $app_head->id) }}">ReApply</a>
                                @elseif($app_head->applicationType_id == 36)
                                    <a class="btn btn-warning"
                                        href="{{ route('constructionPeriodRenewSendback', $app_head->id) }}">ReApply</a>
                                @elseif($app_head->applicationType_id == 37)
                                    <a class="btn btn-warning"
                                        href="{{ route('temporaryStopSendbackShow', $app_head->id) }}">ReApply</a>
                                @elseif($app_head->applicationType_id == 38)
                                    <a class="btn btn-warning"
                                        href="{{ route('loanApprovalSendback', $app_head->id) }}">ReApply</a>
                                @elseif($app_head->applicationType_id == 39)
                                    <a class="btn btn-warning"
                                        href="{{ route('reinvestSendbackShow', $app_head->id) }}">ReApply</a>
                                @elseif($app_head->applicationType_id == 40)
                                    <a class="btn btn-warning"
                                        href="{{ route('landContractSendbackShow', $app_head->id) }}">ReApply</a>
                                @elseif($app_head->applicationType_id == 41)
                                    <a class="btn btn-warning"
                                        href="{{ route('amendProductSendbackShow', $app_head->id) }}">ReApply</a>
                                @elseif($app_head->applicationType_id == 42)
                                    <a class="btn btn-warning"
                                        href="{{ route('businessSystemSendbackShow', $app_head->id) }}">ReApply</a>
                                @elseif($app_head->applicationType_id == 43)
                                    <a class="btn btn-warning"
                                        href="{{ route('shareTransferSendback', $app_head->id) }}">ReApply</a>
                                @elseif($app_head->applicationType_id == 45)
                                    <a class="btn btn-warning"
                                        href="{{ route('amendContractSendbackShow', $app_head->id) }}">ReApply</a>
                                @elseif($app_head->applicationType_id == 46)
                                    <a class="btn btn-warning"
                                        href="{{ route('investmentPlanChangeSendback', $app_head->id) }}">ReApply</a>
                                @elseif($app_head->applicationType_id == 47)
                                    <a class="btn btn-warning"
                                        href="{{ route('foreignCurrencyTransferSendback', $app_head->id) }}">ReApply</a>
                                @endif

                                {{-- Approve Reply Letter --}}
                            @elseif($app_head->status_id == 9)
                                {{-- labour detail --}}
                                @if ($app_head->applicationType_id == 1)
                                    <a class="btn btn-green" href="{{ route('labourApprove', $app_head->id) }}">Show</a>
                                @elseif($app_head->applicationType_id == 2)
                                    <a class="btn btn-green"
                                        href="{{ route('labourIncrease.approve', $app_head->id) }}">Show</a>
                                @elseif($app_head->applicationType_id == 3)
                                    <a class="btn btn-green"
                                        href="{{ route('machineForm6ReplyLetter', $app_head->id) }}">Show</a>
                                @elseif($app_head->applicationType_id == 4)
                                    <a class="btn btn-green"
                                        href="{{ route('machineInvoiceReplyLetter', $app_head->id) }}">Show</a>
                                @elseif($app_head->applicationType_id == 5)
                                    <a class="btn btn-green"
                                        href="{{ route('rawForm6ReplyLetter', $app_head->id) }}">Show</a>
                                @elseif($app_head->applicationType_id == 6)
                                    <a class="btn btn-green"
                                        href="{{ route('rawInvoiceReplyLetter', $app_head->id) }}">Show</a>
                                @elseif($app_head->applicationType_id == 7)
                                    <a class="btn btn-green"
                                        href="{{ route('investor.amendment.approve', $app_head->id) }}">Show</a>
                                @elseif($app_head->applicationType_id == 8)
                                    <a class="btn btn-green"
                                        href="{{ route('company.amendment.approve', $app_head->id) }}">Show</a>
                                @elseif($app_head->applicationType_id == 9)
                                    <a class="btn btn-green"
                                        href="{{ route('anRawTaxReplyLetter', $app_head->id) }}">Show</a>
                                @elseif($app_head->applicationType_id == 10)
                                    <a class="btn btn-green"
                                        href="{{ route('rawInvoiceTaxReplyLetter', $app_head->id) }}">Show</a>
                                @elseif($app_head->applicationType_id == 11)
                                    <a class="btn btn-green"
                                        href="{{ route('initialRawForm6ReplyLetter', $app_head->id) }}">Show</a>
                                @elseif($app_head->applicationType_id == 12)
                                    <a class="btn btn-green"
                                        href="{{ route('reexportMachineReplyLetter', $app_head->id) }}">Show</a>
                                @elseif($app_head->applicationType_id == 13)
                                    <a class="btn btn-green"
                                        href="{{ route('reexportRawReplyLetter', $app_head->id) }}">Show</a>
                                @elseif($app_head->applicationType_id == 14)
                                    <a class="btn btn-green"
                                        href="{{ route('parentCom.amendment.approve', $app_head->id) }}">Show</a>
                                @elseif($app_head->applicationType_id == 15)
                                    <a class="btn btn-green"
                                        href="{{ route('returnMachineReplyLetter', $app_head->id) }}">Show</a>
                                @elseif($app_head->applicationType_id == 16 || $app_head->applicationType_id == 17)
                                    <a class="btn btn-green"
                                        href="{{ route('returnRawReplyLetter', $app_head->id) }}">Show</a>
                                @elseif($app_head->applicationType_id == 20 || $app_head->applicationType_id == 52)
                                    <a class="btn btn-green"
                                        href="{{ route('machineAmendReplyLetter', $app_head->id) }}">Show</a>
                                @elseif($app_head->applicationType_id == 21)
                                    <a class="btn btn-green"
                                        href="{{ route('rawAmendReplyLetter', $app_head->id) }}">Show</a>
                                @elseif($app_head->applicationType_id == 22)
                                    <a class="btn btn-green"
                                        href="{{ route('formofInvest.amendment.approve', $app_head->id) }}">Show</a>
                                @elseif($app_head->applicationType_id == 23)
                                    <a class="btn btn-green"
                                        href="{{ route('drawbackTIApprove', $app_head->id) }}">Show</a>
                                @elseif($app_head->applicationType_id == 24)
                                    <a class="btn btn-green"
                                        href="{{ route('invoiceAmendReplyLetter', $app_head->id) }}">Show</a>
                                @elseif($app_head->applicationType_id == 25)
                                    <a class="btn btn-green"
                                        href="{{ route('repairReplyLetter', $app_head->id) }}">Show</a>
                                @elseif($app_head->applicationType_id == 26)
                                    <a class="btn btn-green"
                                        href="{{ route('finishGoodReplyLetter', $app_head->id) }}">Show</a>
                                @elseif($app_head->applicationType_id == 27)
                                    <a class="btn btn-green"
                                        href="{{ route('exportDrawbackTIApprove', $app_head->id) }}">Show</a>
                                @elseif($app_head->applicationType_id == 28)
                                    <a class="btn btn-green"
                                        href="{{ route('saleRatio.amendment.approve', $app_head->id) }}">Show</a>
                                @elseif($app_head->applicationType_id == 29)
                                    <a class="btn btn-green"
                                        href="{{ route('increaseInvPeriodRpLetter', $app_head->id) }}">Show</a>
                                @elseif($app_head->applicationType_id == 30)
                                    <a class="btn btn-green"
                                        href="{{ route('changeBusinessRpLetter', $app_head->id) }}">Show</a>
                                @elseif($app_head->applicationType_id == 31)
                                    <a class="btn btn-green"
                                        href="{{ route('changeLocationOfInvRpLetter', $app_head->id) }}">Show</a>
                                @elseif($app_head->applicationType_id == 32)
                                    <a class="btn btn-green"
                                        href="{{ route('constructionExtendApprove', $app_head->id) }}">Show</a>
                                @elseif($app_head->applicationType_id == 33)
                                    <a class="btn btn-green"
                                        href="{{ route('commercialDateRpLetter', $app_head->id) }}">Show</a>
                                @elseif($app_head->applicationType_id == 34)
                                    <a class="btn btn-green"
                                        href="{{ route('foreignCapitalExtendApprove', $app_head->id) }}">Show</a>
                                @elseif($app_head->applicationType_id == 35)
                                    <a class="btn btn-green"
                                        href="{{ route('investmentCapitalApprove', $app_head->id) }}">Show</a>
                                @elseif($app_head->applicationType_id == 36)
                                    <a class="btn btn-green"
                                        href="{{ route('constructionPeriodRenewApprove', $app_head->id) }}">Show</a>
                                @elseif($app_head->applicationType_id == 37)
                                    <a class="btn btn-green"
                                        href="{{ route('temporaryStopRpLetter', $app_head->id) }}">Show</a>
                                @elseif($app_head->applicationType_id == 38)
                                    <a class="btn btn-green"
                                        href="{{ route('loanApprovalApprove', $app_head->id) }}">Show</a>
                                @elseif($app_head->applicationType_id == 39)
                                    <a class="btn btn-green"
                                        href="{{ route('reinvestRpLetter', $app_head->id) }}">Show</a>
                                @elseif($app_head->applicationType_id == 40)
                                    <a class="btn btn-green"
                                        href="{{ route('landContractRpLetter', $app_head->id) }}">Show</a>
                                @elseif($app_head->applicationType_id == 41)
                                    <a class="btn btn-green"
                                        href="{{ route('amendProductRpLetter', $app_head->id) }}">Show</a>
                                @elseif($app_head->applicationType_id == 42)
                                    <a class="btn btn-green"
                                        href="{{ route('businessSystemRpLetter', $app_head->id) }}">Show</a>
                                @elseif($app_head->applicationType_id == 43)
                                    <a class="btn btn-green"
                                        href="{{ route('shareTransferApprove', $app_head->id) }}">Show</a>
                                @elseif($app_head->applicationType_id == 45)
                                    <a class="btn btn-green"
                                        href="{{ route('amendContractRpLetter', $app_head->id) }}">Show</a>
                                @elseif($app_head->applicationType_id == 46)
                                    <a class="btn btn-green"
                                        href="{{ route('investmentPlanChangeApprove', $app_head->id) }}">Show</a>
                                @elseif($app_head->applicationType_id == 47)
                                    <a class="btn btn-green"
                                        href="{{ route('foreignCurrencyTransferApprove', $app_head->id) }}">Show</a>
                                @endif
                                {{-- Inprocess/reject --}}
                            @else
                                {{-- labour detail --}}
                                @if ($app_head->applicationType_id == 1)
                                    <a class="btn btn-green" href="{{ route('labourShow', $app_head->id) }}">Show</a>
                                @elseif($app_head->applicationType_id == 2)
                                    <a class="btn btn-green"
                                        href="{{ route('labourIncreaseShow', $app_head->id) }}">Show</a>
                                @elseif($app_head->applicationType_id == 3)
                                    <a class="btn btn-green"
                                        href="{{ route('machineForm6Show', $app_head->id) }}">Show</a>
                                @elseif($app_head->applicationType_id == 4)
                                    <a class="btn btn-green"
                                        href="{{ route('machineInvoiceShow', $app_head->id) }}">Show</a>
                                @elseif($app_head->applicationType_id == 5)
                                    <a class="btn btn-green" href="{{ route('rawForm6Show', $app_head->id) }}">Show</a>
                                @elseif($app_head->applicationType_id == 6)
                                    <a class="btn btn-green"
                                        href="{{ route('rawInvoiceShow', $app_head->id) }}">Show</a>
                                @elseif($app_head->applicationType_id == 7)
                                    <a class="btn btn-green"
                                        href="{{ route('investorAmendShow', $app_head->id) }}">Show</a>
                                @elseif($app_head->applicationType_id == 8)
                                    <a class="btn btn-green"
                                        href="{{ route('companyAmendShow', $app_head->id) }}">Show</a>
                                @elseif($app_head->applicationType_id == 9)
                                    <a class="btn btn-green"
                                        href="{{ route('annualRawTaxShow', $app_head->id) }}">Show</a>
                                @elseif($app_head->applicationType_id == 10)
                                    <a class="btn btn-green"
                                        href="{{ route('rawInvoiceTaxShow', $app_head->id) }}">Show</a>
                                @elseif($app_head->applicationType_id == 11)
                                    <a class="btn btn-green"
                                        href="{{ route('initialRawForm6Show', $app_head->id) }}">Show</a>
                                @elseif($app_head->applicationType_id == 12)
                                    <a class="btn btn-green"
                                        href="{{ route('reexportMachineShow', $app_head->id) }}">Show</a>
                                @elseif($app_head->applicationType_id == 13)
                                    <a class="btn btn-green"
                                        href="{{ route('reexportRawShow', $app_head->id) }}">Show</a>
                                @elseif($app_head->applicationType_id == 14)
                                    <a class="btn btn-green"
                                        href="{{ route('parentComAmendShow', $app_head->id) }}">Show</a>
                                @elseif($app_head->applicationType_id == 15)
                                    <a class="btn btn-green"
                                        href="{{ route('returnMachineShow', $app_head->id) }}">Show</a>
                                @elseif($app_head->applicationType_id == 16 || $app_head->applicationType_id == 17)
                                    <a class="btn btn-green" href="{{ route('returnRawShow', $app_head->id) }}">Show</a>
                                @elseif($app_head->applicationType_id == 20 || $app_head->applicationType_id == 52)
                                    <a class="btn btn-green"
                                        href="{{ route('machineAmendShow', $app_head->id) }}">Show</a>
                                @elseif($app_head->applicationType_id == 21)
                                    <a class="btn btn-green" href="{{ route('rawAmendShow', $app_head->id) }}">Show</a>
                                @elseif($app_head->applicationType_id == 22)
                                    <a class="btn btn-green"
                                        href="{{ route('formofInvestShow', $app_head->id) }}">Show</a>
                                @elseif($app_head->applicationType_id == 23)
                                    <a class="btn btn-green"
                                        href="{{ route('drawbackTIShow', $app_head->id) }}">Show</a>
                                @elseif($app_head->applicationType_id == 24)
                                    <a class="btn btn-green"
                                        href="{{ route('invoiceAmendShow', $app_head->id) }}">Show</a>
                                @elseif($app_head->applicationType_id == 25)
                                    <a class="btn btn-green" href="{{ route('repairShow', $app_head->id) }}">Show</a>
                                @elseif($app_head->applicationType_id == 27)
                                    <a class="btn btn-green"
                                        href="{{ route('exportDrawbackTIShow', $app_head->id) }}">Show</a>
                                @elseif($app_head->applicationType_id == 26)
                                    <a class="btn btn-green"
                                        href="{{ route('finishGoodShow', $app_head->id) }}">Show</a>
                                @elseif($app_head->applicationType_id == 28)
                                    <a class="btn btn-green"
                                        href="{{ route('showSaleRatioAmend', $app_head->id) }}">Show</a>
                                @elseif($app_head->applicationType_id == 29)
                                    <a class="btn btn-green"
                                        href="{{ route('increaseInvPeriodShow', $app_head->id) }}">Show</a>
                                @elseif($app_head->applicationType_id == 30)
                                    <a class="btn btn-green"
                                        href="{{ route('changeBusinessShow', $app_head->id) }}">Show</a>
                                @elseif($app_head->applicationType_id == 31)
                                    <a class="btn btn-green"
                                        href="{{ route('changeLocationOfInvShow', $app_head->id) }}">Show</a>
                                @elseif($app_head->applicationType_id == 32)
                                    <a class="btn btn-green"
                                        href="{{ route('constructionExtendShow', $app_head->id) }}">Show</a>
                                @elseif($app_head->applicationType_id == 33)
                                    <a class="btn btn-green"
                                        href="{{ route('commercialDateShow', $app_head->id) }}">Show</a>
                                @elseif($app_head->applicationType_id == 34)
                                    <a class="btn btn-green"
                                        href="{{ route('foreignCapitalExtendShow', $app_head->id) }}">Show</a>
                                @elseif($app_head->applicationType_id == 35)
                                    <a class="btn btn-green"
                                        href="{{ route('investmentCapitalShow', $app_head->id) }}">Show</a>
                                @elseif($app_head->applicationType_id == 36)
                                    <a class="btn btn-green"
                                        href="{{ route('constructionPeriodRenewShow', $app_head->id) }}">Show</a>
                                @elseif($app_head->applicationType_id == 37)
                                    <a class="btn btn-green"
                                        href="{{ route('temporaryStopEnterpriseShow', $app_head->id) }}">Show</a>
                                @elseif($app_head->applicationType_id == 38)
                                    <a class="btn btn-green"
                                        href="{{ route('loanApprovalShow', $app_head->id) }}">Show</a>
                                @elseif($app_head->applicationType_id == 39)
                                    <a class="btn btn-green" href="{{ route('reinvestShow', $app_head->id) }}">Show</a>
                                @elseif($app_head->applicationType_id == 40)
                                    <a class="btn btn-green"
                                        href="{{ route('landContractShow', $app_head->id) }}">Show</a>
                                @elseif($app_head->applicationType_id == 41)
                                    <a class="btn btn-green"
                                        href="{{ route('amendProductShow', $app_head->id) }}">Show</a>
                                @elseif($app_head->applicationType_id == 42)
                                    <a class="btn btn-green"
                                        href="{{ route('changeBusinessSystemShow', $app_head->id) }}">Show</a>
                                @elseif($app_head->applicationType_id == 43)
                                    <a class="btn btn-green"
                                        href="{{ route('shareTransferShow', $app_head->id) }}">Show</a>
                                @elseif($app_head->applicationType_id == 45)
                                    <a class="btn btn-green"
                                        href="{{ route('amendContractShow', $app_head->id) }}">Show</a>
                                @elseif($app_head->applicationType_id == 46)
                                    <a class="btn btn-green"
                                        href="{{ route('investmentPlanChangeShow', $app_head->id) }}">Show</a>
                                @elseif($app_head->applicationType_id == 47)
                                    <a class="btn btn-green"
                                        href="{{ route('foreignCurrencyTransferShow', $app_head->id) }}">Show</a>
                                @endif
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <br>
@endsection
@section('scripts')
    <script>
        $(document).ready(function() {
            $('#home').DataTable({
                "bFilter": false,
            });
        });
    </script>
@endsection
