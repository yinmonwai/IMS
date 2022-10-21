@extends('layouts.customLayout')

@section('content')
{{-- <link href="{{ captcha_layout_stylesheet_url() }}" type="text/css" rel="stylesheet"> --}}
<div class="container"  style="background-color: #f5f5f0; padding:30px;width:50%; border-radius:20px;">
    
    <form method="POST" action="{{ route('register') }}" style="font-size: 18px">
        @csrf
        <h1>Registration</h1>
        <hr>
        <div><!-- Start -->

            <div class="row">
                <div class="col-md-5">
                    <!-- Company Registration No -->
                    <div class="form-outline">
                    <label class="form-label" for="">{{ __('Company Registration No') }}</label>
                    <input id="registration_no" type="text"
                        class="form-control input-sm @error('registration_no') is-invalid @enderror"
                        name="registration_no" value="{{ old('registration_no') }}"
                        required autocomplete="registration_no" autofocus>

                    @error('registration_no')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                        
                    </div>
                </div>
                <div class="col-md-7">
                    <!-- Company Name -->
                    <div class="form-outline">
                    <label class="form-label" for="company_name">{{ __('Company Name') }}</label>
                    <input id="company_name" type="text" class="form-control @error('company_name') is-invalid @enderror"
                        name="company_name" value="{{ old('company_name') }}" autocomplete="company_name" required>

                    @error('company_name')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>
            </div>
            <!-- ------ -->
            <div class="col-md-6 mt-2">
                <div class="form-outline">
                    <label class="form-label" for="permit_no">{{ __('Permit No') }}</label>
                    <input id="permit_no" type="text" class="form-control @error('permit_no') is-invalid @enderror"
                        name="permit_no" value="{{ old('permit_no') }}" autocomplete="permit_no" required>

                    @error('permit_no')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>
            </div>
            <div class="col-md-6 mt-2">
                <div class="form-outline">
                    <label class="form-label" for="permit_type" class="mb-1">{{ __('Permit Type') }}</label>
                    <select name="permit_type" id="permit_type" class="form-control @error('registration_no') is-invalid @enderror" required>
                        <option selected disabled>Choose Permit Type</option>
                        @foreach ($permit_types as $permit_type)
                            <option value="{{ $permit_type->id }}" @if(old('permit_type') == $permit_type->id) selected @endif>{{ $permit_type->nameMM }}</option>
                        @endforeach
                    </select>
                    @error('permit_type')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                @enderror
                </div>
            </div>

            <!-- ----- -->

            <div class="col-md-4 mt-2">
                <div class="form-outline">
                        <label class="form-label" for="">{{ __('Contact Person(Investor Name)') }}</label>
                        <input id="name" type="text" class="form-control @error('name') is-invalid @enderror"
                            name="name" value="{{ old('name') }}" autocomplete="name" required>

                        @error('name')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                </div>
            </div>

            <div class="col-md-4 mt-2">
                <div class="form-outline">
                    <label class="form-label" for="">{{ __('Company Email') }}</label>
                    <input id="email" type="email" class="form-control @error('email') is-invalid @enderror"
                        name="email" value="{{ old('email') }}" autocomplete="email" required>

                    @error('email')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>
            </div>

            <div class="col-md-4 mt-2">
                <div class="form-outline">
                    <label class="form-label" for="">{{ __('Secondry Email') }}</label>
                    <input type="email" id="secondaryemail" class="form-control" name="secondaryemail">
                </div>
            </div>
            
            <!-- ----- -->

            <div class="col-md-4 mt-2">
                <div class="form-outline">
                    <label class="form-label" for="">{{ __('Phone') }}</label>
                    <input id="phone" type="text" class="form-control @error('phone') is-invalid @enderror"
                        name="phone" value="{{ old('phone') }}" autocomplete="phone" required>

                    @error('phone')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>
            </div>

            <div class="col-md-4 mt-2">
                <div class="form-outline">
                    <label class="form-label" for="">{{ __('Password') }}</label>
                    <div class="input-group">
                        <input id="password" type="password"
                        class="form-control @error('password') is-invalid @enderror" name="password" autocomplete="new-password" required onclick="textShow()">
                        
                        <div class="btn btn-secondary input-group-text"
                        onmousedown="toggle_pass()">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" id="show_pass_icon" class="bi bi-eye-fill" viewBox="0 0 16 16">
                                <path d="M10.5 8a2.5 2.5 0 1 1-5 0 2.5 2.5 0 0 1 5 0z"/>
                                <path d="M0 8s3-5.5 8-5.5S16 8 16 8s-3 5.5-8 5.5S0 8 0 8zm8 3.5a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7z"/>
                            </svg>
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height=20 fill="currentColor" id="hide_pass_icon" class="bi bi-eye-slash-fill d-none" viewBox="0 0 16 16">
                                <path d="m10.79 12.912-1.614-1.615a3.5 3.5 0 0 1-4.474-4.474l-2.06-2.06C.938 6.278 0 8 0 8s3 5.5 8 5.5a7.029 7.029 0 0 0 2.79-.588zM5.21 3.088A7.028 7.028 0 0 1 8 2.5c5 0 8 5.5 8 5.5s-.939 1.721-2.641 3.238l-2.062-2.062a3.5 3.5 0 0 0-4.474-4.474L5.21 3.089z"/>
                                <path d="M5.525 7.646a2.5 2.5 0 0 0 2.829 2.829l-2.83-2.829zm4.95.708-2.829-2.83a2.5 2.5 0 0 1 2.829 2.829zm3.171 6-12-12 .708-.708 12 12-.708.708z"/>
                            </svg>
                        </div>
                    </div>
                    @error('password')
                        <span class="text-danger fs-6">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>
                {{-- <p id="textForPass" class="text-muted" style="font-size: 0.9rem;">password is 8 characters long.</p> --}}
                <p id="textForPass2" class="text-muted" style="font-size: 0.8rem;">*uppercase,lowercase,digits and special characters.</p>
            </div>

            <div class="col-md-4 mt-2">
                <div class="form-outline">
                    <label class="form-label" for="">{{ __('Confirm Password') }}</label>
                    <div class="input-group">
                        <input id="password-confirm" type="password" class="form-control" 
                        name="password_confirmation" autocomplete="new-password" required>
                        <div class="btn btn-secondary input-group-text" onmousedown="toggle_confirm_pass()">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" id="show_pass_confirm_icon" class="bi bi-eye-fill" viewBox="0 0 16 16">
                                <path d="M10.5 8a2.5 2.5 0 1 1-5 0 2.5 2.5 0 0 1 5 0z"/>
                                <path d="M0 8s3-5.5 8-5.5S16 8 16 8s-3 5.5-8 5.5S0 8 0 8zm8 3.5a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7z"/>
                            </svg>
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height=20 fill="currentColor" id="hide_pass_confirm_icon" class="bi bi-eye-slash-fill d-none" viewBox="0 0 16 16">
                                <path d="m10.79 12.912-1.614-1.615a3.5 3.5 0 0 1-4.474-4.474l-2.06-2.06C.938 6.278 0 8 0 8s3 5.5 8 5.5a7.029 7.029 0 0 0 2.79-.588zM5.21 3.088A7.028 7.028 0 0 1 8 2.5c5 0 8 5.5 8 5.5s-.939 1.721-2.641 3.238l-2.062-2.062a3.5 3.5 0 0 0-4.474-4.474L5.21 3.089z"/>
                                <path d="M5.525 7.646a2.5 2.5 0 0 0 2.829 2.829l-2.83-2.829zm4.95.708-2.829-2.83a2.5 2.5 0 0 1 2.829 2.829zm3.171 6-12-12 .708-.708 12 12-.708.708z"/>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>
            <!-- ---- -->


            
                <div class="col-md-3">
                    <div class="form-outline" style="position: relative;float: right;">
                        <div class="captcha mt-4 mb-2">
                            <span class="me-4">{!! captcha_img() !!}</span>
                            <button type="button" class="btn-sm btn-danger" class="reload" id="reload">
                                &#x21bb;
                            </button>
                        </div>
                    </div>
                    <br><br>
                    <div class="form-outline">
                        <input id="captcha" type="text" class="form-control @error('captcha') is-invalid @enderror" placeholder="Enter Captcha" name="captcha">
                        @error('captcha')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror  
                        
                    </div>
                </div>
                
                {{-- @captcha
                <input type="text" id="captcha" name="captcha" autocomplete="off"> --}}

                {{-- {!! captcha_image_html('ContactCaptcha') !!}
            <input class="form-control" type="text" id="CaptchaCode" name="CaptchaCode"> --}}

                <div class="col-md-9">
                    <div class="d-flex justify-content-end mt-5">
                        <button type="submit" class="btn btn-primary mt-1">
                            {{ __('Register') }}
                        </button> 
                    </div>
                </div>

                <div class="col-md-12 mt-2 pt-4" style="position:relative">
                    <p class="change_link text-center mb-5" style="position:absolute; width:100%; height:60px;border-radius:10%;">
                        Already a member ?
                        <a href="{{ route('login') }}" class="to_register btn btn-outline-info"> Go to log in </a>
                    </p>
                    
                </div>
                <br>
            
            

        </div><!-- end -->
    </form>
    
