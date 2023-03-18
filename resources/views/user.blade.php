@extends('layouts.customLayout')

@section('navbar')
    <x-navbar />
@endsection

@section('content')
    <div class="container">
        <h1 class="fs-4 mb-4">
            <div class="en">User Information</div>
            <div class="mm">အသုံးပြုသူအချက်အလက်</div>
        </h1>
        @if (session('message'))
            <div class="alert alert-success alert-dismissible" role="alert">
                {{ session('message') }}
                <button class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        <form class="row g-3 pb-5" method="POST">
            @csrf
            <div class="col-md-6">
                <label for="name" class="form-label required">
                    <span class="mm">ဆက်သွယ်ရမည့်ပုဂ္ဂိုလ် (Investor)</span>
                    <span class="en">Contact Person(Investor)</span>
                </label>
                <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" name="name"
                    value="{{ old('name', user()->name) }}">
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-md-6">
                <label for="phone" class="form-label required">
                    <span class="mm">ဖုန်းနံပါတ်</span>
                    <span class="en">Phone</span>
                </label>
                <input id="phone" type="text" class="form-control @error('phone') is-invalid @enderror"
                    name="phone" value="{{ old('phone', user()->phone) }}">
                @error('phone')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-md-6">
                <label class="required form-label" for="email">
                    <span class="mm">ကုမ္ပဏီအီးမေးလ်လိပ်စာ</span>
                    <span class="en">Company Email</span>
                </label>
                <input id="email" type="text" class="form-control @error('email') is-invalid @enderror"
                    name="email" value="{{ old('email', user()->email) }}">
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-md-6">
                <label for="secondary_email" class="form-label">
                    <span>Secondary Email</span>
                </label>
                <input id="secondary_email" type="text"
                    class="form-control @error('secondary_email') is-invalid @enderror" name="secondary_email"
                    value="{{ old('secondary_email', user()->secondary_email) }}">
                @error('secondary_email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label" for="password">
                    Password
                </label>
                <div class="input-group flex-nowrap @error('password') is-invalid @enderror">
                    <input id="password" class="form-control @error('password') is-invalid @enderror password"
                        type="password" name="password" placeholder="Current Password" />
                    <button type="button" onclick="toggleEye(this)" class="eye btn btn-primary flex align-items-center"
                        style="width: 3em;">
                        <i class="fa fa-eye"></i>
                        <i class="fa fa-eye-slash d-none"></i>
                    </button>
                </div>
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror

                <div class="text-muted mt-2">*uppercase,lowercase,digits and special characters.</div>
            </div>

            <div class="col-md-6">
                <label class="form-label" for="password_confirmation">
                    Confirm Password
                </label>
                <div class="input-group @error('password_confirmation') is-invalid @enderror password">
                    <input id="password_confirmation"
                        class="form-control @error('password_confirmation') is-invalid @enderror password" type="password"
                        name="password_confirmation" placeholder="Current Password" />
                    <button type="button" onclick="toggleEye(this)" class="eye btn btn-primary flex align-items-center"
                        style="width: 3em;">
                        <i class="fa fa-eye"></i>
                        <i class="fa fa-eye-slash d-none"></i>
                    </button>
                </div>
                @error('password_confirmation')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12 d-flex justify-content-end">
                <button class="btn btn-primary">Save</button>
            </div>
        </form>
    </div>
@endsection

@section('scripts')
    <script>
        function toggleEye(btn) {
            const ele = $('.password')
            const icons = $('.eye .fa')
            icons.addClass('d-none')
            const is_pass = ele.prop('type') === 'password'
            ele.prop('type', is_pass ? 'text' : 'password')
            icons.filter(is_pass ? '.fa-eye' : '.fa-eye-slash').removeClass('d-none')
        }
    </script>
@endsection
