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

        @media screen and (min-width: 676px) {
            .modal-dialog {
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
        <div class="row">
            <div class="col-6">
                <p class="mt-5 "><span class="mm">သို့</span><span class="en">To </span> <strong> <br /><br />
                        &nbsp; &nbsp; &nbsp; &nbsp;<span class="mm "> ဥက္ကဋ္ဌ</span> <span class="en">Chairman
                        </span> <br /> &nbsp; &nbsp; &nbsp; &nbsp;<span class="en"> Myanmar Investment
                            Commission</span><span class="mm ">မြန်မာနိုင်ငံရင်းနှီးမြှုပ်နှံကော်မရှင်</span>
                    </strong></p>
            </div>
            <div class="col-6">
                <p class="mt-5 fw-bold text-end">BO3/8</p>
            </div>
        </div>
        <p class="mt-5 "><span class="en mr-5">Subject:</span><span class="mm mr-5">အကြောင်းအရာ။</span>
            <span class="en"><b>Apply Machinery List Amend</b></span>
            <span class="mm"><b>ခွင့်ပြုပြီး စက်ပစ္စည်းများအား ပြင်ဆင်၊ဖြည့်စွက် တင်သွင်းခွင့်တင်ပြလာခြင်း</b></span>
        </p>

        @if (session()->has('error'))
            <div class="alert alert-danger">
                {{ session()->get('error') }}
            </div>
        @endif
        <form action="{{ route('submitMachineAmend') }}" method="post" enctype="multipart/form-data">
            @csrf
            <input type="hidden" id="appType_id" name="appType_id" value="{{ $appType_id }}">

            <div class="mb-5 tabcontent" style="position:relative;">
                <button type="button" class="btn btn-sm btn-success my-3" data-bs-toggle="modal"
                    data-bs-target="#MachineModal" style="float: left; position: absolute;top:0;" id="table1">
                    <i class="fa fa-plus-circle"></i>
                    <span class="mm">အသစ်ထည့်ပါ</span><span class="en">Add</span>
                </button>
                <table class="hover cell-border text-center compact" id="myTable">
                    <thead>
                        <tr>
                            <th rowspan="2">#</th>
                            <th rowspan="2"><span class="en">Item Name <br> HS Code</span><span
                                    class="mm">ပစ္စည်းအမည်<br>HS ကုတ်</span></th>
                            <th colspan="3"><span class="en">Proposal</span><span class="mm">မူလခွင့်ပြု</span>
                            </th>
                            <th colspan="2"><span class="en">Imported</span><span class="mm">ခွင့်ပြုပြီး</span>
                            </th>
                            <th colspan="2"><span class="en">Returned</span><span
                                    class="mm">ပြန်လည်အပ်နှံပြီး</span></th>
                            <th colspan="2"><span class="en">Appying</span><span class="mm">လျှောက်ထားဆဲ</span>
                            </th>
                            <th colspan="2"><span class="en">Remain</span><span class="mm">လက်ကျန်</span></th>
                            <th></th>
                        </tr>
                        <tr>
                            <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span></th>
                            <th><span class="en">Unit<br>Price</span><span class="mm">တစ်ခုချင်း<br>တန်ဖိုး</span>
                            </th>
                            <th><span class="en">Amount</span><span class="mm">စုစုပေါင်း <br> တန်ဖိုး</span></th>
                            <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span></th>
                            <th><span class="en">Amount</span><span class="mm">စုစုပေါင်း <br> တန်ဖိုး</span></th>
                            <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span></th>
                            <th><span class="en">Amount</span><span class="mm">စုစုပေါင်း <br> တန်ဖိုး</span></th>
                            <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span></th>
                            <th><span class="en">Amount</span><span class="mm">စုစုပေါင်း <br> တန်ဖိုး</span></th>
                            <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span></th>
                            <th><span class="en">Amount</span><span class="mm">စုစုပေါင်း <br> တန်ဖိုး</span></th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody id="machineBalanceBody"></tbody>
                </table>
                <br>
                <div class="my-4">
                    <p class="text-danger ms-3 mb-3">
                        <span class="mm">မတည်ငွေရင်းထည့်ဝင်မှုပုံစံ ပြောင်းလဲမှုရှိပါသလား။</span>
                        <span class="en">Is there a change in the capital contribution?</span>
                    </p>
                    <div class="form-check form-check-inline ms-3">
                        <input class="form-check-input" type="radio" name="IsChanged" id="changeYes" value="option1">
                        <label class="form-check-label" for="changeYes">Yes</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="IsChanged" id="changeNo" value="option2"
                            checked>
                        <label class="form-check-label" for="changeNo">No</label>
                    </div>
                    <p id="alerttext" class="ms-3 mt-2 text-primary">**
                        <span class="mm">မတည်ငွေရင်းထည့်ဝင်မှုပုံစံ ပြောင်းလဲခြင်းရှိပါက
                        မတည်းတိုးချဲ့၊ပြောင်းလဲသည့် လျှောက်လွှာအား ထပ်မံလျှောက်ထားရမည် ဖြစ်ပါသည်။</span>
                        <span class="en">If there is a change in the form of capital contribution, the application for expansion and change must be applied again.
                        </span>
                        <a href="{{ route('investmentCapital') }}">[Link]</a></p>
                </div>
                <div class="border ms-2 mr-4">
                    @php
                        $i = 0;
                    @endphp
                    <div id="dynamic-attach-area3" class="mt-3 px-2" value="{{ $i }}">
                        <p class="text-danger my-3">**
                        <span class="mm">မြန်မာနိုင်ငံရင်းနှီးမြှုပ်နှံမှုကော်မရှင်၏ တင်သွင်းခွင့်ပြုခဲ့သည့်
                            ရည်ညွှန်းစာ</span>
                        <span class="en">Reference letter approved by the Myanmar Investment Commission</span> *</p>
                        <div class="row mt-3">
                            <div class="col-md-4 px-4">
                                <label class="required" for="permitno">
                                    <span class="mm">စာနံပါတ် (မြန်မာလိုရိုက်ထည့်ပါ) </span>
                                    <span class="en">Letter number (Enter in Burmese) </span>
                                </label>
                                <input required id="permitno" type="text" class="form-control mt-1" name="permitNo[]">
                                <small class="text-danger"><span class="mm">ဥပမာ။</span>
                                    <span class="en">For Example:</span> မရက-၉/န-ထွေ/၂၀၂၂(၂၀၄၃၉)</small>
                            </div>
                            <div class="col-md-4 px-4">
                                <label class="required" for="permitdate"><span class="mm">စာနံပါတ်ထုတ်ပေးသည့်နေ့စွဲ </span><span class="en">Date of issuance of letter number </span></label>
                                <input required id="permitdate" type="date" class="form-control mt-1" name="permitDate[]">
                            </div>
                            <div class="col-md-4 p-6">
                                <label for="permit">
                                    <span class="mm">MIC အတည်ပြုပေးစာ</span>
                                    <span class="en">MIC Approve Letter </span>
                                    <span class="text-danger">(*.pdf)</span></label>
                                <input required id="permit" type="file" class="form-control mt-1" name="permit[]"
                                    accept=".pdf">
                            </div>
                        </div>
                        <div class="mt-3 d-flex justify-content-center">
                            <button type="button" onclick="addDynamicAttach3()" id="dynamic-attach-add-more-btn3"
                                class="btn btn-outline-green mb-3">+ Add More</button>
                        </div>
                    </div>
                </div>
                <div class="border ms-2 mr-4 mt-4">
                    <div class="row m-2 mb-4">
                        <div class="col-md-6">
                            <label class="mb-2 required"><span class="en">Cover Letter </span><span
                                    class="mm">ကုမ္ပဏီတင်ပြစာ </span></label>
                            <input required type="file" class="form-control mt-1" name="coverLetter" accept=".pdf">
                        </div>
                    </div>
                </div>
                <div class="d-flex justify-content-end mt-4">
                    <button class="btn btn-green me-2">Submit</button>
                    <button class="btn btn-outline-danger" onclick="history.back();">Cancel</button>
                </div>
            </div>
        </form>
        <br>
        @include('proposal.machine-modal')
        {{-- <div class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" id="MachineModal" tabindex="-1" role="dialog" aria-labelledby="MachineModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document" style="min-width: 70%;">
                <div class="modal-content">
                    <div class="modal-header text-white" style="background-color: #00ab46;">
                        <h5 class="modal-title-raw" id="exampleModalLabel">
                            <i class="fa fa-user-o" aria-hidden="true"></i><span
                                class="mm">ပစ္စည်းအချက်အလက်</span><span class="en">Machine Information </span>
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body row container">
                        <ul id="errorMachine"></ul>
                        <input type="hidden" name="" id="machine_id">
                        <div class="row mt-2">
                            <div class="col-md-12">
                                <label class="modallabel">
                                    <span class="en">Item Name</span> <span class="mm">ပစ္စည်းအမည် </span>
                                </label>
                                <input type="text" class="form-control description1" name="description1" required>
                            </div>
                        </div>
                        <div class="row mt-2">
                            <div class="col-md-4">
                                <label class="modallabel col-md-12 " style="padding:0px;"><span class="mm">HS
                                        ကုတ်နံပါတ်</span><span class="en">HS Code </span></label>
                                <select class="form-control hsCode_id1" name="hsCode_id1" required autocomplete="off">
                                    <option value="">Select</option>
                                    @foreach ($hsCode as $code)
                                        <option class="code{{ $code->id }}" value="{{ $code->id }}">
                                            {{ $code->code }} | {{ $code->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="modallabel col-md-12 " style="padding:0px;"><span class="mm">HS
                                        ကုတ်နံပါတ်</span><span class="en">HS Code </span></label>
                                <select class="form-control first_hsCode_id1" name="first_hsCode_id1" required disabled
                                    autocomplete="off">
                                    <option value="">Select</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="modallabel col-md-12 " style="padding:0px;"><span class="mm">HS
                                        ကုတ်နံပါတ်</span><span class="en">HS Code </span></label>
                                <select class="form-control sec_hsCode_id1" name="sec_hsCode_id1" required disabled
                                    autocomplete="off">
                                    <option value="">Select</option>
                                </select>
                            </div>
                        </div>
                        <div class="row mt-2">
                            <div class="col-md-6">
                                <label class="modallabel">
                                    <span class="en">Unit</span> <span class="mm">ယူနစ် </span>
                                </label>
                                <input type="text" class="form-control unit1" name="unit1">
                            </div>
                            <div class="col-md-6">
                                <label class="modallabel col-md-6 " style="padding:0px;"><span
                                        class="mm">အရေအတွက်</span><span class="en">Quantity</span></label>
                                <input type="number" class="form-control qty1" name="qty1" required min="0"
                                    step="any" id="rawQty">
                            </div>
                        </div>
                        <div class="row mt-2">
                            <div class="col-md-6">
                                <label class="modallabel col-md-6 " style="padding:0px;"><span
                                        class="mm">ဈေးနှုန်း</span><span class="en">Unit Price</span></label>
                                <input type="number" class="form-control unitPrice1" name="unitPrice1" required
                                    min="0" step="any">
                            </div>
                            <div class="col-md-6">
                                <label class="modallabel col-md-6 " style="padding:0px;"><span
                                        class="mm">စုစုပေါင်း</span><span class="en">Total Price</span></label>
                                <input type="text" class="form-control totalPrice1" name="totalPrice1" disabled>
                            </div>
                            <div class="col-md-4 d-none applyDiv">
                                <label class="modallabel col-md-6 " style="padding:0px;"><span
                                        class="mm">ခွင့်ပြုပြီး</span><span class="en">Approved
                                        Quantity</span></label>
                                <input type="number" class="form-control applyQty" name="applyQty" min="0"
                                    step="any">
                            </div>
                            <div class="col-md-4 d-none remainDiv">
                                <label class="modallabel col-md-6 " style="padding:0px;"><span
                                        class="mm">လက်ကျန်</span><span class="en">Balance Quantity</span></label>
                                <input type="number" class="form-control remainQty" name="remainQty" min="0"
                                    step="any">
                            </div>
                            <div class="col-md-4 d-none remainAmtDiv">
                                <label class="modallabel col-md-6 " style="padding:0px;"><span
                                        class="mm">လက်ကျန်တန်ဖိုး</span><span class="en">Balance
                                        Amount</span></label>
                                <input type="number" class="form-control remainAmt" name="remainAmt" min="0"
                                    step="any">
                            </div>
                        </div>
                        <div class="row mt-2">
                            <div class="col-md-6">
                                <label class="modallabel col-md-12 " style="padding:0px;"><span
                                        class="mm">ပစ္စည်းအမျိုးအစား</span><span class="en">Machine
                                        Type</span></label>
                                <select class="form-control machineType_id" name="machineType_id">
                                    @foreach ($machine_types as $val)
                                        <option value="{{ $val->id }}">{{ $val->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="modallabel col-md-12 " style="padding:0px;"><span
                                        class="mm">အခွန်ကင်းလွတ်(သို့မဟုတ်)အခွန်ပေးဆောင်</span><span
                                        class="en">Tax incentive or Tax</span></label>
                                <select class="form-control isTaxExempt" name="isTaxExempt">
                                    <option class="isTaxExempt1" value="1">အခွန်ကင်းလွတ်</option>
                                    <option class="isTaxExempt2" value="0">အခွန်ပေးဆောင်</option>
                                </select>
                            </div>
                            <div class="col-md-6 mt-2" id="countryCol">
                                <label class="modallabel col-md-12 " style="padding:0px;"><span
                                        class="mm">တင်သွင်းသည့်နိုင်ငံ</span><span class="en">Country of
                                        Origin</span></label>
                                <select class="form-control country_id1" name="country_id1">
                                    <option value="">Select</option>
                                    @foreach ($countries as $country)
                                        <option class="rawCountry{{ $country->id }}" value="{{ $country->id }}">
                                            {{ $country->CountryName }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <input type="hidden" name="" id="applyAmt">
                        <input type="hidden" name="" id="applyingAmt">
                        <input type="hidden" name="" id="returnAmt">
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-success btnSave">Save</button>
                        <button type="button" class="btn btn-success btnUpdate">Update</button>
                    </div>
                </div>
            </div>
        </div> --}}
    </div>
    <script type="text/javascript" src="{{ asset('js/multiselect-dropdown.js') }}"></script>
    <script type="text/javascript">
        var addMachineAmendList = "{{ URL::route('addMachineAmendList') }}";
        var editMachineAmendList = "{{ URL::route('editMachineAmendList') }}";
        var updateMachineAmendList = "{{ URL::route('updateMachineAmendList') }}";
        var fetchMachineAmendList = "{{ URL::route('fetchMachineAmendList') }}";
        var deleteMachineAmendList = "{{ URL::route('deleteMachineAmendList') }}";

        var get_firstHsCode = "{{ route('get_firstHscode') }}";
        var get_secHsCode = "{{ route('get_secHscode') }}";
    </script>
    <script type="text/javascript">
        $(document).ready(function() {
            $("#alerttext").hide(600);
            $("input[name='IsChanged']").click(function() {
                if ($("#changeYes").is(":checked")) {
                    $("#alerttext").show(600);
                } else {
                    $("#alerttext").hide(600);
                }
            });
        });
    </script>
    <script>
        $('#mImportQty, #mQty').change(checkImportQty);
        function checkImportQty() {
            if (parseFloat($('#mImportQty').val()) > parseFloat($('#mQty').val())) {
                $('.btnSave').attr('disabled', 'disabled');
                $('.qtyAlert').removeClass('d-none');
            } else {
                $('.btnSave').removeAttr('disabled');
                $('.qtyAlert').addClass('d-none');
            }
        }
    </script>
    <script>
        // Dynamic Attachment Form 1
        var i = 0;
        const dynamicAttachArea3 = document.getElementById("dynamic-attach-area3");
        const dynamicAttachAddMoreBtn3 = document.getElementById("dynamic-attach-add-more-btn3");

        function addDynamicAttach3() {
            dynamicAttachArea3.insertAdjacentHTML("beforeend",
                `

    <div class="mt-3" id='dynamic-attach-input-${i}'>
    <hr>

              <div class="row mt-3">
                  <div class="col-md-4 px-4">
                    <label class="required" for="permitno">
                        <span class="mm">စာနံပါတ် (မြန်မာလိုရိုက်ထည့်ပါ) </span>
                        <span class="en">Letter number (enter in Burmese) </span>
                    </label>
                    <input required id="permitno" type="text" class="form-control mt-1" name="permitNo[]" >
                    <small class="text-danger">
                        <span class="mm">ဥပမာ။</span>
                        <span class="en">For Example:</span> မရက-၉/န-ထွေ/၂၀၂၂(၂၀၄၃၉)
                    </small>
                  </div>
                  <div class="col-md-4 px-4">
                    <label class="required" for="permitdate">
                        <span class="mm">စာနံပါတ်ထုတ်ပေးသည့်နေ့စွဲ </span>
                        <span class="en">Date of issuance of letter number </span>
                    </label>
                    <input required id="permitdate" type="date" class="form-control mt-1" name="permitDate[]">
                  </div>
                  <div class="col-md-4 p-6">
                    <label for="permit"><span class="mm">MIC အတည်ပြုပေးစာ</span><span class="en">MIC Approve Letter</span> <span class="text-danger">(*.pdf)</span></label>
                    <input required id="permit" type="file" class="form-control mt-1" name="permit[]"  accept=".pdf" >
                  </div>
              </div>

               <div class="my-3 d-flex justify-content-center">
               <button type='button' onclick="deleteDyanmicAttach3('dynamic-attach-input-${i}')" class="ms-2 btn btn-danger mb-3" style="text-align:center;">Delete</button>
              </div>
        </div>
    `);
            i++;
            dynamicAttachAddMoreBtn3.scrollIntoView();
        }

        function deleteDyanmicAttach3(id) {
            dynamicAttachArea3.removeChild(document.getElementById(id));
        }
    </script>
    <script src="{{ asset('js/customJSFiles/item/machineAmend.js') }}"></script>
    <script src="{{ asset('js/customJSFiles/proposal/item/proposalMachine.js') }}"></script>
@endsection
