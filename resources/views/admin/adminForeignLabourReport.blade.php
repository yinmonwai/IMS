@extends('layouts.adminLayout')
@section('content')
    <link href="{{ asset('backend/css/lib/themify-icons.css') }}" rel="stylesheet">
    <link href="{{ asset('backend/css/lib/owl.carousel.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('backend/css/lib/owl.theme.default.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('backend/css/lib/weather-icons.css') }}" rel="stylesheet" />
    <link href="{{ asset('backend/css/lib/helper.css') }}" rel="stylesheet">
    <link href="{{ asset('backend/css/style.css') }}" rel="stylesheet">
    <div class="d-flex justify-content-between align-items-center">
        <h1 class="mb-4">Foreign Labour Information Report</h1>
        <div>
            <a href="{{route('export-excel', $key)}}" class="btn btn-primary">Export</a>
            <a href="{{ url()->previous() }}" class="btn btn-danger">Back</a>
        </div>
    </div>

    <div class="mb-5">
        <table class="table w-100 table-bordered text-center" id="adminForeignLabour">
            <thead class="text-center">
                <tr>
                    <th scope="col">No</th>
                    <th scope="col">Company Name</th>
                    <th scope="col">Labour Name</th>
                    <th scope="col">Country</th>
                    <th scope="col">Gender</th>
                    <th scope="col">Passport</th>
                    <th scope="col">Position</th>
                    <th scope="col">Work Duration</th>
                    <th scope="col">Education</th>
                    <th scope="col">Passport Duration</th>
                    <th scope="col">Stay Duration</th>
                    <th scope="col">Arrival Date to Myanmar</th>
                    <th scope="col">Apply Date</th>
                    <th scope="col" colspan="2">Proposal Appointed Labours</th>
                    <th scope="col" colspan="2">Actual Appointed Labours</th>
                </tr>
                <tr>
                    <th scope="col"></th>
                    <th scope="col"></th>
                    <th scope="col"></th>
                    <th scope="col"></th>
                    <th scope="col"></th>
                    <th scope="col"></th>
                    <th scope="col"></th>
                    <th scope="col"></th>
                    <th scope="col"></th>
                    <th scope="col"></th>
                    <th scope="col"></th>
                    <th scope="col"></th>
                    <th scope="col"></th>
                    <th scope="col">Local</th>
                    <th scope="col">Foreign</th>
                    <th scope="col">Local</th>
                    <th scope="col">Foreign</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($companies as $company)
                <tr>
                    <th scope="row">{{ $i++ }}</th>
                    <td>{{$company->companyname}}</td>
                    <td>{{$company->labourname}}</td>
                    <td>{{$company->CountryName}}</td>

                    <td>{{$company->gender == 0 ? 'Male' : 'Female' }}</td>
                    <td>{{$company->PassportNo}}</td>
                    <td>{{$company->PositionName}}</td>
                    <td></td>
                    <td>{{$company->EducationBackground}}<br>{{$company->InstitutionName}}</td>
                    <td>{{$company->PassportExpireDate}}အထိ</td>
                    <td>{{$company->StayExpireDate}}အထိ</td>
                    <td>{{$company->ArrivalDate}}</td>
                    <td>{{$company->FirstApplyDate}}</td>
                    <td>{{$proposal_local_labours[$company->profile_id]}}</td>
                    <td>{{$proposal_foreign_labours[$company->profile_id]}}</td>
                    <td>{{$actual_local_labours[$company->profile_id]}}</td>
                    <td>{{$actual_foreign_labours[$company->profile_id]}}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection

@section('scriptsAdmin')
    <script>
        $(document).ready(function() {
            $('#adminForeignLabour').DataTable();
        });
    </script>
@endsection
