@extends('layouts.customLayout')

@section('navbar')
    <x-navbar />
@endsection

@section('content')
    <style>
        .accordion-body.main-body {
            border: 1px solid #00AB46;
        }

        .accordion-body {
            border-top: 1px solid #00AB46;
            /* border-bottom: 1px solid #00AB46; */

            /* border-left: 2px solid #00AB46; */
            /* border-right: 2px solid #00AB46; */

            /* border-radius: 3px; */
        }

        .accordion-button {
            font-weight: bold;
            color: #00AB46;
            background: none;
        }

        .accordion-button:focus {
            border-color: #fff;
            box-shadow: none;
        }

        .accordion-button:not(.collapsed) {
            color: #00AB46;
            background: none;
        }

        .accordion-button::after {
            background-image: url({{ asset('assets/images/accordion_icons/add-circle.png') }});
        }

        .accordion-button:not(.collapsed)::after {
            background-image: url({{ asset('assets/images/accordion_icons/minus-circle.png') }});
        }


        .accordion-item-link {
            display: inline-block;
            padding: 1rem 1.25rem;
            color: #000;
            text-decoration: none;
        }
    </style>
    <section class="py-3">
        <div class="container-fluid mb-5">
            <div class="container">
                <h4 class="ms-3"><span class="en">Applicable Forms</span><span
                        class="mm">လျှောက်ထားနိုင်သည့်လျှောက်လွှာများ</span></h4>
                @if (session('payment_fail'))
                    <div class="alert alert-danger alert-dismissible fade show mt-4" role="alert">
                        {{ session('payment_fail') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
            </div>
        </div>
        <div class="container">
            <div id="" class="accordion accordion-flush">
                {{-- <div class="accordion-item my-3">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#investment-capital">
                            <span class="en">Investment Capital</span>
                            <span class="mm">ရင်းနှီးမြှုပ်နှံမှု ငွေကြေးအရင်းအနှီး</span>
                        </button>
                    </h2>
                    <div id="investment-capital" class="accordion-collapse collapse main-collapse"
                        data-bs-parent="#mainAccordion">
                        <div class=" main-body">
                            <div id="subAccordion" class="accordion">
                                <div class="accordion-item">
                                    <div class="accordion-collapse collapse show">
                                        <div class="accordion-body">
                                            <table class="table table-bordered border-success text-center">
                                                <thead>
                                                    <tr>
                                                        <th><span class="en">Form No</span> <span
                                                                class="mm">လျှောက်လွှာနံပါတ်</span> </th>
                                                        <th><span class="en">Information</span> <span
                                                                class="mm">အကြောင်းအရာ</span> </th>
                                                        <th><span class="en">Service Fees</span> <span
                                                                class="mm">ဝန်ဆောင်ခ</span> </th>
                                                        <th><span class="en">Penalty Fees</span> <span
                                                                class="mm">ဒဏ်ကြေး</span> </th>
                                                        <th><span class="en">Action</span> <span
                                                                class="mm">လုပ်ဆောင်ချက်</span> </th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($ic as $item)
                                                        <tr>
                                                            <td>
                                                                @if (env('APP_DEBUG'))
                                                                    ({{ $item['id'] }})
                                                                @endif
                                                                {{ $item['formNo'] }}
                                                            </td>
                                                            <td>
                                                                <span class="mm">{{ $item['nameMM'] }}</span>
                                                                <span class="en">{{ $item['name'] }}</span>
                                                            </td>
                                                            <td>
                                                                @if ($item['Fee'])
                                                                    <span class="mm">{{ $item['mmFee'] }} ကျပ်</span>
                                                                    <span class="en">{{ $item['Fee'] }} MMK</span>
                                                                @else
                                                                    -
                                                                @endif
                                                            </td>
                                                            <td>
                                                                @if ($item['lateFee'])
                                                                    <span class="mm">{{ $item['mmlateFee'] }}
                                                                        ကျပ်</span>
                                                                    <span class="en">{{ $item['lateFee'] }} MMK</span>
                                                                @else
                                                                    -
                                                                @endif
                                                            </td>
                                                            @php
                                                                $formRoute = null;
                                                                if ($item['routeName'] && $item['routeParameter']) {
                                                                    $formRoute = route($item['routeName'], $item['routeParameter']);
                                                                } elseif ($item['routeName']) {
                                                                    $formRoute = route($item['routeName']);
                                                                } else {
                                                                    $formRoute = '';
                                                                }
                                                            @endphp
                                                            <td>
                                                                @if ($item['routeName'])
                                                                    <a href="{{ $formRoute }}"
                                                                        class="btn btn-sm btn-success">Apply</a>
                                                                @endif
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div> --}}

                <div class="accordion-item my-3">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#business-operation">
                            <span class="en">Business Operation</span>
                            <span class="mm">စီးပွားရေးဆိုင်ရာ ပြုပြင်ခြင်း</span>
                        </button>
                    </h2>
                    <div id="business-operation" class="accordion-collapse collapse main-collapse"
                        data-bs-parent="#mainAccordion">
                        <div class=" main-body">
                            <div id="subAccordion" class="accordion">
                                <div class="accordion-item">
                                    <div class="accordion-collapse collapse show">
                                        <div class="accordion-body">
                                            <table class="table table-bordered border-success text-center">
                                                <thead>
                                                    <tr>
                                                        <th><span class="en">Form Name</span> <span
                                                                class="mm">လျှောက်လွှာအမည်</span> </th>
                                                        <th><span class="en">Information</span> <span
                                                                class="mm">အကြောင်းအရာ</span> </th>
                                                        <th><span class="en">Service Fees</span> <span
                                                                class="mm">ဝန်ဆောင်ခ</span> </th>
                                                        <th><span class="en">Penalty Fees</span> <span
                                                                class="mm">ဒဏ်ကြေး</span> </th>
                                                        <th><span class="en">Action</span> <span
                                                                class="mm">လုပ်ဆောင်ချက်</span> </th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($bo as $item)
                                                        <tr>
                                                            <td>
                                                                @if (env('APP_DEBUG'))
                                                                    ({{ $item['id'] }})
                                                                @endif
                                                                {{ $item['formNo'] }}
                                                            </td>
                                                            <td>
                                                                <span class="mm">{{ $item['nameMM'] }}</span>
                                                                <span class="en">{{ $item['name'] }}</span>
                                                            </td>
                                                            <td>
                                                                @if ($item['Fee'])
                                                                    <span class="mm">{{ $item['mmFee'] }} ကျပ် (တစ်ဦးလျှင်)</span>
                                                                    <span class="en">{{ $item['Fee'] }} MMK (Each person)</span>
                                                                @else
                                                                    -
                                                                @endif
                                                            </td>
                                                            <td>
                                                                @if ($item['lateFee'])
                                                                    <span class="mm">{{ $item['mmlateFee'] }}
                                                                        ကျပ်</span>
                                                                    <span class="en">{{ $item['lateFee'] }} MMK</span>
                                                                @else
                                                                    -
                                                                @endif
                                                            </td>
                                                            @php
                                                                $formRoute = null;
                                                                if ($item['routeName'] && $item['routeParameter']) {
                                                                    $formRoute = route($item['routeName'], $item['routeParameter']);
                                                                } elseif ($item['routeName']) {
                                                                    $formRoute = route($item['routeName']);
                                                                } else {
                                                                    $formRoute = '';
                                                                }
                                                            @endphp
                                                            <td>
                                                                @if ($item['routeName'])
                                                                    <a href="{{ $formRoute }}"
                                                                        class="btn btn-sm btn-success">Apply</a>
                                                                @endif
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                {{-- <div class="accordion-item my-3">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#investment-amendment">
                            <span class="en">Investment Amendment</span>
                            <span class="mm">ရင်းနှီးမြှုပ်နှံမှု ပြောင်းလဲခြင်း</span>
                        </button>
                    </h2>
                    <div id="investment-amendment" class="accordion-collapse collapse main-collapse"
                        data-bs-parent="#mainAccordion">
                        <div class=" main-body">
                            <div id="subAccordion" class="accordion">
                                <div class="accordion-item">
                                    <div class="accordion-collapse collapse show">
                                        <div class="accordion-body">
                                            <table class="table table-bordered border-success text-center">
                                                <thead>
                                                    <tr>
                                                        <th><span class="en">Form Name</span> <span
                                                                class="mm">လျှောက်လွှာအမည်</span> </th>
                                                        <th><span class="en">Information</span> <span
                                                                class="mm">အကြောင်းအရာ</span> </th>
                                                        <th><span class="en">Service Fees</span> <span
                                                                class="mm">ဝန်ဆောင်ခ</span> </th>
                                                        <th><span class="en">Penalty Fees</span> <span
                                                                class="mm">ဒဏ်ကြေး</span> </th>
                                                        <th><span class="en">Action</span> <span
                                                                class="mm">လုပ်ဆောင်ချက်</span> </th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($ia as $item)
                                                        <tr>
                                                            <td>
                                                                @if (env('APP_DEBUG'))
                                                                    ({{ $item['id'] }})
                                                                @endif
                                                                {{ $item['formNo'] }}
                                                            </td>
                                                            <td>
                                                                <span class="mm">{{ $item['nameMM'] }}</span>
                                                                <span class="en">{{ $item['name'] }}</span>
                                                            </td>
                                                            <td>
                                                                @if ($item['Fee'])
                                                                    <span class="mm">{{ $item['mmFee'] }} ကျပ်</span>
                                                                    <span class="en">{{ $item['Fee'] }} MMK</span>
                                                                @else
                                                                    -
                                                                @endif
                                                            </td>
                                                            <td>
                                                                @if ($item['lateFee'])
                                                                    <span class="mm">{{ $item['mmlateFee'] }}
                                                                        ကျပ်</span>
                                                                    <span class="en">{{ $item['lateFee'] }} MMK</span>
                                                                @else
                                                                    -
                                                                @endif
                                                            </td>
                                                            @php
                                                                $formRoute = null;
                                                                if ($item['routeName'] && $item['routeParameter']) {
                                                                    $formRoute = route($item['routeName'], $item['routeParameter']);
                                                                } elseif ($item['routeName']) {
                                                                    $formRoute = route($item['routeName']);
                                                                } else {
                                                                    $formRoute = '';
                                                                }
                                                            @endphp
                                                            <td>
                                                                @if ($item['routeName'])
                                                                    <a href="{{ $formRoute }}"
                                                                        class="btn btn-sm btn-success">Apply</a>
                                                                @endif
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div> --}}
                <div class="accordion-item my-3">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#reporting">
                            <span class="en">Reporting</span>
                            <span class="mm">အစီရင်တင်ပြခြင်း</span>
                        </button>
                    </h2>
                    <div id="reporting" class="accordion-collapse collapse main-collapse"
                        data-bs-parent="#mainAccordion">
                        <div class=" main-body">
                            <div id="subAccordion" class="accordion">
                                <div class="accordion-item">
                                    <div class="accordion-collapse collapse show">
                                        <div class="accordion-body">
                                            <table class="table table-bordered border-success text-center">
                                                <thead>
                                                    <tr>
                                                        <th><span class="en">Form Name</span> <span
                                                                class="mm">လျှောက်လွှာအမည်</span> </th>
                                                        <th><span class="en">Information</span> <span
                                                                class="mm">အကြောင်းအရာ</span> </th>
                                                        <th><span class="en">Service Fees</span> <span
                                                                class="mm">ဝန်ဆောင်ခ</span> </th>
                                                        <th><span class="en">Penalty Fees</span> <span
                                                                class="mm">ဒဏ်ကြေး</span> </th>
                                                        <th><span class="en">Action</span> <span
                                                                class="mm">လုပ်ဆောင်ချက်</span> </th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($ir as $item)
                                                        <tr>
                                                            <td>
                                                                @if (env('APP_DEBUG'))
                                                                    ({{ $item['id'] }})
                                                                @endif
                                                                {{ $item['formNo'] }}
                                                            </td>
                                                            <td>
                                                                <span class="mm">{{ $item['nameMM'] }}</span>
                                                                <span class="en">{{ $item['name'] }}</span>
                                                            </td>
                                                            <td>
                                                                @if ($item['Fee'])
                                                                    <span class="mm">{{ $item['mmFee'] }} ကျပ်</span>
                                                                    <span class="en">{{ $item['Fee'] }} MMK</span>
                                                                @else
                                                                    -
                                                                @endif
                                                            </td>
                                                            <td>
                                                                @if ($item['lateFee'])
                                                                    <span class="mm">{{ $item['mmlateFee'] }}
                                                                        ကျပ်</span>
                                                                    <span class="en">{{ $item['lateFee'] }} MMK</span>
                                                                @else
                                                                    -
                                                                @endif
                                                            </td>
                                                            @php
                                                                $formRoute = null;
                                                                if ($item['routeName'] && $item['routeParameter']) {
                                                                    $formRoute = route($item['routeName'], $item['routeParameter']);
                                                                } elseif ($item['routeName']) {
                                                                    $formRoute = route($item['routeName']);
                                                                } else {
                                                                    $formRoute = '';
                                                                }
                                                            @endphp
                                                            <td>
                                                                @if ($item['routeName'])
                                                                    <a href="{{ $formRoute }}"
                                                                        class="btn btn-sm btn-success">Apply</a>
                                                                @endif
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                {{-- <div class="accordion-item my-3">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#other_issue">
                            <span class="en">Other Issue</span>
                            <span class="mm">အခြား ပြဿနာများ</span>
                        </button>
                    </h2>
                    <div id="other_issue" class="accordion-collapse collapse main-collapse"
                        data-bs-parent="#mainAccordion">
                        <div class=" main-body">
                            <div id="subAccordion" class="accordion">
                                <div class="accordion-item">
                                    <div class="accordion-collapse collapse show">
                                        <div class="accordion-body">
                                            <table class="table table-bordered border-success text-center">
                                                <thead>
                                                    <tr>
                                                        <th><span class="en">Form Name</span> <span
                                                                class="mm">လျှောက်လွှာအမည်</span> </th>
                                                        <th><span class="en">Information</span> <span
                                                                class="mm">အကြောင်းအရာ</span> </th>
                                                        <th><span class="en">Service Fees</span> <span
                                                                class="mm">ဝန်ဆောင်ခ</span> </th>
                                                        <th><span class="en">Penalty Fees</span> <span
                                                                class="mm">ဒဏ်ကြေး</span> </th>
                                                        <th><span class="en">Action</span> <span
                                                                class="mm">လုပ်ဆောင်ချက်</span> </th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($oi as $item)
                                                        <tr>
                                                            <td>
                                                                @if (env('APP_DEBUG'))
                                                                    ({{ $item['id'] }})
                                                                @endif
                                                                {{ $item['formNo'] }}
                                                            </td>
                                                            <td>
                                                                <span class="mm">{{ $item['nameMM'] }}</span>
                                                                <span class="en">{{ $item['name'] }}</span>
                                                            </td>
                                                            <td>
                                                                @if ($item['Fee'])
                                                                    <span class="mm">{{ $item['mmFee'] }} ကျပ်</span>
                                                                    <span class="en">{{ $item['Fee'] }} MMK</span>
                                                                @else
                                                                    -
                                                                @endif
                                                            </td>
                                                            <td>
                                                                @if ($item['lateFee'])
                                                                    <span class="mm">{{ $item['mmlateFee'] }}
                                                                        ကျပ်</span>
                                                                    <span class="en">{{ $item['lateFee'] }} MMK</span>
                                                                @else
                                                                    -
                                                                @endif
                                                            </td>
                                                            @php
                                                                $formRoute = null;
                                                                if ($item['routeName'] && $item['routeParameter']) {
                                                                    $formRoute = route($item['routeName'], $item['routeParameter']);
                                                                } elseif ($item['routeName']) {
                                                                    $formRoute = route($item['routeName']);
                                                                } else {
                                                                    $formRoute = '';
                                                                }
                                                            @endphp
                                                            <td>
                                                                @if ($item['routeName'])
                                                                    <a href="{{ $formRoute }}"
                                                                        class="btn btn-sm btn-success">Apply</a>
                                                                @endif
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div> --}}
            </div>
        </div>
        <br><br>
    </section>
@endsection

{{-- just for development --}}
@if (env('APP_DEBUG'))
    @section('scripts')
        <script>
            $('.accordion-header').hide().find('button').click()
        </script>
    @endsection
@endif
