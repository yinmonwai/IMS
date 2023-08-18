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

        .deletebutton {
            width: 100px;
            background-color: red;
            color: white;
            border: none;
            margin-bottom: 5px;
        }
    </style>
    <div class="container" style="margin-top: 100px;">

        <div id="NoteSheet" class="tabcontent">
            <div class="d-xl-flex justify-content-between align-items-start">
                <p class="mt-3 mb-2 ml-2">ရုံးတွင်းစာအကျဉ်းချုပ် <br>သို့မဟုတ် စာကြမ်းရေးရန်အတွက် </p>
            </div>

            <div class="container">
                <div class="row">
                    <div class="col-md-9">

                    </div>

                    <div class="col-md-3">
                        <p>
                            ရက်စွဲ ၊ ၂၀၂၁ ခုနှစ် ၊ နိုဝင်ဘာလ ၁ ရက်
                        </p>
                    </div>

                </div>

                <div class="row mt-3">
                    <div class="col-md-2">
                        <p>အကြောင်းအရာ ။</p>
                    </div>
                    <div class="col-md-10">
                        <span style="line-height:200%;"> Kojima Iryo Myanmar Co., Ltd. က အဆိုပြုချက်ပါ
                            ၀◌န်ထမ်းစာရင်းတွင်ပြည်ပ၀◌န်ထမ်း ၁၀ ဥ◌ီးနှင့်
                            ပြည်တွင်း၀◌န်ထမ်း ၄၀၀ ဥ◌ီး တိုးမြှင့်ခန့်ထားခွင့်ပြုပါရန်တင်ပြလာခြင်းကိစ္စ</span>
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="col-md-1">
                        <p>၁။</p>
                    </div>
                    <div class="col-md-2">
                        <p>ကုမ္ပဏီအမည် : </p>
                    </div>
                    <div class="col-md-9">
                        <span style="line-height:200%;">Kojima Inyo Myanmar Co., Ltd.<br>Kojima Iryo Co., Ltd. (85%)from
                            Jaspanan<br>JMKS Co.,Ltd.(15%) from
                            Myanmar Joint Venture
                        </span>
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="col-md-1">
                        <p>၂။</p>
                    </div>
                    <div class="col-md-2">
                        <p>လုပ်ငန်းအမျိုးအစား : </p>
                    </div>
                    <div class="col-md-9">
                        <p>CMP စနစ်ဖြင့်အထည်ချုပ်လုပ်ငန်း</p>
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="col-md-1">
                        <p>၃။</p>
                    </div>
                    <div class="col-md-2">
                        <p>ခွင့်ပြုမိန့်အမှတ် : </p>
                    </div>
                    <div class="col-md-9">
                        <p>၉၁၂ / ၂၀၁၅ (၁၇-၃-၂၀၁၅)</p>
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="col-md-1">
                        <p>၄။</p>
                    </div>
                    <div class="col-md-2">
                        <p>ရင်းနှီးမြှုပ်နှံသည့်အရပ်ဒေသ : </p>
                    </div>
                    <div class="col-md-9">
                        <p>
                            ..........
                        </p>
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="col-md-1">
                        <p>၅။</p>
                    </div>
                    <div class="col-md-2">
                        <p>စုစုပေါင်းရင်းနှီးမြှင့်နှံမှု : </p>
                    </div>
                    <div class="col-md-9">
                        <p>
                            ..........
                        </p>
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="col-md-1">
                        <p>၆။</p>
                    </div>
                    <div class="col-md-2">
                        <p>တည်ဆောက်ရေးကာလ : </p>
                    </div>
                    <div class="col-md-9">
                        <p>
                            ..........
                        </p>
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="col-md-1">
                        <p>၇။</p>
                    </div>
                    <div class="col-md-2">
                        <p>စီးပွားဖြစ်စတင်သောနေ့ : </p>
                    </div>
                    <div class="col-md-9">
                        <p>
                            ..........
                        </p>
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="col-md-1">
                        <p>၈။</p>
                    </div>
                    <div class="col-md-2">
                        <p>သုံးလပတ်တင်ပြခြင်း ရှိ/မရှိ : </p>
                    </div>
                    <div class="col-md-9">
                        <p>
                            ..........
                        </p>
                    </div>
                </div>





                <br>

                <p class="mt-4" style="font-weight: bold;">စိစစ်တင်ပြချက်</p>

                <div class="row mt-3">
                    <table class="table table-bordered table-responsive" id="TableHeader">
                        <thead>
                            <tr>
                                <th>စဉ်</th>
                                <th>ဝန်ထမ်း</th>
                                <th>မူလ</th>
                                <th>တိုးမြှင့်</th>
                                <th>စုစုပေါင်း</th>

                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>၁</td>
                                <td>ပြည်ပ</td>
                                <td>၅ဥ◌ီး</td>
                                <td>၁၀ဥ◌ီး</td>
                                <td>၁၅ဥ◌ီး</td>


                            </tr>
                            <tr>
                                <td>၂</td>
                                <td>ပြည်တွင်း</td>
                                <td>၅ဥ◌ီး</td>
                                <td>၁၀ဥ◌ီး</td>
                                <td>၁၅ဥ◌ီး</td>


                            </tr>

                        </tbody>
                    </table>
                </div>
                <br>
                <div class="container-fluid mt-5" style="border-bottom: 1px solid lightgrey;">
                    <div class="row">
                        <div class="col-md-2">

                        </div>
                        <div class="col-md-4">
                            <p style="text-decoration: underline;">ရေးသွင်းသူ</p>
                        </div>
                        <div class="col-md-4">
                            <p style="text-decoration: underline;">ကြီးကြပ်သူ</p>
                        </div>
                    </div>

                    <div class="row mt-3">
                        <div class="col-md-2">
                            အမည် -
                        </div>
                        <div class="col-md-4">
                            <p>Aung Aung</p>
                        </div>

                        <div class="col-md-4">
                            <p>Aung Aung</p>
                        </div>
                    </div>

                    <div class="row mt-3">
                        <div class="col-md-2">
                            ရာထူး -
                        </div>
                        <div class="col-md-4">
                            <p>လက်ထောက်ညွှန်ကြားရေးမှူး</p>
                        </div>

                        <div class="col-md-4">
                            <p>ညွှန်ကြားရေးမှူး</p>
                        </div>
                    </div>

                    <div class="row mt-3">
                        <div class="col-md-2">
                            မှတ်ချက် -
                        </div>
                        <div class="col-md-10">
                            <p>ဒုတိယညွှန်ကြားရေးမှူး ဒေါ်ဆွေဆွေဝင်း နေပြည်တော်တွင် MIFER Reform Workshop တက်ရောက်နေကြောင်း
                                တင်ပြအပ်ပါသည်။</p>
                        </div>
                        <div class="container d-flex justify-content-end">
                            <button class="btn deletebutton" type="button">Delete</button>

                        </div>
                    </div>
                    <!-- <div class="row mt-3 mb-2">
                            <div class="col">
                            Sent : 17 Jan 2022 15:13:00
                            </div>
                        </div> -->
                </div>
                <br>
                <div class="container-fluid mt-5" style="border-bottom: 1px solid lightgrey;">
                    <div class="row">
                        <div class="col-md-2">

                        </div>
                        <div class="col-md-4">
                            <p style="text-decoration: underline;">ရေးသွင်းသူ</p>
                        </div>
                        <div class="col-md-4">
                            <p style="text-decoration: underline;">ကြီးကြပ်သူ</p>
                        </div>
                    </div>

                    <div class="row mt-3">
                        <div class="col-md-2">
                            အမည် -
                        </div>
                        <div class="col-md-4">
                            <p>Aung Aung</p>
                        </div>
                        <div class="col-md-2">
                            အမည် -
                        </div>
                        <div class="col-md-4">
                            <select name="" id="" class="form-control">
                                <option value="" selected>Choose</option>
                                <option value="">Aung Aung </option>
                                <option value="">Maung Maung</option>
                            </select>
                        </div>
                    </div>

                    <div class="row mt-3">
                        <div class="col-md-2">
                            ရာထူး -
                        </div>
                        <div class="col-md-4">
                            <p>ညွှန်ကြားရေးမှူး</p>
                        </div>
                        <div class="col-md-2">
                            ရာထူး -
                        </div>
                        <div class="col-md-4">
                            <p>1</p>
                        </div>
                    </div>

                    <div class="row mt-3">
                        <div class="col-md-2">
                            မှတ်ချက် -
                        </div>

                        <div class="col-md-10">
                            <input type="radio" id="satuation1" name="letterStatus" value="1" checked>
                            <label for="satuation1">မှတ်ချက်ရွေးရန်</label>

                            <input type="radio" id="satuation2" name="letterStatus" value="0">
                            <label for="satuation2"> မှတ်ချက်ထည့်သွင်းရန်</label>
                        </div>
                        <!-- <div class="col-md-10">
                                <div class="form-check mt-1">
                                    <input class="form-check-input" value="1" type="radio" name="workInMyanmar" id="satuation1" checked>
                                    <label class="form-check-label" for="satuation1">
                                        မှတ်ချက်ရွေးရန်
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" value="0" type="radio" name="workInMyanmar" id="satuation2" >
                                    <label class="form-check-label" for="satuation2">
                                        မှတ်ချက်ထည့်သွင်းရန်
                                    </label>
                                </div>
                            </div> -->
                    </div>
                    <br>
                    <div class="container" id="ifSatuation1">
                        <select name="" id="" class="form-control">
                            <option value="" selected>Choose</option>
                            <option value="">တင်ပြအပ်ပါသည်။</option>
                            <option value="">ဆက်လက်ဆောင်ရွက်ပါ။</option>
                            <option value="">ခွင့်ပြုသည်။</option>
                            <option value="">ခွင့်မပြုပါ။</option>
                        </select>
                    </div>
                    <br>
                    <div class="container" id="ifsatuation2" style="display: none;">
                        <label for="">မှတ်ချက်</label>
                        <textarea name="" id="" cols="30" rows="10" style="width: 800px; height: 200px;"
                            class="form-control mt-2"></textarea>
                    </div>

                </div>
                <br>
                <div class="mt-2">
                    <button class="btn btn success button1">တင်ပြမည်</button>
                    <button class="btn btn success button2">ခွင့်ပြုမည်</button>
                    <button class="btn btn success button3">ပြန်ချမည်</button>
                </div>
            </div>
        </div>
    </div>


    <!-- ------------------------------------------------------------------------------------------------------------------------------ -->
@endsection

@section('scriptsAdmin')
    <script src="{{ mix('js/customJSFiles/admins/admins.js') }}"></script>
@endsection
