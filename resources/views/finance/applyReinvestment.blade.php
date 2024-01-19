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
                    <p class="my-5 "><span class="mm">သို့</span><span class="en">To </span> <strong> <br /><br />
                            &nbsp; &nbsp; &nbsp; &nbsp;<span class="mm "> ဥက္ကဋ္ဌ</span> <span class="en">Chairman
                            </span> <br /> &nbsp; &nbsp; &nbsp; &nbsp;<span class="en"> Myanmar Investment
                                Commission</span><span class="mm ">မြန်မာနိုင်ငံရင်းနှီးမြှုပ်နှံကော်မရှင်</span>
                        </strong></p>
                </div>
                <div class="col-6">
                    <p class="my-5 text-end fw-bold">IC2</p>
                </div>
            </div>

            <p class="mt-4 "><span class="en mr-5">Subject:</span><span class="mm mr-5">အကြောင်းအရာ။</span>
                <span class="en"><b>Apply reinvestment amount</b></span>
                <span class="mm"><b>ပြန်လည်ရင်းနှီးမြှုပ်နှံခွင့်ပြုပါရန် တင်ပြခြင်း</b></span>
            </p>
        </div>
        <form action="{{ route('submitReinvestment') }}" enctype="multipart/form-data" method="POST">
            @csrf
            <div class="my-5 tabcontent">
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
                <div class="row">
                    <div class="col-6">
                        <label class="required"><span class="en">Budget Year </span><span class="mm">အမြတ်ငွေရရှိခဲ့သည့်
                                ဘဏ္ဍာနှစ် </span></label>
                        <input type="text" name="budgetYear" class="form-control budgetYear mt-1"
                            placeholder="2018-2019" required="">
                        <small class="text-danger">
                            <span class="mm">ဥပမာ။ </span>
                            <span class="en">Example:</span> 2018-2019
                        </small>
                    </div>
                    <div class="col-6">
                        <label class="required"><span class="en">Reinvestment Budget Year </span><span
                                class="mm">ပြန်လည်ရင်းနှီးမြှုပ်နှံမည့် ဘဏ္ဍာနှစ် </span></label>
                        <input type="text" name="reinvestYear" class="form-control reinvestYear mt-1"
                            placeholder="2018-2020" required="">
                        <small class="text-danger">
                            <span class="mm">ဥပမာ။ </span>
                            <span class="en" >Example: </span>2019-2020
                        </small>
                    </div>
                </div>
                <div class="row mt-2">
                    <div class="col-4">
                        <label class="required"><span class="en">Reinvestment Period(From) </span><span
                                class="mm">ပြန်လည်ရင်းနှီးမြှုပ်နှံမည့် ဘဏ္ဍာနှစ်(မှ) </span></label>
                        <input type="date" name="fromDate" class="form-control fromDate mt-1" required="">
                    </div>
                    <div class="col-4">
                        <label class="required"><span class="en">Reinvestment Period(To) </span><span
                                class="mm">ပြန်လည်ရင်းနှီးမြှုပ်နှံမည့် ဘဏ္ဍာနှစ်(အထိ) </span></label>
                        <input type="date" name="toDate" class="form-control toDate mt-1" required="">
                    </div>
                    <div class="col-4">
                        <label class="required"><span class="en">Reinvestment Profit </span><span
                                class="mm">ပြန်လည်ရင်းနှီးမြှုပ်နှံမည့် အမြတ်ငွေ </span></label>
                        <input type="number" name="profit" class="form-control profit mt-1" min="0" step="0.01" required="">
                    </div>
                </div>
                <div class="mt-3">
                    <label class="text-danger mb-2">
                        <span class="mm">မြန်မာနိုင်ငံရင်းနှီးမြှုပ်နှံမှုဥပဒေပုဒ်မ ၇၈ အရ ဝင်ငွေခွန်ကင်းလွတ်ခွင့်လျှောက်ထားလိုပါသလား။</span>
                        <span class="en">Do you want to apply for income tax exemption under Section 78 of the Myanmar Investment Law?</span>
                    </label><br>
                    <div class="form-check form-check-inline ms-2">
                        <input class="form-check-input" type="radio" name="reinvestTaxExempt" id="taxYes"
                            value="1">
                        <label class="form-check-label" for="taxYes"> Yes </label>
                    </div>
                    <div class="form-check form-check-inline ms-2">
                        <input class="form-check-input" type="radio" name="reinvestTaxExempt" id="taxNo"
                            value="0" checked>
                        <label class="form-check-label" for="taxNo"> No </label>
                    </div>
                </div>
                <h5 class="my-4"><span class="en">Attachments</span><span
                        class="mm">လိုအပ်သောဖိုင်များတွဲရန်</span></h5>
                <div class="row mt-4">
                    <div class="col-md-6">
                        <label for="" class="required"><span class="en">Cover letter (Completely written application
                                ) </span><span class="mm">ကုမ္ပဏီ၏တင်ပြစာ (ပြန်လည်ရင်းနှီးမြှုပ်နှံလိုသော အကြောင်းအရာအား
                                တင်ပြရန်) </span></label>
                        <input type="file" class="form-control mt-1" name="coverLetter" accept="application/pdf" required="">
                    </div>
                    <div class="col-md-6">
                        <label for="" class="required"><span class="en">Audit Report </span><span
                                class="mm">အမြတ်ရရှိခဲ့သည့်နှစ်၏ အစီရင်ခံစာ </span></label>
                        <input type="file" class="form-control mt-1" name="auditReport" accept="application/pdf" required="">
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col-md-6">
                        <label for="" class="required"><span class="en">Evidence of yearly tax incentive report </span><span
                                class="mm">နှစ်အလိုက်အခွန်ကင်းရှင်းကြောင်း အထောက်အထား </span></label>
                        <input type="file" class="form-control mt-1" name="taxincentive" accept="application/pdf" required="">
                    </div>
                    <div class="col-md-6">
                        <label for="" class="required"><span class="en">Evidence of profit report (If any) </span><span
                                class="mm">အမြတ်ငွေရရှိခြင်းအတွက် ရှင်းလင်းချက်ဇယား (လိုအပ်ပါက) </span></label>
                        <input type="file" class="form-control mt-1" name="evidenceOfinv" accept="application/pdf" required="">
                    </div>
                </div>
                <div class="row mt-3 d-none" id="taxExemptDiv">
                    <div class="col-md-6">
                        <label for="" class="required"><span class="en"> Form 6 </span><span
                                class="mm">လျှောက်ထားလွှာပုံစံ(၆) </span></label>
                        <input type="file" class="form-control mt-1" name="form6Att" id="form6Attach"
                            accept="application/pdf">
                        <small><span style="color:red;"><span class="en">(eg Form6 according to investment law
                                    78(a))</span><span class="mm">လျှောက်ထားလွှာပုံစံ(၆)
                                    (မြန်မာနိုင်ငံရင်းနှီးမြှုပ်နှံမှု ဥပဒေပုဒ်မ ၇၈(က)အရ ဝင်ငွေခွန်ကင်းလွတ် သို့မဟုတ်
                                    သက်သာခွင့် တင်ပြလျှောက်ထားမည်ဆိုပါက)</span></span></small>
                    </div>
                </div>
                <hr>
                <div class="d-flex justify-content-end mt-4">
                    <button class="btn btn-green me-2">Submit</button>
                    <a href="{{ route('applyForms') }}" class="btn btn-outline-danger">Cancel</a>
                </div>
            </div>
        </form>
        <br>
    </div>

    <script type="text/javascript">
        $('input[name="reinvestTaxExempt"]').click(function() {
            if ($("#taxYes").is(":checked")) {
                $('#taxExemptDiv').removeClass('d-none');
                $('#form6Attach').attr('required', true);
            } else {
                $('#taxExemptDiv').addClass('d-none');
                $('#form6Attach').removeAttr('required');
            }
        });
    </script>
@endsection
