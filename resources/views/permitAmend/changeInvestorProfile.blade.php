@extends('layouts.customLayout')


@section('navbar')
    <x-navbar />
@endsection


@section('content')
    <style>
        .border {
            padding: 10px 12px;
            border: 1px solid #7a7a52 !important;
        }

        .formborder {
            padding: 10px 25px;
            border: 1px solid #7a7a52 !important;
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
                    <p class="my-5 fw-bold text-end">IA6</p>
                </div>
            </div>
            {{-- <div>{{ $profile }}</div> --}}
            <p class="mt-4 "><span class="en mr-5">Subject:</span><span class="mm mr-5">အကြောင်းအရာ။</span>
                <span class="en"><b>Change Name of Investor and Address </b></span>
                <span class="mm"><b>ကော်မရှင် ခွင့်ပြုမိန့်ပါ ရင်းနှီးမြှုပ်နှံသူအမည် ၊ နိုင်ငံသား ၊
                        နေရပ်လိပ်စာပြင်ဆင်ခွင့်ပြုပါရန် တင်ပြခြင်း ။ </b></span>
            </p>
            {{-- <p class="mt-3 fst-italic en">We hereby request for a letter of approval by the Myanmar Investment Commission (MIC) to define commercial date.</p>
        <p class="mt-3 fst-italic mm">စီးပွားဖြစ်စတင်ဆောင်ရွက်သည့်နေ့အား သတ်မှတ်ပေးပါရန်နှင့် ဝင်ငွေခွန်ကင်းလွတ်ခွင့်ပြုပါရန် တင်ပြအပ်ပါသည်။</p> --}}
        </div>
        <div class="formborder">

            <p class="text-danger">
                <span class="mm">*ဝန်ကြီးဌာနနှင့်ဖက်စပ်ဆောင်ရွက်နေသည်ဖြစ်ပါက သက်ဆိုင်ရာဝန်ကြီးဌာနမှတစ်ဆင့်
                    မြန်မာနိုင်ငံရင်းနှီးမြှုပ်နှံကော်မရှင် သို့တင်ပြရမည်ဖြစ်ပါသည်။</span>
                <span class="en">*If it is a joint venture with the ministry, it must be submitted to the Myanmar Investment Commission through the relevant ministry.</span>
            </p>

            <div class="row">
                @if ($errors->any())
                <div class="alert alert-danger">
                    @foreach ($errors->all() as $value)
                        <p>{{ $value }}</p>
                    @endforeach
                </div>
                @endif
            </div>

            <form action="{{ route('investor.amendment.store') }}" enctype="multipart/form-data" method="POST">
                @csrf

                @include('permitAmend.oldInvestorInfo')

                {{-- <div class="row">
                    <div class="col-md-6">
                        <label for=""><span class="en"> Name of Investor</span><span
                                class="mm">ရင်းနှီးမြှုပ်နှံသူအမည်</span></label>
                        <input type="text" class="form-control mt-1" value="{{ $profile->InvestorName }}" disabled>
                    </div>
                    <div class="col-md-6">
                        <label for=""><span class="en"> Nationality</span><span class="mm">နိုင်ငံသား
                            </span></label>
                        <input type="text" class="form-control mt-1" value="{{ $profile->nationality?->NationalityName }}"
                            disabled>
                    </div>
                    @if ($profile->InvestorPassport != null)
                        <div class="col-md-6 mt-3">
                            <label for=""><span class="en"> Passport</span><span
                                    class="mm">နိုင်ငံသားကူးလက်မှတ် </span></label>
                            <input type="text" class="form-control mt-1" value="{{ $profile->InvestorPassport }}"
                                disabled>
                        </div>
                    @else
                        <div class="col-md-6 mt-3">
                            <label for=""><span class="en">NRC </span><span class="mm">နိုင်ငံသားစိစစ်ရေးကတ်
                                </span></label>
                            <input type="text" class="form-control mt-1" value="{{ $profile->NRC }}" disabled>
                        </div>
                    @endif
                    <div class="col-md-6 mt-3">
                        <label for=""><span class="en">Phone Number </span><span
                                class="mm">ဖုန်းနံပါတ်</span></label>
                        <input type="text" class="form-control mt-1" value="{{ $profile->phoneNo }}" disabled>
                    </div>
                </div>
                <div class="row">
                    @if ($profile->investorType == 'foreign')
                        <div class="row mt-2">
                            <div class="col-12 ">
                                <fieldset class="form-group">
                                    <label><span class="mm">ပြည်ပလိပ်စာ</span><span class="en">Detail Address in
                                            Foreign </span></label> <b class="text-danger">*</b>
                                    <br />
                                    <textarea class="form-control" disabled>{{ $profile->ForeignAddress }}</textarea>
                                </fieldset>
                            </div>
                        </div>
                    @endif
                </div>
                <div class="row mt-3">
                    <div class="col-12 mt-3">
                        <fieldset class="form-group">
                            <label><span class="mm">ပြည်တွင်းလိပ်စာ</span><span class="en"> Address in
                                    Local</span></label> <b class="text-danger">*</b>
                            <br />
                            <textarea class="form-control" disabled>{{ $profile->LocalAddress }}</textarea>
                        </fieldset>
                    </div>
                </div> --}}
                <!-- Name -->
                {{-- <div id="nameBox"> --}}
                    {{-- <h4 style="font-size: 20px;"><span class="en">New Information</span><span
                        class="mm">အချက်အလက်အသစ်</span></h4> --}}

                    {{-- <div class="row my-3">
                        <h4 style="font-size: 20px;"><span class="en">New Information</span><span
                                class="mm">အချက်အလက်အသစ်</span></h4>

                        <div class="col " id="investorName">
                            <label for=""><span class="en">Investor Name</span><span
                                    class="mm">အမည်</span></label>
                            <input type="text" class="form-control mt-1" name="newName">
                        </div>
                        <div class="col" id="nationality">
                            <label for=""><span class="en">Nationality</span><span class="mm">နိုင်ငံသား
                                </span></label>
                            <select name="nationality" class="form-control nationality search" required>
                                <option value="">Select</option>
                                @foreach ($nationality as $result)
                                    <option value="{{ $result->id }}">{{ $result->NationalityName }}</option>
                                @endforeach
                            </select>
                        </div>

                    </div> --}}
                    {{-- <div class="row">
                        <div class="col-6">
                            <label for=""><span class="en">Phone Number</span><span
                                    class="mm">ဖုန်းနံပါတ်</span></label>
                            <input type="text" class="form-control mt-1" name="phoneNo">
                        </div>
                        <div class="col-6 passport">
                            <label for=""><span class="en">Passport</span><span
                                    class="mm">နိုင်ငံကူးလက်မှတ်အမှတ်</span></label>
                            <input type="text" class="form-control mt-1" name="passport">
                        </div>
                        <div class="col-6 nrc">
                            <label for=""><span class="en">NRC</span><span
                                    class="mm">နိုင်ငံသားစိစစ်ရေးကတ်</span></label>
                            <input type="text" class="form-control mt-1" name="nrc">
                        </div>
                    </div> --}}

                {{-- </div> --}}

                <!-- Address -->
                {{-- <div class="mt-3">
                    <div class="row mt-2" id="addressBox">
                        <div class="col-12 ">
                            <fieldset class="form-group">
                                <label><span class="mm">ပြည်ပလိပ်စာ</span><span class="en">Detail Address in
                                        Foreign </span></label> <b class="text-danger">*</b>
                                <br />
                                <textarea class="form-control" name="newForeignAddress"></textarea>
                            </fieldset>
                        </div>
                    </div>
                    <div class="row mt-3 " id="address">
                        <div class="col-12 mt-3">
                            <fieldset class="form-group" id="local">
                                <label><span class="mm">ပြည်တွင်းလိပ်စာ</span><span class="en"> Detail Address in
                                        Local </span></label> <b class="text-danger">*</b>
                                <br />
                                <textarea class="form-control" name="newLocalAddress"></textarea>
                            </fieldset>
                        </div>
                    </div>
                </div> --}}

                <div class="row mt-2">
                    <div class="col-12 ">
                        <fieldset class="form-group">
                            <label class="required"><span class="mm">ပြောင်းလဲရသည့်အကြောင်းအရင်း </span><span class="en">Amend
                                    Reason </span></label>
                            <br />
                            <textarea class="form-control" name="amendReason" required></textarea>
                        </fieldset>
                    </div>
                </div>
                <div class="mt-3">
                    <label for=""><b>
                        <span class="en">Is there consensus from the BOD meeting regarding the change?</span>
                        <span class="mm">ပြောင်းလဲမှုနှင့်ပတ်သက်ပြီး BOD အစည်းအဝေးမှသဘောတူညီမှုရှိပါသလား ?</span>
                        </b></label>
                    <input type="radio" id="bodyes" name="bod" value="1"
                        style="width: 15px; height:15px;" checked>
                    <label for="bodyes" style="margin-right: 20px;"><span class="en">Yes </span><span
                            class="mm">Yes</span></label>

                    <input type="radio" id="bodno" name="bod" value="1"
                        style="width: 15px; height:15px;">
                    <label for="bodno"><span class="en">No </span><span class="mm">No</span></label>
                </div>
                <div>

                    <label style="font-size: 16px;" class="mt-3"> <b><span
                                class="en">Is there a change to shareholders due to changing investors?</span><span
                                class="mm">ရင်းနှီးမြှုပ်နှံသူပြောင်းလဲခြင်းကြောင့်အစုရှယ်ယာပြောင်းလဲမှုရှိပါသလား
                                ?</span></b></label>
                    <input type="radio" id="shareYes" name="shareType" value="1"
                        style="width: 15px; height:15px;">
                    <label for="shareYes" style="margin-right: 20px;"><span class="en">Yes </span><span
                            class="mm">Yes</span></label>

                    <input type="radio" id="shareNo" name="shareType" value="1"
                        style="width: 15px; height:15px;" checked>
                    <label for="shareNo"><span class="en">No </span><span class="mm">No</span></label>
                </div>

                <div class="row mt-2" id="shareAtt">
                    <div class="col-md-6">
                        <label for=""><span class="en">Share Transfer Attachment</span><span
                                class="mm">အစုရှယ်ယာ လွှဲပြောင်းခြင်းစာ</span></label>
                        <input type="file" class="form-control mt-1" name="shareTransfer">
                    </div>
                    <div class="col-md-6">
                        <label for=""><span class="en">MYCO Extract Form</span><span class="mm">MYCO
                            ထုတ်ယူမှုဖောင်</span></label>
                        <input type="file" class="form-control mt-1" name="mycoExtract">
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="col-md-6">
                        <label class="required" for=""><span class="en">Cover Letter (Reason Details) </span><span
                                class="mm">ကုမ္ပဏီတင်ပြစာ (အကြောင်းပြချက်ပြည့်စုံစွာဖြင့်တင်ပြရန်) </span></label>
                        <input type="file" class="form-control mt-1" name="coverLetter" required>
                    </div>
                    <div class="col-md-6">
                        <label class="required" for=""><span class="en">Board of Directors' resolution </span><span
                                class="mm">ဒါရိုက်တာအဖွဲ့ အစည်းအဝေးဆုံးဖြတ်ချက် </span></label>
                        <input type="file" class="form-control mt-1" name="bod" required>
                    </div>
                    <div class="col-md-6 mt-3">
                        <label class="required" for=""><span class="en">Passport Copy or NRC Card </span><span
                                class="mm">နိုင်ငံသားကူးလက်မှတ် သို့မဟုတ် မှတ်ပုံတင်ကဒ် </span></label>
                        <input type="file" class="form-control mt-1" name="passportAtt" required>
                    </div>
                    <div class="col-md-6 mt-3">
                        <label class="required" for="">
                            <span class="en">Company Extract</span>
                            <span class="mm">ကုမ္ပဏီထုတ်ယူမှုဖောင်</span>
                        </label>
                        <input type="file" class="form-control mt-1" name="companyExtract" required>
                    </div>
                    <div class="col-md-6 mt-3">
                        <label class="required" for=""><span class="en">Company Registration Certificate </span><span
                                class="mm">ကုမ္ပဏီမှတ်ပုံတင်လက်မှတ် </span></label>
                        <input type="file" class="form-control mt-1" name="comReg" required>
                    </div>
                    <div class="col-md-6 mt-3">
                        <label for=""><span class="mm">ယခင် ရင်းနှီးမြှုပ်နှံသူအမည် ၊ နိုင်ငံသား ၊ နေရပ်လိပ်စာ
                                ပြောင်းလဲခဲ့သောစာရွက်စာတမ်းများ</span><span class="en">Previous Investor Amendment
                                Attachment </span></label>
                        <input type="file" class="form-control mt-1" name="preAmend">
                        <small style="color: red;"><span
                                class="mm">တစ်ကြိမ်မှပြောင်းလဲခဲ့ခြင်းမရှိပါကထည့်ရန်မလိုပါ</span><span
                                class="en">If no previous Investor Amendment (No need to attach a file)</span></small>
                    </div>
                </div>

                <hr class="mt-3">
                <div class=" d-flex justify-content-end">
                    <button class="btn btn-green me-2">Submit</button>
                    <a href="{{ route('applyForms') }}" class="btn btn-outline-danger">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection

@section('scripts')
    <script src="{{ mix('js/customJSFiles/employees/labourAmendment.js') }}"></script>
    <script>
        $(document).ready(function() {
            $('.search').select2({
                theme: "bootstrap-5",
                width: $(this).data('width') ? $(this).data('width') : $(this).hasClass('w-100') ? '100%' :
                    'style',
                placeholder: $(this).data('placeholder'),
            });
        });
    </script>
    <script async>
        /**
         * Choose Investor Type (select)
         */
         $(document).ready(function() {
            console.log("Investor Profile");

            var affiliateComGet = "{{ route('getAffiliateCompany') }}";

            const noData =
                '<td class="text-center fw-bold text-secondary" style="height: 50px; vertical-align:middle;" colspan="9">No Data Added</td>';

            fetchAffiliateCompany();

            function fetchAffiliateCompany() {
                $.ajax({
                    type: "get",
                    url: affiliateComGet,
                    dataType: "json",
                    success: function (response) {
                        console.log(response);
                        $(".old_affiliateComList").html("");
                        if (response.affiliateCompany.length !== 0) {
                            let profileStatus = response.profile[0].status;
                            $.each(response.affiliateCompany, function (key, item) {
                                // console.log(response.affiliateCompany);
                                let companyData =
                                    "<tr>\
                                            <td>" +
                                    item.name +
                                    "</td>\
                                            <td>" +
                                    item.CountryName +
                                    "</td>";
                                if (profileStatus != 2) {
                                    companyData +=
                                        '<td><button class="btn btn-danger delete_affiliate btn-sm" type="button" value="' +
                                        item.id +
                                        '" ><i class="far fa-trash-alt"></i></button></td></tr>';
                                } else {
                                    companyData += "</tr>";
                                }
                                $(".old_affiliateComList").append(companyData);
                                $(".affiliateComList").append(companyData);

                            });
                        } else {
                            $(".old_affiliateComList").append(noData);
                            $(".affiliateComList").append(noData);
                        }
                    },
                });
            }

            let investor_type = "{{ $profile->main_investor_type }}";
            let investor_radio = "{{ $profile->investorType}}";

            console.log(typeof(investor_type)+investor_type);

            if (investor_type == "1") {
                //remove required for company
                    $('.company_inv').removeAttr('required');
                //remove required for government
                    $('.gov_inv').removeAttr('required');

                $('#old_inv_individual').show();
                $('#old_inv_company').hide();
                $('#old_inv_government').hide();

                $('#inv_individual').show();
                $('#inv_company').hide();
                $('#inv_government').hide();

                //add required to investor individual
                    $('.inv_name').attr('required','true');
                    $('.inv_address').attr('required','true');
                    if(investor_radio == "local"){
                        //local
                        $('.local_inv').attr('required','true');
                    }else{
                        //foreign
                        $('.foreign_inv').attr('required','true');
                    }
            } else if (investor_type == "2") {

                //remove required for individual
                    $('.inv_name').removeAttr('required');
                    $('.inv_address').removeAttr('required');
                    $('.local_inv').removeAttr('required');
                    $('.foreign_inv').removeAttr('required');
                //remove required for government
                    $('.gov_inv').removeAttr('required');

                //add required for company
                $('.company_inv').attr('required','true');

                $('#old_inv_company').show();
                $('#old_inv_individual').hide();
                $('#old_inv_government').hide();

                $('#inv_company').show();
                $('#inv_individual').hide();
                $('#inv_government').hide();

            } else if (investor_type == "3") {

                //remove required for individual
                    $('.inv_name').removeAttr('required');
                    $('.inv_address').removeAttr('required');
                    $('.local_inv').removeAttr('required');
                    $('.foreign_inv').removeAttr('required');
                //remove required for company
                    $('.company_inv').removeAttr('required');

                //add required for government
                    $('.gov_inv').attr('required','true');

                $('#old_inv_government').show();
                $('#old_inv_individual').hide();
                $('#old_inv_company').hide();

                $('#inv_government').show();
                $('#inv_individual').hide();
                $('#inv_company').hide();
            } else {
                $('#old_inv_government').hide();
                $('#old_inv_individual').hide();
                $('#old_inv_company').hide();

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

                    //remove required for company
                        $('.company_inv').removeAttr('required');

                    //remove required for government
                        $('.gov_inv').removeAttr('required');

                    //add required for individual
                        $('.inv_name').attr('required','true');
                        $('.inv_address').attr('required','true');

                    //show and hide form
                        $('#inv_individual').show();
                        $('#inv_company').hide();
                        $('#inv_government').hide();

                } else if (inv_type == 2) {
                    console.log("com")
                    //remove required for individual
                        $('.inv_name').removeAttr('required');
                        $('.inv_address').removeAttr('required');
                        $('.local_inv').removeAttr('required');
                        $('.foreign_inv').removeAttr('required');
                    //remove required for government
                        $('.gov_inv').removeAttr('required');

                    //add required for company
                        $('.company_inv').attr('required','true');

                    //show and hide form
                        $('#inv_company').show();
                        $('#inv_individual').hide();
                        $('#inv_government').hide();
                } else if (inv_type == 3) {
                    console.log("gov")
                    //remove required for individual
                        $('.inv_name').removeAttr('required');
                        $('.inv_address').removeAttr('required');
                        $('.local_inv').removeAttr('required');
                        $('.foreign_inv').removeAttr('required');
                    //remove required for company
                        $('.company_inv').removeAttr('required');

                    //add required for government
                        $('.gov_inv').attr('required','true');

                    //show and hide form
                        $('#inv_government').show();
                        $('#inv_individual').hide();
                        $('#inv_company').hide();
                } else {
                    $('#inv_government').hide();
                    $('#inv_individual').hide();
                    $('#inv_company').hide();
                }
            });
        });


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
                //add required to investor individual
                $('.foreign_inv').attr('required','true');
                $('.local_inv').removeAttr('required');

            } else {
                $('.localInvestor').removeClass('d-none');
                $(".foreignInvestor").hide();
                $(".localInvestor").show();

                $('.local_inv').attr('required','true');
                $('.foreign_inv').removeAttr('required');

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
            $('.old_parentCom').show();
            $('.old_parentGov').hide();

            $('.parentCom').show();
            $('.parentGov').hide();
        } else if (parent_type == 'Government') {
            $('.old_parentGov').show();
            $('.old_parentCom').hide();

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
            $('.old_ultimateCom').show();
            $('.old_ultimateGov').hide();

            $('.ultimateCom').show();
            $('.ultimateGov').hide();
        } else if (ultimate_type == 'Government') {
            $('.old_ultimateGov').show();
            $('.old_ultimateCom').hide();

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

    </script>
@endsection
