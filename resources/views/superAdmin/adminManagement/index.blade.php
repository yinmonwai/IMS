@extends('layouts.adminLayout')


@section('content')
    <div class="mx-auto d-flex justify-content-between" style="width: 95%; margin-top:100px;">
        <h3>Admin List</h3>
        <a href="{{ route('adminManagementCreate', 0) }}" class="btn btn-green">Add New</a>
    </div>

    <div class=" my-5" style="width: 100%;">
        <table class="table">
            <thead>
                <tr>
                    <th scope="col">No</th>
                    <th scope="col">Admin ID</th>
                    <th scope="col">Admin Name</th>
                    <th scope="col">Rank</th>
                    <th scope="col">Approve Sector</th>
                    <th scope="col" style="width: 300px">Action</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $i = 1;
                @endphp
                @foreach ($admins as $admin)
                    <tr>
                        <td scope="row">{{ $i++ }}</td>
                        <td>{{ $admin->UserID }}</td>
                        <td>{{ $admin->UserName }}</td>
                        <td>{{ $admin->rank->RankName }}</td>

                        @if ($admin->permitType_id == 1)
                            <td>မြန်မာနိုင်ငံရင်းနှီးမြှုပ်နှံမှုကော်မရှင်</td>
                        @else
                            <td>{{ $admin->permit_type ? $admin->permit_type->type : '-' }}</td>
                        @endif
                        <td >
                            <a href="{{ route('changePasswordAll', $admin->id) }}" class="btn btn-green btn-sm">Change Password</a>
                            <a href="{{ route('adminManagementCreate', $admin->id) }}" class="btn btn-green btn-sm">Edit</a>
                            <a href="{{ route('adminManagementDelete', $admin->id) }}" class="btn btn-danger btn-sm"
                                onclick="return confirm('Are you sure to delete?');">Delete</a>
                        </td>
                        
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
