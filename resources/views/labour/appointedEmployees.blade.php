@extends('layouts.customLayout')

@section('navbar')
    <x-navbar />
@endsection

@section('content')
    <div class="container px-5">
        <div class="row">
            <div class="col-11">
                <h4 class="text-secondary"><span class="en">Appointed Employees</span><span
                        class="mm">ခန့်အပ်ထားသောဝန်ထမ်းများ</span></h4>
            </div>
            <div class="col-1">
                <p class="fw-bold text-end">IR1</p>
            </div>
        </div>
    </div>
    <div id="headers-section" class="mx-auto d-flex align-items-center justify-content-around" style="width: 90%;">

        {{-- <div> --}}

            {{-- Backend Modify - * Add dynamic value to '12' --}}
            {{-- <p class="mt-3">

                <span class="en">Proposal Foregin Employees {{ $proposalForeign }} and Local Employees
                    {{ $proposalLocal }}</span><span class="mm">အဆိုပြုချက်ပါပြည်ပ ၀န်ထမ်း {{ $proposalForeign }}
                    ဦးနှင့် ပြည်တွင်း ဝန်ထမ်း {{ $proposalLocal }} ဦး ရှိသည်။</span>
                <br>
                <span class="en"> Foregin Employees {{ $totalForeignInc }} Increased and Local Employees
                    {{ $totalLocalInc }} Increased </span><span class="mm"> ပြည်ပ၀န်ထမ်း{{ $totalForeignInc }} ဦး နှင့်
                    ပြည်တွင်း၀န်ထမ်း {{ $totalLocalInc }} ဦး တိုးမြင့်ခဲ့သည်</span>
                <br> --}}
                {{-- <span class="en"> {{ $totalForeign - $finishLabour }} foreign employees and
                    {{ $totalLocal - $permitList }}
                    local employees left to apply </span><span class="mm">
                    ပြည်ပ၀န်ထမ်း{{ $totalForeign - $finishLabour }} ဦး နှင့် ပြည်တွင်း၀န်ထမ်း
                    {{ $totalLocal - $permitList }}
                    ဦး ခန့်ရန်ကျန်သည် ။</span> --}}
            {{-- </p> --}}
        {{-- </div> --}}

        <p class="border border-3 p-3 text-danger text-center">
            <span class="en">Employees have only to resign after 6 months of service.</span>
            <span class="mm">ဝန်ထမ်းများအား လုပ်သက် ၆လကျော်မှသာ Resign ပေးလုပ်ပါမည်။</span>
        </p>
    </div>
            @if (Session('resign_error'))
            <p class="alert alert-danger alert-dismissible fade show" style="width:50%; margin:0 auto;" role="alert">
                {{ Session('resign_error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </p>
        @endif

    <div id="data-table-section" class="mx-auto my-5" style="width: 80%; max-width:1200px;">

            <table class="table table-bordered table-responsive" id="TableHeader" style="text-align:center;">
                <thead>
                    <tr>
                    <tr>
                        <th><span class="mm">ဝန်ထမ်း</span>
                            <span class="en">Employee</span></th>
                        <th><span class="mm">မူလအဆိုပြု</span>
                            <span class="en">As per proposal</span></th>
                        <th><span class="mm">ယခင်တိုးမြှင့်</span>
                            <span class="en">Previous increase</span></th>
                        <th><span class="mm">ခန့်ရန်ကျန်</span>
                            <span class="en">Permit List</span></th>
                        <th><span class="mm">နှုတ်ထွက်ဝန်ထမ်း</span>
                            <span class="en">Resign Employee</span></th>
                    </tr>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>
                            <span class="mm">ပြည်ပ</span>
                            <span class="en">Foreign</span>
                        </td>
                        <td>
                            @if ($proposalForeign == 0)
                                -
                            @else
                                <span class="mm">{{en2mm($proposalForeign)}} ဦး</span>
                                <span class="en">{{$proposalForeign}} people</span>
                            @endif
                        </td>
                        <td>
                            @if ($totalForeignInc == 0)
                                -
                            @else
                                <span class="mm">{{en2mm($totalForeignInc)}} ဦး</span>
                                <span class="en">{{$totalForeignInc}} people</span>
                            @endif
                        </td>
                        <td>
                            @if ($totalForeign - $finishLabour  == 0)
                                -
                            @else
                                <span class="mm">{{en2mm($totalForeign - $finishLabour)}} ဦး</span>
                                <span class="en">{{$totalForeign - $finishLabour}} people</span>
                            @endif
                        </td>
                        <td>
                            @if ($resignLabour  == 0)
                                -
                            @else
                                <span class="mm">{{ $resignLabour}} ဦး</span>
                                <span class="en">{{ $resignLabour}} people</span>
                            @endif

                        </td>
                    </tr>
                </tbody>
            </table>

        {{-- @if (Session('resign_error'))
            <p class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ Session('resign_error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </p>
        @endif --}}
        <table class="table table-bordered table-sm" style="text-align:center;">
            <thead>
                <tr>
                    <th scope="col" style="width: 10%;"><span class="en">No.</span><span class="mm">စဉ်</span>
                    </th>
                    <th scope="col" style="width: 30%;"><span class="en">Name</span><span class="mm">နာမည်</span>
                    </th>
                    <th scope="col" style="width: 30%;"><span class="en">Position.</span><span
                            class="mm">ရာထူး</span></th>
                    <th scope="col" style="width: 20%;"><span class="en">Nationality</span><span
                            class="mm">နိုင်ငံသား</span></th>
                    <th scope="col"><span class="mm">လုပ်ဆောင်ချက်</span> <span class="en">Action</span> </th>
                </tr>
            </thead>
            <tbody>
                @php
                    $id = 1;
                @endphp
                @foreach ($appointedLabourOpening as $result)
                    <tr>
                        <th scope="row">{{ $id++ }}</th>
                        <th scope="row">{{ $result->LabourName }}</th>
                        <th scope="row">{{ $result->position->PositionName }}</th>
                        <th scope="row">{{ $result->nationality->NationalityName }}</th>
                        <td>
                            <button class="btn btn-green rounded-pill action-button d-inline-flex align-items-center justify-content-center" type="button" id="btn_"
                                data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fas fa-ellipsis-h"></i>
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="btn_">
                                <li><a href="{{ route('appointedLabour.edit', $result->id) }}" class="dropdown-item">Show
                                        Details</a></li>
                                <li>
                                    <a href="{{ route('appointedLabour.resign', $result->id) }}"
                                        class="dropdown-item  text-danger" style="border:none;background:transparent;"
                                        onclick="return confirm('Are you sure to Resign?');">Resign</a>
                                </li>
                            </ul>
                        </td>
                    </tr>
                @endforeach

                @foreach ($applicationHead as $result)
                    <tr>
                        <th scope="row">{{ $id++ }}</th>
                        <th scope="row">{{ $result->LabourName }}</th>
                        <th scope="row">{{ $result->PositionName }}</th>
                        <th scope="row">{{ $result->NationalityName }}</th>
                        <td>
                            <button class="btn btn-green rounded-pill action-button d-inline-flex align-items-center justify-content-center" type="button" id="btn_"
                                data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fas fa-ellipsis-h"></i>
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="btn_">
                                <li><a href="{{ route('approveLabour.edit', $result->id) }}" class="dropdown-item">Show
                                        Details</a></li>
                                <li>
                                    <a href="{{ route('approveLabour.resign', $result->id) }}"
                                        class="dropdown-item  text-danger" style="border:none;background:transparent;"
                                        onclick="return confirm('Are you sure to Resign?');">Resign</a>
                                </li>
                            </ul>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="mt-2">
            <a href="{{ route('applyForms') }}" class="btn btn-outline-danger">Cancel</a>
        </div>
    </div>
@endsection
