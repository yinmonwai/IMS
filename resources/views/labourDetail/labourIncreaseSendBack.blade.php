@extends('layouts.customLayout')

@section('navbar')
    <x-navbar />
@endsection

@section('content')
    <div id="headers-section" class="mx-auto" style="width: 90%;">
        <h4 class="text-secondary"><span class="mm">ဝန်ထမ်းတိုးမြှင့်မှု ပြန်လည်လျှောက်ထားခြင်း</span></h4>
        <h4 class="text-secondary"><span class="en">ReApply Labour Increase</span></h4>
        {{-- Backend Modify - * Add dynamic value to '12' --}}

    </div>


    <div id="buttons-section" class="d-flex mx-auto justify-content-end" style="width: 80%; max-width:1200px;">
        <div class="me-3 d-inline">
            <a href="{{-- {{route('labourSendBack.reapply', $application_head->id)}} --}}" class="btn btn-green" data-bs-toggle="modal"
                data-bs-target="#editIncreaseReApply">ReApply</a>
        </div>
    </div>
    <div id="data-table-section" class="mx-auto my-5" style="width: 80%; max-width:1200px;">
        <div class="row border ">
            <div class="col-md-12 ">
                <p class=" mt-2 mm"> <b>မူလ၀န်ထမ်းတိုးမြှင့်ရသည့်အကြောင်းအရင်း</b> </p>
                <p class="mt-2 en"><b>The reason for the proposal employee increase</b></p>
            </div>
            <div class="col-md-12">
                <p class="ms-2"> {{ $application_head->increase_attachment->reason }}</p>
            </div>

        </div>
        <table class="table table-bordered table-responsive mt-3" id="TableHeader">
            <thead>
                <tr>
                <tr>
                    <th><span class="mm">စဉ်</span>
                        <span class="en">No.</span></th>
                    <th><span class="mm">ဝန်ထမ်း</span>
                        <span class="en">Employee</span></th>
                    <th><span class="mm">မူလအဆိုပြု</span>
                        <span class="en">As per proposal</span></th>
                    <th><span class="mm">တိုးမြှင့်ခွင့်ပြုပြီး</span>
                        <span class="en">
                            Allowed to increase</span></th>
                    <th><span class="mm">ယခုတိုးမြှင့်</span>
                        <span class="en">Current increase</span></th>
                    <th><span class="mm">စုစုပေါင်း</span>
                        <span class="en">Total</span></th>
                </tr>
                </tr>
            </thead>
            <tbody>
                <tr>
                    {{-- <td>၁</td>
                    <td>ပြည်ပ</td> --}}
                    {{-- <td id="foreignProposal"></td>
                    <td id="foreignPreviouseIncrease"></td>
                    <td id="foreignIncrease"></td>
                    <td id="foreignTotal"></td> --}}
                    <td>1</td>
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
                        @if ($foreignIncreaseNow == 0)
                            -
                        @else
                            <span class="mm">{{en2mm($foreignIncreaseNow)}} ဦး</span>
                            <span class="en">{{$foreignIncreaseNow}} people</span>
                        @endif
                    </td>
                    <td>
                        @if ($totalForeign == 0)
                        -
                        @else
                            <span class="mm">{{en2mm($totalForeign)}} ဦး</span>
                            <span class="en">{{$totalForeign}} people</span>
                        @endif
                    </td>
                </tr>
                <tr>
                    {{-- <td>၂</td>
                    <td>ပြည်တွင်း</td> --}}
                    {{-- <td id="localProposal"></td>
                    <td id="localPreviouseIncrease"></td>
                    <td id="localIncrease"></td>
                    <td id="localTotal"></td> --}}
                    <td>2</td>
                    <td>
                        <span class="mm">ပြည်တွင်း</span>
                        <span class="en">Local</span>
                    </td>
                    <td>
                        @if ($proposalLocal == 0)
                        -
                        @else
                            <span class="mm">{{en2mm($proposalLocal)}} ဦး</span>
                            <span class="en">{{$proposalLocal}} people</span>
                        @endif
                    </td>
                    <td>
                        @if ($totalLocalInc == 0)
                        -
                        @else
                            <span class="mm">{{en2mm($totalLocalInc)}} ဦး</span>
                            <span class="en">{{$totalLocalInc}} people</span>
                        @endif
                    </td>
                    <td>
                        @if ($localIncreaseNow == 0)
                        -
                        @else
                            <span class="mm">{{en2mm($localIncreaseNow)}} ဦး</span>
                            <span class="en">{{$localIncreaseNow}} people</span>
                        @endif
                        </td>
                    <td>
                        @if ($totalLocal == 0)
                        -
                        @else
                            <span class="mm">{{en2mm($totalLocal)}} ဦး</span>
                            <span class="en">{{$totalLocal}} people</span>
                        @endif
                    </td>

                </tr>

            </tbody>
        </table>
    </div>


    <div id="data-table-section" class="mx-auto my-5" style="width: 80%; max-width:1200px;">

        <table class="table table-bordered table-responsive" id="TableHeader">
            <thead>
                <tr>
                <tr>
                    <th class="en">No</th>
                    <th class="mm">စဉ်</th>
                    <th class="en">Position</th>
                    <th class="mm">ရာထူး</th>
                    <th class="en">Local / Foreign</th>
                    <th class="mm">ပြည်တွင်း / ပြည်ပ</th>
                    <th class="en">Total</th>
                    <th class="mm">စုစုပေါင်း</th>
                    <th class="en">Action</th>
                    <th class="mm">လုပ်ဆောင်ချက်</th>
                </tr>
                </tr>
            </thead>
            <tbody>
                @php
                    $i = 1;
                @endphp
                @foreach ($application_head->app_detail_labour_increases as $result)
                    <tr>
                        <td>{{ $i++ }}</td>
                        <td>{{ $result->position->PositionName }}</td>
                        <td>{{ $result->labourtype->name }}</td>
                        <td>{{ $result->quantity }}</td>
                        <td>
                            <button class="btn btn-green rounded-pill action-button d-inline-flex align-items-center justify-content-center" type="button" id="btn_"
                                data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fas fa-ellipsis-h"></i>
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="btn_">
                                <li><button value="{{ $result->id }}" class="dropdown-item edit-increaseOpeningLabour"
                                        data-bs-toggle="modal" data-bs-target="#editIncreaseEmpSendback">Edit</button></li>
                                <li>
                                    <form action="{{ route('labourIncreaseSendBack.destory', $result->id) }}" method="post"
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
        <form action="{{ route('labourIncreaseSendBack.update') }}" method="POST" class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" id="editIncreaseEmpSendback"
        tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            @csrf
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Update</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <input type="text" id="editId" name="editId" hidden>
                        <div>
                            <p>Local Employee or Foregin Employee ?</p>
                            @foreach ($labourType as $result)
                                <div class="form-check">
                                    {{-- Backend Modify - * Add name and value for foregin check box  --}}
                                    <input class="form-check-input" type="radio" name="labourtype"
                                        id="radio-{{ $result->id }}" value="{{ $result->id }}">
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
                        <button type="submit" class="w-100 btn btn-green">Update</button>
                    </div>
                </div>
            </div>
        </form>
        <form action="{{ route('labourIncreaseSendBack.reapply', $application_head->id) }}" method="POST"
            class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" id="editIncreaseReApply" tabindex="-1" aria-labelledby="exampleModalLabel"
            aria-hidden="true">
            @csrf
            <div class="modal-dialog  modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Re-Apply Reason</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div>
                            <label for="basic-url" class="form-label">Re-Apply Labour Increase Reason</label>
                            {{-- Backend Modify - * Add name for Total Employee Input Box  --}}
                            <div class="input-group mb-3">
                                <textarea class="form-control" placeholder="Reason " id="floatingTextarea2" style="height: 150px" name="reason"></textarea>
                            </div>
                        </div>

                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="w-100 btn btn-green">Re-Apply</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
