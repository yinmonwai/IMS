@extends('layouts.adminLayout')



@section('content')
    <!-- ---------------------------------------------------------------------------------------------------------------------------- -->
    <style>
        .tabcontent {
            padding: 6px 12px;
            border: 1px solid black;
        }
    </style>
    <div class="container" style="margin-top: 100px;">

        <div id="NoteSheet" class="tabcontent">
            <div class="container">
                <div class="row">
                    <div class="col-md-3 col-sm-2">
                        <img src="images/MIC-Logo.png" height="200">
                    </div>
                    <div class="col-md-6 text-center col-sm-7 mt-5" style="font-size: 17px;">
                        <p style="font-size: 25px;">Myanmar Investment Commission</p><br>
                        <p style="font-size: 25px;">မြန်မာနိုင်ငံရင်းနှီးမြှုပ်နှံမှုကော်မရှင်</p>
                    </div>
                    <div class="col-md-3 mr-3 col-sm-2">
                        <p style="font-size: 20px; margin-top:50px;"> Proposal Amendment </p>
                    </div>
                </div>
                <hr class="mt-5">
                <div class="row">
                    <div class="col-md-12">
                        <table class="table table-inverse table-responsive table-bordered">
                            <tbody>
                                <tr>
                                    <td>၁။</td>
                                    <td>ခွင့်ပြုစာအမှတ်</td>
                                    <td>မရက-၉/န-ထွေ/၂၀၂၁(၀၀၀၁)(မ/န သည် Form of Invest ပေါ်မူတည်၍ပြောင်း)</td>
                                </tr>
                                <tr>
                                    <td>၂။</td>
                                    <td>ခွင့်ပြုရက်စွဲ</td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <td>၃။</td>
                                    <td>ရည်ညွှန်းချက်</td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <td>၄။</td>
                                    <td>ကုမ္ပဏီအမည်</td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <td>၅။</td>
                                    <td>ခွင့်ပြုမိန့်/အတည်ပြုမိန့်<br>အမှတ် နှင့်ရက်စွဲ</td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <td>၆။</td>
                                    <td>ရင်းနှီးမြှုပ်နှံမှုပုံစံ</td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <td>၇။</td>
                                    <td>လုပ်ငန်းတည်နေရာ</td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <td>၈။</td>
                                    <td>လုပ်ငန်းအမျိုးအစား</td>
                                    <td></td>
                                </tr>

                            </tbody>
                        </table>
                    </div>
                </div>
                <div>
                    <p>၉။ အောက်ပါအတိုင်း ခွင့်ပြုပါသည် - </p>

                    <table class="table table-inverse table-responsive table-bordered">
                        <thead>
                            <tr>
                                <th>အကြောင်းအရာ</th>
                                <th>မူလ</th>
                                <th>တိုးမြှင့်/ပြင်ဆင်ချက်</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>အဆိုပြုချက်ပါ အကြောင်းအရာ</td>
                                <td>.....</td>
                                <td>.....</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div>
                    <p>၁၀။ ညွှန်ကြားချက်ပေးလိုသည်များကို ဖြည့်စွက်ရမည် အပိုဒ်ဖြစ်ပါသည်။</p>
                    <textarea name="" id="" cols="50" rows="3"></textarea>
                </div>
                <p style="color: red;">မှတ်ချက် ။ ပထမအကြိမ်ပြင်ဆင်ခွင့်တင်ပြခြင်းဖြစ်ပါက နောက်ဆုံးပြင်ဆင်ချက်နေရာတွင်
                    အဆိုပြုချက်ပါ အခြေအနေကို ဖြည့်သွင်းရမည်ဖြစ်ပါသည်။</p>



                <div class="my-5">
                    <div class="row mt-3">
                        <div class="col">

                        </div>
                        <div class="col-md-4">
                            <img src="images/tah_sign.jpg" width="100">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col">

                        </div>
                        <div class="col-md-4">
                            <span>ဥက္ကဋ္ဌ(ကိုယ်စား)</span>

                        </div>
                    </div>

                    <div class="row">
                        <div class="col">

                        </div>
                        <div class="col-md-4">
                            <span>(သန့်စင်လွင်၊ အတွင်းရေးမှူး)</span>
                        </div>
                    </div>
                </div>






            </div>
        </div>
    </div>

    <!-- ------------------------------------------------------------------------------------------------------------------------------ -->
@endsection

@section('scriptsAdmin')
@endsection
