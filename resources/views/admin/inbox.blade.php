@extends('layouts.adminLayout')


@section('content')
    <h1>Inbox</h1>

    <div>

        <table class="table w-100 table-bordered">
            <thead>
                <tr>
                    <th scope="col">No</th>
                    <th scope="col">Reference ID</th>
                    <th scope="col">Company Name</th>
                    <th scope="col">First Applied Date</th>
                    <th scope="col">Subject</th>
                    <th scope="col">Status</th>
                    <th scope="col">Section</th>
                    <th scope="col">Action</th>
                </tr>
            </thead>
            <tbody>

                @php
                    $i = 1;
                @endphp
                @foreach ($application_heads as $app_head)
                    <tr>
                        <th scope="row">{{ $i++ }}</th>
                        <td>2021011700001</td>
                        <td>{{ $app_head->CompanyName }}</td>
                        <td>{{ $app_head->FirstApplyDate }}</td>
                        <td>{{ $app_head->subject }}</td>
                        <td><span class="p-2 bg-primary text-white">{{ $app_head->name }}</span></td>
                        <td>{{ $app_head->SectionName }}</td>
                        <td><a class="btn btn-green" href="{{ route('application.show', $app_head->id) }}">Show</a></td>
                    </tr>
                @endforeach

            </tbody>
        </table>
    </div>
@endsection
