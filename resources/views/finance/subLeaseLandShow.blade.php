@extends('layouts.customLayout')

@section('navbar')
    <x-navbar />
@endsection

@section('content')
    <div id="headers-section" class="mx-auto" style="width: 90%;">
        <div class="row px-5">
            <div class="col-6">
                <h4 class="text-secondary"><span class="eng">Quarterly Proforma Report List</span> <span
                        class="mm">တင်သွင်းထားသည့်သုံးလပတ်အစီရင်ခံစာများ</span></h4>
            </div>
            <div class="col-6">
                <p class="fw-bold text-end">IR2</p>
            </div>
            {{-- Backend Modify - * Add dynamic value to '12' --}}
            {{-- <p><span class="eng">{{$details->count()}} Employees Left to apply</span><span class="mm">လျှောက်ထားရန် ဝန်ထမ်း {{$details->count()}} ဦး ကျန်ပါသည်။</span></p> --}}
        </div>

        <div id="buttons-section" class="mt-5 d-flex mx-auto justify-content-end" style="width: 80%; max-width:1200px;">
            {{-- Backend Modify - * Add url to to employee form --}}
            <a href="{{ route('subLeaseLand') }}" class="btn btn-outline-green">Add Sub-lease Land</a>
        </div>

        <div id="data-table-section" class="mx-auto my-5" style="width: 80%; max-width:1200px;">
            <table class="table table-bordered text-center">
                <thead>
                    <tr>
                        <th scope="col" style="width: 10%;"><span class="eng">No.</span><span
                                class="mm">စဥ်</span></th>
                        <th scope="col" style="width: 40%;"><span class="eng">Sub-lease Land</span><span
                                class="mm">တစ်ဆင့်ပြန်လည်ငှားရမ်းထားသောမြေနေရာ</span></th>
                        <th scope="col" style="width: 40%;"><span class="eng">Investor who make sub-lease land or
                                buildings</span><span class="mm">တစ်ဆင့်ငှားရမ်းထားသည့် ရင်းနှီးမြုပ်နှံသူအမည်</span>
                        </th>
                        <th scope="col">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $i = 1;
                    @endphp
                    @if ($subLands->count() == 0)
                        <tr>
                            <td colspan="4">There is no data.</td>
                        </tr>
                    @else
                        @foreach ($subLands as $val)
                            <tr>
                                <td scope="row">{{ $i++ }}</td>
                                <td>{{ $val->landAddress }}</td>
                                <td>{{ $val->name }}</td>
                                <td>
                                    <a href="{{ route('subLeaseLandDetail', $val->id) }}"
                                        class="btn btn-success btn-sm">Show</a>
                                </td>
                            </tr>
                        @endforeach
                    @endif
                </tbody>
            </table>
        </div>
    </div>
@endsection
