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

        <div id="NoteSheet" class="tabcontent mb-5">

            <div class="container mt-3">
                <div class="row">
                    <div class="col-md-10">

                    </div>

                    <div class="col-md-2">
                        <p>
                            <span class="mm">ရက်စွဲ : {{formatDateMM(now())}}</span>
                            <span class="en">Date : {{formatDateEN(now())}}</span>
                        </p>
                    </div>

                    <input type="text" hidden id="date_sourceID"
                        value="{{ \Carbon\Carbon::parse(now())->format('d-m-Y') }}" />
                    {{-- <script>
                        $(document).ready(function() {
                            var dd = document.getElementById("date_sourceID").value;
                            document.getElementById("date1").innerHTML = uniConvert(dd);
                        });
                    </script> --}}
                </div>

                <div class="row mt-3">
                    <div class="col-md-2">
                        <p>
                            <span class="mm">အကြောင်းအရာ ။</span>
                            <span class="en">Content -</span>
                        </p>
                    </div>
                    <div class="col-md-10">
                        <span style="line-height:200%;">
                            <strong>
                                <span class="mm">{{ $application_head->profile->CompanyName }} မှ
                                    {{ $application_head->subject }}</span>
                                <span class="en">{{ $application_head->profile->CompanyName }}'s
                                    case to allow change in ratio of local and foreign sales</span>
                            </strong>
                        </span>
                    </div>
                </div>

                <br>
                <div class="row">
                    <div class="col-md-12">
                        <label>
                            <span class="mm">ပြန်လည်ပြင်ဆင်ရမည့်အကြောင်းအရာ</span>
                            <span class="en">Information that needs to be amended</span>
                        </label>
                    </div>
                </div>
                <h5></h5>
                <div class="container formborder">
                    <form action="{{ route('amendment.update', $application_head->id) }} " enctype="multipart/form-data"
                        method="POST">
                        @csrf
                        @if ($saleRatioAmend->checkCV == 1)
                            <div class="row mt-3 ms-5">
                                <label for=""><span class="mm">လျှောက်ထားသည့်စာ
                                        (အသေးစိတ်အကြောင်းအရာဖော်ပြထားသည့်)</span><span class="en">Cover letter (describe
                                        the specific reasons)</span></label>
                                <div class="col-md-6">
                                    <input type="file" class="form-control mt-1" name="CVAttach" required>
                                </div>
                                <div class="col-md-2">
                                    <a href="{{ URL::to($saleRatioAmend->CVAttach) }}" class="btn btn-outline-green">View
                                        Old File</a>
                                </div>
                            </div>
                        @endif
                        @if ($saleRatioAmend->checkBOD == 1)
                            <div class="row mt-3 ms-5">
                                <label for=""><span class="mm">ဒါရိုက်တာအဖွဲ့ဆုံးဖြတ်ချက် (မူရင်း)</span><span
                                        class="en">Board of Directors’ Resolution (Original)</span></label>
                                <div class="col-md-6 ">
                                    <input type="file" class="form-control mt-1" name="bod" required>
                                </div>
                                <div class="col-md-2">
                                    <a href="{{ URL::to($saleRatioAmend->BODAttach) }}" class="btn btn-outline-green">View
                                        Old File</a>
                                </div>
                            </div>
                        @endif
                        @if ($saleRatioAmend->checkCapital == 1)
                            <div class="row mt-3 ms-5">
                                <label for=""><span
                                        class="mm">နိုင်ငံခြားမတည်ငွေရင်းယူဆောင်လာမည့်ကာလမူလနှင့်ပြင်ဆင်ချက်ဇယား
                                    </span><span class="en">Original and revised plan of Foreign Capital Brought In
                                    </span></label>
                                <div class="col-md-6">
                                    <input type="file" class="form-control mt-1" name="foreignInvestAtt" required>
                                    <small style="color: red;"><span class="mm">(အချိန်ကာလဖော်ပြရန်)</span><span
                                            class="en">(with time period)</span></small>
                                </div>
                                <div class="col-md-2">
                                    <a href="{{ URL::to($saleRatioAmend->CapitalBroughtAtt) }}"
                                        class="btn btn-outline-green">View Old File</a>
                                </div>
                            </div>
                        @endif
                        <!-- Name -->
                        <div class=" d-flex justify-content-end mt-5">
                            <button class="btn btn-green me-2">Submit</button>
                            <button class="btn btn-outline-danger">Cancel</button>
                        </div>
                    </form>
                </div>


            </div>
        </div>
    </div>

    <!-- ------------------------------------------------------------------------------------------------------------------------------ -->
@endsection

@section('scripts')
@endsection
