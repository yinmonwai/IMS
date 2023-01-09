@extends('layouts.adminLayout')


@section('content')
    <div class="mx-auto mb-5 p-5" style="width: 700px; margin-top:100px; border: 1px solid lightgray;">
        <h3>{{ $id == 0 ? 'Create' : 'Update' }} Admin</h3>

        <form class="mt-5" action="{{ route('adminCreateEdit') }}" method="POST">
            @foreach ($errors->all() as $error)
                <div class="alert alert-danger">{{ $error }}</div>
            @endforeach

            @csrf
            <input type="hidden" name="admin_id" value="{{ $id }}">
            <div>
                <label for="admin-name" class="form-label">Name</label>
                <input type="text" class="form-control" id="admin-name" name="name"
                    value="{{ $id != 0 ? $admin->UserName : '' }}">

            </div>
            <div class="mt-4">
                <label for="admin-ID" class="form-label">Admin ID (must be unique)</label>
                <input type="text" class="form-control" id="admin-ID" name="userID"
                    value="{{ $id != 0 ? $admin->UserID : '' }}">
            </div>
            <div class="mt-4 {{ $id != 0 ? 'd-none' : '' }}">
                <label for="admin-password" class="form-label">Password</label>
                <input id="password" type="password" class="form-control @error('password') is-invalid @enderror"
                    name="password" {{ $id == 0 ? 'required' : '' }} autocomplete="new-password">

                @error('password')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            <div class="mt-4 {{ $id != 0 ? 'd-none' : '' }}">
                <label for="admin-password" class="form-label">Confirm Password</label>
                <input id="password-confirm" type="password" class="form-control" name="confirmPassword"
                    {{ $id == 0 ? 'required' : '' }} autocomplete="new-password">

                @error('confirmPassword')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            <div class="mt-4">
                <label for="admin-rank" class="form-label">Rank</label>
                <select class="form-select" id="admin-rank" name="rank_id" required>
                    <option value="">Choose</option>
                    @foreach ($ranks as $rank)
                        @if ($id != 0)
                            <option value="{{ $rank->id }}" {{ $rank->id == $admin->rank_id ? 'selected' : '' }}>
                                {{ $rank->RankName }}</option>
                        @else
                            <option value="{{ $rank->id }}">{{ $rank->RankName }}</option>
                        @endif
                    @endforeach
                </select>
            </div>

            <div class="mt-4">
                <label for="admin-section" class="form-label">Approve Sector</label>
                <select class="form-select" id="admin-section" name="permitType_id" required>
                    <option value="">Choose</option>
                    @foreach ($permit_types as $permit_type)
                        @if ($id != 0)
                            @if ($permit_type->id == 1)
                                <option value="1" {{ 1 == $admin->permitType_id ? 'selected' : '' }}>
                                    မြန်မာနိုင်ငံရင်းနှီးမြှုပ်နှံမှုကော်မရှင်</option>
                            @elseif($permit_type->id == 2)
                            @else
                                <option value="{{ $permit_type->id }}"
                                    {{ $permit_type->id == $admin->permitType_id ? 'selected' : '' }}>
                                    {{ $permit_type->type }}</option>
                            @endif
                        @else
                            @if ($permit_type->id == 1)
                                <option value="1">မြန်မာနိုင်ငံရင်းနှီးမြှုပ်နှံမှုကော်မရှင်</option>
                            @elseif($permit_type->id == 2)
                            @else
                                <option value="{{ $permit_type->id }}">{{ $permit_type->type }}</option>
                            @endif
                        @endif
                    @endforeach
                </select>
            </div>


            <button type="submit" class="mt-5 btn btn-green">Save</button>
            <a href="{{ route('adminManagement') }}" class="mt-5 btn btn-outline-danger">Back</a>

    </div>
@endsection
