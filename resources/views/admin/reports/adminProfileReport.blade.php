@extends('layouts.adminLayout')
@section('content')
    <link href="{{ asset('backend/css/lib/themify-icons.css') }}" rel="stylesheet">
    <link href="{{ asset('backend/css/lib/owl.carousel.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('backend/css/lib/owl.theme.default.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('backend/css/lib/weather-icons.css') }}" rel="stylesheet" />
    <link href="{{ asset('backend/css/lib/helper.css') }}" rel="stylesheet">
    <link href="{{ asset('backend/css/style.css') }}" rel="stylesheet">
    <div>
        <h2>Company Profile Registration Report</h2>
        {{-- {{ route('resignSearch') }} --}}
        <form action="{{ route('adminProfileSearch') }}" method="post" enctype="multipart/form-data">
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
    <table class="table w-100 table-bordered text-center" id="adminProfileReport">
        <thead>
            <tr>
                <th scope="col">No</th>
                <th scope="col">Company Name</th>
                <th scope="col">Apply Date</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($profiles as $profile)
            <tr>
                <th>{{ $loop->iteration }}</th>
                <th>{{ $profile->CompanyName }}</th>
                <th>{{$profile->apply_date ? \Carbon\Carbon::parse($profile->apply_date)->format('d-m-Y') : '-' }} </th>
            </tr>
            @endforeach
        </tbody>
    </table>
@endsection
@section('scriptsAdmin')
    <script>
        $(document).ready(function() {
            $('#adminProfileReport').DataTable();

            $(document).on('click','#excelReport', function(e){
                e.preventDefault();
                let start_date = $('#startDate').val();
                let end_date = $('#endDate').val();
                let key = $('#export_key').val();
                $.ajax({
                    method: 'GET',
                    url: '/export_excel/'+ key,
                    data: {'start_date': start_date, 'end_date': end_date},
                    xhrFields: {
                        responseType: 'blob'
                    },
                    success: function (blob) {
                        var url = URL.createObjectURL(blob);
                        var a = document.createElement('a');
                        a.href = url;
                        a.download = 'admin-companyprofile-registration.xlsx';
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
