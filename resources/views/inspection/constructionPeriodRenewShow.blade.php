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
                            ရက်စွဲ : <span id="date1"></span>
                        </p>
                    </div>

                    <input type="text" hidden id="date_sourceID"
                        value="{{ \Carbon\Carbon::parse(now())->format('d-m-Y') }}" />
                    <script>
                        $(document).ready(function() {
                            var dd = document.getElementById("date_sourceID").value;
                            document.getElementById("date1").innerHTML = uniConvert(dd);
                        });
                    </script>
                </div>

                <div class="row mt-3">
                    <div class="col-md-2">
                        <p>အကြောင်းအရာ ။</p>
                    </div>
                    <div class="col-md-10">
                        <span style="line-height:200%;">
                            <strong>{{ $application_head->profile->CompanyName }} ၏ {{ $application_head->subject }}
                            </strong>
                        </span>
                    </div>
                </div>
                <br>
                <div class="row">
                    <div class="col-md-12">
                        <label>ပြင်ဆင်သည့်အကြောင်းအရာ</label>
                    </div>

                </div>
                <div class="row mt-3 ">
                    <table class="table table-bordered table-responsive text-center" id="TableHeader">
                        <thead>
                            <tr>
                                <th></th>
                                <th>ယခု</th>
                                <th>ပြင်ဆင်ချက်</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>တည်ဆောက်ရေးကာလ</td>
                                <td>{{ $constructionPeriodHistory->construction_date_from }} -
                                    {{ $constructionPeriodHistory->construction_date_to }}</td>
                                <td>{{ $constructionPeriod->construction_date_from }} -
                                    {{ $constructionPeriod->construction_date_to }}</td>
                            </tr>
                            <tr>
                                <td>တည်ဆောက်ရေးကာလသက်တမ်း</td>
                                @if ($constructionPeriodHistory->ConstructionYear != null &&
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
                                @endif

                            </tr>
                        </tbody>
                        <table>
                            <div class="mx-2">
                                <h4 class="mb-4">Attachments</h4>
                                @foreach ($attaches as $attach)
                                    <div class="row">
                                        <div class="col">
                                            <p>{{ $attach->attach_description->name }}</p>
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
                </div>
            </div>
        </div>
    </div>

    <!-- ------------------------------------------------------------------------------------------------------------------------------ -->
@endsection

@section('scripts')
@endsection
