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
                            <span class="en">Content :</span>
                        </p>
                    </div>
                    <div class="col-md-10">
                        <span style="line-height:200%;">
                            <strong>
                                <span class="mm">{{ $application_head->profile->CompanyName }} မှ
                                {{ $application_head->subject }}</span>
                                <span class="en">{{ $application_head->profile->CompanyName }}
                                    offers to increase the number of employees</span>
                            </strong>
                        </span>
                    </div>
                </div>

                <br>



                <div class="row mt-3">
                    <table class="table table-bordered table-responsive" id="TableHeader">
                        <thead>
                            <tr>
                            <tr>
                                <th><span class="mm">စဉ်</span>
                                    <span class="en">No.</span></th>
                                <th><span class="mm">ဝန်ထမ်း</span>
                                    <span class="en">Employee</span></th>
                                <th><span class="mm">မူလအဆိုပြု</span>
                                    <span class="en">As per proposal</span></th>
                                <th><span class="mm">ယခင်တိုးမြှင့်</span>
                                    <span class="en">Previous increase</span></th>
                                <th><span class="mm">ယခုတိုးမြှင့်</span>
                                    <span class="en">Current increase</span></th>
                                <th><span class="mm">စုစုပေါင်း</span>
                                    <span class="en">Total</span></th>
                            </tr>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>1</td>
                                <td>
                                    <span class="mm">ပြည်ပ</span>
                                    <span class="en">Foreign</span>
                                </td>
                                <td>
                                    @if ($proposalForeign == 0)
                                        -
                                    @else
                                        <span class="mm">{{en2mm($proposalForeign)}} ဦး</span>
                                        <span class="en">{{$proposalForeign}} people</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($totalForeignInc == 0)
                                        -
                                    @else
                                        <span class="mm">{{en2mm($totalForeignInc)}} ဦး</span>
                                        <span class="en">{{$totalForeignInc}} people</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($foreignIncreaseNow == 0)
                                        -
                                    @else
                                        <span class="mm">{{en2mm($foreignIncreaseNow)}} ဦး</span>
                                        <span class="en">{{$foreignIncreaseNow}} people</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($totalForeign == 0)
                                    -
                                @else
                                    <span class="mm">{{en2mm($totalForeign)}} ဦး</span>
                                    <span class="en">{{$totalForeign}} people</span>
                                @endif
                                </td>
                            </tr>
                            <tr>
                                <td>2</td>
                                <td>
                                    <span class="mm">ပြည်တွင်း</span>
                                    <span class="en">Local</span>
                                </td>
                                <td>
                                    @if ($proposalLocal == 0)
                                    -
                                @else
                                    <span class="mm">{{en2mm($proposalLocal)}} ဦး</span>
                                    <span class="en">{{$proposalLocal}} people</span>
                                @endif
                                </td>
                                <td>
                                    @if ($totalLocalInc == 0)
                                    -
                                @else
                                    <span class="mm">{{en2mm($totalLocalInc)}} ဦး</span>
                                    <span class="en">{{$totalLocalInc}} people</span>
                                @endif
                                </td>
                                <td>
                                    @if ($localIncreaseNow == 0)
                                    -
                                @else
                                    <span class="mm">{{en2mm($localIncreaseNow)}} ဦး</span>
                                    <span class="en">{{$localIncreaseNow}} people</span>
                                @endif
                                </td>
                                <td>
                                    @if ($totalLocal == 0)
                                    -
                                @else
                                    <span class="mm">{{en2mm($totalLocal)}} ဦး</span>
                                    <span class="en">{{$totalLocal}} people</span>
                                @endif
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <br>
                <div class="row">
                    <div class="col-md-12">
                        <label>
                            <span class="en">Details of the additional employee</span>
                            <span class="mm">တိုးမြှင့်သည့်လူဦးရေအသေးစိတ်</span>
                        </label>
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
                                <th class="en">Foreign</th>
                                <th class="mm">ပြည်ပ</th>
                                <th class="en">Local</th>
                                <th class="mm">ပြည်တွင်း</th>
                                <th class="en">Total</th>
                                <th class="mm">စုစုပေါင်း</th>
                            </tr>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $i = 1;
                            @endphp
                            @foreach ($local_foreign_quantities as $result)
                                <tr>
                                    <td>{{ $i++ }}</td>
                                    <td>{{ $result->position->PositionName }}</td>
                                    <td>{{ $result->foreign_quantity }}</td>
                                    <td>{{ $result->local_quantity }}</td>
                                    <td>{{ $result->foreign_quantity + $result->local_quantity }}</td>
                                </tr>
                            @endforeach

                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="container mb-5">
            <a href="{{ route('home') }}" class="btn btn-outline-danger">Cancel</a>
        </div>
    </div>



    <!-- ------------------------------------------------------------------------------------------------------------------------------ -->
@endsection

@section('scripts')
    {{-- <script>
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
    </script> --}}
@endsection
