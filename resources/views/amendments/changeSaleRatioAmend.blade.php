@extends('layouts.customLayout')

@section('navbar')
    <x-navbar />
@endsection

@section('content')
    <!-- ---------------------------------------------------------------------------------------------------------------------------- -->
    <script src="{{ asset('https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('wintouni/tlsDebug.js') }}"></script>
    <script type="text/javascript" src="{{ asset('wintouni/tlsMyanmarConverter.js') }}"></script>
    <script type="text/javascript" src="{{ asset('wintouni/tlsMyanmarConverterData.js') }}"></script>
    <script src="{{ asset('js/customJSFiles/amend/amendReplyLetter.js') }}"></script>
    <style>
        .tabcontent {
            padding: 12px 40px;
            border: 1px solid black;
        }

        .headfont {
            font-size: 20px;
        }



        .marginL {
            margin-left: 60px;
        }
    </style>
    <div class="container" style="width: 84%;margin-bottom:100px;">
        <div class="mb-5">
            <div class="row">
                <div class="col-6">
                    <p class="my-5 "><span class="mm">သို့</span><span class="eng">To </span> <strong> <br /><br />
                            &nbsp; &nbsp; &nbsp; &nbsp;<span class="mm "> ဥက္ကဋ္ဌ</span> <span class="eng">Chairman
                            </span> <br /> &nbsp; &nbsp; &nbsp; &nbsp;<span class="eng"> Myanmar Investment
                                Commission</span><span class="mm ">မြန်မာနိုင်ငံရင်းနှီးမြှုပ်နှံကော်မရှင်</span>
                        </strong></p>
                </div>
                <div class="col-6">
                    <p class="my-5 fw-bold text-end">BO28</p>
                </div>
            </div>
            <p class="mt-4 "><span class="eng mr-5">Subject:</span><span class="mm mr-5">အကြောင်းအရာ။</span>
                <span class="eng"><b>Applying for permission to change domestic and foreign sale ratio</b></span>
                <span class="mm"><b>ပြည်တွင်း ပြည်ပ ရောင်းချမှု အချိုးပြောင်းလဲခွင့်ပြုပါရန် တင်ပြခြင်း </b></span>
            </p>
        </div>
        <div class="tabcontent mb-5" style="margin-bottom:100px;">
            <br>
            <form action="{{ route('saleRatio.amendment.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row">
                    <div class="col-md-6">
                        <label for=""><span class="mm">ပြည်တွင်းရောင်းချမှုအချိုး</span><span class="eng">
                                Domestic market sales / Total sales (%) </span></label>
                        <input type="text" class="form-control mt-2" value="{{ $profile->local_sale_ratio }}%" readonly>
                    </div>
                    <div class="col-md-6">
                        <label for=""><span class="mm">ပြည်ပရောင်းချမှုအချိုး</span><span class="eng"> Export
                                market sales / Total sales (%) </span></label>
                        <input type="text" class="form-control mt-2" value="{{ $profile->foreign_sale_ratio }}%"
                            readonly>
                    </div>
                </div>
                <div class="row mt-2">
                    <div class="col-md-6">
                        <label for=""><span class="mm">ပြည်တွင်းရောင်းချမှုအချိုးအသစ်</span><span
                                class="eng"> New Domestic market sales / Total sales (%) </span></label>
                        <input type="number" class="form-control mt-2 saleRatioLocal" name="saleRatioLocal" required>
                    </div>
                    <div class="col-md-6">
                        <label for=""><span class="mm">ပြည်ပရောင်းချမှုအချိုးအသစ်</span><span class="eng">
                                New Export market sales / Total sales (%) </span></label>
                        <input type="number" class="form-control mt-2 saleRatioFor" name="saleRatioFor" required>
                    </div>
                </div>
                <div class="row mt-2">
                    <div class="col-md-12">
                        <label for=""><span class="mm">အကြောင်းအရာ</span><span class="eng"> Reason
                            </span></label>
                        <textarea id="" cols="30" rows="3" class="form-control mt-2" name="amendReason" required></textarea>
                    </div>

                </div>
                <hr>
                <div class="row mt-2">
                    <div class="col-md-6">
                        <label for=""><span class="eng">Cover Letter (Reason Details)</span><span
                                class="mm">ကုမ္ပဏီတင်ပြစာ (အကြောင်းပြချက်ပြည့်စုံစွာဖြင့်တင်ပြရန်)</span></label>
                        <input type="file" class="form-control mt-1" name="CVAttach" required>
                    </div>
                    <div class="col-md-6">
                        <label for=""><span class="mm">ဒါရိုက်တာအဖွဲ့ဆုံးဖြတ်ချက် (မူရင်း)</span><span
                                class="eng">Board of Directors’ Resolution (Original)</span></label>
                        <input type="file" class="form-control mt-1" name="bod" required>
                    </div>
                </div>

                <div class="row mt-2">

                    <div class="col-md-6">
                        <label for=""><span
                                class="mm">နိုင်ငံခြားမတည်ငွေရင်းယူဆောင်လာမည့်ကာလမူလနှင့်ပြင်ဆင်ချက်ဇယား </span><span
                                class="eng">Original and revised plan of Foreign Capital Brought In </span></label>
                        <input type="file" class="form-control mt-1" name="foreignInvestAtt" required>
                        <small style="color: red;"><span class="mm">(အချိန်ကာလဖော်ပြရန်)</span><span
                                class="eng">(with time period)</span></small>
                    </div>

                    <div class="col-md-6">
                        <label for=""><span
                                class="mm">ယခင်ရောင်းချမှုအချိုးပြောင်းလဲခဲ့သောစာရွက်စာတမ်းများ</span><span
                                class="eng">Previous Sale Ratio Amend </span></label>
                        <input type="file" class="form-control mt-1" name="preAmend">
                        <small style="color: red;"><span
                                class="mm">တစ်ကြိမ်မှပြောင်းလဲခဲ့ခြင်းမရှိပါကထည့်ရန်မလိုပါ</span><span class="eng">If
                                no previous sale ratio amend (No need to attach a file)</span></small>
                    </div>
                </div>


                <hr>
                <div class="mt-3 d-flex justify-content-end">
                    <button type="sumbit" class="btn btn-green me-2">Submit</button>
                    <button class="btn btn-outline-danger">Cancle</button>
                </div>
            </form>
        </div>
        <br>
    </div>

    <!-- ------------------------------------------------------------------------------------------------------------------------------ -->
@endsection
@section('scripts')
    <script>
        $(document).ready(function() {
            $(".saleRatioLocal").on("input", function() {
                var total = 100;
                var local = parseInt($(this).val());
                $(".saleRatioFor").val(total - local);
            });

            $(".saleRatioFor").on("input", function() {
                var total = 100;
                var foreign = parseInt($(this).val());
                $(".saleRatioLocal").val(total - foreign);
            });
        });
    </script>
@endsection
