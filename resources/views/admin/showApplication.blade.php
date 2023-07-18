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
    {{-- <h1 class="mb-4"> {{$id == 8 ? 'Payment': ''}}</h1> --}}


    <div class="mb-5">

        <table class="table w-100 table-bordered text-center" id="admin">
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
                    @foreach ($app_head_assign as $app_assign)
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
                    @endforeach
                @else
                    @foreach ($application_heads as $app_head)
                        <tr>
                            <th scope="row">{{ $i++ }}</th>
                            <td>{{ $app_head->ReferenceID }}</td>
                            <td>{{ $app_head->CompanyName }}</td>
                            <td>{{ \Carbon\Carbon::parse($app_head->FirstApplyDate)->format('d-m-Y') }}</td>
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
        </table>
    </div>
@endsection

@section('scriptsAdmin')
    <script>
        $(document).ready(function() {
            $('#admin').DataTable();
        });
    </script>
@endsection
