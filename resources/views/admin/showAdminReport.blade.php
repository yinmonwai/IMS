@extends('layouts.adminLayout')
@section('content')
    <link href="{{ asset('backend/css/lib/themify-icons.css') }}" rel="stylesheet">
    <link href="{{ asset('backend/css/lib/owl.carousel.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('backend/css/lib/owl.theme.default.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('backend/css/lib/weather-icons.css') }}" rel="stylesheet" />
    <link href="{{ asset('backend/css/lib/helper.css') }}" rel="stylesheet">
    <link href="{{ asset('backend/css/style.css') }}" rel="stylesheet">

    <h1 class="mb-4"> {{ $id == 9 ? 'Report' : '' }}</h1>
    <div class="mb-5">
        <table class="table w-100 table-bordered text-center" id="adminReport">
            <thead class="text-center">
                <tr>
                    <th scope="col" class="text-center">No</th>
                    <th scope="col" class="text-center">Report Name</th>
                    <th scope="col" class="text-center">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($reports as $key => $report)
                    <tr>
                        <th scope="row" class="text-center">{{ $i++ }}</th>
                        <td class="text-center">{{$report}}</td>
                        <td class="text-center"><a class="btn btn-success" href="{{ route('showAdminReport', $key) }}" role="button">Show</a></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection

@section('scriptsAdmin')
    <script>
        $(document).ready(function() {
            $('#adminReport').DataTable();
        });
    </script>
@endsection
