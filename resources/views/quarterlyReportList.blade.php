@extends('layouts.customLayout')

@section('navbar')
    <x-navbar />
@endsection

@section('content')
    <div id="headers-section" class="mx-auto" style="width: 90%;">
        <div class="row">
            <div class="col-6">
                <h4 class="text-secondary"><span class="en">Quarterly Proforma Report List</span> <span
                        class="mm">တင်သွင်းထားသည့်သုံးလပတ်အစီရင်ခံစာများ</span></h4>
            </div>
            <div class="col-6">
                <p class="fw-bold text-end">IR-4</p>
            </div>
        </div>
        {{-- Backend Modify - * Add dynamic value to '12' --}}
        {{-- <p><span class="en">{{$details->count()}} Employees Left to apply</span><span class="mm">လျှောက်ထားရန် ဝန်ထမ်း {{$details->count()}} ဦး ကျန်ပါသည်။</span></p> --}}
    </div>

    <div id="buttons-section" class="mt-5 d-flex mx-auto justify-content-end" style="width: 80%; max-width:1200px;">
        {{-- Backend Modify - * Add url to to employee form --}}
        <a href="{{ route('quarterlyReport') }}" class="btn btn-outline-green">Create New Form</a>
    </div>

    <div id="data-table-section" class="mx-auto my-5" style="width: 80%; max-width:1200px;">
        <table class="table table-bordered text-center">
            <thead>
                <tr>
                    <th scope="col" style="width: 10%;"><span class="en">No.</span><span class="mm">စဥ်</span>
                    </th>
                    <th scope="col" style="width: 30%;"><span class="en">Quarterly Period</span><span
                            class="mm">အစီရင်ခံစာတင်ပြသည့်သုံးလပတ်</span></th>
                    <th scope="col" style="width: 30%;"><span class="en">Year</span><span class="mm">နှစ်</span>
                    </th>
                    <th scope="col"><span class="mm">လုပ်ဆောင်ချက်</span><span class="en">Action</span></th>
                </tr>
            </thead>
            <tbody>
                @php
                    $i = 1;
                @endphp
                @if ($quarterlyReport->count() == 0)
                    <tr>
                        <td colspan="4">There is no data.</td>
                    </tr>
                @else
                    @foreach ($quarterlyReport as $result)
                        <tr>
                            <td scope="row">{{ $i++ }}</td>
                            @if ($result->quarterlyPeriod == 1)
                                <td>January - March </td>
                            @elseif($result->quarterlyPeriod == 2)
                                <td>April - June</td>
                            @elseif($result->quarterlyPeriod == 3)
                                <td>July - September</td>
                            @else
                                <td>October - December</td>
                            @endif
                            <td>{{ \Carbon\Carbon::parse($result->quarterly_period_from_date)->format('Y') }}</td>
                            <td>
                                <a href="{{ route('showQuarterlyReport', $result->id) }}"
                                    class="btn btn-success btn-sm">Show</a>
                            </td>
                        </tr>
                    @endforeach
                @endif
            </tbody>
        </table>
    </div>
    <div class="container" style="display: flex;">
        <button onclick="history.back()" class="ms-3 btn btn-outline-danger">Cancel</button>
    </div> 
    </div>
@endsection
