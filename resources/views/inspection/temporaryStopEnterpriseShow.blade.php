@extends('layouts.customLayout')


@section('navbar')
    <x-navbar />
@endsection


@section('content')
    <style>
        .tabcontent {
            margin-left: 25px;
            width: 96%;
            padding: 10px;
            border: 1px solid #eae5e5;
        }

        @media screen and (min-width: 676px) {
            .modal-dialog {
                max-width: 700px;
                /* New width for default modal */
            }
        }
    </style>

    <div class="container">

        <div class="tabcontent mt-5">
            <div>
                <div class="row">
                    <div class="col-md-10">

                    </div>

                    <div class="col-md-2">
                        <p class="mm">
                            ရက်စွဲ : <span id="date1"></span>
                        </p>
                        <p class="en">
                            Date : <span id="date2"></span>
                        </p>
                    </div>

                    <input type="text" hidden id="date_sourceID"
                        value="{{ \Carbon\Carbon::parse(now())->format('d-m-Y') }}" />
                    <script>
                        $(document).ready(function() {
                            var dd = document.getElementById("date_sourceID").value;

                            document.getElementById("date1").innerHTML = uniConvert(dd);
                            document.getElementById("date2").innerHTML = dd;
                        });
                    </script>
                </div>
                <p class="mt-4"><span class="en mr-5">Subject : </span><span class="mm mr-5">အကြောင်းအရာ။</span>
                    <span class="en"><b>Apply Temporarily Stop Enterprise</b></span>
                    <span class="mm"><b>လုပ်ငန်းယာယီရပ်ဆိုင်းခွင့်ပြုပါရန် တင်ပြခြင်း</b></span>
                </p>
                <p class="mt-3 fst-italic en">We hereby request for a letter of approval by the Myanmar Investment Commission
                    (MIC) to temporarily stop enterprise.</p>
                <p class="mt-3 fst-italic mm">လုပ်ငန်းယာယီရပ်ဆိုင်းခွင့်ပြုပါရန် တင်ပြအပ်ပါသည်။</p>
            </div>
            <br>
            <div class="mx-2">
                <h4 class="mb-4">
                    <span class="mm">ဖိုင်တွဲများ</span>
                    <span class="en">Attachments</span>
                </h4>
                @foreach ($attaches as $attach)
                    <div class="row">
                        <div class="col">
                            <p class="mm">{{ $attach->attach_description->nameMM }}</p>
                            <p class="en">{{ $attach->attach_description->name }}</p>
                        </div>
                        <div class="col">
                            <a href="{{ route('file', $attach->path) }}" class="btn btn-outline-green">View</a>
                        </div>
                    </div>
                    <hr class="text-center" style="max-width: 95%;">
                @endforeach
            </div>
            <div class=" d-flex justify-content-start mt-3">
                <a href="{{ route('home') }}" class="btn btn-outline-dark">Back</a>
            </div>
        </div>
        <br><br>
    @endsection
