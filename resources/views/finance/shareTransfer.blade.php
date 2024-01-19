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

    <div class="container">
        <div class="mb-5">
            <div class="row">
               @if ($errors->any())
                    <div class="alert alert-danger">
                        @foreach ($errors->all() as $value)
                            <p>{{ $value }}</p>
                        @endforeach
                    </div>
                @endif
            </div>
            <div class="row">
                <div class="col-6">
                    <p class="my-5 "><span class="mm">သို့</span><span class="en">To </span> <strong> <br /><br />
                            &nbsp; &nbsp; &nbsp; &nbsp;<span class="mm "> ဥက္ကဋ္ဌ</span> <span class="en">Chairman
                            </span> <br /> &nbsp; &nbsp; &nbsp; &nbsp;<span class="en"> Myanmar Investment
                                Commission</span><span class="mm ">မြန်မာနိုင်ငံရင်းနှီးမြှုပ်နှံကော်မရှင်</span>
                        </strong></p>
                </div>
                <div class="col-6">
                    <p class="my-5 text-end fw-bold">IC3</p>
                </div>
            </div>
            <p class="mt-4 "><span class="en mr-5">Subject:</span><span class="mm mr-5">အကြောင်းအရာ။</span>
                <span class="en"><b>Change Share Transfer</b></span>
                <span class="mm"><b>အစုရှယ်ယာလွှဲပြောင်းခွင့်ပြုပါရန် တင်ပြခြင်း ။</b></span>
            </p>
            {{-- <p class="mt-3 fst-italic en">We hereby request for a letter of approval by the Myanmar Investment Commission (MIC) to define commercial date.</p>
        <p class="mt-3 fst-italic mm">စီးပွားဖြစ်စတင်ဆောင်ရွက်သည့်နေ့အား သတ်မှတ်ပေးပါရန်နှင့် ဝင်ငွေခွန်ကင်းလွတ်ခွင့်ပြုပါရန် တင်ပြအပ်ပါသည်။</p> --}}
        </div>
        <form action="{{ route('shareTransferStore') }}" class="formborder" method="post" enctype="multipart/form-data">
            @csrf
            <br>
            <label>
                <span class="mm"><b> မူလ </b></span>
                <span class="en"><b> As Per Proposal </b></span>
            </label><br>
            <div class="row">
                <div class="col-md-12 mt-1">

                    <span class="mm">ရှယ်ယာရှင်များ</span><span class="en"> Shareholders</span>
                    <br>
                    {{-- not use --}}
                    {{-- @include('finance.shareTransfer-table-old') --}}
                    @include('proposal.shareholder-table',[
                        'class'=>'shareHolderTable1', // shareHolder data for proposal from form
                        'actionOrNot'=> 0, // hide action column
                    ])
                </div>
            </div>
            <h6 class="mt-2">
                <span class="mm"><b> ယခုပြောင်းလဲမည့်အကြောင်းအရာ</b></span>
                <span class="en"><b> Information to be changed now</b></span>
            </h6>
            @error('information')
                <div class="alert alert-danger alert-dismissible">
                        {{ $message }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @enderror
            <div class="row">
                <div class="col-md-12 mt-1">
                    <span class="mm">ရှယ်ယာရှင်များ</span><span class="en"> Shareholders</span>
                    <br>
                    <button type="button" class="btn btn-sm btn-success mt-3" data-bs-toggle="modal"
                        data-bs-target="#investment_company"><i class="fa fa-plus-circle"></i> New</button>
                    <div class="form-group">
                        <div class="row">
                            <div class="col-sm-12">
                                {{-- not use --}}
                                {{-- @include('finance.shareTransfer-table-old') --}}
                                @include('proposal.shareholder-table',[
                                    'class' => 'investComTable', //shareholder data for amend
                                    'actionOrNot' => 1 //show action column
                                ])
                            </div>
                        </div>
                    </div>
                </div>
            </div>


            <div class="row mt-2">
                <div class="col-12 ">
                    <fieldset class="form-group">
                        <label class="required"><span class="mm">ပြောင်းလဲရသည့်အကြောင်းအရင်း </span><span class="en">Amend Reason
                            </span></label>
                        <br />
                        <textarea class="form-control" name="amendReason" required>{{old('amendReason')}}</textarea>
                    </fieldset>
                </div>
            </div>
            <div>
                <h4 style="font-size: 18px;" class="mt-3"><span class="en">Change Form of Investment ?</span><span
                        class="mm">ရှယ်ရာလွှဲပြောင်းခြင်းကြောင့်ရင်နှီးမြုပ်နှံမှုပုံစံပြောင်းပါသလား?</span></h4>
                <input type="radio" id="shareYes" name="shareType" value="1" style="width: 15px; height:15px;">
                <label for="shareYes" style="margin-right: 20px;"><span class="en">Yes </span><span
                        class="mm">Yes</span></label>

                <input type="radio" id="shareNo" name="shareType" value="1" style="width: 15px; height:15px;"
                    checked>
                <label for="shareNo"><span class="en">No </span><span class="mm">No</span></label>
            </div>
            <div class="row parentCom">
                <div class="col  ">
                    <label for="" class=" text-danger">ရှယ်ရာလွှဲပြောင်းခြင်းကြောင့် ရင်နှီးမြုပ်နှံမှုပုံစံ
                        ပြောင်းလဲမှုရှိပါက ရင်နှီးမြုပ်နှံမှုပုံစံပြောင်းလဲခြင်းကို ထပ်မံလျှောက်ထားရန်လိုအပ်ပါသည်။ </label>
                    {{-- <label for="" class="en text-danger">If yes, please notify or request approval from MIC to change particulars related to the investment type. You can do this in the Permit Amendment section of the Investor Portal </label> --}}
                </div>
            </div>
            <div class=" mt-3">
                <div class="row">
                    <div class="col-md-4">
                        <label class="required" for=""><span class="en">Cover Letter </span><span
                                class="mm">ကုမ္ပဏီမှလျှောက်ထားသည့်စာ
                            </span></label>
                        <input type="file" class="form-control mt-1" name="CVAttach" required accept="application/pdf">
                    </div>
                    <div class="col-md-4">
                        <label for="" class="required"><span class="en">Board of Directors' resolution </span><span
                                class="mm">ဒါရိုက်တာအဖွဲ့အစည်းအဝေးဆုံးဖြတ်ချက် </span></label>
                        <input type="file" class="form-control mt-1" name="bod" required accept="application/pdf">
                    </div>
                    <div class="col-md-4">
                        <label class="required" for=""><span class="en">Company Extract </span><span
                                class="mm">ကုမ္ပဏီအချက်အလက်အကျဉ်းချုပ် </span></label>
                        <input type="file" class="form-control mt-1" name="extract" required accept="application/pdf">
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col-md-4">
                        <label for=""><span
                                class="mm">ယခင်ရှယ်ယာလွှဲပြောင်းလဲခဲ့သောစာရွက်စာတမ်းများ</span><span
                                class="en">Previous Share Transfer </span></label>
                        <input type="file" class="form-control mt-1" name="preAmend" accept="application/pdf">
                        <small style="color: red;"><span
                                class="mm">တစ်ကြိမ်မှပြောင်းလဲခဲ့ခြင်းမရှိပါကထည့်ရန်မလိုပါ</span><span
                                class="en">If no previous form of investment amend (No need to attach a
                                file)</span></small>
                    </div>

                    <div class="col-md-4">
                        <label for="" class="required"><span class="en">Share Transfer Agreement (Draft is acceptable)
                            </span><span class="mm">အစုရှယ်ယာလွှဲပြောင်းစာချုပ် (မူကြမ်း) </span></label>
                        <input type="file" class="form-control mt-1" name="shareTransfer" required accept="application/pdf">

                    </div>
                    <div class="col-md-4">
                        <label for="" class="required"><span class="en">Form 8 (attached required documents) </span><span
                                class="mm">ပုံစံ (၈) (လိုအပ်သည့်အထောက်အထားများပူးတွဲရန်) </span></label>
                        <input type="file" class="form-control mt-1" name="form8" required accept="application/pdf">
                    </div>
                    <div class="col-md-4 mt-3">
                        <label for="" class="required"><span class="en">Recommendation letter </span><span
                                class="mm">အခွန်ကင်းရှင်းကြောင်းထောက်ခံချက်
                            </span></label>
                        <input type="file" class="form-control mt-1" name="taxFree" required accept="application/pdf">
                        <small class="form-text" style="color: red;">*<span class="en">Recommendation letter for the
                                clearance of taxes(including commitment letter for capital gain tax if necessary)</span>
                            <span class="mm">အခွန်ကင်းရှင်းကြောင်းထောက်ခံချက်(လိုအပ်ပါကအခြေပစ္စည်းလွှဲပြောင်းရောင်းချ
                                ခြင်း၊ လဲလှယ်ခြင်းမှ ရရှိသည့် မြတ်စွန်းငွေအပေါ် ပေးဆောင်ရသည့် အခွန်ကို ပေး
                                ဆောင်မည်ဖြစ်ကြောင်း ကတိခံဝန်ချက်) *</span></small>
                    </div>

                </div>
                <div class="mt-1 d-flex justify-content-center">
                    <label>
                        <b>
                            <span class="en">Any Additional Attachments ?</span>
                            <span class="mm">နောက်ထပ် ပူးတွဲပါဖိုင်များ ရှိပါသလား ။</span>
                        </b>
                    </label>
                    <div class="ms-3">
                        <input name="add-more-attach" onclick="return showHideMoreAttach(true)" type="radio">
                        <label for="">Yes</label>
                    </div>
                    <div class="ms-3">
                        <input name="add-more-attach" onclick="return showHideMoreAttach(false)" id="more-attach-no"
                            type="radio" checked>
                        <label for="">No</label>
                    </div>
                </div>
                <div id="more-attach" class="mt-3 d-none">
                    <p class="fs-5">
                        <span class="en">Additional Attachments</span>
                        <span class="mm">နောက်ထပ် ပူးတွဲပါဖိုင်များ</span>
                    </p>
                    <div id="more-attach-append-area">
                        <div class="d-flex px-1 mt-2">
                            <input class="form-control addattach" type="file" name="addAttach[]" accept="application/pdf">
                            <input placeholder="description" class="form-control ms-2 desc" type="text"
                                name="descAttach[]">
                        </div>
                    </div>

                    <div class="d-flex justify-content-center mt-3" id="add-more-attachs-btn">
                        <button type="button" onclick="addMoreAttachment()" class="btn btn-outline-green btn-sm">+ Add
                            More</button>
                    </div>
                </div>
                <hr class="mt-3">
                <div class=" d-flex justify-content-end">
                    <button class="btn btn-green me-2">Submit</button>
                    <a href="{{ route('applyForms') }}" class="btn btn-outline-danger">Cancel</a>
                </div>
            </div>
        </form>
    </div>

    @include('finance.shareTransfer-modal')

    {{-- shareholder information show old // not use  --}}
    {{-- @include('finance.shareTransfer-showInformation') --}}

@endsection

@section('scripts')
    <script>
        var nationality = @json($nationality);
        var country = @json($countries);
        var investComAmendAdd = "{{ URL::route('addAmendInvestCompany') }}";
        var investComAmendGet = "{{ URL::route('getInvestCompanyAmend') }}";
        var investComAmendDel = "{{ URL::route('deleteInvestCompanyAmend') }}";
        var investComDetail = "{{ URL::route('detailInvestCom') }}";
    </script>
    <script src="{{ mix('js/customJSFiles/profile/amendFormofInvest.js') }}"></script>

    <script>
        function select2(selector){
            $(selector).select2({
            theme: "bootstrap-5",
            dropdownParent: $(selector).parent()
            });
        }
        ['.shareNationality','.Country2 ','.ultiCountry1','.ultiCountry'].forEach(select2);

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
        $('.totalForm').on('input', '.amout', function() {
            var totalSum = 0;
            $('.totalForm .amout').each(function() {
                var inputValue = $(this).val();
                if ($.isNumeric(inputValue)) {
                    totalSum += parseFloat(inputValue);
                }
            });
            $('#ckltotal').val(totalSum);
            $('#ckltotal1').val(totalSum);
            // let totalValue = $('#ckltotal').val();
            // let totalValue1 = $('#ckltotal1').val();
            $('#overText').html('');
            $('#button100').prop('disabled', false);
        });
        $(document).ready(function() {
            const noDataHTML =
                '<td class="text-center fw-bold text-secondary" style="height: 50px; vertical-align:middle;" colspan="9">No Data Added</td>';

            $(".shareHolderType").val('Individual').trigger('change');
            // add required for individual
                $('#shareHolderName').attr('required','true');
                $('#shareNationality').attr('required','true');
                $('#sharePassport').attr('required','true');

            $('.shareHolderType').change(function(e) {
                e.preventDefault();
                var select = $(this).val();
                if (select == 'Individual') {
                    $("#shareGovName,#shareComName,#shareGov,#shareComRegNo").addClass('d-none');
                    $('#shareGovName,#shareComName,#shareComRegNo').find("input").val("");
                    $('#shareGov').find("textarea").val("");
                    $('.Country2').val("");
                    $("#shareIndividual,#individualName").removeClass('d-none');
                    // add required for individual
                        $('#shareHolderName').attr('required','true');
                        $('#shareNationality').attr('required','true');
                        $('#sharePassport').attr('required','true');
                    // remove required
                        // For company
                        $('#shareCompanyName').removeAttr('required');
                        $('#shareCompanyRegNo').removeAttr('required');
                        $('#shareCompanyRegDate').removeAttr('required');
                        $('#country2').removeAttr('required');
                        // For government
                        $('#shareGovernmentName').removeAttr('required');
                        $('#shareGovAddress').removeAttr('required');
                    // $('.shareqty').val("");
                    // $('.shareratio').val("");
                    // $('.sharerate').val("");
                    // $('.sharetotal').val("");
                    // $('.currency').val("");
                } else if (select == 'Company') {
                    $("#shareIndividual,#individualName,#shareGovName,#shareGov").addClass('d-none');
                    $('#shareIndividual,#shareGovName,#individualName').find("input").val("");
                    $('#shareIndividual').find("select").val("");
                    $('#shareGov').find("textarea").val("");
                    $("#shareComName,#shareComRegNo").removeClass('d-none');
                    // add required for company
                        $('#shareCompanyName').attr('required','true');
                        $('#shareCompanyRegNo').attr('required','true');
                        $('#shareCompanyRegDate').attr('required','true');
                        $('#country2').attr('required','true');
                    // remove required
                        // For individual
                        $('#shareHolderName').removeAttr('required');
                        $('#shareNationality').removeAttr('required');
                        $('#sharePassport').removeAttr('required');
                        // For government
                        $('#shareGovernmentName').removeAttr('required');
                        $('#shareGovAddress').removeAttr('required');
                    // $('.shareqty').val("");
                    // $('.shareratio').val("");
                    // $('.sharerate').val("");
                    // $('.sharetotal').val("");
                    // $('.currency').val("");
                } else if (select == 'Government') {
                    $("#shareComName,#shareComRegNo,#shareIndividual,#individualName").addClass('d-none');
                    $('#shareIndividual').find("select").val("");
                    $("#shareGovName,#shareGov").removeClass('d-none');
                    $('.Country2').val("");
                    $('#shareIndividual,#shareComName,#individualName,#shareComRegNo').find("input").val("");
                    // add required
                        $('#shareGovernmentName').attr('required','true');
                        $('#shareGovAddress').attr('required','true');
                    // remove required
                        // For individual
                        $('#shareHolderName').removeAttr('required');
                        $('#shareNationality').removeAttr('required');
                        $('#sharePassport').removeAttr('required');
                        // For company
                        $('#shareCompanyName').removeAttr('required','true');
                        $('#shareCompanyRegNo').removeAttr('required');
                        $('#shareCompanyRegDate').removeAttr('required');
                        $('#country2').removeAttr('required');

                    // $('.shareqty').val("");
                    // $('.shareratio').val("");
                    // $('.sharerate').val("");
                    // $('.sharetotal').val("");
                    // $('.currency').val("");
                }

            });
            $(".parentCom").hide();
            $("input[name='shareType']").click(function() {
                if ($("#shareYes").is(":checked")) {
                    $(".parentCom").show();
                    $('.comFormOfInvest').attr('required', '');
                } else {
                    $(".parentCom").hide();
                    $(".parentCom").find("select").val("");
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
                $('.desc, .addattach').prop('required', true);
                moreAttach.scrollIntoView();
            } else {
                moreAttach.classList.add("d-none");
                $('.desc, .addattach').prop('required', false);
            }
        }

        function addMoreAttachment() {
            moreAttachAppendArea.insertAdjacentHTML("beforeend", `
        <div id='more-attach-div-${i}' class="d-flex px-1 mt-2">
            <input required class="form-control" type="file" name='addAttach[]' accept="application/pdf">
            <input required placeholder="description" class="form-control ms-2" type="text" name='descAttach[]'>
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
