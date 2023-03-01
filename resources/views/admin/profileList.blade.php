@extends('layouts.adminLayout')


@section('content')
<link href="{{ asset('backend/css/style.css') }}" rel="stylesheet">
    {{-- Tab Menu Route --}}
    <div class="btnGroup mb-3">
        <a href="{{ route('profileApproved') }}" class="btn btn-success me-2">Approved Profile</a>
        <a href="" class="btn btn-warning me-2">Resubmit Profile</a>
        <a href="" class="btn btn-danger">Reject Profile</a>
        
    </div>
    <h1 class="mb-4"> Company Profile</h1>

    <div>

        <table class="table w-100 table-bordered text-center">
            <thead class="text-center">
                <tr>
                    <th scope="col">No</th>
                    <th scope="col">Company Name</th>
                    <th scope="col">Apply Date</th>
                    <th scope="col">Action</th>
                </tr>
            </thead>
            <tbody>
                @php $i=1; @endphp

                @if (Auth::user()->sections->isEmpty())
                    @foreach ($profile as $result)
                        @if ($result->profile_remark->count() == 4)
                            <tr>
                                <th>{{ $i++ }}</th>
                                <th>{{ $result->CompanyName }}</th>
                                <th>{{ \Carbon\Carbon::parse($result->updated_at)->format('d-m-Y') }} </th>
                                <th><a href="{{ route('companyProfile', $result->id) }}" class="btn btn-success">Show</a></th>
                            </tr>
                        @endif
                    @endforeach
                @else
                    @foreach ($profile as $result)
                        <tr>
                            <th>{{ $i++ }}</th>
                            <th>{{ $result->CompanyName }}</th>
                            <th>{{ \Carbon\Carbon::parse($result->updated_at)->format('d-m-Y') }} </th>
                            <th><a href="{{ route('companyProfile', $result->id) }}" class="btn btn-success">Show</a></th>
                        </tr>
                    @endforeach
                @endif
                {{-- inbox --}}

            </tbody>
        </table>
    </div>

@endsection
