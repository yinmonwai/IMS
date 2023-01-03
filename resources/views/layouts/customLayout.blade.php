<!DOCTYPE html>
<html lang="en">
<head>
    {{-- JS File to handle language change --}}
    {{-- load eagerly --}}
    <script src="{{ asset('js/customJSFiles/util.js') }}"></script>
    <script src="{{ asset('js/customJSFiles/engMya.js') }} "></script>
    <script src="{{ asset('js/customJSFiles/admins/myanmarNumToWord.js') }}"></script>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Investment Monitoring System</title>

    {{-- For Ajax --}}
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- Pyidaungsu Font --}}
    {{-- <link rel="stylesheet" href="{{asset('css/customCssFiles/font.css')}}"> --}}

    {{-- Css file link for login and register screen design --}}
    <link rel="stylesheet" type="text/css" href="css/register.css">

    {{-- Bootstrap CDN --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p" crossorigin="anonymous"></script>

    {{-- Custom color CSS File Link --}}
    <link rel="stylesheet" href="{{asset("css/customCssFiles/colors.css")}}">

    {{-- JQUERY CDN --}}
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.11.4/css/jquery.dataTables.css">

    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.11.4/js/jquery.dataTables.js"></script>

    {{-- Font awesome CSS file link --}}
	<link rel="stylesheet" href="{{ asset('fontawesome/css/all.css') }}">
    <script src="{{ asset('js/customJSFiles/admins/myanmarNumToWord.js') }}"></script>

    <link href="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/11.5.0/sweetalert2.all.css" rel="stylesheet"/>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/11.5.0/sweetalert2.all.js"></script>
    <!-- <script src="https://cdn.jsdelivr.net/npm/sweetalert2@7.12.15/dist/sweetalert2.all.min.js"></script>
    <link rel='stylesheet' href='https://cdn.jsdelivr.net/npm/sweetalert2@7.12.15/dist/sweetalert2.min.css'></link>   -->

    <script type="text/javascript" src="{{ asset('wintouni/tlsDebug.js') }}"></script>
    <script type="text/javascript" src="{{ asset('wintouni/tlsMyanmarConverter.js') }}"></script>
    <script type="text/javascript" src="{{ asset('wintouni/tlsMyanmarConverterData.js') }}"></script>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.2.0/dist/select2-bootstrap-5-theme.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    {{-- other js for specific pages --}}
    @yield('script')

    @routes
</head>
<body>

    {{-- Company Logo and Name  --}}
    <x-company-name-logo />

    {{-- Navbar --}}
    @yield("navbar")

    {{-- Website body content --}}

    @yield('content')

    {{-- Javascript script tag --}}

    @yield('scripts')
    <script src="{{ asset('js/customJSFiles/engNumMya.js') }}"></script>

    @include('sweetalert::alert')
</body>
</html>
