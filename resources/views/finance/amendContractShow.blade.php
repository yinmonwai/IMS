@extends('layouts.customLayout')


@section('navbar')
    <x-navbar />
@endsection


@section('content')
    <style>
        .tabcontent {
            margin-left: 25px;
            width: 96%;
            padding: 10px;
            border: 1px solid #eae5e5;
        }

        @media screen and (min-width: 676px) {
            .modal-dialog {
                max-width: 700px;
                /* New width for default modal */
            }
        }
    </style>

    <div class="container">
        <div class="tabcontent mt-5">
            <div class="row">
                <div class="col-md-10">
                </div>

                <div class="col-md-2">
                    <p>
                    <p class="mm">
                        ရက်စွဲ : <span id="date1"></span>
                    </p>
                    <p class="en">
                        Date : <span id="date2"></span>
                    </p>
                </div>

                <input type="text" hidden id="date_sourceID"
                    value="{{ \Carbon\Carbon::parse(now())->format('d-m-Y') }}" />
                <script>
                    $(document).ready(function() {
                        var dd = document.getElementById("date_sourceID").value;
                        document.getElementById("date1").innerHTML = uniConvert(dd);
                        document.getElementById("date2").innerHTML = dd;
                    });
                </script>
            </div>
            <div class="row mt-3">
                <div class="col-md-2">
                    <p class="mm">အကြောင်းအရာ ။</p>
                    <p class="en">Content -</p>

                </div>
                <div class="col-md-10">
                    <span style="line-height:200%;">
                        <strong>
                            <span class="en">{{ $application_head->profile->CompanyName }}'s request for permission to amend the contract signed with the government department/organization</span>
                            <span class="mm">{{ $application_head->profile->CompanyName }} မှ
                                {{ $application_head->subject }}</span>
                        </strong>
                    </span>
                </div>
            </div>
            <br>

            <table class="table table-bordered m-2 text-center">
                <thead>
                    <th width="50%"><span class="en">Original</span><span class="mm">မူလ</span></th>
                    <th><span class="en">Amend</span><span class="mm">ယခုပြင်ဆင်ချက်</span></th>
                </thead>
                <tbody>
                    @foreach ($amend as $val)
                        <tr>
                            <td>{{ $val->Original }}</td>
                            <td>{{ $val->Amend }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <br>
            <div class="mx-2">
                <h4 class="mb-4"><span class="en">Attachments</span><span class="mm">ဖိုင်တွဲများ</span></h4>
                @foreach ($attaches as $attach)
                    <div class="row">
                        <div class="col">
                            <p class="en">{{ $attach->attach_description->name }}</p>
                            <p class="mm">{{ $attach->attach_description->nameMM }}</p>
                        </div>
                        <div class="col">
                            <a href="{{ route('file', $attach->path) }}" class="btn btn-outline-green">View</a>
                        </div>
                    </div>
                    <hr class="text-center" style="max-width: 95%;">
                @endforeach
            </div>
            <div class=" d-flex justify-content-start mt-3">
                <a href="{{ route('home') }}" class="btn btn-outline-dark">Back</a>
            </div>
        </div>
        <br><br>
    @endsection
