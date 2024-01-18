@extends('layouts.customLayout')


@section('navbar')
    <x-navbar />
@endsection


@section('content')
    <!-- ---------------------------------------------------------------------------------------------------------------------------- -->
    <style>
        .tabcontent {
            padding: 6px 12px;
            border: 1px solid #ccc;
            width: 90%;
            margin: auto;
        }
    </style>

    <div id="NoteSheet" class="tabcontent mb-5">
        <div class="container mt-3">
            <div class="row">
                <div class="col-md-10">

                </div>

                <div class="col-md-2">
                    <p class="mm">
                        ရက်စွဲ : <span id="date1"></span>
                    </p>
                    <p class="en">Date : <span id="date2"></span></p>
                </div>

                <input type="text" hidden id="date_sourceID" value="{{ \Carbon\Carbon::parse(now())->format('d-m-Y') }}" />
                <script>
                    $(document).ready(function() {
                        var dd = document.getElementById("date_sourceID").value;
                        document.getElementById("date1").innerHTML = uniConvert(dd);
                        document.getElementById("date2").innerHTML = dd;
                    });
                </script>
            </div>

            <div class="row mt-3">
                <div class="col-md-2">
                    <p><span class="mm">အကြောင်းအရာ ။</span> <span class="en">Subject :</span></p>
                </div>
                <div class="col-md-10">
                    <span style="line-height:200%;">
                        <strong>
                            <span class="mm">{{ $application_head->profile->CompanyName }} ၏ {{ $application_head->subject }}</span>
                            <span class="en">{{ $application_head->profile->CompanyName }}'s foreign loan modification submission</span>
                        </strong>
                    </span>
                </div>
            </div>
            <div class="row">
                @if ($loanApproval->check_invest_amt_change == 1)
                    <div class="col-md-12">
                        <span style="line-height:200%;" class="text-danger mm">
                            *ချေးငွေပြောင်းလဲခြင်းကြောင့်မတည်ငွေရင်းပမာဏပြောင်းလဲလိုပါသည်။
                        </span>
                        <span class="en">*I would like to change the capital amount due to loan change.</span>
                    </div>
                @endif
            </div>
            <br>

            {{-- @if ($loanApprovalHistory->count() != 0)
                <div class="row">
                    <div class="col-md-12">
                        <label>ယခင်ယူခဲ့သည့်ချေးငွေအချက်အလက်</label>
                    </div>
                </div>
            @endif --}}
            @if ($loanInfo)
                <div class="row">
                    <div class="col-md-12">
                        <label>
                            <span class="mm">ယခင်ယူခဲ့သည့်ချေးငွေအချက်အလက်</span>
                            <span class="en">Previous loan information</span>
                        </label>
                    </div>
                </div>
            @endif

            <div class="row mt-3 ">
                {{-- @if ($loanApprovalHistory->count() != 0) --}}
                @if ($loanInfo)
                    <div class="col-md-12 mx-2">
                        <table class="table table-bordered table-responsive text-center">
                            <thead>
                                <tr>
                                    <th>
                                        <span class="mm">အဖွဲ့အစည်းအမည်</span> <span class="en">Name of
                                            Lender</span>
                                    </th>
                                    <th>
                                        <span class="mm">ချေးငွေအမျိုးအစား</span><span class="en">Loan Type</span>
                                    </th>
                                    <th>
                                        <span class="mm">ချေးငွေပမာဏ(USD)</span> <span class="en">Loan
                                            Amount(USD)</span>
                                    </th>
                                    <th>
                                        <span class="mm">အတိုးနှုန်း</span> <span class="en">Interest Rate per
                                            annum</span>
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                {{-- @foreach ($loanApprovalHistory as $result)
                                    <tr>
                                        <td>{{ $result->LoanOrganization }}</td>
                                        @foreach ($loanType as $type)
                                            @if ($result->loanType_id == $type->id)
                                                <td>{{ $type->name }}</td>
                                            @endif
                                        @endforeach
                                        <td>{{ $result->LoanAmount }}</td>
                                        <td>{{ $result->interest }}</td>
                                    </tr>
                                @endforeach --}}
                                <tr>
                                    <td>{{ $loanInfo->LoanOrganization }}</td>
                                        @foreach ($loanType as $type)
                                            @if($loanInfo->LoanType == $type->id)
                                                <td>{{ $type->name }}</td>
                                            @endif
                                        @endforeach
                                    <td>{{ $loanInfo->LoanAmount }}</td>
                                    <td>{{ $loanInfo->interest }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                @endif
                @if ($loanApproval->check_loan_remove != 1)
                    <div class="col-md-12">
                        <label>
                            <span class="mm">ယခုတင်ပြချက်</span>
                            <span class="en">Now presentation</span>
                        </label>
                    </div>
                @endif

                <div class="col-md-12  my-3">
                    @if ($loanApproval->check_loan_remove != 1)
                        <table class="table table-bordered table-responsive text-center">
                            <thead>
                                <tr>
                                    <th>
                                        <span class="mm">အဖွဲ့အစည်းအမည်</span> <span class="en">Name of
                                            Lender</span>
                                    </th>
                                    <th>
                                        <span class="mm">ချေးငွေအမျိုးအစား</span><span class="en">Loan Type</span>
                                    </th>
                                    <th>
                                        <span class="mm">ချေးငွေပမာဏ(USD)</span> <span class="en">Loan
                                            Amount(USD)</span>
                                    </th>
                                    <th>
                                        <span class="mm">အတိုးနှုန်း</span> <span class="en">Interest Rate per
                                            annum</span>
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>{{ $loanApproval->LoanOrganization }}</td>
                                    @foreach ($loanType as $type)
                                        @if ($loanApproval->loanType_id == $type->id)
                                            <td>{{ $type->name }}</td>
                                        @endif
                                    @endforeach
                                    <td>{{ $loanApproval->LoanAmount }}</td>
                                    <td>{{ $loanApproval->interest }}</td>
                                </tr>
                            </tbody>
                        </table>
                    @else
                        <label class="text-danger">
                            <strong class="mm">ယခုပြင်ဆင်ချက်တွင် {{ $loanApproval->LoanOrganization }}ထံမှချေးငွေယူချင်းကိုပယ်ဖျက်လိုပါသည်။</strong>
                            <strong class="en">In this amendment, we want to cancel the loan from {{ $loanApproval->LoanOrganization }}.</strong>
                            </label>
                    @endif
                </div>
                @if ($loanApproval->check_invest_amt_change == 1)
                    <label for=""><b>
                            {{-- <span class="en"> Current Invested Amount</span> --}}
                            <span class="en">Modification of investment contribution model due to loan change</span>
                            <span class="mm">ချေးငွေပြောင်းလဲခြင်းကြောင့်
                                ရင်းနှီးမြှုပ်နှံထည့်ဝင်မှုပုံစံပြင်ဆင်ခြင်း</span>
                        </b></label>
                    <div class="col-md-12 mt-3">
                        <table class="table table-bordered text-center">
                            <thead>
                                <tr>
                                    <th></th>
                                    <th><span class="mm">မူလ</span><span class="en">Origin</span>
                                        </th>
                                    <th><span class="mm">ပြင်ဆင်ချက်</span><span class="en">Amendment</span></th>
                                    <th><span class="mm">ငွေကြေးပုံစံ</span><span class="en">Currency</span></th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>

                                    <td>
                                        <span class="mm">မူလမတည်ငွေ</span>
                                        <span class="en">Initial capital</span>
                                    </td>
                                    <td>{{ $loanApproval->originalCapital }}</td>
                                    <td>{{ $loanApproval->changeCapital }}</td>
                                    <td>
                                        <select name="currency" id="" class="form-control currency" disabled>
                                            <option value="">Select</option>
                                            @foreach ($currency as $result)
                                                <option value="{{ $result->id }}"
                                                    {{ $result->id == $loanApproval->currency_id ? 'selected' : '' }}>
                                                    {{ $result->type }}</option>
                                            @endforeach
                                        </select>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <span class="mm">ချေးငွေ</span>
                                        <span class="en">Loan</span>
                                    </td>
                                    <td>{{ $loanApproval->originalLoan }}</td>
                                    <td>{{ $loanApproval->changeLoan }}</td>
                                    <td>
                                        <select name="" id="" class="form-control currency1" disabled>
                                            <option value="">Select</option>
                                            @foreach ($currency as $result)
                                                <option value="{{ $result->id }}"
                                                    {{ $result->id == $loanApproval->currency_id ? 'selected' : '' }}>
                                                    {{ $result->type }}</option>
                                            @endforeach
                                        </select>
                                    </td>
                                </tr>
                                <tr>
                                    <td><b>
                                            <span class="mm">စုစုပေါင်း</span>
                                            <span class="en">Total</span>
                                        </b>
                                    </td>
                                    <td><b> {{ $loanApproval->originalAmount }}</b></td>
                                    <td> <b>{{ $loanApproval->changeAmount }}</b></td>
                                    <td>
                                        <select name="" id="" class="form-control currency1" disabled>
                                            <option value="">Select</option>
                                            @foreach ($currency as $result)
                                                <option value="{{ $result->id }}"
                                                    {{ $result->id == $loanApproval->currency_id ? 'selected' : '' }}>
                                                    {{ $result->type }}</option>
                                            @endforeach
                                        </select>
                                    </td>

                                </tr>
                            </tbody>
                        </table>
                    </div>
                @endif
                <div class="col-md-6 my-2">
                    <span class="mm ">ငွေသားထည်ဝင်မှုပမာဏ(MMK)-{{ $loanApproval->inCashMMK }}</span><span
                        class="en">Current In Cash(MMK) -{{ $loanApproval->inCashMMK }}</span>
                </div>
                <div class="col-md-6 my-2">
                    <span class="mm ">ငွေသားမဟုတ်သည့်အခြားထည့်ဝင်မှပမာဏ(MMK) -
                        {{ $loanApproval->inKindMMK }}</span><span class="en">Current In Kind(MMK) -
                        {{ $loanApproval->inKindMMK }}</span>
                </div>
                <div class="col-md-6 my-2">
                    <span class="mm ">ငွေသားထည်ဝင်မှုပမာဏ(USD)-{{ $loanApproval->inCashUSD }}</span><span
                        class="en">Current In Cash(USD) -{{ $loanApproval->inCashUSD }}</span>
                </div>
                <div class="col-md-6 my-2">
                    <span class="mm ">ငွေသားမဟုတ်သည့်အခြားထည့်ဝင်မှပမာဏ(USD) -
                        {{ $loanApproval->inKindUSD }}</span><span class="en">Current In Kind(USD) -
                        {{ $loanApproval->inKindUSD }}</span>
                </div>
                <div class="mx-2 mt-4">
                    <h4 class="mb-4">
                        <span class="mm">ဖိုင်တွဲများ</span>
                        <span class="en">Attachments</span>
                    </h4>
                    @foreach ($attaches as $attach)
                        <div class="row">
                            <div class="col">
                                <p class="en">{{ $attach->attach_description->name }}</p>
                                <p class="mm">{{ $attach->attach_description->nameMM }}</p>
                            </div>
                            <div class="col">
                                <a href="{{ route('file', $attach->path) }}" class="btn btn-outline-green">View</a>
                            </div>
                        </div>
                        <hr class="text-center" style="max-width: 95%;">
                    @endforeach
                    @foreach ($addAttaches as $attach)
                        <div class="row">
                            <div class="col">
                                <p>{{ $attach->description }}</p>
                            </div>
                            <div class="col">
                                <a href="{{ route('file', $attach->path) }}" class="btn btn-outline-green">View</a>
                            </div>
                        </div>
                        <hr class="text-center" style="max-width: 95%;">
                    @endforeach
                </div>
                <div class="col-md-6" style="align">
                    @if ($application_head->status_id == 11)
                        <a href="{{ route('amendment.payment', $application_head->id) }}"class="btn btn-success">Make A
                            Payment</a>
                    @endif
                </div>
            </div>
            <div class=" d-flex justify-content-start mt-3">
                <a href="{{ URL::previous() }}" class="btn btn-outline-dark">Back</a>
            </div>
        </div>
    </div>


    <!-- ------------------------------------------------------------------------------------------------------------------------------ -->
@endsection

@section('scripts')
@endsection
