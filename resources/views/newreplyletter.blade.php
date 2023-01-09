@extends('layouts.adminLayout')



@section('content')
    <!-- ---------------------------------------------------------------------------------------------------------------------------- -->
    <style>
        .tabcontent {
            padding: 6px 12px;
            border: 1px solid #ccc;
        }


        .button1 {
            background-color: blue;
            color: white;
        }

        .button2 {
            background-color: green;
            color: white;
        }

        .button3 {
            background-color: purple;
            color: white;
        }
    </style>
    <div class="container" style="margin-top: 100px;">
        <div id="NoteSheet" class="tabcontent">
            <h3 style="text-align:center;" class="mb-5">နိုင်ငံခြားသားကျွမ်းကျင်သူအလုပ်ခန့်အပ်မှုဆိုင်ရာအကျဉ်းချုပ်စာရင်း
            </h3>

            <div class="d-xl-flex justify-content-between align-items-start">
                <p class="mt-2 mb-2 ml-2">၁။ ခန့်အပ်မည့်ဝန်ထမ်းစုစုပေါင်း - </p>
            </div>

            <div class="d-xl-flex justify-content-between align-items-start">
                <p class="mt-2 mb-1 ml-2">၂။ ခန့်အပ်မည့်ဝန်ထမ်းဆိုင်ရာအချက်အလက်များ - </p>
            </div>

            <div class="container">



                <!-- <p class="mt-4" style="font-weight: bold;">စိစစ်တင်ပြချက်</p> -->

                <div class="row mt-3">
                    <table class="table table-bordered table-responsive" id="TableHeader" style="text-align: center;">
                        <thea style="vertical-align:middle;">
                            <tr>
                                <th>စဉ်</th>
                                <th>ခန့်အပ်မည့်ဝန်ထမ်းအမည်</th>
                                <th>နိုင်ငံသား</th>
                                <th>နိုင်ငံသားလက်မှတ်အမှတ်နှင့်သက်တမ်းကုန်ဆုံးမည့်ရက်စွဲ</th>
                                <th>(မြန်မာနိုင်ငံသို့ရောက်ရှိနေပြီးပါက)ရောက်ရှိသည့်ရက်စွဲ</th>
                                <th>ပညာအရည်အချင်း(ဘွဲံ့အမည်)</th>
                                <th>ခန့်ထားမည့်ကာလ</th>
                                <th>ခန့်အပ်မည့်ရာထူး</th>
                            </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>(က)</td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <td>(ခ)</td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <td>(ဂ)</td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <td>(ဃ)</td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                </tr>
                            </tbody>
                    </table>
                </div>
                <br>

                <div class="d-xl-flex justify-content-between align-items-start">
                    <p class="mt-2 mb-1 ml-2">၃။ ဝန်ထမ်းခန့်ထားပြီးစီးမှုနှိုင်းယှဉ်ဖော်ပြချက် - </p>
                </div>

                <div class="row mt-3">
                    <table class="table table-bordered table-responsive" id="TableHeader" style="text-align: center;">
                        <thea style="vertical-align:middle;">
                            <tr>
                                <th></th>
                                <th>အဆိုပြုချက်ပါအရေအတွက်</th>
                                <th>ထပ်မံတိုးမြှင့်ခွင့်ပြုထားသည့်အရေအတွက်</th>
                                <th>ခန့်အပ်ပြီးအရေအတွက်</th>
                                <th>ခန့်အပ်ရန်ကျန်အရေအတွက်</th>
                            </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>ပြည်တွင်းဝန်ထမ်း</td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <td>ပြည်ပဝန်ထမ်း</td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                </tr>
                            </tbody>
                    </table>
                </div>
                <br>
                <div class="d-xl-flex justify-content-between align-items-start">
                    <p class="mt-2 mb-1 ml-2">၄။ ခန့်အပ်ပြီးနိုင်ငံခြားသားကျွမ်းကျင်သူဆိုင်ရာအချက်အလက်များ - </p>
                </div>

                <div class="row mt-3">
                    <table class="table table-bordered table-responsive" id="TableHeader" style="text-align: center;">
                        <thea style="vertical-align:middle;">
                            <tr>
                                <th></th>
                                <th>အဆိုပြုချက်ပါအရေအတွက်</th>
                                <th>ထပ်မံတိုးမြှင့်ခွင့်ပြုထားသည့်အရေအတွက်</th>
                                <th>ခန့်အပ်ပြီးအရေအတွက်</th>
                                <th>ခန့်အပ်ရန်ကျန်အရေအတွက်</th>
                            </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>ပြည်တွင်းဝန်ထမ်း</td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <td>ပြည်ပဝန်ထမ်း</td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                </tr>
                            </tbody>
                    </table>
                </div>

                <br>

                <div class="d-xl-flex justify-content-between align-items-start">
                    <p class="mt-2 mb-3 ml-2">၅။ အစားထိုးခြင်း / တိုးမြှင့်ခြင်းဖြစ်ပါက အကြောင်းအရင်းဖော်ပြချက် - </p>
                </div>

                <div class="d-xl-flex justify-content-between align-items-start">
                    <p class="mt-2 mb-2 ml-2">၆။ နှုတ်ထွက်သွားသူ၏ကော်မရှင် ခန့်ထားစာ/နှုတ်ထွက်စာ/လေယာဉ်လက်မှတ်
                        ပူးတွဲတင်ပြရန် - </p>
                </div>

                <div class="container mt-4">
                    <div class="row mb-2">
                        <div class="col-md-2">
                            <label for="">(က) ခန့်ထားစာ</label>
                        </div>
                        <div class="col-md-4">
                            <input type="file" class="form-control" name="" id="">
                        </div>
                    </div>

                    <div class="row  mb-2">
                        <div class="col-md-2">
                            <label for="">(ခ) နှုတ်ထွက်စာ</label>
                        </div>
                        <div class="col-md-4">
                            <input type="file" class="form-control" name="" id="">
                        </div>
                    </div>

                    <div class="row  mb-2">
                        <div class="col-md-2">
                            <label for="">(ဂ) လေယာဉ်လက်မှတ်</label>
                        </div>
                        <div class="col-md-4">
                            <input type="file" class="form-control" name="" id="">
                        </div>
                    </div>

                </div>

                <br>

                <div class="d-xl-flex justify-content-between align-items-start">
                    <p class="mt-2 mb-3 ml-2">စိစစ်ချက်များ - </p>
                </div>

                <div class="container">
                    <form action="#">
                        <input type="checkbox" id="check1" name="check1" value="1" class="mb-3">
                        <label for="check1" class="mb-3">၁။
                            မြန်မာနိုင်ငံသို့ရောက်ရှိပြီးသတ်မှတ်ကာလအတွင်းလျှောက်ထားခြင်းဖြစ်ပါသည်။</label><br>

                        <input type="checkbox" id="check2" name="check2" value="2" class="mb-3">
                        <label for="check2" class="mb-3">၂။ အဆိုပြုချက်ကျော်လွန်ခြင်းမရှိပါ။</label><br>

                        <input type="checkbox" id="check3" name="check3" value="3" class="mb-3">
                        <label for="check3" class="mb-3">၃။ ဘွဲ့လက်မှတ် သို့မဟုတ် ကျွမ်းကျင်မှုအထောက်အထား
                            တင်ပြနိုင်ပါသည်။</label><br>

                        <input type="checkbox" id="check3" name="check3" value="3" class="mb-3">
                        <label for="check3" class="mb-3">၄။ ယခင်ကော်မရှင်ခန့်ထားခွင့်ရရှိထားသူဖြစ်ပါသည်။</label><br>

                        <input type="checkbox" id="check3" name="check3" value="3" class="mb-3">
                        <label for="check3" class="mb-3">၅။
                            ကော်မရှင်ခွင့်ပြုမိန့်စက်ရုံမှပြောင်းရွှေ့လာသူဖြစ်ပါသည်။</label><br>

                        <input type="checkbox" id="check3" name="check3" value="3" class="mb-3">
                        <label for="check3" class="mb-3">၆။ သတ်မှတ်ဝန်ဆောင်ခသွင်းထားပြီးဖြစ်ပါသည်။</label><br>

                        <input type="checkbox" id="check3" name="check3" value="3" class="mb-3">
                        <label for="check3" class="mb-3">၇။ ပူးတွဲတင်ပြရမည့်အချက်များပြည့်စုံပါသည်။</label><br>

                        <input type="checkbox" id="check3" name="check3" value="3" class="mb-3">
                        <label for="check3" class="mb-3">၈။ မြန်မာနိုင်ငံရင်းနှီးမြှုပ်နှံမှုဥပဒေပုဒ်မ ၅၁(က) အရ ၆လ
                            ခန့်ထားခွင့်ပြုနိုင်ပါသည်။</label><br>
                    </form>
                </div>
                <br>
                <div class="mt-2">
                    <button class="btn button1">တင်ပြမည်</button>
                    <button class="btn button2">ခွင့်ပြုမည်</button>
                    <button class="btn button3">ပြန်ချမည်</button>
                </div>
            </div>
        </div>
    </div>

    <!-- ------------------------------------------------------------------------------------------------------------------------------ -->
@endsection

@section('scriptsAdmin')
@endsection
