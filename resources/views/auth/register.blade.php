@extends('layouts.customLayout')

@section('content')
    <style>
        .member_link {
            background: repeating-linear-gradient(-45deg, rgb(247, 247, 247), rgb(247, 247, 247) 15px, rgb(225, 234, 235) 15px, rgb(225, 234, 235) 30px, rgb(247, 247, 247) 30px);
        }
    </style>
    {{-- <link href="{{ captcha_layout_stylesheet_url() }}" type="text/css" rel="stylesheet"> --}}
    <div class="container" style="background-color: #f5f5f0;width:90%; border-radius:20px;margin-top:1.5em;">
        <form method="POST" action="{{ route('register') }}" style="font-size: 15px">
            @csrf
            <h3 class="pt-3">Registration</h3>
            <hr>
            <div class="row py-1 px-3">
                <div class="col-md-6">
                    <div class="row">
                        <div class="col-4 d-flex justify-content-end">
                            <label class="" for="">{{ __('Company Registration No') }}</label>
                        </div>
                        <div class="col-8">
                            <input id="registration_no" type="text"
                                class="form-control form-control-sm input-sm @error('registration_no') is-invalid @enderror"
                                name="registration_no" value="{{ old('registration_no') }}" required
                                autocomplete="registration_no" autofocus>

                            @error('registration_no')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="row">
                        <div class="col-4 d-flex justify-content-end">
                            <label for="">{{ __('Company Name') }}</label>
                        </div>
                        <div class="col-8">
                            <input id="company_name" type="text"
                                class="form-control form-control-sm @error('company_name') is-invalid @enderror"
                                name="company_name" value="{{ old('company_name') }}" autocomplete="company_name" required>

                            @error('company_name')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>
            <div class="row py-1 px-3 mt-3">
                <div class="col-md-6">
                    <div class="row">
                        <div class="col-4 d-flex justify-content-end">
                            <label for="">{{ __('Permit No') }}</label>
                        </div>
                        <div class="col-8">
                            <input id="permit_no" type="text"
                                class="form-control form-control-sm @error('permit_no') is-invalid @enderror"
                                name="permit_no" value="{{ old('permit_no') }}" autocomplete="permit_no" required>

                            @error('permit_no')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="row">
                        <div class="col-4 d-flex justify-content-end">
                            <label for="">{{ __('Permit Type') }}</label>
                        </div>
                        <div class="col-8">
                            <select name="permit_type" id="permit_type"
                                class="form-control form-control-sm @error('registration_no') is-invalid @enderror"
                                required>
                                <option selected disabled>Choose Permit Type</option>
                                @foreach ($permit_types as $permit_type)
                                    <option value="{{ $permit_type->id }}"
                                        @if (old('permit_type') == $permit_type->id) selected @endif>{{ $permit_type->nameMM }}
                                    </option>
                                @endforeach
                            </select>
                            @error('permit_type')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <div class="row py-1 px-3 mt-3">
                <div class="col-md-6">
                    <div class="row">
                        <div class="col-4 d-flex justify-content-end">
                            <label for="">{{ __('Contact Person(Investor)') }}</label>
                        </div>
                        <div class="col-8">
                            <input id="name" type="text"
                                class="form-control form-control-sm @error('name') is-invalid @enderror" name="name"
                                value="{{ old('name') }}" autocomplete="name" required>

                            @error('name')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="row">
                        <div class="col-4 d-flex justify-content-end">
                            <label for="">{{ __('Phone') }}</label>
                        </div>
                        <div class="col-8">
                            <input id="phone" type="text"
                                class="form-control form-control-sm @error('phone') is-invalid @enderror" name="phone"
                                value="{{ old('phone') }}" autocomplete="phone" required>

                            @error('phone')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <div class="row py-1 px-3 mt-3">

                <div class="col-md-6">
                    <div class="row">
                        <div class="col-4 d-flex justify-content-end">
                            <label for="">{{ __('Company Email') }}</label>
                        </div>
                        <div class="col-8">
                            <input id="email" type="email"
                                class="form-control form-control-sm @error('email') is-invalid @enderror" name="email"
                                value="{{ old('email') }}" autocomplete="email" required>

                            @error('email')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="row">
                        <div class="col-4 d-flex justify-content-end">
                            <label class="mt-1" for="">{{ __('Password') }}</label>
                        </div>
                        <div class="col-8">
                            <div class="input-group">
                                <input id="password" type="password"
                                    class="form-control form-control-sm @error('password') is-invalid @enderror"
                                    name="password" autocomplete="new-password" required onclick="textShow()">

                                <div class="btn btn-secondary input-group-text" onmousedown="toggle_pass()">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15"
                                        fill="currentColor" id="show_pass_icon" class="bi bi-eye-fill"
                                        viewBox="0 0 16 16">
                                        <path d="M10.5 8a2.5 2.5 0 1 1-5 0 2.5 2.5 0 0 1 5 0z" />
                                        <path
                                            d="M0 8s3-5.5 8-5.5S16 8 16 8s-3 5.5-8 5.5S0 8 0 8zm8 3.5a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7z" />
                                    </svg>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height=15 fill="currentColor"
                                        id="hide_pass_icon" class="bi bi-eye-slash-fill d-none" viewBox="0 0 16 16">
                                        <path
                                            d="m10.79 12.912-1.614-1.615a3.5 3.5 0 0 1-4.474-4.474l-2.06-2.06C.938 6.278 0 8 0 8s3 5.5 8 5.5a7.029 7.029 0 0 0 2.79-.588zM5.21 3.088A7.028 7.028 0 0 1 8 2.5c5 0 8 5.5 8 5.5s-.939 1.721-2.641 3.238l-2.062-2.062a3.5 3.5 0 0 0-4.474-4.474L5.21 3.089z" />
                                        <path
                                            d="M5.525 7.646a2.5 2.5 0 0 0 2.829 2.829l-2.83-2.829zm4.95.708-2.829-2.83a2.5 2.5 0 0 1 2.829 2.829zm3.171 6-12-12 .708-.708 12 12-.708.708z" />
                                    </svg>
                                </div>
                            </div>
                            @error('password')
                                <span class="text-danger fs-6">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                            <p id="textForPass2" class="text-muted" style="font-size: 0.8rem;">
                                *uppercase,lowercase,digits and special characters.</p>
                        </div>
                    </div>
                </div>

            </div>

            <div class="row py-1 px-3 mt-3">
                <div class="col-md-6">
                    <div class="row">
                        <div class="col-4 d-flex justify-content-end">
                            <label for="">{{ __('Secondry Email') }}</label>
                        </div>
                        <div class="col-8">
                            <input type="email" id="secondaryemail" class="form-control form-control-sm"
                                name="secondaryemail">
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="row">
                        <div class="col-4 d-flex justify-content-end">
                            <label class="mt-1" for="">{{ __('Confirm Password') }}</label>
                        </div>
                        <div class="col-8">
                            <div class="input-group">
                                <input id="password-confirm" type="password" class="form-control form-control-sm"
                                    name="password_confirmation" autocomplete="new-password" required>
                                <div class="btn btn-secondary input-group-text" onmousedown="toggle_confirm_pass()">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15"
                                        fill="currentColor" id="show_pass_confirm_icon" class="bi bi-eye-fill"
                                        viewBox="0 0 16 16">
                                        <path d="M10.5 8a2.5 2.5 0 1 1-5 0 2.5 2.5 0 0 1 5 0z" />
                                        <path
                                            d="M0 8s3-5.5 8-5.5S16 8 16 8s-3 5.5-8 5.5S0 8 0 8zm8 3.5a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7z" />
                                    </svg>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15"
                                        fill="currentColor" id="hide_pass_confirm_icon"
                                        class="bi bi-eye-slash-fill d-none" viewBox="0 0 16 16">
                                        <path
                                            d="m10.79 12.912-1.614-1.615a3.5 3.5 0 0 1-4.474-4.474l-2.06-2.06C.938 6.278 0 8 0 8s3 5.5 8 5.5a7.029 7.029 0 0 0 2.79-.588zM5.21 3.088A7.028 7.028 0 0 1 8 2.5c5 0 8 5.5 8 5.5s-.939 1.721-2.641 3.238l-2.062-2.062a3.5 3.5 0 0 0-4.474-4.474L5.21 3.089z" />
                                        <path
                                            d="M5.525 7.646a2.5 2.5 0 0 0 2.829 2.829l-2.83-2.829zm4.95.708-2.829-2.83a2.5 2.5 0 0 1 2.829 2.829zm3.171 6-12-12 .708-.708 12 12-.708.708z" />
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row py-1 px-3 mt-3">
                <div class="col-md-6">
                    <div class="form-outline d-flex" style="position: relative;float: right;">
                        <div class="captcha">
                            <span class="me-4">{!! captcha_img() !!}</span>
                            <button type="button" class="btn-sm btn-danger" class="reload" id="reload">
                                &#x21bb;
                            </button>
                        </div>
                        <div>
                            <input id="captcha" type="text"
                                class="form-control form-control-sm @error('captcha') is-invalid @enderror"
                                style="width: 200px;margin-left:20px;" placeholder="Enter Captcha" name="captcha">
                            @error('captcha')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror

                        </div>
                    </div>

                </div>
                <div class="col-md-6" style="padding-bottom: 0px;">
                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary" style="width: 200px;">
                            {{ __('Register') }}
                        </button>

                    </div>
                </div>
            </div>


        </form>
        <div class="row mt-4 member_link d-flex justify-content-center"
            style="border-radius: 0px 0px 20px 20px; padding:2px;background-color: #E1EAEB;">

            <p class=" text-center mt-2">
                Already a member ?
                <a href="{{ route('login') }}" class="to_register btn btn-info ml-1"> Go to log in </a>
            </p>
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

        function toggle_pass() {
            let pass = document.getElementById('password');
            let show_pass_icon = document.getElementById('show_pass_icon');
            let hide_pass_icon = document.getElementById('hide_pass_icon');
            pass.type == 'password' ? show_pass_icon.classList.add('d-none') : show_pass_icon.classList.remove('d-none');
            pass.type == 'password' ? hide_pass_icon.classList.remove('d-none') : hide_pass_icon.classList.add('d-none');
            pass.type == 'password' ? pass.type = 'text' : pass.type = 'password';
        };

        function toggle_confirm_pass() {
            let pass = document.getElementById('password-confirm');
            let show_pass_confirm_icon = document.getElementById('show_pass_confirm_icon');
            let hide_pass_confirm_icon = document.getElementById('hide_pass_confirm_icon');
            pass.type == 'password' ? show_pass_confirm_icon.classList.add('d-none') : show_pass_confirm_icon.classList
                .remove('d-none');
            pass.type == 'password' ? hide_pass_confirm_icon.classList.remove('d-none') : hide_pass_confirm_icon.classList
                .add('d-none');
            pass.type == 'password' ? pass.type = 'text' : pass.type = 'password';
        };
        // let textForPass = $('#textForPass');
        let textForPass2 = $('#textForPass2');
        $(document).ready(function() {

            // textForPass.hide();
            textForPass2.hide();

        });

        function textShow() {
            // textForPass.show(300);
            textForPass2.show(300);
        }
    </script>
@endsection
