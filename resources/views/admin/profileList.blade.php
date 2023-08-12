@extends('layouts.adminLayout')


@section('content')
    <link href="{{ asset('backend/css/style.css') }}" rel="stylesheet">
    {{-- Tab Menu Route --}}
    <h1 class="mb-4">Company Profile</h1>

    <ul class="nav nav-pills mb-2">
        <li class="nav-item">
            <a class="nav-link @if ( request('status') === null ) active @endif" href="{{ route('profiles.index') }}">Applied</a>
        </li>
        <li class="nav-item">
            <a class="nav-link  @if ( request('status') === 'inprocess' ) active @endif" href="{{ route('profiles.index', ['status' => 'inprocess']) }}">In process</a>
        </li>
        <li class="nav-item">
            <a class="nav-link  @if ( request('status') === 'rejected' ) active @endif" href="{{ route('profiles.index', ['status' => 'rejected']) }}">Rejected</a>
        </li>
        <li class="nav-item">
            <a class="nav-link  @if ( request('status') === 'sendback' ) active @endif" href="{{ route('profiles.index', ['status' => 'sendback']) }}">Sendback</a>
        </li>
        <li class="nav-item">
            <a class="nav-link  @if ( request('status') === 'approved' ) active @endif" href="{{ route('profiles.index', ['status' => 'approved']) }}">Approved</a>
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
                            @if ( request('status') === null )
                                <a href="{{ route('profiles.show', ['id' => $profile->id]) }}" class="btn btn-success">Show</a>
                            @endif
                            @if ( request('status') === 'inprocess' )
                                <a href="{{ route('profiles.show', ['id' => $profile->id]) }}" class="btn btn-success">Show</a>
                            @endif
                            @if ( request('status') === 'approved' )
                                <a href="{{ route('profiles.show', ['id' => $profile->id]) }}" class="btn btn-success">Show</a>
                            @endif
                            @if ( request('status') === 'sendback' )
                                <a href="{{ route('profiles.show', ['id' => $profile->id]) }}" class="btn btn-success">Show</a>
                            @endif
                            @if ( request('status') === 'rejected' )
                                <a href="{{ route('profiles.show', ['id' => $profile->id]) }}" class="btn btn-success">Show</a>
                            @endif
                            @if ( request('status') === 'resubmitted' )
                                <a href="{{ route('profiles.show', ['id' => $profile->id]) }}" class="btn btn-success">Show</a>
                            @endif
                        </th>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="d-flex justify-content-center mt-2">
            <p>{{ $profiles->links() }}</p>
        </div>
    </div>
@endsection
