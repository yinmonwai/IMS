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
            <div class="row bg-light p-2 m-2">
                <p>
                    <span class="mm">ကုန်သွယ်လုပ်ငန်းခွန်နေ့စွဲ - {{ $commercialDate->CommercialDate }}</span>
                    <span class="en">Commercial Date - {{ $commercialDate->CommercialDate }}</span>
                </p>
                <p>
                    <span class="en">Reason - {{ $commercialDate->Reason }}</span>
                    <span class="mm">အကြောင်းပြချက် - {{ $commercialDate->Reason }} </span>
                </p>
            </div>

            <br>
            <div class="mx-2">
                <h4 class="mb-4">
                    <span class="mm">ဖိုင်တွဲများ</span>
                    <span class="en">Attachments</span>
                </h4>
                @foreach ($attaches as $attach)
                    <div class="row">
                        <div class="col">
                            <p>
                                <span class="mm">{{ $attach->attach_description->nameMM }}</span>
                                <span class="en">{{ $attach->attach_description->name }}</span>
                            </p>
                        </div>
                        <div class="col">
                            <a href="{{ URL::to($attach->path) }}" class="btn btn-outline-green">View</a>
                        </div>
                    </div>
                    <hr class="text-center" style="max-width: 95%;">
                @endforeach
            </div>
            <div class="container">
                <button type="button" onclick="history.back();" class="btn btn-outline-danger">Cancel</button>
            </div>
        </div>
        <br><br>
    @endsection
