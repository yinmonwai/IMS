@extends('layouts.customLayout')

@section('navbar')
    <x-navbar />
@endsection


@section('content')
    <div id="headers-section" class="mx-auto" style="width: 90%;">
        <h4 class="text-secondary"><span class="eng">Resigned Employees List</span> <span class="mm">
                ရာထူးမှ နှုတ်ထွက်သော ဝန်ထမ်းစာရင်း</span></h4>
    </div>
    <div id="data-table-section" class="mx-auto my-5" style="width: 80%; max-width:1200px;">
        <table class="table">
            <thead>
                <tr>
                    <th scope="col" style="width: 10%;"><span class="eng">No.</span><span class="mm">စဉ်</span>
                    </th>
                    <th scope="col" style="width: 30%;"><span class="eng">Name</span><span class="mm">နာမည်</span>
                    </th>
                    <th scope="col" style="width: 30%;"><span class="eng">Passport No.</span><span
                            class="mm">နိုင်ငံကူးလက်မှတ်အမှတ်</span></th>
                    <th scope="col" style="width: 20%;"><span class="eng">Nationality</span><span
                            class="mm">နိုင်ငံသား</span></th>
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
                            <button class="btn btn-green rounded-pill action-button" type="button" id="btn_"
                                data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fas fa-ellipsis-h"></i>
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="btn_">
                                <li><a href="{{ route('appointedLabour.edit', $result->id) }}" class="dropdown-item">Show
                                        Details</a></li>
                            </ul>
                        </td>
                    </tr>
                @endforeach

                @foreach ($applicationDetail as $result)
                    <tr>
                        <th scope="row">{{ $id++ }}</th>
                        <th scope="row">{{ $result->LabourName }}</th>
                        <th scope="row">{{ $result->PositionName }}</th>
                        <th scope="row">{{ $result->NationalityName }}</th>
                        <td>
                            <button class="btn btn-green rounded-pill action-button" type="button" id="btn_"
                                data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fas fa-ellipsis-h"></i>
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="btn_">
                                <li><a href="{{ route('approveLabour.edit', $result->id) }}" class="dropdown-item">Show
                                        Details</a></li>
                            </ul>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
