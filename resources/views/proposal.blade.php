@extends('layouts.customLayout')

@section('head')
    <script type="text/javascript" src="{{ asset('js/multiselect-dropdown.js') }}"></script>
    {{-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.13.1/css/bootstrap-select.css" /> --}}
    {{-- <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.1.1/js/bootstrap.bundle.min.js"></script> --}}
    {{-- <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.13.1/js/bootstrap-select.min.js"></script> --}}
    {{-- <link href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.min.css" rel="stylesheet" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.min.js"></script> --}}
    <link href="https://cdn.jsdelivr.net/npm/sweetalert@1.1.3/dist/sweetalert.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/sweetalert@1.1.3/dist/sweetalert.min.js"></script>
    <!-- Styles -->

    <script type="text/javascript" src="{{ asset('wintouni/tlsDebug.js') }}"></script>
    <script type="text/javascript" src="{{ asset('wintouni/tlsMyanmarConverter.js') }}"></script>
    <script type="text/javascript" src="{{ asset('wintouni/tlsMyanmarConverterData.js') }}"></script>

    <script type="text/javascript" src="{{ asset('js/beforeunload.js') }}"></script>

    <script>
        var freezed = @js($profile->freezed);
        var canEdit = !freezed;
        const apply_times = @json(collect(['As Per Proposal'])->merge(collect(range(1, 10))->map(fn($v) => ucfirst(num_to_word($v)) . ' Amend')));
    </script>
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
                <a class="fw-bold fs-5" href="{{ asset(env('INSTRUCTION_PATH')) }}" target="_blank">User Instruction</a>
                <a class="fw-bold fs-5" target="_blank" href="{{ asset(env('ISIC_PATH')) }}">
                    ISIC Code
                </a>
                <a class="fw-bold fs-5" target="_blank" href="{{ asset(env('HSCODE_PATH')) }}">
                    HS Code
                </a>
                <a class="fw-bold fs-5" target="_blank" href="{{ asset('/files/pledge.docx') }}">
                    <span class="en">(Pledge of Allegiance Format Example)</span>
                    <span class="mm">(ကတိဝန်ခံချက် နမူနာ)</span>
                </a>
            </div>
        </div>

        <x-tablinks class="mt-2 bg-light" />
        @if ($profile->status == 1 || $profile->status == 4 || $profile->status == 5 || $profile->status == 6 || $profile->status == 7 || $profile->status == 8)
            <div style="margin-top: 100px;!important">
                <h4 class="text-danger mt-4 text-center">Company Profile
                    အားကော်မရှင်သို့တင်ပြထားဆဲဖြစ်ပါသည်။ကော်မရှင်ခွင့်ပြုချက်ကိုစောင့်ဆိုင်းပါ။</h4>
            </div>
        @else
            <div class="row border border-2 p-4">
                <form id="myForm" class="form-inline container pb-4" method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    @yield('form')
                </form>
            </div>
            @push('modal')
                @if ($profile->status == 0)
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
                        <button class="bg-secondary btn btn-green button btnDraft bypass-unload" name="btnDraft" value="1"
                            form="myForm">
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
    <script>
        var nationality = @json($nationality);
        var country = @json($countries);
    </script>
    <script>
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
    {{-- <script>
        $(document).ready(function() {
            $('.comFormOfInvest').change(function(e) {
                e.preventDefault();
                var select = $(this).val();
                if (select == '1') {
                    $('#contributionMMK').removeAttr('readonly');
                    $('#contributionUSD').attr('readonly', true);
                } else if (select == "2") {
                    $('#contributionUSD').removeAttr('readonly');
                    $('#contributionMMK').attr('readonly', true);
                } else if (select == '3') {
                    $('#contributionUSD,#contributionMMK').removeAttr('readonly');
                } else {
                    $('#contributionMMK,#contributionUSD').attr('readonly', true);
                }
            });
        });
    </script> --}}

    <script>
        function select2(selector) {
            $(selector).select2({
                theme: "bootstrap-5",
                dropdownParent: $(selector).parent()
            });
        }
        $(document).ready(function() {
            //Global Search function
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
    {{-- <script>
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
    </script> --}}
    <!--Select 2 query -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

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
                <input class="ms-2 form-control" type="file" name='addAttach[${id}]'${required} accept="application/pdf">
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
@endsection
