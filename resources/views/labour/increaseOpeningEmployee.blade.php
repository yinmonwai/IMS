@extends('layouts.customLayout')

@section('navbar')
    <x-navbar />
@endsection

@section('content')
    <div id="headers-section" class="mx-auto" style="width: 90%;">
        <h4 class="text-secondary"><span class="eng">Increase Opening Employeer</span><span
                class="mm">ထပ်တိုးဝန်ထမ်းများ</span></h4>
    </div>

    <div id="buttons-section" class="mx-auto d-flex justify-content-end" style="width: 80%; max-width:1200px;">
        <div id="success_message"></div>
        <div class="me-3 d-inline">
            <a href="{{ route('applyIncreaseLabour.storeAll') }}"
                class="btn btn-green {{ $labourIncreaseOpening->count() == 0 ? 'd-none' : '' }}"
                onclick="return confirm('Are you sure to save all form?');">Confirm</a>
        </div>

        <button data-bs-toggle="modal" data-bs-target="#increaseOpenEmp" class="btn btn-outline-green">Add</button>
    </div>

    <div id="data-table-section" class="mx-auto my-5" style="width: 80%; max-width:1200px;">
        <table class="table">
            <thead>
                <tr>
                    <th scope="col" style="width: 10%;"><span class="eng">No.</span><span class="mm">စဉ်</span>
                    </th>
                    <th scope="col" style="width: 30%;"><span class="eng">Position</span><span
                            class="mm">ရာထူး</span></th>
                    <th scope="col" style="width: 30%;"><span class="eng">Local/Foregin</span><span
                            class="mm">ပြည်တွင်း/ပြည်ပ</span></th>
                    <th scope="col" style="width: 20%;"><span class="eng">Total</span><span
                            class="mm">စုစုပေါင်း</span></th>
                    <th scope="col"></th>
                </tr>
            </thead>
            <tbody>

                @php
                    $i = 1;
                @endphp
                @foreach ($labourIncreaseOpening as $result)
                    <tr>
                        <td>{{ $i++ }}</td>
                        <td>{{ $result->position->PositionName }}</td>
                        <td>{{ $result->labour_type->name }}</td>
                        <td>{{ $result->quantity }}</td>
                        <td>
                            <button class="btn btn-green rounded-pill action-button" type="button" id="btn_"
                                data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fas fa-ellipsis-h"></i>
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="btn_">
                                <li><button value="{{ $result->id }}" class="dropdown-item edit-increaseOpeningLabour"
                                        data-bs-toggle="modal" data-bs-target="#editIncreaseOpenEmp">Edit</button></li>
                                <li>
                                    <form action="{{ route('increaseOpeningEmployee.destroy', $result->id) }}"
                                        method="post" class="dropdown-item">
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

    <form action="{{ route('increaseOpeningEmployee.store') }}" method="POST" class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" id="increaseOpenEmp"
        tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        @csrf
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Add</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div>
                        <p>Local Employee or Foregin Employee ?</p>
                        @foreach ($labourType as $result)
                            <div class="form-check">
                                {{-- Backend Modify - * Add name and value for foregin check box  --}}
                                <input class="form-check-input" type="radio" name="labourtype"
                                    id="flexRadioDefault{{ $result->id }}" value="{{ $result->id }}">
                                <label class="form-check-label" for="flexRadioDefault{{ $result->id }}">
                                    {{ $result->name }}
                                </label>
                            </div>
                        @endforeach

                    </div>

                    <div class="mt-4">
                        <p>Apply Position</p>
                        {{-- Backend Modify - * Add name for Position Select Box  --}}
                        <select class="form-select" aria-label="Default select example" name="position">
                            @foreach ($position as $result)
                                <option value="{{ $result->id }}">{{ $result->PositionName }}</option>
                            @endforeach

                        </select>
                    </div>

                    <div class="mt-4">
                        <label for="basic-url" class="form-label">Total Employee</label>
                        {{-- Backend Modify - * Add name for Total Employee Input Box  --}}
                        <div class="input-group mb-3">
                            <input type="number" class="form-control" id="basic-url" aria-describedby="basic-addon3"
                                name="qty">
                        </div>
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="submit" class="w-100 btn btn-green">Done</button>
                </div>
            </div>
        </div>
    </form>

    <form action="{{ route('openingEmployee.update') }}" method="POST" class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" id="editIncreaseOpenEmp"
        tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        @csrf
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Update</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="text" name="editId" id="editId" hidden>
                    <div>
                        <p>Local Employee or Foregin Employee ?</p>
                        @foreach ($labourType as $result)
                            <div class="form-check">
                                {{-- Backend Modify - * Add name and value for foregin check box  --}}
                                <input class="form-check-input" type="radio" name="labourtype"
                                    id="radio-{{ $result->id }}" value="{{ $result->id }}">
                                <label class="form-check-label" for="radio-{{ $result->id }}">
                                    {{ $result->name }}
                                </label>
                            </div>
                        @endforeach

                    </div>

                    <div class="mt-4">
                        <p>Apply Position</p>
                        {{-- Backend Modify - * Add name for Position Select Box  --}}
                        <select class="form-select" aria-label="Default select example" name="position">

                            @foreach ($position as $result)
                                <option id="position-{{ $result->id }}" value="{{ $result->id }}">
                                    {{ $result->PositionName }}</option>
                            @endforeach

                        </select>
                    </div>

                    <div class="mt-4">
                        <label for="basic-url" class="form-label">Total Employee</label>
                        {{-- Backend Modify - * Add name for Total Employee Input Box  --}}
                        <div class="input-group mb-3">
                            <input type="number" class="form-control" id="edit_qty" aria-describedby="basic-addon3"
                                name="qty">
                        </div>
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="submit" class="w-100 btn btn-green">Done</button>
                </div>
            </div>
        </div>
    </form>
@endsection

@section('scripts')
    <script>
        $(document).ready(function() {
            $(document).on('click', '.edit-increaseOpeningLabour', function(e) {
                e.preventDefault();
                var openLabour_id = $(this).val();
                // console.log(openLabour_id);
                $.ajax({
                    type: "GET",
                    url: "{{ route('openingEmployee.edit') }}",
                    data: {
                        labourid: openLabour_id
                    },
                    dataType: "json",
                    success: function(response) {
                        if (response.status == 404) {
                            $('#success_message').html("");
                            $('#success_message').addClass('alert alert-danger');
                            $('#success_message').text(response.message);
                        } else {
                            // console.log(response); position_id
                            document.getElementById(
                                    `position-${response.appointLabourOpening.position_id}`)
                                .selected = true;
                            document.getElementById(
                                    `radio-${response.appointLabourOpening.labourType_id}`)
                                .checked = true;
                            $("#edit_qty").val(response.appointLabourOpening.quantity);
                            $("#editId").val(response.appointLabourOpening.id);

                        }
                    }
                });
            });
        });
    </script>
@endsection
