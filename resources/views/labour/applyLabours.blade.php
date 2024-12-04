@extends('layouts.customLayout')

@section('navbar')
    <x-navbar />
@endsection

@section('content')
    <div id="headers-section" class="mx-auto" style="width: 90%;">
        <div class="d-flex justify-content-between">
            <h4 class="text-secondary fw-bold">
                <span class="en">Apply New Employees</span>
                <span class="mm">အလုပ်သမားအသစ် လျှောက်ထားခြင်း</span>
            </h4>
            <p class="fw-bold">BO16</p>
        </div>
        {{-- Backend Modify - * Add dynamic value to '12' --}}
        {{-- <p><span class="en">{{$details->count()}} Employees Left to apply</span><span class="mm">လျှောက်ထားရန် ဝန်ထမ်း {{$details->count()}} ဦး ကျန်ပါသည်။</span></p> --}}

        <p class="my-3">
            <span class="mm">သို့</span>
            <span class="en">To </span>

            <strong> <br /> &nbsp; &nbsp; &nbsp; &nbsp;
                <span class="mm "> ဥက္ကဋ္ဌ</span>

                <span class="en">Chairman </span>

                <br /> &nbsp; &nbsp; &nbsp; &nbsp;

                <span class="en"> Myanmar Investment Commission</span>
                <span class="mm ">မြန်မာနိုင်ငံရင်းနှီးမြှုပ်နှံကော်မရှင်</span>
            </strong>
        </p><br>
        <p> &nbsp; &nbsp; &nbsp; &nbsp;
            <span class="en" style="padding-right: 80px;">Subject:</span>
            <span class="mm" style="padding-right: 80px;">အကြောင်းအရာ။</span>

            <span class="en"><b>Applying for permission to appoint foreign experts</b></span>
            <span class="mm"><b>{{$profile->CompanyName}} မှ နိုင်ငံခြားသားကျွမ်းကျင်သူ ခန့်အပ်ခွင့်ပြုပါရန် လျှောက်ထားခြင်း </b></span>
        </p>
        {{-- <p class="mt-3 fst-italic en">We hereby apply for a work permit for foregin employee(s)under Section 51 of the Myanmar Investment Law and Myanmar Investment Rule 206 and/or notify of foregin employee(s) to the Myanmar Investment Comission(MIC):</p>
        <p class="mt-3 fst-italic mm">ကျွန်တော်/ကျွန်မသည် မြန်မာနိုင်ငံရင်းနှီးမြှုပ်နှံမှုဥပဒေပုဒ်မ ၅၁ (က) နှင့် မြန်မာနိုင်ငံရင်းနှီးမြှုပ်နှံမှုနည်းဥပဒေ ၂၀၆ တို့အရ နိုင်ငံခြားသားကျွမ်းကျင်သူ အလုပ်လုပ်ခွင့်ကို အောက်ပါအချက်
            အလက်များကို ဖော်ပြ၍ လျှောက်ထားအပ်ပါသည်-</p> --}}
    </div>
    <div id="headers-section" class="mx-auto mt-4 bg-light p-3" style="width: 90%">
        <div style="padding-left:20px;">
            <p class="mb-1 fw-bold text-secondary">
                <span class="en">Has the Quarterly Report for the last quarter already been submitted ?</span>
                <span class="mm">နောက်ဆုံးသုံးလပတ် အစီရင်ခံစာ တင်ပြထားခြင်း ရှိ/မရှိ။</span>
            </p>

            <input type="radio" id="quarterYes" name="quarter" value="1">
            <label for="quarterYes" style="margin-right: 20px;">
                Yes
            </label>
            <input checked type="radio" id="quarterNo" name="quarter" value="0">
            <label for="quarterNo">
                No
            </label>

            <div id="reportStatus" class="mt-1">
                <small class="text-danger">သုံးလပတ်အစီရင်ခံစာတင်ပေးပါ။</small>
            </div>
            <div class="mt-2 mb-4">
                <p class="mb-1 fw-bold text-secondary">
                    <span class="en">ယာယီရပ်/အပြီးရပ် တင်ပြထားခြင်းရှိ/မရှိ။</span>
                    <span class="mm">ယာယီရပ်/အပြီးရပ် တင်ပြထားခြင်းရှိ/မရှိ။</span>
                </p>

                <input type="radio" id="finalYes" name="final" value="1">
                <label for="finalYes" style="margin-right: 20px;">
                    Yes
                </label>
                <input checked type="radio" id="finalNo" name="final" value="0">
                <label for="finalNo">
                    No
                </label>
            </div>
            <div class="mt-2 mb-4">
                <p class="mb-1 fw-bold text-secondary">
                    <span class="en">Blacklist?</span>
                    <span class="mm">အမည်မည်းစာရင်းတွင်ပါဝင်ခြင်း ရှိ/မရှိ။</span>
                </p>

                <input type="radio" id="blacklistYes" name="blacklist" value="1">
                <label for="blacklistYes" style="margin-right: 20px;">
                    Yes
                </label>
                <input checked type="radio" id="blacklistNo" name="blacklist" value="0">
                <label for="blacklistNo">
                    No
                </label>
            </div>
            <div class="mb-4">
                <p class="mb-1 fw-bold text-secondary">
                    <span class="en">Permit Expire Date</span>
                    <span class="mm">ရင်းနှီးမြှုပ်နှံမှုခွင့်ပြုသည့်သက်တမ်း ကုန်ဆုံးမည့်နေ့</span>
                </p>
                <input type="date" id="permit_expire_date" class="form-control" style="width: 12%" name="date"/>
                <p style="color: red;" class="mt-1 mb-2" id="permit_exp_error">ခွင့်ပြုမိန့်၊အတည်ပြုမိန့်သက်တမ်းအနည်းဆုံး၇လရှိရပါမည်။</p>
            </div>
            @php
                $draft = $details->first();
            @endphp
            @if (count($details) != 0)
                <form action="{{ route('applyLabour.draftFiles') }}" enctype="multipart/form-data" method="POST">
                    @csrf
                    <input type="hidden" value="{{$draft->LastQuarterlyReportAttach ?: null}}" name="LastQuarterlyReportAttach">
                    <input type="hidden" value="{{$draft->CompanyExtractAttach ?: null}}" name="CompanyExtractAttach">
                    <input type="hidden" value="{{$draft->CurrentAppointedLabourLocal ?: null}}" name="CurrentAppointedLabourLocal">
                    <input type="hidden" value="{{$draft->delegate_att ?: null}}" name="delegate_att">
                    <div class="mt-2">
                        <h5 style="font-weight: bold;">
                            <span class="mm">ဖိုင်တွဲများ</span>
                            <span class="en">Attachments</span>
                        </h5>
                    </div>
                    <div class="mt-3">
                        <label class="required" for="last_quarter">
                            <span class="en">Last Quarterly Report </span>
                            <span class="mm">နောက်ဆုံးတင်ပြခဲ့သည့် သုံးလပတ်အစီရင်ခံစာ </span>
                        </label>
                        <input class="mt-2 form-control" accept="application/pdf" id="last_quarter" name="LastQuarter" type="file"/>
                        @if ($draft->LastQuarterlyReportAttach)
                            <a href="{{route('file', $draft->LastQuarterlyReportAttach)}}" class="mt-2 btn btn-outline-green">View</a>
                        @endif
                    </div>
                    <div class="mt-3">
                        <label class="required" for="company_letter">
                            <span class="en">Company Extract Attachment </span>
                            <span class="mm">ကုမ္ပဏီ အချက်အလက် အကျဉ်းချုပ် </span>
                        </label>
                        <input class="mt-2 form-control" accept="application/pdf" id="company_extract" name="CompanyExtract" type="file" />
                        @if ($draft->CompanyExtractAttach)
                            <a href="{{route('file', $draft->CompanyExtractAttach)}}" class="mt-2 btn btn-outline-green">View</a>
                        @endif
                    </div>
                    {{-- <div class="mt-3">
                        <label class="required" for="local_labour">
                            <span class="en">Current Appointed Labours List (Local As per profile ranks) </span>
                            <span class="mm">လက်ရှိခန့်ထားပြီးပြည်တွင်းဝန်ထမ်းစာရင်း (Profile ပါရာထူးအတိုင်းသာ) </span>
                        </label>
                        <input class="mt-2 form-control" accept="application/pdf" id="local_labour" name="LocalLabour" type="file"/>
                        @if ($draft->CurrentAppointedLabourLocal)
                            <a href="{{route('file', $draft->CurrentAppointedLabourLocal)}}" class="mt-2 btn btn-outline-green">View</a>
                        @endif
                    </div> --}}
                    <div class="mt-3">
                        <label for="delegate">
                            <span class="en">Delegate Attachment</span>
                            <span class="mm">ကိုယ်စားလှယ်လွှဲစာ</span>
                        </label>
                        <input class="mt-2 form-control" accept="application/pdf" id="delegate" name="delegate_att" type="file"/>
                        @if ($draft->delegate_att)
                            <a href="{{route('file', $draft->delegate_att)}}" class="mt-2 btn btn-outline-green">View</a>
                        @endif
                    </div>
                    <a class="fw-bold" style="font-size: 14px; color: red;" target="_blank" href="{{ asset('/files/delegate.docx') }}">
                        <span class="en">(Delegate Format Example)</span>
                        <span class="mm">(ကိုယ်စားလှယ်လွှဲစာ နမူနာ)</span>
                    </a>
                    <div class="mt-3">
                        <button type="submit" class="btn btn-success">Save Files</button>
                    </div>
                </form>
            @endif
        </div>

        {{-- <label class="fst-italic d-none" style="color: red;" id="quarterAlert">
            Note: You can submit the Quarterly Report online in the Reporting section of the Investor Portal
            <a href="{{ route('quarterlyReportList') }}">here</a>
        </label> --}}
    </div>
    <div class="text-center mt-3  {{ $totalProposal > $totalNow ? 'd-none' : '' }}">
        <label
            class="text-danger">မူလအဆိုပြုချက်တွင်ဖော်ပြထားသောလူအရေအတွက်ကျော်လွန်၍မရပါ။ထက်မံလျှောက်ထားလိုပါကလူအရေအတွက်တိုးမြှင့်ပြီးမှသာပြန်လည်လျှောက်ထားပါရန်။</label>
    </div>
    <div id="buttons-section" class="mt-5 d-flex mx-auto justify-content-end" style="width: 80%; max-width:1200px;">
        @foreach ($details as $detail)
            @if ($detail->ArrivalDate < $check_currentDate)
                @php
                    $check_date='false';
                @endphp
            @endif
        @endforeach
        @if ($check_date =='true')
            <div class="me-3 d-inline hideApplyBo16" id="hideApplyBo16">
                <a href="" id="applyFormButton" class="btn btn-green {{ $details->count() == 0 ? 'd-none' : '' }}" data-bs-toggle="modal"
                    data-bs-target="#applyForm"  >Apply</a>
            </div>
        @endif

        {{-- Backend Modify - * Add url to to employee form --}}
        <a href="{{ route('applyNewLabours') }}"
            class="btn btn-outline-green {{ $totalProposal <= $totalNow ? 'd-none' : '' }}">Create New Form</a>
    </div>
    <div id="data-table-section" class="mx-auto my-5" style="width: 80%; max-width:1200px;">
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

        <table class="table table-bordered table-sm" style="text-align:center;">
            <thead>
                <tr>
                    <th scope="col" style="width: 10%;"><span class="en">No.</span><span class="mm">စဥ်</span>
                    </th>
                    <th scope="col" style="width: 30%;"><span class="en">Name</span><span class="mm">နာမည်</span>
                    </th>
                    <th scope="col" style="width: 30%;"><span class="en">Passport No.</span><span
                            class="mm">နိုင်ငံကူးလက်မှတ်အမှတ်</span></th>
                    <th scope="col" style="width: 20%;"><span class="en">Nationality</span><span
                            class="mm">နိုင်ငံသား</span></th>
                    <th scope="col" style="width: 20%;"><span class="mm">ရောက်ရှိသည့်နေ့ </span> <span class="en">Arrival Date</span></th>
                    <th scope="col" style="width: 20%;"><span class="mm">လုပ်ဆောင်ချက်</span> <span class="en">Action</span></th>
                </tr>
            </thead>
            <tbody>
                @php
                    $i = 1;
                @endphp
                @foreach ($details as $detail)
                    <tr>
                        <th scope="row">{{ $i++ }}</th>
                        <td>{{ $detail->LabourName }}</td>
                        <td>{{ $detail->PassportNo }}</td>
                        <td>{{ $detail->nationality->NationalityName }}</td>

                        @if ($detail->ArrivalDate < $check_currentDate)
                            <td class='text-danger'>Need to be 30 days more than current date.</td>
                        @else
                            <td>{{$detail->ArrivalDate}}</td>
                        @endif
                        <td>
                            <button class="btn btn-green rounded-pill action-button d-inline-flex align-items-center justify-content-center" type="button" id="btn_"
                                data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fas fa-ellipsis-h"></i>
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="btn_">
                                <li><a href="{{ route('applyLabour.edit', $detail->id) }}" class="dropdown-item">Edit</a>
                                </li>
                                <li>
                                    <form action="{{ route('applyLabour.delete', $detail->id) }}" method="post"
                                        class="dropdown-item">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-0 text-danger"
                                            style="border:none;background:transparent;"
                                            onclick="return confirm('Are you sure to delete?');">Delete</button>
                                    </form>
                                </li>
                            </ul>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div id="emp_div">
            <h5 class="mb-4 mt-5 text-primary">ကုမ္ပဏီတွင် လက်ရှိခန့်ထားပြီး ပြည်တွင်းဝန်ထမ်းဦးရေ</h5>
            {{-- <div class="col-md-12">
                <button type="button"
                    class="btn btn-sm btn-success" data-bs-toggle="modal"
                    data-bs-target="#emp_create_modal">
                    <i class="fa fa-plus-circle"></i>
                    <span class="mm">အသစ်ထည့်ပါ</span><span class="en">Add</span>
                </button>
            </div> --}}
            {{-- @include('proposal.applylabour_create_modal') --}}
            @include('proposal.labour-table')
        </div>
        <div class="container mt-4">
            <a href="{{ route('applyForms') }}" class="btn btn-outline-danger">Cancel</a>
        </div>
        <br>
        <br>
        <br>
        <br>
    </div>

    <div class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" id="applyForm" tabindex="-1"
        aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="staticBackdropLabel">
                        <b>
                            <span class="mm">ကတိပြုဝန်ခံချက်</span>
                            <span class="en">Pledged confession</span>
                        </b>
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('applyLabour.storeAllForm', $application_type) }}" enctype="multipart/form-data" method="POST">
                    @csrf
                    <div class="modal-body">
                        {{-- <div class="mt-2 mb-4">
                            <p class="mb-1 fw-bold text-secondary">
                                <span class="en">ယာယီရပ်/အပြီးရပ် တင်ပြထားခြင်းရှိ မရှိ။</span>
                                <span class="mm">ယာယီရပ်/အပြီးရပ် တင်ပြထားခြင်းရှိ မရှိ။</span>
                            </p>

                            <input type="radio" id="finalYes" name="final" value="1">
                            <label for="finalYes" style="margin-right: 20px;">
                                Yes
                            </label>
                            <input checked type="radio" id="finalNo" name="final" value="0">
                            <label for="finalNo">
                                No
                            </label>
                        </div> --}}
                        <h6><span class="mm">လျှောက်ထားသည့် နိုင်ငံခြားသားများနှင့် စပ်လျဉ်း၍ရင်းနှီးမြုပ်နှံသူမှ အောက်ပါအတိုင်း
                            ဝန်ခံကတိပြုပါသည်။</span>
                            <span class="en">In relation to foreign nationals applying, the investor undertakes the following.</span>
                         </h6>
                        <div class="form-check mt-3">
                            <input class="form-check-input" type="checkbox" value="" id="name" required>
                            <label class="form-check-label" for="name">
                                <span class="mm">အမည်မည်းစာရင်းတွင်ပါဝင်ခြင်းမရှိပါ။</span>
                                <span class="en">Not included in the blacklist.</span>
                            </label>
                        </div>
                        <div class="form-check  mt-3">
                            <input class="form-check-input" type="checkbox" value="" id="politics" required>
                            <label class="form-check-label" for="politics">
                                <span class="mm">နိုင်ငံရေးကင်းရှင်းပါသည်။</span>
                                <span class="en">Free from party politics.</span>

                            </label>
                        </div>
                        <div class="form-check  mt-3">
                            <input class="form-check-input" type="checkbox" value="" id="myanmarLaw" required>
                            <label class="form-check-label" for="myanmarLaw">
                                <span class="mm">မြန်မာနိုင်ငံ၏တည်ဆဲဥပဒေများအား လေးစားလိုက်နာပါမည်။</span>
                                <span class="en">We will respect the existing laws of Myanmar.</span>
                            </label>
                        </div>
                        <div class="form-check mt-3">
                            <input class="form-check-input" type="checkbox" value="" id="investLaaw" required>
                            <label class="form-check-label" for="investLaaw">
                                <span class="mm">မြန်မာနိုင်ငံရင်းနှီးမြှုပ်နှံမှုဥပဒေပုဒ်မ(၆၅)ပါပြဌာန်းချက်များကို လေးစားလိုက်နာပါမည်။</span>
                                <span class="en">We will respect the provisions of the Myanmar Investment Law.</span>
                            </label>
                        </div>
                        <div class="form-check mt-3">
                            <input class="form-check-input" type="checkbox" value="" id="contract" required>
                            <label class="form-check-label" for="contract">
                                <span class="mm">အလုပ်ခန့်ထားမှုဆိုင်ရာသဘောတူစာချုပ်ချုပ်ဆိုပြီးဖြစ်ပါသည်။</span>
                                <span class="en">An employment contract has been signed.</span>
                            </label>
                        </div>
                        <hr>
                        {{-- <div class="mt-3">
                            <label class="required" for="company-letter">
                                <span class="en">Current Appointed Labours List (Local) </span>
                                <span class="mm">လက်ရှိခန့်ထားပြီးပြည်တွင်းဝန်ထမ်းစာရင်း </span>
                            </label>
                            <input class="mt-2 form-control" id="company-letter" name="companyLetter" type="file"
                                required />
                        </div> --}}
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Confirm</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
@section('scripts')
    <script>
        $(document).ready(function() {
            $("#reportStatus").hide();

            $("input[name='quarter']").click(function() {
                if ($("#quarterYes").is(":checked")) {
                    $("#quarterAlert").addClass('d-none');
                    $(".hideApplyBo16").html(`<a href="" id="applyFormButton" class="btn btn-green {{ $details->count() == 0 ? 'd-none' : '' }}" data-bs-toggle="modal"
                data-bs-target="#applyForm">Apply</a>`);

                    $("#reportStatus").hide();
                } else {
                    $("#quarterAlert").removeClass('d-none');
                    $(".hideApplyBo16").html("");
                    $("#reportStatus").show();
                }
            }).click();

            // if (!quarterYesChecked || !(finalNoChecked && blacklistNoChecked)) {
            //     $(".hideApplyBo16").html("");
            //     $("#applyFormButton").hide();
            //     $("#addButton").hide();
            // } else {
            //     $(".hideApplyBo16").html(`
            //         <a href="" id="applyFormButton" class="btn btn-green" data-bs-toggle="modal" data-bs-target="#applyForm">Apply</a>
            //         <button id="addButton" class="btn btn-green">Add</button>
            //     `);
            //     $("#applyFormButton").show();
            //     $("#addButton").show();
            // }

            // $('#finalNo').click(function(){
            //     $('#hideApplyBo16').removeClass('d-none');
            // });
            // $('#finalYes').click(function(){
            //     $('#hideApplyBo16').addClass('d-none');
            // });
            // const hideApplyBo16 = $('#hideApplyBo16');
            // $('input[name="final"]').click(function() {
            //     hideApplyBo16.toggleClass('d-none', this.id === 'finalYes');
            //  }).click();

            // $('#blacklistNo').click(function(){
            //     $('#hideApplyBo16').removeClass('d-none');
            // });
            // $('#blacklistYes').click(function(){
            //     $('#hideApplyBo16').addClass('d-none');
            // });

            // const hideApplyBo16blacklist = $('#hideApplyBo16');
            // $('input[name="blacklist"]').click(function() {
            //     hideApplyBo16blacklist.toggleClass('d-none', this.id === 'blacklistYes');
            // }).click();


            // const hideApplyBo16 = $('#hideApplyBo16');
            // $('input[name="blacklist"]').click(function() {
            //     hideApplyBo16.toggleClass('d-none', this.id === 'blacklistYes');
            // }).click();


            // $('input[name="emp"]').click(function() {
            //     if ($("#empYes").is(":checked")) {
            //         $('#emp_div').removeClass('d-none');
            //         $(".hideApplyBo16").html(`<a href="" id="applyFormButton" class="btn btn-green {{ $details->count() == 0 ? 'd-none' : '' }}" data-bs-toggle="modal"
            //         data-bs-target="#applyForm">Apply</a>`);
            //     } else {
            //         $(".hideApplyBo16").html("");
            //         $('#emp_div').addClass('d-none');
            //     }
            // }).click();

            $('#permit_exp_error').show();
            $("#hideApplyBo16").addClass('d-none');
            $('#permit_expire_date').on('input', function() {
                let currentDate = new Date();
                let permit_exp_date = new Date($(this).val());
                currentDate.setMonth(currentDate.getMonth() + 7);
                if (!permit_exp_date) {
                    $('#permit_exp_error').show();
                    $("#hideApplyBo16").addClass('d-none');
                } else {
                    if (currentDate < permit_exp_date) {
                        $('#permit_exp_error').hide();
                        $("#hideApplyBo16").removeClass("d-none");
                    } else {
                        $('#permit_exp_error').show();
                        $("#hideApplyBo16").addClass('d-none');
                    }
                }
            });

              // Retrieve data from session storage and set form values
            $('input[type="radio"]').each(function() {
                const name = $(this).attr('name');
                const value = sessionStorage.getItem(name);
                if (value && $(this).val() === value) {
                    $(this).prop('checked', true);
                }
            });

            const date = sessionStorage.getItem('date');
            if (date) {
                $('#permit_expire_date').val(date);
            }

            // Save data to session storage on change
            $('input[type="radio"], #permit_expire_date').change(function() {
                const name = $(this).attr('name');
                const value = $(this).val();
                sessionStorage.setItem(name, value);
            });


        });

        $(document).ready(function() {
            function updateButtons() {
                const isQuarterYes = $("#quarterYes").is(":checked");
                const isFinalNo = $("#finalNo").is(":checked");
                const isBlacklistNo = $("#blacklistNo").is(":checked");

                if (isQuarterYes && isFinalNo && isBlacklistNo) {
                    $("#hideApplyBo16").removeClass('d-none');
                    $("#hideApplyBo16").html(`<a href="" id="applyFormButton" class="btn btn-green {{ $details->count() == 0 ? 'd-none' : '' }}" data-bs-toggle="modal"
                data-bs-target="#applyForm">Apply</a>`);
                } else {
                    $("#hideApplyBo16").addClass('d-none');
                    $("#hideApplyBo16").html("");
                }
            }

            $("input[name='quarter']").click(function() {
                if ($("#quarterYes").is(":checked")) {
                    $("#quarterAlert").addClass('d-none');
                    $("#quarterlyMsg").hide();
                } else {
                    $("#quarterAlert").removeClass('d-none');
                    $("#quarterlyMsg").show();
                }
                updateButtons();
            });

            $('input[name="final"]').click(updateButtons);
            $('input[name="blacklist"]').click(updateButtons);

            // Initial check on page load
            updateButtons();
        });

    </script>
@endsection
