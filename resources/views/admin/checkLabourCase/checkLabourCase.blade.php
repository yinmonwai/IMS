@extends('layouts.adminLayout')

@section('content')
    </div>
    <div class="row mt-3">
        <div class="col-md-12">
            <table class="table table-hover table-bordered table-responsive my-3" id="test">
                <thead class="bg-success text-white">
                    <th>Id</th>
                    <th>Reference Id</th>
                    <th>Company Name</th>
                    <th>Applied Date</th>
                    <th>Subject</th>
                    <th></th>
                </thead>
                <tbody>
                    @foreach ($application_head as $key => $app_head)
                        {{-- {{ dd($app_head) }} --}}
                        <tr>
                            <td>{{ ++$key }}</td>
                            <td>{{ $app_head->ReferenceID }}</td>
                            <td>{{ $app_head->profile->CompanyName }}</td>
                            <td>{{ date('d F Y', strtotime($app_head->FinalApplyDate)) }}</td>
                            <td>{{ $app_head->subject }}</td>
                            <td>
                                <a href="{{ route('showLabourCase', $app_head->id) }}"
                                    class="btn btn-sm btn-success">Detail</a>
                            </td>
                        </tr>
                    @endforeach

                </tbody>
            </table>
        </div>
    </div>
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
