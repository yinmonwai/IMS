@extends('layouts.customLayout')

@section('script')
    <script type="text/javascript" src="{{ asset('js/multiselect-dropdown.js') }}"></script>
@endsection

@section('navbar')
    <x-navbar />
@endsection

@section('content')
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

        /* Style the tab */
        .tab {
            overflow: hidden;
            /*border: 1px solid #ccc;*/
            /*background-color: #f1f1f1;*/
        }

        /* Style the buttons inside the tab */
        .tabButton {
            background-color: #9894e5;
            color: white;
            float: left;
            border: none;
            outline: none;
            cursor: pointer;
            padding: 14px 16px;
            transition: 0.3s;
            font-size: 15px;
        }

        /* Change background color of buttons on hover */
        .tab button:hover {
            background-color: #7a7acf;
        }

        /* Create an active/current tablink class */
        .tab button.active {
            background-color: #524bef;
        }

        /* Style the tab content */
        .tabcontent {
            display: none;
            -webkit-animation: fadeEffect 1s;
            animation: fadeEffect 1s;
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

        .data-table {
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

        .data-table.dataTable thead th {
            padding: 10px 18px;
            border-bottom: 1px solid #222528;
            border-top: 1px solid #222528;
        }

        .data-table.dataTable thead tr {
            border-top: 1px solid #222528;
        }

        .data-table.dataTable tfoot td {
            padding: 10px 18px 6px 18px;
            border-top: 1px solid #222528;
        }

        .modal-header {
            display: flex;
            flex-shrink: 0;
            align-items: center;
            justify-content: space-between;
            padding: 6px 6px;
            border-bottom: 1px solid #00ab46;
            border-top-left-radius: calc(.3rem - 1px);
            border-top-right-radius: calc(.3rem - 1px);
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

        .tabcontent {
            display: none;
            -webkit-animation: fadeEffect 1s;
            animation: fadeEffect 1s;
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
    <script>
        function validateFileSize(input) {
            const fileSize = input.files[0].size
            if (fileSize > 3145728) {
                alert('Attach File Size Must Be Lower Than 3 MB');
                input.value = '';
            }
        }
    </script>

    {{-- {{ dd($profile->profile_attaches, $profile->profile_additional_attaches) }} --}}

    <div class="container">
        @if ($profile->status == 1)
            <div style="margin-top: 100px;!important">
                <h4 class="text-danger mt-4 text-center">Company Profile
                    အားကော်မရှင်သို့တင်ပြထားဆဲဖြစ်ပါသည်။ကော်မရှင်ခွင့်ပြုချက်ကိုစောင့်ဆိုင်းပါ။</h4>
            </div>
        @else
            <div class="tab">
                <button id="defaultOpen" class="tablinksHead companyProfile btn btn-primary active"
                    onclick="openCityTag(event, 'companyProfile')" style="opacity: 0.8; border-radius:0;">
                    <span class="en">Company Profile</span>
                    <span class="mm">ကုမ္ပဏီ အချက်အလက်</span>
                </button>
                <button class="tablinksHead remark btn btn-primary {{ $profile->remark == null ? 'd-none' : '' }}"
                    onclick="openCityTag(event, 'remark')" style="opacity: 0.8; border-radius:0; margin-left:-6px;">
                    <span class="en">Remark</span>
                    <span class="mm">မှတ်ချက်</span>
                </button>
            </div>
            @include('proposal.profile')
            @include('proposal.remark')
        @endif
    </div>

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
    @include('proposal.transfer-info-modal')

    @stack('modal')

    <script async>
        // $.fn.modal.Constructor.prototype.enforceFocus = function() {};

        if ("{{ $product }}") {
            /**
             * Show Specific Tables Based on Selected Export Type Value (Product & Service)
             */
            var PexportType = "{{ $productExportType }}";
            if (PexportType == "1") {
                $('#foreignForm').removeClass('d-none')
            } else if (PexportType == "2") {
                $('#localForm').removeClass('d-none')
            } else if (PexportType == "3") {
                $('#foreignForm').removeClass('d-none')
            } else if (PexportType == "4") {
                $('#foreignForm').removeClass('d-none')
                $('#localForm').removeClass('d-none')
            }

            /**
             * Show Selected Multiple Countires Value (Product)
             */
            @json($PECountryId).forEach((id) => {
                self[`productCountry${id}`].selected = true;
            });

        } else {
            console.log("there is no product");
        }

        if ("{{ $service }}") {
            var SexportType = "{{ $serviceExportType }}";
            if (SexportType == "1") {
                $('#foreignServiceForm').removeClass('d-none')
            } else if (SexportType == "2") {
                $('#localServiceForm').removeClass('d-none')
            } else if (SexportType == "3") {
                $('#foreignServiceForm').removeClass('d-none')
            } else if (SexportType == "4") {
                $('#foreignServiceForm').removeClass('d-none')
                $('#localServiceForm').removeClass('d-none')
            }
            /**
             * Show Selected Multiple Countires Value (Service)
             */
            @json($SECountryId).forEach((id) => {
                self[`serviceCountry${id}`].selected = true;
            });
        } else {
            console.log("there is no service");
        }


        /**
         * Choose Investor Type (select)
         */
        $(document).ready(function() {
            let investor_type = "{{ $profile->main_investor_type }}";
            // console.log(investor_type);
            if (investor_type == 1) {
                $('#inv_individual').show(800);
                $('#inv_company').hide(1000);
                $('#inv_government').hide(1000);
            } else if (investor_type == 2) {
                $('#inv_company').show(800);
                $('#inv_individual').hide(1000);
                $('#inv_government').hide(1000);
            } else if (investor_type == 3) {
                $('#inv_government').show(800);
                $('#inv_individual').hide(1000);
                $('#inv_company').hide(1000);
            } else {
                $('#inv_government').hide(1000);
                $('#inv_individual').hide(1000);
                $('#inv_company').hide(1000);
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
                    $('#inv_individual').show(800);
                    $('#inv_company').hide(1000);
                    $('#inv_government').hide(1000);
                } else if (inv_type == 2) {
                    console.log("com")
                    $('#inv_company').show(800);
                    $('#inv_individual').hide(1000);
                    $('#inv_government').hide(1000);
                } else if (inv_type == 3) {
                    console.log("gov")
                    $('#inv_government').show(800);
                    $('#inv_individual').hide(1000);
                    $('#inv_company').hide(1000);
                } else {
                    $('#inv_government').hide(1000);
                    $('#inv_individual').hide(1000);
                    $('#inv_company').hide(1000);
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
                $(".foreignInvestor").show(1000);
                $(".localInvestor").hide(1000);
            } else {
                $('.localInvestor').removeClass('d-none');
                $(".foreignInvestor").hide(1000);
                $(".localInvestor").show(1000);
            }
        });


        /**
         * Choose Parent Organization (radio)
         */
        $("input[name='parentRadio']").click(function() {
            if ($("#parentYes").is(":checked")) {
                $(".parentInfo").removeClass('d-none');
                $(".parentInfo").show(1000);
                $('.parentCom').show(800);
                $('.parentGov').hide(1000);
                $(".parentTypeSelect").find("select").val("Company");
                $('.parent_company_country').val(null).trigger('change');

            } else {
                $(".parentInfo").hide(1000);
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
            $('.parentCom').show(800);
            $('.parentGov').hide(1000);
        } else if (parent_type == 'Government') {
            $('.parentGov').show(800);
            $('.parentCom').hide(1000);
        }
        $('.parentType').change(function(e) {
            e.preventDefault();
            var select = $(this).val();
            if (select == 'Company') {
                $('.parentCom').show(800);
                $(".parentGov").hide(1000);
                $('.parentGov').find("input").val("");
                $('.parentGov').find("textarea").val("");
            } else if (select == 'Government') {
                $('.parentGov').show(800);
                $('.parentCom').hide(1000);
                $('.parentCom').find("input").val("");
                $('.parentCom').find("textarea").val("");
                $('.parent_company_country').val(null).trigger('change');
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


        /**
         * Dynamic Add Other Investment Items
         */
        var i = 1;
        const otherCapital = document.getElementById("otherCapital");

        function addCapitalOther() {

            let itemName = $('#other_item_dscp').val();
            let mmk = $('#other_item_mmk').val();
            let usd = $('#other_item_usd').val();
            if (itemName == '' && mmk == '' && usd == '') {
                $('#other_item_modal').modal('show');
                $('#otherItemError').html('<ul class="alert alert-danger alert-dismissible"></ul>');
                $('#otherItemError ul').append(
                    '<li>Item name is required.</li> <li>Myanmar kyat is required.</li><li>USD is required.</li><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close" ></button>'
                );
            }else if (itemName == '') {
                $('#other_item_modal').modal('show');
                $('#otherItemError').html('<ul class="alert alert-danger alert-dismissible"></ul>');
                $('#otherItemError ul').append(
                    '<li>Item name is required.</li><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>'
                );
            }else if (usd == '' && mmk == '') {
                $('#other_item_modal').modal('show');
                $('#otherItemError').html('<ul class="alert alert-danger alert-dismissible"></ul>');
                $('#otherItemError ul').append(
                    '<li>USD is required.</li><li>Myanmar kyat is required.</li><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>'
                );
            } else {
                $('#otherItemError').html('');
                $('#other_item_modal').modal('hide');
                $('#other_items').after(
                    `<tr id='dynamic-attach-input-${i}'>
                    <td><input class="form-control text-center" readonly name="otherDescription[]"  value="${document.getElementById('other_item_dscp').value}"> </td>
                    <td><input class="form-control" readonly value="${document.getElementById('other_item_mmk').value}" min="0" value="33" name="otherMMK[]" ></td>
                    <td class="d-flex">
                        <input class="form-control" readonly value="${document.getElementById('other_item_usd').value}" min="0" value="22" name="otherUSD[]">
                        <button type='button' onclick="deleteDyanmicAttach2('dynamic-attach-input-${i}')" class="ms-2 btn btn-sm btn-danger"><i class="far fa-trash-alt"></i></button>
                    </td>
                </tr>`);

                i++;


                // Auto Add Investment Item Value When User Click Other Button and Enter Value (Investment Capital)
                $('.mmk').on('input', function() {
                    var totalMMK = 0;
                    $('.mmk').each(function() {
                        var value = $(this).val();
                        if ($.isNumeric(value)) {
                            totalMMK += parseFloat(value);
                        }
                    })
                    $('.totalMMK').val(totalMMK);
                })

                $('.usd').on('input', function() {
                    var totalUSD = 0;
                    $('.usd').each(function() {
                        var value = $(this).val();
                        if ($.isNumeric(value)) {
                            totalUSD += parseFloat(value);
                        }
                    })
                    $('.totalUSD').val(totalUSD);
                })
            }

        }

        function deleteDyanmicAttach2(id) {
            var childItem = document.getElementById(id);
            var totalMMK = document.querySelector('.totalMMK').value;
            var totalUSD = document.querySelector('.totalUSD').value;

            var deletedItemMMKValue = childItem.childNodes[3].children[0].value;
            var deletedItemUSDValue = childItem.childNodes[5].children[0].value;

            var actualTotalMMK = totalMMK - deletedItemMMKValue;
            var actualTotalUSD = totalUSD - deletedItemUSDValue;

            document.querySelector('.totalMMK').value = actualTotalMMK;
            document.querySelector('.totalUSD').value = actualTotalUSD;

            otherCapital.removeChild(childItem);
        }
        other_item_modal.addEventListener('hidden.bs.modal', function() {
            this.querySelector('form').reset()
        })

        /**
         * Auto Add Investment Item Total Value When Page Load (Investment Capital)
         */
        var totalMMK = 0;
        $('.mmk').each(function(i, v) {
            var value = v.value;
            if ($.isNumeric(value)) {
                totalMMK += parseFloat(value);
            }
        })
        $('.totalMMK').val(totalMMK);

        var totalUSD = 0;
        $('.usd').each(function(i, v) {
            var value = v.value;
            if ($.isNumeric(value)) {
                totalUSD += parseFloat(value);
            }
        })
        $('.totalUSD').val(totalUSD);


        /**
         * Auto Add Investment Item Value When User Enter Value (Investment Capital)
         */
        $('.mmk').on('input', function() {
            var totalMMK = 0;
            $('.mmk').each(function() {
                var value = $(this).val();
                if ($.isNumeric(value)) {
                    totalMMK += parseFloat(value);
                }
            })
            $('.totalMMK').val(totalMMK);
        })

        $('.usd').on('input', function() {
            var totalUSD = 0;
            $('.usd').each(function() {
                var value = $(this).val();
                if ($.isNumeric(value)) {
                    totalUSD += parseFloat(value);
                }
            })
            $('.totalUSD').val(totalUSD);
        })
    </script>
    <script type="text/javascript">
        function othercapitaldeletebtn(capitalId) {
            if (confirm("Are you sure you want to delete this?") == true) {
                $.ajaxSetup({
                    headers: {
                        "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr(
                            "content"
                        ),
                    },
                });
                $.ajax({
                    type: "delete",
                    url: route('otherCapitalDelete', {capitalId}),
                    success: function (response) {
                        alert(response.message);
                        getothercapital();
                    },
                    error: function (response) {
                        console.log(response);
                    },
                });
            }
        }
        function getothercapital() {
            $.ajax({
                url: route('fetchothercapital'),
                type: "GET",
                dataType: "json",
                success: function (response) {
                    $(".othercapitaltb").remove();
                    let profileStatus = response.profile.status;
                    let otherdata = '';
                    $.each(response.otherCapital, function (key, item) {
                        let othercapitaldata =
                        `<tr class="othercapitaltb">
                            <td><input class="form-control text-center" name="otherDescription[]"  value="${item.description}"> </td>
                            <td><input class="form-control" value="${item.otherMMK}" min="0" name="otherMMK[]" ></td>
                            <td class="d-flex">
                                <input class="form-control" value="${item.otherUSD}" min="0" name="otherUSD[]">
                                <button type='button' onclick="othercapitaldeletebtn(${item.id})" class="ms-2 btn btn-sm btn-danger"><i class="far fa-trash-alt"></i></button>
                            </td>
                        </tr>`
                        otherdata += othercapitaldata;
                    });
                    $('#other_items').after(otherdata);
                },
                error: function (response) {
                    console.log(response);
                },
            });
        }

    </script>

    <script type="text/javascript">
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

        function openCityTag(evt, cityNameHead) {
            var i, tabcontentHead, tablinksHead;
            tabcontentHead = document.getElementsByClassName("tabcontentHead");
            for (i = 0; i < tabcontentHead.length; i++) {
                tabcontentHead[i].style.display = "none";
            }
            tablinksHead = document.getElementsByClassName("tablinksHead");
            for (i = 0; i < tablinksHead.length; i++) {
                tablinksHead[i].className = tablinksHead[i].className.replace(" active", "");
            }
            document.getElementById(cityNameHead).style.display = "block";
            evt.currentTarget.className += " active";
        }

        document.getElementById("defaultOpen").click();
    </script>
@endsection

@section('scripts')
    <script>
        function hideMachineCountry() {
            document.getElementById('importCtryContainer').classList.add('d-none');
            // document.getElementsByClassName('country_id')[0].classList.add('d-none');
            document.getElementById('m_type_container').classList.replace('col-md-6', 'col-md-12');
        }

        function showMachineCountry() {
            document.getElementById('importCtryContainer').classList.remove('d-none');
            // document.getElementsByClassName('country_id')[0].classList.remove('d-none');
            document.getElementById('m_type_container').classList.replace('col-md-12', 'col-md-6');
        }

        function hideRawCountry() {
            document.getElementById('exportCtryContainer').classList.add('d-none');
            // document.getElementsByClassName('country_id1')[0].classList.add('d-none');
            document.getElementById('r_type_container').classList.replace('col-md-6', 'col-md-12');
        }

        function showRawCountry() {
            document.getElementById('exportCtryContainer').classList.remove('d-none');
            // document.getElementsByClassName('country_id1')[0].classList.remove('d-none');
            document.getElementById('r_type_container').classList.replace('col-md-12', 'col-md-6');
        }

        $('#table3').click(() => {
            hideMachineCountry();
        });

        $('#table2').click(() => {
            showMachineCountry();
        });

        $('#table1').click(() => {
            showMachineCountry();
        });

        $('#rawTable1').click(() => {
            showRawCountry();
        });

        $('#rawTable2').click(() => {
            hideRawCountry();
        });
    </script>
    <script>
        // Machine Route
        var addMachine = "{{ URL::route('proposal.addMachine') }}";
        var editMachine = "{{ URL::route('proposal.editMachine') }}";
        var updateMachine = "{{ URL::route('proposal.updateMachine') }}";
        var deleteProposalMachine = "{{ URL::route('proposal.deleteProposalMachine') }}";

        var fetchMachine = "{{ URL::route('proposal.fetchMachine') }}";

        // Raw Route
        var addRaw = "{{ URL::route('proposal.addRaw') }}";
        var editRaw = "{{ URL::route('proposal.editRaw') }}";
        var updateRaw = "{{ URL::route('proposal.updateRaw') }}";
        var deleteProposalRaw = "{{ URL::route('proposal.deleteProposalRaw') }}";

        var fetchRaw = "{{ URL::route('proposal.fetchRaw') }}";

        var get_firstHsCode = "{{ route('get_firstHscode') }}";
        var get_secHsCode = "{{ route('get_secHscode') }}";

        // Product Route
        var addProduct = "{{ URL::route('proposal.addProduct') }}";
        var editProposalProduct = "{{ URL::route('editProposalProduct') }}";
        var updateProduct = "{{ URL::route('updateProposalProduct') }}";
        var deleteProposalProduct = "{{ URL::route('proposal.deleteProduct') }}";
        var fetchProduct = "{{ URL::route('proposal.fetchProduct') }}";
        var fetchLocalProduct = "{{ URL::route('proposal.fetchLocalProduct') }}"

        var addReinvest = "{{ URL::route('proposal.addReinvest') }}";
        var deleteReinvest = "{{ URL::route('proposal.deleteReinvest') }}";
        var fetchReinvest = "{{ URL::route('proposal.fetchReinvest') }}";

        var addInvPeriod = "{{ URL::route('addInvPeriod') }}";
        var deleteInvPeriod = "{{ URL::route('deleteInvPeriod') }}";
        var fetchInvPeriod = "{{ URL::route('fetchInvPeriod') }}";
    </script>
    <script>
        var nationality = @json($nationality);
        var country = @json($countries);
        var jointComAdd = "{{ route('addJointCompany') }}";
        var jointComGet = "{{ route('getJointCompany') }}";
        var jointComDel = "{{ route('deleteJointCompany') }}";
        var affiliateComAdd = "{{ route('addAffiliateCompany') }}";
        var affiliateComGet = "{{ route('getAffiliateCompany') }}";
        var affiliateComDel = "{{ route('deleteAffiliateCom') }}";

        var empAdd = "{{ URL::route('employee.add') }}";
        var empGet = "{{ URL::route('employee.get') }}";
        var empDel = "{{ URL::route('employee.delete') }}";

        var directorAdd = "{{ URL::route('addDirector') }}";
        var directorGet = "{{ URL::route('getDirector') }}";
        var directorDelete = "{{ URL::route('deleteDirector') }}";

        var shareholderAdd = "{{ URL::route('addShareholder') }}";
        var shareholderGet = "{{ URL::route('getShareholder') }}";
        var shareholderDel = "{{ URL::route('deleteShareholder') }}";
        var shareholderDetail = "{{ URL::route('detailShareholder') }}";
        var buildingInfoAdd = "{{ URL::route('addBuildingInfo') }}";
        var buildingInfoGet = "{{ URL::route('getBuildingInfo') }}";
        var buildingInfoDel = "{{ URL::route('deleteBuildingInfo') }}";

        var landRentAdd = "{{ URL::route('addLandRent') }}";
        var landRentDel = "{{ URL::route('deleteLandRent') }}";

        var landAreaAdd = "{{ URL::route('addLandArea') }}";
        var landAreaGet = "{{ URL::route('getLandArea') }}";
        var landAreaDel = "{{ URL::route('deleteLandArea') }}";

        var loanInfoAdd = "{{ URL::route('addLoanInfo') }}";
        var loanInfoGet = "{{ URL::route('getLoanInfo') }}";
        var loanInfoDel = "{{ URL::route('deleteLoanInfo') }}";

        var addForeignCapitalBrought = "{{ URL::route('addForeignCapitalBrought') }}";
        var getForeignCapitalBrought = "{{ URL::route('getForeignCapitalBrought') }}";
        var delForeignCapitalBrought = "{{ URL::route('delForeignCapitalBrought') }}";

        var exportCountryAdd = "{{ URL::route('addExportCountry') }}";
        var exportCountryGet = "{{ URL::route('getExportCountry') }}";
        var exportCountryDel = "{{ URL::route('deleteExportCountry') }}";

        var capitalInfoAdd = "{{ URL::route('addCapitalInfo') }}";
        var capitalInfoGet = "{{ URL::route('getCapitalInfo') }}";
        var capitalInfoDel = "{{ URL::route('deleteCapitalInfo') }}";

        var fetchBusinessZone = "{{ URL::route('fetchBusinessZone') }}";
        var fetchBusinessSector = "{{ URL::route('fetchbusinessSector') }}";

        var addLandInfo = "{{ URL::route('addLandInfo') }}";
        var fetchLandInfo = "{{ URL::route('fetchLandInfo') }}";
        var viewLandInfo = "{{ URL::route('viewLandInfo') }}";
        var deleteLandInfo = "{{ URL::route('deleteLandInfo') }}";

        var addConstructionInfo = "{{ URL::route('addConstructionInfo') }}";
        var fetchConstructionInfo = "{{ URL::route('fetchConstructionInfo') }}";
        var deleteConstructionInfo = "{{ URL::route('deleteConstructionInfo') }}";

        //appointed employee
        var addAppointedEmployee = "{{ URL::route('addAppointedEmployee') }}";
        var getAppointedEmployee = "{{ URL::route('getAppointedEmployee') }}";
        var deleteAppointedEmployee = "{{ URL::route('deleteAppointedEmployee') }}";
        var getIndividualEmployee = "{{ URL::route('getIndividualEmployee') }}";
    </script>
    <script>
        function checkImportQty() {
            if (parseFloat($('#mImportQty').val()) > parseFloat($('#mQty').val())) {
                $('.btnSave').attr('disabled', 'disabled');
                $('.qtyAlert').removeClass('d-none');
            } else {
                $('.btnSave').removeAttr('disabled');
                $('.qtyAlert').addClass('d-none');
            }
        }

        function checkRawImportQty() {
            if (parseFloat($('#rawImportQty').val()) > parseFloat($('#rawQty').val())) {
                $('.btnSave').attr('disabled', 'disabled');
                $('.qtyAlert').removeClass('d-none');
            } else {
                $('.btnSave').removeAttr('disabled');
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
            var noOfmonths = (year * 12) + month;
            dt = new Date(document.getElementById('capitalFrom').value);
            dt.setMonth(dt.getMonth() + noOfmonths);
            dt.setDate(dt.getDate() - 1)
            console.log(dt);
            $('#capitalTo').val(dt.toISOString().split('T')[0]);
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

            var noOfmonths = (year * 12) + month;

            dt = new Date($('#landRentFrom').val());
            console.log(dt.getDate(), dt.getMonth(), dt.getFullYear());

            dt.setMonth(dt.getMonth() + noOfmonths);
            dt.setDate(dt.getDate() + day);
            dt.setDate(dt.getDate() - 1);
            // console.log(dt.toISOString().split('T')[0])
            $('#landRentTo').val(dt.toISOString().split('T')[0]);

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
        $('#invYear').val(0);
        $('#invMonth').val(0);
        $('#invDay').val(0);

        function calculateInvLastDate() {
            var year = parseInt(document.getElementById('invYear').value) || 0;
            var month = parseInt(document.getElementById('invMonth').value) || 0;
            var day = parseInt(document.getElementById('invDay').value) || 0;
            var noOfmonths = (year * 12) + month;
            dt = new Date(document.getElementById('investmentStartDate').value);
            dt.setMonth(dt.getMonth() + noOfmonths);
            dt.setDate(dt.getDate() + day);
            dt.setDate(dt.getDate() - 1)
            $('#investmentEndDate').val(dt.toISOString().split('T')[0]);
        }

        $('#conYear').val(0);
        $('#conMonth').val(0);
        $('#conDay').val(0);

        function calculateConLastDate() {
            var year = parseInt($('#conYear').val()) || 0;
            var month = parseInt($('#conMonth').val()) || 0;
            var day = parseInt($('#conDay').val()) || 0;

            var noOfmonths = (year * 12) + month;

            dt = new Date($('#conStartDate').val());

            dt.setMonth(dt.getMonth() + noOfmonths);
            dt.setDate(dt.getDate() + day);
            dt.setDate(dt.getDate() - 1);
            // console.log(dt.toISOString().split('T')[0])
            $('#conEndDate').val(dt.toISOString().split('T')[0]);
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
    <script src="{{ asset('js/customJSFiles/profile/jointVenture.js') }}"></script>
    <script src="{{ asset('js/customJSFiles/profile/director.js') }}"></script>
    <script src="{{ asset('js/customJSFiles/profile/affiliateCompany.js') }}"></script>
    <script src="{{ asset('js/customJSFiles/profile/capitalTransferInformation.js') }}"></script>
    <script src="{{ asset('js/customJSFiles/profile/shareholder.js') }}"></script>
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
                    $(".governmentInfo").show(1000);
                } else {
                    $(".governmentInfo").hide(1000);
                    $(".governmentInfo").find("input").val("");
                }
            });

            $("input[name='reinvestTaxExempt']").change(function() {
                if ($("#taxYes").is(":checked")) {
                    $("#taxExemptDiv").show(1000);
                } else {
                    $("#taxExemptDiv").hide(1000).find("input").val("");
                    $("#taxExemptDiv").find('select').prop('selectedIndex', 0);

                }
            });
            $("input[name='loanRadio']").click(function() {
                if ($("#loanYes").is(":checked")) {
                    $(".loanAttach").show(1000);
                } else {
                    $(".loanAttach").hide(1000);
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

            $('.search').select2({
                theme: "bootstrap-5",
                width: $(this).data('width') ? $(this).data('width') : $(this).hasClass('w-100') ? '100%' :
                    'style',
                placeholder: $(this).data('placeholder'),
            });
            $('.machine_search').select2({
                theme: "bootstrap-5",
                dropdownParent: $('#MachineModal')
            });
            $('.raw_search').select2({
                theme: "bootstrap-5",
                dropdownParent: $('#RawModal')
            });
            // $('.product_search').select2({
            //     theme: "bootstrap-5",
            //     dropdownParent: $('#ProposalProductModal')
            // });
            $('.fellow_search').select2({
                theme: "bootstrap-5",
                dropdownParent: $('#fellowInvestCom')
            });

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
                        url: fetchBusinessSector,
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
                    $('#shareComRegNo').find("select").val("");
                    $('#shareGov').find("textarea").val("");
                    $("#shareIndividual,#individualName").removeClass('d-none');
                } else if (select == 'Company') {
                    $("#shareIndividual,#individualName,#shareGovName,#shareGov").addClass('d-none');
                    $('#shareIndividual,#shareGovName,#individualName').find("input").val("");
                    $('#shareIndividual').find("select").val("");
                    $('#shareGov').find("textarea").val("");
                    $("#shareComName,#shareComRegNo").removeClass('d-none');
                } else {
                    $("#shareComName,#shareComRegNo,#shareIndividual,#individualName").addClass('d-none');
                    $('#shareIndividual').find("select").val("");
                    $("#shareGovName,#shareGov").removeClass('d-none');
                    $('#shareIndividual,#shareComName,#individualName,#shareComRegNo').find("input").val("");
                    $('#shareComRegNo').find("select").val("");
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
                $("#RomcDiv").show(500);
                $("#RofiDiv").show(500);
            } else {
                $("#RomcDiv").hide(500);
                $("#RofiDiv").hide(500);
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
                    $("#RomcDiv").hide(500);
                    $("#RofiDiv").hide(500);
                }
                if (investmentFormValue == 2) {
                    $("#RomcDiv").hide(500);
                    $("#RofiDiv").hide(500);
                }
                if (investmentFormValue == 0) {
                    $("#RomcDiv").hide(500);
                    $("#RofiDiv").hide(500);
                }
                if (investmentFormValue == 3) {
                    $("#RomcDiv").show(500);
                    $("#RofiDiv").show(500);
                }
                if (investmentFormValue == 4) {
                    $("#RomcDiv").show(500);
                    $("#RofiDiv").show(500);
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

    <!--  Domestic and foreign products table show hide function -->
    <script>
        function ShowHideForm(status) {
            document.querySelectorAll('.PexportType').forEach(v => v.value = status.value)
            if (status.value == "0") {
                document.querySelector("#localForm").classList.add("d-none");
                document.querySelector("#foreignForm").classList.add("d-none");
            } else if (status.value == "1") {
                document.querySelector("#localForm").classList.add("d-none");
                document.querySelector("#foreignForm").classList.remove("d-none");
            } else if (status.value == "2") {
                document.querySelector("#localForm").classList.remove("d-none");
                document.querySelector("#foreignForm").classList.add("d-none");
            } else if (status.value == "3") {
                document.querySelector("#localForm").classList.add("d-none");
                document.querySelector("#foreignForm").classList.remove("d-none");
            } else if (status.value == "4") {
                document.querySelector("#localForm").classList.remove("d-none");
                document.querySelector("#foreignForm").classList.remove("d-none");
            }
        };
    </script>

    <!--  Domestic and foreign Service products table show hide function -->
    <script>
        function ShowHideServiceForm(status) {
            document.querySelectorAll('.SexportType').forEach(v => v.value = status.value)
            if (status.value == "0") {
                document.querySelector("#localServiceForm").classList.add("d-none");
                document.querySelector("#foreignServiceForm").classList.add("d-none");
            } else if (status.value == "1") {
                document.querySelector("#localServiceForm").classList.add("d-none");
                document.querySelector("#foreignServiceForm").classList.remove("d-none");
            } else if (status.value == "2") {
                document.querySelector("#localServiceForm").classList.remove("d-none");
                document.querySelector("#foreignServiceForm").classList.add("d-none");
            } else if (status.value == "3") {
                document.querySelector("#localServiceForm").classList.add("d-none");
                document.querySelector("#foreignServiceForm").classList.remove("d-none");
            } else if (status.value == "4") {
                document.querySelector("#localServiceForm").classList.remove("d-none");
                document.querySelector("#foreignServiceForm").classList.remove("d-none");
            }
        };
    </script>
    <script>
        var i = 2;
        const moreAttach = document.getElementById("more-attach");
        const moreAttachAppendArea = document.getElementById("more-attach-append-area");

        function addMoreAttachment(id= '', name = '', href = '') {
            let required = name ? '' : ' required';
            let readonly = name ? ' readonly': '';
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
        var canEdit = @js($profile->status != 2);
    </script>

    {{-- Local Capital // Foreign Capital // Total --}}
    <script>
        /**
         * When Page Load (Investment Capital)
         */
        var totalMMK2 = 0;
        $('.mmK2').each(function(i, v) {
            var value = v.value;
            if ($.isNumeric(value)) {
                totalMMK2 += parseFloat(value);
            }
        })
        $('#totalMMK2').val(totalMMK2);

        var totalUSDT2 = 0;
        $('.usdT2').each(function(i, v) {
            var value = v.value;
            if ($.isNumeric(value)) {
                totalUSDT2 += parseFloat(value);
            }
        })
        $('#totalUSDT2').val(totalUSDT2);

        /**
         * When User Enter Value (Investment Capital)
         */
        $('.mmK2').on('input', function() {
                var totalMMK2 = 0;
                $('.mmK2').each(function() {
                    var value = $(this).val();
                    if ($.isNumeric(value)) {
                        totalMMK2 += parseFloat(value);
                    }
                })
                $('#totalMMK2').val(totalMMK2);
            });
        $('.usdT2').on('input', function(){
            var totalUSDT2 = 0;
            $('.usdT2').each(function() {
                var value = $(this).val();
                if ($.isNumeric(value)) {
                    totalUSDT2 += parseFloat(value);
                }
            })
            $('#totalUSDT2').val(totalUSDT2);
        })
    </script>

    <script>
       $('input[name="tranferCur"]').click(function() {
            var checkVal = $(this).val();
            if (checkVal == 1) {
                $('#transferDiv').removeClass('d-none');
            }
            if (checkVal == 0) {
                $('#transferDiv').addClass('d-none');
            }
        });
    </script>

    <script>
        $(document).ready(function () {
            var checkVal = $("input[name='commercialChecked']:checked").val();
            if (checkVal == null) {
                $('#commercialDT').hide(500);
                $('#commercialDT2').hide(500);
            }
            if (checkVal == 1) {
                $('#commercialDT').show(500);
                $('#commercialDT2').hide(500);
            }
            if (checkVal == 2) {
                $('#commercialDT2').show(500);
                $('#commercialDT').hide(500);
            }
        });
        ($("input[name='commercialChecked']")).click(function () {
            if ( $(this).val() == 1) {
                $('#commercialDT').show(500);
                $('#commercialDT2').hide(500);
            }

            if($(this).val() == 2) {
                $('#commercialDT').hide(500);
                $('#commercialDT2').show(500);
            }
        });
    </script>
@endsection
