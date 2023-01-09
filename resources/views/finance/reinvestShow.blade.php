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
                <p><span class="eng">Reinvestment budget year</span><span
                        class="mm">ပြန်လည်ရင်းနှီးမြှုပ်နှံမည့်ဘဏ္ဍာနှစ်</span> -
                    {{ $reinvest->ReinvestBudgetYear }}({{ $reinvest->FromDate }} မှ {{ $reinvest->ToDate }} အထိ)</p>
                <p><span class="eng">Reinvestment Profit</span><span class="mm">ပြန်လည်ရင်းနှီးမြှုပ်နှံမည့်
                        အမြတ်ငွေ</span> - {{ $reinvest->Profit }}</p>
            </div>

            <br>
            <div class="mx-2">
                <h4 class="mb-4"><span class="eng">Attachments</span><span class="mm">ဖိုင်တွဲများ</span></h4>
                @foreach ($attaches as $attach)
                    <div class="row">
                        <div class="col">
                            <p>{{ $attach->attach_description->name }}</p>
                        </div>
                        <div class="col">
                            <a href="{{ URL::to($attach->path) }}" class="btn btn-outline-green">View</a>
                        </div>
                    </div>
                    <hr class="text-center" style="max-width: 95%;">
                @endforeach
            </div>
        </div>
        <br><br>
    @endsection
