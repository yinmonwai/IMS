@extends('layouts.customLayout')

@section('navbar')
    <x-navbar />
@endsection

@section('content')
    <!-- ---------------------------------------------------------------------------------------------------------------------------- -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.3/jquery.min.js" integrity="sha512-STof4xm1wgkfm7heWqFJVn58Hm3EtS31XFaagaa8VMReCXAkQnJZ+jEy8PCC/iT18dFy95WcExNHFTqLyp72eQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script type="text/javascript" src="{{ asset('wintouni/tlsDebug.js') }}"></script>
    <script type="text/javascript" src="{{ asset('wintouni/tlsMyanmarConverter.js') }}"></script>
    <script type="text/javascript" src="{{ asset('wintouni/tlsMyanmarConverterData.js') }}"></script>
    <style>
        .tabcontent {
            padding: 12px 40px;
            border: 1px solid black;
        }

        .headfont {
            font-size: 20px;
        }

        p {
            font-size: 16px;
        }

        .marginL {
            margin-left: 60px;
        }
    </style>
    <div class="container" style="width: 80%;margin-bottom:100px;">
        <div class="mb-5">
            <div class="row">
                <div class="col-6">
                    <p class="my-5 "><span class="mm">သို့</span><span class="en">To </span> <strong> <br /><br />
                            &nbsp; &nbsp; &nbsp; &nbsp;<span class="mm "> ဥက္ကဋ္ဌ</span> <span class="en">Chairman
                            </span> <br /> &nbsp; &nbsp; &nbsp; &nbsp;<span class="en"> Myanmar Investment
                                Commission</span><span class="mm ">မြန်မာနိုင်ငံရင်းနှီးမြှုပ်နှံကော်မရှင်</span>
                        </strong></p>
                </div>
                <div class="col-6">
                    <p class="my-5 fw-bold text-end">IA5</p>
                </div>
            </div>
            <p class="mt-4 "><span class="en mr-5">Subject:</span><span class="mm mr-5">အကြောင်းအရာ။</span>
                <span class="en"><b>Extend Foreign Capital Brought</b></span>
                <span class="mm"><b>နိုင်ငံခြားရင်းနှီးငွေ ယူဆောင်လာရမည့်ကာလ ပြောင်းလဲ ခွင့်ပြုပါရန် တင်ပြခြင်း
                        ။</b></span>
            </p>
            {{-- <p class="mt-3 fst-italic en">We hereby request for a letter of approval by the Myanmar Investment Commission (MIC) to define commercial date.</p>
        <p class="mt-3 fst-italic mm">စီးပွားဖြစ်စတင်ဆောင်ရွက်သည့်နေ့အား သတ်မှတ်ပေးပါရန်နှင့် ဝင်ငွေခွန်ကင်းလွတ်ခွင့်ပြုပါရန် တင်ပြအပ်ပါသည်။</p> --}}
        </div>
        <div class="tabcontent mb-5" style="margin-bottom:100px;">
            <br>
            <h4>
                <span class="en">Foreign Capital Brought Period Extend</span>
                <span class="mm">နိုင်ငံခြားရင်းနှီးငွေ ယူဆောင်လာရမည့်ကာလတိုးချဲ့ခြင်း</span>
            </h4>
            <hr>
            @if (count($errors) > 0)
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    @foreach ($errors->all() as $error)
                        <li>
                            <strong>{{ $error }}</strong>
                        </li>
                    @endforeach
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            <form action="{{ route('foreignCapitalStore') }}" method="post" enctype="multipart/form-data">
                @csrf
                <div>
                    <label for="" class="" style="font-size: 18px;">
                        <b>
                            <span class="mm">မူလ</span>
                            <span class="en">Original</span>
                        </b>
                    </label>
                </div>
                <div class="row mt-2">
                    <div class="col-sm-12">
                        <table class="table table-bordered text-center">
                            <thead>
                                <tr>
                                    <th>
                                        <span class="mm">အကြောင်းအရာ</span><span class="en">Information</span>
                                    </th>
                                    <th>
                                        <span class="mm">နိုင်ငံခြားမတည်ငွေရင်းယူဆောင်လာရမည့်ကာလ (မှ)
                                        </span><span class="en">Foreign capital to be brought(From)</span>
                                    </th>
                                    <th>
                                        <span class="mm">နိုင်ငံခြားမတည်ငွေရင်းယူဆောင်လာရမည့်ကာလ (ထိ)
                                        </span><span class="en">Foreign capital to be brought(To)</span>
                                    </th>
                                    <th>
                                        <span class="mm">နိုင်ငံခြားမတည်ငွေရင်းယူဆောင်လာရမည့်သက်တမ်း</span>
                                        <span class="en">Foreign capital to be brought period</span>
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($profile->capital_brought as $result)
                                    <tr>

                                        <td>
                                            @if ($result->type == 0)
                                                <span class="mm">မူလ</span>
                                                <span class="en">As Per Proposal</span>
                                            @else
                                                <span class="mm">ထပ်တိုး</span>
                                                <span class="en">Another Extension</span>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="mm">{{ formatDateMM($result->CapitalBroughtDateFrom) }}</span>
                                            <span class="en">{{ formatDateEN($result->CapitalBroughtDateFrom) }}</span>
                                        </td>
                                        <td>
                                            <span class="mm">{{ formatDateMM($result->CapitalBroughtDateTo) }}</span>
                                            <span class="en">{{ formatDateEN($result->CapitalBroughtDateTo) }}</span>
                                        </td>
                                        <td>
                                            <span class="mm">{{ formatPeriodMM($result->capital_brought_year, $result->capital_brought_month, $result->capital_brought_day) }}</span>
                                            <span class="en">{{ formatPeriodEN($result->capital_brought_year, $result->capital_brought_month, $result->capital_brought_day) }}</span>
                                        </td>
                                    </tr>
                                @endforeach

                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="row mt-2">
                    <div class="col-md-12">
                        <label for=""><span
                                class="mm">ခွင့်ပြုထားသည့်နိုင်ငံခြားရင်းနှီးမြှုပ်နှံမှုပမာဏ</span><span
                                class="en">Foreign capital Approved By MIC</span></label>
                        <input type="text" class="form-control mt-2" name="approveAmt" style="background: #E9ECEF"
                            value="{{ $profile->capital->ForeignCapitalAmount }}" readonly>
                    </div>
                </div>
                <div class="mt-4">
                    <label for="" class="" style="font-size: 18px;">
                    <b>
                        <span class="mm">ပြင်ဆင်ချက်</span>
                        <span class="en">Amendment</span>
                    </b>
                </label>
                </div>
                @php
                    $captialBrought = \Carbon\Carbon::parse($capitalInfoStartDate->CapitalBroughtDateTo)
                        ->addDays(1)
                        ->format('Y-m-d');
                @endphp
                <div class="row mt-2">
                    <div class="col-md-6">
                        <label class="required" for=""><span class="mm">သက်တမ်းတိုးမည့်ကာလ(မှ) </span><span class="en">Extend
                                Foreign capital Period to be brought(From) </span></label>
                        <input type="date" class="form-control mt-2" id="capitalExtendDateFrom" style="background: #E9ECEF"
                            name="capitalExtendDateFrom" value="{{ $captialBrought }}" readonly>
                    </div>
                    <div class="col-md-6">
                        <label class="required" for=""><span class="mm">သက်တမ်းတိုးမည့်ကာလ(ထိ) </span><span class="en">Extend
                                Foreign capital Period to be brought(To) </span></label>
                        <input type="date" class="form-control mt-2" id="capitalExtendDateTo" name="capitalExtendDateTo" style="background:#E9ECEF"
                            readonly>
                    </div>
                </div>
                <div class="row mt-2">
                    <div class="col-md-6">
                        <label for=""><span class="mm">သက်တမ်းတိုးမည့်ကာလ(နှစ်)</span><span
                                class="en">Extend Foreign capital to be brought(In Year)</span></label>
                        <input min="0" step="0" type="number" class="form-control mt-2" oninput="calculate()" id="year"
                            name="capitalExtendYear">
                    </div>
                    <div class="col-md-6">
                        <label for=""><span class="mm">သက်တမ်းတိုးမည့်ကာလ(လ)</span><span class="en">Extend
                                Foreign capital to be brought(In Month)</span></label>
                        <input min="0" step="0" type="number" class="form-control mt-2" oninput="calculate()" id="month"
                            name="capitalExtendMonth">
                    </div>
                </div>
                <div class="row mt-2">

                    <div class="col-md-6">
                        <label class="required" for=""><span
                                class="mm">ယခုထည့်ဝင်ထားသည့်နိုင်ငံခြားရင်းနှီးမြှုပ်နှံမှုပမာဏ </span><span
                                class="en">Foreign Investment Amount Now </span></label>
                        <input type="number"  min="0" required step="0.01" class="form-control mt-2" name="foreignAmount">
                    </div>
                    <div class="col-md-6">
                        <label class="required" for=""><span class="mm">ထည့်ဝင်မှုပြီးစီးမှုရာခိုင်နှုန်း </span><span
                                class="en"> Investment Ratio </span></label>
                        <input type="number" required step="0.01" class="form-control mt-2" name="foreignAmountRatio">
                    </div>
                </div>
                <div class="row mt-2">
                    <div class="col-md-12">
                        <label class="required" for=""><span class="mm">တိုးမြှင့်ရသည့်အကြောင်းအရင်း </span><span
                                class="en">Extend Reasons </span></label>
                        <textarea name="amendReason" required id="" cols="30" rows="3" class="form-control mt-2"></textarea>
                    </div>
                </div>
                <hr>
                <div class="row mt-2">
                    <div class="col-md-6">
                        <label class="required" for=""><span class="en">Cover Letter (Reason Details) </span><span
                                class="mm">ကုမ္ပဏီတင်ပြစာ (အကြောင်းပြချက်ပြည့်စုံစွာဖြင့်တင်ပြရန်) </span></label>
                        <input required type="file" class="form-control mt-1" name="coverLetter" accept="application/pdf">
                    </div>
                    <div class="col-md-6">
                        <label class="required" for=""><span class="mm">ဒါရိုက်တာအဖွဲ့ဆုံးဖြတ်ချက် (မူရင်း) </span><span
                                class="en">Board of Directors’ Resolution (Original) </span></label>
                        <input required type="file" class="form-control mt-1" name="bod" accept="appliction/pdf">
                    </div>
                </div>

                <div class="row mt-2">
                    <div class="col-md-6">
                        <label class="required" for=""><span class="mm">ယူဆောင်လာပြီးသည့်နိုင်ငံခြားရင်းနှီးငွေနှင့်အထောက်အထား
                            </span><span class="en">Capital brought amount and evidence </span></label>
                        <input required type="file" class="form-control mt-1" name="capitalBroughtEvidence" accept="application/pdf">
                    </div>
                    <div class="col-md-6">
                        <label for=""><span class="mm">နိုင်ငံခြားရင်းနှီးငွေထပ်မံယူဆောင်လာမည့်အစီအစဉ်
                            </span><span class="en">Revised plan of Foreign Capital Brought In </span></label>
                        <input type="file" class="form-control mt-1" name="capitalBrought" accept="application/pdf">
                        <small style="color: red;"><span class="mm">(အချိန်ကာလဖော်ပြရန်)</span><span
                                class="en">(with time period)</span></small>
                    </div>
                </div>
                <div class="mt-1 d-flex">
                    <label>
                        <span class="en">Any Additional Attachments ?</span>
                        <span class="mm">နောက်ထပ် ပူးတွဲပါဖိုင်များ ရှိပါသလား။</span>
                    </label>
                    <div class="ms-3">
                        <input name="add-more-attach" onclick="return showHideMoreAttach(true)" type="radio">
                        <label for="">Yes</label>
                    </div>
                    <div class="ms-3">
                        <input name="add-more-attach" onclick="return showHideMoreAttach(false)" id="more-attach-no"
                            type="radio" checked>
                        <label for="">No</label>
                    </div>
                </div>
                <div id="more-attach" class="mt-3 d-none">
                    <p class="fs-5 required">
                        <span class="en">Additional Attachments</span>
                        <span class="mm">နောက်ထပ် ပူးတွဲပါဖိုင်များ</span>
                    </p>
                    <div id="more-attach-append-area">
                        <div class="d-flex px-1 mt-2">
                            <input class="form-control attach" type="file" name="addAttach[]" accept="application/pdf">
                            <input placeholder="description" class="form-control ms-2 attachdesc" type="text"
                                name="descAttach[]">
                        </div>
                    </div>

                    <div class="d-flex justify-content-center mt-3" id="add-more-attachs-btn">
                        <button type="button" onclick="addMoreAttachment()" class="btn btn-outline-green btn-sm">+ Add
                            More</button>
                    </div>
                </div>
                <hr>
                <div class="mt-3 d-flex justify-content-end">
                    <button type="submit" class="btn btn-green me-2">Submit</button>
                    <a href="{{ route('applyForms') }}" class="btn btn-outline-danger">Cancel</a>
                </div>
            </form>
        </div>
        <br>
    </div>

    <!-- ------------------------------------------------------------------------------------------------------------------------------ -->
