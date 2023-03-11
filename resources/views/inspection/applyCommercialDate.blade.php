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
                    <p class="my-5 fw-bold text-end">BO18</p>
                </div>
            </div>
            <p class="mt-4 "><span class="en mr-5">Subject:</span><span class="mm mr-5">အကြောင်းအရာ။</span>
                <span class="en"><b>Apply Commercial Date</b></span>
                <span class="mm"><b>စီးပွားဖြစ်စတင်ဆောင်ရွက်သည့်နေ့အား သတ်မှတ်ပေးပါရန်နှင့်
                        ဝင်ငွေခွန်ကင်းလွတ်ခွင့်ပြုပါရန် တင်ပြခြင်း</b></span>
            </p>
            <p class="mt-3 fst-italic en">We hereby request for a letter of approval by the Myanmar Investment Commission
                (MIC) to define commercial date.</p>
            <p class="mt-3 fst-italic mm">စီးပွားဖြစ်စတင်ဆောင်ရွက်သည့်နေ့အား သတ်မှတ်ပေးပါရန်နှင့်
                ဝင်ငွေခွန်ကင်းလွတ်ခွင့်ပြုပါရန် တင်ပြအပ်ပါသည်။</p>
        </div>
        <form action="{{ route('submitCommercialDate') }}" enctype="multipart/form-data" method="POST">
            @csrf
            <div class="my-5 tabcontent">
                <h4>
                    <span class="en">Commercial Date Form</span>
                    <span class="mm">ကုန်သွယ်လုပ်ငန်းခွန်ရက်စွဲပုံစံ</span>
                </h4>
                <hr>
                <div class="row">
                    <div class="col-md-6">
                        <label class="required" for=""><span class="en">Date </span><span class="mm">ရက်စွဲ </span></label>
                        <input type="date" required class="form-control mt-1" name="commercialDate">
                    </div>
                </div>
                <div class="row mt-2">
                    <div>
                        <label class="required" for=""><span class="en">Reason </span><span
                                class="mm">အကြောင်းအရာ </span></label>
                        <textarea name="reason" required id="" cols="30" rows="3" class="form-control mt-1"></textarea>
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col-md-6">
                        <label class="required" for="">
                            <span class="en">Cover letter (Completely written application) </span>
                            <span class="mm">ကုမ္ပဏီ၏တင်ပြစာ ( ပြည့်စုံစွာရေးသားဖော်ပြထားသော လျှောက်လွှာ) </span>
                        </label>
                        <input required type="file" class="form-control mt-1" name="coverLetter">
                    </div>
                    <div class="col-md-6">
                        <label class="required" for="">
                            <span class="en">Form 14 (Submission of commercial operation Date) </span>
                            <span class="mm">လျှောက်ထားလွှာပုံစံ (၁၄) (စီးပွားဖြစ်စတင်ဆောင်ရွက်သည့်နေ့ရက် တင်ပြခြင်း) </span>
                        </label>
                        <input required type="file" class="form-control mt-1" name="form14Att">
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="col-md-6">
                        <label for=""><span class="en">Form-6 </span><span class="mm">ပုံစံ -၆
                            </span></label>
                        <input type="file" class="form-control mt-1" name="form6Att">
                        <small>
                            <span style="color:red;">
                                <span class="en">(If the permit / Endorsement is obtained under the Myanmar Investment Law ) and payment received</span>
                                <span class="mm">(ခွင့်ပြုမိန့်/ အတည်ပြုမိန့်သည် မြန်မာနိုင်ငံ ရင်းနှီးမြှုပ်နှံမှုဥပဒေအရ ရယူထားရှိသည်ဆိုပါက)</span>
                            </span>
                        </small>
                    </div>
                    <div class="col-md-6">
                        <label class="required" for="">
                            <span class="en">BOD Resolution </span>
                            <span class="mm">ဒါရိုက်တာအစည်းအဝေးဆုံးဖြတ်ချက် </span>
                        </label>
                        <input type="file" required class="form-control mt-1" name="bod">
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="col-md-6">
                        <label class="required" for="">
                            <span class="en"> License , Permit and approval of Relevant ministries </span>
                            <span class="mm">သက်ဆိုင်ရာဝန်ကြီးဌာနများ၏ လိုင်စင်/ပါမစ်ကဲ့သို့သော လုပ်ငန်းခွင့်ပြုချက် </span>
                        </label>
                        <input required type="file" class="form-control mt-1" name="permitAtt">
                        <small>
                            <span style="color:red;">
                                <span class="en">( eg Hotel Licenses, logging Licenses, Private Industrial Licenses) *</span>
                                <span class="mm">(သစ်လုပ်ငန်း - သစ်ထုတ်လုပ်မှုလိုင်စင် ၊ ပုဂ္ဂလိက စက်မှုလိုင်စင်၊ ဟိုတယ်လုပ်ငန်းလိုင်စင်) *</span>
                            </span>
                        </small>
                    </div>
                    <div class="col-md-6">
                        <label class="required" for="">
                            <span class="en">Permitted machinery List , Imported machinery List, Remaining List to be imported. </span>
                            <span class="mm">မူလတင်သွင်းခွင့်ပြုစာရင်း ၊ တင်သွင်းပြီးစာရင်း နှင့် တင်သွင်းရန်ကျန်စာရင်းများ နှိုင်းယှဉ်မှုဇယား </span>
                        </label>
                        <input type="file" required class="form-control mt-1" name="permittedListAtt">
                    </div>
                </div>
                <hr>
                <div class="d-flex justify-content-end mt-4">
                    <button class="btn btn-green me-2">Submit</button>
                    <button onclick="history.back()" class="btn btn-outline-danger">Cancel</button>
                </div>
            </div>
        </form>
        <br>
    </div>
@endsection
