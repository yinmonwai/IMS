<!DOCTYPE html>
<html lang="en">

<head>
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
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous"></script>

    {{-- Custom color CSS File Link --}}
    <link rel="stylesheet" href="{{ asset('css/customCssFiles/colors.css') }}">

    {{-- JQUERY CDN --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.3/jquery.min.js" integrity="sha512-STof4xm1wgkfm7heWqFJVn58Hm3EtS31XFaagaa8VMReCXAkQnJZ+jEy8PCC/iT18dFy95WcExNHFTqLyp72eQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.2/css/dataTables.bootstrap5.min.css">
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.13.2/js/jquery.dataTables.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.13.2/js/dataTables.bootstrap5.min.js"></script>

    {{-- Font awesome CSS file link --}}
    <link rel="stylesheet" href="{{ asset('fontawesome/css/all.css') }}">
    <script src="{{ asset('js/customJSFiles/admins/myanmarNumToWord.js') }}"></script>

    <link href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.min.css" rel="stylesheet" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.min.js"></script>

    <script type="text/javascript" src="{{ asset('wintouni/tlsDebug.js') }}"></script>
    <script type="text/javascript" src="{{ asset('wintouni/tlsMyanmarConverter.js') }}"></script>
    <script type="text/javascript" src="{{ asset('wintouni/tlsMyanmarConverterData.js') }}"></script>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" />
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.2.0/dist/select2-bootstrap-5-theme.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

</head>

<body>
    <div class="mb-2 px-3 d-flex align-items-center border-bottom">
        <img class="my-2 me-3" src="{{ asset('images/MIC-Logo.png') }}" height="35" alt="">
        <span style="font-size: 0.8rem;" class="text-green">Myanmar Investment Online (MyInO)</span>
    </div>
    {{-- Logo, Company Name and Eng/Mya Button --}}
    <div class="py-3 d-flex justify-content-center bd-highlight">
        <a target="_blank" href="https://www.dica.gov.mm/"><img src="{{ asset('images/dica-logo.jpg') }}"
                class="img-responsive" height="90" width="90"></a>
        <div style="width:800px;">
            <h6 class="text-dark fw-normal text-center" id="headText"><span class="en">The Republic of The Union of
                    Myanmar</span><span class="mm">ပြည်ထောင်စုသမ္မတမြန်မာနိုင်ငံတော်</span></h6>
            <h6 class="text-dark fw-normal text-center"><span class="en">Ministry of Investment and Foreign Economic
                    Relations</span><span
                    class="mm">ရင်းနှီးမြှုပ်နှံမှုနှင့်နိုင်ငံခြားစီးပွားဆက်သွယ်ရေး၀န်ကြီးဌာန</span></h6>
            <h5 class="text-secondary text-center"><span class="en">Directorate of Investment and Company
                    Administration</span><span
                    class="mm">ရင်းနှီးမြှုပ်နှံမှုနှင့်ကုမ္ပဏီများညွှန်ကြားမှုဦးစီးဌာန</span></h5>
        </div>
        <a target="_blank" href="http://www.mifer.gov.mm/"><img src="{{ asset('images/mifer_logo.jpg') }}"
                height="90" alt=""></a>
    </div>

    <div class="row justify-content-center my-5">
        <div class="col-md-4 text-center">
            <a href="#" class="btn btn-sm btn-primary"><i class="fa fa-arrow-left"></i> IMS Phase 1</a>
            <a href="{{ route('home') }}" class="btn btn-sm btn-primary">IMS Phase 2 <i
                    class="fa fa-arrow-right"></i></a>
        </div>
    </div>


    {{-- JS File to handle language change --}}
    <script src="{{ asset('js/customJSFiles/engMya.js') }}"></script>

    <script src="{{ asset('js/customJSFiles/admins/myanmarNumToWord.js') }}"></script>

    @yield('scripts')
    <script src="{{ asset('js/customJSFiles/engNumMya.js') }}"></script>
</body>

</html>
