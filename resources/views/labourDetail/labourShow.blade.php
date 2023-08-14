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
                                <span class="mm">{{ $application_head->subject }}</span>
                                <span class="en">{{ $application_head->subject }}</span>
                            </strong>
                        </span>
                    </div>
                </div>

                <br>



                <div class="row mt-3">
                    <table class="table table-bordered table-responsive text-center" id="TableHeader">
                        <thead>
                            <tr>
                                <th><span class="mm">ဝန်ထမ်းအမျိုးအစား</span><span class="en">Type of employee</span></th>
                                <th><span class="mm">မူလအဆိုပြု</span><span class="en">Original proposal</span></th>
                                <th><span class="mm">တိုးမြှင့်ခွင့်ပြုပြီး</span><span class="en">Allowed to increase</span></th>
                                <th><span class="mm">စုစုပေါင်း</span><span class="en">Total</span></th>
                                <th><span class="mm">ခန့်ထား</span><span class="en">Appointed</span></th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><span class="mm">နိုင်ငံခြားသားဝန်ထမ်း</span><span class="en">Foreign Employee</span></td>
                                <td>
                                    @if($proposalForeign == 0)
                                        -
                                    @else
                                        <span class="mm">{{ en2mm($proposalForeign)}} ဦး</span><span class="en">{{$proposalForeign}} people </span>
                                    @endif
                                </td>
                                <td>
                                    @if($totalForeignInc == 0)
                                        -
                                    @else
                                        <span class="mm">{{ en2mm($totalForeignInc)}} ဦး</span><span class="en">{{$totalForeignInc}} people </span>
                                    @endif
                                </td>
                                <td>
                                    @if($totalForeign == 0)
                                        -
                                    @else
                                        <span class="mm">{{ en2mm($totalForeign)}} ဦး</span><span class="en">{{$totalForeign}} people </span>
                                    @endif
                                </td>
                                <td>
                                    @if($finishLabour == 0)
                                        -
                                    @else
                                        <span class="mm">{{ en2mm($finishLabour)}} ဦး</span><span class="en">{{$finishLabour}} people </span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <td><span class="mm">ပြည်တွင်းဝန်ထမ်း</span><span class="en">Local Employee</span></td>
                                <td>
                                    @if($proposalLocal == 0)
                                        -
                                    @else
                                        <span class="mm">{{ en2mm($proposalLocal)}} ဦး</span><span class="en">{{$proposalLocal}} people </span>
                                    @endif
                                </td>
                                <td>
                                    @if($totalLocalInc == 0)
                                        -
                                    @else
                                        <span class="mm">{{ en2mm($totalLocalInc)}} ဦး</span><span class="en">{{$totalLocalInc}} people </span>
                                    @endif
                                </td>
                                <td>
                                    @if($totalLocal == 0)
                                        -
                                    @else
                                        <span class="mm">{{ en2mm($totalLocal)}} ဦး</span><span class="en">{{$totalLocal}} people </span>
                                    @endif
                                </td>
                                <td>
                                    @if($permitList == 0)
                                        -
                                    @else
                                        <span class="mm">{{ en2mm($permitList)}} ဦး</span><span class="en">{{$permitList}} people </span>
                                    @endif
                                </td>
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
                                <th><span class="mm">စဉ်</span><span class="en">No.</span></th>
                                <th><span class="mm">ခန့်ထားမည့်<br>နိုင်ငံခြားသား<br>အမည်</span><span class="en">Name of the foreigner <br> to be appointed</span></th>
                                <th><span class="mm">နိုင်ငံကူးလက်မှတ်<br>သက်တမ်း</span><span class="en">Passport<br>lifespan</span></th>
                                <th><span class="mm">နေထိုင်ခွင့်<br>သက်တမ်း</span><span class="en">Residence permit lifespan</span></th>
                                <th><span class="mm">ပညာ<br>အရည်အချင်း</span><span class="en">Education</span></th>
                                <th><span class="mm">မြန်မာနိုင်ငံသို့<br>ရောက်ရှိသည့်နေ့</span><span class="en">The day of arrival in Myanmar</span></th>
                                <th><span class="mm">တင်ပြသည့်နေ့</span><span class="en">Date of submission</span></th>
                                <th><span class="mm">လျှောက်လွှာ ဖိုင်တွဲများ</span><span class="en">Application Attachments</span></th>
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
                                    <td><span class="mm">{{ formatDateMM($ad->PassportExpireDate) }}</span> <span class="en">{{ formatDateEN($ad->PassportExpireDate) }}</span></td>
                                    <td><span class="mm">{{ formatDateMM($ad->StayExpireDate) }}</span><span class="en">{{ formatDateEN($ad->StayExpireDate) }}</span></td>
                                    <td>
                                        @foreach ($ad->education as $edu)
                                            | {{ $edu->education_background?->edubackground}},
                                            {{ $edu->certificateNumber }},
                                            {{$edu->degreeName}},
                                            {{$edu->major}},
                                            {{$edu->certificateNo}},
                                            {{$edu->InstitutionName}}<br>
                                        @endforeach
                                    </td>
                                    <td><span class="mm">{{ formatDateMM($ad->ArrivalDate) }}</span> <span class="en">{{ formatDateEN($ad->ArrivalDate) }}</span></td>
                                    <td><span class="mm">{{ formatDateMM($ad->FirstApplyDate) }}</span> <span class="en">{{ formatDateEN($ad->FirstApplyDate) }}</span></td>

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
                <button type="button" onclick="history.back();" class="btn btn-outline-danger">Cancel</button>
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
    {{-- <script>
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
    </script> --}}
@endsection
