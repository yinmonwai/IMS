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
                            <strong>{{ $application_head->profile->CompanyName }} မှ
                                {{ $application_head->subject }}</strong>
                        </span>
                    </div>
                </div>
                <br>
                <div class="row">
                    <div class="col-md-12">
                        <label>ပြင်ဆင်သည့်အကြောင်းအရာ</label>
                    </div>

                </div>
                @if ($application_head->status_id == 11)
                    <div class="row mt-3">
                        <div class="col-md-2">
                            <p> MIC မှတ်ချက်။</p>
                        </div>
                        <div class="col-md-10">
                            <span style="line-height:200%;color: red">
                                <strong>{{ $application_head->paymentRemark }}</strong>
                            </span>
                        </div>
                    </div>
                @endif
                <div class="row mt-3 ">
                    <table class="table table-bordered table-responsive text-center" id="TableHeader">
                        <thead>
                            <tr>
                                <th colspan="2">မူလ</th>
                                <th colspan="2">ယခုပြင်ဆင်ချက်</th>
                            </tr>
                            <tr>
                                <th colspan="1">ပြည်တွင်း</th>
                                <th colspan="1">ပြည်ပ</th>
                                <th colspan="1">ပြည်တွင်း</th>
                                <th colspan="1">ပြည်ပ</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="localSaleHistory"></td>
                                <td class="foreignSaleHistory"> </td>
                                <td class="localSale"></td>
                                <td class="foreignSale"></td>
                            </tr>
                        </tbody>
                        <table>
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
    @php
        $historyLocal = 0;
        $historyForeign = 0;
        $localSale = 0;
        $foreignSale = 0;
        if ($saleRatioHistory->local_sale_ratio != null) {
            $historyLocal = $saleRatioHistory->local_sale_ratio;
        }
        if ($saleRatioHistory->foreign_sale_ratio != null) {
            $historyForeign = $saleRatioHistory->foreign_sale_ratio;
        }
        if ($saleRatioAmend->local_sale_ratio != null) {
            $localSale = $saleRatioAmend->local_sale_ratio;
        }
        if ($saleRatioAmend->foreign_sale_ratio != null) {
            $foreignSale = $saleRatioAmend->foreign_sale_ratio;
        }
    @endphp
    <!-- ------------------------------------------------------------------------------------------------------------------------------ -->
@endsection

@section('scripts')
    <script>
        $(document).ready(function() {
            let historyLocal = {{ $historyLocal }};
            let historyForeign = {{ $historyForeign }};
            let localSale = {{ $localSale }};
            let foreignSale = {{ $foreignSale }};
            if (historyLocal != 0) {
                $('.localSaleHistory').text(myanmarNumToWord.convertToBurmeseNumber(historyLocal) + '%');
            } else {
                $('.localSaleHistory').text('-');
            }
            if (historyForeign != 0) {
                $('.foreignSaleHistory').text(myanmarNumToWord.convertToBurmeseNumber(historyForeign) + '%');
            } else {
                $('.foreignSaleHistory').text('-');
            }
            if (localSale != 0) {
                $('.localSale').text(myanmarNumToWord.convertToBurmeseNumber(localSale) + '%');
                $('.localReplySale').text('ပြည်တွင်း' + myanmarNumToWord.convertToBurmeseNumber(localSale) + '%');
            } else {
                $('.localSale').text(myanmarNumToWord.convertToBurmeseNumber(localSale) + '%');
            }
            if (foreignSale != 0) {
                $('.foreignSale').text(myanmarNumToWord.convertToBurmeseNumber(foreignSale) + '%');
                $('.foreignReplySale').text('ပြည်ပ' + myanmarNumToWord.convertToBurmeseNumber(foreignSale) + '%');
            } else {
                $('.foreignSale').text(myanmarNumToWord.convertToBurmeseNumber(foreignSale) + '%');
            }
        });
    </script>
@endsection
