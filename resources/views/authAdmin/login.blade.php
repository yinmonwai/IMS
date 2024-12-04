@extends('layouts.customLayout')

@section('content')
    <div class="container mt-5" style="margin-left:50px;">

        <div class="row justify-content-center" style="width:100%;">
            <div class="col-md-3">
                <div id="wrapper">
                    <div id="login" class="animate form">
                        {{-- <h1>Login</h1> --}}
                        <img src="{{ asset('images/dica-logo.jpg') }}" class="img-responsive logoImg1">
                        <form method="POST" action="{{ route('adminlogin') }}">
                            @csrf

                            @if (session('error'))
                                <p class="alert alert-danger">{{ session('error') }}</p>
                            @endif
                            <p>
                                <label for="username" class="uname"> Admin ID </label>
                                <input id="username" name="username" required="required"
                                    class="form-control @error('username') is-invalid @enderror" type="text"
                                    value="{{ old('username') }}" autocomplete="username" autofocus />
                            </p>

                            @error('username')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror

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

                            <Label style="margin-top: 20px;">
                                <span><input class="m-2" type="checkbox" name="remember">Remember me</span>
                            </Label><br>

                            <p class="login button">
                                <button type="submit" class="btn btn-primary text-light"
                                    style="text-decoration: none;">Login</button>
                            </p>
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
