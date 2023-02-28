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
                <p class="fw-bold text-end">IR5</p>
            </div>
        </div>
        {{-- Backend Modify - * Add dynamic value to '12' --}}
        {{-- <p><span class="en">{{$details->count()}} Employees Left to apply</span><span class="mm">လျှောက်ထားရန် ဝန်ထမ်း {{$details->count()}} ဦး ကျန်ပါသည်။</span></p> --}}
    </div>

    <div id="buttons-section" class="mt-5 d-flex mx-auto justify-content-end" style="width: 80%; max-width:1200px;">
        {{-- Backend Modify - * Add url to to employee form --}}
        <a href="{{ route('createAnnualReport') }}" class="btn btn-outline-green">Add Report</a>
    </div>

    <div id="data-table-section" class="mx-auto my-5" style="width: 80%; max-width:1200px;">
        <table class="table table-bordered text-center">
            <thead>
                <tr>
                    <th scope="col"><span class="en">No.</span><span class="mm">စဥ်</span></th>
                    <th scope="col"><span class="en">Quarterly Period</span><span
                            class="mm">အစီရင်ခံစာတင်ပြသည့်ဘဏဍာနှစ်</span></th>
                    <th scope="col"><span class="en">Action</span><span class="mm">လုပ်ဆောင်ချက်</span></th>
                </tr>
            </thead>
            <tbody>
                @php
                    $i = 1;
                @endphp
                @foreach ($reports as $val)
                    <tr>
                        <td>{{ $i++ }}</td>
                        <td>{{ $val->FromDate }} - {{ $val->ToDate }}</td>
                        <td>

                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="container" style="display:flex;">
        <button onclick="history.back();" class="btn btn-outline-danger">Cancel</button>
    </div>
    </div>
@endsection
