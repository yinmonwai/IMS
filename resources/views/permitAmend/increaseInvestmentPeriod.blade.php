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
        <div class="row">
            <div class="col-6">
            <p class="mt-5 "><span class="mm">သို့</span><span class="en">To </span> <strong> <br /><br /> &nbsp;
                    &nbsp; &nbsp; &nbsp;<span class="mm "> ဥက္ကဋ္ဌ</span> <span class="en">Chairman </span> <br />
                    &nbsp; &nbsp; &nbsp; &nbsp;<span class="en"> Myanmar Investment Commission</span><span
                        class="mm ">မြန်မာနိုင်ငံရင်းနှီးမြှုပ်နှံကော်မရှင်</span> </strong></p>
            </div>
            <div class="col-6">
                <p class="my-5 fw-bold text-end">IA3</p>
            </div>
            <p class="mt-5 "><span class="en mr-5">Subject:</span><span class="mm mr-5">အကြောင်းအရာ။</span>
                <span class="en"><b>Applying for a permit extension or endorsement extension</b></span>
                <span class="mm"><b>ခွင့်ပြုမိန့် သို့မဟုတ် အတည်ပြုမိန့် သက်တမ်း တိုးမြှင့်ခွင့်ပြုပါရန်
                        လျှောက်ထားခြင်း</b></span>
            </p>
        </div>
        <form action="{{ route('submitIncreaseInvPeriod') }}" id="myForm" class="formborder mt-5" method="post"
            enctype="multipart/form-data">
            @csrf
            <p class="text-danger"> *
                <span class="mm">ဝန်ကြီးဌာနနှင့်ဖက်ဆက်ဆောင်ရွက်နေသည်ဖြစ်ပါက သက်ဆိုင်ရာဝန်ကြီးဌာနမှတစ်ဆင့်
                မြန်မာနိုင်ငံရင်းနှီးမြှုပ်နှံကော်မရှင် သို့တင်ပြရမည်ဖြစ်ပါသည်။</span>
                <span class="en">If faxing with the ministry, it must be submitted to the Myanmar Investment Commission through the relevant ministry</span>
            </p>
            @if (count($errors) > 0)
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    @foreach ($errors->all() as $error)
                        <li>
                            <strong>{{ $error }}</strong>
                        </li>
                    @endforeach
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <p>
                <span class="mm">ခွင့်ပြုမိန့်သက်တမ်းနှင့်အတူ မြေငှားသက်တမ်းပါ တိုးမြှင့်ရန်ရှိပါက ဤ <a
                    href="{{ route('changeLocationofInv') }}">[Link]</a> တွင်လျှောက်ထားပါရန်</span>
                <span class="en">If you want to extend the lease term along with the permit term, please apply at this <a
                    href="{{ route('changeLocationofInv') }}">[Link]</a>.</span>
            </p>

            <div class="row mt-4">
                <table class="table table-bordered table-responsive text-center">
                    <thead>
                        <tr>
                            <th>
                                <strong class="mm">အကြောင်းအရာ</strong>
                                <strong class="en">Information</strong>
                            </th>
                            <th>
                                <strong class="en">Old Investment Start Date</strong>
                                <strong class="mm">ရင်းနှီးမြှုပ်နှံမှုကာလ (မှ)</strong>
                            </th>
                            <th>
                                <strong class="en">Old Investment End Date</strong>
                                <strong class="mm">ရင်းနှီးမြှုပ်နှံမှုကာလ(အထိ)</strong>
                            </th>
                            <th>
                                <strong class="en">Validity of Permit/Endorsement</strong>
                                <strong class="mm">ရင်းနှီးမြှုပ်နှံမှုသက်တမ်း</strong>
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($proposalPeriod as $proposal)
                            @php
                                if ($proposal->ApplyTimes == 0) {
                                    $information = "As Per Proposal";
                                    $informationMM = "မူလ";

                                }else if ($proposal->ApplyTimes == 1) {
                                    $information = "First Time Extension";
                                    $informationMM = "ပထမအကြိမ်";

                                }elseif ($proposal->ApplyTimes == 2) {
                                    $information = "Second Times Extension";
                                    $informationMM = "ဒုတိယအကြိမ်";

                                }else {
                                    $information = "Another Extension";
                                    $informationMM = "ထပ်တိုး";

                                }
                            @endphp
                        <tr>
                            <td>
                                <span class="mm">{{ $informationMM }}</span>
                                <span class="en">{{ $information }}</span>
                            </td>
                            <td>
                                <span class="mm">{{formatDateMM($proposal->InvestmentStartDate)}}</span>
                                <span class="en">{{formatDateEN($proposal->InvestmentStartDate)}}</span>
                            </td>
                            <td>
                                <span class="mm">{{formatDateMM($proposal->InvestmentEndDate)}}</span>
                                <span class="en">{{formatDateEN($proposal->InvestmentEndDate)}}</span>
                            </td>
                            <td>
                                <span class="mm">{{formatPeriodMM($proposal->InvYear,$proposal->InvMonth,$proposal->InvDay)}}</span>
                                <span class="en">{{formatPeriodEN($proposal->InvYear,$proposal->InvMonth,$proposal->InvDay)}}</span>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
                <div class="col-12 mt-3">
                    <fieldset class="form-group">
                        <label class="required">
                            <span class="en">Information of Investment Period</span>
                            <span class="mm">ရင်းနှီးမြှုပ်နှံမှုသက်တမ်းနှင့်ပတ်သက်သည့်အချက်အလက်
                            </span>
                        </label>
                        <select class="form-control" name="investmentType" required>
                            @php
                                $firstCount =0;
                                $secondCount =0;
                            @endphp
                            @foreach ($proposalPeriod as $proposal)
                                @php
                                    if($proposal->ApplyTimes == 1){
                                        $firstCount += 1; //ပထမအကြိမ် အရေအတွက်
                                    }elseif ($proposal->ApplyTimes == 2) {
                                        $secondCount += 1; //ဒုတိယအကြိမ် အရေအတွက်
                                    }
                                @endphp
                            @endforeach
                            <option value="">Select</option>
                                @if ($firstCount != 1)
                                    <option data-lang_mm="ပထမအကြိမ်" data-lang_en="First Time Extension" value="1">ပထမအကြိမ်</option>
                                @endif
                                @if ($secondCount != 1)
                                    <option data-lang_mm="ဒုတိယအကြိမ်" data-lang_en="Second Times Extension" value="2">ဒုတိယအကြိမ်</option>
                                @endif
                            <option data-lang_mm="ထပ်တိုး" data-lang_en="Another Extension" value="3">ထပ်တိုး</option>
                        </select>
                    </fieldset>
                </div>

                <div hidden class="col-12 mt-4">
                    <label><span class="en">Current Validity of Permit</span><span
                            class="mm">လက်ရှိရင်းနှီးမြှုပ်နှံမှုသက်တမ်း</span> </label>
                    <span class="mm"><input type="text" class="form-control mt-1" value="{{ $period }}" readonly name="period"></span>
                    <span class="en"><input type="text" class="form-control mt-1" value="{{ $periodEN }}" readonly name="periodEN"></span>

                </div>

                <div class="col-md-6 mt-4">
                    <label class="required" for=""><span class="en">Investment Period Start Date(New) </span><span
                            class="mm">ရင်းနှီးမြှုပ်နှံမှုကာလ(စတင်) </span></label>
                    <input type="date" class="form-control mt-1" name="investmentStartDate" required
                        id="investmentStartDate" oninput="calculateInvLastDate()">
                </div>
                <div class="col-md-6 mt-4">
                    <label class="required" for=""><span class="en">Investment Period End Date(New)</span><span
                            class="mm">ရင်းနှီးမြှုပ်နှံမှုကာလ(ကုန်ဆုံး)</span></label>
                    <input style="background-color:#e9ecef; opacity:1;" type="date" class="form-control mt-1" name="investmentEndDate" required id="investmentEndDate"
                        readonly>
                </div>
            </div>
            <div class="row">
                <p class="mt-3 required"><span class="mm">ယခုပြင်ဆင်မည့် ရင်းနှီးမြှုပ်နှံမှုသက်တမ်း </span><span
                        class="en">Amend Validity of Permit/Endorsement </span></p>
                <div class="col-4">
                    <fieldset class="form-group">
                        <label><span class="mm">နှစ်</span><span class="en">Year</span>
                        </label>
                        <input type="number" min="0" class="form-control mt-2" name="invYear" oninput="calculateInvLastDate()"
                            id="invYear">
                    </fieldset>
                </div>
                <div class="col-4">
                    <fieldset class="form-group">
                        <label><span class="mm">လ</span><span class="en">Month</span>
                        </label>
                        <input min="0" type="number" class="form-control mt-2" name="invMonth" oninput="calculateInvLastDate()"
                            id="invMonth">
                    </fieldset>
                </div>
                <div class="col-4">
                    <fieldset class="form-group">
                        <label><span class="mm">ရက်</span><span class="en">Day</span>
                        </label>
                        <input min="0" type="number" class="form-control mt-2" name="invDay" oninput="calculateInvLastDate()"
                            id="invDay">
                    </fieldset>
                </div>
            </div>
            {{-- <div class="row mt-3">
            <div class="col-4">
                <fieldset class="form-group">
                    <label ><span class="mm">ပိုင်ရှင်အမျိုးအစား
                        </span><span class="en">Owner of Land</span></label>
                        <select class="form-control landOwnerType mt-2" name="landOwnerType" @if ($profile != null)  disabled @endif>
                            <option value="Individual" @if ($profile != null) {{$profile->land->OwnerType == 'Individual' ? 'selected':''}} @endif>Individual</option>
                            <option value="Company"  @if ($profile != null) {{$profile->land->OwnerType == 'Company' ? 'selected':''}} @endif>Company</option>
                            <option value="Government"  @if ($profile != null) {{$profile->land->OwnerType == 'Government' ? 'selected':''}} @endif>Govermment</option>
                        </select>
                        <small class="text-danger {{$profile->land->OwnerType == 'Government' ? '':'d-none'}}">သက်ဆိုင်ရာဝန်ကြီးဌာနမှတစ်ဆင့် တင်ပြပါရန်</small>
                </fieldset>
            </div>
            <div class="col-4">
                <fieldset class="form-group">
                    <label ><span class="mm">မြေငှားသက်တမ်း(စတင်)
                        </span><span class="en">Validity of Land Grant Start Date  </span></label>
                    <input type="date" class="form-control mt-2" name="landRentFrom" @if ($profile != null) value="{{$profile->land->leaseStartDate}}" disabled @endif >
                </fieldset>
            </div>
            <div class="col-4">
                <fieldset class="form-group">
                    <label ><span class="mm">မြေငှားသက်တမ်း(ကုန်ဆုံး)
                        </span><span class="en">Validity of Land Grant End Date</span></label>
                    <input type="date" class="form-control mt-2" name="landRentTo" @if ($profile != null) value="{{$profile->land->leaseEndDate}}" disabled @endif>
                </fieldset>
            </div>

        </div> --}}

            <div class="row mt-2">
                <div class="col-12 ">
                    <fieldset class="form-group">
                        <label class="required"><span class="mm">ပြောင်းလဲရသည့်အကြောင်းအရင်း</span><span class="en">Reason
                            </span></label>
                        <br />
                        <textarea required class="form-control mt-1" name="reason"></textarea>
                    </fieldset>
                </div>
            </div>
            <h4 style="font-size: 15px;" class="mt-3"><span class="en">Attachments</span><span
                    class="mm">ဖိုင်တွဲများ</span></h4>
            <div class="row mt-3">
                <div class="col-md-6">
                    <label class="required" for=""><span class="en">Cover Letter (Reason Details) </span><span
                            class="mm">ကုမ္ပဏီတင်ပြစာ </span></label>
                    <input type="file" class="form-control mt-1" name="coverLetter" required  accept="application/pdf">
                </div>
                <div class="col-md-6">
                    <label class="required" for=""><span class="en">Board of Direcotrs' resolution </span><span
                            class="mm">ဒါရိုက်တာအဖွဲ့အစည်းအဝေးဆုံးဖြတ်ချက် </span></label>
                    <input type="file" class="form-control mt-1" name="bod" required  accept="application/pdf">
                </div>
            </div>
            <div class="row mt-3">
                <div class="col-md-6">
                    <label class="required" for=""><span class="en">Land Contract </span><span
                            class="mm">မြေငှားစာချူပ် </span></label>
                    <input type="file" class="form-control mt-1" name="landContract" required  accept="application/pdf">
                </div>
                <div class="col-md-6">
                    <label class="required" for=""><span class="en">Tax incentive evidence </span><span
                            class="mm">အခွန်ကင်းရှင်းကြောင်း အထောက်အထား </span></label>
                    <input type="file" class="form-control mt-1" name="evidence" required  accept="application/pdf">
                </div>
                <div class="col-6 form-group mt-2">
                    <fieldset class="form-group">
                        <label class="required"><span class="mm">မြေပိုင်ဆိုင်မှုအထောက်အထား(မြေဂရန်) </span><span
                                class="en">Evidence of Owner of Land </span></label>
                        <input required type="file" accept="application/pdf" class="form-control mt-2"
                            name="landOwnerEvidence">
                    </fieldset>
                </div>
            </div>
            <div class="row mt-3">
                <small class="text-danger my-2">
                    <span class="mm">ယခင်တိုးမြှင့်စာရှိပါက ဖိုင်တွဲရန်</span>
                    <span class="en">Attach a previous extension letter, if any</span>
                </small>
                <div class="col-md-6 p-3">
                    <div id="dynamic-attach-area2">
                        <label><span class="en">MIC Approve Letter</span><span
                                class="mm">ယခင်ကော်မရှင်ခွင့်ပြုစာ</span></label>
                        <div class="d-flex">
                            <input type="file" class="form-control mt-1" accept="application/pdf" name="addatt[]" />
                        </div>
                    </div>
                    <div class="mt-3 d-flex justify-content-center">
                        <button type="button" onclick="addDynamicAttach2()" id="dynamic-attach-add-more-btn2"
                            class="btn btn-sm btn-outline-green">+ Add More</button>
                    </div>
                </div>
                <hr class="mt-3">
                <div class=" d-flex justify-content-end">
                    <button class="btn btn-green me-2" id="btnSubmit"
                        {{ $profile->land?->OwnerType == 'Government' ? 'disabled' : '' }}>Submit</button>
                        <a href="{{ route('applyForms') }}" class="btn btn-outline-danger">Cancel</a>
                </div>
            </div>
        </form>
        <br><br>
    </div>
