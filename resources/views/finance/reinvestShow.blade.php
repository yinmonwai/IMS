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
                <p class="mm">ပြန်လည်ရင်းနှီးမြှုပ်နှံမည့်ဘဏ္ဍာနှစ် -
                    {{ en2mmNumber($reinvest->ReinvestBudgetYear) }}({{ en2mmNumber($reinvest->FromDate) }} မှ {{ en2mmNumber($reinvest->ToDate) }} အထိ)
                </p>
                <p class="en"> Reinvestment Budget Year -
                    {{ $reinvest->ReinvestBudgetYear }} (From{{ $reinvest->FromDate }} To {{ $reinvest->ToDate }})
                </p>
                <p class="mm">ပြန်လည်ရင်းနှီးမြှုပ်နှံမည့် အမြတ်ငွေ - {{ en2mmNumber($reinvest->Profit) }}</p>
                <p class="en">Reinvestment Profit - {{ $reinvest->Profit }}</p>
            </div>
            <?php
                function en2mmNumber($content)
                {
                    $en = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];
                    $my = ['၀', '၁', '၂', '၃', '၄', '၅', '၆', '၇', '၈', '၉'];

                    return str_replace($en, $my, (string) $content);
                }
            ?>

            <br>
            <div class="mx-2">
                <h4 class="mb-4"><span class="en">Attachments</span><span class="mm">ဖိုင်တွဲများ</span></h4>
                @foreach ($attaches as $attach)
                    <div class="row">
                        <div class="col">
                            <p class="mm">{{ $attach->attach_description->nameMM }}</p>
                            <p class="en">{{ $attach->attach_description->name }}</p>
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
