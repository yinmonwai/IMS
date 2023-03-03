@extends('layouts.adminLayout')


@section('content')
    <link href="{{ asset('backend/css/style.css') }}" rel="stylesheet">
    {{-- Tab Menu Route --}}
    <h1 class="mb-4">Company Profile</h1>

    <ul class="nav nav-pills mb-2">
        <li class="nav-item">
            <a class="nav-link @if ( true {{-- condition --}} ) active @endif" aria-current="page" href="#">In Process</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="#">Approved</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="#">Rejected</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="#">Resubmitted</a>
        </li>
    </ul>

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
                @foreach ($profiles as $profile)
                    <tr>
                        <th>{{ $loop->index + 1 }}</th>
                        <th>{{ $profile->CompanyName }}</th>
                        <th>{{ \Carbon\Carbon::parse($profile->updated_at)->format('d-m-Y') }} </th>
                        <th>
                            <a href="{{ route('profiles.show', $profile->id) }}" class="btn btn-success">Show</a>
                        </th>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
