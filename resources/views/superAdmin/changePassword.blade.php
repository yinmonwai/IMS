@extends('layouts.adminLayout')


@section('content')
    <div class="mx-auto mb-5 p-5" style="width: 700px; margin-top:100px; border: 1px solid lightgray;">
        <h3 class="mb-4">Change Password</h3>

        <form method="POST" action="{{ route('changePasswordStore') }}">
            @csrf

            @if (Session::has('alert'))
                <div class="alert alert-success form-group">

                    {{ Session::get('alert') }}

                    @php
                        
                        Session::forget('alert');
                        
                    @endphp
                </div>
            @endif

            @foreach ($errors->all() as $error)
                <div class="alert alert-danger">{{ $error }}</div>
            @endforeach

            <div class="row">
                <label for="password" class="col-md-4 col-form-label text-md-right">Current Password</label>

                <div class="col-md-6">
                    <input id="password" type="password" class="form-control" name="current_password"
                        autocomplete="current-password" required>
                </div>
            </div>

            <div class="row mt-3">
                <label for="password" class="col-md-4 col-form-label text-md-right">New Password</label>

                <div class="col-md-6">
                    <input id="new_password" type="password" class="form-control" name="new_password"
                        autocomplete="current-password" required>
                </div>
            </div>

            <div class="row mt-3">
                <label for="password" class="col-md-4 col-form-label text-md-right">New Confirm Password</label>

                <div class="col-md-6">
                    <input id="new_confirm_password" type="password" class="form-control" name="new_confirm_password"
                        autocomplete="current-password" required>
                </div>
            </div>

            <div class="row mt-4 mb-0">
                <div class="col-md-8 offset-md-4">
                    <button type="submit" class="btn btn-primary">
                        Update Password
                    </button>
                </div>
            </div>
        </form>
    </div>
@endsection
