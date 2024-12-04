@extends('layouts.customLayout')

@section('content')
    <div class="container mt-5" style="margin-left:50px;">

        <div class="row justify-content-center" style="width:100%;">
            <div class="col-md-3">
                <div id="wrapper">
                    <div id="login" class="animate form">
                        {{-- <h1>Login</h1> --}}
                        <img src="{{ asset('images/dica-logo.jpg') }}" class="img-responsive logoImg1">
                        <form method="POST" action="{{ route('login') }}">
                            @csrf
                            <p>
                                <label for="email"
                                    class="col-md-4 col-form-label text-md-right">{{ __('E-Mail Address') }}</label>
                                <input id="email" type="email"
                                    class="form-control @error('email') is-invalid @enderror" name="email"
                                    value="{{ old('email') }}" required autocomplete="email" autofocus>
                                @if(session('error'))
                                    <span class="text-danger" role="alert">
                                        <strong>{{ session('error') }}</strong>
                                    </span>
                                @endif
                                @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </p>
                            <!-- </div>
                            -->
                            <!-- <div class="form-group row mt-3"> -->
                            <div>
                                <label for="password" class="youpasswd">Password</label>
                                <div style="display: flex; align-items: center;">
                                    <!-- Password input field -->
                                    <input id="password" name="password" required="required" class="form-control" type="password" style="padding-right: 40px;" />

                                    <!-- Eye button to toggle password visibility -->
                                    <button type="button" id="toggle-password" style="border: none; background: none; cursor: pointer; padding: 0 10px;">
                                        <i id="eye-icon" class="fa fa-eye"></i>
                                    </button>
                                </div>
                            </div>
                            @error('password')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror

                            <p>
                                <Label style="margin-top: 20px;">
                                    <span><input class="m-2" type="checkbox" name="remember">Remember me</span>
                                </Label><br>

                                @if (Route::has('password.request'))
                                    <a class="btn btn-link" href="{{ route('password.request') }}">
                                        {{ __('Forgot Your Password?') }}
                                    </a>
                                @endif

                                <button type="submit" class="btn btn-primary">
                                    {{ __('Login') }}
                                </button>


                            </p>

                            <!-- </div> -->

                            <div class="col-md-8 offset-md-4">
                                <p class="change_link text-center mb-2" style="width:; height: 58px;">
                                    Not a member yet ?
                                    <a href="{{ route('register') }}" class="to_register btn btn-outline-info">Join
                                        us</a>
                                </p>
                            </div>

                            <div class="form-group row mt-3">

                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div> <!-- end row -->
        <br>
    </div>
    <script>
        document.getElementById('toggle-password').addEventListener('click', function() {
            var passwordField = document.getElementById('password');
            var eyeIcon = document.getElementById('eye-icon');

            // Toggle the input type between password and text
            if (passwordField.type === 'password') {
                passwordField.type = 'text';
                eyeIcon.classList.remove('fa-eye');
                eyeIcon.classList.add('fa-eye-slash');
            } else {
                passwordField.type = 'password';
                eyeIcon.classList.remove('fa-eye-slash');
                eyeIcon.classList.add('fa-eye');
            }
        });
    </script>
@endsection
