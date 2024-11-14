@extends('layouts.adminLayout')
@section('content')
    <link href="{{ asset('backend/css/lib/themify-icons.css') }}" rel="stylesheet">
    <link href="{{ asset('backend/css/lib/owl.carousel.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('backend/css/lib/owl.theme.default.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('backend/css/lib/weather-icons.css') }}" rel="stylesheet" />
    <link href="{{ asset('backend/css/lib/helper.css') }}" rel="stylesheet">
    <link href="{{ asset('backend/css/style.css') }}" rel="stylesheet">
    <div>
        <h2>Resign Report</h2>
        {{-- {{ route('resignSearch') }} --}}
        <form action="{{ route('adminResignSearch') }}" method="post" enctype="multipart/form-data">
            @csrf
            <div class="form-group row">
                <div class="col" class="text-right">
                    <a href="/showApplication/9" class="btn" style="background: gray;color:white;">Back</a>
                    <button id="excelReport" class="btn btn-success"><i class="fa fa-solid fa-download"></i>  Export Excel</button>
                    <input type="hidden" value="{{$key}}" id="export_key">
                    <div class="d-flex flex-row mb-3">
                        <div class="p-2 mt-2">
                            <label for="">Start Date</label>
                        </div>
                        <div class="p-2">
                            <input type="date" class="form-control" id="startDate" name="startDate" @if ($startDate)
                                value="{{ $startDate }}"
                            @endif/>
                        </div>
                        <div class="p-2 mt-2"><label for="">End Date</label></div>
                        <div class="p-2">
                            <input type="date" class="form-control" id="endDate" name="endDate" @if ($endDate)
                                value="{{ $endDate }}"
                            @endif />
                        </div>
                        <div class="m-2">
                            <input type="text" class="form-control" id="resignSearch" name="resignSearch" placeholder="Search by Name" style="border-radius: 5px;" @if ($resignSearch)
                            value="{{ $resignSearch }}"
                        @endif>
                        </div>
                        <div class="col-md mt-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fa fa-solid fa-search"></i> Search
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </form>

    </div>
    <table class="table w-100 table-bordered text-center" id="adminResignReport">
        <thead>
            <th>No</th>
            <th>Company Name</th>
            <th>Permit or Endorsement No./ Permit Date </th>
            <th>Name</th>
            <th>Nationality</th>
            <th>Passport Number</th>
            <th>Position</th>
            <th>Work Duration</th>
            <th>Approve Letter and Date</th>
            <th>Stay Extension Time</th>
            <th>Stay Expired Date</th>
            <th>Resign Date</th>
            <th>Departure Date to Abroad</th>
            <th>Attachments</th>
        </thead>
        <tbody>
            @foreach ($resigns as $resign)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $resign->CompanyName }}</td>
                    <td>{{ $resign->PermitNo }} / {{ '('.en2mm(Carbon\Carbon::parse($resign->PermitDate)->format('d-m-y')).')' }}</td>
                    <td>{{ $resign->LabourName }}</td>
                    <td>{{ $resign->NationalityName }}</td>
                    <td>{{ $resign->PassportNo }}</td>
                    <td>{{ $resign->PositionName }}</td>
                    <td>
                        @php
                            $startDate = Carbon\Carbon::parse($resign->StartWorkingDate);
                            $endDate = Carbon\Carbon::parse($resign->EndWorkingDate);
                            $diff = $startDate->diff($endDate);

                            // Adjust month count if days are near a full month
                            $months = $diff->m;
                            if ($diff->d >= 27) {
                                $months += 1;
                            }

                            $diffString = ($diff->y ? $diff->y .' နှစ် ' : '') . ($months ? $months .' လ ' : '') . ($diff->d < 27 ? $diff->d .' ရက် ' : '');
                        @endphp
                        {{ en2mm($diffString) }}
                    </td>

                    <td>{{ $resign->approvedLetterNo }} , {{ en2mm(Carbon\Carbon::parse($resign->approvedDate)->format('d-m-y')) }}</td>
                    <td>{{ $resign->StayExtensionTime? $resign->StayExtensionTime : '-'}}</td>
                    <td>{{ en2mm(Carbon\Carbon::parse($resign->stayExpireDate)->format('d-m-y')) }}</td>
                    <td>{{ en2mm(Carbon\Carbon::parse($resign->CompanyResignDate)->format('d-m-y')) }}</td>
                    <td>{{ en2mm(Carbon\Carbon::parse($resign->departure_date)->format('d-m-y')) }}</td>
                    <td class="text-center">
                        <a data-toggle="modal" id="attachBtn" data-target="#attachModal"
                            data-attr="{{ route('resignAttach',['id'=>$resign->resignId,'tbl'=>$resign->tbl]) }}" title="show"
                            class="btn btn-sm btn-outline-primary"> ...
                        </a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <!-- attach modal -->
    <div class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" id="attachModal" tabindex="-1" role="dialog"
        aria-labelledby="attachModalLabel" aria-hidden="true">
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
@endsection
@section('scriptsAdmin')
    <script>
        $(document).ready(function() {
            $('#adminResignReport').DataTable();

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
                });
            });
            $(document).on('click','#excelReport', function(e){
                e.preventDefault();
                let start_date = $('#startDate').val();
                let end_date = $('#endDate').val();
                let resignSearch = $('#resignSearch').val();
                let key = $('#export_key').val();
                $.ajax({
                    method: 'GET',
                    url: '/export_excel/'+ key,
                    data: {
                        'start_date': start_date,
                        'end_date': end_date,
                        'resignSearch':resignSearch
                    },
                    xhrFields: {
                        responseType: 'blob'
                    },
                    success: function (blob) {
                        var url = URL.createObjectURL(blob);
                        var a = document.createElement('a');
                        a.href = url;
                        a.download = 'admin-resign-report.xlsx';
                        a.style.display = 'none';
                        document.body.appendChild(a);
                        a.click();
                        URL.revokeObjectURL(url);
                        document.body.removeChild(a);
                    },
                });
            });
        });
    </script>
@endsection
