@extends('layouts.customLayout')

@section('navbar')
    <x-navbar />
@endsection

@section('content')
    <div id="headers-section" class="mx-auto" style="width: 90%;">
        <h4 class="text-secondary"><span class="eng">ReApply Labour Increase</span></h4>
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
                <p class=" mt-2"> <b>မူလ၀န်ထမ်းတိုးမြှင့်ရသည့်အကြောင်းအရင်း</b> </p>
            </div>
            <div class="col-md-12">
                <p class="ms-2"> {{ $application_head->increase_attachment->reason }}</p>
            </div>

        </div>
        <table class="table table-bordered table-responsive mt-3" id="TableHeader">
            <thead>
                <tr>
                <tr>
                    <th>စဉ်</th>
                    <th>ဝန်ထမ်း</th>
                    <th>မူလအဆိုပြု</th>
                    <th>တိုးမြှင့်ခွင့်ပြုပြီး</th>
                    <th>ယခုတိုးမြှင့်</th>
                    <th>စုစုပေါင်း</th>
                </tr>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>၁</td>
                    <td>ပြည်ပ</td>
                    <td id="foreignProposal"></td>
                    <td id="foreignPreviouseIncrease"></td>
                    <td id="foreignIncrease"></td>
                    <td id="foreignTotal"></td>
                </tr>
                <tr>
                    <td>၂</td>
                    <td>ပြည်တွင်း</td>
                    <td id="localProposal"></td>
                    <td id="localPreviouseIncrease"></td>
                    <td id="localIncrease"></td>
                    <td id="localTotal"></td>

                </tr>

            </tbody>
        </table>
    </div>


    <div id="data-table-section" class="mx-auto my-5" style="width: 80%; max-width:1200px;">

        <table class="table table-bordered table-responsive" id="TableHeader">
            <thead>
                <tr>
                <tr>
                    <th class="eng">No</th>
                    <th class="mm">စဉ်</th>
                    <th class="eng">Position</th>
                    <th class="mm">ရာထူး</th>
                    <th class="eng">Local / Foreign</th>
                    <th class="m">ပြည်တွင်း / ပြည်ပ</th>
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

                    </tr>
                @endforeach

            </tbody>
        </table>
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
    <script>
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
    </script>

    {{-- <script>
        $(document).ready(function () {
            $(document).on('click','.edit-increaseOpeningLabour', function (e) {
                e.preventDefault();
                var openLabour_id=$(this).val();

                // console.log(openLabour_id);
                $.ajax({
                    type: "GET",
                    url: "/labourIncreaseSendBack/edit/"+openLabour_id,
                    dataType: "json",
                    success: function (response) {
                         console.log(response);
                        if(response.status == 404){
                            $('#success_message').html("");
                            $('#success_message').addClass( 'alert alert-danger');
                            $('#success_message').text(response.message);
                        }else{
                            // console.log(response); position_id
                            document.getElementById(`position-${response.increaseLabour.position_id}`).selected = true;
                            document.getElementById(`radio-${response.increaseLabour.labourType_id}`).checked = true;
                            $("#edit_qty").val(response.increaseLabour.quantity);
                            $("#editId").val(response.increaseLabour.id);

                        }
                    }
                });
            });
        });
    </script> --}}
@endsection
