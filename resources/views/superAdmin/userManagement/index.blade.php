@extends('layouts.adminLayout')


@section('content')
    <div class="mx-auto d-flex justify-content-between" style="width: 95%; margin-top:100px;">
        <h3>User List</h3>
        
    </div>
    <div class="float-end">
        <button type="submit" class="btn btn-primary">
            <i class="fa fa-solid fa-search"></i> Search
        </button>
    </div>

    <div class=" my-5" style="overflow-x: auto;">
        <table class="table">
            <thead>
                <tr>
                    <th scope="col">No</th>
                    <th>Company Name</th>
                    <th>Company Registration</th>
                    <th>Permit No</th>
                    <th>Permit Type</th>
                    <th>Investor Name</th>
                    <th>Phone No</th>
                    <th>Email</th>
                    
                    <th style="width: 300px" >Action</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $i = 1;
                @endphp
                @foreach ($users as $user)
                    <tr>
                        <td scope="row">{{ $i++ }}</td>
                        <td>{{ $user->company_name }}</td>
                        <td>{{ $user->registration_no }}</td>
                        <td>{{ $user->permit_no}}</td>
                        <td>{{ $user->permit_type_relation->nameENG }}</td>
                        <td>{{ $user->name}}</td>
                        <td>{{ $user->phone}}</td>
                        <td>{{ $user->email}}</td>

                        <td >
                            <a href="{{ route('changePasswordUser', $user->id) }}" class="btn btn-green btn-sm mb-1" style="width: 150px;">Change Password</a>
                            <a href="{{ route('changeEmail', $user->id) }}" class="btn btn-primary btn-sm" style="width: 150px;">Change Email</a>
                           
                        </td>
                        
                    </tr>
                @endforeach
            </tbody>
            <tbody>
                <tr>

                </tr>
            </tbody>
        </table>
    </div>

    
@endsection
