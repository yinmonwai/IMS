@php
    $isSaleRatio = Request::route()->getName() === 'showSaleRatioAmend';
@endphp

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
    <script src="{{ asset('js/customJSFiles/admins/replyLetter.js') }}"></script>
    <script src="{{ asset('js/customJSFiles/admins/constructionPeriod.js') }}"></script>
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
                            <span class="en">Date : {{formatDateEN(now())}}</span>
                            <span class="mm">ရက်စွဲ : {{formatDateMM(now())}}</span>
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
                                <span class="mm">{{ $application_head->profile->CompanyName }} ၏ {{ $application_head->subject }}</span>
                                <span class="en">{{ $application_head->profile->CompanyName }}'s issue of submitting a request to reset the construction period start date</span>
                            </strong>
                        </span>
                    </div>
                </div>
                <br>
                <div class="row">
                    <div class="col-md-12">
                        <label>
                            <span class="en">Modified content</span>
                            <span class="mm">ပြင်ဆင်သည့်အကြောင်းအရာ</span>
                        </label>
                    </div>

                </div>
                <div class="row mt-3 ">
                    <table class="table table-bordered table-responsive text-center" id="TableHeader">
                        <thead>
                            <tr>
                                <th>
                                    <span class="mm">အကြောင်းအရာ</span>
                                    <span class="en">Information</span>
                                </th>
                                <th>
                                    <span class="mm">ယခင်</span>
                                    <span class="en">Before</span>
                                </th>
                                <th>
                                    <span class="mm">ပြင်ဆင်ချက်</span>
                                    <span class="en">Amendment</span>
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                    <span class="mm">တည်ဆောက်ရေးကာလ</span>
                                    <span class="en">Construction Date</span>
                                </td>
                                <td>
                                    <span class="mm">( {{ formatDateMM($constructionPeriodHistory->construction_date_from) }} )  မှ  ( {{ formatDateMM($constructionPeriodHistory->construction_date_to) }} ) အထိ</span>
                                    <span class="en">From   ( {{ formatDateEN($constructionPeriodHistory->construction_date_from) }} )  To  ( {{ formatDateEN($constructionPeriodHistory->construction_date_to) }} )</span>
                                </td>
                                <td>
                                    <span class="mm">( {{ formatDateMM($constructionPeriod->construction_date_from) }} )  မှ  ( {{ formatDateMM($constructionPeriod->construction_date_to) }} ) အထိ</span>
                                    <span class="en">From   ( {{ formatDateEN($constructionPeriod->construction_date_from) }} )  To  ( {{ formatDateEN($constructionPeriod->construction_date_to) }} )</span>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <span class="mm">တည်ဆောက်ရေးကာလသက်တမ်း</span>
                                    <span class="en">Construction Period</span>
                                <td>
                                    <span class="mm">{{formatPeriodMM($constructionPeriodHistory->ConstructionYear,$constructionPeriodHistory->ConstructionMonth, $constructionPeriodHistory->ConstructionDay)}}</span>
                                    <span class="en">{{formatPeriodEN($constructionPeriodHistory->ConstructionYear,$constructionPeriodHistory->ConstructionMonth, $constructionPeriodHistory->ConstructionDay)}}</span>
                                </td>
                                <td>
                                    <span class="mm">{{formatPeriodMM($constructionPeriod->ConstructionYear,$constructionPeriod->ConstructionMonth, $constructionPeriod->ConstructionDay)}}</span>
                                    <span class="en">{{formatPeriodEN($constructionPeriod->ConstructionYear,$constructionPeriod->ConstructionMonth, $constructionPeriod->ConstructionDay)}}</span>
                                </td>
                                {{-- @if ($constructionPeriodHistory->ConstructionYear != null &&
                                    $constructionPeriodHistory->ConstructionMonth != null &&
                                    $constructionPeriodHistory->ConstructionDay != null)
                                    <td>{{ $constructionPeriodHistory->ConstructionYear }}နှစ်
                                        {{ $constructionPeriodHistory->ConstructionMonth }}လ
                                        {{ $constructionPeriodHistory->ConstructionDay }}ရက်</td>
                                @elseif($constructionPeriodHistory->ConstructionYear != null &&
                                    $constructionPeriodHistory->ConstructionMonth != null &&
                                    $constructionPeriodHistory->ConstructionDay == null)
                                    <td>{{ $constructionPeriodHistory->ConstructionYear }}နှစ်
                                        {{ $constructionPeriodHistory->ConstructionMonth }}လ </td>
                                @elseif($constructionPeriodHistory->ConstructionYear != null &&
                                    $constructionPeriodHistory->ConstructionMonth == null &&
                                    $constructionPeriodHistory->ConstructionDay != null)
                                    <td>{{ $constructionPeriodHistory->ConstructionYear }}နှစ်
                                        {{ $constructionPeriodHistory->ConstructionDay }}ရက်</td>
                                @elseif($constructionPeriodHistory->ConstructionYear == null &&
                                    $constructionPeriodHistory->ConstructionMonth != null &&
                                    $constructionPeriodHistory->ConstructionDay != null)
                                    <td> {{ $constructionPeriodHistory->ConstructionMonth }}လ
                                        {{ $constructionPeriodHistory->ConstructionDay }}ရက်</td>
                                @elseif($constructionPeriodHistory->ConstructionYear != null &&
                                    $constructionPeriodHistory->ConstructionMonth == null &&
                                    $constructionPeriodHistory->ConstructionDay == null)
                                    <td>{{ $constructionPeriodHistory->ConstructionYear }}နှစ် </td>
                                @elseif($constructionPeriodHistory->ConstructionYear == null &&
                                    $constructionPeriodHistory->ConstructionMonth != null &&
                                    $constructionPeriodHistory->ConstructionDay == null)
                                    <td>{{ $constructionPeriodHistory->ConstructionMonth }}လ </td>
                                @endif
                                @if ($constructionPeriod->ConstructionYear != null &&
                                    $constructionPeriod->ConstructionMonth != null &&
                                    $constructionPeriod->ConstructionDay != null)
                                    <td>{{ $constructionPeriod->ConstructionYear }}နှစ်
                                        {{ $constructionPeriod->ConstructionMonth }}လ
                                        {{ $constructionPeriod->ConstructionDay }}ရက်</td>
                                @elseif($constructionPeriod->ConstructionYear != null &&
                                    $constructionPeriod->ConstructionMonth != null &&
                                    $constructionPeriod->ConstructionDay == null)
                                    <td>{{ $constructionPeriod->ConstructionYear }}နှစ်
                                        {{ $constructionPeriod->ConstructionMonth }}လ </td>
                                @elseif($constructionPeriod->ConstructionYear != null &&
                                    $constructionPeriod->ConstructionMonth == null &&
                                    $constructionPeriod->ConstructionDay != null)
                                    <td>{{ $constructionPeriod->ConstructionYear }}နှစ်
                                        {{ $constructionPeriod->ConstructionDay }}ရက်</td>
                                @elseif($constructionPeriod->ConstructionYear == null &&
                                    $constructionPeriod->ConstructionMonth != null &&
                                    $constructionPeriod->ConstructionDay != null)
                                    <td> {{ $constructionPeriod->ConstructionMonth }}လ
                                        {{ $constructionPeriod->ConstructionDay }}ရက်</td>
                                @elseif($constructionPeriod->ConstructionYear != null &&
                                    $constructionPeriod->ConstructionMonth == null &&
                                    $constructionPeriod->ConstructionDay == null)
                                    <td>{{ $constructionPeriod->ConstructionYear }}နှစ် </td>
                                @elseif($constructionPeriod->ConstructionYear == null &&
                                    $constructionPeriod->ConstructionMonth != null &&
                                    $constructionPeriod->ConstructionDay == null)
                                    <td>{{ $constructionPeriod->ConstructionMonth }}လ </td>
                                @endif --}}

                            </tr>
                        </tbody>
                        <table>
                            <div class="mx-2">
                                <h4 class="mb-4">
                                    <span class="mm">ဖိုင်တွဲများ</span>
                                    <span class="en">Attachments</span>
                                </h4>
                                @foreach ($attaches as $attach)
                                    <div class="row">
                                        <div class="col">
                                            <p>
                                                <span class="en">{{ $attach->attach_description->name }}</span>
                                                <span class="mm">{{ $attach->attach_description->nameMM }}</span>
                                            </p>
                                        </div>
                                        <div class="col">
                                            <a href="{{ URL::to($attach->path) }}" class="btn btn-outline-green">View</a>
                                        </div>
                                    </div>
                                    <hr class="text-center" style="max-width: 95%;">
                                @endforeach
                            </div>
                            <div class="col-md-6" style="align">
                                @if ($application_head->status_id == 11)
                                    <a
                                        href="{{ route('amendment.payment', $application_head->id) }}"class="btn btn-success">Make
                                        A Payment</a>
                                @endif
                            </div>
                            <div class="container">
                                <button type="button" onclick="history.back();" class="btn btn-outline-danger">Cancel</button>
                            </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ------------------------------------------------------------------------------------------------------------------------------ -->
@endsection

@section('scripts')
@endsection
