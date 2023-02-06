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
                            <strong>{{ $application_head->subject }}</strong>
                        </span>
                    </div>
                </div>

                <br>



                <div class="row mt-3">
                    <table class="table table-bordered table-responsive" id="TableHeader">
                        <thead>
                            <tr>
                                <th></th>
                                <th>မူလအဆိုပြု</th>
                                <th>တိုးမြှင့်ခွင့်ပြုပြီး</th>
                                <th>စုစုပေါင်း</th>
                                <th>ခန့်ထား</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>ပြည်တွင်းဝန်ထမ်း</td>
                                <td id="foreignProposal"></td>
                                <td id="foreignPreviouseIncrease"></td>
                                <td id="foreignTotal"></td>
                                <td id="foreignAppointed"></td>

                            </tr>
                            <tr>
                                <td>နိုင်ငံခြားသားဝန်ထမ်း</td>
                                <td id="localProposal"></td>
                                <td id="localPreviouseIncrease"></td>
                                <td id="localTotal"></td>
                                <td id="localAppointed"></td>
                            </tr>

                        </tbody>
                    </table>
                </div>
                <br>

                {{-- Applicant detail --}}
                <div class="row mt-3">
                    <table class="table table-bordered table-responsive text-center" id="TableHeader">
                        <thead>
                            <tr>
                                <th>စဉ်</th>
                                <th>ခန့်ထားမည့်<br>နိုင်ငံခြားသား<br>အမည်</th>
                                <th>Passport<br>သက်တမ်း</th>
                                <th>နေထိုင်ခွင့်<br>သက်တမ်း</th>
                                <th>ပညာ<br>အရည်အချင်း</th>
                                <th>မြန်မာနိုင်ငံသို့<br>ရောက်ရှိသည့်နေ့</th>
                                <th>တင်ပြသည့်နေ့</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $i = 1;
                            @endphp

                            @foreach ($application_details as $ad)
                                <tr>
                                    <td>{{ $i++ }}</td>
                                    <td>{{ $ad->LabourName }}</td>
                                    <td>{{ \Carbon\Carbon::parse($ad->PassportExpireDate)->format('d-m-Y') }}</td>
                                    <td>{{ \Carbon\Carbon::parse($ad->StayExpireDate)->format('d-m-Y') }}</td>
                                    <td>
                                        @foreach ($ad->education as $edu)
                                            {{ $edu->EducationBackground }}
                                        @endforeach

                                    </td>
                                    <td>{{ \Carbon\Carbon::parse($ad->ArrivalDate)->format('d-m-Y') }}</td>
                                    <td>{{ \Carbon\Carbon::parse($application_head->FirstApplyDate)->format('d-m-Y') }}
                                    </td>

                                    {{-- htet --}}
                                    <td>
                                        <a data-toggle="modal" id="attachBtn" data-target="#attachModal"
                                            data-attr="{{ route('appInvestorAttach', $ad->id) }}" title="show"
                                            class="btn btn-sm btn-outline-primary"> ...
                                        </a>
                                    </td>
                                </tr>
                            @endforeach

                        </tbody>
                    </table>

                    <!-- attach modal -->
                    <div class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" id="attachModal" tabindex="-1" role="dialog"
                        aria-labelledby="attachModalLabel" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered" role="document">
                            <div class="modal-content">

                                <div class="modal-body" id="attachBody">
                                    <div>
                                        <!-- the result to be displayed apply here -->
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    {{-- attach modal --}}
    <script type="text/javascript">
        $(document).on('click', '#attachBtn', function(event) {
            event.preventDefault();
            let href = $(this).attr('data-attr');
            $.ajax({
                url: href,
                beforeSend: function() {
                    $('#loader').show();
                },
                // return the result
                success: function(result) {
                    $('#attachModal').modal("show");
                    $('#attachBody').html(result).show();
                },
                complete: function() {
                    $('#loader').hide();
                },
                error: function(jqXHR, testStatus, error) {
                    console.log(error);
                    alert("Page " + href + " cannot open. Error:" + error);
                    $('#loader').hide();
                },
                timeout: 8000
            })
        });
    </script>

    <!-- ------------------------------------------------------------------------------------------------------------------------------ -->
@endsection

@section('scripts')
    <script>
        $(document).ready(function() {
            let totalLocalInc = {{ $totalLocalInc }};
            let totalForeignInc = {{ $totalForeignInc }};

            if (totalForeignInc == 0) {
                $('#foreignPreviouseIncrease').text('-');
            } else {
                $('#foreignPreviouseIncrease').text(myanmarNumToWord.convertToBurmeseNumber(
                    {{ $totalForeignInc }}) + ' ဦး');
            }
            if (totalLocalInc == 0) {
                $('#localPreviouseIncrease').text('-');
            } else {
                $('#localPreviouseIncrease').text(myanmarNumToWord.convertToBurmeseNumber({{ $totalLocalInc }}) +
                    ' ဦး');

            }

            $('#foreignProposal').text(myanmarNumToWord.convertToBurmeseNumber({{ $proposalForeign }}) + ' ဦး');
            $('#foreignTotal').text(myanmarNumToWord.convertToBurmeseNumber({{ $totalForeign }}) + ' ဦး');
            $('#foreignAppointed').text(myanmarNumToWord.convertToBurmeseNumber({{ $finishLabour }}) + ' ဦး ');

            $('#localAppointed').text(myanmarNumToWord.convertToBurmeseNumber({{ $permitList }}) + ' ဦး ');
            $('#localProposal').text(myanmarNumToWord.convertToBurmeseNumber({{ $proposalLocal }}) + ' ဦး');
            $('#localTotal').text(myanmarNumToWord.convertToBurmeseNumber({{ $totalLocal }}) + ' ဦး');
        });
    </script>
@endsection
