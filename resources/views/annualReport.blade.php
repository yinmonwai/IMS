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
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        /* Zebra striping */
        tr:nth-of-type(odd) {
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

        .col-input {
            display: flex;
        }
    </style>
    <span class="eng"></span><span class="mm"></span>
    <div class="container ">




        <form action="{{ route('submitAnnualReport') }}" method="post" enctype="multipart/form-data">
            @csrf
            <div class="mb-5 tabcontent">
                <h4>Annual Performance Report&nbsp;<span id="testHead"></span></h4>
                <hr>
                <!-- <div> Test Start-->
                <div class="row">
                    <div class="col-md-6">
                        <label for="" id="annuallabel"><span class="eng">Name of Investor</span><span
                                class="mm">ရင်းနှီးမြုပ်နှံသူအမည်</span></label>
                        <input type="text" class="form-control mt-1" name="investorName"
                            value="{{ $annualReport->InvestorName ? $annualReport->InvestorName : $profile->InvestorName }}">
                    </div>
                    <div class="col-md-6">
                        <label for=""><span class="eng">MIC Permit No</span><span
                                class="mm">မြန်မာနိုင်ငံရင်းနှီးမြှုပ်နှံကော်မရှင်(MIC)ခွင့်ပြုမိန့်အမှတ်</span></label>
                        <input type="text" class="form-control mt-1" value="{{ $profile->PermitNo }}" readonly>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <label for="" id="annuallabel"><span class="eng">From Date</span><span
                                class="mm">စရက်</span></label>
                        <input type="date" class="form-control mt-1" name="fromDate" onchange="annualReportDate()"
                            id="fromdate" value="{{ $annualReport->FromDate }}">
                    </div>
                    <div class="col-md-6">
                        <label for=""><span class="eng">To Date</span><span class="mm">ဆုံးရက်</span></label>
                        <input type="date" class="form-control mt-1" name="toDate" onchange="annualReportDate()"
                            id="todate" value="{{ $annualReport->ToDate }}">
                    </div>
                </div>
                <hr>
                <div class="my-3">

                    <p style="margin: 0px; padding-top:2px;"><span class="eng">Business Category</span><span
                            class="mm">လုပ်ငန်းအမျိုးအစား</span></p>

                    <select id="TypeOfBusinessChange" class="form-control mt-1" style="font-weight:bold;"
                        onchange="ShowHideForm()" name="typeOfBusiness">
                        <option value=""><span class="mm">Choose</span></option>
                        @foreach ($typeOfBusiness as $val)
                            <option value="{{ $val->id }}"
                                {{ $annualReport->businessType_id == $val->id ? 'selected' : '' }}><span
                                    class="mm">{{ $val->nameMM }}</span></option>
                        @endforeach
                    </select>

                </div>
                <div id="AllForm" class="d-none"><!-- All Form -->
                    <!---- Form 1 Start--------------------------------------------------------------------------------------- -->
                    <div class="tabcontent mt-3">
                        <div class="row">

                            <div class="col-md-4">

                            </div>
                            <div class="col-md-4">
                                <label for=""><span class="eng">As per initial proposal</span><span
                                        class="mm">မူလအဆိုပြုချက်အရ</span></label>
                            </div>
                            <div class="col-md-4">
                                <label for=""><span class="eng">As per performance</span><span
                                        class="mm">လုပ်ငန်းအကောင်ထည်ဖော်မှုအ‌ခြေအနေ</span></label>
                            </div>
                        </div>

                        <!-- -----------1------- -->
                        <div class="row">
                            <div class="col-md-4 mt-1" style="text-align: center;">
                                <label for=""><span class="eng">Name of Enterprise</span><span
                                        class="mm">လုပ်ငန်းအဖွဲ့အစည်းအမည်</span></label>
                            </div>
                            <div class="col-md-4 mt-1">
                                <input type="text" class="form-control" name="proposalBusinessName"
                                    value="{{ $annualReport->P_NameofEnterprise }}">
                            </div>
                            <div class="col-md-4 mt-1">
                                <input type="text" class="form-control" name="businessName"
                                    value="{{ $annualReport->NameofEnterprise }}">
                            </div>
                        </div>
                        <!-- ---------2--------- -->
                        <div class="row">
                            <div class="col-md-4 mt-1" style="text-align: center;">
                                <label for=""><span class="eng">Permit/Endorsement No</span><span
                                        class="mm">ခွင့်ပြုမိန့်အမှတ်</span></label>
                            </div>
                            <div class="col-md-4 mt-1">
                                <input type="text" class="form-control" name="permitNoProposal"
                                    value="{{ $profile->PermitNo }}" readonly>
                            </div>
                            <div class="col-md-4 mt-1">
                                <input type="text" class="form-control" name="permitNo"
                                    value="{{ $annualReport->PermitNo }}">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4 mt-1" style="text-align: center;">
                                <label for=""><span class="eng">Permit/Endorsement Date</span><span
                                        class="mm">ခွင့်ပြုမိန့်/အတည်ပြုမိန့် ရက်စွဲ</span></label>
                            </div>
                            <div class="col-md-4 mt-1">
                                <input type="date" class="form-control" name="permitDateProposal"
                                    value="{{ $annualReport->P_PermitDate ? $annualReport->P_PermitDate : $profile->PermitDate }}"
                                    readonly>
                            </div>
                            <div class="col-md-4 mt-1">
                                <input type="date" class="form-control" name="permitDate"
                                    value="{{ $annualReport->PermitDate }}">
                            </div>
                        </div>
                        <!-- ---------3--------- -->
                        <div class="row">
                            <div class="col-md-4 mt-1" style="text-align: center;">
                                <label for=""><span class="eng">Type of Business</span><span
                                        class="mm">လုပ်ငန်းအမျိုးအစား</span></label>
                            </div>
                            <div class="col-md-4 mt-1">
                                <input type="text" class="form-control" name="businessTypePro"
                                    value="{{ $annualReport->P_BusinessType ? $annualReport->P_BusinessType : $profile->BusinessTypeDes }}">
                            </div>
                            <div class="col-md-4 mt-1">
                                <input type="text" class="form-control" name="businessType"
                                    value="{{ $annualReport->BusinessType }}">
                            </div>
                        </div>


                        <!-- ------4-1------------- -->
                        <div class="row">
                            <div class="col-md-4 mt-1" style="text-align: center;">
                                <label for=""><span class="eng">Date of signing the "JV Agreement"</span><span
                                        class="mm"> ဖက်စပ်လုပ်ငန်းသဘောတူစာချုပ်</span></label>
                            </div>
                            <div class="col-md-4 mt-1">
                                <input type="date" class="form-control" name="jointContractPro"
                                    value="{{ $annualReport->P_JVAgreeDate }}">
                            </div>
                            <div class="col-md-4 mt-1">
                                <input type="date" class="form-control" name="jointContract"
                                    value="{{ $annualReport->JVAgreeDate }}">
                            </div>
                        </div>


                        <!-- -------4-2----------- -->
                        <div class="row">
                            <div class="col-md-4 mt-1" style="text-align: center;">
                                <label for=""><span class="eng">Date of signing the "Lease
                                        Agreement"</span><span class="mm">တည်ဆောက်ရေး၊ လုပ်ဆောင်၊ လွှဲပြောင်း
                                        သဘောတူစာချုပ်</span></label>
                            </div>
                            <div class="col-md-4 mt-1">
                                <input type="date" class="form-control" name="constructionContractPro"
                                    value="{{ $annualReport->P_LeaseAgreeDate }}">
                            </div>
                            <div class="col-md-4 mt-1">
                                <input type="date" class="form-control" name="constructionContract"
                                    value="{{ $annualReport->LeaseAgreeDate }}">
                            </div>
                        </div>

                        <!-- ----------4-3-------- -->
                        <div class="row">
                            <div class="col-md-4 mt-1" style="text-align: center;">
                                <label for=""><span class="eng">Date of signing the "B.O.T
                                        Agreement"</span><span class="mm">မြေငှားရမ်းမှုသဘောတူစာချုပ်</span></label>
                            </div>
                            <div class="col-md-4 mt-1">
                                <input type="date" class="form-control" name="landLeaseContractPro"
                                    value="{{ $annualReport->P_BOTAgreeDate }}">
                            </div>
                            <div class="col-md-4 mt-1">
                                <input type="date" class="form-control" name="landLeaseContract"
                                    value="{{ $annualReport->BOTAgreeDate }}">
                            </div>
                        </div>
                        <!-- ----------5-1------- -->
                        <div class="row">
                            <div class="col-md-4 mt-1" style="text-align: center;">
                                <label for="">No of Incorporation</label>
                            </div>
                            <div class="col-md-4 mt-1">
                                <input type="text" class="form-control" name="noOfIncorporationPro"
                                    value="{{ $annualReport->P_NoofIncorporation }}">
                            </div>
                            <div class="col-md-4 mt-1">
                                <input type="text" class="form-control" name="noOfIncorporation"
                                    value="{{ $annualReport->NoofIncorporation }}">
                            </div>
                        </div>
                        <!-- -------5-2----------- -->
                        <div class="row">
                            <div class="col-md-4 mt-1" style="text-align: center;">
                                <label for="">Date of Incorporation</label>
                            </div>
                            <div class="col-md-4 mt-1">
                                <input type="date" class="form-control" name="dateofIncorporationPro"
                                    value="{{ $annualReport->P_DateofIncorporation }}">
                            </div>
                            <div class="col-md-4 mt-1">
                                <input type="date" class="form-control" name="dateofIncorporation"
                                    value="{{ $annualReport->DateofIncorporation }}">
                            </div>
                        </div>
                        <!-- --------6---------- -->
                        <div class="row">
                            <div class="col-md-4 mt-1" style="text-align: center;">
                                <label for="">Company Address</label>
                            </div>
                            <div class="col-md-4 mt-1">
                                <textarea name="companyAddressPro" id="" cols="51" rows="2" class="form-control">{{ $annualReport->P_CompanyAddress }}</textarea>
                            </div>
                            <div class="col-md-4 mt-1">
                                <textarea name="companyAddress" id="" cols="51" rows="2" class="form-control">{{ $annualReport->CompanyAddress }}</textarea>
                            </div>
                        </div>
                        <!-- ----------7-------- -->
                        <div class="row">
                            <div class="col-md-4 mt-1" style="text-align: center;">
                                <label for="">Address of Factory/Location of business</label>
                            </div>
                            <div class="col-md-4 mt-1">
                                <textarea name="factoryAddressPro" id="" cols="51" rows="2" class="form-control">{{ $annualReport->P_BusinessLocation }}</textarea>
                            </div>
                            <div class="col-md-4 mt-1">
                                <textarea name="factoryAddress" id="" cols="51" rows="2" class="form-control">{{ $annualReport->BusinessLocation }}</textarea>
                            </div>
                        </div>
                        <!-- ----------8-------- -->
                        <div class="row">
                            <div class="col-md-4 mt-1" style="text-align: center;">
                                <label for="">Date of Approval of other relevant Goverment Agencies</label>
                            </div>
                            <div class="col-md-4 mt-1">
                                <input type="date" class="form-control" name="dateOfApprovalPro"
                                    value="{{ $annualReport->P_GovApprovalDate }}">
                            </div>
                            <div class="col-md-4 mt-1">
                                <input type="date" class="form-control" name="dateOfApproval"
                                    value="{{ $annualReport->GovApprovalDate }}">
                            </div>
                        </div>
                        <!-- --------9-1--------- -->
                        <div class="row">
                            <div class="col-md-4 mt-1" style="text-align: center;">
                                <label for="">Annual Land Lease Payment</label>
                            </div>
                            <div class="col-md-4 mt-1">
                                <input type="number" class="form-control" step="any" min="0"
                                    name="landLeasePayPro" value="{{ $annualReport->P_LandLeasePayment }}">
                            </div>
                            <div class="col-md-4 mt-1">
                                <input type="number" class="form-control" step="any" min="0"
                                    name="landLeasePay" value="{{ $annualReport->LandLeasePayment }}">
                            </div>
                        </div>
                        <!-- --------9-2--------- -->
                        <div class="row">
                            <div class="col-md-4 mt-1" style="text-align: center;">
                                <label for="">Date of Payment for Annual Land Lease</label>
                            </div>
                            <div class="col-md-4 mt-1">
                                <input type="date" class="form-control" name="landLeasePayDatePro"
                                    value="{{ $annualReport->P_LandLeaseDate }}">
                            </div>
                            <div class="col-md-4 mt-1">
                                <input type="date" class="form-control" name="landLeasePayDate"
                                    value="{{ $annualReport->LandLeaseDate }}">
                            </div>
                        </div>
                        <!-- -------10-1---------- -->
                        <div class="row">
                            <div class="col-md-4 mt-1" style="text-align: center;">
                                <label for="">Amount of Performance Bank Guarantee</label>
                            </div>
                            <div class="col-md-4 mt-1">
                                <input type="number" step="any" min="0" class="form-control"
                                    name="bankAmountPro" value="{{ $annualReport->P_BankGruranteeAmt }}">
                            </div>
                            <div class="col-md-4 mt-1">
                                <input type="number" step="any" min="0" class="form-control"
                                    name="bankAmount" value="{{ $annualReport->BankGruranteeAmt }}">
                            </div>
                        </div>
                        <!-- -------10-1---------- -->
                        <div class="row">
                            <div class="col-md-4 mt-1" style="text-align: center;">
                                <label for="">The Date of Bank insured Issue / Repayment</label>
                            </div>
                            <div class="col-md-4 mt-1">
                                <input type="date" class="form-control" name="bankIssueDatePro"
                                    value="{{ $annualReport->P_BankGruranteeDate }}">
                            </div>
                            <div class="col-md-4 mt-1">
                                <input type="date" class="form-control" name="bankIssueDate"
                                    value="{{ $annualReport->BankGruranteeDate }}">
                            </div>
                        </div>
                        <!-- -------11----------- -->
                        <div class="row">
                            <div class="col-md-4 mt-1" style="text-align: center;">
                                <label for="">Bank Insurance Amount</label>
                            </div>
                            <div class="col-md-4 mt-1">
                                <input type="number" step="any" min="0" class="form-control"
                                    name="bankInsuranceAmtPro" value="{{ $annualReport->P_BankInsuranceAmt }}">
                            </div>
                            <div class="col-md-4 mt-1">
                                <input type="number" class="form-control" step="any" min="0"
                                    name="bankInsuranceAmt" value="{{ $annualReport->BankInsuranceAmt }}">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4 mt-1" style="text-align: center;">
                                <label for="">Insured date to the Bank </label>
                            </div>
                            <div class="col-md-4 mt-1">
                                <input type="date" class="form-control" name="insuredDatePro"
                                    value="{{ $annualReport->P_BankInsuranceDate }}">
                            </div>
                            <div class="col-md-4 mt-1">
                                <input type="date" class="form-control" name="insuredDate"
                                    value="{{ $annualReport->BankInsuranceDate }}">
                            </div>
                        </div>
                        <!-- ------------------ -->

                        <!-- ---------Hotel And Tourism Form 1 Start------------------------------------------------------------------------------ -->

                        <div class="row d-none" id="HotelAndTourismOne">
                            <div class="col-md-4 mt-1" style="text-align: center;">
                                <label for="">Number of building, floor and room </label>
                            </div>
                            <div class="col-md-4 mt-1">
                                <input type="text" class="form-control" name="noOfBuildingPro"
                                    value="{{ $annualReport->P_NoofBuilding }}">
                            </div>
                            <div class="col-md-4 mt-1">
                                <input type="text" class="form-control" name="noOfBuilding"
                                    value="{{ $annualReport->NoofBuilding }}">
                            </div>
                        </div>

                        <!-- ---------Hotel And Tourism Form 1 End----------------------------------------------------------------------- -->
                        <!-- ----------12-------- -->

                        <div class="row">
                            <div class="col-md-4 mt-1" style="text-align: center;">
                                <label for="">Date of Ground Breaking, Construction , Renovation</label>
                            </div>
                            <div class="col-md-4 mt-1">
                                <input type="date" class="form-control" name="constructionDatePro"
                                    value="{{ $annualReport->P_ConstructionDate }}">
                            </div>
                            <div class="col-md-4 mt-1">
                                <input type="date" class="form-control" name="constructionDate"
                                    value="{{ $annualReport->ConstructionDate }}">
                            </div>
                        </div>

                        <!-- ----------13-------- -->

                        <div class="row">
                            <div class="col-md-4 mt-1" style="text-align: center;">
                                <label for="">Progress in Construction, Renovation,</label>
                            </div>
                            <div class="col-md-4 mt-1">
                                <input type="text" class="form-control" name="constructionProgressPro"
                                    value="{{ $annualReport->P_ConstructionProgress }}">
                            </div>
                            <div class="col-md-4 mt-1">
                                <input type="text" class="form-control" name="constructionProgress"
                                    value="{{ $annualReport->ConstructionProgress }}">
                            </div>
                        </div>
                        <!-- --------14-1---------InputForteenOne (Manufacturing/Agriculture)-->
                        <div class="row" id="InputForteenOne">
                            <div class="col-md-4 mt-1" style="text-align: center;">
                                <label for="">End of Construction Period Initial Opening Date</label>
                            </div>
                            <div class="col-md-4 mt-1">
                                <input type="date" class="form-control" name="constructionInititalDatePro"
                                    value="{{ $annualReport->P_PeriodInitialDate }}">
                            </div>
                            <div class="col-md-4 mt-1">
                                <input type="date" class="form-control" name="constructionInititalDate"
                                    value="{{ $annualReport->PeriodInitialDate }}">
                            </div>
                        </div>
                        <!-- --------14-2--------- InputForteenOne (Manufacturing/Agriculture)-->
                        <div class="row" id="InputForteenTwo">
                            <div class="col-md-4 mt-1" style="text-align: center;">
                                <label for="">End of Construction Period Official Opening Date</label>
                            </div>
                            <div class="col-md-4 mt-1">
                                <input type="date" class="form-control" name="constructionOfficialDatePro"
                                    value="{{ $annualReport->P_PeriodOfficialDate }}">
                            </div>
                            <div class="col-md-4 mt-1">
                                <input type="date" class="form-control" name="constructionOfficialDate"
                                    value="{{ $annualReport->PeriodOfficialDate }}">
                            </div>

                        </div>
                        <!-- ---------15--------- -->
                        <div class="row">
                            <div class="col-md-4 mt-1" style="text-align: center;">
                                <label for="">Date of Commencement of Operation</label>
                            </div>
                            <div class="col-md-4 mt-1">
                                <input type="date" class="form-control" name="commencementDatePro"
                                    value="{{ $annualReport->P_CommencementDate }}">
                            </div>
                            <div class="col-md-4 mt-1">
                                <input type="date" class="form-control" name="commencementDate"
                                    value="{{ $annualReport->CommencementDate }}">
                            </div>
                        </div>
                        <!-- ---------16--------- -->
                        <div class="row">
                            <div class="col-md-4 mt-1" style="text-align: center;">
                                <label for="">Others where described</label>
                            </div>
                            <div class="col-md-4 mt-1">
                                <textarea id="" cols="51" rows="2" class="form-control" name="othersProposal">{{ $annualReport->P_Others }}</textarea>
                            </div>
                            <div class="col-md-4 mt-1">
                                <textarea id="" cols="51" rows="2" class="form-control" name="others">{{ $annualReport->Others }}</textarea>
                            </div>
                        </div>

                    </div>
                    <!-- From 1 End----------------------------------------------------------------------------------- -->



                    <!-- </div> Test End-->


                    <!-- From 2 Start----------------------------------------------------------------------------------- -->
                    <div class="tabcontent mt-3">
                        <div class="row">
                            <p for="" style="font-weight:bold;text-decoration:underline;"><span class="eng">As
                                    per initial proposal</span><span class="mm">မူလအဆိုပြုချက်အရ</span></p>
                            <div class="col">

                            </div>
                            <div class="col">
                                <label for="">Local Equity(Kyat)</label>
                            </div>
                            <div class="col">
                                <label for="">Foreign Equity(Eq.Kyat)</label>
                            </div>
                            <div class="col">
                                <label for="">Foreign Equity(US$)</label>
                            </div>
                            <div class="col">
                                <label for="">Total Amt(Kyat)</label>
                            </div>
                        </div>
                        <div class="row mt-1">
                            <div class="col">
                                <label for="">Paid-up Capital</label>
                            </div>
                            <div class="col">
                                <input type="number" class="form-control localEquity" step="any" min="0"
                                    name="PaidUpLocal" id="proposalAmtKyat1" onchange="sumProposalAmtKyat()"
                                    value="{{ $proposalEquity->PaidUpLocal }}">
                            </div>
                            <div class="col">
                                <input type="number" class="form-control foreignEquityKyat" step="any"
                                    min="0" name="PaidUpForeignKyat" id="proposalAmtKyat2"
                                    onchange="sumProposalAmtKyat()" value="{{ $proposalEquity->PaidUpForeignKyat }}">
                            </div>
                            <div class="col">
                                <input type="number" class="form-control foreignEquityUS" step="any" min="0"
                                    name="PaidUpForeignUS" value="{{ $proposalEquity->PaidUpForeignUS }}">
                            </div>
                            <div class="col">
                                <input type="number" class="form-control" disabled id="proposalAmtKyat3"
                                    value="{{ $proposalEquity->PaidUpLocal + $proposalEquity->PaidUpForeignKyat }}">
                            </div>
                        </div>

                        <div class="row mt-1">
                            <div class="col">
                                <label for="">Machineries & equipment</label>
                            </div>
                            <div class="col">
                                <input type="number" class="form-control localEquity" step="any" min="0"
                                    name="MachineLocal" id="proposalAmtKyat4" onchange="sumProposalAmtKyat()"
                                    value="{{ $proposalEquity->MachineLocal }}">
                            </div>
                            <div class="col">
                                <input type="number" class="form-control foreignEquityKyat" step="any"
                                    min="0" name="MachineForeignKyat" id="proposalAmtKyat5"
                                    onchange="sumProposalAmtKyat()" value="{{ $proposalEquity->MachineForeignKyat }}">
                            </div>
                            <div class="col">
                                <input type="number" class="form-control foreignEquityUS" step="any" min="0"
                                    name="MachineForeignUS" value="{{ $proposalEquity->MachineForeignUS }}">
                            </div>
                            <div class="col">
                                <input type="number" class="form-control" disabled id="proposalAmtKyat6"
                                    value="{{ $proposalEquity->MachineLocal + $proposalEquity->MachineForeignKyat }}">
                            </div>
                        </div>

                        <div class="row mt-1">
                            <div class="col">
                                <label for="">Construction Material</label>
                            </div>
                            <div class="col">
                                <input type="number" class="form-control localEquity" step="any" min="0"
                                    name="MaterialLocal" id="proposalAmtKyat7" onchange="sumProposalAmtKyat()"
                                    value="{{ $proposalEquity->MaterialLocal }}">
                            </div>
                            <div class="col">
                                <input type="number" class="form-control foreignEquityKyat" step="any"
                                    min="0" name="MaterialForeignKyat" id="proposalAmtKyat8"
                                    onchange="sumProposalAmtKyat()" value="{{ $proposalEquity->MaterialForeignKyat }}">
                            </div>
                            <div class="col">
                                <input type="number" class="form-control foreignEquityUS" step="any" min="0"
                                    name="MaterialForeignUS" value="{{ $proposalEquity->MaterialForeignUS }}">
                            </div>
                            <div class="col">
                                <input type="number" class="form-control" disabled id="proposalAmtKyat9"
                                    value="{{ $proposalEquity->MaterialLocal + $proposalEquity->MaterialForeignKyat }}">
                            </div>
                        </div>

                        <div class="row mt-1">
                            <div class="col">
                                <label for="">Vehicle/ Machinery</label>
                            </div>
                            <div class="col">
                                <input type="number" class="form-control localEquity" step="any" min="0"
                                    name="VehicleLocal" id="proposalAmtKyat10" onchange="sumProposalAmtKyat()"
                                    value="{{ $proposalEquity->VehicleLocal }}">
                            </div>
                            <div class="col">
                                <input type="number" class="form-control foreignEquityKyat" step="any"
                                    min="0" name="VehicleForeignKyat" id="proposalAmtKyat11"
                                    onchange="sumProposalAmtKyat()" value="{{ $proposalEquity->VehicleForeignKyat }}">
                            </div>
                            <div class="col">
                                <input type="number" class="form-control foreignEquityUS" step="any" min="0"
                                    name="VehicleForeignUS" value="{{ $proposalEquity->VehicleForeignUS }}">
                            </div>
                            <div class="col">
                                <input type="number" class="form-control" disabled step="any" min="0"
                                    id="proposalAmtKyat12"
                                    value="{{ $proposalEquity->VehicleLocal + $proposalEquity->VehicleForeignKyat }}">
                            </div>
                        </div>

                        <div class="row mt-1">
                            <div class="col">
                                <label for="">Land</label>
                            </div>
                            <div class="col">
                                <input type="number" class="form-control localEquity" step="any" min="0"
                                    name="LandLocal" id="proposalAmtKyat13" onchange="sumProposalAmtKyat()"
                                    value="{{ $proposalEquity->LandLocal }}">
                            </div>
                            <div class="col">
                                <input type="number" class="form-control foreignEquityKyat" step="any"
                                    min="0" name="LandForeignKyat" id="proposalAmtKyat14"
                                    onchange="sumProposalAmtKyat()" value="{{ $proposalEquity->LandForeignKyat }}">
                            </div>
                            <div class="col">
                                <input type="number" class="form-control foreignEquityUS" step="any" min="0"
                                    name="LandForeignUS" value="{{ $proposalEquity->LandForeignUS }}">
                            </div>
                            <div class="col">
                                <input type="number" class="form-control" disabled id="proposalAmtKyat15"
                                    value="{{ $proposalEquity->LandLocal + $proposalEquity->LandForeignKyat }}">
                            </div>
                        </div>

                        <div class="row mt-1">
                            <div class="col">
                                <label for="">Building</label>
                            </div>
                            <div class="col">
                                <input type="number" class="form-control localEquity" step="any" min="0"
                                    name="BuildingLocal" id="proposalAmtKyat16" onchange="sumProposalAmtKyat()"
                                    value="{{ $proposalEquity->BuildingLocal }}">
                            </div>
                            <div class="col">
                                <input type="number" class="form-control foreignEquityKyat" step="any"
                                    min="0" name="BuildingForeignKyat" id="proposalAmtKyat17"
                                    onchange="sumProposalAmtKyat()" value="{{ $proposalEquity->BuildingForeignKyat }}">
                            </div>
                            <div class="col">
                                <input type="number" class="form-control foreignEquityUS" step="any" min="0"
                                    name="BuildingForeignUS" value="{{ $proposalEquity->BuildingForeignUS }}">
                            </div>
                            <div class="col">
                                <input type="number" class="form-control" disabled id="proposalAmtKyat18"
                                    value="{{ $proposalEquity->BuildingLocal + $proposalEquity->BuildingForeignKyat }}">
                            </div>
                        </div>

                        <div class="row mt-1">
                            <div class="col">
                                <label for="">Furniture & office used material</label>
                            </div>
                            <div class="col">
                                <input type="number" class="form-control localEquity" step="any" min="0"
                                    name="FurnitureLocal" id="proposalAmtKyat19" onchange="sumProposalAmtKyat()"
                                    value="{{ $proposalEquity->FurnitureLocal }}">
                            </div>
                            <div class="col">
                                <input type="number" class="form-control foreignEquityKyat" step="any"
                                    min="0" name="FurnitureForeignKyat" id="proposalAmtKyat20"
                                    onchange="sumProposalAmtKyat()" value="{{ $proposalEquity->FurnitureForeignKyat }}">
                            </div>
                            <div class="col">
                                <input type="number" class="form-control foreignEquityUS" step="any" min="0"
                                    name="FurnitureForeignUS" value="{{ $proposalEquity->FurnitureForeignUS }}">
                            </div>
                            <div class="col">
                                <input type="number" class="form-control" disabled id="proposalAmtKyat21"
                                    value="{{ $proposalEquity->FurnitureLocal + $proposalEquity->FurnitureForeignKyat }}">
                            </div>
                        </div>

                        <div class="row mt-1">
                            <div class="col">
                                <label for="">Share, Stock & Debenture</label>
                            </div>
                            <div class="col">
                                <input type="number" class="form-control localEquity" step="any" min="0"
                                    name="ShareLocal" id="proposalAmtKyat22" onchange="sumProposalAmtKyat()"
                                    value="{{ $proposalEquity->ShareLocal }}">
                            </div>
                            <div class="col">
                                <input type="number" class="form-control foreignEquityKyat" step="any"
                                    min="0" name="ShareForeignKyat" id="proposalAmtKyat23"
                                    onchange="sumProposalAmtKyat()" value="{{ $proposalEquity->ShareForeignKyat }}">
                            </div>
                            <div class="col">
                                <input type="number" class="form-control foreignEquityUS" step="any" min="0"
                                    name="ShareForeignUS" value="{{ $proposalEquity->ShareForeignUS }}">
                            </div>
                            <div class="col">
                                <input type="number" class="form-control" disabled id="proposalAmtKyat24"
                                    value="{{ $proposalEquity->ShareLocal + $proposalEquity->ShareForeignKyat }}">
                            </div>
                        </div>

                        <div class="row mt-1">
                            <div class="col">
                                <label for="">Technology knowhow, Patent, Industrial Design, Trademark,</label>
                            </div>
                            <div class="col">
                                <input type="number" class="form-control localEquity" step="any" min="0"
                                    name="TechnologyLocal" id="proposalAmtKyat25" onchange="sumProposalAmtKyat()"
                                    value="{{ $proposalEquity->TechnologyLocal }}">
                            </div>
                            <div class="col">
                                <input type="number" class="form-control foreignEquityKyat" step="any"
                                    min="0" name="TechnologyForeignKyat" id="proposalAmtKyat26"
                                    onchange="sumProposalAmtKyat()" value="{{ $proposalEquity->TechnologyForeignKyat }}">
                            </div>
                            <div class="col">
                                <input type="number" class="form-control foreignEquityUS" step="any" min="0"
                                    name="TechnologyForeignUS" value="{{ $proposalEquity->TechnologyForeignUS }}">
                            </div>
                            <div class="col">
                                <input type="number" class="form-control" disabled id="proposalAmtKyat27"
                                    value="{{ $proposalEquity->TechnologyLocal + $proposalEquity->TechnologyForeignKyat }}">
                            </div>
                        </div>
                        <div class="row mt-1">
                            <div class="col">
                                <label for="">Others where described</label>
                            </div>
                            <div class="col">
                                <input type="number" class="form-control localEquity" step="any" min="0"
                                    name="OthersLocal" id="proposalAmtKyat28" onchange="sumProposalAmtKyat()"
                                    value="{{ $proposalEquity->OthersLocal }}">
                            </div>
                            <div class="col">
                                <input type="number" class="form-control foreignEquityKyat" step="any"
                                    min="0" name="OthersForeignKyat" id="proposalAmtKyat29"
                                    onchange="sumProposalAmtKyat()" value="{{ $proposalEquity->OthersForeignKyat }}">
                            </div>
                            <div class="col">
                                <input type="number" class="form-control foreignEquityUS" step="any" min="0"
                                    name="OthersForeignUS" value="{{ $proposalEquity->OthersForeignUS }}">
                            </div>
                            <div class="col">
                                <input type="number" class="form-control" disabled id="proposalAmtKyat30"
                                    value="{{ $proposalEquity->OthersLocal + $proposalEquity->OthersForeignKyat }}">
                            </div>
                        </div>
                        <div class="row mt-1">
                            <div class="col">
                                <label for="">Total</label>
                            </div>
                            <div class="col">
                                <input type="number" class="form-control totalLocalEquity" readonly
                                    name="TotalProposalLocal" value="{{ $proposalEquity->TotalLocal }}">
                            </div>
                            <div class="col">
                                <input type="number" class="form-control totalForeignEquityK" readonly
                                    name="TotalProposalForeignKyat" value="{{ $proposalEquity->TotalForeignKyat }}">
                            </div>
                            <div class="col">
                                <input type="number" class="form-control totalForeignEquityUS" readonly
                                    name="TotalProposalForeignUS" value="{{ $proposalEquity->TotalForeignUS }}">
                            </div>
                            <div class="col">
                                <input type="number" class="form-control" readonly name="TotalProposalAmount"
                                    id="proposalAmtKyat31"
                                    value="{{ $proposalEquity->TotalLocal + $proposalEquity->TotalForeignKyat }}">
                            </div>
                        </div>
                        <hr>

                        <div class="row">
                            <p for="" style="font-weight:bold;text-decoration:underline;"><span
                                    class="eng">Equity for<span id="equityDate"></span>
                                </span><span class="mm"><span id="equityDateMM"></span> ထည့်ဝင်မှု</span></p>

                            <div class="col">

                            </div>
                            <div class="col">
                                <label for="">Local Equity(Kyat)</label>
                            </div>
                            <div class="col">
                                <label for="">Foreign Equity(Eq.Kyat)</label>
                            </div>
                            <div class="col">
                                <label for="">Foreign Equity(US$)</label>
                            </div>
                            <div class="col">
                                <label for="">Total Amt(Kyat)</label>
                            </div>
                        </div>
                        <div class="row mt-1">
                            <div class="col">
                                <label for="">Paid-up Capital</label>
                            </div>
                            <div class="col">
                                <input type="number" class="form-control localEquity_Y" step="any" min="0"
                                    name="PaidUpLocal_Y" onchange="sumFiscalYearAmtKyat()" id="fiscalYearAmtKyat1"
                                    value="{{ $yearEquity->PaidUpLocal }}">
                            </div>
                            <div class="col">
                                <input type="number" class="form-control foreignEquityKyat_Y" step="any"
                                    min="0" name="PaidUpForeignKyat_Y" onchange="sumFiscalYearAmtKyat()"
                                    id="fiscalYearAmtKyat2" value="{{ $yearEquity->PaidUpForeignKyat }}">
                            </div>
                            <div class="col">
                                <input type="number" class="form-control foreignEquityUS_Y" step="any"
                                    min="0" name="PaidUpForeignUS_Y" value="{{ $yearEquity->PaidUpForeignUS }}">
                            </div>
                            <div class="col">
                                <input type="number" class="form-control" disabled id="fiscalYearAmtKyat3"
                                    value="{{ $yearEquity->PaidUpLocal + $yearEquity->PaidUpForeignKyat }}">
                            </div>
                        </div>

                        <div class="row mt-1">
                            <div class="col">
                                <label for="">Machineries & equipment</label>
                            </div>
                            <div class="col">
                                <input type="number" class="form-control localEquity_Y" step="any" min="0"
                                    name="MachineLocal_Y" onchange="sumFiscalYearAmtKyat()" id="fiscalYearAmtKyat4"
                                    value="{{ $yearEquity->MachineLocal }}">
                            </div>
                            <div class="col">
                                <input type="number" class="form-control foreignEquityKyat_Y" step="any"
                                    min="0" name="MachineForeignKyat_Y" onchange="sumFiscalYearAmtKyat()"
                                    id="fiscalYearAmtKyat5" value="{{ $yearEquity->MachineForeignKyat }}">
                            </div>
                            <div class="col">
                                <input type="number" class="form-control foreignEquityUS_Y" step="any"
                                    min="0" name="MachineForeignUS_Y"
                                    value="{{ $yearEquity->MachineForeignUS }}">
                            </div>
                            <div class="col">
                                <input type="number" class="form-control" disabled id="fiscalYearAmtKyat6"
                                    value="{{ $yearEquity->MachineLocal + $yearEquity->MachineForeignKyat }}">
                            </div>
                        </div>

                        <div class="row mt-1">
                            <div class="col">
                                <label for="">Construction Material</label>
                            </div>
                            <div class="col">
                                <input type="number" class="form-control localEquity_Y" step="any" min="0"
                                    name="MaterialLocal_Y" onchange="sumFiscalYearAmtKyat()" id="fiscalYearAmtKyat7"
                                    value="{{ $yearEquity->MaterialLocal }}">
                            </div>
                            <div class="col">
                                <input type="number" class="form-control foreignEquityKyat_Y" step="any"
                                    min="0" name="MaterialForeignKyat_Y" onchange="sumFiscalYearAmtKyat()"
                                    id="fiscalYearAmtKyat8" value="{{ $yearEquity->MaterialForeignKyat }}">
                            </div>
                            <div class="col">
                                <input type="number" class="form-control foreignEquityUS_Y" step="any"
                                    min="0" name="MaterialForeignUS_Y"
                                    value="{{ $yearEquity->MaterialForeignUS }}">
                            </div>
                            <div class="col">
                                <input type="number" class="form-control" disabled id="fiscalYearAmtKyat9"
                                    value="{{ $yearEquity->MaterialLocal + $yearEquity->MaterialForeignKyat }}">
                            </div>
                        </div>

                        <div class="row mt-1">
                            <div class="col">
                                <label for="">Vehicle/ Machinery</label>
                            </div>
                            <div class="col">
                                <input type="number" step="any" min="0" class="form-control localEquity_Y"
                                    name="VehicleLocal_Y" onchange="sumFiscalYearAmtKyat()" id="fiscalYearAmtKyat10"
                                    value="{{ $yearEquity->VehicleLocal }}">
                            </div>
                            <div class="col">
                                <input type="number" step="any" min="0"
                                    class="form-control foreignEquityKyat_Y" name="VehicleForeignKyat_Y"
                                    onchange="sumFiscalYearAmtKyat()" id="fiscalYearAmtKyat11"
                                    value="{{ $yearEquity->VehicleForeignKyat }}">
                            </div>
                            <div class="col">
                                <input type="number" step="any" min="0"
                                    class="form-control foreignEquityUS_Y" name="VehicleForeignUS_Y"
                                    value="{{ $yearEquity->VehicleForeignUS }}">
                            </div>
                            <div class="col">
                                <input type="number" class="form-control" disabled id="fiscalYearAmtKyat12"
                                    value="{{ $yearEquity->VehicleLocal + $yearEquity->VehicleForeignKyat }}">
                            </div>
                        </div>

                        <div class="row mt-1">
                            <div class="col">
                                <label for="">Land</label>
                            </div>
                            <div class="col">
                                <input type="number" step="any" min="0" class="form-control localEquity_Y"
                                    name="LandLocal_Y" onchange="sumFiscalYearAmtKyat()" id="fiscalYearAmtKyat13"
                                    value="{{ $yearEquity->LandLocal }}">
                            </div>
                            <div class="col">
                                <input type="number" step="any" min="0"
                                    class="form-control foreignEquityKyat_Y" name="LandForeignKyat_Y"
                                    onchange="sumFiscalYearAmtKyat()" id="fiscalYearAmtKyat14"
                                    value="{{ $yearEquity->LandForeignKyat }}">
                            </div>
                            <div class="col">
                                <input type="number" step="any" min="0"
                                    class="form-control foreignEquityUS_Y" name="LandForeignUS_Y"
                                    value="{{ $yearEquity->LandForeignUS }}">
                            </div>
                            <div class="col">
                                <input type="number" step="any" min="0" class="form-control" disabled
                                    id="fiscalYearAmtKyat15"
                                    value="{{ $yearEquity->LandLocal + $yearEquity->LandForeignKyat }}">
                            </div>
                        </div>

                        <div class="row mt-1">
                            <div class="col">
                                <label for="">Building</label>
                            </div>
                            <div class="col">
                                <input type="number" class="form-control localEquity_Y" step="any"
                                    min="0" name="BuildingLocal_Y" onchange="sumFiscalYearAmtKyat()"
                                    id="fiscalYearAmtKyat16" value="{{ $yearEquity->BuildingLocal }}">
                            </div>
                            <div class="col">
                                <input type="number" class="form-control foreignEquityKyat_Y" step="any"
                                    min="0" name="BuildingForeignKyat_Y" onchange="sumFiscalYearAmtKyat()"
                                    id="fiscalYearAmtKyat17" value="{{ $yearEquity->BuildingForeignKyat }}">
                            </div>
                            <div class="col">
                                <input type="number" class="form-control foreignEquityUS_Y" step="any"
                                    min="0" name="BuildingForeignUS_Y"
                                    value="{{ $yearEquity->BuildingForeignUS }}">
                            </div>
                            <div class="col">
                                <input type="number" class="form-control" disabled id="fiscalYearAmtKyat18"
                                    value="{{ $yearEquity->BuildingLocal + $yearEquity->BuildingForeignKyat }}">
                            </div>
                        </div>

                        <div class="row mt-1">
                            <div class="col">
                                <label for="">Furniture & office used material</label>
                            </div>
                            <div class="col">
                                <input type="number" class="form-control localEquity_Y" step="any"
                                    min="0" name="FurnitureLocal_Y" onchange="sumFiscalYearAmtKyat()"
                                    id="fiscalYearAmtKyat19" value="{{ $yearEquity->FurnitureLocal }}">
                            </div>
                            <div class="col">
                                <input type="number" class="form-control foreignEquityKyat_Y" step="any"
                                    min="0" name="FurnitureForeignKyat_Y" onchange="sumFiscalYearAmtKyat()"
                                    id="fiscalYearAmtKyat20" value="{{ $yearEquity->FurnitureForeignKyat }}">
                            </div>
                            <div class="col">
                                <input type="number" class="form-control foreignEquityUS_Y" step="any"
                                    min="0" name="FurnitureForeignUS_Y"
                                    value="{{ $yearEquity->FurnitureForeignUS }}">
                            </div>
                            <div class="col">
                                <input type="number" class="form-control" disabled id="fiscalYearAmtKyat21"
                                    value="{{ $yearEquity->FurnitureLocal + $yearEquity->FurnitureForeignKyat }}">
                            </div>
                        </div>

                        <div class="row mt-1">
                            <div class="col">
                                <label for="">Share, Stock & Debenture</label>
                            </div>
                            <div class="col">
                                <input type="number" class="form-control localEquity_Y" step="any"
                                    min="0" name="ShareLocal_Y" onchange="sumFiscalYearAmtKyat()"
                                    id="fiscalYearAmtKyat22" value="{{ $yearEquity->ShareLocal }}">
                            </div>
                            <div class="col">
                                <input type="number" class="form-control foreignEquityKyat_Y" step="any"
                                    min="0" name="ShareForeignKyat_Y" onchange="sumFiscalYearAmtKyat()"
                                    id="fiscalYearAmtKyat23" value="{{ $yearEquity->ShareForeignKyat }}">
                            </div>
                            <div class="col">
                                <input type="number" class="form-control foreignEquityUS_Y" step="any"
                                    min="0" name="ShareForeignUS_Y"
                                    value="{{ $yearEquity->ShareForeignUS }}">
                            </div>
                            <div class="col">
                                <input type="number" class="form-control" disabled id="fiscalYearAmtKyat24"
                                    value="{{ $yearEquity->ShareLocal + $yearEquity->ShareForeignKyat }}">
                            </div>
                        </div>

                        <div class="row mt-1">
                            <div class="col">
                                <label for="">Technology knowhow, Patent, Industrial Design, Trademark,</label>
                            </div>
                            <div class="col">
                                <input type="number" class="form-control localEquity_Y" step="any"
                                    min="0" name="TechnologyLocal_Y" onchange="sumFiscalYearAmtKyat()"
                                    id="fiscalYearAmtKyat25" value="{{ $yearEquity->TechnologyLocal }}">
                            </div>
                            <div class="col">
                                <input type="number" class="form-control foreignEquityKyat_Y" step="any"
                                    min="0" name="TechnologyForeignKyat_Y" onchange="sumFiscalYearAmtKyat()"
                                    id="fiscalYearAmtKyat26" value="{{ $yearEquity->TechnologyForeignKyat }}">
                            </div>
                            <div class="col">
                                <input type="number" class="form-control foreignEquityUS_Y" step="any"
                                    min="0" name="TechnologyForeignUS_Y"
                                    value="{{ $yearEquity->TechnologyForeignUS }}">
                            </div>
                            <div class="col">
                                <input type="number" class="form-control" disabled id="fiscalYearAmtKyat27"
                                    value="{{ $yearEquity->TechnologyLocal + $yearEquity->TechnologyForeignKyat }}">
                            </div>
                        </div>
                        <div class="row mt-1">
                            <div class="col">
                                <label for="">Others where described</label>
                            </div>
                            <div class="col">
                                <input type="number" class="form-control localEquity_Y" step="any"
                                    min="0" name="OthersLocal_Y" onchange="sumFiscalYearAmtKyat()"
                                    id="fiscalYearAmtKyat28" value="{{ $yearEquity->OthersLocal }}">
                            </div>
                            <div class="col">
                                <input type="number" class="form-control foreignEquityKyat_Y" step="any"
                                    min="0" name="OthersForeignKyat_Y" onchange="sumFiscalYearAmtKyat()"
                                    id="fiscalYearAmtKyat29" value="{{ $yearEquity->OthersForeignKyat }}">
                            </div>
                            <div class="col">
                                <input type="number" class="form-control foreignEquityUS_Y" step="any"
                                    min="0" name="OthersForeignUS_Y"
                                    value="{{ $yearEquity->OthersForeignUS }}">
                            </div>
                            <div class="col">
                                <input type="number" class="form-control" disabled id="fiscalYearAmtKyat30"
                                    value="{{ $yearEquity->OthersLocal + $yearEquity->OthersForeignKyat }}">
                            </div>
                        </div>
                        <div class="row mt-1">
                            <div class="col">
                                <label for="">Total</label>
                            </div>
                            <div class="col">
                                <input type="number" class="form-control totalLocalEquity_Y" readonly
                                    name="TotalLocal_Y" value="{{ $yearEquity->TotalLocal }}">
                            </div>
                            <div class="col">
                                <input type="number" class="form-control totalForeignEquityK_Y" readonly
                                    name="TotalForeignKyat_Y" value="{{ $yearEquity->TotalForeignKyat }}">
                            </div>
                            <div class="col">
                                <input type="number" class="form-control totalForeignEquityUS_Y" readonly
                                    name="TotalForeignUS_Y" value="{{ $yearEquity->TotalForeignUS }}">
                            </div>
                            <div class="col">
                                <input type="number" class="form-control" readonly name="TotalAmount_Y"
                                    id="fiscalYearAmtKyat31" value="{{ $yearEquity->TotalAmount }}">
                            </div>
                        </div>

                        <hr>

                        <div class="row">
                            <p for="" style="font-weight:bold;text-decoration:underline;"><span
                                    class="eng">Total Equity</span><span
                                    class="mm">စုစုပေါင်းထည့်ဝင်ပီးစီးမှုအခြေအနေ</span></p>
                            <div class="col">

                            </div>
                            <div class="col">
                                <label for="">Local Equity(Kyat)</label>
                            </div>
                            <div class="col">
                                <label for="">Foreign Equity(Eq.Kyat)</label>
                            </div>
                            <div class="col">
                                <label for="">Foreign Equity(US$)</label>
                            </div>
                            <div class="col">
                                <label for="">Total Amt(Kyat)</label>
                            </div>
                        </div>
                        <div class="row mt-1">
                            <div class="col">
                                <label for="">Paid-up Capital</label>
                            </div>
                            <div class="col">
                                <input type="number" class="form-control localEquity_T" step="any"
                                    min="0" name="PaidUpLocal_T" onchange="sumTotalAmtKyat()"
                                    id="totalAmtKyat1" value="{{ $totalEquity->PaidUpLocal }}">
                            </div>
                            <div class="col">
                                <input type="number" class="form-control foreignEquityKyat_T" step="any"
                                    min="0" name="PaidUpForeignKyat_T" onchange="sumTotalAmtKyat()"
                                    id="totalAmtKyat2" value="{{ $totalEquity->PaidUpForeignKyat }}">
                            </div>
                            <div class="col">
                                <input type="number" class="form-control foreignEquityUS_T" step="any"
                                    min="0" name="PaidUpForeignUS_T"
                                    value="{{ $totalEquity->PaidUpForeignUS }}">
                            </div>
                            <div class="col">
                                <input type="number" class="form-control" disabled id="totalAmtKyat3"
                                    value="{{ $totalEquity->PaidUpLocal + $totalEquity->PaidUpForeignKyat }}">
                            </div>
                        </div>

                        <div class="row mt-1">
                            <div class="col">
                                <label for="">Machineries & equipment</label>
                            </div>
                            <div class="col">
                                <input type="number" class="form-control localEquity_T" step="any"
                                    min="0" name="MachineLocal_T" onchange="sumTotalAmtKyat()"
                                    id="totalAmtKyat4" value="{{ $totalEquity->MachineLocal }}">
                            </div>
                            <div class="col">
                                <input type="number" class="form-control foreignEquityKyat_T" step="any"
                                    min="0" name="MachineForeignKyat_T" onchange="sumTotalAmtKyat()"
                                    id="totalAmtKyat5" value="{{ $totalEquity->MachineForeignKyat }}">
                            </div>
                            <div class="col">
                                <input type="number" class="form-control foreignEquityUS_T" step="any"
                                    min="0" name="MachineForeignUS_T"
                                    value="{{ $totalEquity->MachineForeignUS }}">
                            </div>
                            <div class="col">
                                <input type="number" class="form-control" disabled id="totalAmtKyat6"
                                    value="{{ $totalEquity->MachineLocal + $totalEquity->MachineForeignKyat }}">
                            </div>
                        </div>

                        <div class="row mt-1">
                            <div class="col">
                                <label for="">Construction Material</label>
                            </div>
                            <div class="col">
                                <input type="number" class="form-control localEquity_T" step="any"
                                    min="0" name="MaterialLocal_T" onchange="sumTotalAmtKyat()"
                                    id="totalAmtKyat7" value="{{ $totalEquity->MaterialLocal }}">
                            </div>
                            <div class="col">
                                <input type="number" class="form-control foreignEquityKyat_T" step="any"
                                    min="0" name="MaterialForeignKyat_T" onchange="sumTotalAmtKyat()"
                                    id="totalAmtKyat8" value="{{ $totalEquity->MaterialForeignKyat }}">
                            </div>
                            <div class="col">
                                <input type="number" class="form-control foreignEquityUS_T" step="any"
                                    min="0" name="MaterialForeignUS_T"
                                    value="{{ $totalEquity->MaterialForeignUS }}">
                            </div>
                            <div class="col">
                                <input type="number" class="form-control" disabled id="totalAmtKyat9"
                                    value="{{ $totalEquity->MaterialLocal + $totalEquity->MaterialForeignKyat }}">
                            </div>
                        </div>

                        <div class="row mt-1">
                            <div class="col">
                                <label for="">Vehicle/ Machinery</label>
                            </div>
                            <div class="col">
                                <input type="number" step="any" min="0"
                                    class="form-control localEquity_T" name="VehicleLocal_T"
                                    onchange="sumTotalAmtKyat()" id="totalAmtKyat10"
                                    value="{{ $totalEquity->VehicleLocal }}">
                            </div>
                            <div class="col">
                                <input type="number" step="any" min="0"
                                    class="form-control foreignEquityKyat_T" name="VehicleForeignKyat_T"
                                    onchange="sumTotalAmtKyat()" id="totalAmtKyat11"
                                    value="{{ $totalEquity->VehicleForeignKyat }}">
                            </div>
                            <div class="col">
                                <input type="number" step="any" min="0"
                                    class="form-control foreignEquityUS_T" name="VehicleForeignUS_T"
                                    value="{{ $totalEquity->VehicleForeignUS }}">
                            </div>
                            <div class="col">
                                <input type="number" class="form-control" disabled id="totalAmtKyat12"
                                    value="{{ $totalEquity->VehicleLocal + $totalEquity->VehicleForeignKyat }}">
                            </div>
                        </div>

                        <div class="row mt-1">
                            <div class="col">
                                <label for="">Land</label>
                            </div>
                            <div class="col">
                                <input type="number" step="any" min="0"
                                    class="form-control localEquity_T" name="LandLocal_T" onchange="sumTotalAmtKyat()"
                                    id="totalAmtKyat13" value="{{ $totalEquity->LandLocal }}">
                            </div>
                            <div class="col">
                                <input type="number" step="any" min="0"
                                    class="form-control foreignEquityKyat_T" name="LandForeignKyat_T"
                                    onchange="sumTotalAmtKyat()" id="totalAmtKyat14"
                                    value="{{ $totalEquity->LandForeignKyat }}">
                            </div>
                            <div class="col">
                                <input type="number" step="any" min="0"
                                    class="form-control foreignEquityUS_T" name="LandForeignUS_T"
                                    value="{{ $totalEquity->LandForeignUS }}">
                            </div>
                            <div class="col">
                                <input type="number" step="any" min="0" class="form-control" disabled
                                    id="totalAmtKyat15"
                                    value="{{ $totalEquity->LandLocal + $totalEquity->LandForeignKyat }}">
                            </div>
                        </div>

                        <div class="row mt-1">
                            <div class="col">
                                <label for="">Building</label>
                            </div>
                            <div class="col">
                                <input type="number" class="form-control localEquity_T" step="any"
                                    min="0" name="BuildingLocal_T" onchange="sumTotalAmtKyat()"
                                    id="totalAmtKyat16" value="{{ $totalEquity->BuildingLocal }}">
                            </div>
                            <div class="col">
                                <input type="number" class="form-control foreignEquityKyat_T" step="any"
                                    min="0" name="BuildingForeignKyat_T" onchange="sumTotalAmtKyat()"
                                    id="totalAmtKyat17" value="{{ $totalEquity->BuildingForeignKyat }}">
                            </div>
                            <div class="col">
                                <input type="number" class="form-control foreignEquityUS_T" step="any"
                                    min="0" name="BuildingForeignUS_T"
                                    value="{{ $totalEquity->BuildingForeignUS }}">
                            </div>
                            <div class="col">
                                <input type="number" class="form-control" disabled id="totalAmtKyat18"
                                    value="{{ $totalEquity->BuildingLocal + $totalEquity->BuildingForeignKyat }}">
                            </div>
                        </div>

                        <div class="row mt-1">
                            <div class="col">
                                <label for="">Furniture & office used material</label>
                            </div>
                            <div class="col">
                                <input type="number" class="form-control localEquity_T" step="any"
                                    min="0" name="FurnitureLocal_T" onchange="sumTotalAmtKyat()"
                                    id="totalAmtKyat19" value="{{ $totalEquity->FurnitureLocal }}">
                            </div>
                            <div class="col">
                                <input type="number" class="form-control foreignEquityKyat_T" step="any"
                                    min="0" name="FurnitureForeignKyat_T" onchange="sumTotalAmtKyat()"
                                    id="totalAmtKyat20" value="{{ $totalEquity->FurnitureForeignKyat }}">
                            </div>
                            <div class="col">
                                <input type="number" class="form-control foreignEquityUS_T" step="any"
                                    min="0" name="FurnitureForeignUS_T"
                                    value="{{ $totalEquity->FurnitureForeignUS }}">
                            </div>
                            <div class="col">
                                <input type="number" class="form-control" disabled id="totalAmtKyat21"
                                    value="{{ $totalEquity->FurnitureLocal + $totalEquity->FurnitureForeignKyat }}">
                            </div>
                        </div>

                        <div class="row mt-1">
                            <div class="col">
                                <label for="">Share, Stock & Debenture</label>
                            </div>
                            <div class="col">
                                <input type="number" class="form-control localEquity_T" step="any"
                                    min="0" name="ShareLocal_T" onchange="sumTotalAmtKyat()"
                                    id="totalAmtKyat22" value="{{ $totalEquity->ShareLocal }}">
                            </div>
                            <div class="col">
                                <input type="number" class="form-control foreignEquityKyat_T" step="any"
                                    min="0" name="ShareForeignKyat_T" onchange="sumTotalAmtKyat()"
                                    id="totalAmtKyat23" value="{{ $totalEquity->ShareForeignKyat }}">
                            </div>
                            <div class="col">
                                <input type="number" class="form-control foreignEquityUS_T" step="any"
                                    min="0" name="ShareForeignUS_T"
                                    value="{{ $totalEquity->ShareForeignUS }}">
                            </div>
                            <div class="col">
                                <input type="number" class="form-control" disabled id="totalAmtKyat24"
                                    value="{{ $totalEquity->ShareLocal + $totalEquity->ShareForeignKyat }}">
                            </div>
                        </div>

                        <div class="row mt-1">
                            <div class="col">
                                <label for="">Technology knowhow, Patent, Industrial Design, Trademark,</label>
                            </div>
                            <div class="col">
                                <input type="number" class="form-control localEquity_T" step="any"
                                    min="0" name="TechnologyLocal_T" onchange="sumTotalAmtKyat()"
                                    id="totalAmtKyat25" value="{{ $totalEquity->TechnologyLocal }}">
                            </div>
                            <div class="col">
                                <input type="number" class="form-control foreignEquityKyat_T" step="any"
                                    min="0" name="TechnologyForeignKyat_T" onchange="sumTotalAmtKyat()"
                                    id="totalAmtKyat26" value="{{ $totalEquity->TechnologyForeignKyat }}">
                            </div>
                            <div class="col">
                                <input type="number" class="form-control foreignEquityUS_T" step="any"
                                    min="0" name="TechnologyForeignUS_T"
                                    value="{{ $totalEquity->TechnologyForeignUS }}">
                            </div>
                            <div class="col">
                                <input type="number" class="form-control" disabled id="totalAmtKyat27"
                                    value="{{ $totalEquity->TechnologyLocal + $totalEquity->TechnologyForeignKyat }}">
                            </div>
                        </div>
                        <div class="row mt-1">
                            <div class="col">
                                <label for="">Others where described</label>
                            </div>
                            <div class="col">
                                <input type="number" class="form-control localEquity_T" step="any"
                                    min="0" name="OthersLocal_T" onchange="sumTotalAmtKyat()"
                                    id="totalAmtKyat28" value="{{ $totalEquity->OthersLocal }}">
                            </div>
                            <div class="col">
                                <input type="number" class="form-control foreignEquityKyat_T" step="any"
                                    min="0" name="OthersForeignKyat_T" onchange="sumTotalAmtKyat()"
                                    id="totalAmtKyat29" value="{{ $totalEquity->OthersForeignKyat }}">
                            </div>
                            <div class="col">
                                <input type="number" class="form-control foreignEquityUS_T" step="any"
                                    min="0" name="OthersForeignUS_T"
                                    value="{{ $totalEquity->OthersForeignUS }}">
                            </div>
                            <div class="col">
                                <input type="number" class="form-control" disabled id="totalAmtKyat30"
                                    value="{{ $totalEquity->OthersLocal + $totalEquity->OthersForeignKyat }}">
                            </div>
                        </div>
                        <div class="row mt-1">
                            <div class="col">
                                <label for="">Total</label>
                            </div>
                            <div class="col">
                                <input type="number" class="form-control totalLocalEquity_T" readonly
                                    name="TotalLocal_T" value="{{ $totalEquity->TotalLocal }}">
                            </div>
                            <div class="col">
                                <input type="number" class="form-control totalForeignEquityK_T" readonly
                                    name="TotalForeignKyat_T" value="{{ $totalEquity->TotalForeignKyat }}">
                            </div>
                            <div class="col">
                                <input type="number" class="form-control totalForeignEquityUS_T" readonly
                                    name="TotalForeignUS_T" value="{{ $totalEquity->TotalForeignUS }}">
                            </div>
                            <div class="col">
                                <input type="number" class="form-control" readonly name="TotalAmount_T"
                                    id="totalAmtKyat31" value="{{ $totalEquity->TotalAmount }}">
                            </div>
                        </div>
                    </div>
                    <!-- From 2 End----------------------------------------------------------------------------------- -->


                    <!-- From 3 Start----------------------------------------------------------------------------------- -->
                    <div class="tabcontent mt-3">
                        <div class="row">
                            <p for="" style="font-weight:bold;text-decoration:underline;"><span
                                    class="eng">Loan</span><span class="mm">ချေးငွေရယူခြင်း</span></p>
                            <div class="col-3">

                            </div>
                            <div class="col-3" style="text-align:center;">
                                <label for="">Loan to be acquired as per initial proposal </label>
                            </div>
                            <div class="col-3" style="text-align:center;">
                                <label for="">Loan acquired up to end of , 20 </label>
                            </div>
                            <div class="col-3" style="text-align:center;">
                                <label for="">Debt payment up to end….* of , 20 </label>
                            </div>
                        </div>

                        <div class="row mt-2">
                            <div class="col-3" style="text-align:center;">
                                <label for="">Local Principal</label>
                            </div>
                            <div class="col-3" style="text-align:center;">
                                <input type="number" step="any" min="0" name="ProposalLoanPrincipal"
                                    class="form-control" value="{{ $annualLoan->ProposalLoanPrincipal }}">
                            </div>
                            <div class="col-3" style="text-align:center;">
                                <input type="number" step="any" min="0" name="FiscalYearLoanPrincipal"
                                    class="form-control" value="{{ $annualLoan->FiscalYearLoanPrincipal }}">
                            </div>
                            <div class="col-3" style="text-align:center;">
                                <input type="number" step="any" min="0" name="DebtLoanPrincipal"
                                    class="form-control" value="{{ $annualLoan->DebtLoanPrincipal }}">
                            </div>
                        </div>


                        <div class="row mt-2">
                            <div class="col-3" style="text-align:center;">
                                <label for="">Local Interest</label>
                            </div>
                            <div class="col-3" style="text-align:center;">
                                <input type="number" step="any" min="0" name="ProposalLoanInterest"
                                    class="form-control" value="{{ $annualLoan->ProposalLoanInterest }}">
                            </div>
                            <div class="col-3" style="text-align:center;">
                                <input type="number" step="any" min="0" name="FiscalYearLoanInterest"
                                    class="form-control" value="{{ $annualLoan->FiscalYearLoanInterest }}">
                            </div>
                            <div class="col-3" style="text-align:center;">
                                <input type="number" step="any" min="0" name="DebtLoanInterest"
                                    class="form-control" value="{{ $annualLoan->DebtLoanInterest }}">
                            </div>
                        </div>

                        <div class="row mt-2">
                            <div class="col-3" style="text-align:center;">
                                <label for="">Foreign Principal</label>
                            </div>
                            <div class="col-3" style="text-align:center;">
                                <input type="number" step="any" min="0" name="ProposalForeignPrincipal"
                                    class="form-control" value="{{ $annualLoan->ProposalForeignPrincipal }}">
                            </div>
                            <div class="col-3" style="text-align:center;">
                                <input type="number" step="any" min="0"
                                    name="FiscalYearForeignPrincipal" class="form-control"
                                    value="{{ $annualLoan->FiscalYearForeignPrincipal }}">
                            </div>
                            <div class="col-3" style="text-align:center;">
                                <input type="number" step="any" min="0" name="DebtForeignPrincipal"
                                    class="form-control" value="{{ $annualLoan->DebtForeignPrincipal }}">
                            </div>
                        </div>
                        <div class="row mt-2">
                            <div class="col-3" style="text-align:center;">
                                <label for="">Foreign Interest(Rate)</label>
                            </div>
                            <div class="col-3" style="text-align:center;">
                                <input type="number" step="any" min="0" name="ProposalForeignInterest"
                                    class="form-control" value="{{ $annualLoan->ProposalForeignInterest }}">
                            </div>
                            <div class="col-3" style="text-align:center;">
                                <input type="number" step="any" min="0" name="FiscalYearForeignInterest"
                                    class="form-control" value="{{ $annualLoan->FiscalYearForeignInterest }}">
                            </div>
                            <div class="col-3" style="text-align:center;">
                                <input type="number" step="any" min="0" name="DebtForeignInterest"
                                    class="form-control" value="{{ $annualLoan->DebtForeignInterest }}">
                            </div>
                        </div>

                        <p style="color:red;margin-left:26%;margin-top:10px;"><span>Note- * To specify yearly payment for
                                cash or the value of machines separately.</span></p>
                    </div>



                    <!-- From 3 End----------------------------------------------------------------------------------- -->

                    <!-- From 4 Start----------------------------------------------------------------------------------- -->
                    <div class="tabcontent mt-3" id="FormFour">
                        <p for="" style="font-weight:bold;text-decoration:underline;"><span class="eng">
                                Receipt from Operation
                            </span><span class="mm">ဆောင်ရွက်မှုမှရငွေ</span></p>
                        <div class="row">

                            <div class="col">

                            </div>

                            <div class="col">
                                <div class="row mb-3">
                                    <div class="col-6">
                                        <label for="">From</label>
                                        <input type="date" class="form-control" name="LastYearStart_C"
                                            value="{{ $constructionReceipt->LastYearStart }}">
                                    </div>
                                    <div class="col-6">
                                        <label for="">To</label>
                                        <input type="date" class="form-control" name="LastYearEnd_C"
                                            value="{{ $constructionReceipt->LastYearEnd }}">
                                    </div>
                                </div>
                                <hr>
                            </div>

                            <div class="col">
                                <div class="row mb-3">
                                    <div class="col-6">
                                        <label for="">From</label>
                                        <input type="date" class="form-control currentDateStart"
                                            name="CurrentYearStart_C" readonly>
                                    </div>
                                    <div class="col-6">
                                        <label for="">To</label>
                                        <input type="date" class="form-control currentDateEnd"
                                            name="CurrentYearEnd_C" readonly>
                                    </div>
                                </div>
                                <hr>
                            </div>

                            <div class="col">
                                <div class="row mb-3">
                                    <div class="col-6">
                                        <label for="">(Estemate)From</label>
                                        <input type="date" class="form-control" name="EstimatedYearStart_C"
                                            value="{{ $constructionReceipt->EstimatedYearStart }}">
                                    </div>
                                    <div class="col-6">
                                        <label for="">(Estemate)To</label>
                                        <input type="date" class="form-control" name="EstimatedYearEnd_C"
                                            value="{{ $constructionReceipt->EstimatedYearEnd }}">
                                    </div>
                                </div>
                                <hr>
                            </div>
                        </div>

                        <div class="row">

                            <div class="col">
                                <label for="">Income of charges for land use</label>
                            </div>

                            <div class="col">
                                <input type="number" step="any" min="0" name="LastYearLandUse_C"
                                    class="form-control" value="{{ $constructionReceipt->LastYearLandUse }}">
                            </div>

                            <div class="col">
                                <input type="number" step="any" min="0" name="CurrentLandUse_C"
                                    class="form-control" value="{{ $constructionReceipt->CurrentLandUse }}">
                            </div>


                            <div class="col">
                                <input type="number" step="any" min="0" name="EstimatedLandUse_C"
                                    class="form-control" value="{{ $constructionReceipt->EstimatedLandUse }}">
                            </div>
                        </div>

                        <div class="row mt-3">

                            <div class="col">
                                <label for="">Charges for vehicle(Under 1 ton)</label>
                            </div>


                            <div class="col">
                                <input type="number" step="any" min="0" name="LastYearVehicle_C"
                                    class="form-control" value="{{ $constructionReceipt->LastYearVehicle }}">
                            </div>

                            <div class="col">
                                <input type="number" step="any" min="0" name="CurrentVehicle_C"
                                    class="form-control" value="{{ $constructionReceipt->CurrentVehicle }}">
                            </div>

                            <div class="col">
                                <input type="number" step="any" min="0" name="EstimatedVehicle_C"
                                    class="form-control" value="{{ $constructionReceipt->EstimatedVehicle }}">
                            </div>
                        </div>

                        <div class="row mt-3">

                            <div class="col">
                                <label for=""> Charges for Vechile (Medium)( 1 ton and 2/3/4 ton) </label>
                            </div>

                            <div class="col">
                                <input type="number" step="any" min="0" name="LastYearVehicleMedium_C"
                                    class="form-control" value="{{ $constructionReceipt->LastYearVehicleMedium }}">
                            </div>


                            <div class="col">
                                <input type="number" step="any" min="0" name="CurrentVehicleMedium_C"
                                    class="form-control" value="{{ $constructionReceipt->CurrentVehicleMedium }}">
                            </div>

                            <div class="col">
                                <input type="number" step="any" min="0" name="EstimatedVehicleMedium_C"
                                    class="form-control" value="{{ $constructionReceipt->EstimatedVehicleMedium }}">
                            </div>
                        </div>

                        <div class="row mt-3">

                            <div class="col">
                                <label for="">Charges for Passenger Bus (Large) </label>
                            </div>


                            <div class="col">
                                <input type="number" step="any" min="0" name="LastYearPessengerBus_C"
                                    class="form-control" value="{{ $constructionReceipt->LastYearPessengerBus }}">
                            </div>

                            <div class="col">
                                <input type="number" step="any" min="0" name="CurrentPessengerBus_C"
                                    class="form-control" value="{{ $constructionReceipt->CurrentPessengerBus }}">
                            </div>

                            <div class="col">
                                <input type="number" step="any" min="0" name="EstimatedPessengerBus_C"
                                    class="form-control" value="{{ $constructionReceipt->EstimatedPessengerBus }}">
                            </div>
                        </div>

                        <div class="row mt-3">

                            <div class="col">
                                <label for="">Charges for Truck Car (Medium) (Up to10 ton)</label>
                            </div>


                            <div class="col">
                                <input type="number" step="any" min="0" name="LastYearTruckMedium_C"
                                    class="form-control" value="{{ $constructionReceipt->LastYearTruckMedium }}">
                            </div>

                            <div class="col">
                                <input type="number" step="any" min="0" name="CurrentTruckMedium_C"
                                    class="form-control" value="{{ $constructionReceipt->CurrentTruckMedium }}">
                            </div>

                            <div class="col">
                                <input type="number" step="any" min="0" name="EstimatedTruckMedium_C"
                                    class="form-control" value="{{ $constructionReceipt->EstimatedTruckMedium }}">
                            </div>
                        </div>

                        <div class="row mt-3">

                            <div class="col">
                                <label for="">Charges for Truck Car (Up to 20 ton)</label>
                            </div>


                            <div class="col">
                                <input type="number" step="any" min="0" name="LastYearTruckLarge_C"
                                    class="form-control" value="{{ $constructionReceipt->LastYearTruckLarge }}">
                            </div>

                            <div class="col">
                                <input type="number" step="any" min="0" name="CurrentTruckLarge_C"
                                    class="form-control" value="{{ $constructionReceipt->CurrentTruckLarge }}">
                            </div>

                            <div class="col">
                                <input type="number" step="any" min="0" name="EstimatedTruckLarge_C"
                                    class="form-control" value="{{ $constructionReceipt->EstimatedTruckLarge }}">
                            </div>
                        </div>

                        <div class="row mt-3">

                            <div class="col">
                                <label for="">Charge of use of Bridge</label>
                            </div>


                            <div class="col">
                                <input type="number" step="any" min="0" name="LastYearBridgeUse_C"
                                    class="form-control" value="{{ $constructionReceipt->LastYearBridgeUse }}">
                            </div>

                            <div class="col">
                                <input type="number" step="any" min="0" name="CurrentBridgeUse_C"
                                    class="form-control" value="{{ $constructionReceipt->CurrentBridgeUse }}">
                            </div>

                            <div class="col">
                                <input type="number" step="any" min="0" name="EstimatedBridgeUse_C"
                                    class="form-control" value="{{ $constructionReceipt->EstimatedBridgeUse }}">
                            </div>
                        </div>

                        <div class="row mt-3">

                            <div class="col">
                                <label for="">Income from Others</label>
                            </div>

                            <div class="col">
                                <input type="number" step="any" min="0" name="LastYearIncome_C"
                                    class="form-control" value="{{ $constructionReceipt->LastYearIncome }}">
                            </div>


                            <div class="col">
                                <input type="number" step="any" min="0" name="CurrentIncome_C"
                                    class="form-control" value="{{ $constructionReceipt->CurrentIncome }}">
                            </div>

                            <div class="col">
                                <input type="number" step="any" min="0" name="EstimatedIncome_C"
                                    class="form-control" value="{{ $constructionReceipt->EstimatedIncome }}">
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col">
                                <label for="">Others where described </label>
                            </div>
                            <div class="col">
                                <input type="number" step="any" min="0" name="LastYearOthers_C"
                                    class="form-control" value="{{ $constructionReceipt->LastYearOthers }}">
                            </div>

                            <div class="col">
                                <input type="number" step="any" min="0" name="CurrentOthers_C"
                                    class="form-control" value="{{ $constructionReceipt->CurrentOthers }}">
                            </div>

                            <div class="col">
                                <input type="number" step="any" min="0" name="EstimatedOthers_C"
                                    class="form-control" value="{{ $constructionReceipt->EstimatedOthers }}">
                            </div>
                        </div>
                        <p style="color:red;margin-left:26%;margin-top:10px;"><span>Note: *To fill up the relevant facts
                                according to type of business</span></p>

                    </div>
                    <!-- From 4 End----------------------------------------------------------------------------------- -->

                    <!-- Form 4 (Hotel And Tourism) Start------------------------------------------------------------------------->
                    <div class="tabcontent mt-3" id="HotelAndTourismFour">
                        <p>4(Hotel And Tourism)</p>
                        <p for="" style="font-weight:bold;text-decoration:underline;"><span class="eng">
                                Receipt from Operation
                            </span><span class="mm">ဆောင်ရွက်မှုမှရငွေ</span></p>
                        <div class="row">

                            <div class="col">

                            </div>

                            <div class="col">
                                <div class="row mb-3">
                                    <div class="col-6">
                                        <label for="">From</label>
                                        <input type="date" class="form-control" name="LastYearStart_H"
                                            value="{{ $hotelReceipt->LastYearStart }}">
                                    </div>
                                    <div class="col-6">
                                        <label for="">To</label>
                                        <input type="date" class="form-control" name="LastYearEnd_H"
                                            value="{{ $hotelReceipt->LastYearEnd }}">
                                    </div>
                                </div>
                                <hr>
                            </div>

                            <div class="col">
                                <div class="row mb-3">
                                    <div class="col-6">
                                        <label for="">From</label>
                                        <input type="date" class="form-control currentDateStart"
                                            name="CurrentYearStart_H" readonly>
                                    </div>
                                    <div class="col-6">
                                        <label for="">To</label>
                                        <input type="date" class="form-control currentDateEnd"
                                            name="CurrentYearEnd_H" readonly>
                                    </div>
                                </div>
                                <hr>
                            </div>

                            <div class="col">
                                <div class="row mb-3">
                                    <div class="col-6">
                                        <label for="">(Estemate)From</label>
                                        <input type="date" class="form-control" name="EstimatedYearStart_H"
                                            value="{{ $hotelReceipt->EstimatedYearStart }}">
                                    </div>
                                    <div class="col-6">
                                        <label for="">(Estemate)To</label>
                                        <input type="date" class="form-control" name="EstimatedYearEnd_H"
                                            value="{{ $hotelReceipt->EstimatedYearEnd }}">
                                    </div>
                                </div>
                                <hr>
                            </div>
                        </div>

                        <div class="row">

                            <div class="col">
                                <label for="">Income of Room Rental Fee</label>
                            </div>

                            <div class="col">
                                <input type="number" step="any" min="0" name="LastYearRoomRentFee_H"
                                    class="form-control" value="{{ $hotelReceipt->LastYearRoomRentFee }}">
                            </div>

                            <div class="col">
                                <input type="number" step="any" min="0" name="CurrentRoomRentFee_H"
                                    class="form-control" value="{{ $hotelReceipt->CurrentRoomRentFee }}">
                            </div>


                            <div class="col">
                                <input type="number" step="any" min="0" name="EstimatedRoomRentFee_H"
                                    class="form-control" value="{{ $hotelReceipt->EstimatedRoomRentFee }}">
                            </div>
                        </div>

                        <div class="row mt-3">

                            <div class="col">
                                <label for="">Income of Food and Beverage (Cost of Sales) </label>
                            </div>


                            <div class="col">
                                <input type="number" step="any" min="0" name="LastYearFoodIncome_H"
                                    class="form-control" value="{{ $hotelReceipt->LastYearFoodIncome }}">
                            </div>

                            <div class="col">
                                <input type="number" step="any" min="0" name="CurrentFoodIncome_H"
                                    class="form-control" value="{{ $hotelReceipt->CurrentFoodIncome }}">
                            </div>

                            <div class="col">
                                <input type="number" step="any" min="0" name="EstimatedFoodIncome_H"
                                    class="form-control" value="{{ $hotelReceipt->EstimatedFoodIncome }}">
                            </div>
                        </div>

                        <div class="row mt-3">

                            <div class="col">
                                <label for="">Income of Car Rental Fee </label>
                            </div>

                            <div class="col">
                                <input type="number" step="any" min="0" name="LastYearCarRentFee_H"
                                    class="form-control" value="{{ $hotelReceipt->LastYearCarRentFee }}">
                            </div>


                            <div class="col">
                                <input type="number" step="any" min="0" name="CurrentCarRentFee_H"
                                    class="form-control" value="{{ $hotelReceipt->CurrentCarRentFee }}">
                            </div>

                            <div class="col">
                                <input type="number" step="any" min="0" name="EstimatedCarRentFee_H"
                                    class="form-control" value="{{ $hotelReceipt->EstimatedCarRentFee }}">
                            </div>
                        </div>

                        <div class="row mt-3">
                            <div class="col">
                                <label for="">Income of Other operation Fees </label>
                            </div>


                            <div class="col">
                                <input type="number" step="any" min="0" name="LastYearOperationFee_H"
                                    class="form-control" value="{{ $hotelReceipt->LastYearOperationFee }}">
                            </div>

                            <div class="col">
                                <input type="number" step="any" min="0" name="CurrentOperationFee_H"
                                    class="form-control" value="{{ $hotelReceipt->CurrentOperationFee }}">
                            </div>

                            <div class="col">
                                <input type="number" step="any" min="0" name="EstimatedOperationFee_H"
                                    class="form-control" value="{{ $hotelReceipt->EstimatedOperationFee }}">
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col">
                                <label for="">Others where described </label>
                            </div>
                            <div class="col">
                                <input type="number" step="any" min="0" name="LastYearOthers_H"
                                    class="form-control" value="{{ $hotelReceipt->LastYearOthers }}">
                            </div>

                            <div class="col">
                                <input type="number" step="any" min="0" name="CurrentOthers_H"
                                    class="form-control" value="{{ $hotelReceipt->CurrentOthers }}">
                            </div>

                            <div class="col">
                                <input type="number" step="any" min="0" name="EstimatedOthers_H"
                                    class="form-control" value="{{ $hotelReceipt->EstimatedOthers }}">
                            </div>
                        </div>

                        <p style="color:red;margin-left:26%;margin-top:10px;"><span>Note: *To fill up the relevant facts
                                according to type of business</span></p>

                    </div>
                    <!-- Form 4 (Manufacturing/ Agriculture / Livestock & Fisheries) End --------------------------------------------------------------------------->

                    <!-- Form 4 Point 1(Oil And Gas) Start --------------------------------------------------------------------------->
                    <div class="tabcontent mt-3" id="ManufacturingFour">
                        <div class="row">
                            <p> 4 Manufacturing/(Oil And Gas)</p>
                            <p for="" style="font-weight:bold;text-decoration:underline;"><span
                                    class="eng">Production <span id="productionEng"></span>
                                </span><span class="mm">ထုတ်လုပ်မှု <span id="productionMM"></span></span></p>
                            <div class="col">

                            </div>
                            <div class="col" style="text-align:center;">
                                <label for="" style="margin-top:30px;">Counting</label>
                            </div>
                            <div class="col OilAndGasFourPointOne" style="text-align:center;">
                                <div class="row">
                                    <div class="row mb-3">
                                        <div class="col-6">
                                            <label for="">From</label>
                                            <input type="date" class="form-control" name="LastYearStart_AO"
                                                value="{{ $oilAgriculture->LastYearStart }}">
                                        </div>
                                        <div class="col-6">
                                            <label for="">To</label>
                                            <input type="date" class="form-control" name="LastYearEnd_AO"
                                                value="{{ $oilAgriculture->LastYearEnd }}">
                                        </div>
                                    </div>
                                    <hr>
                                    <div class="col-6">
                                        <label for="">Qty</label>
                                    </div>
                                    <div class="col-6">
                                        <label for="">Value</label>
                                    </div>
                                </div>
                            </div>
                            <div class="col" style="text-align:center;">
                                <div class="row">
                                    <div class="row mb-3">
                                        <div class="col-6">
                                            <label for="">From</label>
                                            <input type="date" class="form-control currentDateStart"
                                                name="CurrentYearStart_AO" readonly>
                                        </div>
                                        <div class="col-6">
                                            <label for="">To</label>
                                            <input type="date" class="form-control currentDateEnd"
                                                name="CurrentYearEnd_AO" readonly>
                                        </div>
                                    </div>
                                    <hr>
                                    <div class="col-6">
                                        <label for="">Qty</label>
                                    </div>
                                    <div class="col-6">
                                        <label for="">Value</label>
                                    </div>
                                </div>
                            </div>
                            <div class="col" style="text-align:center;">

                                <div class="row">
                                    <div class="row mb-3">
                                        <div class="col-6">
                                            <label for="">From</label>
                                            <input type="date" class="form-control" name="EstimatedYearStart_AO"
                                                value="{{ $oilAgriculture->EstimatedYearStart }}">
                                        </div>
                                        <div class="col-6">
                                            <label for="">To</label>
                                            <input type="date" class="form-control" name="EstimatedYearEnd_AO"
                                                value="{{ $oilAgriculture->EstimatedYearEnd }}">
                                        </div>
                                    </div>
                                    <hr>
                                    <div class="col-6">
                                        <label for="">Qty</label>
                                    </div>
                                    <div class="col-6">
                                        <label for="">Value</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col">
                                <label for="">Total Production </label>
                            </div>
                            <div class="col">
                                <input type="text" class="form-control" name="ProductionCounting"
                                    value="{{ $oilAgriculture->ProductionCounting }}">
                            </div>
                            <div class="col OilAndGasFourPointOne1">
                                <div class="row">
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="LastYearProductionQty" class="form-control"
                                            value="{{ $oilAgriculture->LastYearProductionQty }}">
                                    </div>
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="LastYearProductionAmt" class="form-control"
                                            value="{{ $oilAgriculture->LastYearProductionAmt }}">
                                    </div>
                                </div>
                            </div>
                            <div class="col">

                                <div class="row">
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="CurrentProductionQty" class="form-control"
                                            value="{{ $oilAgriculture->CurrentProductionQty }}">
                                    </div>
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="CurrentProductionAmt" class="form-control"
                                            value="{{ $oilAgriculture->CurrentProductionAmt }}">
                                    </div>
                                </div>
                            </div>
                            <div class="col">

                                <div class="row">
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="EstimatedProductionQty" class="form-control"
                                            value="{{ $oilAgriculture->EstimatedProductionQty }}">
                                    </div>
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="EstimatedProductionAmt" class="form-control"
                                            value="{{ $oilAgriculture->EstimatedProductionAmt }}">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row mt-3">
                            <div class="col">
                                <label for=""> Local Sale (In Kyat) </label>
                            </div>
                            <div class="col">
                                <input type="text" class="form-control" name="SaleCountingKyat"
                                    value="{{ $oilAgriculture->SaleCountingKyat }}">
                            </div>
                            <div class="col OilAndGasFourPointOne2">
                                <div class="row">
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="LastYearSaleQtyKyat" class="form-control"
                                            value="{{ $oilAgriculture->LastYearSaleQtyKyat }}">
                                    </div>
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="LastYearSaleAmtKyat" class="form-control"
                                            value="{{ $oilAgriculture->LastYearSaleAmtKyat }}">
                                    </div>
                                </div>
                            </div>
                            <div class="col">

                                <div class="row">
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="CurrentSaleQtyKyat" class="form-control"
                                            value="{{ $oilAgriculture->CurrentSaleQtyKyat }}">
                                    </div>
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="CurrentSaleAmtKyat" class="form-control"
                                            value="{{ $oilAgriculture->CurrentSaleAmtKyat }}">
                                    </div>
                                </div>
                            </div>
                            <div class="col">

                                <div class="row">
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="EstimatedSaleQtyKyat" class="form-control"
                                            value="{{ $oilAgriculture->EstimatedSaleQtyKyat }}">
                                    </div>
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="EstimatedSaleAmtKyat" class="form-control"
                                            value="{{ $oilAgriculture->EstimatedSaleAmtKyat }}">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row mt-3">
                            <div class="col">
                                <label for="">Local Sale in US$ (in equivalent Kyat) </label>
                            </div>
                            <div class="col">
                                <input type="text" class="form-control" name="SaleCountingUS"
                                    value="{{ $oilAgriculture->SaleCountingUS }}">
                            </div>
                            <div class="col OilAndGasFourPointOne3">

                                <div class="row">
                                    <div class="col-6">
                                        <input type="number" step="any" min="0" name="LastYearSaleQtyUS"
                                            class="form-control" value="{{ $oilAgriculture->LastYearSaleQtyUS }}">
                                    </div>
                                    <div class="col-6">
                                        <input type="number" step="any" min="0" name="LastYearSaleAmtUS"
                                            class="form-control" value="{{ $oilAgriculture->LastYearSaleAmtUS }}">
                                    </div>
                                </div>
                            </div>
                            <div class="col">
                                <div class="row">
                                    <div class="col-6">
                                        <input type="number" step="any" min="0" name="CurrentSaleQtyUS"
                                            class="form-control" value="{{ $oilAgriculture->CurrentSaleQtyUS }}">
                                    </div>
                                    <div class="col-6">
                                        <input type="number" step="any" min="0" name="CurrentSaleAmtUS"
                                            class="form-control" value="{{ $oilAgriculture->CurrentSaleAmtUS }}">
                                    </div>
                                </div>
                            </div>
                            <div class="col">

                                <div class="row">
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="EstimatedSaleQtyUS" class="form-control"
                                            value="{{ $oilAgriculture->EstimatedSaleQtyUS }}">
                                    </div>
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="EstimatedSaleAmtUS" class="form-control"
                                            value="{{ $oilAgriculture->EstimatedSaleAmtUS }}">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row mt-3">
                            <div class="col">
                                <label for=""> Export in US$ (in equivalent Kyat)</label>
                            </div>
                            <div class="col">
                                <input type="text" class="form-control" name="ExportCounting"
                                    value="{{ $oilAgriculture->ExportCounting }}">
                            </div>
                            <div class="col OilAndGasFourPointOne4">

                                <div class="row">
                                    <div class="col-6">
                                        <input type="number" step="any" min="0" name="LastYearExportQty"
                                            class="form-control" value="{{ $oilAgriculture->LastYearExportQty }}">
                                    </div>
                                    <div class="col-6">
                                        <input type="number" step="any" min="0" name="LastYearExportAmt"
                                            class="form-control" value="{{ $oilAgriculture->LastYearExportAmt }}">
                                    </div>
                                </div>
                            </div>
                            <div class="col">
                                <div class="row">
                                    <div class="col-6">
                                        <input type="number" step="any" min="0" name="CurrentExportQty"
                                            class="form-control" value="{{ $oilAgriculture->CurrentExportQty }}">
                                    </div>
                                    <div class="col-6">
                                        <input type="number" step="any" min="0" name="CurrentExportAmt"
                                            class="form-control" value="{{ $oilAgriculture->CurrentExportAmt }}">
                                    </div>
                                </div>
                            </div>
                            <div class="col">

                                <div class="row">
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="EstimatedExportQty" class="form-control"
                                            value="{{ $oilAgriculture->EstimatedExportQty }}">
                                    </div>
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="EstimatedExportAmt" class="form-control"
                                            value="{{ $oilAgriculture->EstimatedExportAmt }}">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Form 4 Point 1(Oil And Gas) End --------------------------------------------------------------------------->

                    <!-- Form 4 Point 2(Oil And Gas) Start --------------------------------------------------------------------------->
                    <div class="tabcontent mt-3" id="OilAndGasFourPointTwo">
                        <div class="row">
                            <p> 4.2 (Oil And Gas)</p>
                            <p for="" style="font-weight:bold;text-decoration:underline;"><span
                                    class="eng">Production
                                    (Electricity)
                                </span><span class="mm">ထုတ်လုပ်မှု (လျှပ်စစ်)</span></p>
                            <div class="col">

                            </div>
                            <div class="col" style="text-align:center;">
                                <label for="" style="margin-top:30px;">Counting (Kilowatt (Total Hours in
                                    million))</label>
                            </div>
                            <div class="col" style="text-align:center;">
                                <div class="row">
                                    <div class="row mb-3">
                                        <div class="col-6">
                                            <label for="">From</label>
                                            <input type="date" class="form-control" name="LastYearStart_E"
                                                value="{{ $electricProduct->LastYearStart }}">
                                        </div>
                                        <div class="col-6">
                                            <label for="">To</label>
                                            <input type="date" class="form-control" name="LastYearEnd_E"
                                                value="{{ $electricProduct->LastYearEnd }}">
                                        </div>
                                    </div>
                                    <hr>
                                    <div class="col-6">
                                        <label for="">Qty</label>
                                    </div>
                                    <div class="col-6">
                                        <label for="">Value</label>
                                    </div>
                                </div>
                            </div>
                            <div class="col" style="text-align:center;">
                                <div class="row">
                                    <div class="row mb-3">
                                        <div class="col-6">
                                            <label for="">From</label>
                                            <input type="date" class="form-control currentDateStart"
                                                name="CurrentYearStart_E" readonly>
                                        </div>
                                        <div class="col-6">
                                            <label for="">To</label>
                                            <input type="date" class="form-control currentDateEnd"
                                                name="CurrentYearEnd_E" readonly>
                                        </div>
                                    </div>
                                    <hr>
                                    <div class="col-6">
                                        <label for="">Qty</label>
                                    </div>
                                    <div class="col-6">
                                        <label for="">Value</label>
                                    </div>
                                </div>
                            </div>
                            <div class="col" style="text-align:center;">

                                <div class="row">
                                    <div class="row mb-3">
                                        <div class="col-6">
                                            <label for="">From</label>
                                            <input type="date" class="form-control" name="EstimatedYearStart_E"
                                                value="{{ $electricProduct->EstimatedYearStart }}">
                                        </div>
                                        <div class="col-6">
                                            <label for="">To</label>
                                            <input type="date" class="form-control" name="EstimatedYearEnd_E"
                                                value="{{ $electricProduct->EstimatedYearEnd }}">
                                        </div>
                                    </div>
                                    <hr>
                                    <div class="col-6">
                                        <label for="">Qty</label>
                                    </div>
                                    <div class="col-6">
                                        <label for="">Value</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col">
                                <label for="">Amount of Electricity Produced</label>
                            </div>
                            <div class="col">
                                <input type="text" class="form-control" name="AmtofElecCounting"
                                    value="{{ $electricProduct->AmtofElecCounting }}">
                            </div>
                            <div class="col">
                                <div class="row">
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="LastYearAmtofElecQty" class="form-control"
                                            value="{{ $electricProduct->LastYearAmtofElecQty }}">
                                    </div>
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="LastYearAmtofElecAmt" class="form-control"
                                            value="{{ $electricProduct->LastYearAmtofElecAmt }}">
                                    </div>
                                </div>
                            </div>
                            <div class="col">

                                <div class="row">
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="CurrentAmtofElecQty" class="form-control"
                                            value="{{ $electricProduct->CurrentAmtofElecQty }}">
                                    </div>
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="CurrentAmtofElecAmt" class="form-control"
                                            value="{{ $electricProduct->CurrentAmtofElecAmt }}">
                                    </div>
                                </div>
                            </div>
                            <div class="col">

                                <div class="row">
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="EstimatedAmtofElecQty" class="form-control"
                                            value="{{ $electricProduct->EstimatedAmtofElecQty }}">
                                    </div>
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="EstimatedAmtofElecAmt" class="form-control"
                                            value="{{ $electricProduct->EstimatedAmtofElecAmt }}">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row mt-3">
                            <div class="col">
                                <label for="">The Loss in Production </label>
                            </div>
                            <div class="col">
                                <input type="text" class="form-control" name="LossInProductCounting"
                                    value="{{ $electricProduct->LossInProductCounting }}">
                            </div>
                            <div class="col">
                                <div class="row">
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="LastYearLossInProductQty" class="form-control"
                                            value="{{ $electricProduct->LastYearLossInProductQty }}">
                                    </div>
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="LastYearLossInProductAmt" class="form-control"
                                            value="{{ $electricProduct->LastYearLossInProductAmt }}">
                                    </div>
                                </div>
                            </div>
                            <div class="col">

                                <div class="row">
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="CurrentLossInProductQty" class="form-control"
                                            value="{{ $electricProduct->CurrentLossInProductQty }}">
                                    </div>
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="CurrentLossInProductAmt" class="form-control"
                                            value="{{ $electricProduct->CurrentLossInProductAmt }}">
                                    </div>
                                </div>
                            </div>
                            <div class="col">

                                <div class="row">
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="EstimatedLossInProductQty" class="form-control"
                                            value="{{ $electricProduct->EstimatedLossInProductQty }}">
                                    </div>
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="EstimatedLossInProductAmt" class="form-control"
                                            value="{{ $electricProduct->EstimatedLossInProductAmt }}">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row mt-3">
                            <div class="col">
                                <label for="">Emission and the amount of electricity for organization</label>
                            </div>
                            <div class="col">
                                <input type="text" class="form-control" name="EmissionOfElecCounting"
                                    value="{{ $electricProduct->EmissionOfElecCounting }}">
                            </div>
                            <div class="col">

                                <div class="row">
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="LastYearEmissionOfElecQty" class="form-control"
                                            value="{{ $electricProduct->LastYearEmissionOfElecQty }}">
                                    </div>
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="LastYearEmissionOfElecAmt" class="form-control"
                                            value="{{ $electricProduct->LastYearEmissionOfElecAmt }}">
                                    </div>
                                </div>
                            </div>
                            <div class="col">
                                <div class="row">
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="CurrentEmissionOfElecQty" class="form-control"
                                            value="{{ $electricProduct->CurrentEmissionOfElecQty }}">
                                    </div>
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="CurrentEmissionOfElecAmt" class="form-control"
                                            value="{{ $electricProduct->CurrentEmissionOfElecAmt }}">
                                    </div>
                                </div>
                            </div>
                            <div class="col">

                                <div class="row">
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="EstimatedEmissionOfElecQty" class="form-control"
                                            value="{{ $electricProduct->EstimatedEmissionOfElecQty }}">
                                    </div>
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="EstimatedEmissionOfElecAmt" class="form-control"
                                            value="{{ $electricProduct->EstimatedEmissionOfElecAmt }}">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row mt-3">
                            <div class="col">
                                <label for=""> The Amount of Electricity for Sale for utility of governmental
                                    orgination</label>
                            </div>
                            <div class="col">
                                <input type="text" class="form-control" style="padding: 20px 0px;"
                                    name="AmtOfElecGovCounting" value="{{ $electricProduct->AmtOfElecGovCounting }}">
                            </div>
                            <div class="col">

                                <div class="row">
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="LastYearAmtOfElecGovQty" class="form-control"
                                            style="padding: 20px 0px;"
                                            value="{{ $electricProduct->LastYearAmtOfElecGovQty }}">
                                    </div>
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="LastYearAmtOfElecGovAmt" class="form-control"
                                            style="padding: 20px 0px;"
                                            value="{{ $electricProduct->LastYearAmtOfElecGovAmt }}">
                                    </div>
                                </div>
                            </div>
                            <div class="col">
                                <div class="row">
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="CurrentAmtOfElecGovQty" class="form-control"
                                            style="padding: 20px 0px;"
                                            value="{{ $electricProduct->CurrentAmtOfElecGovQty }}">
                                    </div>
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="CurrentAmtOfElecGovAmt" class="form-control"
                                            style="padding: 20px 0px;"
                                            value="{{ $electricProduct->CurrentAmtOfElecGovAmt }}">
                                    </div>
                                </div>
                            </div>
                            <div class="col">

                                <div class="row">
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="EstimatedAmtOfElecGovQty" class="form-control"
                                            style="padding: 20px 0px;"
                                            value="{{ $electricProduct->EstimatedAmtOfElecGovQty }}">
                                    </div>
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="EstimatedAmtOfElecGovAmt" class="form-control"
                                            style="padding: 20px 0px;"
                                            value="{{ $electricProduct->EstimatedAmtOfElecGovAmt }}">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row mt-3">
                            <div class="col">
                                <label for=""> The Amount of Electricity for Sale for public utility </label>
                            </div>
                            <div class="col">
                                <input type="text" class="form-control" style="padding: 10px 0px;"
                                    name="AmtOfElecPublicCounting"
                                    value="{{ $electricProduct->AmtOfElecPublicCounting }}">
                            </div>
                            <div class="col">

                                <div class="row">
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="LastYearAmtOfElecPublicQty" class="form-control"
                                            style="padding: 10px 0px;"
                                            value="{{ $electricProduct->LastYearAmtOfElecPublicQty }}">
                                    </div>
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="LastYearAmtOfElecPublicAmt" class="form-control"
                                            style="padding: 10px 0px;"
                                            value="{{ $electricProduct->LastYearAmtOfElecPublicAmt }}">
                                    </div>
                                </div>
                            </div>
                            <div class="col">
                                <div class="row">
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="CurrentAmtOfElecPublicQty" class="form-control"
                                            style="padding: 10px 0px;"
                                            value="{{ $electricProduct->CurrentAmtOfElecPublicQty }}">
                                    </div>
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="CurrentAmtOfElecPublicAmt" class="form-control"
                                            style="padding: 10px 0px;"
                                            value="{{ $electricProduct->CurrentAmtOfElecPublicAmt }}">
                                    </div>
                                </div>
                            </div>
                            <div class="col">

                                <div class="row">
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="EstimatedAmtOfElecPublicQty" class="form-control"
                                            style="padding: 10px 0px;"
                                            value="{{ $electricProduct->EstimatedAmtOfElecPublicQty }}">
                                    </div>
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="EstimatedAmtOfElecPublicAmt" class="form-control"
                                            style="padding: 10px 0px;"
                                            value="{{ $electricProduct->EstimatedAmtOfElecPublicAmt }}">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row mt-3">
                            <div class="col">
                                <label for=""> The Amount of Electricity for utility of staff/retired
                                    staff</label>
                            </div>
                            <div class="col">
                                <input type="text" class="form-control" style="padding: 10px 0px;"
                                    name="AmtOfElecStaffCounting"
                                    value="{{ $electricProduct->AmtOfElecStaffCounting }}">
                            </div>
                            <div class="col">

                                <div class="row">
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="LastYearAmtOfElecStaffQty" class="form-control"
                                            style="padding: 10px 0px;"
                                            value="{{ $electricProduct->LastYearAmtOfElecStaffQty }}">
                                    </div>
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="LastYearAmtOfElecStaffAmt" class="form-control"
                                            style="padding: 10px 0px;"
                                            value="{{ $electricProduct->LastYearAmtOfElecStaffAmt }}">
                                    </div>
                                </div>
                            </div>
                            <div class="col">
                                <div class="row">
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="CurrentAmtOfElecStaffQty" class="form-control"
                                            style="padding: 10px 0px;"
                                            value="{{ $electricProduct->CurrentAmtOfElecStaffQty }}">
                                    </div>
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="CurrentAmtOfElecStaffAmt" class="form-control"
                                            style="padding: 10px 0px;"
                                            value="{{ $electricProduct->CurrentAmtOfElecStaffAmt }}">
                                    </div>
                                </div>
                            </div>
                            <div class="col">

                                <div class="row">
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="EstimatedAmtOfElecStaffQty" class="form-control"
                                            style="padding: 10px 0px;"
                                            value="{{ $electricProduct->EstimatedAmtOfElecStaffQty }}">
                                    </div>
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="EstimatedAmtOfElecStaffAmt" class="form-control"
                                            style="padding: 10px 0px;"
                                            value="{{ $electricProduct->EstimatedAmtOfElecStaffAmt }}">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row mt-3">
                            <div class="col">
                                <label for=""> The Amount of Electricity for Commercial use</label>
                            </div>
                            <div class="col">
                                <input type="text" class="form-control" style="padding: 10px 0px;"
                                    name="AmtOfElecCommercialCounting"
                                    value="{{ $electricProduct->AmtOfElecCommercialCounting }}">
                            </div>
                            <div class="col">

                                <div class="row">
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="LastYearAmtOfElecCommercialQty" class="form-control"
                                            style="padding: 10px 0px;"
                                            value="{{ $electricProduct->LastYearAmtOfElecCommercialQty }}">
                                    </div>
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="LastYearAmtOfElecCommercialAmt" class="form-control"
                                            style="padding: 10px 0px;"
                                            value="{{ $electricProduct->LastYearAmtOfElecCommercialAmt }}">
                                    </div>
                                </div>
                            </div>
                            <div class="col">
                                <div class="row">
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="CurrentAmtOfElecCommercialQty" class="form-control"
                                            style="padding: 10px 0px;"
                                            value="{{ $electricProduct->CurrentAmtOfElecCommercialQty }}">
                                    </div>
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="CurrentAmtOfElecCommercialAmt" class="form-control"
                                            style="padding: 10px 0px;"
                                            value="{{ $electricProduct->CurrentAmtOfElecCommercialAmt }}">
                                    </div>
                                </div>
                            </div>
                            <div class="col">

                                <div class="row">
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="EstimatedAmtOfElecCommercialQty" class="form-control"
                                            style="padding: 10px 0px;"
                                            value="{{ $electricProduct->EstimatedAmtOfElecCommercialQty }}">
                                    </div>
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="EstimatedAmtOfElecCommercialAmt" class="form-control"
                                            style="padding: 10px 0px;"
                                            value="{{ $electricProduct->EstimatedAmtOfElecCommercialAmt }}">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Form 4 Point 2(Oil And Gas) End --------------------------------------------------------------------------->




                    <!-- From 5 Start----------------------------------------------------------------------------------- -->
                    <div class="tabcontent mt-3">
                        <div class="row">
                            <p for="" style="font-weight:bold;text-decoration:underline;"><span
                                    class="eng"> Cost of Operation
                                </span><span class="mm">ဆောင်ရွက်မှုကုန်ကျစရိတ်များ</span></p>
                            <div class="col">

                            </div>

                            <div class="col">
                                <div class="row mb-3">
                                    <div class="col-6">
                                        <label for="">From</label>
                                        <input type="date" class="form-control" name="LastYearStart_Cost"
                                            value="{{ $costOfOperation->LastYearStart }}">
                                    </div>
                                    <div class="col-6">
                                        <label for="">To</label>
                                        <input type="date" class="form-control" name="LastYearEnd_Cost"
                                            value="{{ $costOfOperation->LastYearEnd }}">
                                    </div>
                                </div>
                                <hr>
                            </div>

                            <div class="col">
                                <div class="row mb-3">
                                    <div class="col-6">
                                        <label for="">From</label>
                                        <input type="date" class="form-control currentDateStart"
                                            name="CurrentYearStart_Cost" readonly>
                                    </div>
                                    <div class="col-6">
                                        <label for="">To</label>
                                        <input type="date" class="form-control currentDateEnd"
                                            name="CurrentYearEnd_Cost" readonly>
                                    </div>
                                </div>
                                <hr>
                            </div>

                            <div class="col">
                                <div class="row mb-3">
                                    <div class="col-6">
                                        <label for="">(Estimate)From</label>
                                        <input type="date" class="form-control" name="EstimatedYearStart_Cost"
                                            value="{{ $costOfOperation->EstimatedYearStart }}">
                                    </div>
                                    <div class="col-6">
                                        <label for="">(Estimate)To</label>
                                        <input type="date" class="form-control" name="EstimatedYearEnd_Cost"
                                            value="{{ $costOfOperation->EstimatedYearEnd }}">
                                    </div>
                                </div>
                                <hr>
                            </div>

                        </div>


                        <div class="row">
                            <div class="col">

                            </div>

                            <div class="col">
                                <div class="row mb-3">
                                    <div class="col-6" style="text-align: center;">
                                        <label for="">Local(Kyat)</label>
                                    </div>
                                    <div class="col-6" style="text-align: center;">
                                        <label for="">US$</label>
                                    </div>
                                </div>
                            </div>

                            <div class="col">
                                <div class="row mb-3">
                                    <div class="col-6" style="text-align: center;">
                                        <label for="">Local(Kyat)</label>
                                    </div>
                                    <div class="col-6" style="text-align: center;">
                                        <label for="">US$</label>
                                    </div>
                                </div>
                            </div>

                            <div class="col">
                                <div class="row mb-3">
                                    <div class="col-6" style="text-align: center;">
                                        <label for="">Local(Kyat)</label>
                                    </div>
                                    <div class="col-6" style="text-align: center;">
                                        <label for="">US$</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div id="construction">
                            <div class="row">
                                <div class="col">
                                    <label for="">Maintenance Cost</label>
                                </div>

                                <div class="col">
                                    <div class="row mb-3">
                                        <div class="col-6">
                                            <input type="number" step="any" min="0"
                                                name="LastYearMaintenceCostKyat" class="form-control lastCostLocalKyat"
                                                value="{{ $costOfOperation->LastYearMaintenceCostKyat }}">
                                        </div>
                                        <div class="col-6">
                                            <input type="number" step="any" min="0"
                                                name="LastYearMaintenceCostUS" class="form-control lastCostUS"
                                                value="{{ $costOfOperation->LastYearMaintenceCostUS }}">
                                        </div>
                                    </div>
                                </div>

                                <div class="col">
                                    <div class="row mb-3">
                                        <div class="col-6">
                                            <input type="number" step="any" min="0"
                                                name="CurrentMaintenceCostKyat"
                                                class="form-control currentCostLocalKyat"
                                                value="{{ $costOfOperation->CurrentMaintenceCostKyat }}">
                                        </div>
                                        <div class="col-6">
                                            <input type="number" step="any" min="0"
                                                name="CurrentMaintenceCostUS" class="form-control currentCostUS"
                                                value="{{ $costOfOperation->CurrentMaintenceCostUS }}">
                                        </div>
                                    </div>
                                </div>

                                <div class="col">
                                    <div class="row mb-3">
                                        <div class="col-6">
                                            <input type="number" step="any" min="0"
                                                name="EstimatedMaintenceCostKyat"
                                                class="form-control estimateCostLocalKyat"
                                                value="{{ $costOfOperation->EstimatedMaintenceCostKyat }}">
                                        </div>
                                        <div class="col-6">
                                            <input type="number" step="any" min="0"
                                                name="EstimatedMaintenceCostUS" class="form-control estimateCostUS"
                                                value="{{ $costOfOperation->EstimatedMaintenceCostUS }}">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col">
                                    <label for="">Deposit to State </label>
                                </div>

                                <div class="col">
                                    <div class="row mb-3">
                                        <div class="col-6">
                                            <input type="number" step="any" min="0"
                                                name="LastYearDepositKyat" class="form-control lastCostLocalKyat"
                                                value="{{ $costOfOperation->LastYearDepositKyat }}">
                                        </div>
                                        <div class="col-6">
                                            <input type="number" step="any" min="0"
                                                name="LastYearDepositUS" class="form-control lastCostUS"
                                                value="{{ $costOfOperation->LastYearDepositUS }}">
                                        </div>
                                    </div>
                                </div>

                                <div class="col">
                                    <div class="row mb-3">
                                        <div class="col-6">
                                            <input type="number" step="any" min="0"
                                                name="CurrentDepositKyat" class="form-control currentCostLocalKyat"
                                                value="{{ $costOfOperation->CurrentDepositKyat }}">
                                        </div>
                                        <div class="col-6">
                                            <input type="number" step="any" min="0"
                                                name="CurrentDepositUS" class="form-control currentCostUS"
                                                value="{{ $costOfOperation->CurrentDepositUS }}">
                                        </div>
                                    </div>
                                </div>

                                <div class="col">
                                    <div class="row mb-3">
                                        <div class="col-6">
                                            <input type="number" step="any" min="0"
                                                name="EstimatedDepositKyat" class="form-control estimateCostLocalKyat"
                                                value="{{ $costOfOperation->EstimatedDepositKyat }}">
                                        </div>
                                        <div class="col-6">
                                            <input type="number" step="any" min="0"
                                                name="EstimatedDepositUS" class="form-control estimateCostUS"
                                                value="{{ $costOfOperation->EstimatedDepositUS }}">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div id="HotelAndTourismFive">
                            <div class="row">
                                <div class="col">
                                    <label for="">Room Rental Fee</label>
                                </div>

                                <div class="col">
                                    <div class="row mb-3">
                                        <div class="col-6">
                                            <input type="number" step="any" min="0"
                                                name="LastYearRoomRentKyat" class="form-control lastCostLocalKyat"
                                                value="{{ $costOfOperation->LastYearRoomRentKyat }}">
                                        </div>
                                        <div class="col-6">
                                            <input type="number" step="any" min="0"
                                                name="LastYearRoomRentUS" class="form-control lastCostUS"
                                                value="{{ $costOfOperation->LastYearRoomRentUS }}">
                                        </div>
                                    </div>
                                </div>

                                <div class="col">
                                    <div class="row mb-3">
                                        <div class="col-6">
                                            <input type="number" step="any" min="0"
                                                name="CurrentRoomRentKyat" class="form-control currentCostLocalKyat"
                                                value="{{ $costOfOperation->CurrentRoomRentKyat }}">
                                        </div>
                                        <div class="col-6">
                                            <input type="number" step="any" min="0"
                                                name="CurrentRoomRentUS" class="form-control currentCostUS"
                                                value="{{ $costOfOperation->CurrentRoomRentUS }}">
                                        </div>
                                    </div>
                                </div>

                                <div class="col">
                                    <div class="row mb-3">
                                        <div class="col-6">
                                            <input type="number" step="any" min="0"
                                                name="EstimatedRoomRentKyat" class="form-control estimateCostLocalKyat"
                                                value="{{ $costOfOperation->EstimatedRoomRentKyat }}">
                                        </div>
                                        <div class="col-6">
                                            <input type="number" step="any" min="0"
                                                name="EstimatedRoomRentUS" class="form-control estimateCostUS"
                                                value="{{ $costOfOperation->EstimatedRoomRentUS }}">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col">
                                    <label for=""> Food and Beverage (Cost of Sales) </label>
                                </div>
                                <div class="col">
                                    <div class="row mb-3">
                                        <div class="col-6">
                                            <input type="number" step="any" min="0"
                                                name="LastYearFoodKyat" class="form-control lastCostLocalKyat"
                                                value="{{ $costOfOperation->LastYearFoodKyat }}">
                                        </div>
                                        <div class="col-6">
                                            <input type="number" step="any" min="0"
                                                name="LastYearFoodUS" class="form-control lastCostUS"
                                                value="{{ $costOfOperation->LastYearFoodUS }}">
                                        </div>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="row mb-3">
                                        <div class="col-6">
                                            <input type="number" step="any" min="0"
                                                name="CurrentFoodKyat" class="form-control currentCostLocalKyat"
                                                value="{{ $costOfOperation->CurrentFoodKyat }}">
                                        </div>
                                        <div class="col-6">
                                            <input type="number" step="any" min="0" name="CurrentFoodUS"
                                                class="form-control currentCostUS"
                                                value="{{ $costOfOperation->CurrentFoodUS }}">
                                        </div>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="row mb-3">
                                        <div class="col-6">
                                            <input type="number" step="any" min="0"
                                                name="EstimatedFoodKyat" class="form-control estimateCostLocalKyat"
                                                value="{{ $costOfOperation->EstimatedFoodKyat }}">
                                        </div>
                                        <div class="col-6">
                                            <input type="number" step="any" min="0"
                                                name="EstimatedFoodUS" class="form-control estimateCostUS"
                                                value="{{ $costOfOperation->EstimatedFoodUS }}">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div id="ManufacturingFive">
                            <div class="row">
                                <div class="col">
                                    <label for="">Raw Materials</label>
                                </div>
                                <div class="col">
                                    <div class="row mb-3">
                                        <div class="col-6">
                                            <input type="number" step="any" min="0"
                                                name="LastYearRawKyat" class="form-control lastCostLocalKyat"
                                                value="{{ $costOfOperation->LastYearRawKyat }}">
                                        </div>
                                        <div class="col-6">
                                            <input type="number" step="any" min="0" name="LastYearRawUS"
                                                class="form-control lastCostUS"
                                                value="{{ $costOfOperation->LastYearRawUS }}">
                                        </div>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="row mb-3">
                                        <div class="col-6">
                                            <input type="number" step="any" min="0"
                                                name="CurrentRawKyat" class="form-control currentCostLocalKyat"
                                                value="{{ $costOfOperation->CurrentRawKyat }}">
                                        </div>
                                        <div class="col-6">
                                            <input type="number" step="any" min="0" name="CurrentRawUS"
                                                class="form-control currentCostUS"
                                                value="{{ $costOfOperation->CurrentRawUS }}">
                                        </div>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="row mb-3">
                                        <div class="col-6">
                                            <input type="number" step="any" min="0"
                                                name="EstimatedRawKyat" class="form-control estimateCostLocalKyat"
                                                value="{{ $costOfOperation->EstimatedRawKyat }}">
                                        </div>
                                        <div class="col-6">
                                            <input type="number" step="any" min="0"
                                                name="EstimatedRawUS" class="form-control estimateCostUS"
                                                value="{{ $costOfOperation->EstimatedRawUS }}">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col">
                                    <label for="">Direct Labour Costs</label>
                                </div>
                                <div class="col">
                                    <div class="row mb-3">
                                        <div class="col-6">
                                            <input type="number" step="any" min="0"
                                                name="LastYearLabourCostKyat" class="form-control lastCostLocalKyat"
                                                value="{{ $costOfOperation->LastYearLabourCostKyat }}">
                                        </div>
                                        <div class="col-6">
                                            <input type="number" step="any" min="0"
                                                name="LastYearLabourCostUS" class="form-control lastCostUS"
                                                value="{{ $costOfOperation->LastYearLabourCostUS }}">
                                        </div>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="row mb-3">
                                        <div class="col-6">
                                            <input type="number" step="any" min="0"
                                                name="CurrentLabourCostKyat" class="form-control currentCostLocalKyat"
                                                value="{{ $costOfOperation->CurrentLabourCostKyat }}">
                                        </div>
                                        <div class="col-6">
                                            <input type="number" step="any" min="0"
                                                name="CurrentLabourCostUS" class="form-control currentCostUS"
                                                value="{{ $costOfOperation->CurrentLabourCostUS }}">
                                        </div>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="row mb-3">
                                        <div class="col-6">
                                            <input type="number" step="any" min="0"
                                                name="EstimatedLabourCostKyat"
                                                class="form-control estimateCostLocalKyat"
                                                value="{{ $costOfOperation->EstimatedLabourCostKyat }}">
                                        </div>
                                        <div class="col-6">
                                            <input type="number" step="any" min="0"
                                                name="EstimatedLabourCostUS" class="form-control estimateCostUS"
                                                value="{{ $costOfOperation->EstimatedLabourCostUS }}">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col">
                                    <label for="">Factory Overhead Cost</label>
                                </div>
                                <div class="col">
                                    <div class="row mb-3">
                                        <div class="col-6">
                                            <input type="number" step="any" min="0"
                                                name="LastYearFactoryCostKyat" class="form-control lastCostLocalKyat"
                                                value="{{ $costOfOperation->LastYearFactoryCostKyat }}">
                                        </div>
                                        <div class="col-6">
                                            <input type="number" step="any" min="0"
                                                name="LastYearFactoryCostUS" class="form-control lastCostUS"
                                                value="{{ $costOfOperation->LastYearFactoryCostUS }}">
                                        </div>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="row mb-3">
                                        <div class="col-6">
                                            <input type="number" step="any" min="0"
                                                name="CurrentFactoryCostKyat" class="form-control currentCostLocalKyat"
                                                value="{{ $costOfOperation->CurrentFactoryCostKyat }}">
                                        </div>
                                        <div class="col-6">
                                            <input type="number" step="any" min="0"
                                                name="CurrentFactoryCostUS" class="form-control currentCostUS"
                                                value="{{ $costOfOperation->CurrentFactoryCostUS }}">
                                        </div>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="row mb-3">
                                        <div class="col-6">
                                            <input type="number" step="any" min="0"
                                                name="EstimatedFactoryCostKyat"
                                                class="form-control estimateCostLocalKyat"
                                                value="{{ $costOfOperation->EstimatedFactoryCostKyat }}">
                                        </div>
                                        <div class="col-6">
                                            <input type="number" step="any" min="0"
                                                name="EstimatedFactoryCostUS" class="form-control estimateCostUS"
                                                value="{{ $costOfOperation->EstimatedFactoryCostUS }}">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col">
                                    <label for="">Distribution Costs </label>
                                </div>
                                <div class="col">
                                    <div class="row mb-3">
                                        <div class="col-6">
                                            <input type="number" step="any" min="0"
                                                name="LastYearDistributionCostKyat"
                                                class="form-control lastCostLocalKyat"
                                                value="{{ $costOfOperation->LastYearDistributionCostKyat }}">
                                        </div>
                                        <div class="col-6">
                                            <input type="number" step="any" min="0"
                                                name="LastYearDistributionCostUS" class="form-control lastCostUS"
                                                value="{{ $costOfOperation->LastYearDistributionCostUS }}">
                                        </div>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="row mb-3">
                                        <div class="col-6">
                                            <input type="number" step="any" min="0"
                                                name="CurrentDistributionCostKyat"
                                                class="form-control currentCostLocalKyat"
                                                value="{{ $costOfOperation->CurrentDistributionCostKyat }}">
                                        </div>
                                        <div class="col-6">
                                            <input type="number" step="any" min="0"
                                                name="CurrentDistributionCostUS" class="form-control currentCostUS"
                                                value="{{ $costOfOperation->CurrentDistributionCostUS }}">
                                        </div>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="row mb-3">
                                        <div class="col-6">
                                            <input type="number" step="any" min="0"
                                                name="EstimatedDistributionCostKyat"
                                                class="form-control estimateCostLocalKyat"
                                                value="{{ $costOfOperation->EstimatedDistributionCostKyat }}">
                                        </div>
                                        <div class="col-6">
                                            <input type="number" step="any" min="0"
                                                name="EstimatedDistributionCostUS" class="form-control estimateCostUS"
                                                value="{{ $costOfOperation->EstimatedDistributionCostUS }}">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div id="OilAndGasFive">
                            <div class="row">
                                <div class="col">
                                    <label for=""> Operation Cost</label>
                                </div>
                                <div class="col">
                                    <div class="row mb-3">
                                        <div class="col-6">
                                            <input type="number" step="any" min="0"
                                                name="LastYearOperationCostKyat" class="form-control lastCostLocalKyat"
                                                value="{{ $costOfOperation->LastYearOperationCostKyat }}">
                                        </div>
                                        <div class="col-6">
                                            <input type="number" step="any" min="0"
                                                name="LastYearOperationCostUS" class="form-control lastCostUS"
                                                value="{{ $costOfOperation->LastYearOperationCostUS }}">
                                        </div>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="row mb-3">
                                        <div class="col-6">
                                            <input type="number" step="any" min="0"
                                                name="CurrentOperationCostKyat"
                                                class="form-control currentCostLocalKyat"
                                                value="{{ $costOfOperation->CurrentOperationCostKyat }}">
                                        </div>
                                        <div class="col-6">
                                            <input type="number" step="any" min="0"
                                                name="CurrentOperationCostUS" class="form-control currentCostUS"
                                                value="{{ $costOfOperation->CurrentOperationCostUS }}">
                                        </div>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="row mb-3">
                                        <div class="col-6">
                                            <input type="number" step="any" min="0"
                                                name="EstimatedOperationCostKyat"
                                                class="form-control estimateCostLocalKyat"
                                                value="{{ $costOfOperation->EstimatedOperationCostKyat }}">
                                        </div>
                                        <div class="col-6">
                                            <input type="number" step="any" min="0"
                                                name="EstimatedOperationCostUS" class="form-control estimateCostUS"
                                                value="{{ $costOfOperation->EstimatedOperationCostUS }}">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        {{-- land lease --}}
                        <div class="row landRow">
                            <div class="col">
                                <label for="">Land lease Fee</label>
                            </div>
                            <div class="col">
                                <div class="row mb-3">
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="LastYearLandLeaseKyat" class="form-control lastCostLocalKyat"
                                            value="{{ $costOfOperation->LastYearLandLeaseKyat }}">
                                    </div>
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="LastYearLandLeaseUS" class="form-control lastCostUS"
                                            value="{{ $costOfOperation->LastYearLandLeaseUS }}">
                                    </div>
                                </div>
                            </div>
                            <div class="col">
                                <div class="row mb-3">
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="CurrentLandLeaseKyat" class="form-control currentCostLocalKyat"
                                            value="{{ $costOfOperation->CurrentLandLeaseKyat }}">
                                    </div>
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="CurrentLandLeaseUS" class="form-control currentCostUS"
                                            value="{{ $costOfOperation->CurrentLandLeaseUS }}">
                                    </div>
                                </div>
                            </div>
                            <div class="col">
                                <div class="row mb-3">
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="EstimatedLandLeaseKyat" class="form-control estimateCostLocalKyat"
                                            value="{{ $costOfOperation->EstimatedLandLeaseKyat }}">
                                    </div>
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="EstimatedLandLeaseUS" class="form-control estimateCostUS"
                                            value="{{ $costOfOperation->EstimatedLandLeaseUS }}">
                                    </div>
                                </div>
                            </div>
                        </div>
                        {{-- service cost --}}
                        <div class="row serviceRow">
                            <div class="col">
                                <label for="">Sevices Cost (Electricity/Water) </label>
                            </div>

                            <div class="col">
                                <div class="row mb-3">
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="LastYearServiceCostKyat" class="form-control lastCostLocalKyat"
                                            value="{{ $costOfOperation->LastYearServiceCostKyat }}">
                                    </div>
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="LastYearServiceCostUS" class="form-control lastCostUS"
                                            value="{{ $costOfOperation->LastYearServiceCostUS }}">
                                    </div>
                                </div>
                            </div>

                            <div class="col">
                                <div class="row mb-3">
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="CurrentServiceCostKyat" class="form-control currentCostLocalKyat"
                                            value="{{ $costOfOperation->CurrentServiceCostKyat }}">
                                    </div>
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="CurrentServiceCostUS" class="form-control currentCostUS"
                                            value="{{ $costOfOperation->CurrentServiceCostUS }}">
                                    </div>
                                </div>
                            </div>

                            <div class="col">
                                <div class="row mb-3">
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="EstimatedServiceCostKyat" class="form-control estimateCostLocalKyat"
                                            value="{{ $costOfOperation->EstimatedServiceCostKyat }}">
                                    </div>
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="EstimatedServiceCostUS" class="form-control estimateCostUS"
                                            value="{{ $costOfOperation->EstimatedServiceCostUS }}">
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- salary --}}
                        <div class="row salaryRow">
                            <div class="col">
                                <label for="">Salaries / Wages </label>
                            </div>

                            <div class="col">
                                <div class="row mb-3">
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="LastYearSalaryKyat" class="form-control lastCostLocalKyat"
                                            value="{{ $costOfOperation->LastYearSalaryKyat }}">
                                    </div>
                                    <div class="col-6">
                                        <input type="number" step="any" min="0" name="LastYearSalaryUS"
                                            class="form-control lastCostUS"
                                            value="{{ $costOfOperation->LastYearSalaryUS }}">
                                    </div>
                                </div>
                            </div>

                            <div class="col">
                                <div class="row mb-3">
                                    <div class="col-6">
                                        <input type="number" step="any" min="0" name="CurrentSalaryKyat"
                                            class="form-control currentCostLocalKyat"
                                            value="{{ $costOfOperation->CurrentSalaryKyat }}">
                                    </div>
                                    <div class="col-6">
                                        <input type="number" step="any" min="0" name="CurrentSalaryUS"
                                            class="form-control currentCostUS"
                                            value="{{ $costOfOperation->CurrentSalaryUS }}">
                                    </div>
                                </div>
                            </div>

                            <div class="col">
                                <div class="row mb-3">
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="EstimatedSalaryKyat" class="form-control estimateCostLocalKyat"
                                            value="{{ $costOfOperation->EstimatedSalaryKyat }}">
                                    </div>
                                    <div class="col-6">
                                        <input type="number" step="any" min="0" name="EstimatedSalaryUS"
                                            class="form-control estimateCostUS"
                                            value="{{ $costOfOperation->EstimatedSalaryUS }}">
                                    </div>
                                </div>
                            </div>

                        </div>
                        {{-- admin cost --}}
                        <div class="row">
                            <div class="col">
                                <label for="">Administrative Cost </label>
                            </div>

                            <div class="col">
                                <div class="row mb-3">
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="LastYearAdminCostKyat" class="form-control lastCostLocalKyat"
                                            value="{{ $costOfOperation->LastYearAdminCostKyat }}">
                                    </div>
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="LastYearAdminCostUS" class="form-control lastCostUS"
                                            value="{{ $costOfOperation->LastYearAdminCostUS }}">
                                    </div>
                                </div>
                            </div>

                            <div class="col">
                                <div class="row mb-3">
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="CurrentAdminCostKyat" class="form-control currentCostLocalKyat"
                                            value="{{ $costOfOperation->CurrentAdminCostKyat }}">
                                    </div>
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="CurrentAdminCostUS" class="form-control currentCostUS"
                                            value="{{ $costOfOperation->CurrentAdminCostUS }}">
                                    </div>
                                </div>
                            </div>

                            <div class="col">
                                <div class="row mb-3">
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="EstimatedAdminCostKyat" class="form-control estimateCostLocalKyat"
                                            value="{{ $costOfOperation->EstimatedAdminCostKyat }}">
                                    </div>
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="EstimatedAdminCostUS" class="form-control estimateCostUS"
                                            value="{{ $costOfOperation->EstimatedAdminCostUS }}">
                                    </div>
                                </div>
                            </div>

                        </div>
                        {{-- other cost --}}
                        <div class="row otherRow">
                            <div class="col">
                                <label for="">Other cost of operation </label>
                            </div>

                            <div class="col">
                                <div class="row mb-3">
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="LastYearOtherCostKyat" class="form-control lastCostLocalKyat"
                                            value="{{ $costOfOperation->LastYearOtherCostKyat }}">
                                    </div>
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="LastYearOtherCostUS" class="form-control lastCostUS"
                                            value="{{ $costOfOperation->LastYearOtherCostUS }}">
                                    </div>
                                </div>
                            </div>

                            <div class="col">
                                <div class="row mb-3">
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="CurrentOtherCostKyat" class="form-control currentCostLocalKyat"
                                            value="{{ $costOfOperation->CurrentOtherCostKyat }}">
                                    </div>
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="CurrentOtherCostUS" class="form-control currentCostUS"
                                            value="{{ $costOfOperation->CurrentOtherCostUS }}">
                                    </div>
                                </div>
                            </div>

                            <div class="col">
                                <div class="row mb-3">
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="EstimatedOtherCostKyat" class="form-control estimateCostLocalKyat"
                                            value="{{ $costOfOperation->EstimatedOtherCostKyat }}">
                                    </div>
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="EstimatedOtherCostUS" class="form-control estimateCostUS"
                                            value="{{ $costOfOperation->EstimatedOtherCostUS }}">
                                    </div>
                                </div>
                            </div>
                        </div>
                        {{-- insurance --}}
                        <div class="row insuranceRow">
                            <div class="col">
                                <label for="">Insurance</label>
                            </div>

                            <div class="col">
                                <div class="row mb-3">
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="LastYearInsuranceKyat" class="form-control lastCostLocalKyat"
                                            value="{{ $costOfOperation->LastYearInsuranceKyat }}">
                                    </div>
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="LastYearInsuranceUS" class="form-control lastCostUS"
                                            value="{{ $costOfOperation->LastYearInsuranceUS }}">
                                    </div>
                                </div>
                            </div>

                            <div class="col">
                                <div class="row mb-3">
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="CurrentInsuranceKyat" class="form-control currentCostLocalKyat"
                                            value="{{ $costOfOperation->CurrentInsuranceKyat }}">
                                    </div>
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="CurrentInsuranceUS" class="form-control currentCostUS"
                                            value="{{ $costOfOperation->CurrentInsuranceUS }}">
                                    </div>
                                </div>
                            </div>

                            <div class="col">
                                <div class="row mb-3">
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="EstimatedInsuranceKyat" class="form-control estimateCostLocalKyat"
                                            value="{{ $costOfOperation->EstimatedInsuranceKyat }}">
                                    </div>
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="EstimatedInsuranceUS" class="form-control estimateCostUS"
                                            value="{{ $costOfOperation->EstimatedInsuranceUS }}">
                                    </div>
                                </div>
                            </div>

                        </div>
                        {{-- depreciation --}}
                        <div class="row">
                            <div class="col">
                                <label for="">Depreciation </label>
                            </div>

                            <div class="col">
                                <div class="row mb-3">
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="LastYearDepreciationKyat" class="form-control lastCostLocalKyat"
                                            value="{{ $costOfOperation->LastYearDepreciationKyat }}">
                                    </div>
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="LastYearDepreciationUS" class="form-control lastCostUS"
                                            value="{{ $costOfOperation->LastYearDepreciationUS }}">
                                    </div>
                                </div>
                            </div>

                            <div class="col">
                                <div class="row mb-3">
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="CurrentDepreciationKyat" class="form-control currentCostLocalKyat"
                                            value="{{ $costOfOperation->CurrentDepreciationKyat }}">
                                    </div>
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="CurrentDepreciationUS" class="form-control currentCostUS"
                                            value="{{ $costOfOperation->CurrentDepreciationUS }}">
                                    </div>
                                </div>
                            </div>

                            <div class="col">
                                <div class="row mb-3">
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="EstimatedDepreciationKyat" class="form-control estimateCostLocalKyat"
                                            value="{{ $costOfOperation->EstimatedDepreciationKyat }}">
                                    </div>
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="EstimatedDepreciationUS" class="form-control estimateCostUS"
                                            value="{{ $costOfOperation->EstimatedDepreciationUS }}">
                                    </div>
                                </div>
                            </div>

                        </div>
                        {{-- interest --}}
                        <div class="row">
                            <div class="col">
                                <label for="">Interest</label>
                            </div>

                            <div class="col">
                                <div class="row mb-3">
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="LastYearInterestKyat" class="form-control lastCostLocalKyat"
                                            value="{{ $costOfOperation->LastYearInterestKyat }}">
                                    </div>
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="LastYearInterestUS" class="form-control lastCostUS"
                                            value="{{ $costOfOperation->LastYearInterestUS }}">
                                    </div>
                                </div>
                            </div>

                            <div class="col">
                                <div class="row mb-3">
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="CurrentInterestKyat" class="form-control currentCostLocalKyat"
                                            value="{{ $costOfOperation->CurrentInterestKyat }}">
                                    </div>
                                    <div class="col-6">
                                        <input type="number" step="any" min="0" name="CurrentInterestUS"
                                            class="form-control currentCostUS"
                                            value="{{ $costOfOperation->CurrentInterestUS }}">
                                    </div>
                                </div>
                            </div>

                            <div class="col">
                                <div class="row mb-3">
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="EstimatedInterestKyat" class="form-control estimateCostLocalKyat"
                                            value="{{ $costOfOperation->EstimatedInterestKyat }}">
                                    </div>
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="EstimatedInterestUS" class="form-control estimateCostUS"
                                            value="{{ $costOfOperation->EstimatedInterestUS }}">
                                    </div>
                                </div>
                            </div>

                        </div>
                        {{-- commercial tax --}}
                        <div class="row">
                            <div class="col">
                                <label for="">Commercial Tax</label>
                            </div>

                            <div class="col">
                                <div class="row mb-3">
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="LastYearCommercialTaxKyat" class="form-control lastCostLocalKyat"
                                            value="{{ $costOfOperation->LastYearCommercialTaxKyat }}">
                                    </div>
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="LastYearCommercialTaxUS" class="form-control lastCostUS"
                                            value="{{ $costOfOperation->LastYearCommercialTaxUS }}">
                                    </div>
                                </div>
                            </div>

                            <div class="col">
                                <div class="row mb-3">
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="CurrentCommercialTaxKyat" class="form-control currentCostLocalKyat"
                                            value="{{ $costOfOperation->CurrentCommercialTaxKyat }}">
                                    </div>
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="CurrentCommercialTaxUS" class="form-control currentCostUS"
                                            value="{{ $costOfOperation->CurrentCommercialTaxUS }}">
                                    </div>
                                </div>
                            </div>

                            <div class="col">
                                <div class="row mb-3">
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="EstimatedCommercialTaxKyat" class="form-control estimateCostLocalKyat"
                                            value="{{ $costOfOperation->EstimatedCommercialTaxKyat }}">
                                    </div>
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="EstimatedCommercialTaxUS" class="form-control estimateCostUS"
                                            value="{{ $costOfOperation->EstimatedCommercialTaxUS }}">
                                    </div>
                                </div>
                            </div>

                        </div>
                        {{-- income tax --}}
                        <div class="row">
                            <div class="col">
                                <label for="">Income Tax </label>
                            </div>

                            <div class="col">
                                <div class="row mb-3">
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="LastYearIncomeTaxKyat" class="form-control lastCostLocalKyat"
                                            value="{{ $costOfOperation->LastYearIncomeTaxKyat }}">
                                    </div>
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="LastYearIncomeTaxUS" class="form-control lastCostUS"
                                            value="{{ $costOfOperation->LastYearIncomeTaxUS }}">
                                    </div>
                                </div>
                            </div>

                            <div class="col">
                                <div class="row mb-3">
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="CurrentIncomeTaxKyat" class="form-control currentCostLocalKyat"
                                            value="{{ $costOfOperation->CurrentIncomeTaxKyat }}">
                                    </div>
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="CurrentIncomeTaxUS" class="form-control currentCostUS"
                                            value="{{ $costOfOperation->CurrentIncomeTaxUS }}">
                                    </div>
                                </div>
                            </div>

                            <div class="col">
                                <div class="row mb-3">
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="EstimatedIncomeTaxKyat" class="form-control estimateCostLocalKyat"
                                            value="{{ $costOfOperation->EstimatedIncomeTaxKyat }}">
                                    </div>
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="EstimatedIncomeTaxUS" class="form-control estimateCostUS"
                                            value="{{ $costOfOperation->EstimatedIncomeTaxUS }}">
                                    </div>
                                </div>
                            </div>

                        </div>
                        {{-- other --}}
                        <div class="row">
                            <div class="col">
                                <label for="">Other</label>
                            </div>

                            <div class="col">
                                <div class="row mb-3">
                                    <div class="col-6">
                                        <input type="number" step="any" min="0" name="LastYearOtherKyat"
                                            class="form-control lastCostLocalKyat"
                                            value="{{ $costOfOperation->LastYearOtherKyat }}">
                                    </div>
                                    <div class="col-6">
                                        <input type="number" step="any" min="0" name="LastYearOtherUS"
                                            class="form-control lastCostUS"
                                            value="{{ $costOfOperation->LastYearOtherUS }}">
                                    </div>
                                </div>
                            </div>

                            <div class="col">
                                <div class="row mb-3">
                                    <div class="col-6">
                                        <input type="number" step="any" min="0" name="CurrentOtherKyat"
                                            class="form-control currentCostLocalKyat"
                                            value="{{ $costOfOperation->CurrentOtherKyat }}">
                                    </div>
                                    <div class="col-6">
                                        <input type="number" step="any" min="0" name="CurrentOtherUS"
                                            class="form-control currentCostUS"
                                            value="{{ $costOfOperation->CurrentOtherUS }}">
                                    </div>
                                </div>
                            </div>

                            <div class="col">
                                <div class="row mb-3">
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="EstimatedOtherKyat" class="form-control estimateCostLocalKyat"
                                            value="{{ $costOfOperation->EstimatedOtherKyat }}">
                                    </div>
                                    <div class="col-6">
                                        <input type="number" step="any" min="0" name="EstimatedOtherUS"
                                            class="form-control estimateCostUS"
                                            value="{{ $costOfOperation->EstimatedOtherUS }}">
                                    </div>
                                </div>
                            </div>
                        </div>
                        {{-- total --}}
                        <div class="row">
                            <div class="col">
                                <label for="">Total</label>
                            </div>

                            <div class="col">
                                <div class="row mb-3">
                                    <div class="col-6">
                                        <input type="number" step="any" min="0" name="LastYearTotalKyat"
                                            class="form-control totalLastCostLocalKyat" readonly
                                            value="{{ $costOfOperation->LastYearTotalKyat }}">
                                    </div>
                                    <div class="col-6">
                                        <input type="number" step="any" min="0" name="LastYearTotalUS"
                                            class="form-control totalLastCostUS" readonly
                                            value="{{ $costOfOperation->LastYearTotalUS }}">
                                    </div>
                                </div>
                            </div>

                            <div class="col">
                                <div class="row mb-3">
                                    <div class="col-6">
                                        <input type="number" step="any" min="0" name="CurrentTotalKyat"
                                            class="form-control totalCurrentCostLocalKyat" readonly
                                            value="{{ $costOfOperation->CurrentTotalKyat }}">
                                    </div>
                                    <div class="col-6">
                                        <input type="number" step="any" min="0" name="CurrentTotalUS"
                                            class="form-control totalCurrentCostUS" readonly
                                            value="{{ $costOfOperation->CurrentTotalUS }}">
                                    </div>
                                </div>
                            </div>

                            <div class="col">
                                <div class="row mb-3">
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="EstimatedTotalKyat" class="form-control totalEstimateCostLocalKyat"
                                            readonly value="{{ $costOfOperation->EstimatedTotalKyat }}">
                                    </div>
                                    <div class="col-6">
                                        <input type="number" step="any" min="0" name="EstimatedTotalUS"
                                            class="form-control totalEstimateCostUS" readonly
                                            value="{{ $costOfOperation->EstimatedTotalUS }}">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <p style="color:red;margin-left:26%;margin-top:10px;"><span>Note: *To fill up the relevant facts
                                according to type of business </span></p>
                    </div>
                    <!-- From 5 End----------------------------------------------------------------------------------- -->

                    <!-- From 6 Start----------------------------------------------------------------------------------- -->
                    <div class="tabcontent mt-3">
                        <div class="row">
                            <p for="" style="font-weight:bold;text-decoration:underline;"><span
                                    class="eng">Man Power
                                </span><span class="mm">ဝန်ထမ်းခန့်ထားမှု</span></p>
                            <div class="col">

                            </div>
                            <div class="col" style="text-align:center;">
                                <label for="">Salary Rate</label>
                            </div>
                            <div class="col" style="text-align:center;">
                                <div class="row">
                                    <label for="">As per initial proposal </label>
                                    <hr>
                                    <div class="col-6">
                                        <label for="">Local</label>
                                    </div>
                                    <div class="col-6">
                                        <label for="">Expatriate</label>
                                    </div>
                                </div>
                            </div>
                            <div class="col" style="text-align:center;">

                                <div class="row">
                                    <label for="">Appointed Staff (up to ----, 20 ) </label>
                                    <hr>
                                    <div class="col-6">
                                        <label for="">Local</label>
                                    </div>
                                    <div class="col-6">
                                        <label for="">Expatriate</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col">
                                <label for="">Executive Level Management (Executive Officers and managers)</label>
                            </div>
                            <div class="col">
                                <input type="number" step="any" min="0" name="ExecutiveSalary"
                                    class="form-control salaryRate" value="{{ $manPower->ExecutiveSalary }}">
                            </div>
                            <div class="col">
                                <div class="row">
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="ExecutiveProposalLocal" class="form-control proposalLocal"
                                            value="{{ $manPower->ExecutiveProposalLocal }}">
                                    </div>
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="ExecutiveProposalExpatriate" class="form-control proposalExpatriate"
                                            value="{{ $manPower->ExecutiveProposalExpatriate }}">
                                    </div>
                                </div>
                            </div>
                            <div class="col">

                                <div class="row">
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="ExecutiveAppointedLocal" class="form-control appointedLocal"
                                            value="{{ $manPower->ExecutiveAppointedLocal }}">
                                    </div>
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="ExecutiveAppointedExpatriate" class="form-control appointedExpatriate"
                                            value="{{ $manPower->ExecutiveAppointedExpatriate }}">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row mt-3">
                            <div class="col">
                                <label for="">Other level management except Executive Level</label>
                            </div>
                            <div class="col">
                                <input type="number" step="any" min="0" name="ManagerSalary"
                                    class="form-control salaryRate" value="{{ $manPower->ManagerSalary }}">
                            </div>
                            <div class="col">
                                <div class="row">
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="ManagerProposalLocal" class="form-control proposalLocal"
                                            value="{{ $manPower->ManagerProposalLocal }}">
                                    </div>
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="ManagerProposalExpatriate" class="form-control proposalExpatriate"
                                            value="{{ $manPower->ManagerProposalExpatriate }}">
                                    </div>
                                </div>
                            </div>
                            <div class="col">

                                <div class="row">
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="ManagerAppointedLocal" class="form-control appointedLocal"
                                            value="{{ $manPower->ManagerAppointedLocal }}">
                                    </div>
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="ManagerAppointedExpatriate" class="form-control appointedExpatriate"
                                            value="{{ $manPower->ManagerAppointedExpatriate }}">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row mt-3">
                            <div class="col">
                                <label for="">Professionals</label>
                            </div>
                            <div class="col">
                                <input type="number" step="any" min="0" name="ProfessionSalary"
                                    class="form-control salaryRate" value="{{ $manPower->ProfessionSalary }}">
                            </div>
                            <div class="col">
                                <div class="row">
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="ProfessionProposalLocal" class="form-control proposalLocal"
                                            value="{{ $manPower->ProfessionProposalLocal }}">
                                    </div>
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="ProfessionProposalExpatriate" class="form-control proposalExpatriate"
                                            value="{{ $manPower->ProfessionProposalExpatriate }}">
                                    </div>
                                </div>
                            </div>
                            <div class="col">

                                <div class="row">
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="ProfessionAppointedLocal" class="form-control appointedLocal"
                                            value="{{ $manPower->ProfessionAppointedLocal }}">
                                    </div>
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="ProfessionAppointedExpatriate"
                                            class="form-control appointedExpatriate"
                                            value="{{ $manPower->ProfessionAppointedExpatriate }}">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row mt-3">
                            <div class="col">
                                <label for=""> Technical and Professional Personnel</label>
                            </div>
                            <div class="col">
                                <input type="number" step="any" min="0" name="TechnicalSalary"
                                    class="form-control salaryRate" value="{{ $manPower->TechnicalSalary }}">
                            </div>
                            <div class="col">
                                <div class="row">
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="TechnicalProposalLocal" class="form-control proposalLocal"
                                            value="{{ $manPower->TechnicalProposalLocal }}">
                                    </div>
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="TechnicalProposalExpatriate" class="form-control proposalExpatriate"
                                            value="{{ $manPower->TechnicalProposalExpatriate }}">
                                    </div>
                                </div>
                            </div>
                            <div class="col">

                                <div class="row">
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="TechnicalAppointedLocal" class="form-control appointedLocal"
                                            value="{{ $manPower->TechnicalAppointedLocal }}">
                                    </div>
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="TechnicalAppointedExpatriate" class="form-control appointedExpatriate"
                                            value="{{ $manPower->TechnicalAppointedExpatriate }}">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row mt-3">
                            <div class="col">
                                <label for="">Advisor</label>
                            </div>
                            <div class="col">
                                <input type="number" step="any" min="0" name="AdvisorSalary"
                                    class="form-control salaryRate" value="{{ $manPower->AdvisorSalary }}">
                            </div>
                            <div class="col">
                                <div class="row">
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="AdvisorProposalLocal" class="form-control proposalLocal"
                                            value="{{ $manPower->AdvisorProposalLocal }}">
                                    </div>
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="AdvisorProposalExpatriate" class="form-control proposalExpatriate"
                                            value="{{ $manPower->AdvisorProposalExpatriate }}">
                                    </div>
                                </div>
                            </div>
                            <div class="col">

                                <div class="row">
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="AdvisorAppointedLocal" class="form-control appointedLocal"
                                            value="{{ $manPower->AdvisorAppointedLocal }}">
                                    </div>
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="AdvisorAppointedExpatriate" class="form-control appointedExpatriate"
                                            value="{{ $manPower->AdvisorAppointedExpatriate }}">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row mt-3">
                            <div class="col">
                                <label for=""> Skilled Workers</label>
                            </div>
                            <div class="col">
                                <input type="number" step="any" min="0" name="SkilledSalary"
                                    class="form-control salaryRate" value="{{ $manPower->SkilledSalary }}">
                            </div>
                            <div class="col">
                                <div class="row">
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="SkilledProposalLocal" class="form-control proposalLocal"
                                            value="{{ $manPower->SkilledProposalLocal }}">
                                    </div>
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="SkilledProposalExpatriate" class="form-control proposalExpatriate"
                                            value="{{ $manPower->SkilledProposalExpatriate }}">
                                    </div>
                                </div>
                            </div>
                            <div class="col">

                                <div class="row">
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="SkilledAppointedLocal" class="form-control appointedLocal"
                                            value="{{ $manPower->SkilledAppointedLocal }}">
                                    </div>
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="SkilledAppointedExpatriate" class="form-control appointedExpatriate"
                                            value="{{ $manPower->SkilledAppointedExpatriate }}">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row mt-3">
                            <div class="col">
                                <label for="">Unskilled Workers</label>
                            </div>
                            <div class="col">
                                <input type="number" step="any" min="0" name="UnskilledSalary"
                                    class="form-control salaryRate" value="{{ $manPower->UnskilledSalary }}">
                            </div>
                            <div class="col">
                                <div class="row">
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="UnskilledProposalLocal" class="form-control proposalLocal"
                                            value="{{ $manPower->UnskilledProposalLocal }}">
                                    </div>
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="UnskilledProposalExpatriate" class="form-control proposalExpatriate"
                                            value="{{ $manPower->UnskilledProposalExpatriate }}">
                                    </div>
                                </div>
                            </div>
                            <div class="col">

                                <div class="row">
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="UnskilledAppointedLocal" class="form-control appointedLocal"
                                            value="{{ $manPower->UnskilledAppointedLocal }}">
                                    </div>
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="UnskilledAppointedExpatriate" class="form-control appointedExpatriate"
                                            value="{{ $manPower->UnskilledAppointedExpatriate }}">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col">
                                <label for="">Total</label>
                            </div>
                            <div class="col">
                                <input type="number" step="any" min="0" name="SalaryRateTotal"
                                    class="form-control totalSalaryRate" readonly
                                    value="{{ $manPower->SalaryRateTotal }}">
                            </div>
                            <div class="col">
                                <div class="row">
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="ProposalLocalTotal" class="form-control totalProposalLocal" readonly
                                            value="{{ $manPower->ProposalLocalTotal }}">
                                    </div>
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="ProposalExpatriateTotal" class="form-control totalProposalExpatriate"
                                            readonly value="{{ $manPower->ProposalExpatriateTotal }}">
                                    </div>
                                </div>
                            </div>
                            <div class="col">

                                <div class="row">
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="AppointedLocalTotal" class="form-control totalAppointedLocal" readonly
                                            value="{{ $manPower->AppointedLocalTotal }}">
                                    </div>
                                    <div class="col-6">
                                        <input type="number" step="any" min="0"
                                            name="AppointedExpatriateTotal"
                                            class="form-control totalAppointedExpatriate" readonly
                                            value="{{ $manPower->AppointedExpatriateTotal }}">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>



                    <!-- From 6 End----------------------------------------------------------------------------------- -->

                    <!-- From 7 Start----------------------------------------------------------------------------------- -->
                    <div class="tabcontent mt-3">
                        <div class="row">
                            <p for="" style="font-weight:bold;text-decoration:underline;"><span
                                    class="eng">Financial
                                    Position
                                </span><span class="mm">ဘဏ္ဏရေးအခြေအနေ</span></p>
                            <div class="col">

                            </div>
                            <div class="col">
                                <div class="row mb-3">
                                    <div class="col-6">
                                        <label for="">From</label>
                                        <input type="date" class="form-control" name="LastYearStart_F"
                                            value="{{ $financialPosition->LastYearStart }}">
                                    </div>
                                    <div class="col-6">
                                        <label for="">To</label>
                                        <input type="date" class="form-control" name="LastYearEnd_F"
                                            value="{{ $financialPosition->LastYearEnd }}">
                                    </div>
                                </div>
                                <hr>
                                <div class="row mb-3">
                                    <div class="col-6">
                                        <label for="">Local(Kyat)</label>
                                    </div>
                                    <div class="col-6">
                                        <label for="">US($)</label>
                                    </div>
                                </div>
                            </div>

                            <div class="col">
                                <div class="row mb-3">
                                    <div class="col-6">
                                        <label for="">From</label>
                                        <input type="date" class="form-control currentDateStart"
                                            name="CurrentYearStart_F" readonly>
                                    </div>
                                    <div class="col-6">
                                        <label for="">To</label>
                                        <input type="date" class="form-control currentDateEnd"
                                            name="CurrentYearEnd_F" readonly>
                                    </div>
                                </div>
                                <hr>
                                <div class="row mb-3">
                                    <div class="col-6">
                                        <label for="">Local(Kyat)</label>
                                    </div>
                                    <div class="col-6">
                                        <label for="">US($)</label>
                                    </div>
                                </div>
                            </div>

                            <div class="col">
                                <div class="row mb-3">
                                    <div class="col-6">
                                        <label for="">(Estimate)From</label>
                                        <input type="date" class="form-control" name="EstimatedYearStart_F"
                                            value="{{ $financialPosition->EstimatedYearStart }}">
                                    </div>
                                    <div class="col-6">
                                        <label for="">(Estimate)To</label>
                                        <input type="date" class="form-control" name="EstimatedYearEnd_F"
                                            value="{{ $financialPosition->EstimatedYearEnd }}">
                                    </div>
                                </div>
                                <hr>
                                <div class="row mb-3">
                                    <div class="col-6">
                                        <label for="">Local(Kyat)</label>
                                    </div>
                                    <div class="col-6">
                                        <label for="">US($)</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row mt-1">
                            <div class="col">
                                <label for="">Income</label>
                            </div>
                            <div class="col">

                            </div>
                            <div class="col">
                                <input type="number" step="any" min="0" name="LastYearIncomeKyat"
                                    class="form-control lastFinancialkyat"
                                    value="{{ $financialPosition->LastYearIncomeKyat }}">
                            </div>
                            <div class="col">
                                <input type="number" step="any" min="0" name="LastYearIncomeUS"
                                    class="form-control lastFinancialUS"
                                    value="{{ $financialPosition->LastYearIncomeUS }}">
                            </div>
                            <div class="col">
                                <input type="number" step="any" min="0" name="CurrentIncomeKyat"
                                    class="form-control currentFinancialKyat"
                                    value="{{ $financialPosition->CurrentIncomeKyat }}">
                            </div>
                            <div class="col">
                                <input type="number" step="any" min="0" name="CurrentIncomeUS"
                                    class="form-control currentFinancialUS"
                                    value="{{ $financialPosition->CurrentIncomeUS }}">
                            </div>
                            <div class="col">
                                <input type="number" step="any" min="0" name="EstimatedIncomeKyat"
                                    class="form-control estimateFinancialKyat"
                                    value="{{ $financialPosition->EstimatedIncomeKyat }}">
                            </div>
                            <div class="col">
                                <input type="number" step="any" min="0" name="EstimatedIncomeUS"
                                    class="form-control estimateFinancialUS"
                                    value="{{ $financialPosition->EstimatedIncomeUS }}">
                            </div>
                        </div>

                        <div class="row mt-3">
                            <div class="col">
                                <label for="">Expenditure In Kyat</label>
                            </div>
                            <div class="col">

                            </div>
                            <div class="col">
                                <input type="number" step="any" min="0" name="LastYearExpendKyat"
                                    class="form-control lastFinancialkyat"
                                    value="{{ $financialPosition->LastYearExpendKyat }}">
                            </div>
                            <div class="col">
                                <input type="number" step="any" min="0" name="LastYearExpendUS"
                                    class="form-control lastFinancialUS"
                                    value="{{ $financialPosition->LastYearExpendUS }}">
                            </div>
                            <div class="col">
                                <input type="number" step="any" min="0" name="CurrentExpendKyat"
                                    class="form-control currentFinancialKyat"
                                    value="{{ $financialPosition->CurrentExpendKyat }}">
                            </div>
                            <div class="col">
                                <input type="number" step="any" min="0" name="CurrentExpendUS"
                                    class="form-control currentFinancialUS"
                                    value="{{ $financialPosition->CurrentExpendUS }}">
                            </div>
                            <div class="col">
                                <input type="number" step="any" min="0" name="EstimatedExpendKyat"
                                    class="form-control estimateFinancialKyat"
                                    value="{{ $financialPosition->EstimatedExpendKyat }}">
                            </div>
                            <div class="col">
                                <input type="number" step="any" min="0" name="EstimatedExpendUS"
                                    class="form-control estimateFinancialUS"
                                    value="{{ $financialPosition->EstimatedExpendUS }}">
                            </div>
                        </div>

                        <div class="row mt-3">
                            <div class="col">
                                <label for="">Net Profit before tax In Kyat</label>
                            </div>
                            <div class="col">

                            </div>
                            <div class="col">
                                <input type="number" step="any" min="0" name="LastYearProfitPreTaxKyat"
                                    class="form-control lastFinancialkyat"
                                    value="{{ $financialPosition->LastYearProfitPreTaxKyat }}">
                            </div>
                            <div class="col">
                                <input type="number" step="any" min="0" name="LastYearProfitPreTaxUS"
                                    class="form-control lastFinancialUS"
                                    value="{{ $financialPosition->LastYearProfitPreTaxUS }}">
                            </div>
                            <div class="col">
                                <input type="number" step="any" min="0" name="CurrentProfitPreTaxKyat"
                                    class="form-control currentFinancialKyat"
                                    value="{{ $financialPosition->CurrentProfitPreTaxKyat }}">
                            </div>
                            <div class="col">
                                <input type="number" step="any" min="0" name="CurrentProfitPreTaxUS"
                                    class="form-control currentFinancialUS"
                                    value="{{ $financialPosition->CurrentProfitPreTaxUS }}">
                            </div>
                            <div class="col">
                                <input type="number" step="any" min="0" name="EstimatedProfitPreTaxKyat"
                                    class="form-control estimateFinancialKyat"
                                    value="{{ $financialPosition->EstimatedProfitPreTaxKyat }}">
                            </div>
                            <div class="col">
                                <input type="number" step="any" min="0" name="EstimatedProfitPreTaxUS"
                                    class="form-control estimateFinancialUS"
                                    value="{{ $financialPosition->EstimatedProfitPreTaxUS }}">
                            </div>
                        </div>

                        <div class="row mt-3">
                            <div class="col">
                                <label for="">Commercial Tax In Kyat</label>
                            </div>
                            <div class="col">

                            </div>
                            <div class="col">
                                <input type="number" step="any" min="0" name="LastYearCommercialTaxKyat"
                                    class="form-control lastFinancialkyat"
                                    value="{{ $financialPosition->LastYearCommercialTaxKyat }}">
                            </div>
                            <div class="col">
                                <input type="number" step="any" min="0" name="LastYearCommercialTaxUS"
                                    class="form-control lastFinancialUS"
                                    value="{{ $financialPosition->LastYearCommercialTaxUS }}">
                            </div>
                            <div class="col">
                                <input type="number" step="any" min="0" name="CurrentCommercialTaxKyat"
                                    class="form-control currentFinancialKyat"
                                    value="{{ $financialPosition->CurrentCommercialTaxKyat }}">
                            </div>
                            <div class="col">
                                <input type="number" step="any" min="0" name="CurrentCommercialTaxUS"
                                    class="form-control currentFinancialUS"
                                    value="{{ $financialPosition->CurrentCommercialTaxUS }}">
                            </div>
                            <div class="col">
                                <input type="number" step="any" min="0"
                                    name="EstimatedCommercialTaxKyat" class="form-control estimateFinancialKyat"
                                    value="{{ $financialPosition->EstimatedCommercialTaxKyat }}">
                            </div>
                            <div class="col">
                                <input type="number" step="any" min="0" name="EstimatedCommercialTaxUS"
                                    class="form-control estimateFinancialUS"
                                    value="{{ $financialPosition->EstimatedCommercialTaxUS }}">
                            </div>
                        </div>

                        <div class="row mt-3">
                            <div class="col">
                                <label for="">Income Tax In Kyat</label>
                            </div>
                            <div class="col">

                            </div>
                            <div class="col">
                                <input type="number" step="any" min="0" name="LastYearIncomeTaxKyat"
                                    class="form-control lastFinancialkyat"
                                    value="{{ $financialPosition->LastYearIncomeTaxKyat }}">
                            </div>
                            <div class="col">
                                <input type="number" step="any" min="0" name="LastYearIncomeTaxUS"
                                    class="form-control lastFinancialUS"
                                    value="{{ $financialPosition->LastYearIncomeTaxUS }}">
                            </div>
                            <div class="col">
                                <input type="number" step="any" min="0" name="CurrentIncomeTaxKyat"
                                    class="form-control currentFinancialKyat"
                                    value="{{ $financialPosition->CurrentIncomeTaxKyat }}">
                            </div>
                            <div class="col">
                                <input type="number" step="any" min="0" name="CurrentIncomeTaxUS"
                                    class="form-control currentFinancialUS"
                                    value="{{ $financialPosition->CurrentIncomeTaxUS }}">
                            </div>
                            <div class="col">
                                <input type="number" step="any" min="0" name="EstimatedIncomeTaxKyat"
                                    class="form-control estimateFinancialKyat"
                                    value="{{ $financialPosition->EstimatedIncomeTaxKyat }}">
                            </div>
                            <div class="col">
                                <input type="number" step="any" min="0" name="EstimatedIncomeTaxUS"
                                    class="form-control estimateFinancialUS"
                                    value="{{ $financialPosition->EstimatedIncomeTaxUS }}">
                            </div>
                        </div>

                        <div class="row mt-3">
                            <div class="col">
                                <label for="">Net Profit/Loss after tax In Kyat</label>
                            </div>
                            <div class="col">

                            </div>
                            <div class="col">
                                <input type="number" step="any" min="0" name="LastYearProfitPostTaxKyat"
                                    class="form-control lastFinancialkyat"
                                    value="{{ $financialPosition->LastYearProfitPostTaxKyat }}">
                            </div>
                            <div class="col">
                                <input type="number" step="any" min="0" name="LastYearProfitPostTaxUS"
                                    class="form-control lastFinancialUS"
                                    value="{{ $financialPosition->LastYearProfitPostTaxUS }}">
                            </div>
                            <div class="col">
                                <input type="number" step="any" min="0" name="CurrentProfitPostTaxKyat"
                                    class="form-control currentFinancialKyat"
                                    value="{{ $financialPosition->CurrentProfitPostTaxKyat }}">
                            </div>
                            <div class="col">
                                <input type="number" step="any" min="0" name="CurrentProfitPostTaxUS"
                                    class="form-control currentFinancialUS"
                                    value="{{ $financialPosition->CurrentProfitPostTaxUS }}">
                            </div>
                            <div class="col">
                                <input type="number" step="any" min="0"
                                    name="EstimatedProfitPostTaxKyat" class="form-control estimateFinancialKyat"
                                    value="{{ $financialPosition->EstimatedProfitPostTaxKyat }}">
                            </div>
                            <div class="col">
                                <input type="number" step="any" min="0" name="EstimatedProfitPostTaxUS"
                                    class="form-control estimateFinancialUS"
                                    value="{{ $financialPosition->EstimatedProfitPostTaxUS }}">
                            </div>
                        </div>

                        <div class="row mt-1">
                            <div class="col">
                                <label for="">Total</label>
                            </div>
                            <div class="col">

                            </div>
                            <div class="col">
                                <input type="number" step="any" min="0"
                                    name="FinancialLastYearTotalKyat" class="form-control totalLastFinancialkyat"
                                    readonly value="{{ $financialPosition->FinancialLastYearTotalKyat }}">
                            </div>
                            <div class="col">
                                <input type="number" step="any" min="0" name="FinancialLastYearTotalUS"
                                    class="form-control totalLastFinancialUS" readonly
                                    value="{{ $financialPosition->FinancialLastYearTotalUS }}">
                            </div>
                            <div class="col">
                                <input type="number" step="any" min="0" name="FinancialCurrentTotalKyat"
                                    class="form-control totalCurrentFinancialKyat" readonly
                                    value="{{ $financialPosition->FinancialCurrentTotalKyat }}">
                            </div>
                            <div class="col">
                                <input type="number" step="any" min="0" name="FinancialCurrentTotalUS"
                                    class="form-control totalCurrentFinancialUS" readonly
                                    value="{{ $financialPosition->FinancialCurrentTotalUS }}">
                            </div>
                            <div class="col">
                                <input type="number" step="any" min="0"
                                    name="FinancialEstimatedTotalKyat" class="form-control totalEstimateFinancialKyat"
                                    readonly value="{{ $financialPosition->FinancialEstimatedTotalKyat }}">
                            </div>
                            <div class="col">
                                <input type="number" step="any" min="0" name="FinancialEstimatedTotalUS"
                                    class="form-control totalEstimateFinancialUS" readonly
                                    value="{{ $financialPosition->FinancialEstimatedTotalUS }}">
                            </div>
                        </div>
                    </div>
                    <!-- From 7 End----------------------------------------------------------------------------------- -->
                    <hr>
                    <div class="d-flex justify-content-end mt-4">
                        <button type="submit" class="btn btn-secondary me-2" name="saveDraft" value="1">Save
                            Draft</button>
                        <button type="submit" class="btn btn-green me-2" name="btnSubmit" value="1"
                            onclick="return confirm('Are you sure you want to submit?')">Submit</button>
                        <a href="" class="btn btn-outline-danger">Cancel</a>
                    </div>

                </div>
            </div><!-- All Form End -->
    </div>
    </form>
    <br>


    </div>
    <script src="js/customJSFIles/annualReport.js" charset="utf-8"></script>
@endsection
