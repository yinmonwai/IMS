@extends('layouts.customLayout')


@section('navbar')
    <x-navbar />
@endsection

@section('content')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.13.1/css/bootstrap-select.css" />
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.1.1/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.13.1/js/bootstrap-select.min.js"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.min.css" rel="stylesheet" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.min.js"></script>

    <!-- Styles -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" />
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.2.0/dist/select2-bootstrap-5-theme.min.css" />
    <style>
        .border {
            padding: 10px 12px;
            border: 1px solid #7a7a52 !important;
        }

        .formborder {
            padding: 10px 25px;
            border: 1px solid #7a7a52 !important;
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
        <div>
            <div class="row">
                <div class="col-6">
                    <p class="mt-5 "><span class="mm">သို့</span><span class="en">To </span> <strong> <br /><br />
                            &nbsp; &nbsp; &nbsp; &nbsp;<span class="mm "> ဥက္ကဋ္ဌ</span> <span class="en">Chairman
                            </span> <br /> &nbsp; &nbsp; &nbsp; &nbsp;<span class="en"> Myanmar Investment
                                Commission</span><span class="mm ">မြန်မာနိုင်ငံရင်းနှီးမြှုပ်နှံကော်မရှင်</span>
                        </strong></p>
                </div>
                <div class="col-6">
                    <p class="mt-5 fw-bold text-end">BO27</p>
                </div>
            </div>
            <p class="mt-5 "><span class="en mr-5">Subject:</span><span class="mm mr-5">အကြောင်းအရာ။</span>
                <span class="en"><b>Applying for change of business operation system</b></span>
                <span class="mm"><b>လုပ်ငန်းဆောင်ရွက်မှုစနစ် ပြောင်းလဲခွင့်ပြုပါရန် လျှောက်ထားခြင်း</b></span>
            </p>
        </div>
        <form action="{{ route('submitChangeBusinessSystem') }}" id="myForm" class="formborder mt-5" method="post"
            enctype="multipart/form-data">
            @csrf
            <div class="row mt-3">
                <div class="col-md-6">
                    <label for=""><span class="en">Business System</span><span
                            class="mm">လုပ်ငန်းဆောင်ရွက်မှုစနစ်</span></label>
                    <select name="businessSystem" class="form-control mt-1" disabled>
                        @foreach ($businessSystem as $val)
                            <option value="{{ $val->id }}"
                                {{ $val->id == $profile->BusinessSystem ? 'selected' : '' }}>
                                {{ $val->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label for=""><span class="en">Change Business System </span><span
                            class="mm">ပြန်လည်ပြင်ဆင်လိုသည့် လုပ်ငန်းဆောင်ရွက်မှုစနစ်</span></label>
                    <select name="businessSystem" class="form-select mt-1" required>
                        @if ($profile->BusinessSystem == 1)
                            <option value="2">FOB</option>
                        @elseif($profile->BusinessSystem == 2)
                            <option value="1">CMP</option>
                        @elseif($profile->BusinessSystem == 3)
                            <option value="4">CKD</option>
                        @else
                            <option value="3">SKD</option>
                        @endif
                    </select>
                </div>
            </div>
            <div class="row mt-2">
                <div class="col-12 ">
                    <fieldset class="form-group">
                        <label class="required"><span class="mm">ပြောင်းလဲရသည့်အကြောင်းအရင်း </span><span class="en">Reason
                            </span></label>
                        <br />
                        <textarea class="form-control mt-1" name="reason" rows="4" required></textarea>
                    </fieldset>
                </div>
            </div>
            <div class="mt-3 text-primary">
                <input type="radio" name="changeType" id="cmp" value="cmp" class="form-check-input">
                <label for="cmp">
                    <span class="mm">CMP မှ FOB သို့ပြောင်းလဲခြင်း (သို့မဟုတ်) FOB မှ CMP သို့ ပြောင်းလဲခြင်း ဖြစ်ပါက</span>
                    <span class="en">In case of conversion from CMP to FOB (or conversion from FOB to CMP)</span>
                </label>
                <br><br>
                <input type="radio" name="changeType" id="skd" value="skd" class="form-check-input">
                <label for="skd">
                    <span class="mm"> SKD မှ CKD သို့ပြောင်းလဲခြင်း (သို့မဟုတ်) CKD မှ SKD သို့ ပြောင်းလဲခြင်း ဖြစ်ပါက</span>
                    <span class="en">In case of conversion from SKD to CKD (or conversion from CKD to SKD)</span>
                </label>
                <br><br>
            </div>
            <input type="checkbox" name="productChange" id="productChange">
            <label for="productChange" class="text-primary mb-3">
                <span class="en">Are there changes in products and raw materials due to changes in the operating system? </span>
                <span class="mm">လုပ်ငန်းဆောင်ရွက်သည့်စနစ် ပြောင်းလဲခြင်းကြောင့် ထုတ်ကုန်ပစ္စည်းနှင့်ကုန်ကြမ်းများပါ ပြောင်းလဲမှုရှိပါသလား။ </span>
            </label>
            <div id="productChangeAlert" class="d-none">
                <p class="text-danger">
                    <span class="mm">ထုတ်ကုန်တိုးနှင့် ကုန်ကြမ်းတိုးမြှင့်မည့် လျှောက်လွှာအားထပ်မံလျှောက်ထားရမည်ဖြစ်ပါသည်။</span>
                    <span class="en">The application that will increase the product and increase the raw material will have to be applied again.</span>
                    <a href="{{ route('amendProduct') }}">[Link]</a>
                </p>
            </div>
            <div class="my-3">
                <input type="checkbox" name="changeRatio" id="changeRatio" value="1">
                <label class="text-primary" for="changeRatio">
                    <span class="mm">လုပ်ငန်းဆောင်ရွက်သည့်စနစ် ပြောင်းလဲခြင်းကြောင့် ထုတ်ကုန်များ၏ ပြည်တွင်း/ပြည်ပရောင်းချသည့်ပုံစံပြောင်းလဲပါသလား။</span>
                    <span class="en">Has the way the products are sold domestically/externally changed due to the change in the operating system?</span>
                </label>
            </div>
            <div id="changeRatioDiv" class="d-none mt-2">
                <p class="text-danger">
                    <span class="mm">ထုတ်ကုန်များ၏ ပြည်တွင်း/ပြည်ပရောင်းချသည့်ပုံစံအား ပြင်ဆင်ရန် </span>
                    <span class="en">To prepare the internal/external sales model of the products </span>
                </p>
                <table class="table table-bordered hover cell-border data-table text-center" id="myTableProduct"
                    width="100%">
                    <thead>
                        <tr class="tr">
                            <th colspan="9"><span class="en">Product list</span><span
                                    class="mm">ထုတ်ကုန်ပစ္စည်းစာရင်း</span></th>
                        </tr>
                        <tr>
                            <th>#</th>
                            <th><span class="en">Product Name/ HS Code</span><span class="mm">ထုတ်ကုန်အမည်/ HS
                                    ကုတ်နံပါတ်</span></th>
                            <th><span class="en">Brand</span><span class="mm">ထုတ်ကုန်တံဆိပ်</span></th>
                            <th><span class="en">Export Country</span><span class="mm">တင်ပို့မည့်နိုင်ငံ</span>
                            </th>
                            <th><span class="en">Export Type</span><span class="mm">ရောင်းချမှုစနစ်</span></th>
                            <th><span class="en">Action</span><span class="mm">လုပ်ဆောင်ချက်</span></th>
                        </tr>
                    </thead>
                    <tbody id="productBody">

                    </tbody>
                </table>
            </div>
            <div class="row mt-3">
                <div class="col-md-6">
                    <label class="required" for=""><span class="en">Cover Letter (Reason Details) </span><span
                            class="mm">ကုမ္ပဏီတင်ပြစာ </span></label>
                    <input type="file" class="form-control mt-1" name="coverLetter" required accept=".pdf">
                </div>
                <div class="col-md-6">
                    <label class="required" for=""><span class="en">Board of Direcotrs' resolution </span><span
                            class="mm">ဒါရိုက်တာအဖွဲ့အစည်းအဝေးဆုံးဖြတ်ချက် </span></label>
                    <input type="file" class="form-control mt-1" name="bod" required accept=".pdf">
                </div>
                <div class="col-md-6 mt-3">
                    <label for=""><span class="en">MIC Permit </span><span
                            class="mm">ကော်မရှင်ခွင့်ပြုမိန့်(သို့)အတည်ပြုမိန့် </span></label>
                    <input type="file" class="form-control mt-1" name="permit" accept=".pdf">
                </div>
                <div class="col-md-6">
                    <label for="" class="mt-3"><span class="en">Contract (draft)</span><span
                            class="mm">စာချုပ်ချုပ်ဆိုထားခြင်းရှိပါက စာချုပ်မူကြမ်း</span><span
                            class="text-danger">(If any)</span></label>
                    <input type="file" class="form-control mt-1" name="draftContract" accept=".pdf">
                </div>
                <div class="col-md-6">
                    <label for="" class="mt-3"><span class="en">Raw Materials(Norm)</span><span
                            class="mm">ကုန်ကြမ်းအသုံးပြုမှုစံနှုန်း</span></label>
                    <input type="file" class="form-control mt-1" name="norm" accept=".pdf">
                </div>
                <div class="col-md-6">
                    <label for="" class="mt-3"><span class="en">List of Raw Materials by Yearly</span><span
                            class="mm">နှစ်စဉ်ကုန်ကြမ်းသုံးစွဲမှုစာရင်း</span></label>
                    <input type="file" class="form-control mt-1" name="yearlyRaw" accept=".pdf">
                </div>
            </div>
            <div id="changeRawDiv" class="d-none row">
                <div class="col-md-6">
                    <label for="" class="mt-3"><span class="en">Origin raw materials</span><span
                            class="mm">မူလကုန်ကြမ်းပစ္စည်းစာရင်း</span></label>
                    <input type="file" class="form-control mt-1" name="originRaw" accept=".pdf">
                </div>
                <div class="col-md-6">
                    <label for="" class="mt-3"><span class="en">List of Amended Raw Materials by
                            yearly</span><span class="mm">ပြောင်းလဲတင်သွင်းမည့် ကုန်ကြမ်းပစ္စည်းစာရင်း</span></label>
                    <input type="file" class="form-control mt-1" name="amendRaw" accept=".pdf">
                </div>
                <div class="col-md-6">
                    <label for="" class="mt-3"><span class="en">Origin Products</span><span
                            class="mm">မူလထုတ်ကုန်ပစ္စည်းစာရင်း</span></label>
                    <input type="file" class="form-control mt-1" name="originProduct" accept=".pdf">
                </div>
                <div class="col-md-6">
                    <label for="" class="mt-3"><span class="en">List of Amended Products</span><span
                            class="mm">ပြောင်းလဲမည့်ထုတ်ကုန်ပစ္စည်းစာရင်း</span></label>
                    <input type="file" class="form-control mt-1" name="productList" accept=".pdf">
                </div>
            </div>
            <div id="changeDiv" class="d-none mt-3 row">
                <div class="col-md-6 cmpDiv">
                    <label for=""><span class="en">Export Declaration of Products by CMP</span><span
                            class="mm">CMP စနစ်ဖြင့်ထုတ်လုပ်ထားသည့် ပစ္စည်းများကို ပြည်ပသို့တင်ပို့ထားသည့်
                            ပို့ကုန်ကြေညာလွှာ</span></label>
                    <input type="file" class="form-control mt-1" name="export" accept=".pdf">
                </div>
                <div class="col-md-6 skdDiv">
                    <label for=""><span class="en">Parts of Vehicle Imported by SKD</span><span
                            class="mm">SKD စနစ်သတ်မှတ်ချက်နှင့်အညီ ပြည်ပမှတင်သွင်းလာမည့် မော်တော်ယာဉ်အစိတ်အပိုင်း
                            အုပ်စုစာရင်း</span></label>
                    <input type="file" class="form-control mt-1" name="importedSKD" accept=".pdf">
                </div>
            </div>
            <div class="row mt-3">
                <small class="text-danger mt-2">
                    <span class="mm">ယခင်ပြင်ဆင်၊ ဖြည့်စွက်သည့်စာရှိပါက ဖိုင်တွဲရန်</span>
                    <span class="en">If there is a supplemental letter, attach it to the file</span>
                </small>
                <div class="col-md-6 p-3">
                    <div id="dynamic-attach-area2">
                        <label><span class="en">MIC Approve Letter</span><span
                                class="mm">ကော်မရှင်ခွင့်ပြုစာ</span></label>
                        <div class="d-flex">
                            <input type="file" class="form-control mt-1" accept="application/pdf" name="addatt[]"
                                accept=".pdf" />
                        </div>
                    </div>
                    <div class="mt-3 d-flex justify-content-center">
                        <button type="button" onclick="addDynamicAttach2()" id="dynamic-attach-add-more-btn2"
                            class="btn btn-sm btn-outline-green">+ Add More</button>
                    </div>
                </div>
                <hr class="mt-3">
                <div class=" d-flex justify-content-end">
                    <button class="btn btn-green me-2" id="btnSubmit" disabled>Submit</button>
                    <button onclick="history.back();" class="btn btn-outline-danger">Cancel</button>
                </div>
            </div>
        </form>
        <br><br>
        <!-- Product Modal -->
        <div class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" id="ProductModal" tabindex="-1" role="dialog" aria-labelledby="ProductModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document" style="min-width: 70%;">
                <div class="modal-content">
                    <div class="modal-header text-white" style="background-color: #00ab46;">
                        <h5 class="modal-title-product" id="exampleModalLabel">
                            <i class="fa fa-user-o" aria-hidden="true"></i><span
                                class="mm">ထုတ်ကုန်ပစ္စည်းစာရင်း</span><span class="en">The specific product(s) of
                                the investment </span>
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form method="post" id="productForm">
                        @csrf
                        <div class="modal-body row container">
                            <input type="hidden" name="id" id="product_id">
                            <div class="row mt-2">
                                <div class="col-md-6">
                                    <label class="modallabel">
                                        <span class="en">Product Name</span> <span class="mm">ထုတ်ကုန်ပစ္စည်းအမည်
                                        </span>
                                    </label>
                                    <input type="text" class="form-control Pdescription" name="Pdescription" disabled>
                                </div>
                                <div class="col-md-6">
                                    <label class="modallabel col-md-12 " style="padding:0px;"><span class="mm">HS
                                            ကုတ်နံပါတ်</span><span class="en">HS Code </span></label>
                                    <select class="form-control PhsCode_id" name="PhsCode_id" disabled
                                        autocomplete="off">
                                        <option value="">Select</option>
                                        @foreach ($hsCode as $code)
                                            <option class="code{{ $code->id }}" value="{{ $code->id }}">
                                            {{ $code->code }} | {{ $code->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="row mt-2">
                                <div class="col-md-6">
                                    <label class="modallabel col-md-6 " style="padding:0px;"><span
                                            class="mm">ထုတ်ကုန်တံဆိပ်</span><span class="en">Brand</span></label>
                                    <input type="text" class="form-control PBrand" name="brand" disabled
                                        min="0" step="any">
                                </div>
                                <div class="col-md-6">
                                    <label for="" class="modallabel col-md-12 " style="padding:0px;"><span
                                            class="mm">တင်ပို့မည့်နိုင်ငံ</span><span class="en">Export
                                            Country</span></label>
                                    <select class="selectpicker form-control countrySelect" multiple
                                        data-live-search="true" name="Pcountry[]" style="background:red;">
                                        @foreach ($countries as $country)
                                            <option id="productCountry{{ $country->id }}" value="{{ $country->id }}">
                                                {{ $country->CountryName }} </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="row mt-2">
                                <div class="col-md-6">
                                    <label class="modallabel col-md-12 " style="padding:0px;"><span
                                            class="mm">ရောင်းချမှုစနစ်</span><span class="en">Sale
                                            System</span></label>
                                    <select class="form-control exportType" name="exportType" autocomplete="off">
                                        <option value="">Select</option>
                                        @foreach ($formOfInvest as $val)
                                            <option value="{{ $val->id }}" class="en export{{ $val->id }}">
                                                {{ $val->ExportTypeEN }}</option>
                                            <option value="{{ $val->id }}" class="mm export{{ $val->id }}">
                                                {{ $val->ExportTypeMM }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="button" class="btn btn-success btnUpdateProduct">Update</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script type="text/javascript">
        $(document).ready(function() {
            $('.countrySelect').selectpicker();
        });
    </script>
    <script>
        var fetchProductRatio = "{{ route('fetchProductRatio') }}";
        var editProductRatio = "{{ route('editProductRatio') }}";
        var updateProductRatio = "{{ route('updateProductRatio') }}";

        $(document).ready(function() {
            $('input[name="changeType"]').click(function() {
                if ($("#cmp").prop("checked")) {
                    $('#changeDiv').removeClass('d-none');
                    $(".cmpDiv").removeClass('d-none');
                    $(".skdDiv").addClass('d-none');
                    $('#btnSubmit').removeAttr('disabled');
                } else {
                    $('#changeDiv').removeClass('d-none');
                    $(".cmpDiv").addClass('d-none');
                    $(".skdDiv").removeClass('d-none');
                    $('#btnSubmit').removeAttr('disabled');
                }
            });
            $('#productChange').change(function(event) {
                if ($('#productChange').is(':checked')) {
                    $('#productChangeAlert').removeClass('d-none');
                    $('#changeRawDiv').removeClass('d-none');
                } else {
                    $('#productChangeAlert').addClass('d-none');
                    $('#changeRawDiv').addClass('d-none');
                }
            });
            $('#changeRatio').change(function(event) {
                if ($('#changeRatio').is(':checked'))
                    $('#changeRatioDiv').removeClass('d-none');
                else
                    $('#changeRatioDiv').addClass('d-none');
            });
        });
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
    <script type="text/javascript" src="{{ asset('js/customJSFiles/amend/changeBusinessSystem.js') }}"></script>
@endsection
