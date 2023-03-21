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
                <p class="mt-5 "><span class="mm">သို့</span><span class="en">To </span> <strong> <br /><br /> &nbsp;
                        &nbsp; &nbsp; &nbsp;<span class="mm "> ဥက္ကဋ္ဌ</span> <span class="en">Chairman </span> <br />
                        &nbsp; &nbsp; &nbsp; &nbsp;<span class="en"> Myanmar Investment Commission</span><span
                            class="mm ">မြန်မာနိုင်ငံရင်းနှီးမြှုပ်နှံကော်မရှင်</span> </strong></p>
            </div>
            <div class="col-6">
                <p class="mt-5 fw-bold text-end">BO1</p>
            </div>
        </div>
        <p class="mt-5 "><span class="en mr-5">Subject:</span><span class="mm mr-5">အကြောင်းအရာ။</span>
            <span class="en"><b>Apply
                    {{ Request::route()->getName() === 'applyMachineTaxException' ? 'Machinery' : 'annual raw materials' }}
                    for Tax exemption with form 6</b></span>
            <span class="mm"><b>{{ Request::route()->getName() === 'applyMachineTaxException' ? 'စက်ပစ္စည်း/လုပ်ငန်းသုံး' : 'တစ်နှစ်စာကုန်ကြမ်း' }}ပစ္စည်းများအား
                    အခွန်အကောက်ကင်းလွတ်ခွင့်ဖြင့် တင်သွင်းခွင့်ပြုပါရန် ပုံစံ (၆) ဖြင့် တင်ပြခြင်း</b></span>
        </p>

        @php
            if (Request::route()->getName() === 'applyMachineTaxException') {
                $route = 'applyMachineForm6';
            } else {
                $route = 'applyRawForm6';
            }
        @endphp

        <form action="{{ route($route) }}" method="post" enctype="multipart/form-data">
            @csrf
            <input type="hidden" value="{{ $appType_id }}" name="appType_id">
            <div class="my-5 tabcontent">
                <table class="table table-bordered display hover cell-border data-table text-center" id="myTable1"
                    width="100%">
                    <thead style="vertical-align:middle; text-align:center;">
                        <tr class="tr">
                            <th colspan="10"><b><span class="en">Proposal Machine</span> <span
                                        class="mm">အဆိုပြုချက်ပါ စက်ပစ္စည်း</span> </b></th>
                        </tr>
                        <tr>
                            <th><span class="en">No</span><span class="mm">စဉ်</span></th>
                            <th><span class="en">Item Name</span><span class="mm">ပစ္စည်းအမျိုးအမည်</span> </th>
                            <th><span class="en">HS Code</span><span class="mm">HS ကုတ်</span></th>
                            <th><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span></th>
                            <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span></th>
                            <th><span class="en">Unit Price</span><span class="mm">တစ်ခုချင်းတန်ဖိုး</span></th>
                            <th><span class="en">Total Price</span><span class="mm">စုစုပေါင်းတန်ဖိုး</span></th>
                            <th><span class="en">Country of <br> Origin</span><span class="mm">တင်သွင်းသည့် <br>
                                    နိုင်ငံ</span></th>
                            <th></th>
                        </tr>
                    </thead>

                </table>
                <br><br>
                {{-- <table class="table table-bordered display hover cell-border data-table text-center" id="myTable2" width="100%">
          <thead style="vertical-align:middle; text-align:center;">
              <tr class="tr">
                  <th colspan="10"><b>ပြည်ပမှတင်သွင်းမည့် ဆောက်လုပ်ရေးသုံး ပစ္စည်း</b></th>
              </tr>
              <tr>
                  <th>#</th>
                  <th>Item Name</th>
                  <th>Proposal<br>HS Code</th>
                  <th>HS Code</th>
                  <th>Unit</th>
                  <th>Qty</th>
                  <th>Unit Price</th>
                  <th>Total Price</th>
                  <th>Country of <br> Origin</th>
                  <th></th>
              </tr>
          </thead>

        </table> --}}
                {{-- <span class="badge bg-primary p-2 my-3" style="font-size: 16px;">Total Amount - <span id="total"></span> $</span> --}}

                <div class="row m-1 mt-4" style="border: 1px solid lightgray;">
                    <h4 class="p-3">
                        <span class="en">Attachments</span>
                        <span class="mm">ဖိုင်တွဲများ</span>
                    </h4>
                    @if (Request::route()->getName() === 'applyRawTaxException')
                        <div class="row">
                            <div class="col-md-6 p-3">
                                <label for="investmentIncome"><span class="en">An expected amount as per year to be
                                        earned from the investment</span><span class="mm">ရင်းနှီးမြှုပ်နှံမှုလုပ်ငန်းမှ
                                        ရရှိမည့် တစ်နှစ်စာမျှော်မှန်းဝင်ငွေ</span></label>
                                <input id="investmentIncome" type="number" step="any" class="form-control mt-1"
                                    name="investmentIncome" required>
                            </div>
                            <div class="col-md-6 p-3">
                                <label for="exportIncome"><span class="en">Foreign Currency from export as per
                                        year</span><span class="mm">ပို့ကုန်များမှ ရရှိသောတစ်နှစ်စာ
                                        နိုင်ငံခြားဝင်ငွေ</span></label>
                                <input id="exportIncome" type="number" step="any" class="form-control mt-1"
                                    name="exportIncome" required>
                            </div>
                        </div>
                        <div class="row p-3">
                            <small class="text-danger">ယခင်နှစ်တင်သွင်းခဲ့သည့် အထောက်အထားများ တင်ပြရန်</small>
                            <div class="col-md-6 p-3">
                                <label><span class="en">Import Declaration</span><span
                                        class="mm">သွင်းကုန်ကြေညာလွှာ</span></label>
                                <input type="file" class="form-control mt-1" name="importDeclaration" accept=".pdf">
                            </div>
                            <div class="col-md-6 p-3">
                                <label><span class="en">Export Declaration</span><span
                                        class="mm">ပို့ကုန်ကြေညာလွှာ</span></label>
                                <input type="file" class="form-control mt-1" name="exportDeclaration" accept=".pdf"
                                    required>
                            </div>

                        </div>
                    @endif
                    <div class="row p-3">
                        <div class="col-md-6 p-3">
                            <label class="mb-2"><span class="en">Cover Letter</span><span
                                    class="mm">ကုမ္ပဏီတင်ပြစာ</span></label>
                            <input type="file" class="form-control mt-1" name="comAppLetter" accept=".pdf">
                            <small class="text-danger">
                                <span class="en">If there is any discrepancy with the information in the original consent, the reason</span>
                                <span class="mm"> မူလခွင့်ပြုချက်ပါ အချက်အလက်များနှင့် ကွဲလွဲမှုရှိပါက အကြောင်းအရင်း</span>
                            </small>
                        </div>
                        <div class="col-md-6 p-3">
                            <label class="mb-2 required"><span class="en">Form 6 </span><span
                                    class="mm">ပုံစံ(၆) </span></label>
                            <input type="file" class="form-control mt-1" name="form6" accept=".pdf" required>
                        </div>
                    </div>
                </div>
                <div class="d-flex justify-content-end mt-4">
                    <button class="btn btn-green me-2">Submit</button>
                    <button onclick="history.back();" class="btn btn-outline-danger">Cancel</button>
                </div>
            </div>
        </form>
        <br>
        <!-- Machine/ Raw Modal -->
        <div class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" id="MachineModal" tabindex="-1" role="dialog" aria-labelledby="MachineModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document" style="min-width: 70%;">
                <div class="modal-content">
                    <div class="modal-header text-white" style="background-color: #00ab46;">
                        <h5 class="modal-title-machine" id="exampleModalLabel">
                            <i class="fa fa-user-o" aria-hidden="true"></i><span class="mm">ပစ္စည်းအချက်အလက်
                                ပြင်ဆင်ဖြည့်စွက်ရန်</span><span class="en">Update Information </span>

                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body row container">
                        <input type="hidden" name="" id="table_id">
                        <input type="hidden" name="id" id="id">

                        <input type="hidden" id="fcode">
                        <input type="hidden" id="scode">
                        <ul id="errorMachine">

                        </ul>
                        <div class="row mt-2">
                            <div class="col-md-6">
                                <label class="modallabel">
                                    <span class="en">Item Name</span> <span class="mm">အမည် </span>
                                </label>
                                <input type="text" class="form-control description" name="description" required>
                            </div>
                            <div class="col-md-6">
                                <label class="modallabel col-md-12 " style="padding:0px;"><span
                                        class="mm">ပစ္စည်းအမျိုးအစား</span><span class="en">Type of Machine
                                    </span></label>
                                <select class="form-control machineType_id" name="machineType_id" autocomplete="off"
                                    required>
                                    <option value="">Select</option>
                                    <option class="machineType1" value="1">စက်ပစ္စည်း/လုပ်ငန်းသုံးပစ္စည်း</option>
                                    <option class="machineType2" value="2">ဆောက်လုပ်ရေးသုံးပစ္စည်း</option>
                                </select>
                            </div>
                        </div>
                        <div class="row mt-2">
                            <div class="col-md-4">
                                <label class="modallabel col-md-12 " style="padding:0px;"><span class="mm">HS
                                        ကုတ်နံပါတ်</span><span class="en">HS Code </span></label>
                                <select class="form-control hsCode_id" name="hsCode_id" required disabled>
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
                                <select class="form-control first_hsCode_id" name="first_hsCode_id" required disabled>
                                    <option value="">Select</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="modallabel col-md-12 " style="padding:0px;"><span class="mm">HS
                                        ကုတ်နံပါတ်</span><span class="en">HS Code </span></label>
                                <select class="form-control sec_hsCode_id" name="sec_hsCode_id" required disabled>
                                    <option value="">Select</option>
                                </select>
                            </div>
                        </div>
                        <div class="mt-2">
                            <p class="text-danger" style="font-size: 14px;">
                                မူလအဆိုပြုချက်ပါ အချက်အလက်များကို ပြန်လည်ပြင်ဆင်လိုပါသလား *
                            </p>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="IsChanged" id="changeYes"
                                    value="option1">
                                <label class="form-check-label" for="changeYes">Yes</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="IsChanged" id="changeNo"
                                    value="option2" checked>
                                <label class="form-check-label" for="changeNo">No</label>
                            </div>
                        </div>
                        <div id="changeDiv">
                            <div class="row mt-2">
                                <div class="col-md-6">
                                    <label class="modallabel">
                                        <span class="en">Unit</span> <span class="mm">ရေတွက်ပုံ </span>
                                    </label>
                                    <input type="text" class="form-control unit" name="unit" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="modallabel col-md-6 " style="padding:0px;"><span
                                            class="mm">ဈေးနှုန်း</span><span class="en">Unit Price</span></label>
                                    <input type="number" class="form-control unitPrice" name="unitPrice" required
                                        min="0" step="any">
                                </div>
                            </div>
                            <div class="row mt-2">
                                <div class="col-md-6">
                                    <label class="modallabel col-md-6 " style="padding:0px;"><span
                                            class="mm">အရေအတွက်</span><span class="en">Quantity</span></label>
                                    <input type="number" class="form-control qty" name="qty" required
                                        min="0" step="any" disabled>
                                </div>
                                <div class="col-md-6">
                                    <label class="modallabel col-md-6 " style="padding:0px;"><span
                                            class="mm">စုစုပေါင်း</span><span class="en">Total
                                            Price</span></label>
                                    <input type="text" class="form-control totalPrice" name="totalPrice" disabled>
                                </div>
                            </div>
                            <div class="row mt-2">
                                <div class="col-md-6">
                                    <label class="modallabel col-md-12 " style="padding:0px;"><span
                                            class="mm">တင်သွင်းသည့်နိုင်ငံ</span><span class="en">Imported Country
                                        </span></label>
                                    <select class="form-control country_id" name="country_id">
                                        <option value="">Select</option>
                                        @foreach ($countries as $country)
                                            <option class="country{{ $country->id }}" value="{{ $country->id }}">
                                                {{ $country->CountryName }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-success btnUpdate">Save Changes</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script type="text/javascript">
        var updateMachineForm6 = "{{ URL::route('updateMachineForm6') }}";
        var fetchMachine = "{{ URL::route('fetchMachine') }}";
        //var fetchBuildingMachine = "{{ URL::route('fetchBuildingMachine') }}";

        var get_firstHsCode = "{{ route('get_firstHscode') }}";
        var get_secHsCode = "{{ route('get_secHscode') }}";
    </script>
    <script type="text/javascript">
        $("input[name='IsChanged']").click(function() {
            if ($("#changeYes").is(":checked")) {
                $("#changeDiv").show(600);
            } else {
                $("#changeDiv").hide(600);
            }
        });
    </script>
    <script>
        // Dynamic Attachment Form
        var i = 0;
        const dynamicAttachArea = document.getElementById("dynamic-attach-area");
        const dynamicAttachAddMoreBtn = document.getElementById("dynamic-attach-add-more-btn");

        function addDynamicAttach() {
            dynamicAttachArea.insertAdjacentHTML("beforeend",
                `
    <div class="d-flex mt-3" id='dynamic-attach-input-${i}'>
        <input type="file" class="form-control" accept="application/pdf" name="addatt[]" />

        <button type='button' onclick="deleteDyanmicAttach('dynamic-attach-input-${i}')" class="ms-2 btn btn-sm btn-danger" style="">Delete</button>
    </div>
    `);

            i++;
            dynamicAttachAddMoreBtn.scrollIntoView();
        }

        function deleteDyanmicAttach(id) {
            dynamicAttachArea.removeChild(document.getElementById(id));
        }
    </script>
    <script src="{{ asset('js/customJSFiles/item/machineForm6.js') }}"></script>
@endsection