@endsection

@section('scripts')
    <script>
        $(document).ready(function() {
            $("#shareAtt").hide();
            $("input[name='shareType']").click(function() {
                if ($("#shareYes").is(":checked")) {
                    $("#shareAtt").show(1000);
                } else {
                    $("#shareAtt").hide(1000);
                    $("#shareAtt").find("input").val("");
                }
            });

            $('#landOwner').change(function(event) {
                event.preventDefault();
                var select = $(this).val();
                if (select == 'government') {
                    $('#btnSubmit').attr('disabled', 'disabled');
                    $('#landOwnerAlert').removeClass('d-none');
                } else {
                    $('#btnSubmit').removeAttr('disabled');
                    $('#landOwnerAlert').addClass('d-none');
                }
            });
        });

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
                $('#investmentEndDate').val(dt.toISOString().split('T')[0]);
            }else{
                $('#investmentEndDate').val("");
            }

        }
    </script>
    <script>
        // Dynamic Attachment Form
        var i = 0;
        const dynamicAttachArea2 = document.getElementById("dynamic-attach-area2");
        const dynamicAttachAddMoreBtn2 = document.getElementById("dynamic-attach-add-more-btn2");

        function addDynamicAttach2() {
            dynamicAttachArea2.insertAdjacentHTML("beforeend",
                `
        <div class="d-flex mt-3" id='dynamic-attach-input-${i}'>
            <input type="file" class="form-control" accept="application/pdf" name="addatt[]" />

            <button type='button' onclick="deleteDyanmicAttach2('dynamic-attach-input-${i}')" class="ms-2 btn btn-sm btn-danger" style="">Delete</button>
        </div>
        `);

            i++;
            dynamicAttachAddMoreBtn2.scrollIntoView();
        }

        function deleteDyanmicAttach2(id) {
            dynamicAttachArea2.removeChild(document.getElementById(id));
        }
    </script>
@endsection
