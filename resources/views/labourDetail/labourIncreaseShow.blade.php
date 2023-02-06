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



                <div class="row mt-3">
                    <table class="table table-bordered table-responsive" id="TableHeader">
                        <thead>
                            <tr>
                            <tr>
                                <th>စဉ်</th>
                                <th>ဝန်ထမ်း</th>
                                <th>မူလအဆိုပြု</th>
                                <th>ယခင်တိုးမြှင့်</th>
                                <th>ယခုတိုးမြှင့်</th>
                                <th>စုစုပေါင်း</th>
                            </tr>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>၁</td>
                                <td>ပြည်ပ</td>
                                <td id="foreignProposal"></td>
                                <td id="foreignPreviouseIncrease"></td>
                                <td id="foreignIncrease"></td>
                                <td id="foreignTotal"></td>
                            </tr>
                            <tr>
                                <td>၂</td>
                                <td>ပြည်တွင်း</td>
                                <td id="localProposal"></td>
                                <td id="localPreviouseIncrease"></td>
                                <td id="localIncrease"></td>
                                <td id="localTotal"></td>
                            </tr>

                        </tbody>
                    </table>
                </div>
                <br>
                <div class="row">
                    <div class="col-md-12">
                        <label>တိုးမြှင့်သည့်လူဦးရေအသေးစိတ်</label>
                    </div>
                </div>
                <h5></h5>
                <div class="row mt-3">
                    <table class="table table-bordered table-responsive" id="TableHeader">
                        <thead>
                            <tr>
                            <tr>
                                <th class="en">No</th>
                                <th class="mm">စဉ်</th>
                                <th class="en">Position</th>
                                <th class="mm">ရာထူး</th>
                                <th class="en">Local / Foreign</th>
                                <th class="mm">ပြည်တွင်း / ပြည်ပ</th>
                                <th class="en">Total</th>
                                <th class="mm">စုစုပေါင်း</th>
                            </tr>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $i = 1;
                            @endphp
                            @foreach ($application_head->app_detail_labour_increases as $result)
                                <tr>
                                    <td>{{ $i++ }}</td>
                                    <td>{{ $result->position->PositionName }}</td>
                                    <td>{{ $result->labourtype->name }}</td>
                                    <td>{{ $result->quantity }}</td>
                                </tr>
                            @endforeach

                        </tbody>
                    </table>
                </div>


            </div>
        </div>
    </div>



    <!-- ------------------------------------------------------------------------------------------------------------------------------ -->
@endsection

@section('scripts')
    <script>
        $(document).ready(function() {
            let foreignIncreaseNow = {{ $foreignIncreaseNow }};
            let localIncreaseNow = {{ $localIncreaseNow }};

            let totalLocalInc = {{ $totalLocalInc }};
            let totalForeignInc = {{ $totalForeignInc }};
            if (foreignIncreaseNow == 0) {
                $('#foreignIncrease').text('-');
            } else {
                $('#foreignIncrease').text(myanmarNumToWord.convertToBurmeseNumber({{ $foreignIncreaseNow }}) +
                    ' ဦး');
            }
            if (localIncreaseNow == 0) {
                $('#localIncrease').text('-');
            } else {
                $('#localIncrease').text(myanmarNumToWord.convertToBurmeseNumber({{ $localIncreaseNow }}) + ' ဦး');
            }

            if (totalLocalInc == 0) {
                $('#localPreviouseIncrease').text('-');
            } else {
                $('#localPreviouseIncrease').text(myanmarNumToWord.convertToBurmeseNumber({{ $totalLocalInc }}) +
                    ' ဦး');

            }
            if (totalForeignInc == 0) {
                $('#foreignPreviouseIncrease').text('-');
            } else {
                $('#foreignPreviouseIncrease').text(myanmarNumToWord.convertToBurmeseNumber(
                    {{ $totalForeignInc }}) + ' ဦး');
            }

            $('#foreignProposal').text(myanmarNumToWord.convertToBurmeseNumber({{ $proposalForeign }}) + ' ဦး');
            $('#foreignTotal').text(myanmarNumToWord.convertToBurmeseNumber({{ $totalForeign }}) + ' ဦး');

            $('#localProposal').text(myanmarNumToWord.convertToBurmeseNumber({{ $proposalLocal }}) + ' ဦး');
            $('#localTotal').text(myanmarNumToWord.convertToBurmeseNumber({{ $totalLocal }}) + ' ဦး');
        });
    </script>
@endsection
