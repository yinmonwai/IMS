@extends('layouts.customLayout')

@section('content')
    <div class="container mt-5">
        <div class="row justify-content-center mb-5" style="width:80%;">

            <div class="col-md-3">
                <div id="wrapper" style="background-color: #f5f5f0;">
                    <!-- <div class="card-header">{{ __('Register') }}</div> -->

                    <div class="border p-5">
                        <h1>Register</h1>
                        <form method="POST" action="{{ route('register') }}" style="font-size: 18px">
                            @csrf

                            <div class="row">
                                <div class="col">
                                    <label for="">{{ __('Company Registration No') }}</label>
                                    <input id="registration_no" type="text"
                                        class="form-control @error('registration_no') is-invalid @enderror"
                                        name="registration_no" value="{{ old('registration_no') }}" required
                                        autocomplete="registration_no" autofocus>

                                    @error('registration_no')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mt-3">
                                <div class="col">
                                    <label for="permit_type" class="mb-1">{{ __('Permit Type') }}</label>
                                    <select name="permit_type" id="permit_type"
                                        class="form-control @error('registration_no') is-invalid @enderror" required>
                                        <option selected disabled>Choose Permit Type</option>
                                        @foreach ($permit_types as $permit_type)
                                            <option value="{{ $permit_type->id }}">{{ $permit_type->nameMM }}</option>
                                        @endforeach
                                    </select>
                                    @error('permit_type')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mt-3">
                                <div class="col">
                                    <label for="permit_no">{{ __('Permit No') }}</label>
                                    <input id="permit_no" type="text"
                                        class="form-control @error('permit_no') is-invalid @enderror" name="permit_no"
                                        value="{{ old('permit_no') }}" autocomplete="permit_no" required>

                                    @error('permit_no')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mt-2">
                                <div class="col">
                                    <label for="company_name">{{ __('Company Name') }}</label>
                                    <input id="company_name" type="text"
                                        class="form-control @error('company_name') is-invalid @enderror" name="company_name"
                                        value="{{ old('company_name') }}" autocomplete="company_name" required>

                                    @error('company_name')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mt-2">
                                <div class="col">
                                    <label for="">{{ __('Company Email') }}</label>
                                    <input id="email" type="email"
                                        class="form-control @error('email') is-invalid @enderror" name="email"
                                        value="{{ old('email') }}" autocomplete="email" required>

                                    @error('email')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mt-2">
                                <div class="col">
                                    <label for="">{{ __('Contact Person(Investor Name)') }}</label>
                                    <input id="name" type="text"
                                        class="form-control @error('name') is-invalid @enderror" name="name"
                                        value="{{ old('name') }}" autocomplete="name" required>

                                    @error('name')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>




                            <div class="row mt-2">
                                <div class="col">
                                    <label for="">{{ __('Phone') }}</label>
                                    <input id="phone" type="text"
                                        class="form-control @error('phone') is-invalid @enderror" name="phone"
                                        value="{{ old('phone') }}" autocomplete="phone" required>

                                    @error('phone')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>



                            <div class="row mt-2">
                                <div class="col">
                                    <label for="">{{ __('Password') }}</label>
                                    <input id="password" type="password"
                                        class="form-control @error('password') is-invalid @enderror" name="password"
                                        autocomplete="new-password" required>

                                    @error('password')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>



                            <div class="row mt-2">
                                <div class="col">
                                    <label for="">{{ __('Confirm Password') }}</label>
                                    <input id="password-confirm" type="password" class="form-control"
                                        name="password_confirmation" autocomplete="new-password" required>
                                </div>
                            </div>

                            <div class="row mt-2">
                                <div class="col-md-6 mt-2">
                                    <div class="captcha">
                                        <span>{!! captcha_img() !!}</span>
                                        <button type="button" class="btn-sm btn-danger" class="reload" id="reload">
                                            &#x21bb;
                                        </button>
                                    </div>
                                </div>
                                <div class="col-md-5">
                                    <input id="captcha" type="text"
                                        class="form-control @error('captcha') is-invalid @enderror"
                                        placeholder="Enter Captcha" name="captcha">

                                    @error('captcha')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>





                            <p class="mt-2">
                                <button type="submit" class="btn btn-primary mt-1">
                                    {{ __('Register') }}
                                </button>

                            </p>

                            <div class="form-group row mt-1">
                                <p class="change_link text-center mb-5" style="width: 600px !important; height: 70px;">
                                    Already a member ?
                                    <a href="{{ route('login') }}" class="to_register btn btn-outline-info"> Go to log in
                                    </a>
                                </p>
                            </div>
                        </form>
                    </div>
                </div>
                <br><br>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script type="text/javascript">
        $('#reload').click(function() {
            $.ajax({
                type: 'GET',
                url: 'reload-captcha',
                success: function(data) {
                    $(".captcha span").html(data.captcha);
                }
            });
        });
    </script>
@endsection