@endsection
@section('scripts')
    <script>
        function calculate() {
            var year = parseInt(document.getElementById('year').value) || 0;
            var month = parseInt(document.getElementById('month').value) ||0;
            if(year || month){
                var noOfmonths = (year * 12) + month;
                dt = new Date(document.getElementById('capitalExtendDateFrom').value);
                dt.setMonth(dt.getMonth() + noOfmonths);
                dt.setDate(dt.getDate() - 1)
                console.log(dt);
                $('#capitalExtendDateTo').val(dt.toISOString().split('T')[0]);
            }else{
                $('#capitalExtendDateTo').val("");
            }
        }
    </script>
    <script>
        var i = 2;
        const moreAttach = document.getElementById("more-attach");
        const moreAttachAppendArea = document.getElementById("more-attach-append-area");

        function showHideMoreAttach(show) {

            if (show) {
                moreAttach.classList.remove("d-none");
                moreAttach.scrollIntoView();
                $(".attach,.attachdesc").prop('required', true);
            } else {
                moreAttach.classList.add("d-none");
                $(".attach,.attachdesc").prop('required', false);
            }
        }

        function addMoreAttachment() {
            moreAttachAppendArea.insertAdjacentHTML("beforeend", `
        <div id='more-attach-div-${i}' class="d-flex px-1 mt-2">
            <input class="form-control" type="file" name='addAttach[]' accept="application/pdf" required >
            <input placeholder="description" class="form-control ms-2" type="text" name='descAttach[]' required>
            <button onclick='deleteAttach(${i})' class='ms-2 btn btn-outline-danger btn-sm'><i class="fas fa-trash"></i></button>
        </div>`);
            i++;
        }

        function deleteAttach(id) {
            const input = document.getElementById(`more-attach-div-${id}`);
            moreAttachAppendArea.removeChild(input);
        }

        function deleteAttach(id) {
            const input = document.getElementById(`more-attach-div-${id}`);
            moreAttachAppendArea.removeChild(input);
        }
    </script>
@endsection
