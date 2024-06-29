@extends('layouts.customLayout')

@section('navbar')
    <x-navbar />
@endsection

@section('content')
    <div id="headers-section" class="mx-auto" style="width: 90%;">

        <div class="d-flex justify-content-between">
            <h4 class="text-secondary fw-bold"><span class="en">Increase Employement</span><span
                    class="mm">ဝန်ထမ်းတိုးမြှင့်ခြင်း</span></h4>
            <p class="fw-bold">BO17</p>
        </div>

        <p class="mt-5 ">
            <span class="mm">သို့</span><span class="en">To </span>
            <strong> <br /><br /> &nbsp; &nbsp; &nbsp; &nbsp;<span class="mm "> ဥက္ကဋ္ဌ</span> <span
                    class="en">Chairman </span> <br /> &nbsp; &nbsp; &nbsp; &nbsp;<span class="en"> Myanmar
                    Investment Commission</span><span class="mm ">မြန်မာနိုင်ငံရင်းနှီးမြှုပ်နှံကော်မရှင်</span>
            </strong>
        </p>
        <p class="mt-5" style="padding-left:30px;"><span class="en" style="padding-right: 80px;">Subject:</span><span
                class="mm" style="padding-right: 80px;">အကြောင်းအရာ။</span>
            <span class="en"><b>Applying for an increase in the number of employee included in the proposal</b></span>
            <span class="mm"><b>အဆိုပြုချက်ပါ ဝန်ထမ်းအင်အား တိုးမြှင့်ခွင့်ပြုပါရန် လျှောက်ထားခြင်း </b></span>
        </p>
        {{-- <p class="mt-3 fst-italic en">We hereby apply for approval to amend the investment approved by the Myanmar Investment Commission by providing the following particulars:</p>
        <p class="mt-3 fst-italic mm">ကျွန်တော်/ကျွန်မသည် မြန်မာနိုင်ငံရင်းနှီးမြှုပ်နှံမှုဥပဒေပုဒ်မ ၅၁ (က) နှင့် မြန်မာနိုင်ငံရင်းနှီးမြှုပ်နှံမှုနည်းဥပဒေ ၂၀၆ တို့အရ နိုင်ငံခြားသားကျွမ်းကျင်သူ အလုပ်လုပ်ခွင့်ကို အောက်ပါအချက်
            အလက်များကို ဖော်ပြ၍ လျှောက်ထားအပ်ပါသည်-</p> --}}
    </div>
    <div id="headers-section" class=" bg-light ms-5 p-2" style="width: 95%">

        <div>
            <p class="mb-1 fw-bold text-secondary">
                <span class="en">Has the Quarterly Report for the last quarter already been submitted ?</span>
                <span class="mm">နောက်ဆုံးသုံးလပတ် အစီရင်ခံစာ တင်ပြထားခြင်း ရှိ/မရှိ။</span>
            </p>

            <input type="radio" checked id="quarterYes" name="quarter" value="1" >
            <label for="quarterYes" style="margin-right: 20px;">
                Yes
            </label>
            <input type="radio" id="quarterNo" name="quarter" value="0" checked >
            <label for="quarterNo">
                No
            </label>
            <p style="color: red;" class="mt-1 mb-2" id="quarterlyMsg">သုံးလပတ်အစီရင်ခံစာတင်ပါ။</p>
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

        <div class="mt-2">
            <p class="mb-1 fw-bold text-secondary">
                <span class="en">Government Partner?</span>
                <span class="mm">အစိုးရနှင့်ဖက်စပ်ဆောင်ရွက်ထားခြင်းဟုတ်/မဟုတ်</span>
            </p>

            <div>
                <input name="add-government_partner" onclick="return showHideGovernmentPartner(false)" type="radio">
                <label for="governmentYes" style="margin-right:20px">Yes</label>

                <input name="add-government_partner" onclick="return showHideGovernmentPartner(true)" id="government_partner"
                    type="radio" checked>
                <label for="governmentNo">No</label>
            </div>
        </div>

        <div class="mt-2 mb-4">
            <p class="mb-1 fw-bold text-secondary">
                <span class="en">ယာယီရပ်/အပြီးရပ် တင်ပြထားခြင်းရှိ/မရှိ။</span>
                <span class="mm">ယာယီရပ်/အပြီးရပ် တင်ပြထားခြင်းရှိ/မရှိ။</span>
            </p>

            <input type="radio" id="Bo17FinalYes" name="final" value="1" type="radio">
            <label for="finalYes" style="margin-right: 20px;">
                Yes
            </label>
            <input checked type="radio" id="Bo17FinalNo" name="final" value="0" type="radio">
            <label for="finalNo">
                No
            </label>
        </div>
        <div class="mt-2 mb-4">
            <p class="mb-1 fw-bold text-secondary">
                <span class="en">Blacklist?</span>
                <span class="mm">အမည်မည်းစာရင်းတွင်ပါဝင်ခြင်း ရှိ/မရှိ။</span>
            </p>

            <input type="radio" id="Bo17BlacklistYes" name="blacklist" value="1">
            <label for="blacklistYes" style="margin-right: 20px;">
                Yes
            </label>
            <input checked type="radio" id="Bo17BlacklistNo" name="blacklist" value="0">
            <label for="blacklistNo">
                No
            </label>
        </div>
        {{-- <p class="fst-italic d-none" style="color: red;" id="quarterAlert">Note: You can submit the Quarterly Report online
            in the Reporting section of the Investor Portal <a href="{{ route('quarterlyReportList') }}">here</a> .</p> --}}
    </div>
    <div id="buttons-section" class="mt-5 mx-auto d-flex justify-content-end" style="width: 80%; max-width:1200px;">
        {{-- Backend Modify -
            * Add action url in form
            * Show this form button only when there are employees from to create
            --}}
        <div id="success_message"></div>
        {{-- <form class="me-3 d-inline" action="{{route('increaseLabour.storeAll',$application_type)}}">
            @csrf
            <button class="btn btn-green {{$labourIncreaseDraft->count() == 0 ? 'd-none':''}}" >Confirm All</button>
        </form> --}}

        <div id="BO17">
            <a href="" class="btn btn-green d-none {{ $labourIncreaseDraft->count() == 0 ? 'd-none' : '' }} " id="BO17_apply" data-bs-toggle="modal"
            data-bs-target="#increaseAtt">Apply</a>
        </div>
        {{-- Backend Modify - * Add url to to employee form --}}
        <button data-bs-toggle="modal" data-bs-target="#increaseEmp" class="btn btn-outline-green "
            style="margin-left: 10px">Add</button>

        {{-- Backend Modify - * Go to views/components/increaseEmployeeFormModal and submit employee increase form --}}

    </div>
    {{-- @if ($errors->any())
        <div class="alert alert-danger">
            <div>{{ $errors }}</div>
            @foreach ($errors->all() as $value)
                <p>{{ $value }}</p>
            @endforeach
        </div>
    @endif --}}

    <div id="data-table-section" class="mx-auto my-5" style="width: 80%; max-width:1200px;">
        <table class="table table-bordered table-sm" style="text-align:center;">
            <thead>
                <tr>
                    <th scope="col" style="width: 10%;"><span class="en">No.</span><span class="mm">စဉ်</span>
                    </th>
                    <th scope="col" style="width: 30%;"><span class="en">Position</span><span
                            class="mm">ရာထူး</span></th>
                    <th scope="col" style="width: 30%;"><span class="en">Local/Foregin</span><span
                            class="mm">ပြည်တွင်း/ပြည်ပ</span></th>
                    <th scope="col" style="width: 20%;"><span class="en">Total</span><span
                            class="mm">စုစုပေါင်း</span></th>
                    <th scope="col"style="width: 20%;"><span class="en">Action</span><span
                        class="mm">လုပ်ဆောင်ချက်</span></th>
                </tr>
            </thead>
            <tbody>


                @php
                    $i = 1;
                @endphp
                @foreach ($labourIncreaseDraft as $result)
                    <tr>
                        <td>{{ $i++ }}</td>
                        <td>{{ $result->position->PositionName }}</td>
                        <td>{{ $result->labour_type->name }}</td>
                        <td>{{ $result->quantity }}</td>
                        <td>
                            <button class="btn btn-green rounded-pill action-button d-inline-flex align-items-center justify-content-center" type="button" id="btn_"
                                data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fas fa-ellipsis-h"></i>
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="btn_">
                                <li><button value="{{ $result->id }}" class="dropdown-item edit-increaseLabour"
                                        data-bs-toggle="modal" data-bs-target="#editIncreaseEmp">Edit</button></li>
                                <li>
                                    <form action="{{ route('increaseLabour.destroy', $result->id) }}" method="post"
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
        <div class="container">
            <a href="{{ route('applyForms') }}" class="btn btn-outline-danger">Cancel</a>
        </div>
        <br>
        <br>
        <br>
        <br>
    </div>
    <div id="partner_warning" class="d-none" >
        <p class="mx-auto my-5 text-center text-danger fw-bold fs-4" style="width: 80%; max-width:1200px;">သက်ဆိုင်ရာဝန်ကြီးဌာနမှတဆင့် စာဖြင့်တင်ပြရန်ဖြစ်ပါသည်။</p>
        <div class="container">
            <a href="{{ route('applyForms') }}" class="btn btn-outline-danger">Cancel</a>
        </div>
        <br>
        <br>
        <br>
    </div>

    <form action="{{ route('increaseLabour.store') }}" method="POST" class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" id="increaseEmp" tabindex="-1"
        aria-labelledby="exampleModalLabel" aria-hidden="true">
        @csrf
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Add</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div>
                        <p class="required">
                            <span class="en">Local Employee or Foregin Employee ? </span>
                            <span class="mm">ပြည်တွင်းအလုပ်သမား (ဒါမှမဟုတ်) ပြည်ပအလုပ်သမား </span>
                        </p>
                        @foreach ($labourType as $result)
                            <div class="form-check">
                                {{-- Backend Modify - * Add name and value for foregin check box  --}}
                                <input class="form-check-input" type="radio" name="labourtype" required
                                    id="flexRadioDefault{{ $result->id }}" value="{{ $result->id }}" checked>
                                <label class="form-check-label" for="flexRadioDefault{{ $result->id }}">
                                    {{ $result->name }}
                                </label>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-4">
                        <p class="required">
                            <span class="en">Apply Position </span>
                            <span class="mm">လျှောက်ထားမည့်ရာထူး </span>
                        </p>
                        {{-- Backend Modify - * Add name for Position Select Box  --}}
                        <select class="form-select" aria-label="Default select example" name="position">
                            @foreach ($position as $result)
                                <option value="{{ $result->id }}">{{ $result->PositionName }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mt-4">
                        <label class="required" for="basic-url" class="form-label">
                            <span class="en">Total Employee </span>
                            <span class="mm">စုစုပေါင်း အလုပ်သမား </span>
                        </label>
                        {{-- Backend Modify - * Add name for Total Employee Input Box  --}}
                        <div class="input-group mb-3">
                            <input type="number" class="form-control" id="basic-url" aria-describedby="basic-addon3" required
                                name="qty">
                        </div>
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="submit" class="w-100 btn btn-green">Done</button>
                </div>
            </div>
        </div>
    </form>

    <form action="{{ route('increaseLabour.update') }}" method="POST" class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" id="editIncreaseEmp"
        tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        @csrf
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Update</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="text" id="incId" name="id" hidden>
                    <div>
                        <p>Local Employee or Foregin Employee ?</p>
                        @foreach ($labourType as $result)
                            <div class="form-check">
                                {{-- Backend Modify - * Add name and value for foregin check box  --}}
                                <input class="form-check-input" type="radio" name="labourtype"
                                    id="increaseRd-{{ $result->id }}" value="{{ $result->id }}">
                                <label class="form-check-label" for="flexRadioDefault{{ $result->id }}">
                                    {{ $result->name }}
                                </label>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-4">
                        <p>Apply Position</p>
                        {{-- Backend Modify - * Add name for Position Select Box  --}}
                        <select class="form-select" aria-label="Default select example" name="position">
                            @foreach ($position as $result)
                                <option id="posIncrease-{{ $result->id }}" value="{{ $result->id }}">
                                    {{ $result->PositionName }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mt-4">
                        <label for="basic-url" class="form-label">Total Employee</label>
                        {{-- Backend Modify - * Add name for Total Employee Input Box  --}}
                        <div class="input-group mb-3">
                            <input type="number" class="form-control" id="qtyInc" aria-describedby="basic-addon3"
                                name="qty">
                        </div>
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="submit" class="w-100 btn btn-green">Update</button>
                </div>
            </div>
        </div>
    </form>

    <form action="{{ route('increaseLabour.storeAll', $application_type) }}" method="post" class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false"
        id="increaseAtt" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true"
        enctype='multipart/form-data'>
        @csrf
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">
                        <span class="en">Add Attachment</span>
                        <span class="mm">ဖိုင်တွဲများထည့်ပါ</span>
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-danger d-none" id="errorMessage"></div>
                    <div>
                        <label for="basic-url" class="form-label required">
                            <span class="en">Labour Increase Reason </span>
                            <span class="mm">အလုပ်သမားတိုးလာရခြင်းအကြောင်းအရင်း </span>
                        </label>
                        {{-- Backend Modify - * Add name for Total Employee Input Box  --}}
                        <div class="input-group mb-3">
                            <textarea class="form-control" placeholder="Reason " id="floatingTextarea2" style="height: 80px" name="reason"
                                required></textarea>
                        </div>
                    </div>

                    <div class="mt-3">
                        <label class="required" for="company-letter">
                            <span class="en">Company Letter </span>
                            <span class="mm">ကုမ္ပဏီတင်ပြစာ </span>
                        </label>
                        <input class="mt-2 form-control" id="company-letter" name="companyLetter" type="file" accept="application/pdf"
                            required />
                    </div>

                    <div class="mt-3">
                        <label class="required" for="bod-permit">
                            <span class="en">Board of Director Resolution </span>
                            <span class="mm">ဒါရိုက်တာဘုတ်အဖွဲ့၏ဆုံးဖြတ်ချက် </span>
                        </label>
                        <input class="mt-2 form-control" id="bod-permit" type="file" name="BODPermit" required accept="application/pdf"/>
                    </div>

                    {{-- <div class="mt-3">
                        <label class="required" for="bod-permit" >
                            <span class="en">Previous Increase Permit </span>
                            <span class="mm">ယခင်ဝန်ထမ်းတိုးမြှင်ခွင့်ပြုစာ </span>
                        </label>
                        <input required class="mt-2 form-control" id="bod-permit" type="file" name="increasePermit" />
                    </div> --}}

                    <div class="mt-3">
                        <p>
                            <span class="mm">ယခင်ဝန်ထမ်းတိုးမြှင့်ထားခြင်း ရှိ/မရှိ</span>
                            <span class="en">Previous Increase Labour (Yes/No)</span>
                        </p>
                        <div>
                            <input name="add-increase_permit" onclick="return showHideIncreasePermit(true)" type="radio">
                            <label for="">Yes</label>
                        </div>
                        <div>
                            <input name="add-increase_permit" onclick="return showHideIncreasePermit(false)" id="increase_permit"
                                type="radio" checked>
                            <label for="">No</label>
                        </div>
                        <div class="d-none mt-3" id="increase_permit_div">
                            <label class="required" for="increase_permit">
                                <span class="en">Previous Increase Labour Attachment </span>
                                <span class="mm">ယခင်ဝန်ထမ်းတိုးမြှင့်ထားခြင်း ဖိုင်တွဲ </span>
                            </label>
                            <input class="mt-2 form-control" id="increase_permit" type="file" name="increasePermit" accept="application/pdf" />
                        </div>
                    </div>

                    <div class="mt-3">
                        <label class="required" for="last-quarter">
                            <span class="en">Last Quarterly Report</span>
                            <span class="mm">နောက်ဆုံးတင်ပြခဲ့သည့်သုံးလပတ်အစီရင်ခံစာ </span>
                        </label>
                        <input required class="mt-2 form-control" id="last-quarter" type="file" name="lastQuarterlyReport" accept="application/pdf" />
                    </div>
                    <div class="mt-3">
                        <p>
                            <span class="mm">မတည်ငွေရင်းတိုးမြှင့်ထားခြင်း ရှိ/မရှိ</span>
                            <span class="en">Issued capital (Yes/No)</span>
                        </p>
                        <div>
                            <input name="add-issued-capital" onclick="return showHideIssuedCapital(true)" type="radio">
                            <label for="">Yes</label>
                        </div>
                        <div>
                            <input name="add-issued-capital" onclick="return showHideIssuedCapital(false)" id="issued-capital"
                                type="radio" checked>
                            <label for="">No</label>
                        </div>
                        <div class="d-none mt-3" id="issued_capital_div">
                            <label class="required" for="issued_capital">
                                <span class="en">Issued capital Attachment </span>
                                <span class="mm">မတည်ငွေရင်းတိုးမြှင့်ထားခြင်း ဖိုင်တွဲ </span>
                            </label>
                            <input class="mt-2 form-control" id="issued_capital" type="file" name="issued_capital" accept="application/pdf"/>
                        </div>
                    </div>
                    <div class="mt-3">
                        <p>
                            <span class="en">Any Additional Attachments ?</span>
                            <span class="mm">နောက်ထပ်ဖိုင်တွဲများရှိပါသလား။</span>
                        </p>
                        <div>
                            <input name="add-more-attach" onclick="return showHideMoreAttach(true)" type="radio">
                            <label for="">Yes</label>
                        </div>
                        <div>
                            <input name="add-more-attach" onclick="return showHideMoreAttach(false)" id="more-attach-no"
                                type="radio" checked>
                            <label for="">No</label>
                        </div>
                    </div>

                    <div id="more-attach" class="mt-3 d-none">
                        <p class="fs-5">
                            <span class="en">Additional Attachments</span>
                            <span class="mm">နောက်ထပ် ဖိုင်တွဲများ</span>
                        </p>
                        <div id="more-attach-append-area">
                            <div class="d-flex px-1 mt-2">
                                <input class="form-control addattach" type="file" name="addAttach[]" accept="application/pdf">
                                <input placeholder="description" class="form-control ms-2 addattachdesc" type="text"
                                    name="descAttach[]">
                            </div>
                        </div>

                        <div class="d-flex justify-content-center mt-3" id="add-more-attachs-btn">
                            <button type="button" onclick="addMoreAttachment()" class="btn btn-outline-green btn-sm">+
                                Add More</button>
                        </div>
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="submit" class="w-100 btn btn-green">Done</button>
                </div>
            </div>
        </div>
    </form>

    <script>
        var i = 2;
        const moreAttach = document.getElementById("more-attach");
        const moreAttachAppendArea = document.getElementById("more-attach-append-area");

        function showHideMoreAttach(show) {
            if (show) {
                $('.addattachdesc,.addattach').prop('required',true);
                moreAttach.classList.remove("d-none");
                moreAttach.scrollIntoView();
            } else {
                $('.addattachdesc,.addattach').prop('required',false);
                moreAttach.classList.add("d-none");
            }
        }
        function showHideIssuedCapital(open) {
            if (open) {
                $('#issued_capital').prop('required',true);
                $('#issued_capital_div').removeClass("d-none");
                $('#issued_capital_div').scrollIntoView();
            } else {
                $('#issued_capital').prop('required',false);
                $('#issued_capital_div').addClass("d-none");
            }
        }

        function showHideIncreasePermit(open) {
            if (open) {
                $('#increase_permit').prop('required',true);
                $('#increase_permit_div').removeClass("d-none");
                $('#increase_permit_div').scrollIntoView();
            } else {
                $('#increase_permit').prop('required',false);
                $('#increase_permit_div').addClass("d-none");
            }
        }

        function showHideGovernmentPartner(open) {
            if (open) {
                $('#government_partner').prop('required',true);
                $('#buttons-section').removeClass("d-none");
                $('#data-table-section').removeClass("d-none");
                $('#partner_warning').addClass("d-none");
            } else {
                $('#government_partner').prop('required',false);
                $('#buttons-section').addClass("d-none");
                $('#data-table-section').addClass("d-none");
                $('#partner_warning').removeClass("d-none");
            }
        }

        // function showHideQuarter(open){
        //     if(open){
        //         $('#BO17_apply').removeClass("d-none");
        //         $('#quarterlyMsg').addClass('d-none');
        //     }
        //     else{
        //         $('#BO17_apply').addClass("d-none");
        //         $('#quarterlyMsg').removeClass('d-none');
        //     }
        // }

        // function showHideFinal(open){
        //     if(open){
        //         $('#BO17_apply').addClass("d-none");
        //     }
        //     else{
        //         $('#BO17_apply').removeClass("d-none");
        //     }
        // }


        function addMoreAttachment() {
            moreAttachAppendArea.insertAdjacentHTML("beforeend", `
            <div id='more-attach-div-${i}' class="d-flex px-1 mt-2">
                <input class="form-control" type="file" name='addAttach[]' accept="application/pdf" required >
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

@section('scripts')
    <script>
        $(document).ready(function() {
            // validation error show in modal
            $('#increaseAtt').submit(function (event) {
                event.preventDefault();

                $.ajax({
                    type: 'POST',
                    url: $(this).attr('action'),
                    data: new FormData(this),
                    contentType: false,
                    cache: false,
                    processData: false,
                    success: function (data) {
                        $('#increaseAtt').modal('hide');
                        Swal.fire({
                            title: 'Congrats!',
                            text: 'You\'ve Successfully Applied. Please Wait for Approval.',
                            icon: 'success',
                            confirmButtonText: 'OK'
                        }).then((result) => {
                            // Redirect to the 'home' route after the alert is closed
                            window.location.href = "{{ route('home') }}";
                            // if (result.isConfirmed) {
                            // }
                        });
                    },
                    error: function (xhr, status, error) {
                        var errors = xhr.responseJSON.errors;
                        var errorHtml = '';
                        if (errors) {
                            $.each(errors, function (key, value) {
                                errorHtml += '<p>' + value + '</p>';
                            });
                            $('#errorMessage').removeClass('d-none');
                            $('#errorMessage').html(errorHtml);
                        }
                    }
                });
            });

            $(document).on('click', '.edit-increaseLabour', function(e) {
                e.preventDefault();
                var incLabour_id = $(this).val();
                // console.log(openLabour_id);
                $.ajax({
                    type: "GET",
                    url: "{{ route('increaseLabour.edit') }}",
                    data: {
                        labourId: incLabour_id
                    },
                    dataType: "json",
                    success: function(response) {
                        // console.log(response);
                        if (response.status == 404) {
                            $('#success_message').html("");
                            $('#success_message').addClass('alert alert-danger');
                            $('#success_message').text(response.message);
                        } else {
                            // console.log(response); position_id
                            document.getElementById(
                                    `posIncrease-${response.LabourIncreaseDraft.position_id}`)
                                .selected = true;
                            document.getElementById(
                                    `increaseRd-${response.LabourIncreaseDraft.labourType_id}`)
                                .checked = true;
                            $("#qtyInc").val(response.LabourIncreaseDraft.quantity);
                            $("#incId").val(response.LabourIncreaseDraft.id);

                        }
                    }
                });
            });
            // $("input[name='quarter']").click(function() {
            //     if ($("#quarterYes").is(":checked")) {
            //         $("#quarterAlert").addClass('d-none');
            //     } else {
            //         $("#quarterAlert").removeClass('d-none');
            //     }
            // });

            $("#quarterlyMsg").hide();
            const hideApplyBo17 = $('#BO17');
            const isFinalYes = $("#Bo17FinalYes").is(":checked");
            const isBlacklistNo= $("#Bo17BlacklistNo").is(":checked");

            // $("input[name='quarter']").click(function() {
            //     if ($("#quarterYes").is(":checked")) {
            //         $("#quarterAlert").addClass('d-none');
            //         $("#BO17").html(`<a href="" class="btn btn-green {{ $labourIncreaseDraft->count() == 0 ? 'd-none' : '' }} " id="BO17_apply" data-bs-toggle="modal"
            // data-bs-target="#increaseAtt">Apply</a>`);
            //         $("#quarterlyMsg").hide();
            //     } else {
            //         $("#quarterAlert").removeClass('d-none');
            //         $("#BO17").html("");
            //         $("#quarterlyMsg").show();
            //     }
            // }).click();

           

            // if ( isFinalYes && isBlacklistNo) {
            //     $("#BO17").addClass('d-none');

            // } else {
            //     $('input[name="blacklist"]').click(function() {
            //     hideApplyBo17.toggleClass('d-none', this.id === 'Bo17BlacklistYes');
            // });
                
                
            // } 

           


            // $('input[name="final"]').click(function() {
            //         hideApplyBo17.toggleClass('d-none', this.id === 'Bo17FinalYes');
            //     });

            // $('input[name="blacklist"]').click(function() {
            //     hideApplyBo17.toggleClass('d-none', this.id === 'Bo17BlacklistYes');
            // });


           

            // // Retrieve data from session storage and set form values
            // $('input[type="radio"]').each(function() {
            //     const name = $(this).attr('name');
            //     const value = sessionStorage.getItem(name);
            //     if (value && $(this).val() === value) {
            //         $(this).prop('checked', true);
            //     }
            // });

           

            // // Save data to session storage on change
            // $('input[type="radio"]').change(function() {
            //     const name = $(this).attr('name');
            //     const value = $(this).val();
            //     sessionStorage.setItem(name, value);
            // });

            // // Form submit event
            // $('#myForm').submit(function(event) {
            //     event.preventDefault();
            //     alert('Form submitted!');
            //     // Optionally, clear the session storage after submission
            //     // sessionStorage.clear();
            // });
        });
        $(document).ready(function() {
            function updateButtons() {
                const isQuarterYes = $("#quarterYes").is(":checked");
                const isFinalNo = $("#Bo17FinalNo").is(":checked");
                const isBlacklistNo = $("#Bo17BlacklistNo").is(":checked");

                if (isQuarterYes && isFinalNo && isBlacklistNo) {
                    $("#BO17").removeClass('d-none');
                    $("#BO17").html(`<a href="" class="btn btn-green {{ $labourIncreaseDraft->count() == 0 ? 'd-none' : '' }} " id="BO17_apply" data-bs-toggle="modal"
                         data-bs-target="#increaseAtt">Apply</a>`);
                } else {
                    $("#BO17").addClass('d-none');
                    $("#BO17").html("");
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
