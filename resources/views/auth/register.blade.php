@extends('layouts.customLayout')

@section('content')
    <style>
        .member_link {
            background: repeating-linear-gradient(-45deg, rgb(247, 247, 247), rgb(247, 247, 247) 15px, rgb(225, 234, 235) 15px, rgb(225, 234, 235) 30px, rgb(247, 247, 247) 30px);
        }
    </style>
    @php
        $permit_attach = $files->pull('permit_attach');
        $company_reg_attach = $files->pull('company_registration_attach');
    @endphp
    {{-- <link href="{{ captcha_layout_stylesheet_url() }}" type="text/css" rel="stylesheet"> --}}
    <div class="container mt-4 g-0 overflow-hidden rounded-4" style="background: #f5f5f0">
        <h1 class="fs-4 d-flex align-items-center py-2 px-3" style="background: rgba(0, 0, 0, 0.1)">
            Registration
            <x-lang class="ms-auto" />
        </h1>

                <p class="mm text-danger text-center">တိုင်းဒေသကြီး/ပြည်နယ် ရင်းနှီးမြှုပ်နှံမှုကော်မတီများမှ အတည်ပြုမိန့်ရရှိထားပြီးဖြစ်ပါက နံပါတ်ရှေ့တွင်ပါဝင်သော အတိုကောက်စကားလုံးကိုပါဖြည့်သွင်းရန် (ဥပမာ-ရန်ကုန်တိုင်း-ရကတ)</p>

        <form class="px-3 py-1" method="POST" action="{{ route('register') }}" style="font-size: 0.9rem;" enctype="multipart/form-data">
            @csrf
            <div class="row space-y">
                <div class="my-2 col-lg-12 col-xl-6">
                    <div class="row">
                        <div class="col-5 d-flex align-items-center justify-content-end">
                            <label class="required" for="registration_no">
                                <span class="mm">ကုမ္ပဏီမှတ်ပုံတင်အမှတ်</span>
                                <span class="en">Company Registeration No.</span>
                            </label>
                        </div>
                        <div class="col-7">
                            <input id="registration_no" type="text"
                                class="form-control @error('registration_no') is-invalid @enderror" name="registration_no"
                                value="{{ old('registration_no') }}" autocomplete="registration_no" required>

                            @error('registration_no')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                </div>
                <div class="my-2 col-lg-12 col-xl-6">
                    <div class="row">
                        <div class="col-5 d-flex align-items-center justify-content-end">
                            <label class="required" for="company_name">
                                <span class="mm">ကုမ္ပဏီအမည်(အင်္ဂလိပ်)</span>
                                <span class="en">Company Name</span>
                            </label>
                        </div>
                        <div class="col-7">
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
                </div>

                <div class="my-2 col-lg-12 col-xl-6">
                    <div class="row">
                        <div class="col-5 d-flex align-items-center justify-content-end">
                            <label class="required" for="permit_no">
                                <span class="mm">ခွင့်ပြုမိန့်/အတည်ပြုမိန့်အမှတ်</span>
                                <span class="en">Permit/Endorsement No.</span>
                            </label>
                        </div>
                        <div class="col-7">
                            <input id="permit_no" type="text" class="form-control @error('permit_no') is-invalid @enderror" name="permit_no" value="{{ old('permit_no') }}" autocomplete="permit_no" required>
                            @error('permit_no')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                </div>
                <div class="my-2 col-lg-12 col-xl-6">
                    <div class="row">
                        <div class="col-5 d-flex align-items-center justify-content-end">
                            <label class="required" for="permit_type">
                                <span class="mm">ခွင့်ပြုမိန့်/အတည်ပြုမိန့် <br> အမျိုးအစား</span>
                                <span class="en">Permit/Endorsement Type</span>
                            </label>
                        </div>
                        <div class="col-7">
                            <select name="permit_type" id="permit_type"
                                class="form-control @error('registration_no') is-invalid @enderror" required>
                                <option selected value="" disabled>Choose Permit Type</option>
                                @foreach ($permit_types as $permit_type)
                                    <option data-lang_en="{{ $permit_type->nameENG }}"
                                        data-lang_mm="{{ $permit_type->nameMM }}" value="{{ $permit_type->id }}"
                                        @if (old('permit_type') == $permit_type->id) selected @endif>
                                        {{ $permit_type->nameENG }}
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

                <div class="my-2 col-lg-12 col-xl-6">
                    <div class="row">
                        <div class="col-5 d-flex align-items-center justify-content-end">
                            <label class="form-label required">
                                <span class="mm">ခွင့်ပြုမိန့်၊ အတည်ပြုမိန့်စာရွက်စာတမ်း</span>
                                <span class="en">Permit/Endorsement File</span>
                            </label>
                        </div>
                        <div class="col-7">
                            <input type="file" accept="application/pdf" class="form-control"
                            name="{{$permit_attach->tag_name}}">
                            @error('permit_attach')
                                <span class="text-danger" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                </div>
                <div class="my-2 col-lg-12 col-xl-6">
                    <div class="row">
                        <div class="col-5 d-flex align-items-center justify-content-end">
                            <label class="form-label required">
                                <span class="mm">{{ $company_reg_attach->nameMM }}</span>
                                <span class="en">Company Registration File</span>
                            </label>
                        </div>
                        <div class="col-7">
                            <input type="file" accept="application/pdf" class="form-control"
                            name="{{$company_reg_attach->tag_name}}">
                            @error('company_registration_attach')
                                <span class="text-danger" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="my-2 col-lg-12 col-xl-6">
                    <div class="row">
                        <div class="col-5 d-flex align-items-center justify-content-end">
                            <label class="required" for="name" class="text-truncate">
                                <span class="mm">ဆက်သွယ်ရမည့်ပုဂ္ဂိုလ် (Investor)</span>
                                <span class="en">Contact Person(Investor)</span>
                            </label>
                        </div>
                        <div class="col-7">
                            <input id="name" type="text" class="form-control @error('name') is-invalid @enderror"
                                name="name" value="{{ old('name') }}" autocomplete="name" required>

                            @error('name')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                </div>
                <div class="my-2 col-lg-12 col-xl-6">
                    <div class="row">
                        <div class="col-5 d-flex align-items-center justify-content-end">
                            <label class="required" for="phone">
                                <span class="mm">ဖုန်းနံပါတ်</span>
                                <span class="en">Phone</span>
                            </label>
                        </div>
                        <div class="col-7">
                            <input id="phone" type="text" class="form-control @error('phone') is-invalid @enderror"
                                name="phone" value="{{ old('phone') }}" autocomplete="phone" required>

                            @error('phone')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="my-2 col-lg-12 col-xl-6">
                    <div class="row">
                        <div class="col-5 d-flex align-items-center justify-content-end">
                            <label class="required" for="email">
                                <span class="mm">ကုမ္ပဏီအီးမေးလ်လိပ်စာ</span>
                                <span class="en">Company Email</span>
                            </label>
                        </div>
                        <div class="col-7">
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
                </div>

                <div class="my-2 col-lg-12 col-xl-6">
                    <div class="row">
                        <div class="col-5 d-flex align-items-center justify-content-end">
                            <label for="secondary_email">
                                <span>Secondary Email</span>
                            </label>
                        </div>
                        <div class="col-7">
                            <input id="secondary_email" type="email" class="form-control" name="secondary_email">
                        </div>
                    </div>
                </div>

                <div class="my-2 col-lg-12 col-xl-6">
                    <div class="row">
                        <div class="col-5 d-flex align-items-center justify-content-end">
                            <label class="mt-1 required" for="password">
                                Password
                            </label>
                        </div>
                        <div class="col-7">
                            <div class="input-group">
                                <input id="password" type="password"
                                    class="form-control @error('password') is-invalid @enderror" name="password"
                                    autocomplete="new-password" required onclick="textShow()">

                                <div class="btn btn-secondary input-group-text d-flex justify-content-center"
                                    onclick="toggle_pass()">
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


                <div class="my-2 col-lg-12 col-xl-6">
                    <div class="row">
                        <div class="col-5 d-flex align-items-center justify-content-end">
                            <label class="required" for="password_confirmation">
                                {{ __('Confirm Password') }}
                            </label>
                        </div>
                        <div class="col-7">
                            <div class="input-group">
                                <input id="password_confirmation" type="password" class="form-control"
                                    name="password_confirmation" autocomplete="new-password" required>
                                <div class="btn btn-secondary input-group-text d-flex justify-content-center"
                                    onclick="toggle_confirm_pass()">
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

                {{-- <div class="my-2 col-lg-12 col-xl-6">
                    <div class="row">
                        <div class="offset-3 col-9 d-flex gap-2 align-items-center">
                            <span style="min-width: 120px; min-height: 36px; outline: 2px solid #999;"
                                class="captcha">{!! captcha_img() !!}</span>
                            <button type="button" class="btn btn-danger" id="reload">&#x21bb;</button>
                            <input id="captcha" class="form-control @error('captcha') is-invalid @enderror"
                                placeholder="Enter Captcha *" name="captcha">
                            @error('captcha')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                </div> --}}

                <div class="my-2 col-lg-12 col-xl-6 d-flex align-items-center">
                    <button type="submit" class="btn btn-primary ms-auto">
                        {{ __('Register') }}
                    </button>
                </div>
            </div>


        </form>
        <div class="row mt-4 member_link d-flex align-items-center"
            style="border-radius: 0px 0px 20px 20px; padding:2px;background-color: #E1EAEB;">

            <p class="text-center mt-2">
                Already a member ?
                <a href="{{ route('login') }}" class="to_register btn btn-info ml-1"> Go to log in </a>
            </p>
        </div>
    </div>
