@extends('layouts.adminLayout')
@section('content')
    <link href="{{ asset('backend/css/lib/themify-icons.css') }}" rel="stylesheet">
    <link href="{{ asset('backend/css/lib/owl.carousel.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('backend/css/lib/owl.theme.default.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('backend/css/lib/weather-icons.css') }}" rel="stylesheet" />
    <link href="{{ asset('backend/css/lib/helper.css') }}" rel="stylesheet">
    <link href="{{ asset('backend/css/style.css') }}" rel="stylesheet">
    <div>
        <h2>Education Report</h2>
        {{-- {{ route('resignSearch') }} --}}
        <form action="" method="post" enctype="multipart/form-data">
            @csrf
            <div class="form-group row">
                <div class="col-8" class="text-right">
                    <a href="/showApplication/9" class="btn" style="background: gray;color:white;">Back</a>
                    <button id="excelReport" class="btn btn-success"><i class="fa fa-solid fa-download"></i>  Export Excel</button>
                    <input type="hidden" value="{{$key}}" id="export_key">
                    <div class="d-flex flex-row bd-highlight mb-3">
                        <div class="p-2 bd-highlight mt-2">
                            <label for="">Start Date</label>
                        </div>
                        <div class="p-2 bd-highlight">
                            <input type="date" class="form-control" id="startDate" name="startDate" @if ($startDate)
                                value="{{ $startDate }}"
                            @endif/>
                        </div>
                        <div class="p-2 bd-highlight mt-2"><label for="">End Date</label></div>
                        <div class="p-2 bd-highlight">
                            <input type="date" class="form-control" id="endDate" name="endDate" @if ($endDate)
                                value="{{ $endDate }}"
                            @endif />
                        </div>
                        <div class="col-md mt-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fa fa-solid fa-search"></i> Search
                            </button>
                        </div>
                    </div>
                </div>
                <div class="col-4">
                    <div style="display:flex;justify-content:end;" class="mt-4">
                    </div>
                </div>
            </div>
        </form>

    </div>
    <table class="table w-100 table-bordered text-center" id="adminResignReport">
        <thead>
            <th>No</th>
            <th>Content</th>
            <th>Number of Person</th>
            <th>Number of Education's Job</th>
        </thead>
        <tbody>
        </tbody>
    </table>
@endsection
@section('scriptsAdmin')
    <script>
        $(document).ready(function() {
            $('#adminResignReport').DataTable();
        });
    </script>
@endsection
