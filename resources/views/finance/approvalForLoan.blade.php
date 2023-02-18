@extends('layouts.customLayout')


@section('navbar')
    <x-navbar />
@endsection


@section('content')
    <style>
        .tabcontent {
            padding: 16px 22px;
            border: 1px solid;
            border-width: 2px;
            border-color: #eae5e5;
        }

        <blade media|%20screen%20and%20(min-width%3A%20676px)%20%7B%0D>.modal-dialog {
            max-width: 700px;
            /* New width for default modal */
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

    <div class="container ">
        <div class="mb-5">
            <div class="row">
                <div class="col-6">
                    <p class="my-5 "><span class="mm">သို့</span><span class="en">To </span> <strong> <br /><br />
                            &nbsp; &nbsp; &nbsp; &nbsp;<span class="mm "> ဥက္ကဋ္ဌ</span> <span class="en">Chairman
                            </span> <br /> &nbsp; &nbsp; &nbsp; &nbsp;<span class="en"> Myanmar Investment
                                Commission</span><span class="mm ">မြန်မာနိုင်ငံရင်းနှီးမြှုပ်နှံကော်မရှင်</span>
                        </strong></p>
                </div>
                <div class="col-6">
                    <p class="my-5 fw-bold text-end">IC1</p>
                </div>
            </div>
            <p class="mt-4 "><span class="en mr-5">Subject:</span><span class="mm mr-5">အကြောင်းအရာ။</span>
                <span class="en"><b>Apply Approval for loan</b></span>
                <span class="mm"><b>ချေးငွေလျောက်ထားခြင်း / ပြင်ဆင်ခြင်းများအား တင်ပြခြင်း ။ </b></span>
            </p>
            {{-- <p class="mt-3 fst-italic en">We hereby request for a letter of approval by the Myanmar Investment Commission (MIC) to define commercial date.</p>
        <p class="mt-3 fst-italic mm">စီးပွားဖြစ်စတင်ဆောင်ရွက်သည့်နေ့အား သတ်မှတ်ပေးပါရန်နှင့် ဝင်ငွေခွန်ကင်းလွတ်ခွင့်ပြုပါရန် တင်ပြအပ်ပါသည်။</p> --}}
        </div>
        <form action="{{ route('loanApprovalStore') }}" method="post" enctype="multipart/form-data">
            @csrf
            <div class="mb-5 tabcontent">
                <div>


                    {{-- <p class="mt-3 mb-2 fst-italic ">In line with Section 57 of the Myanmar Investment Law and Myanmar Investment Rule 37,
            I hereby submit the following information to the Myanmar Investment Commission (MIC) in order to get approval
            from the Central Bank of Myanmar for a foreign loan:</p> --}}
                </div>
                <div class="">
                    <div class="row ps-3 py-3 bg-light">
                        @php
                            $disable="";
                            $loanOrg="";
                            $loanAmount="";
                            $interest="";
                            $inCashMMK="";
                            $inCashUSD="";
                            $inKindMMK="";
                            $inKindUSD="";
                            $reason="";
                            $origialCapital="";
                            $changeCapital="";
                            $originalLoan="";
                            $changeLoan="";
                            $originalAmount="";
                            $changeAmount="";
                            $currencyId="";
                            $currency_type="";
                            $checkLoanRemove="";
                            $checkInvestAmtChange="";
                            $checked ="";
                            $loanAmendType="";
                            $checked1 ="";
                            $checked0 ="";
                            $loan_type ="";
                            $investChangeCheck1="";
                            $investChangeCheck0="";
                            $loanChange="";
                            $loanRemove="";
                            $loan_organization="";

                        @endphp
                        @if ($status == 0)
                            @php
                                $disable = "disabled";
                                $loanOrg = $loan_approval->LoanOrganization;
                                $loanAmount = $loan_approval->LoanAmount;
                                $interest = $loan_approval->interest;
                                $inCashMMK = $loan_approval->inCashMMK;
                                $inCashUSD = $loan_approval->inCashUSD;
                                $inKindMMK = $loan_approval->inKindMMK;
                                $inKindUSD = $loan_approval->inKindUSD;
                                $reason = $application_head->reason;
                                $origialCapital = $loan_approval->originalCapital;
                                $changeCapital = $loan_approval->changeCapital;
                                $originalLoan = $loan_approval->originalLoan;
                                $changeLoan = $loan_approval->changeLoan;
                                $originalAmount = $loan_approval->originalAmount;
                                $changeAmount = $loan_approval->changeAmount;
                                $currencyId = $loan_approval->currency_id;
                                $checkLoanRemove = $loan_approval->check_loan_remove;
                                $checkInvestAmtChange = $loan_approval->check_invest_amt_change;
                                $loanAmendType = $loan_approval->loanAmendType;


                            @endphp
                            {{-- loanRadio: loanApproval/loanChanges check --}}
                            @if ($loanAmendType == "1")
                                @php
                                    $checked1 = "checked";
                                @endphp
                                @foreach ($loanType as $result)
                                    @if ($result->id == $loan_approval->loanType_id)
                                        @php
                                            $loan_type = $result->name;
                                        @endphp
                                    @endif
                                @endforeach
                            @elseif ($loanAmendType == "0")
                                @php
                                    $checked0 = "checked";
                                @endphp
                            @endif

                            {{--investChange Yes /No check --}}
                            @if ($checkInvestAmtChange == 1)
                                @php
                                    $investChangeCheck1 = "checked";
                                @endphp
                            @elseif ($checkInvestAmtChange == 0)
                                @php
                                    $investChangeCheck0 = "checked";
                                @endphp
                            @endif

                            @if ($currencyId !=null)
                                @foreach ($currency as $result)
                                    @if ($result->id == $currencyId)
                                        @php
                                            $currency_type = $result->type;
                                        @endphp
                                    @endif
                                @endforeach
                            @endif

                            {{-- loan changes? / remove? --}}
                            @if ($checkLoanRemove == 0)
                                @php
                                    $loanChange="checked";
                                @endphp
                            @elseif ($checkLoanRemove == 1)
                                @php
                                    $loanRemove = "checked";
                                @endphp
                            @endif

                            @foreach ($loan as $result)
                                @if ($loan_approval->loan_info_id == $result->id)
                                @php
                                    $loan_organization =$result->LoanOrganization;
                                @endphp
                                @endif
                            @endforeach

                        @endif
                        <input type="hidden" value="{{ $status }}" id="status" disabled>
                        <input type="hidden" value="{{ $loanAmendType }}" id="loanAmendType" disabled>

                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="loanRadio" id="loanApproval" {{ $disable }} {{ $checked1 }}
                                value="1">
                            <label class="form-check-label" for="loanApproval">
                                <span class="mm">ချေးငွေလျှောက်ထားမည်လား</span>
                                <span class="en">Apply for a loan?</span>
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="loanRadio" id="loanChanges" value="0" {{ $disable }} {{ $checked0 }}>
                            <label class="form-check-label" for="loanChanges">
                                <span class="mm">ချေးငွေပြင်ဆင်မည်လား</span>
                                <span class="en">Fix a loan?</span>
                            </label>
                        </div>
                    </div>
                    {{-- <div>{{ $loan_approval }}</div> --}}
                    <div class="container">
                        <div class="loanApproval d-none">
                            <div class="row mt-2">
                                <div class="col-md-6">
                                    <label> <span class="en">Name of lender</span> <span
                                            class="mm">ချေးယူမည့်အဖွဲ့အစည်း</span></label>
                                    <input type="text" class="form-control orgname" name="orgName" {{ $disable }} value="{{ $loanOrg }}" />
                                </div>
                                <div class="col-md-6 ">
                                    <label> <span class="mm">ချေးငွေအမျိုးအစား</span> <span class="en">Loan
                                            Type</span></label>
                                    <select name="loanType" class="form-control lonetype" {{ $disable }}>
                                        <option value="">Select</option>
                                        @if ($status=="0")
                                            <option value="" selected>{{ $loan_type }}</option>
                                        @endif
                                        @foreach ($loanType as $result)
                                            <option value="{{ $result->id }}">{{ $result->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                            </div>
                            <div class="row mt-3">
                                <div class="col-md-6">
                                    <label> <span class="mm">ချေးငွေပမာဏ(In USD)</span> <span class="en">Foreign
                                            loan principal(amount in USD)</span></label>
                                    <input type="number" class="form-control foreignloan" min="0" step="0.01" name="amount" {{ $disable }} value="{{ $loanAmount }}" />
                                </div>
                                <div class="col-md-6">
                                    <label><span class="en">Interest rate per annum </span> <span
                                            class="mm">အတိုးနှုန်း</span></label>
                                    <input type="number" class="form-control interestrate" min="0" step="0.01" name="rate" {{ $disable }} value="{{ $interest }}" />
                                </div>
                            </div>
                        </div>
                        <div class="loanChanges @if ($checked0 != "checked")
                            d-none
                        @endif">
                            <div class="row mt-2">
                                <div class="col-md-12">
                                    <label><span class="mm"> ချေးငွေပြင်ဆင်မည့်အဖွဲ့အစည်းကိုရွေးချယ်ပါ </span><span
                                            class="en">Select Organization for loan changes</span></label>
                                    <select class="form-control changeLoanOrg " name="changeLoanOrg" {{ $disable }}>
                                        <option value="">Select</option>
                                        @if ($status == 0)
                                            <option id="loan_changes" value="loanChanges" selected>{{ $loan_organization }}</option>
                                        @else
                                            @foreach ($loan as $result)
                                                <option value="{{ $result->id }}">{{ $result->LoanOrganization }}</option>
                                            @endforeach
                                        @endif
                                    </select>
                                </div>
                            </div>
                            {{-- <div>{{ $loan }}</div> --}}

                            <div class="changeLoanInfo d-none">
                                <div class="mt-3">
                                    <label for="">
                                        <span class="mm">ရွေးချယ်ထားသောအဖွဲ့အစည်းထံမှချေးငွေယူခြင်းကို</span>
                                        <span class="en">Obtaining a loan from a selected institution</span>
                                    </label>
                                    <input type="radio" id="changeLoan" name="loanChanges" value="0" class="ms-3" {{ $loanChange }} {{ $disable }}
                                        style="width: 15px; height:15px;">
                                    <label for="changeLoan" style="margin-right: 20px;"><span class="en"> Changes
                                            ?</span><span class="mm">ပြင်ဆင်မည်လား?</span></label>
                                    <input type="radio" id="removeLoan" name="loanChanges" value="1" {{ $loanRemove }} {{ $disable }}
                                        style="width: 15px; height:15px;">
                                    <label for="removeLoan" style="margin-right: 20px;"><span class="en"> Remove
                                            ?</span><span class="mm">ပယ်ဖျက်မည်လား?</span></label>
                                </div>
                                <div class="changeLoan @if ($checkLoanRemove !=0)
                                    d-none
                                @endif">
                                    <div class="row mt-3">

                                        <div class="col-md-12">
                                            <label> <span class="mm">ချေးယူမည့်အဖွဲ့အစည်း</span><span class="en">Name of Lender</span></label>
                                            <input type="text" class="form-control changeOrg" name="changeOrg" value="{{ $loanOrg }}" {{ $disable }} />
                                        </div>
                                    </div>
                                    <div class="row mt-3">
                                        <div class="col-md-6">
                                            <label> <span class="mm">ချေးငွေပမာဏ(In USD)</span> <span
                                                    class="en">Foreign loan principal(amount in USD)</span></label>
                                            <input type="number" class="form-control" step="any" id="changeAmount" value="{{ $loanAmount }}" {{ $disable }}
                                                name="changeAmount" />
                                        </div>
                                        <div class="col-md-6">
                                            <label><span class="en">Interest rate per annum </span> <span
                                                    class="mm">အတိုးနှုန်း</span></label>
                                            <input type="number" class="form-control" step="any"id="changeRate" value="{{ $interest }}" {{ $disable }}
                                                name="changeRate" />
                                        </div>
                                    </div>
                                    <input type="text" name="loanType_id" id="loanType_id" hidden>
                                </div>
                                <div class="row removeLoan d-none mt-3">
                                    <div class="col-md-12 text-center bg-light">
                                        <label class="text-danger">
                                            <span class="en">I will cancel the loan from </span>
                                            <span class="changeOrg"></span>
                                            <span class="mm"> ထံမှချေးငွေယူချင်းကိုပယ်ဖျက်ပါမည် ။</span>
                                        </label>
                                    </div>
                                </div>

                            </div>
                        </div>

                        <div class="row mt-2">
                            <label for=""><b> <span class="en"> Current Invested Amount</span> <span
                                        class="mm">ယခုရင်းနှီးမြှုပ်နှံထားသည့်ပမာဏ</span></b></label>
                            <div class="col-md-6 mt-2">
                                <label><span class="en"> In Cash (MMK)</span><span class="mm">ငွေသားထည့်ဝင်မှုပမာဏ(MMK)</span> </label>
                                <input class="form-control mt-2" type="number" min="0" name="inCashMMK" step="0.01" {{ $disable }} value="{{ $inCashMMK }}"
                                    required />
                            </div>
                            <div class="col-md-6 mt-2">
                                <label><span class="en"> In Cash (USD)</span><span class="mm">ငွေသားထည့်ဝင်မှုပမာဏ(USD)</span> </label>
                                <input class="form-control mt-2" type="number" min="0" name="inCashUSD" step="0.01" {{ $disable }} value="{{ $inCashUSD }}"
                                    required />
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mt-2">
                                <label> <span class="en"> In Kind(MMK)</span><span
                                        class="mm">ငွေသားမဟုတ်သည့်အခြားထည့်ဝင်မှုပမာဏ(MMK)</span></label>
                                <input class="form-control mt-2" type="number" min="0" name="inKindMMK" step="0.01" {{ $disable }} value="{{ $inKindMMK }}"
                                    required />
                            </div>
                            <div class="col-md-6 mt-2">
                                <label> <span class="en"> In Kind(USD)</span><span
                                        class="mm">ငွေသားမဟုတ်သည့်အခြားထည့်ဝင်မှုပမာဏ(USD)</span></label>
                                <input class="form-control mt-2" type="number" min="0" name="inKindUSD" step="0.01" {{ $disable }} value="{{ $inKindUSD }}"
                                    required />
                            </div>
                        </div>
                        <div class="row mt-2">
                            <div class="col-md-12">
                                <label> <span class="en">Reason</span><span
                                        class="mm">အကြောင်းအရာ</span></label>
                                <textarea name="amendReason" cols="30" rows="3" class="form-control" {{ $disable }}>{{ $reason }}</textarea>
                            </div>
                        </div>
                        <div class="row mt-4">
                            <div class="col-md-12">
                                <div class="d-flex">
                                    <p><b> <span class="en">Will the loan change the total investment amount or other
                                                particulars of the investment
                                                approved by MIC?</span> <span class="mm">ချေးငွေပြောင်းလဲခြင်းကြောင့်
                                                မြန်မာနိုင်ငံရင်းနှီးမြှုပ်နှံကော်မရှင်မှသတ်မှတ်ပေးထားသော
                                                မတည်ငွေရင်းပမာဏပြောင်းလဲပါသလား? </b></span></p>
                                    <div class="form-check ms-2">
                                        <input class="form-check-input" type="radio" name="investChanges"
                                            id="investChange" value="1" {{ $investChangeCheck1 }} {{ $disable }}>
                                        <label class="form-check-label" for="flexRadioDefault1">
                                            Yes
                                        </label>
                                    </div>
                                    <div class="form-check ms-2">
                                        <input class="form-check-input" type="radio" name="investChanges"
                                            id="investChangeNo" value="0" {{ $investChangeCheck0 }} {{ $disable }}>
                                        <label class="form-check-label" for="flexRadioDefault2">
                                            No
                                        </label>
                                    </div>
                                </div>
                                <input type="hidden" value="{{ $checkInvestAmtChange }}" id="check_inv_imt_change" disabled>

                                <div class="investTable @if ($checkInvestAmtChange !=1)
                                d-none
                                @endif">
                                    <label for=""><b>
                                            {{-- <span class="en"> Current Invested Amount</span> --}}
                                            <span class="">ချေးငွေပြောင်းလဲခြင်းကြောင့်
                                                ရင်းနှီးမြှုပ်နှံထည့်ဝင်မှုပုံစံပြင်ဆင်ခြင်း</span>
                                        </b></label>
                                    <table class="table table-bordered text-center mt-2">
                                        <thead>
                                            <tr>
                                                <th></th>
                                                <th>မူလ</th>
                                                <th>ပြင်ဆင်ချက်</th>
                                                <th>ငွေကြေးပုံစံ</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>မူလမတည်ငွေ</td>
                                                <td><input type="number" name="originalCapital" id="" min="0" {{ $disable }} value="{{ $origialCapital }}"
                                                        class="form-control originalInvestAmt" step="0.01"></td>
                                                <td><input type="number" name="changeCapital" id="" min="0" {{ $disable }} value="{{ $changeCapital }}"
                                                        class="form-control changeInvestAmt" step="0.01"></td>
                                                <td>
                                                    <select name="currency" id="" class="form-control currency" {{ $disable }}>
                                                        <option value="">Select</option>
                                                        @if ($status == 0)
                                                            <option selected>{{ $currency_type }}</option>
                                                        @endif
                                                        @foreach ($currency as $result)
                                                            <option value="{{ $result->id }}">{{ $result->type }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>ချေးငွေ</td>
                                                <td><input type="number" name="originalLoan" id="" min="0" {{ $disable }} value="{{ $originalLoan }}"
                                                        class="form-control originalInvestAmt" step="0.01"></td>
                                                <td><input type="number" name="changeLoan" id="" min="0" {{ $disable }} value="{{ $changeLoan }}"
                                                        class="form-control changeInvestAmt" step="0.01"></td>
                                                <td>
                                                    <select name="" id="" class="form-control currency1"
                                                        disabled>
                                                        <option value="">Select</option>
                                                        @if ($status == 0)
                                                            <option selected>{{ $currency_type }}</option>
                                                        @endif
                                                        @foreach ($currency as $result)
                                                            <option value="{{ $result->id }}">{{ $result->type }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>စုစုပေါင်း</td>
                                                <td><input type="number" name="originalAmount" id="originalAmt" {{ $disable }} value="{{ $originalAmount }}"
                                                        class="form-control" step="any" readonly></td>
                                                <td><input type="number" name="changeTotalInvestAmt" {{ $disable }} value="{{ $changeAmount }}"
                                                        id="changeTotalInvestAmt" class="form-control" step="any"
                                                        readonly></td>
                                                <td>
                                                    <select name="" id="" class="form-control currency1"
                                                        disabled>
                                                        <option value="">Select</option>
                                                        @if ($status == 0)
                                                            <option selected>{{ $currency_type }}</option>
                                                        @endif
                                                        @foreach ($currency as $result)
                                                            <option value="{{ $result->id }}">{{ $result->type }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </td>

                                            </tr>
                                        </tbody>
                                    </table>
                                    @if ($status !=0)
                                    <p><span style="color:red;" class="en"> Note:&nbsp;&nbsp;&nbsp;&nbsp;If yes,
                                            pleasenotify or request approval from MIC to change particulars related to the
                                            investment. You can do this in the Investment Amendment section of the Investor
                                            Portal <a href="{{ route('investmentCapital') }}"
                                                target="_blank">here</a>.</span>
                                        <span style="color:red;" class="mm">
                                            မှတ်ချက်-&nbsp;&nbsp;&nbsp;&nbsp;မတည်ငွေရင်းပမာဏပြောင်းလဲမှုရှိပါက
                                            မတည်ငွေရင်းပမာဏပြောင်းလဲခြင်းကို ထပ်မံလျှောက်ထားရန်လိုအပ်ပါသည်။ ဒီ <a
                                                href="{{ route('investmentCapital') }}" target="_blank">Link</a>
                                            ကိုနှိပ်၍မတည်ငွေရင်းပမာဏပြောင်းလဲခြင်းကိုလုပ်ဆောင်နိုင်သည်။ </span>
                                    </p>
                                    @endif
                                </div>

                            </div>
                        </div>
                        <div class="row mt-2">
                            <p style="font-size:15px;"><b>Attachments</b></p>
                            <div class="col-md-6">
                                <label for=""><span class="en">Cover Letter (describe the specific
                                        reasons)</span> <span class="mm">ကုမ္ပဏီ၏ တင်ပြစာ (ခိုင်လုံသည့်
                                        အကြောင်းအရင်းဖော်ပြချက်)</span> </label>
                                <input type="file" class="form-control mt-2" name="coverLetter" {{ $disable }}
                                    accept="application/pdf" required />
                            </div>

                            <div class="col-md-6">
                                <label for=""> <span class="en">Board of Directors' resolution
                                        (Original)</span> <span class="mm">ဒါရိုက်တာအဖွဲ့အစည်းအဝေးဆုံးဖြတ်ချက်</span>
                                </label>
                                <input type="file" class="form-control mt-2" name="bod"required {{ $disable }}
                                    accept="application/pdf" />
                            </div>

                            <div class="col-md-6 mt-2">
                                <label for=""> <span class="en">Loan agreement </span> <span
                                        class="mm">ချေးငွေသဘောတူညီချက်စာချုပ်မူကြမ်း</span></label>
                                <input type="file" class="form-control mt-2" name="loanAgreement" {{ $disable }}
                                    accept="application/pdf" required />
                                <small style="color:red;"><span class="en">(attached with the repayment
                                        schedule)</span><span
                                        class="mm">(ပြန်လည်ပေးဆပ်မည့်အစီအစဉ်နှင့်ငွေပမာဏကိုပူးတွဲတင်ပြရန်)</span></small>
                            </div>
                            <div class="col-md-6 mt-2">
                                <label for=""> <span class="en">Central Bank Of Myanmar Acceptance </span>
                                    <span class="mm">ဗဟိုဘဏ်ခွင့်ပြုချက်</span></label>
                                <input type="file" class="form-control mt-2" name="centralBankAtt" {{ $disable }}
                                    accept="application/pdf" />
                                <small style="color:red;"><span class="en">(Acceptance Attach of Central Bank of
                                        Myanmar)</span><span
                                        class="mm">(ခွင့်ပြုချက်ရယူပြီးပါကပူးတွဲတင်ပြရန်)</span></small>
                            </div>
                            <div class="col-md-6 mt-2">
                                <label for=""><span class="en">Investment plan to be attached (Revised)</span>
                                    <span class="mm">ရင်းနှီးမြှုပ်နံမှုပုံစံ(ပြင်ဆင်ချက်)</span> </label>
                                <input type="file" class="form-control mt-2" name="investPlan" {{ $disable }}
                                    accept="application/pdf" />
                            </div>
                        </div>
                        <div class="mt-3 d-flex justify-content-center">
                            <label> <b> Any Additional Attachments ? </b></label>
                            <div class="ms-3">
                                <input name="add-more-attach" onclick="return showHideMoreAttach(true)" type="radio" {{ $disable }}>
                                <label for="">Yes</label>
                            </div>
                            <div class="ms-3">
                                <input name="add-more-attach" onclick="return showHideMoreAttach(false)" {{ $disable }}
                                    id="more-attach-no" type="radio" checked>
                                <label for="">No</label>
                            </div>
                        </div>
                        <div id="more-attach" class="mt-3 d-none">
                            <p class="fs-5">Additional Attachments</p>
                            <div id="more-attach-append-area">
                                <div class="d-flex px-1 mt-2">
                                    <input class="form-control" type="file" name="addAttach[]" {{ $disable }}>
                                    <input placeholder="description" class="form-control ms-2" type="text" {{ $disable }}
                                        name="descAttach[]">
                                </div>
                            </div>

                            @if ($status!=0)
                            <div class="d-flex justify-content-center mt-3" id="add-more-attachs-btn">
                                <button type="button" onclick="addMoreAttachment()"
                                    class="btn btn-outline-green btn-sm">+ Add More</button>
                            </div>
                            @endif
                        </div>
                    </div>
                    @if ($status !=0)
                    <div class=" d-flex justify-content-end mt-3">
                        <button class="btn btn-green me-2">Submit</button>
                        <a href="{{ route('applyForms') }}" class="btn btn-outline-danger">Cancel</a>
                    </div>
                    @endif
                </div>
            </div>
        </form>
        <br>
    </div>
@endsection
@section('scripts')
    <script>
        $(".originalInvestAmt").on("input", function() {
            var sum = 0;
            $('.originalInvestAmt').each(function() {
                sum += Number($(this).val());
            });
            $("#originalAmt").val(sum);
        });
        $(".changeInvestAmt").on("input", function() {
            var sum = 0;
            $('.changeInvestAmt').each(function() {
                sum += Number($(this).val());
            });
            $("#changeTotalInvestAmt").val(sum);
        });
        $("input[name='loanRadio']").click(function() {
            if ($("#loanApproval").is(":checked")) {
                $('.loanApproval').removeClass('d-none');
                $('.loanChanges').find("select").val("");
                $('.orgname').attr('required', true);
                $('.lonetype').attr('required', true);
                $('.foreignloan').attr('required', true);
                $('.interestrate').attr('required', true);
                $('.loanChanges,.changeLoanInfo').addClass('d-none');
                $('.changeLoanOrg').removeAttr('required');
            } else {
                $('.orgname').removeAttr('required');
                $('.lonetype').removeAttr('required');
                $('.foreignloan').removeAttr('required');
                $('.interestrate').removeAttr('required');
                $('.loanApproval').find("select").val("");
                $('.loanApproval').find("input").val("");
                $('.changeLoanOrg ').attr('required', true);
                $('.loanApproval').addClass('d-none');
                $('.loanChanges').removeClass('d-none');
            }
        });

        if($('#loanAmendType').val()=="1" || $('#status').val() == "1"){
            $("#loanApproval").click();
        }

        if($('#loan_changes').val()=="loanChanges"){
            $(".changeLoanInfo").removeClass('d-none');
        }

        $("input[name='investChanges']").click(function() {
            if ($("#investChange").is(":checked")) {
                $('.investTable').removeClass('d-none');
                $(".investTable").find("input").attr("required", 'true');
                $(".investTable").find("select").attr("required", 'true');
            } else {
                $('.investTable').find("select").val("");
                $('.investTable').find("input").val("");
                $(".investTable").find("input").removeAttr("required");
                $(".investTable").find("select").removeAttr("required");
                $('.investTable').addClass('d-none');
            }
        });
        if($('#check_inv_imt_change').val()=="0" || $('#status').val() == "1"){
            $("#investChangeNo").click();
        }



        $("input[name='loanChanges']").click(function() {
            if ($("#changeLoan").is(":checked")) {
                $('.changeLoan').removeClass('d-none');
                $('.removeLoan').addClass('d-none');
                $('.changeOrg, #changeAmount, #changeRate').prop('required',true);
            } else {
                $('.changeOrg, #changeAmount, #changeRate').prop('required',false);
                $('.changeLoanOrg ').attr('required', true);
                $('.changeLoan').addClass('d-none');
                $('.removeLoan').removeClass('d-none');
            }
        });

        $('.currency').change(function(e) {
            e.preventDefault();
            var select = $(this).val();
            console.log(select);
            if (select == '1') {
                $(".currency1").val("1").change();
            } else if (select == "2") {
                $(".currency1").val("2").change();
            } else {
                $(".currency1").val("").change();
            }
        });
    </script>
    <script>
        var getLoan = "{{ route('getLoan') }}";
        $(document).ready(function() {
            $('.changeLoanOrg').change(function(e) {
                e.preventDefault();
                if ($(this).val() != '') {
                    var loan_id = $(this).val();
                    $.ajax({
                        type: "get",
                        url: getLoan,
                        data: {
                            loan_id: loan_id
                        },
                        dataType: "json",
                        success: function(response) {
                            $('.changeLoanInfo').removeClass('d-none');
                            $('.changeOrg').val(response.loanInfo.LoanOrganization);
                            $('.changeOrg').html(response.loanInfo.LoanOrganization);
                            $('#changeAmount').val(response.loanInfo.LoanAmount);
                            $('#changeRate').val(response.loanInfo.interest);
                            $('#loanType_id').val(response.loanInfo.LoanType);
                        }
                    })
                } else {
                    $('.changeLoanInfo').addClass('d-none');
                }
            });
        });
    </script>
    <script>
        var i = 2;
        const moreAttach = document.getElementById("more-attach");
        const moreAttachAppendArea = document.getElementById("more-attach-append-area");

        function showHideMoreAttach(show) {
            if (show) {
                moreAttach.classList.remove("d-none");
                moreAttach.scrollIntoView();
            } else {
                moreAttach.classList.add("d-none");
            }
        }

        function addMoreAttachment() {
            moreAttachAppendArea.insertAdjacentHTML("beforeend", `
        <div id='more-attach-div-${i}' class="d-flex px-1 mt-2">
            <input class="form-control" type="file" name='addAttach[]'  required >
            <input placeholder="description" class="form-control ms-2" type="text" name='descAttach[]' required>
            <button onclick='deleteAttach(${i})' class='ms-2 btn btn-outline-danger btn-sm'><i class="fas fa-trash"></i></button>
        </div>`);
            i++;
        }

        function deleteAttach(id) {
            const input = document.getElementById(`more-attach-div-${id}`);
            moreAttachAppendArea.removeChild(input);
        }
    </script>
@endsection
