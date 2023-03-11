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
    <div class="container">
        <div class="row">
            <div class="col-6">
                <p class="mt-5 "><span class="mm">သို့</span><span class="en">To </span> <strong> <br /><br /> &nbsp;
                        &nbsp; &nbsp; &nbsp;<span class="mm "> ဥက္ကဋ္ဌ</span> <span class="en">Chairman </span> <br />
                        &nbsp; &nbsp; &nbsp; &nbsp;<span class="en"> Myanmar Investment Commission</span><span
                            class="mm ">မြန်မာနိုင်ငံရင်းနှီးမြှုပ်နှံကော်မရှင်</span> </strong></p>
            </div>
            <div class="col-6">
                <p class="mt-5 fw-bold text-end">BO15</p>
            </div>
        </div>
        <p class="mt-5 "><span class="en mr-5">Subject:</span><span class="mm mr-5">အကြောင်းအရာ။</span>
            <span class="en"><b>Apply Invoice Amend</b></span>
            <span class="mm"><b>ကော်မရှင်ခွင့်ပြုပြီး ကုန်ပို့လွှာ (Invoice) ပြင်ဆင်ခွင့်ပြုပါရန် တင်ပြခြင်း</b></span>
        </p>

        <div class="mb-5 tabcontent my-4">
            <form action="{{ route('submitInvoiceAmend') }}" method="post" enctype="multipart/form-data"> @csrf
                <input type="hidden" name="appType_id" value="{{ $appType_id }}">
                <table class="table table-bordered hover cell-border data-table text-center" id="myTable">
                    <thead>
                        <tr>
                            <th><span class="en">No</span><span class="mm">စဉ်</span></th>
                            <th><span class="en">Invoice No</span><span class="mm">ကုန်ပို့လွှာအမှတ်</span></th>
                            <th><span class="en">Invoice Date</span><span class="mm">ကုန်ပို့လွှာရက်စွဲ</span></th>
                            <th><span class="en">Attach</span><span class="mm">ဖိုင်တွဲ</span></th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $i = 1;
                        @endphp
                        @foreach ($invoices as $val)
                            @php
                                $amend = DB::table('application_detail_invoice_amends as ad')
                                    ->where('user_id', Auth::user()->id)
                                    ->whereNull('applicationHead_id')
                                    ->where('invoice_id', $val->id)
                                    ->count();
                            @endphp
                            <tr style="background-color: {{ $amend != 0 ? '#d0ecf9' : '' }};">
                                <td>{{ $i++ }}</td>
                                <td>{{ $val->InvoiceNo }}</td>
                                <td>{{ $val->InvoiceDate }}</td>
                                <td><a href="{{ URL::to($val->InvoiceAttach) }}" class="btn btn-outline-primary">View</a>
                                </td>
                                <td>
                                    <a href="" class="btn btn-sm btn-warning" data-bs-toggle="modal"
                                        data-bs-target="#invoiceModal" data-id="{{ $val->id }}"
                                        data-invoice_no="{{ $val->InvoiceNo }}" data-invoice_date="{{ $val->InvoiceDate }}"
                                        data-port="{{ $val->PortOfLoading }}" data-country="{{ $val->CountryOfOrigin }}"
                                        data-destination="{{ $val->PortOfDestination }}"
                                        data-transport="{{ $val->ModeOfTransport }}" data-term="{{ $val->TermOfPayment }}"
                                        data-buyer="{{ $val->Buyer }}" data-seller="{{ $val->Seller }}">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="border ms-2 mr-4">
                    @php
                        $i = 0;
                    @endphp
                    <div id="dynamic-attach-area3" class="mt-3 px-2" value="{{ $i }}">
                        <p class="text-danger my-3 mm">** မြန်မာနိုင်ငံရင်းနှီးမြှုပ်နှံမှုကော်မရှင်၏ တင်သွင်းခွင့်ပြုခဲ့သည့် ရည်ညွှန်းစာ *</p>
                        <p class="text-danger my-3 en">** Reference letter approved by the Myanmar Investment Commission *</p>
                        <div class="row mt-3">
                            <div class="col-md-4 px-4">
                                <label class="required" for="permitno">
                                    <span class="en">Letter number (Enter in Burmese) </span>
                                    <span class="mm">စာနံပါတ် (မြန်မာလိုရိုက်ထည့်ပါ) </span>
                                </label>
                                <input id="permitno" type="text" class="form-control mt-1" name="permitNo[]" required>
                                <small class="text-danger"><span class="mm"> ဥပမာ။</span><span class="en">Example:</span> မရက-၉/န-ထွေ/၂၀၂၂(၂၀၄၃၉)</small>
                            </div>
                            <div class="col-md-4 px-4">
                                <label class="required" for="permitdate">
                                    <span class="en">Date of issuance of letter number </span>
                                    <span class="mm">စာနံပါတ်ထုတ်ပေးသည့်နေ့စွဲ </span>
                                </label>
                                <input id="permitdate" type="date" class="form-control mt-1" name="permitDate[]" required>
                            </div>
                            <div class="col-md-4 p-6">
                                <label class="required" for="permit">
                                    <span class="mm">MIC အတည်ပြုပေးစာ</span>
                                    <span class="en">MIC Approve Letter</span>
                                <span class="text-danger">(*.pdf) </span></label>
                                <input id="permit" type="file" class="form-control mt-1" name="permit[]" required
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
                            <label class="mb-2 required">
                                <span class="en">Cover Letter </span>
                                <span class="mm">ကုမ္ပဏီတင်ပြစာ </span>
                            </label>
                            <input type="file" class="form-control mt-1" name="coverLetter" accept=".pdf" required>
                        </div>
                    </div>
                </div>
                <div class="d-flex justify-content-end mt-4">
                    <button class="btn btn-green me-2">Submit</button>
                    <button onclick="history.back()" class="btn btn-outline-danger">Cancel</button>
                </div>
            </form>
        </div>
    </div>
    <!-- Modal -->
    <div class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" id="invoiceModal" tabindex="-1" aria-labelledby="invoiceModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header" style="background-color: #eee;">
                    <h5 class="modal-title" id="invoiceModalLabel">Edit Invoice Amend</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('updateInvoiceAmend') }}" method="post" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" id="id" name="id">
                        <div>
                            <div class="container-fluid">
                                <input type="checkbox" id="invoiceNumberCheck" name="invoiceNumber"
                                    style="width: 15px; height:15px;" onclick="invoiceNumberShow()">
                                <label for="invoiceNumberCheck">Invoice Number</label> &nbsp;/ &nbsp;

                                <input type="checkbox" id="invoiceDateCheck" name="invoiceDate"
                                    style="width: 15px; height:15px;" onclick="invoiceDateShow()">
                                <label for="invoiceDateCheck">Invoice Date</label>
                                &nbsp;/ &nbsp;

                                <input type="checkbox" id="portOfLoadingCheck" name="portOfLoading"
                                    style="width: 15px; height:15px;" onclick="portOfLoadingShow()">
                                <label for="portOfLoadingCheck">Port Of Loading</label>
                                &nbsp;/ &nbsp;

                                <input type="checkbox" id="countryOfOriginCheck" name="countryOfOrigin"
                                    style="width: 15px; height:15px;" onclick="countryOfOriginShow()">
                                <label for="countryOfOriginCheck">Country Of Origin</label>
                                &nbsp;/ &nbsp;

                                <input type="checkbox" id="portOfDestinationCheck" name="portOfDestination"
                                    style="width: 15px; height:15px;" onclick="portOfDestinationShow()">
                                <label for="portOfDestinationCheck">Port Of Destination</label>
                                &nbsp;/ &nbsp;
                                <br><br>
                                <input type="checkbox" id="modeOfTransportCheck" name="modeOfTransport"
                                    style="width: 15px; height:15px;" onclick="modeOfTransportShow()">
                                <label for="modeOfTransportCheck">Mode Of Transport</label>
                                &nbsp;/ &nbsp;

                                <input type="checkbox" id="termsOfPaymentCheck" name="termsOfPayment"
                                    style="width: 15px; height:15px;" onclick="termsOfPaymentShow()">
                                <label for="termsOfPaymentCheck">Terms Of Payment</label>
                                &nbsp;/ &nbsp;

                                <input type="checkbox" id="shipmentCheck" name="shipment"
                                    style="width: 15px; height:15px;" onclick="shipmentShow()">
                                <label for="shipmentCheck">Buyer</label>
                                &nbsp;/ &nbsp;

                                <input type="checkbox" id="bankNameCheck" name="bankName"
                                    style="width: 15px; height:15px;" onclick="bankNameShow()">
                                <label for="bankNameCheck">Seller</label>
                                &nbsp;/ &nbsp;
                            </div>
                            <hr>
                            <div class="m-3">
                                <div id="invoiceNumberBox" style="display:none;">
                                    <div class="row mt-3">
                                        <div class="col-md-6">
                                            <label for="">Invoice No</label>
                                            <input type="text" class="form-control mt-1" id="invoiceNo" disabled>
                                        </div>
                                        <div class="col-md-6 ">
                                            <label for="">Invoice No</label>
                                            <input type="text" class="form-control mt-1" name="invoiceNo">
                                        </div>
                                    </div>
                                </div>

                                <div id="invoiceDateBox" style="display:none;">
                                    <div class="row mt-3">
                                        <div class="col-md-6">
                                            <label for="">Invoice Date</label>
                                            <input type="date" class="form-control mt-1" disabled id="invoiceDate">
                                        </div>
                                        <div class="col-md-6 " id="invoiceDate">
                                            <label for="">Invoice Date</label>
                                            <input type="date" class="form-control mt-1" name="invoiceDate">
                                        </div>
                                    </div>
                                </div>

                                <div id="portOfLoadingBox" style="display:none;">
                                    <div class="row mt-3">
                                        <div class="col-md-6">
                                            <label for="">Port Of Loading</label>
                                            <input type="text" class="form-control mt-1" disabled id="port">
                                        </div>
                                        <div class="col-md-6 ">
                                            <label for="">Port Of Loading</label>
                                            <input type="text" class="form-control mt-1" name="port">
                                        </div>
                                    </div>
                                </div>

                                <div id="countryOfOriginBox" style="display:none;">
                                    <div class="row mt-3">
                                        <div class="col-md-6">
                                            <label for="">Country Of Origin </label>
                                            <input type="text" class="form-control mt-1" disabled id="country">
                                        </div>
                                        <div class="col-md-6 ">
                                            <label for="">Country Of Origin </label>
                                            <input type="text" class="form-control mt-1" name="country">
                                        </div>
                                    </div>
                                </div>

                                <div id="portOfDestinationBox" style="display:none;">
                                    <div class="row mt-3">
                                        <div class="col-md-6">
                                            <label for="">Port Of Destination</label>
                                            <input type="text" class="form-control mt-1" disabled id="destination">
                                        </div>
                                        <div class="col-md-6 ">
                                            <label for="">Port Of Destination</label>
                                            <input type="text" class="form-control mt-1" name="destination">
                                        </div>
                                    </div>
                                </div>

                                <div id="modeOfTransportBox" style="display:none;">
                                    <div class="row mt-3">
                                        <div class="col-md-6">
                                            <label for="">Mode Of Transport</label>
                                            <input type="text" class="form-control mt-1" disabled id="transport">
                                        </div>
                                        <div class="col-md-6 ">
                                            <label for="">Mode Of Transport</label>
                                            <input type="text" class="form-control mt-1" name="transport">
                                        </div>
                                    </div>
                                </div>

                                <div id="termsOfPaymentBox" style="display:none;">
                                    <div class="row mt-3">
                                        <div class="col-md-6">
                                            <label for="">Terms Of Payment</label>
                                            <input type="text" class="form-control mt-1" disabled id="term">
                                        </div>
                                        <div class="col-md-6 ">
                                            <label for="">Terms Of Payment</label>
                                            <input type="text" class="form-control mt-1" name="term">
                                        </div>
                                    </div>
                                </div>

                                <div id="shipmentBox" style="display:none;">
                                    <div class="row mt-3">
                                        <div class="col-md-6">
                                            <label for="">Buyer</label>
                                            <input type="text" class="form-control mt-1" disabled id="buyer">
                                        </div>
                                        <div class="col-md-6 ">
                                            <label for="">Buyer</label>
                                            <input type="text" class="form-control mt-1" name="buyer">
                                        </div>
                                    </div>
                                </div>

                                <div id="bankNameBox" style="display:none;">
                                    <div class="row mt-3">
                                        <div class="col-md-6">
                                            <label for="">Seller</label>
                                            <input type="text" class="form-control mt-1" disabled id="seller">
                                        </div>
                                        <div class="col-md-6 ">
                                            <label for="">Seller</label>
                                            <input type="text" class="form-control mt-1" name="seller">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="border ms-2 mr-4 mt-4">
                                <div class="row m-2 mb-4">
                                    <div class="col-md-6">
                                        <label class="mb-2"><span class="en">New Invoice</span><span
                                                class="mm">ယခုပြင်ဆင်မည့်ကုန်ပို့လွှာ</span></label>
                                        <input type="file" class="form-control mt-1" name="newInvoice" accept=".pdf"
                                            required>
                                    </div>
                                </div>
                            </div>
                        </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                </div>
                </form>
            </div>
        </div>
    </div>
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
                    <label class="required" for="permitno"><span class="mm">စာနံပါတ် (မြန်မာလိုရိုက်ထည့်ပါ) </span><span class="en">Letter number (Enter in Burmese) </span></label>
                    <input id="permitno" type="text" class="form-control mt-1" name="permitNo[]" required>
                    <small class="text-danger"><span class="mm">ဥပမာ။</span><span class="en">Example:</span> မရက-၉/န-ထွေ/၂၀၂၂(၂၀၄၃၉)</small>
                  </div>
                  <div class="col-md-4 px-4">
                    <label class="required" for="permitdate"><span class="mm">စာနံပါတ်ထုတ်ပေးသည့်နေ့စွဲ </span><span class="en">Date of issuance of letter number </span></label>
                    <input id="permitdate" type="date" class="form-control mt-1" name="permitDate[]" required>
                  </div>
                  <div class="col-md-4 p-6">
                    <label for="permit"><span class="en">MIC Approve Letter</span><span class="mm">MIC အတည်ပြုပေးစာ</span><span class="text-danger">(*.pdf) </span></label>
                    <input id="permit" type="file" class="form-control mt-1" name="permit[]"  accept=".pdf" required>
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
    <script type="text/javascript">
        $(document).ready(function() {
            $('#myTable').DataTable({
                "scrollCollapse": true,
            });
        });
    </script>
    <script type="text/javascript">
        $('#invoiceModal').on('show.bs.modal', function(event) {
            var button = $(event.relatedTarget);
            console.log($(event.relatedTarget));
            var id = button.data('id');
            var invoiceNo = button.data('invoice_no');
            var invoiceDate = button.data('invoice_date');
            var port = button.data('port');
            var country = button.data('country');
            var destination = button.data('destination');
            var transport = button.data('transport');
            var term = button.data('term');
            var buyer = button.data('buyer');
            var seller = button.data('seller');
            var modal = $(this);

            modal.find('.modal-body #id').val(id);
            modal.find('.modal-body #invoiceNo').val(invoiceNo);
            modal.find('.modal-body #invoiceDate').val(invoiceDate);
            modal.find('.modal-body #port').val(port);
            modal.find('.modal-body #country').val(country);
            modal.find('.modal-body #destination').val(destination);
            modal.find('.modal-body #transport').val(transport);
            modal.find('.modal-body #term').val(term);
            modal.find('.modal-body #buyer').val(buyer);
            modal.find('.modal-body #seller').val(seller);
        });
    </script>
    <script src="{{ asset('js/customJSFiles/invoiceAmend.js') }}"></script>
@endsection
