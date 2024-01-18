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
    </style>
    <div class="container" style="margin-top: 100px;">
        @if ($errors->any())
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-triangle"></i> <!-- Font Awesome exclamation triangle icon -->
                <ul class="list-unstyled">
                    @foreach ($errors->all() as $error)
                        <li><i class="fas fa-caret-right"></i> {{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div id="NoteSheet" class="tabcontent mb-5">

            <div class="container mt-3">
                <div class="row">
                    <div class="col-md-10">

                    </div>

                    <div class="col-md-2">
                        <p>
                            <span class="mm">ရက်စွဲ : {{ formatDateMM(now()) }}</span>
                            <span class="en">Date : {{ formatDateEN(now()) }}</span>
                        </p>
                    </div>

                     <input type="text" hidden id="date_sourceID"
                        value="{{ \Carbon\Carbon::parse(now())->format('d-m-Y') }}" />
                    {{-- <script>
                        $(document).ready(function() {
                            var dd = document.getElementById("date_sourceID").value;
                            document.getElementById("date1").innerHTML = uniConvert(dd);
                            var dd = document.getElementById("date_sourceID").value;
                            document.getElementById("date2").innerHTML = uniConvert(dd);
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
                                <span class="en">{{ $application_head->profile->CompanyName }}'s
                                    foreign loan approval issue</span>
                            </strong>
                        </span>
                    </div>
                </div>

                <br>
                <div class="row">
                    <div class="col-md-12">
                        <label>
                           <span class="mm">ပြန်လည်ပြင်ဆင်ရမည့်အကြောင်းအရာ</span>
                           <span class="en">Information to be corrected</span>
                        </label>
                    </div>
                </div>
                <h5></h5>
                <div class="container formborder">
                    <form action="{{ route('financeUpdate', $application_head->id) }} " enctype="multipart/form-data"
                        method="POST">
                        @csrf
                        @foreach ($attaches as $attach)
                            <div class="row mb-2 border-bottom p-2">
                                <div class="col">
                                    <label>
                                        <span class="en">{{ $attach->attach_description->name }}</span>
                                        <span class="mm">{{ $attach->attach_description->nameMM }}</span>
                                    </label>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <input type="file" class="form-control" required
                                                name="attach{{ $attach->id }}" accept=".pdf">
                                        </div>
                                        <div class="col-md-2">
                                            <a href="{{ route('file', $attach->path) }}" class="btn btn-outline-green">View Old
                                                File</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach

                        @foreach ($addAttaches as $result)
                            <div class="row mb-2 border-bottom p-2">
                                <div class="col">
                                    <label>{{ $result->description }}</label>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <input type="file" class="form-control" required
                                                name="add_attach{{ $result->id }}" accept=".pdf">
                                        </div>
                                        <div class="col-md-2">
                                            <a href="{{ route('file', $result->path) }}" class="btn btn-outline-green">View Old
                                                File</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                        <!-- Name -->
                        <div class=" d-flex justify-content-end mt-5">
                            <button class="btn btn-green me-2">Submit</button>
                            <a href="{{ route('home') }}" class="btn btn-outline-danger">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- ------------------------------------------------------------------------------------------------------------------------------ -->
@endsection

@section('scripts')
@endsection
