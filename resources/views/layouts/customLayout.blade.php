<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-TDMSRJ00WL"></script>
    <script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());

    gtag('config', 'G-TDMSRJ00WL');
    </script>

    {{-- JS File to handle language change --}}
    {{-- load eagerly --}}
    <script src="{{ mix('js/customJSFiles/util.js') }}"></script>
    <link rel="stylesheet" href="{{ asset('css/lang.css') }}">
    <link rel="stylesheet" href="{{ asset('css/main.css') }}">
    <script src="{{ mix('js/customJSFiles/engMya.js') }} "></script>
    <script src="{{ mix('js/customJSFiles/admins/myanmarNumToWord.js') }}"></script>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Investment Monitoring System</title>

    {{-- For Ajax --}}
    <meta name="csrf-token" content="{{ csrf_token() }}">
    {{-- JQUERY CDN --}}
    {{-- <script src="{{ mix('js/jquery.min.js') }}"></script>
    <script src="{{ mix('js/dataTables.min.js') }}"></script>
    <script src="{{ asset('js/app.js') }}" defer></script> --}}

    {{-- Pyidaungsu Font --}}
    {{-- <link rel="stylesheet" href="{{asset('css/customCssFiles/font.css')}}"> --}}

    {{-- Css file link for login and register screen design --}}
    <link rel="stylesheet" type="text/css" href="{{ asset("css/register.css") }}">

    {{-- Bootstrap CDN --}}
    {{-- <link href="{{ mix('css/bootstrap.min.css') }}" rel="stylesheet">
    <script src="{{ mix('js/bootstrap.bundle.min.js') }}"></script> --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

    {{-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-GLhlTQ8iRABdZLl6O3oVMWSktQOp6b7In1Zl3/Jr59b6EGGoI1aFkw7cmDA6j6gD" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js" integrity="sha384-w76AqPfDkMBDXo30jS1Sgez6pr3x5MlQ1ZAGC+nuZB+EYdgRZgiwxhTBTkF7CXvN" crossorigin="anonymous"></script> --}}

    {{-- Custom color CSS File Link --}}
    <link rel="stylesheet" href="{{ asset('css/customCssFiles/colors.css') }}">

    {{-- JQUERY CDN --}}
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.3/dist/jquery.min.js"></script>
    <script src="{{ asset('js/main.js') }} "></script>

    <link rel="stylesheet" type="text/css" href="    https://cdn.datatables.net/fixedcolumns/4.2.1/css/fixedColumns.dataTables.min.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.2/css/dataTables.bootstrap5.min.css">
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.13.2/js/jquery.dataTables.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/fixedcolumns/4.2.1/js/dataTables.fixedColumns.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.13.2/js/dataTables.bootstrap5.min.js"></script>

    {{-- Font awesome CSS file link --}}
    <link rel="stylesheet" href="{{ asset('fontawesome/css/all.css') }}">
    <script src="{{ mix('js/customJSFiles/admins/myanmarNumToWord.js') }}"></script>

    {{-- <script src="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/11.5.0/sweetalert2.all.js"></script> --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.5.0/dist/sweetalert2.all.min.js"></script>
    <!-- <blade ___scripts_8___/>
    <link rel='stylesheet' href='https://cdn.jsdelivr.net/npm/sweetalert2@7.12.15/dist/sweetalert2.min.css'></link>   -->

    <script type="text/javascript" src="{{ asset('wintouni/tlsDebug.js') }}"></script>
    <script type="text/javascript" src="{{ asset('wintouni/tlsMyanmarConverter.js') }}"></script>
    <script type="text/javascript" src="{{ asset('wintouni/tlsMyanmarConverterData.js') }}"></script>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" />
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.2.0/dist/select2-bootstrap-5-theme.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    {{-- other js for specific pages --}}
    @yield('head')

    @routes
</head>

<body>
    {{-- Company Logo and Name  --}}
    <x-company-name-logo />

    {{-- Navbar --}}
    @yield('navbar')

    {{-- Website body content --}}

    @yield('content')

    {{-- Javascript script tag --}}

    @yield('scripts')
    <script src="{{ mix('js/customJSFiles/engNumMya.js') }}"></script>

    @include('sweetalert::alert')
</body>

</html>
