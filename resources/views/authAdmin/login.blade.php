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

                            <p>
                                <label for="password" class="youpasswd"> Password </label>
                                <input id="password" name="password" required="required"
                                    class="form-control @error('password') is-invalid @enderror" type="password" />
                            </p>

                            @error('password')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                            {{-- <p class="keeplogin">
                    <input type="checkbox" name="loginkeeping" id="loginkeeping" value="loginkeeping" />
                    <label for="loginkeeping">Keep me logged in</label>
                </p> --}}
                            <Label>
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
@endsection
