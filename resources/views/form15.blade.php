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

    <span class="eng"></span><span class="mm"></span>

    <div class="container">
        <div class="mb-5 tabcontent">
            <h1 style="text-align:center;font-size:1.5rem;"><span class="eng">Letter of Notification for Sub-lease Land or
                    Buildings</span><span class="mm">မြေ / အဆောက်အအုံအား တဆင့်ငှားရမ်းထားကြောင်း အကြောင်းကြားခြင်း</span>
            </h1>
            <hr>
            <div class="tabcontent">
                <p style="font-weight:bold;"><span class="eng">Investor who make sub-lease land or buildings</span><span
                        class="mm">တစ်ဆင့်ငှားရမ်းထားသည့် ရင်းနှီးမြုပ်နှံသူအမည်</span></p>
                <div class="row my-1">

                    <div class="col-md-6">
                        <label for=""><span class="eng">Name</span><span class="mm">အမည်</span></label>
                        <input type="text" class="form-control mt-1">
                    </div>
                    <div class="col-md-6">
                        <label for=""><span class="eng">Father’s Name </span><span
                                class="mm">အဖအမည်</span></label>
                        <input type="text" class="form-control mt-1">
                    </div>
                </div>

                <div class="row my-1">
                    <div class="col-md-6">
                        <label for=""><span class="eng">National Registration Card No</span><span
                                class="mm">နိုင်ငံသားစိစစ်ရေးကတ်အမှတ်</span></label>
                        <input type="text" class="form-control mt-1">
                    </div>
                    <div class="col-md-6">
                        <label for=""><span class="eng">Passport No</span><span
                                class="mm">နိုင်ငံကူးလက်မှတ်အမှတ်</span> </label>
                        <input type="text" class="form-control mt-1">
                    </div>
                </div>

                <div class="row my-1">
                    <div class="col-md-12">
                        <label for=""><span class="eng">Address</span><span
                                class="mm">နေရပ်လိပ်စာ</span></label>
                        <textarea name="" id="" cols="30" rows="2" class="form-control mt-1"></textarea>
                    </div>
                </div>

                <div class="row my-1">
                    <div class="col-md-6">
                        <label for=""><span class="eng">Citizenship</span><span
                                class="mm">နိုင်ငံသား</span></label>
                        <input type="text" class="form-control mt-1">
                    </div>
                    <div class="col-md-6">
                        <label for=""><span class="eng">Phone /Fax</span><span class="mm">တယ်လီဖုန်း /
                                ဖက်စ်</span></label>
                        <input type="text" class="form-control mt-1">
                    </div>
                </div>

                <div class="row my-1">
                    <div class="col-md-6">
                        <label for=""><span class="eng">E-mail Address</span><span
                                class="mm">အီးမေးလ်လိပ်စာ</span> </label>
                        <input type="email" class="form-control mt-1">
                    </div>
                    <div class="col-md-6">
                        <label for=""><span class="eng">Name of Parent Company</span><span
                                class="mm">ပင်မကုမ္ပဏီအမည်</span> </label>
                        <input type="email" class="form-control mt-1">
                    </div>
                </div>

                <div class="row my-1">
                    <div class="col-md-12">
                        <label for=""><span class="eng">Type of Investment Business</span><span
                                class="mm">ရင်းနှီးမြှုပ်နှံမှုဆောင်ရွက်လျက်ရှိသည့်လုပ်ငန်းအမျိုးအစား</span> </label>
                        <input type="text" class="form-control mt-1">
                    </div>
                </div>

                <div class="row my-1">
                    <div class="col-md-12">
                        <label for=""><span class="eng">Address of Parent Company</span><span
                                class="mm">ပင်မကုမ္ပဏီ တည်ရှိရာလိပ်စာ</span></label>
                        <textarea name="" id="" cols="30" rows="2" class="form-control mt-1"></textarea>
                    </div>
                </div>
            </div>

            <div class="tabcontent mt-1">
                <p style="font-weight:bold;"><span class="eng">Particulars Relating to Owner of Land /
                        Building(s)</span><span class="mm">မြေ / အဆောက်အအုံ၏
                        ပိုင်ရှင်နှင့်စပ်လျဥ်းသောအချက်အလက်များ</span></p>
                <div class="row my-1">
                    <div class="col-md-6">
                        <label for=""><span class="eng">Name of owner/Organization</span><span
                                class="mm">ပိုင်ရှင်အမည်/အဖွဲ့အစည်း</span></label>
                        <input type="email" class="form-control mt-1">
                    </div>
                    <div class="col-md-6">
                        <label for=""><span class="eng">Type of Land</span><span
                                class="mm">မြေအမျိုးအစား</span> </label>
                        <input type="text" class="form-control mt-1">
                    </div>
                </div>

                <div class="row my-1">
                    <div class="col-md-12">
                        <label for=""><span class="eng">Initial Period Permitted to Use the Land (Validity of
                                Land Grant)</span><span class="mm">မူလမြေအသုံးပြုခွင့်ရရှိထားသောကာလ
                                (မြေငှားဂရမ်သက်တမ်း)</span> </label>
                        <input type="text" class="form-control mt-1">
                    </div>
                </div>
            </div>

            <div class="tabcontent mt-1">
                <p style="font-weight:bold;"><span class="eng">Lessor</span><span class="mm">အငှားချထားသူ</span>
                </p>
                <div class="row my-1">
                    <div class="col-md-6">
                        <label for=""><span class="eng">Name / Company’s Name/ Department/
                                Organization</span><span class="mm">အမည်/ကုမ္ပဏီအမည်/ငှာန/အဖွဲ့အစည်း</span></label>
                        <input type="email" class="form-control mt-1">
                    </div>
                    <div class="col-md-6">
                        <label for=""><span class="eng">National Registration Card No</span><span
                                class="mm">နိုင်ငံသားစိစစ်ရေးကတ်အမှတ်</span> </label>
                        <input type="text" class="form-control mt-1">
                    </div>
                </div>

                <div class="row my-1">
                    <div class="col-md-12">
                        <label for=""><span class="eng">Address</span><span class="mm">နေရပ်လိပ်စာ</span>
                        </label>
                        <textarea name="" id="" cols="30" rows="2" class="form-control mt-1"></textarea>
                    </div>
                </div>
            </div>

            <div class="tabcontent mt-1">
                <p style="font-weight:bold;"><span class="eng">Particulars of the Proposed Sub-lease Land</span><span
                        class="mm">တစ်ဆင့်ငှားရမ်းသည့်မြေနှင့်စပ်လျဥ်းသည့်အချက်အလက်များ</span></p>

                <div class="row my-1">
                    <div class="col-md-6">
                        <label for=""><span class="eng">Area of Land </span><span
                                class="mm">မြေဧရိယာအကျယ်အဝန်း</span></label>
                        <input type="text" class="form-control mt-1">
                    </div>

                    <div class="col-md-6">
                        <label for=""><span class="eng">Size and Number of Building (s)</span><span
                                class="mm">အဆောက်အအုံအရွယ်အစား / အရေအတွက်</span> </label>
                        <input type="text" class="form-control mt-1">
                    </div>
                </div>

                <div class="row my-1">
                    <div class="col-md-6">
                        <label for=""><span class="eng"> Value of Building</span><span
                                class="mm">အဆောက်အအုံတန်ဖိုး (ခန့်မှန်း)</span> </label>
                        <input type="text" class="form-control mt-1">
                    </div>

                    <div class="col-md-6">
                        <label for=""><span class="eng">Permitted period to use the land </span><span
                                class="mm">မြေ / အဆောက်အအုံ အသုံးပြုခွင့်သက်တမ်း</span> </label>
                        <input type="text" class="form-control mt-1">
                    </div>
                </div>

                <div class="row my-1">
                    <div class="col-md-12">
                        <label for=""> <span class="eng">Location (Ward, Township, State /Region)</span><span
                                class="mm">တည်နေရာ (ရပ်ကွက်၊ မြို့နယ်၊ ပြည်နယ်/ တိုင်းဒေသကြီး)</span></label>
                        <textarea name="" id="" cols="30" rows="2" class="form-control mt-1"></textarea>
                    </div>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-12">
                    <label for=""><span class="eng">Land / Building(s) Lease Rate (per square meter per
                            year)</span><span class="mm">မြေ/ အဆောက်အအုံ ငှားရမ်းခနှုန်း
                            (တစ်နှစ်လျှင်တစ်စတုရန်းမီးတာအတွက်)</span></label>
                    <textarea name="" id="" cols="30" rows="2" class="form-control mt-1"></textarea>
                </div>
            </div>

            <div class="row my-1">
                <div class="col-md-12">
                    <label for=""><span class="eng">Land Use Premium – ( LUP )Rate per Acre</span><span
                            class="mm">မြေအသုံးချမှုပရီမီယံကြေး (Land Use Perminum- LUP)</span></label>
                    <textarea name="" id="" cols="30" rows="2" class="form-control mt-1"></textarea>
                </div>
            </div>

            <hr>
            <div class="d-flex justify-content-end mt-4">
                <button type="submit" class="btn btn-green me-2">Submit</button>
                <a href="" class="btn btn-outline-danger">Cancel</a>
            </div>
        </div>

    </div>
    <br>
@endsection
