@extends('layouts.customLayout')

@section('head')
    <script type="text/javascript" src="{{ asset('js/multiselect-dropdown.js') }}"></script>
    {{-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.13.1/css/bootstrap-select.css" /> --}}
    {{-- <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.1.1/js/bootstrap.bundle.min.js"></script> --}}
    {{-- <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.13.1/js/bootstrap-select.min.js"></script> --}}
    <link href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.min.css" rel="stylesheet" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.min.js"></script>
    <!-- Styles -->

    <script type="text/javascript" src="{{ asset('wintouni/tlsDebug.js') }}"></script>
    <script type="text/javascript" src="{{ asset('wintouni/tlsMyanmarConverter.js') }}"></script>
    <script type="text/javascript" src="{{ asset('wintouni/tlsMyanmarConverterData.js') }}"></script>
    <style>
        .profile-attach {
            margin-top: 1rem;
            margin-bottom: 1rem;
        }

        .attach-section {
            margin-top: 3rem;
            margin-bottom: 3rem;
        }

        .btn-danger:hover {
            background: red;
        }

        .selectpicker {
            width: 300px !important;
        }

        .tabcontentHead {
            display: none;
            -webkit-animation: fadeEffect 1s;
            animation: fadeEffect 1s;
        }

        .bordercontent {
            padding: 6px 12px;
            border: 1px solid green;
            -webkit-animation: fadeEffect 1s;
            animation: fadeEffect 1s;
        }

        /* Fade in tabs */
        @-webkit-keyframes fadeEffect {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        @keyframes fadeEffect {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        .mybutton {
            /* background-color: #4CAF50 !important; */
            background-color: #4CAF50;
            /* Green */
            border: none;
            color: white;
            text-align: center;
            text-decoration: none;
            display: inline-block;
            font-size: 16px;
        }

        .modal-dialog {
            min-width: 70vw;
            /* New width for default modal */
        }

        .modal-header {
            padding: 6px 12px;
            border-bottom: 1px solid #00ab46;
        }

        /* ---------------------------------------------------------------------------------------------- */
        .button {
            position: relative;
            padding: 8px 16px;
            background: #009579;
            border: none;
            outline: none;
            border-radius: 2px;
            cursor: pointer;
        }

        .button:active {
            background: #007a63;
        }

        .button__text {
            transition: all 0.2s;
        }

        .button--loading .button__text {
            visibility: hidden;
            opacity: 0;
        }

        .button--loading::after {
            content: "";
            position: absolute;
            width: 16px;
            height: 16px;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            margin: auto;
            border: 4px solid transparent;
            border-top-color: #ffffff;
            border-radius: 50%;
            animation: button-loading-spinner 1s ease infinite;
        }

        .tabcontentHead {
            display: none;
            -webkit-animation: fadeEffect 1s;
            animation: fadeEffect 1s;
        }

        @keyframes button-loading-spinner {
            from {
                transform: rotate(0turn);
            }

            to {
                transform: rotate(1turn);
            }
        }
    </style>
@endsection

@section('navbar')
    <x-navbar />
@endsection

@section('content')
    <div class="container pb-4">
        <div class="row">
            <div class="col d-flex align-items-center gap-2 g-0">
                @if ($profile->remark)
                    @includeIf('proposal.remark')
                @endif
                @if ($errors->any())
    @include('proposal.errors')
                @endif
            </div>
            <div class="ms-auto col-auto py-2 d-flex gap-4">
                <a class="fw-bold fs-5" target="_blank" href="{{ asset(env('ISIC_PATH')) }}">
                    ISIC Code
                </a>
                <a class="fw-bold fs-5" target="_blank" href="{{ asset(env('HSCODE_PATH')) }}">
                    HS Code
                </a>
            </div>
        </div>

        <x-tablinks class="mt-2 bg-light" />
        @if ($profile->status == 1)
            <div style="margin-top: 100px;!important">
                <h4 class="text-danger mt-4 text-center">Company Profile
                    အားကော်မရှင်သို့တင်ပြထားဆဲဖြစ်ပါသည်။ကော်မရှင်ခွင့်ပြုချက်ကိုစောင့်ဆိုင်းပါ။</h4>
            </div>
        @else
            <div class="row">
                <form id="myForm" class="form-inline container border border-2 py-4" method="POST" enctype="multipart/form-data">
                    @csrf
                    @yield('form')
                </form>
            </div>
            @push('modal')
                @include('proposal.land-modal')
                @include('proposal.land-rent-modal')
                @include('proposal.land-area-modal')
                @include('proposal.land-building-modal')
                @if ($profile->status === 0)
                    @include('proposal.submit-modal')
                @endif
            @endpush
        @endif
    </div>
    @if ($profile->status == 0)
    <div class="container-fluid position-sticky bottom-0 z-3">
        <div class="container">
            <div class="row">
                <div class="col-auto ms-auto justify-content-end gap-2 g-0 bg-primary-subtle p-2">
                    <button class="bg-secondary btn btn-green button btnDraft" name="btnDraft" value="1" form="myForm">
                        Save Current Section
                </button>
                    <button id="btnSubmit" class="bg-success btn btn-green button" type="button" data-bs-toggle="modal"
                        data-bs-target="#submit">
                        Submit
                </button>
            </div>
            </div>
        </div>
    </div>
        @endif

    @include('proposal.machine-modal')
    @include('proposal.raw-modal')
    @include('proposal.fellow-modal')
    @include('proposal.labour.appointed')
    @include('proposal.shareholder-modal')
    @include('proposal.shareholder-detail-modal')
    @include('proposal.director-modal')
    @include('proposal.export-country-modal')
    @include('proposal.transfer-info-modal')
    @include('proposal.loan-info-modal')
    @include('proposal.capital.capital-brought')
    @include('proposal.product-modal')
    @include('proposal.product-actual-modal')
    @include('proposal.service-modal')
    @include('proposal.service-actual-modal')
    @include('proposal.investment-period-modal')
    @include('proposal.construction-period-modal')
    @include('proposal.appointed-list-modal')
    @include('proposal.reinvestment-modal')
    @include('proposal.transfer-modal')

    @stack('modal')
@endsection

@section('scripts')
    @stack('scripts')
    <script>
        function validateFileSize(input) {
            const fileSize = input.files[0].size
            if (fileSize > 3145728) {
                alert('Attach File Size Must Be Lower Than 3 MB');
                input.value = '';
            }
        }
    </script>
    <script async>
        /**
         * Choose Investor Type (select)
         */
        $(document).ready(function() {
            let investor_type = "{{ $profile->main_investor_type }}";
            // console.log(investor_type);
            if (investor_type == 1) {
                $('#inv_individual').show();
                $('#inv_company').hide();
                $('#inv_government').hide();
            } else if (investor_type == 2) {
                $('#inv_company').show();
                $('#inv_individual').hide();
                $('#inv_government').hide();
            } else if (investor_type == 3) {
                $('#inv_government').show();
                $('#inv_individual').hide();
                $('#inv_company').hide();
            } else {
                $('#inv_government').hide();
                $('#inv_individual').hide();
                $('#inv_company').hide();
            }
            $('#investor_type').on('change', function() {
                let inv_type = $(this).val();
                let individual = document.querySelectorAll('#individual_field');
                let company = document.querySelectorAll('#company_field');
                let government = document.querySelectorAll('#government_field');

                individual.forEach(ind => {
                    ind.value = '';
                });
                $('.individual_field').val(null).trigger('change');

                company.forEach(com => {
                    com.value = '';
                });
                $('.company_field').val(null).trigger('change');

                government.forEach(gov => {
                    gov.value = '';
                });


                if (inv_type == 1) {
                    console.log("indi")
                    $('#inv_individual').show();
                    $('#inv_company').hide();
                    $('#inv_government').hide();
                } else if (inv_type == 2) {
                    console.log("com")
                    $('#inv_company').show();
                    $('#inv_individual').hide();
                    $('#inv_government').hide();
                } else if (inv_type == 3) {
                    console.log("gov")
                    $('#inv_government').show();
                    $('#inv_individual').hide();
                    $('#inv_company').hide();
                } else {
                    $('#inv_government').hide();
                    $('#inv_individual').hide();
                    $('#inv_company').hide();
                }
            });
        })


        /**
         * Choose Individual Type (radio)
         */
        $("input[name='investorRadio']").click(function() {
            let individual = document.querySelectorAll('#individual_field');
            individual.forEach(ind => {
                ind.value = '';
            });
            $('.individual_field').val(null).trigger('change');

            if ($("#investorForeign").is(":checked")) {
                $('.foreignInvestor').removeClass('d-none');
                $(".foreignInvestor").show();
                $(".localInvestor").hide();
            } else {
                $('.localInvestor').removeClass('d-none');
                $(".foreignInvestor").hide();
                $(".localInvestor").show();
            }
        });


        /**
         * Choose Parent Organization (radio)
         */
        $("input[name='parentRadio']").click(function() {
            if ($("#parentYes").is(":checked")) {
                $(".parentInfo").removeClass('d-none');
                $(".parentInfo").show();
                $('.parentCom').show();
                $('.parentGov').hide();
                $(".parentTypeSelect").find("select").val("Company");
                $('.parent_company_country').val(null).trigger('change');

            } else {
                $(".parentInfo").hide();
                $(".parentInfo").find("input").val("");
                $(".parentInfo").find("textarea").val("");
                $(".parentTypeSelect").find("select").val("Company");
                $('.parent_company_country').val(null).trigger('change');
            }
        });


        /**
         * Choose Parent Organization Type (select)
         */
        let parent_type = "{{ $profile->ParentOrganizationType }}";
        if (parent_type == 'Company') {
            $('.parentCom').show();
            $('.parentGov').hide();
        } else if (parent_type == 'Government') {
            $('.parentGov').show();
            $('.parentCom').hide();
        }
        $('.parentType').change(function(e) {
            e.preventDefault();
            var select = $(this).val();
            if (select == 'Company') {
                $('.parentCom').show();
                $(".parentGov").hide();
                $('.parentGov').find("input").val("");
                $('.parentGov').find("textarea").val("");
            } else if (select == 'Government') {
                $('.parentGov').show();
                $('.parentCom').hide();
                $('.parentCom').find("input").val("");
                $('.parentCom').find("textarea").val("");
                $('.parent_company_country').val(null).trigger('change');
            }
        });

        /**
         * Choose Ultimate Organization (radio)
         */
        $("input[name='ultimateRadio']").click(function() {
            if ($("#ultimateYes").is(":checked")) {
                $(".ultimateInfo").removeClass('d-none');
                $(".ultimateInfo").show();
                $('.ultimateCom').show();
                $('.ultimateGov').hide();
                $(".ultimateTypeSelect").find("select").val("Company");
                $('.ultimate_company_country').val(null).trigger('change');

            } else {
                $(".ultimateInfo").hide();
                $(".ultimateInfo").find("input").val("");
                $(".ultimateInfo").find("textarea").val("");
                $(".ultimateTypeSelect").find("select").val("Company");
                $('.ultimate_company_country').val(null).trigger('change');
            }
        });


        /**
         * Choose ultimate Organization Type (select)
         */
        let ultimate_type = "{{ $profile->ultimate_organization_type }}";
        if (ultimate_type == 'Company') {
            $('.ultimateCom').show();
            $('.ultimateGov').hide();
        } else if (ultimate_type == 'Government') {
            $('.ultimateGov').show();
            $('.ultimateCom').hide();
        }
        $('.ultimateType').change(function(e) {
            e.preventDefault();
            var select = $(this).val();
            if (select == 'Company') {
                $('.ultimateCom').show();
                $(".ultimateGov").hide();
                $('.ultimateGov').find("input").val("");
                $('.ultimateGov').find("textarea").val("");
            } else if (select == 'Government') {
                $('.ultimateGov').show();
                $('.ultimateCom').hide();
                $('.ultimateCom').find("input").val("");
                $('.ultimateCom').find("textarea").val("");
                $('.ultimate_company_country').val(null).trigger('change');
            }
        });


        /**
         * Appointed Labour's MIC Approve Date From To Base on Work Permit
         */
        $('#empWorkPermit').on('change', function() {
            let work_permit_id = $(this).val();
            if (work_permit_id == 1) {
                $('#empMicTo').attr('readonly', true);
            } else if (work_permit_id == 2) {
                $('#empMicTo').attr('readonly', true);
            } else if (work_permit_id == 3) {
                $('#empMicTo').attr('readonly', true);
            } else if (work_permit_id == 4) {
                $('#empMicTo').attr('readonly', true);
            } else {
                $('#empMicTo').val('');
                $('#empMicTo').attr('readonly', false);
            }
        })

        function workDurationApproveDate() {
            let work_permit_id = $('#empWorkPermit').val();
            let duration;
            if (work_permit_id == 1) {
                m = 6;
                d = 0;
                duration = m + d;
            } else if (work_permit_id == 2) {
                m = 12;
                d = 0;
                duration = m + d;
            } else if (work_permit_id == 3) {
                m = 18;
                d = 0;
                duration = m + d;
            } else if (work_permit_id == 4) {
                m = 24;
                d = 0;
                duration = m + d;
            }

            if (duration) {
                var month = parseInt(m);
                var day = parseInt(d);
                dt = new Date(document.getElementById('empMicFrom').value);
                dt.setMonth(dt.getMonth() + month);
                dt.setDate(dt.getDate() + day);
                dt.setDate(dt.getDate() - 1);
                $('#empMicTo').val(dt.toISOString().split('T')[0]);
            }

            /**
             * Check MIC Approve Date and Comission Approve Date equal or not
             */
            let comApprove = $('#comission-approval-date').val();
            let workDurationFrom = $('#empMicFrom').val();
            var btn = document.getElementById('empSubmit');
            if (comApprove != workDurationFrom) {
                $('#Alert').empty();
                btn.disabled = true;
                btn.style.background = 'darkgrey';
                document.getElementById('comission-approval-date').insertAdjacentHTML(
                    "afterend",
                    "<span class='text-danger' id='Alert'>Commision Approve date must equal to Work Permit Duration (From) </span>"
                );
            } else {
                btn.disabled = false;
                btn.style.background = '#00ab46';
                $('#Alert').empty();
            }
        }
    </script>
    <script>
        var nationality = @json($nationality);
        var country = @json($countries);
    </script>
    <script>
        $('#mImportQty, #mQty').on('input', checkImportQty);

        function checkImportQty() {
            if (parseFloat($('#mImportQty').val()) > parseFloat($('#mQty').val())) {
                $('.btnSave, .btnUpdate').attr('disabled', 'disabled');
                $('.qtyAlert').removeClass('d-none');
            } else {
                $('.btnSave, .btnUpdate').removeAttr('disabled');
                $('.qtyAlert').addClass('d-none');
            }
        }
        $('#rawImportQty, #rawQty').on('input', checkRawImportQty);

        function checkRawImportQty() {
            if (parseFloat($('#rawImportQty').val()) > parseFloat($('#rawQty').val())) {
                $('.btnSaveRaw, .btnUpdateRaw').attr('disabled', 'disabled');
                $('.qtyAlert').removeClass('d-none');
            } else {
                $('.btnSaveRaw, .btnUpdateRaw').removeAttr('disabled');
                $('.qtyAlert').addClass('d-none');
            }
        }

        function permitDateInvestDate() {
            let permitDate = $('.comPermitdate').val();
            let investmentStartDate = $('#investmentStartDate').val();
            var btn = document.getElementById('btnSubmit');
            if (permitDate != investmentStartDate) {
                $('#Alert').empty();
                btn.disabled = true;
                btn.style.background = 'darkgrey';
                document.getElementById('investmentStartDate').insertAdjacentHTML(
                    "afterend",
                    "<span class='text-danger' id='Alert'>Investment Start date must be equal to Work Permit Date </span>"
                );
            } else {
                $('#Alert').empty();
            }
        }
    </script>

    <script>
        function calculate() {
            var year = parseInt(document.getElementById('year').value) || 0;
            var month = parseInt(document.getElementById('month').value) || 0;

            if (year || month) {
                var noOfmonths = (year * 12) + month;
                dt = new Date(document.getElementById('capitalFrom').value);
                dt.setMonth(dt.getMonth() + noOfmonths);
                dt.setDate(dt.getDate() - 1)
                // console.log(dt);
                var foreign_capital_endDate = dt.toISOString().split('T')[0];
                $('#capitalTo').val(foreign_capital_endDate);
            } else {
                $('#capitalTo').val("");
            }
        }

        function calculateLandLeasePeriod() {

            // var year = parseInt(document.getElementById('leasePeriod_year').value);
            // var month = parseInt(document.getElementById('leasePeriod_month').value);
            // var noOfmonths = (year*12) + month;
            // dt = new Date(document.getElementById('capitalFrom').value);
            // dt.setMonth( dt.getMonth() + noOfmonths);
            // dt.setDate(dt.getDate() - 1)
            // console.log(dt);
            // $('#capitalTo').val(dt.toISOString().split('T')[0]);

            var year = parseInt($('#leasePeriod_year').val()) || 0;
            var month = parseInt($('#leasePeriod_month').val()) || 0;
            var day = parseInt($('#leasePeriod_date').val()) || 0;

            if (year || month || day) {
                var noOfmonths = (year * 12) + month;
                dt = new Date($('#landRentFrom').val());
                // console.log(dt.getDate(), dt.getMonth(), dt.getFullYear());

                dt.setMonth(dt.getMonth() + noOfmonths);
                dt.setDate(dt.getDate() + day);
                dt.setDate(dt.getDate() - 1);
                var land_endDate = dt.toISOString().split('T')[0];
                $('#landRentTo').val(land_endDate);
            } else {
                $('#landRentTo').val("");
            }

            // var fromDate = document.getElementById('landRentFrom').value;
            // var toDate = document.getElementById('landRentTo').value;

            // try {
            // 	var result = getDateDifference(new Date(fromDate), new Date(toDate));
            // 	var period = '';
            // 	if(result.years != 0){
            // 		period = period.concat(uniConvert(result.years)+'နှစ် ');
            // 	}
            // 	if(result.months != 0){
            // 		period = period.concat(uniConvert(result.months)+'လ ');
            // 	}
            // 	$("#leasePeriod").val(period);

            // } catch (e) {
            // 	console.error(e);
            // }
        }
        // function calculateInvPeriod() {

        // 	var fromDate = document.getElementById('investmentStartDate').value;
        // 	var toDate = document.getElementById('investmentEndDate').value;

        // 	try {
        // 		var result = getDateDifference(new Date(fromDate), new Date(toDate));
        // 		var period = '';
        // 		if(result.years != 0){
        // 			period = period.concat(uniConvert(result.years)+'နှစ် ');
        // 		}
        // 		if(result.months != 0){
        // 			period = period.concat(uniConvert(result.months)+'လ ');
        // 		}
        // 		if(result.days != 0){
        // 			period = period.concat(uniConvert(result.days)+'ရက်');
        // 		}
        // 		$("#invPeriod").val(period);

        // 	} catch (e) {
        // 		console.error(e);
        // 	}
        // }

        function calculateInvLastDate() {
            var year = parseInt(document.getElementById('invYear').value) || 0;
            var month = parseInt(document.getElementById('invMonth').value) || 0;
            var day = parseInt(document.getElementById('invDay').value) || 0;

            if (year || month || day) {
                var noOfmonths = (year * 12) + month;
                dt = new Date(document.getElementById('investmentStartDate').value);
                dt.setMonth(dt.getMonth() + noOfmonths);
                dt.setDate(dt.getDate() + day);
                dt.setDate(dt.getDate() - 1)

                var inv_endDate = dt.toISOString().split('T')[0];
                $('#investmentEndDate').val(inv_endDate);
            } else {
                $('#investmentEndDate').val("");
            }
        }

        function calculateConLastDate() {
            var year = parseInt($('#conYear').val()) || 0;
            var month = parseInt($('#conMonth').val()) || 0;
            var day = parseInt($('#conDay').val()) || 0;

            if (year || month || day) {
                var noOfmonths = (year * 12) + month;
                dt = new Date($('#conStartDate').val());

                dt.setMonth(dt.getMonth() + noOfmonths);
                dt.setDate(dt.getDate() + day);
                dt.setDate(dt.getDate() - 1);

                var con_endDate = dt.toISOString().split('T')[0];
                $('#conEndDate').val(con_endDate);
            } else {
                $('#conEndDate').val("");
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
    <!--employee-->
    <script src="{{ asset('js/customJSFiles/proposal/employee.js') }}"></script>
    <script src="{{ asset('js/customJSFiles/profile/exportCountry.js') }}"></script>

    <script src="{{ asset('js/customJSFiles/profile/reinvestment.js') }}"></script>
    {{-- Transfer Currency Js --}}
    <script src="{{ asset('js/customJSFiles/profile/transferCurrency.js') }}"></script>
    <script src="{{ asset('js/customJSFiles/profile/AppointedList.js') }}"></script>

    <script src="{{ asset('js/customJSFiles/profile/constructionPeriod.js') }}"></script>
    <script src="{{ asset('js/customJSFiles/profile/director.js') }}"></script>
    <script src="{{ asset('js/customJSFiles/profile/affiliateCompany.js') }}"></script>
    <script src="{{ asset('js/customJSFiles/profile/capitalTransferInformation.js') }}"></script>
    <script src="{{ asset('js/customJSFiles/profile/shareholder.js') }}"></script>
    <script src="{{ asset('js/customJSFiles/profile/shareholder_show.js') }}"></script>
    <script src="{{ asset('js/customJSFiles/profile/loanInformation.js') }}"></script>
    <script src="{{ asset('js/customJSFiles/profile/businessInformation.js') }}"></script>
    <script src="{{ asset('js/customJSFiles/profile/buildingInformation.js') }}"></script>
    <script src="{{ asset('js/customJSFiles/profile/land.js') }}"></script>
    <script src="{{ asset('js/customJSFiles/profile/landRent.js') }}"></script>
    <script src="{{ asset('js/customJSFiles/profile/landAera.js') }}"></script>
    <script src="{{ url('js/customJSFiles/proposal/item/proposalMachine.js') }}"></script>
    <script src="{{ asset('js/customJSFiles/proposal/item/ProposalRaw.js') }}"></script>
    <script src="{{ asset('js/customJSFiles/profile/InvPeriod.js') }}"></script>
    <script src="{{ asset('js/customJSFiles/profile/foreignCapitalBrought.js') }}"></script>

    <!-- Data Tables -->
    <script src="{{ asset('js/customJSFiles/proposal/item/ProposalProduct.js') }}"></script>
    <script src="{{ asset('js/customJSFiles/proposal/item/ProposalService.js') }}"></script>

    <script>
        $(document).ready(function() {
            // $('.comFormOfInvest').change(function (e) {
            // 	e.preventDefault();
            // 		var select=$(this).val();
            // 	if(select == '1'){
            // 		$('#contributionMMK').removeAttr('readonly');
            // 		$('#contributionUSD').attr('readonly', true);
            // 	}
            //     else if( select == "2"){
            // 		$('#contributionUSD').removeAttr('readonly');
            // 		$('#contributionMMK' ).attr('readonly', true);
            //         }
            // 	else if(select == '3'){
            // 		$('#contributionUSD,#contributionMMK').removeAttr('readonly');
            //         }
            // 	else{
            // 		$('#contributionMMK,#contributionUSD').attr('readonly', true);
            // 	}
            // });

            $("input[name='governmentRadio']").click(function() {
                if ($("#govYes").is(":checked")) {
                    $(".governmentInfo").show();
                } else {
                    $(".governmentInfo").hide();
                    $(".governmentInfo").find("input").val("");
                }
            });

            $("input[name='reinvestTaxExempt']").change(function() {
                if ($("#taxYes").is(":checked")) {
                    $("#taxExemptDiv").show();
                } else {
                    $("#taxExemptDiv").hide().find("input").val("");
                    $("#taxExemptDiv").find('select').prop('selectedIndex', 0);

                }
            });
            $("input[name='loanRadio']").click(function() {
                if ($("#loanYes").is(":checked")) {
                    $(".loanAttach").show();
                } else {
                    $(".loanAttach").hide();
                    $(".loanAttach").find("input").val("");
                }
            });
        });
    </script>

    <script>
        $(document).ready(function() {
            $(".localBusinessRatio").on("input", function() {
                var total = 100;
                var local = parseInt($(this).val());

                $(".foreignBusinessRatio").val(total - local);

            });

            $(".foreignBusinessRatio").on("input", function() {
                var total = 100;
                var foreign = parseInt($(this).val());
                $(".localBusinessRatio").val(total - foreign);
            });
            //Global Search function
            function select2(selector) {
                $(selector).select2({
                theme: "bootstrap-5",
                dropdownParent: $(selector).parent()
                });
            }
            // select2('.director_search');
            [
                '.directorNationality',
                '.shareNationality',
                '.machine_search',
                '.country2',
                '.ultiCountry',
                '.raw_search',
                '.fellow_search',
                '.fellow_search',
                '.regionselect',
                '.districtselect',
                '.townshipselect',
                '.subtownshipselect',
                '.loanType',
                '.loancountry',
                '.transferCountry',
                '.position',
                '.hscode10',
                '.hscode10_1',
                '.product_code',
                '.real_product',
                '.product_service',
                '.service_search',
            ].forEach(select2);

            $('.search').select2({
                theme: "bootstrap-5",
                width: $(this).data('width') ? $(this).data('width') : $(this).hasClass('w-100') ? '100%' :
                    'style',
                placeholder: $(this).data('placeholder'),
            });
            // $('.machine_search').select2({
            //     theme: "bootstrap-5",
            //     dropdownParent: $('#MachineModal')
            // });

            $('#empNationality').select2({
                theme: "bootstrap-5",
                width: $(this).data('width') ? $(this).data('width') : $(this).hasClass('w-100') ? '100%' :
                    'style',
                dropdownParent: "#appointed_list"
            });
            $('#empCountry').select2({
                theme: "bootstrap-5",
                width: $(this).data('width') ? $(this).data('width') : $(this).hasClass('w-100') ? '100%' :
                    'style',
                dropdownParent: "#appointed_list"
            });
        });
    </script>
    <script></script>
    <script>
        $(".local").on("input", function() {
            var sum = 0;
            var error = '';
            var local = parseInt($('#localTotal').val());
            var localArr = [];
            $('.local').each(function() {
                sum += Number($(this).val());
                localArr.push(Number($(this).val()));
                maxTotalLocal = Math.max.apply(Math, localArr);
            });
            // console.log(maxTotalLocal);
            if (local < maxTotalLocal) {
                error =
                    `<span class="text-danger ms-3">* ၁၀နှစ်အတွင်းခန့်ထားသည့် ပြည်တွင်းလူအရေအတွက်ထက်များနေပါသည် ။</span>`;
                $('.errorMsg').removeClass('d-none');
                $('.errorMsg').addClass('alert alert-danger');
                $('.errorMsg').html(error);
                $('#btnSubmit').attr('disabled', 'disabled');
                $('.btnDraft').attr('disabled', 'disabled');
            } else if (local == maxTotalLocal || local > maxTotalLocal) {
                $('.errorMsg').addClass('d-none');
                $('#btnSubmit').removeAttr('disabled');
                $('.btnDraft').removeAttr('disabled');
            }
            $("#avgLocal").val(sum / 10);
        });

        $(".foreign").on("input", function() {
            var sum = 0;
            var foreign = parseInt($('#foreignTotal').val());
            console.log(foreign);
            var foreignArr = [];
            $('.foreign').each(function() {
                sum += Number($(this).val());
                foreignArr.push(Number($(this).val()));
                maxTotalForeign = Math.max.apply(Math, foreignArr);
            });
            if (foreign < maxTotalForeign) {
                $('.errorMsg').removeClass('d-none');
                $('.errorMsg').addClass('alert alert-danger');
                $('.errorMsg').html(
                    `<span class="text-danger ms-3"> * ၁၀နှစ်အတွင်းခန့်ထားသည့် ပြည်ပလူအ‌ရေအတွက်ထက်များနေပါသည် ။</span>`
                );
                $('#btnSubmit').attr('disabled', 'disabled');
                $('.btnDraft').attr('disabled', 'disabled');

            } else if (foreign == maxTotalForeign || foreign > maxTotalForeign) {
                $('.errorMsg').addClass('d-none');
                $('#btnSubmit').removeAttr('disabled');
                $('.btnDraft').removeAttr('disabled');
            }
            $("#avgForeign").val(sum / 10);
        });

        $('.capitalCurrency').change(function(e) {
            e.preventDefault();
            var select = $(this).val();
            console.log(select);
            if (select == '1') {
                $(".currencyCapital").val("1").change();
            } else if (select == "2") {
                $(".currencyCapital").val("2").change();
            } else {
                $(".currencyCapital").val("").change();
            }
        });
    </script>

    {{-- <script>
		$(document).ready(function () {
			$('.investmentDiv').change(function (e) {
				e.preventDefault();
				if($(this).val()!= ''){
					var select=$(this).val();
					$.ajax({
						type: "get",
						url: "{{route('investmentDivision')}}",
						data: {select :select },
						dataType: "json",
						success: function (response) {

								abc ="<option class='selectBox' value='1'>" + response.data.name + "</option>";
								$("#investDiv").html(abc);
						}
					});
				}
			});
		});
	</script> --}}
    <script>
        $(document).ready(function() {
            $('#isicBtype').change(function(e) {
                e.preventDefault();

                if ($(this).find(':selected').attr('data-id') != '') {
                    var select = $(this).find(':selected').attr('data-id');
                    $.ajax({
                        type: "get",
                        url: route('fetchbusinessSector'),
                        data: {
                            id: select
                        },
                        dataType: "json",
                        success: function(response) {
                            businessSector =
                                `<option value="${response.businessSector.id}" selected> ${response.businessSector.name}</option>`
                            $('#isicSector').html(businessSector);
                        }
                    });
                } else {
                    businessSector = `<option value="">Select</option>`
                    $('#isicSector').html(businessSector);
                }
            });

        });
    </script>
    <script>
        $(document).ready(function() {
            $(".loanAttach").hide();
            $('.landCompany').hide();
            $('.landGov').hide();
            $('.landContact').show();
            $('.shareHolderType').change(function(e) {
                e.preventDefault();
                var select = $(this).val();
                if (select == 'Individual') {
                    $("#shareGovName,#shareComName,#shareGov,#shareComRegNo").addClass('d-none');
                    $('#shareGovName,#shareComName,#shareComRegNo').find("input").val("");
                    $('#shareComRegNo').find("select").val("").trigger('change');
                    $('#shareGov').find("textarea").val("");
                    $("#shareIndividual,#individualName").removeClass('d-none');
                } else if (select == 'Company') {
                    $("#shareIndividual,#individualName,#shareGovName,#shareGov").addClass('d-none');
                    $('#shareIndividual,#shareGovName,#individualName').find("input").val("");
                    $('#shareIndividual').find("select").val("").trigger('change');
                    $('#shareGov').find("textarea").val("");
                    $("#shareComName,#shareComRegNo").removeClass('d-none');
                } else {
                    $("#shareComName,#shareComRegNo,#shareIndividual,#individualName").addClass('d-none');
                    $('#shareIndividual').find("select").val("").trigger('change');
                    $("#shareGovName,#shareGov").removeClass('d-none');
                    $('#shareIndividual,#shareComName,#individualName,#shareComRegNo').find("input").val(
                        "");
                    $('#shareComRegNo').find("select").val("").trigger('change');
                }
            });
            //land data
            $('.landOwnerType').change(function(e) {
                e.preventDefault();
                var select = $(this).val();
                if (select == '1') {
                    $('.landCompany').hide();
                    $('.landCompany').find("input").val("");
                    $('.landGov').hide();
                    $('.landGov').find("input").val("");
                    $('.landContact').show();
                    $('.landContact').find("input").val("");
                    $('.landIndividaul').show();
                } else if (select == '2') {
                    $('.landCompany').show();
                    $('.landGov').hide();
                    $('.landGov').find("input").val("");
                    $('.landIndividaul').find("input").val("");
                    $('.landContact').show();
                    $('.landContact').find("input").val("");
                    $('.landIndividaul').hide();
                } else {
                    $('.landCompany').hide();
                    $('.landCompany').find("input").val("");
                    $('.landGov').show();
                    $('.landContact').show();
                    $('.landContact').find("input").val("");
                    $('.landIndividaul').hide();
                    $('.landIndividaul').find("input").val("");
                }
            });
        });
    </script>
    <script>
        $('#btn').on('click', function(e) {
            e.preventDefault();
            swal({
                title: "Are you sure?",
                text: "လျှောက်ထားသူမှပေးအပ်သည့်ဖြည်သွင်းထားသောအချက်အလက်အားလုံးသည်မှန်ကန်မှုရှိကြောင်းအာမခံပါသလား Submit လုပ်ပီးပါက ပြင်ဆင်၍ မရတော့ပါ",
                type: "warning",
                showCancelButton: true,
                confirmButtonColor: "#DD6B55",
                confirmButtonText: "Yes",
                closeOnConfirm: false
            }, function(isConfirm) {
                if (isConfirm) {
                    $('#myForm').submit();
                } else {
                    btn.classList.remove("button--loading");
                }
            });
        });
    </script>
    <script>
        $(document).ready(function() {
            $('#businessLocalCheck').change(function() {
                if (this.checked) {
                    $("#businessLocal").removeClass('d-none');
                } else {
                    $("#businessLocal").addClass('d-none');
                    $("#businessLocal").find('input').val('');
                }
            });
            $('#businessForeignCheck').change(function() {
                if (this.checked) {
                    $("#businessForeign").removeClass('d-none');
                    $("#businessForeignCountry").removeClass('d-none');
                } else {
                    $("#businessForeign").addClass('d-none');
                    $("#businessForeignCountry").addClass('d-none');
                    $("#businessForeign").find('input').val('');
                    $("#businessForeignCountry").find('select').val('');
                }
            });

        });
    </script>
    <script>
        const btn = document.querySelector(".button");
        btn.classList.add("button--loading");
        btn.classList.remove("button--loading");
    </script>

    <!--Select 2 query -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        // 	$('#InCoGo').on('change', function() {
        // 		let InCoGoVal = $('#InCoGo').val();
        // 		if (InCoGoVal === 'Individual') {
        // 			console.log('this Individual');
        // 			$("#countryNaing").css({ display: "none" });
        // 			$('#nationlityDiv').toggleClass("col-6");
        // 			$('#nrcDiv').toggleClass('col-6');
        // 		}
        // 		if (InCoGoVal === 'Company') {
        // 			console.log('this company');
        // 			$("#countryNaing").css({ display: "block" });
        // 		}
        // 		if (InCoGoVal === 'Government') {
        // 			console.log('this company');
        // 			$("#countryNaing").css({ display: "block" });
        // 		}
        // 	});
        //
    </script>
    <script>
        $(document).ready(function() {
            let investmentFormValueO = $('#investmentForm').val()
            // console.log(investmentFormValueO);
            if (investmentFormValueO == 3 || investmentFormValueO == 4) {
                $("#RomcDiv").show();
                $("#RofiDiv").show();
            } else {
                $("#RomcDiv").hide();
                $("#RofiDiv").hide();
            }
            $(".romcInput").on("input", function() {
                var total = 100;
                var local = parseInt($(this).val());
                $(".rofiInput").val(total - local);

            });

            $(".rofiInput").on("input", function() {
                var total = 100;
                var foreign = parseInt($(this).val());
                $(".romcInput").val(total - foreign);
            });

            $('#investmentForm').on('change', function() {
                $('.romcInput').val('');
                $('.rofiInput').val('');
                let investmentFormValue = $('#investmentForm').val()
                console.log(investmentFormValue);

                if (investmentFormValue == 1) {
                    $("#RomcDiv").hide();
                    $("#RofiDiv").hide();
                }
                if (investmentFormValue == 2) {
                    $("#RomcDiv").hide();
                    $("#RofiDiv").hide();
                }
                if (investmentFormValue == 0) {
                    $("#RomcDiv").hide();
                    $("#RofiDiv").hide();
                }
                if (investmentFormValue == 3) {
                    $("#RomcDiv").show();
                    $("#RofiDiv").show();
                }
                if (investmentFormValue == 4) {
                    $("#RomcDiv").show();
                    $("#RofiDiv").show();
                }
            });
        });
    </script>
    <script>
        $('.totalForm').on('input', '.amout', function() {
            var totalSum = 0;
            $('.totalForm .amout').each(function() {
                var inputValue = $(this).val();
                if ($.isNumeric(inputValue)) {
                    totalSum += parseFloat(inputValue);
                }
            });
            $('#ckltotal').val(totalSum);
            let totalValue = $('#ckltotal').val();
            $('#overText').html('');
            $('#button100').prop('disabled', false);
        });
    </script>

    <script>
        function Percentvalidate() {
            $('#totalpercent').val();
            let totalValue = $('#totalpercent').val();
            let Over100 = "* Total value of In Cash, In Kind and Loan must not exceed 100%"
            if (totalValue > 100) {
                $('#overText').html(Over100);
                $('#button100').prop('disabled', true);
            } else {
                console.log("Lower the 100");
                $('#overText').html('');
                $('#button100').prop('disabled', false);
            }
        };
    </script>

    <script>
        var i = 2;
        const moreAttach = document.getElementById("more-attach");
        const moreAttachAppendArea = document.getElementById("more-attach-append-area");

        function addMoreAttachment(id = '', name = '', href = '') {
            let required = name ? '' : ' required';
            let readonly = name ? ' readonly' : '';
            let view = name ? `<a href="${href}" class='ms-2 btn btn-primary' target="_blank">View</a>` : '';
            moreAttachAppendArea.insertAdjacentHTML("beforeend", `
            <div id='more-attach-div-${i}' class="d-flex px-1 mt-3">
                <input placeholder="description" class="form-control" name='descAttach[${id}]' value="${name}"${required}>
                <input class="ms-2 form-control" type="file" name='addAttach[${id}]'${required}>
                ${view}
                <button onclick='deleteAttach(${i})' class='ms-2 btn btn-outline-danger'><i class="fas fa-trash"></i></button>
            </div>`);
            i++;
        }

        function deleteAttach(id) {
            const input = document.getElementById(`more-attach-div-${id}`);
            moreAttachAppendArea.removeChild(input);
        }

        function deleteAttach(id) {
            const input = document.getElementById(`more-attach-div-${id}`);
            moreAttachAppendArea.removeChild(input);
        }
    </script>
    <script>
        var freezed = @js($profile->freezed);
        var canEdit = !freezed;
        const apply_times = @json(collect(['As Per Proposal'])->merge(collect(range(1, 10))->map(fn ($v) => ucfirst(num_to_word($v)) . ' Amend')));
    </script>
@endsection