</div>

@endsection

@section('scripts')
<script type="text/javascript">
    $('#reload').click(function () {
        $.ajax({
            type: 'GET',
            url: 'reload-captcha',
            success: function (data) {
                $(".captcha span").html(data.captcha);
            }
        });
    });
    
    function toggle_pass(){ 
        let pass = document.getElementById('password');
        let show_pass_icon = document.getElementById('show_pass_icon');
        let hide_pass_icon = document.getElementById('hide_pass_icon');
        pass.type == 'password' ? show_pass_icon.classList.add('d-none'): show_pass_icon.classList.remove('d-none');
        pass.type == 'password' ? hide_pass_icon.classList.remove('d-none'): hide_pass_icon.classList.add('d-none');
        pass.type == 'password' ? pass.type = 'text': pass.type = 'password';
    };
    
    function toggle_confirm_pass(){ 
        let pass = document.getElementById('password-confirm');
        let show_pass_confirm_icon = document.getElementById('show_pass_confirm_icon');
        let hide_pass_confirm_icon = document.getElementById('hide_pass_confirm_icon');
        pass.type == 'password' ? show_pass_confirm_icon.classList.add('d-none'): show_pass_confirm_icon.classList.remove('d-none');
        pass.type == 'password' ? hide_pass_confirm_icon.classList.remove('d-none'): hide_pass_confirm_icon.classList.add('d-none');
        pass.type == 'password' ? pass.type = 'text': pass.type = 'password';
    };
    // let textForPass = $('#textForPass');
    let textForPass2 = $('#textForPass2');
    $(document).ready(function () {
        
        // textForPass.hide();
        textForPass2.hide();
        
    });
    function textShow() {
        // textForPass.show(300);
        textForPass2.show(300);
    }
</script>
@endsection
