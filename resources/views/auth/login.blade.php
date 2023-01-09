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


                            @if (Session::has('alert'))
                                <div class="alert alert-success form-group">

                                    {{ Session::get('alert') }}

                                    @php
                                        
                                        Session::forget('alert');
                                        
                                    @endphp
                                </div>
                            @endif

                            <p>
                                <label for="email"
                                    class="col-md-4 col-form-label text-md-right">{{ __('E-Mail Address') }}</label>
                                <input id="email" type="email"
                                    class="form-control @error('email') is-invalid @enderror" name="email"
                                    value="{{ old('email') }}" required autocomplete="email" autofocus>

                                @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </p>
                            <!-- </div>
                            -->
                            <!-- <div class="form-group row mt-3"> -->
                            <P>
                                <label for="password"
                                    class="col-md-4 col-form-label text-md-right">{{ __('Password') }}</label>


                                <input id="password" type="password"
                                    class="form-control @error('password') is-invalid @enderror" name="password" required
                                    autocomplete="current-password">

                                @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </P>

                            <p>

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
@endsection