@endsection

@section('scripts')
    {{-- <script>
        $(document).ready(function() {
            let foreignIncreaseNow = {{ $foreignIncreaseNow }};
            let localIncreaseNow = {{ $localIncreaseNow }};

            let totalLocalInc = {{ $totalLocalInc }};
            let totalForeignInc = {{ $totalForeignInc }};
            if (foreignIncreaseNow == 0) {
                $('#foreignIncrease').text('-');
            } else {
                $('#foreignIncrease').text(myanmarNumToWord.convertToBurmeseNumber({{ $foreignIncreaseNow }}) +
                    ' ဦး');
            }
            if (localIncreaseNow == 0) {
                $('#localIncrease').text('-');
            } else {
                $('#localIncrease').text(myanmarNumToWord.convertToBurmeseNumber({{ $localIncreaseNow }}) + ' ဦး');
            }

            if (totalLocalInc == 0) {
                $('#localPreviouseIncrease').text('-');
            } else {
                $('#localPreviouseIncrease').text(myanmarNumToWord.convertToBurmeseNumber({{ $totalLocalInc }}) +
                    ' ဦး');

            }
            if (totalForeignInc == 0) {
                $('#foreignPreviouseIncrease').text('-');
            } else {
                $('#foreignPreviouseIncrease').text(myanmarNumToWord.convertToBurmeseNumber(
                    {{ $totalForeignInc }}) + ' ဦး');
            }

            $('#foreignProposal').text(myanmarNumToWord.convertToBurmeseNumber({{ $proposalForeign }}) + ' ဦး');
            $('#foreignTotal').text(myanmarNumToWord.convertToBurmeseNumber({{ $totalForeign }}) + ' ဦး');

            $('#localProposal').text(myanmarNumToWord.convertToBurmeseNumber({{ $proposalLocal }}) + ' ဦး');
            $('#localTotal').text(myanmarNumToWord.convertToBurmeseNumber({{ $totalLocal }}) + ' ဦး');
        });
    </script> --}}

    <script>
        $(document).ready(function () {
            $(document).on('click','.edit-increaseOpeningLabour', function (e) {
                e.preventDefault();
                var openLabour_id=$(this).val();
                // console.log(openLabour_id);
                $.ajax({
                    method: "GET",
                    url: "/labourIncreaseSendBack/edit/"+openLabour_id,
                    success: function (response) {
                            document.getElementById(`position-${response.increaseLabour.position_id}`).selected = true;
                            document.getElementById(`radio-${response.increaseLabour.labourType_id}`).checked = true;
                            $("#edit_qty").val(response.increaseLabour.quantity);
                            $("#editId").val(response.increaseLabour.id);
                    }
                });
            });
        });
    </script>
@endsection
