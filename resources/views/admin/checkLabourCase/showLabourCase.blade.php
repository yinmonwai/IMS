@extends('layouts.adminLayout')

@section('content')
    <div class="my-3">
        <div class="row mt-3">
            <div class="col-md-12">
                <table class="table table-hover table-bordered table-responsive my-3" id="test">
                    <thead class="bg-success text-white">
                        <th>Id</th>
                        <th>ခန့်ထားမည့်နိုင်ငံခြားသားအမည်</th>
                        <th>Passport</th>
                        <th>Passportသက်တမ်း</th>
                        <th>နေထိုင်ခွင့်သက်တမ်း</th>
                        <th>မြန်မာနိုင်ငံသို့ရောက်ရှိသည့်နေ့</th>
                        <th>တင်ပြသည့်နေ့</th>
                        <th>Attachments</th>
                    </thead>
                    <tbody>
                        @foreach ($labours as $key => $labour)
                            {{-- {{ dd($labour) }} --}}
                            <tr>
                                <td>{{ ++$key }}</td>
                                <td>
                                    <a href="{{ route('applicantDetail', $labour->id) }}">{{ $labour->LabourName }}</a>
                                </td>
                                <td>
                                    {{ $labour->PassportNo }}
                                </td>
                                <td>
                                    {{ date('d F Y', strtotime($labour->PassportExpireDate)) }}
                                </td>
                                <td>
                                    {{ date('d F Y', strtotime($labour->StayExpireDate)) }}
                                </td>

                                <td>
                                    {{ date('d F Y', strtotime($labour->ArrivalDate)) }}
                                </td>
                                <td>
                                    {{ date('d F Y', strtotime($application_head->FirstApplyDate)) }}
                                </td>
                                <td>
                                    <a data-toggle="modal" id="attachBtn" data-target="#attachModal"
                                        data-attr="{{ route('appDetailLabourAttach', $labour->id) }}" title="show"
                                        class="btn btn-sm btn-outline-primary"> ...
                                    </a>
                                </td>
                            </tr>
                        @endforeach

                    </tbody>
                </table>
            </div>
        </div>
        <hr>
        <form action="{{ route('blacklist.reject', $application_head->id) }}" method="POST">
            @csrf
            <div class="row">
                <div class="col-md-2">
                    မှတ်ချက်။
                </div>
                <div class="col-md-10">
                    <div class="form-group">
                        <label for="remark" class="pb-2">မှတ်ချက်ထည့်သွင်းရန်</label>
                        <textarea name="blacklist_remark" id="remark" cols="30" rows="10" class="form-control"></textarea>
                    </div>
                </div>
            </div>
            <a href="{{ route('blacklist.approve', $application_head->id) }}" class="btn btn-success">Approve</a>
            <button type="submit" class="btn btn-danger">Reject</button>
        </form>
    </div>

    <!-- attach modal -->
    <div class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" id="attachModal" tabindex="-1" role="dialog" aria-labelledby="attachModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">

                <div class="modal-body" id="attachBody">
                    <div>
                        <!-- the result to be displayed apply here -->
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            $('#test').DataTable({});
        });
        $(document).on('click', '#attachBtn', function(event) {
            event.preventDefault();
            let href = $(this).attr('data-attr');
            $.ajax({
                url: href,
                beforeSend: function() {
                    $('#loader').show();
                },
                // return the result
                success: function(result) {
                    $('#attachModal').modal("show");
                    $('#attachBody').html(result).show();
                },
                complete: function() {
                    $('#loader').hide();
                },
                error: function(jqXHR, testStatus, error) {
                    console.log(error);
                    alert("Page " + href + " cannot open. Error:" + error);
                    $('#loader').hide();
                },
                timeout: 8000
            })
        });
    </script>
@endsection