@endsection

@section('scripts')
    <script src="https://unpkg.com/imask"></script>
    <script type="text/javascript">
        // $('#reload').click(function() {
        //     $.ajax({
        //         type: 'GET',
        //         url: 'reload-captcha',
        //         success: data => $(".captcha").html(data)
        //     });
        // });

        function toggle_pass() {
            let pass = document.getElementById('password');
            let show_pass_icon = document.getElementById('show_pass_icon');
            let hide_pass_icon = document.getElementById('hide_pass_icon');
            pass.type == 'password' ? show_pass_icon.classList.add('d-none') : show_pass_icon.classList.remove('d-none');
            pass.type == 'password' ? hide_pass_icon.classList.remove('d-none') : hide_pass_icon.classList.add('d-none');
            pass.type == 'password' ? pass.type = 'text' : pass.type = 'password';
        };

        function toggle_confirm_pass() {
            let pass = document.getElementById('password_confirmation');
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
            // textForPass.show();
            textForPass2.show();
        }

        var i_mask_settings = [
            {
                element : 'registration_no',
                option : {
                    overwrite: true,
                    mask: /^[\w\-!@#$%^&*()_+={}\[\]|;:'",.\/<>?`~\s]*$/,
                }
            },
            {
                element : 'permit_no',
                option : {
                    mask: /^[\u1000-\u109F\u2190-\u21FF\s!@#$%&*(),.:"-\/]*$/,
                }
            },
        ];

        i_mask_settings.forEach(setting => {
            IMask(document.getElementById(setting.element), setting.option);
        });
    </script>
@endsection
