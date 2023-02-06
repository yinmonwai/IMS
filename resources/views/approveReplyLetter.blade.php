@extends('layouts.customLayout')



@section('content')
    <!-- ---------------------------------------------------------------------------------------------------------------------------- -->
    <!-- jquery -->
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

        <div id="NoteSheet" class="tabcontent">

            <div class="container">
                <div class="row">
                    <div class="col-md-9">

                    </div>

                    <div class="col-md-3">

                        <input type="text" hidden id="approveLetterNo_sourceID"
                            value="{{ $application_head->ApprovedLetterNo }}" />
                        <input type="text" hidden id="approveDate_sourceID"
                            value="{{ \Carbon\Carbon::parse($application_head->ApprovedDate)->format('d-m-Y') }}" />

                        <script>
                            $(document).ready(function() {
                                var letter = @json($letter_head);
                                //console.log(letter);

                                var al = document.getElementById("approveLetterNo_sourceID").value;
                                var ad = document.getElementById("approveDate_sourceID").value;

                                document.getElementById("ApproveLetterNo").innerHTML = letter + uniConvert(al);
                                document.getElementById("ApproveDate").innerHTML = uniConvert(ad);
                            });
                        </script>

                        Approve Date: <span id="ApproveDate"></span> <br>
                        Letter No: <span id="ApproveLetterNo"></span>

                    </div>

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

                <p class="mt-4" style="font-weight: bold;">စိစစ်တင်ပြချက်</p>

                <div class="row mt-3">
                    <table class="table table-bordered table-responsive" id="TableHeader">
                        <thead>
                            <tr>
                                <th>စဉ်</th>
                                <th>ဝန်ထမ်း</th>
                                <th>မူလ</th>
                                <th>တိုးမြှင့်</th>
                                <th>စုစုပေါင်း</th>

                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>1</td>
                                <td>ပြည်ပ</td>
                                <td>78</td>
                                <td>22</td>
                                <td>345</td>

                            </tr>
                            <tr>
                                <td>2</td>
                                <td>55</td>
                                <td>67</td>
                                <td>88</td>
                                <td>686</td>


                            </tr>

                        </tbody>
                    </table>
                </div>
                <br>

                {{-- Applicant detail --}}
                <div class="row mt-3">
                    <table class="table table-bordered table-responsive" id="TableHeader">
                        <thead>
                            <tr>
                                <th>စဉ်</th>
                                <th>အမည်/ရာထူး</th>
                                <th>နိုင်ငံသား</th>
                                <th>နိုင်ငံကူး<br>လက်မှတ်</th>
                                <th>ပတ်စ်ပို့ထုတ်ပေးသည့်<br>ရက်စွဲ</th>
                                <th>ပတ်စ်ပို့ကုန်ဆုံးမည့်<br>ရက်စွဲ</th>
                                <th>နေထိုင်ခွင့် <br>ကုန်ဆုံးမည့်နေ</th>
                                <th>မြန်မာနိုင်ငံသို့<br>ရောက်ရှိသည့်နေ့</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $i = 1;
                            @endphp

                            @foreach ($application_details as $ad)
                                {{-- <h1>{{$vd->visa_detail_attachments}}</h1> --}}
                                <tr>
                                    <td>{{ $i++ }}</td>
                                    <td>
                                        {{ $ad->LabourName }}/
                                        {{ $ad->position->PositionNameMM }}
                                    </td>
                                    <td>{{ $ad->nationality->NationalityName }}</td>
                                    <td>{{ $ad->PassportNo }}</td>
                                    <td>{{ $ad->PassportIssueDate }}</td>
                                    <td>{{ $ad->PassportExpireDate }}</td>
                                    <td>{{ $ad->StayExpireDate }}</td>
                                    <td>{{ $ad->ArrivalDate }}</td>
                                    {{-- htet --}}
                                    <td>
                                        <a href="{{ route('applicationDetailAttach', $ad->id) }}"
                                            class="btn btn-outline-primary">. .</a>
                                    </td>
                                </tr>
                            @endforeach

                        </tbody>
                    </table>
                </div>



            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.3/jquery.min.js" integrity="sha512-STof4xm1wgkfm7heWqFJVn58Hm3EtS31XFaagaa8VMReCXAkQnJZ+jEy8PCC/iT18dFy95WcExNHFTqLyp72eQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script>
        $(document).ready(function() {
            $(document).on('change', '.id', function(e) {
                e.preventDefault();
                var id = $(this).val();
                //alert(id);

                if (id != 0) {
                    $.ajax({
                        url: '/toname',
                        data: {
                            "_token": "{{ csrf_token() }}",
                            "id": id
                        },
                        type: 'post',
                        dataType: 'json',
                        success: function(result) {
                            $('#torank').empty();
                            $.each(result, function(k, v) {
                                var torank = document.getElementById('torank');

                                torank.value = v.RankNameMM;

                            });

                        },
                        error: function() {
                            //handle errors
                            alert('error...');
                        }
                    });
                } else {
                    // $('#torank').empty();
                    $('#torank').val('');
                }
            });
        });
    </script>

    <!-- ------------------------------------------------------------------------------------------------------------------------------ -->
@endsection

@section('scriptsAdmin')
    <script src="{{ asset('js/customJSFiles/admins/admins.js') }}"></script>
@endsection
