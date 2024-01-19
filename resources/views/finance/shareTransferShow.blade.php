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
                            <span class="mm">ရက်စွဲ : {{formatDateMM(now())}} </span>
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
                            <span class="en">Subject :</span>
                        </p>
                    </div>
                    <div class="col-md-10">
                        <span style="line-height:200%;">
                            <strong>
                                <span class="mm">{{ $application_head->profile->CompanyName }} မှ
                                {{ $application_head->subject }}</span>
                                <span class="en">{{ $application_head->profile->CompanyName }}'s
                                    submission to allow transfer of shares</span>
                            </strong>
                        </span>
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
                <br>
                <div class="row mt-3 ">
                    <h6>
                        <span class="mm">မူလ</span>
                        <span class="en">As Per Proposal</span>
                    </h6>
                    {{-- <table class="table table-bordered table-responsive text-center">
                        <thead>
                            <tr>
                                <th><span class="mm">ကုမ္ပဏီအမည်</span> <span class="en">Company Name</span></th>
                                <th><span class="mm">ဖွဲ့စည်းတည်ထောင်သည့်နိုင်ငံ</span> <span
                                        class="en">Incorporated Country</span></th>
                                <th><span class="mm">ရင်နှီးမြှုပ်နှံသည့်အချိုး</span> <span class="en">Investment
                                        Ratio</span></th>
                            </tr>
                        </thead>
                        <tbody>


                            @foreach ($shareTransferHistory as $result)
                                <tr>

                                    @if ($result->name != null)
                                        <td>{{ $result->name }}</td>
                                    @elseif($result->CompanyName != null)
                                        <td>{{ $result->CompanyName }}</td>
                                    @elseif($result->GovernmentName != null)
                                        <td>{{ $result->GovernmentName }}</td>
                                    @endif
                                    <td>{{ $result->country?->CountryName }}{{$result->nationality?->NationalityName}}</td>
                                    <td>{{ $result->ratio }}</td>
                                </tr>
                            @endforeach

                        </tbody>
                    </table> --}}
                    <input type="hidden" id="show_id" value="{{ $show_id }}"/>
                    @include('proposal.shareholder-table',[
                        'class' => 'shareHolderTableShowOrigin',  //class name for shareholders show
                        'actionOrNot' => 0, // hide action
                        'status' => 'origin'
                    ])
                </div>
                <div class="row mt-3 ">
                    <h6>
                        <span class="mm">ယခုပြင်ဆင်ချက်</span>
                        <span class="en">Amendment</span>
                    </h6>
                    {{-- <table class="table table-bordered table-responsive text-center">
                        <thead>
                            <tr>
                                <th><span class="mm">ကုမ္ပဏီအမည်</span> <span class="en">Company Name</span></th>
                                <th><span class="mm">ဖွဲ့စည်းတည်ထောင်သည့်နိုင်ငံ</span> <span
                                        class="en">Incorporated Country</span></th>
                                <th><span class="mm">ရင်နှီးမြှုပ်နှံသည့်အချိုး</span> <span class="en">Investment
                                        Ratio</span></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($shareTransfer as $result)
                                <tr>
                                    @if ($result->name != null)
                                        <td>{{ $result->name }}</td>
                                    @elseif($result->CompanyName != null)
                                        <td>{{ $result->CompanyName }}</td>
                                    @elseif($result->GovernmentName != null)
                                        <td>{{ $result->GovernmentName }}</td>
                                    @endif
                                    <td>{{ $result->country?->CountryName }}{{$result->nationality?->NationalityName}}</td>
                                    <td>{{ $result->ratio }}</td>
                                </tr>
                            @endforeach

                        </tbody>
                    </table> --}}
                    @include('proposal.shareholder-table',[
                        'class' => 'shareHolderTableShowAmend',
                        'actionOrNot' => 0,
                        'status' => 'amend'
                    ])
                </div>

                <div class="col-md-6" style="align">
                    @if ($application_head->status_id == 11)
                        <a href="{{ route('amendment.payment', $application_head->id) }}"class="btn btn-success">Make A
                            Payment</a>
                    @endif
                </div>
            </div>
            <h4 class="my-4">
                <span class="mm">ဖိုင်တွဲများ</span>
                <span class="en">Attachments</span>
            </h4>
            @foreach ($attaches as $attach)
                <div class="row border-bottom p-2">
                    <div class="col">
                        <p class="mm">{{ $attach->attach_description->nameMM }}</p>
                        <p class="en">{{ $attach->attach_description->name }}</p>
                    </div>
                    <div class="col">
                        <a href="{{ route('file',$attach->path) }}" class="btn btn-outline-green">View</a>
                    </div>
                </div>
            @endforeach
            @foreach ($addAttaches as $addAttach)
                <div class="row border-bottom p-2">
                    <div class="col">
                        <p>{{ $addAttach->description }}</p>
                    </div>
                    <div class="col">
                        <a href="@if ($addAttach->path) {{ route('file',$addAttach->path) }} @else # @endif" class="btn btn-outline-green">View</a>
                    </div>
                </div>
            @endforeach
            <div class=" d-flex justify-content-start mt-3">
                <a href="{{ route('home') }}" class="btn btn-outline-dark">Back</a>
            </div>
        </div>

    </div>
    </div>
    <script src="{{ mix('js/customJSFiles/amend/increaseInvPeriod.js') }}"></script>
    <!-- ------------------------------------------------------------------------------------------------------------------------------ -->
@endsection
