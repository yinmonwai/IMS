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
    </style>

    <div class="container ">
        <div>
            <div class="row">
                <div class="col-6">
                    <p class="my-5"><span class="mm">သို့</span><span class="en">To </span> <strong> <br /><br />
                            &nbsp; &nbsp; &nbsp; &nbsp;<span class="mm "> ဥက္ကဋ္ဌ</span> <span class="en">Chairman
                            </span> <br /> &nbsp; &nbsp; &nbsp; &nbsp;<span class="en"> Myanmar Investment
                                Commission</span><span class="mm ">မြန်မာနိုင်ငံရင်းနှီးမြှုပ်နှံကော်မရှင်</span>
                        </strong></p>
                </div>
                <div class="col-6">
                    <p class="my-5 text-end fw-bold">IA1</p>
                </div>
            </div>
            <p class="mt-4 "><span class="en mr-5">Subject:</span><span class="mm mr-5">အကြောင်းအရာ။</span>
                <span class="en"><b>Amend Land Lease Contract</b></span>
                <span class="mm"><b>အစိုးရဌာန/အစိုးရအဖွဲ့အစည်းနှင့် ချုပ်ဆိုထားသည့် စာချုပ်ပြင်ဆင်ခြင်း</b></span>
            </p>
            <p class="mt-3 fst-italic en">We hereby request for a letter of approval by the Myanmar Investment Commission
                (MIC) to amend contract.</p>
            <p class="mt-3 fst-italic mm">အစိုးရဌာန/အစိုးရအဖွဲ့အစည်းနှင့် ချုပ်ဆိုထားသည့် စာချုပ်အား ပြင်ဆင်ခွင့်ပြုပါရန်
                တင်ပြအပ်ပါသည်။</p>
        </div>
        <form action="{{ route('submitAmendContract') }}" enctype="multipart/form-data" method="POST">
            @csrf
            <div class="my-5 tabcontent">
                <label class="my-2 text-danger"><span class="en">Please fill reson details of amendment in contract list
                        by list.</span><span class="mm">စာချုပ်တွင် ပြင်ဆင်မည့် အချက်အလက်များကို အသေးစိတ်ပြည့်စုံစွာ
                        တင်ပြပါရန် * </span></label>
                <div class="border ms-2 mr-4">
                    @php
                        $i = 0;
                    @endphp
                    <div id="dynamic-attach-area" class="mt-3 px-2" value="{{ $i }}">
                        <div class="row">
                            <div class="col-md-6">
                                <label class="required" for=""><span class="en">Original</span><span
                                        class="mm">မူလ </span></label>
                                <textarea name="original[]" id="" class="form-control mt-1" required></textarea>
                            </div>
                            <div class="col-md-6">
                                <label class="required" for=""><span class="en">Amend</span><span
                                        class="mm">ယခုပြင်ဆင်ချက် </span></label>
                                <textarea name="amend[]" id="" class="form-control mt-1" required></textarea>
                            </div>
                        </div>
                        <div class="mt-3 d-flex justify-content-center">
                            <button type="button" onclick="addDynamicAttach()" id="dynamic-attach-add-more-btn"
                                class="btn btn-outline-green mb-3">+ Add More</button>
                        </div>
                    </div>
                </div>
                <div class="row mt-4">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <i class="fas fa-exclamation-triangle"></i> <!-- Font Awesome exclamation triangle icon -->
                            <ul class="list-unstyled">
                                @foreach ($errors->all() as $error)
                                    <li><i class="fas fa-caret-right"></i> {{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <div class="col-md-6">
                        <label class="required" for=""><span class="en">Cover letter (Completely written application
                                ) </span><span class="mm">ကုမ္ပဏီ၏တင်ပြစာ (ပြည့်စုံစွာရေးသားဖော်ပြထားသော
                                လျှောက်လွှာ) </span></label>
                        <input required type="file" class="form-control mt-1" name="coverLetter" accept="application/pdf">
                    </div>
                    <div class="col-md-6">
                        <label class="required" for=""><span class="en">BOD Resolution </span><span
                                class="mm">ဒါရိုက်တာအစည်းအဝေးဆုံးဖြတ်ချက် </span></label>
                        <input required type="file" accept="application/pdf" class="form-control mt-1" name="bod">
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="col-md-6">
                        <label class="required" for=""><span class="en">Old Land Contract </span><span class="mm">မူလစာချုပ်
                            </span></label>
                        <input required type="file" accept="application/pdf" class="form-control mt-1" name="oldContract">
                    </div>
                    <div class="col-md-6">
                        <label class="required" for=""><span class="en">New Land Contract </span><span
                                class="mm">ပြင်ဆင်မည့်စာချုပ်(မူကြမ်း) </span></label>
                        <input required type="file" accept="application/pdf" class="form-control mt-1" name="newContract">
                    </div>
                </div>
                {{-- <div class="row mt-3">
                <div class="col-md-6">
                    <label for=""><span class="en"> New land contract by MIC & Ministry of Law </span><span class="mm">ပြည်ထောင်စုရှေ့နေချုပ်ရုံးနှင့် MIC တို့၏ သဘောထားမှတ်ချက်နှင့်အညီ ပြင်ဆင်ထားသည့် ပြင်ဆင်မည့်စာချုပ် (အပြီးသတ်မူကြမ်း) </span></label>
                    <input type="file" class="form-control mt-1" name="micLandContract">
                </div>
                <div class="col-md-6">
                    <label for=""><span class="en">Application of amending contract by government</span><span class="mm">အစိုးရဌာန၊ အစိုးရအဖွဲ့အစည်းနှင့် ချုပ်ဆိုထားသည့် စာချုပ်ပြင်ဆင်ခြင်းကို သက်ဆိုင်ရာအစိုးရဌာန၊ အစိုးရအဖွဲ့အစည်းက ကော်မရှင်ထံတင်ပြသည့် လျှောက်ထားလွှာ </span></label>
                    <input type="file" class="form-control mt-1" name="govLandContract">
                </div>
            </div> --}}
                <hr>
                <div class="d-flex justify-content-end mt-4">
                    <button class="btn btn-green me-2">Submit</button>
                    <a href="{{ route('applyForms') }}" class="btn btn-outline-danger">Cancel</a>
                </div>
            </div>
        </form>
        <br>
    </div>
    <script>
        // Dynamic Attachment Form 1
        var i = 0;
        const dynamicAttachArea = document.getElementById("dynamic-attach-area");
        const dynamicAttachAddMoreBtn = document.getElementById("dynamic-attach-add-more-btn");

        function addDynamicAttach() {
            dynamicAttachArea.insertAdjacentHTML("beforeend",
                `

    <div class="mt-3" id='dynamic-attach-input-${i}'>
    <hr>
    <div class="row mt-2">
        <div class="col-md-6">
            <label class="required" for=""><span class="en">Original</span><span class="mm">မူလ </span></label>
            <textarea name="original[]" id="" class="form-control mt-1" required></textarea>
        </div>
        <div class="col-md-6">
            <label class="required" for=""><span class="en">Amend</span><span class="mm">ယခုပြင်ဆင်ချက် </span></label>
            <textarea name="amend[]" id="" class="form-control mt-1" required></textarea>
        </div>
    </div>

    <div class="my-3 d-flex justify-content-center">
     <button type='button' onclick="deleteDyanmicAttach('dynamic-attach-input-${i}')" class="ms-2 btn btn-danger mb-3" style="text-align:center;">Delete</button>
    </div>

    </div>



    `);

            i++;
            dynamicAttachAddMoreBtn.scrollIntoView();
        }

        function deleteDyanmicAttach(id) {
            dynamicAttachArea.removeChild(document.getElementById(id));
        }
    </script>
    <script type="text/javascript">
        var searchLand = "{{ URL::route('searchLand') }}";

        $('input[name="landContract"]').click(function() {
            if ($("#landYes").is(":checked")) {
                $('#landDiv').removeClass('d-none');
            } else {
                $('#landDiv').addClass('d-none');
            }
        });
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $('#land_id').change(function(event) {
            if ($(this).val() == '') {
                $('#landInfo').addClass('d-none');
            } else {
                $.ajax({
                    type: "get",
                    url: searchLand,
                    data: {
                        'id': $(this).val()
                    },
                    success: function(response) {
                        $('#landInfo').removeClass('d-none');
                        $('#landRentFrom').val(response.data.leaseStartDate);
                        $('#landRentTo').val(response.data.leaseEndDate);
                        $('#leasePeriod').val(response.data.leasePeriod);
                        $(".landOwnerType option[value=" + response.data.OwnerType + "").attr(
                            "selected", "selected");
                        $('#landIndName').val(response.data.Name);
                        $('#landComName').val(response.data.CompanyName);
                        $('#landComReg').val(response.data.CompanyRegistrationNo);
                        $('#landGovName').val(response.data.GovernmentName);
                        $('#landContactName').val(response.data.ContactName);
                        $('#landContactPosition').val(response.data.ContactPosition);
                        $('#landContactPhone').val(response.data.ContactPhone);
                        $('#landContactEmail').val(response.data.ContactEmail);
                        $('#landArea').val(response.data.landAreaAcres);
                        $('#landType').val(response.data.landType);
                        $('#landLeasePriceYear').val(response.data.leasePriceOneYear);
                        $('#landLeasePriceMonth').val(response.data.leasePriceOneMonth);
                        $('#rentTypes').val(response.data.rentTypes);
                        $('#landAddress').val(response.data.DetailAddress);

                        if ($(".landOwnerType option:selected").val() == 'Individual') {
                            $('.landCompany').hide();
                            $('.landGov').hide();
                            $('.landContact').hide();
                            $('.landIndividaul').show();
                        } else if ($(".landOwnerType option:selected").val() == 'Company') {
                            $('.landCompany').show();
                            $('.landGov').hide();;
                            $('.landContact').show();
                            $('.landIndividaul').hide();
                        } else {
                            $('.landCompany').hide();
                            $('.landGov').show();
                            $('.landContact').show();
                            $('.landIndividaul').hide();
                        }
                    }
                });
            }
        });
    </script>
    <script type="text/javascript">
        $('.landOwnerType').change(function(e) {
            e.preventDefault();
            var select = $(this).val();
            if (select == 'Individual') {
                $('.landCompany').hide();
                $('.landGov').hide();
                $('.landContact').hide();
                $('.landIndividaul').show();
            } else if (select == 'Company') {
                $('.landCompany').show();
                $('.landGov').hide();
                $('.landGov').find("input").val("");
                $('.landContact').show();
                $('.landIndividaul').hide();
            } else {
                $('.landCompany').hide();
                $('.landGov').show();
                $('.landContact').show();
                $('.landIndividaul').hide();
            }
        });

        function calculateLandLeasePeriod() {
            var fromDate = document.getElementById('landRentFrom').value;
            var toDate = document.getElementById('landRentTo').value;

            try {
                var result = getDateDifference(new Date(fromDate), new Date(toDate));
                var period = '';
                if (result.years != 0) {
                    period = period.concat(uniConvert(result.years) + 'နှစ် ');
                }
                if (result.months != 0) {
                    period = period.concat(uniConvert(result.months) + 'လ ');
                }
                $("#leasePeriod").val(period);

            } catch (e) {
                console.error(e);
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
@endsection
