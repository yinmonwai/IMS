@extends('layouts.adminLayout')


@section('content')
    <div class="mx-auto mb-5 p-5" style="width: 700px; margin-top:100px; border: 1px solid lightgray;">
        <h3 class="mb-4">Change Email for {{$user->name}}</h3>
        <form method="POST" action="{{ route('changeEmailStore',$user->id) }}">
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

            <div class="row mt-3">
                <label for="email" class="col-md-4 col-form-label text-md-right">Current Email</label>

                <div class="col-md-6">
                    <input id="current_email" type="email" class="form-control" name="current_email" value="{{$user->email}}"
                        autocomplete="current-email" readonly>
                </div>
            </div>

            <div class="row mt-3">
                <label for="new_email" class="col-md-4 col-form-label text-md-right">New Email</label>

                <div class="col-md-6">
                    <input id="new_email" type="email" class="form-control" name="new_email"
                        autocomplete="new-email" required>
                </div>
            </div>

            <div class="row mt-4 mb-0">
                <div class="col-md-8 offset-md-4">
                    <button type="submit" class="btn btn-primary">
                        Update Email
                    </button>
                    <a href="{{ route('userManagement') }}" class="btn btn-outline-danger">Back</a>

                </div>
            </div>
        </form>
    </div>
@endsection
