@extends('layouts.customLayout')

@section('navbar')
    <x-navbar />
@endsection

@section('content')
    <div id="headers-section" class="mx-auto" style="width: 90%;">
        <h4 class="text-secondary"><span class="eng">Appointed Employees</span></h4>
        {{-- Backend Modify - * Add dynamic value to '12' --}}
        <p><span class="eng"> {{ $appointedEmp }} Employees Appointed</span><span class="mm"> ဝန်ထမ်း
                {{ $appointedEmp }} ဦး ခန့်ထား ပါသည်။</span></p>
    </div>

    <div id="buttons-section" class="d-flex mx-auto justify-content-end" style="width: 80%; max-width:1200px;">
        {{-- Backend Modify - 
            * Add action url in form
            * Show this form button only when there is employees from to create
            --}}
        <div class="me-3 d-inline">
            <a href="{{ route('applyOpeningLabour.storeAllOpeningForm') }}"
                class="btn btn-green {{ $appointedOpeningLabour->count() == 0 ? 'd-none' : '' }}"
                onclick="return confirm('Are you sure to save all form?');">Save All Forms</a>
        </div>

        {{-- Backend Modify - * Add url to to employee form --}}
        <a href="{{ route('applyNewOpeningLabours') }}" class="btn btn-outline-green">Create New Form</a>
    </div>

    <div id="data-table-section" class="mx-auto my-5" style="width: 80%; max-width:1200px;">
        <table class="table">
            <thead>
                <tr>
                    <th scope="col" style="width: 10%;"><span class="eng">No.</span><span class="mm">စဥ◌်</span>
                    </th>
                    <th scope="col" style="width: 30%;"><span class="eng">Name</span><span class="mm">နာမည်</span>
                    </th>
                    <th scope="col" style="width: 30%;"><span class="eng">Passport No.</span><span
                            class="mm">နိုင်ငံကူးလက်မှတ်အမှတ်</span></th>
                    <th scope="col" style="width: 20%;"><span class="eng">Nationality</span><span
                            class="mm">နိုင်ငံသား</span></th>
                    <th scope="col"></th>
                </tr>
            </thead>
            <tbody>
                @php
                    $i = 1;
                @endphp
                @foreach ($appointedOpeningLabour as $result)
                    <tr>
                        <th scope="row">{{ $i++ }}</th>
                        <td>{{ $result->LabourName }}</td>
                        <td>{{ $result->PassportNo }}</td>
                        <td>{{ $result->nationality->NationalityName }}</td>
                        <td>
                            <button class="btn btn-green rounded-pill action-button" type="button" id="btn_"
                                data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fas fa-ellipsis-h"></i>
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="btn_">
                                <li><a href="{{ route('applyOpeningLabour.edit', $result->id) }}"
                                        class="dropdown-item">Edit</a></li>
                                <li>
                                    <form action="{{ route('applyOpeningLabour.delete', $result->id) }}" method="post"
                                        class="dropdown-item">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-0 text-danger"
                                            style="border:none;background:transparent;"
                                            onclick="return confirm('Are you sure to delete?');">Delete</button>
                                    </form>
                                </li>
                            </ul>
                        </td>
                    </tr>
                @endforeach


            </tbody>
        </table>
    </div>
@endsection
