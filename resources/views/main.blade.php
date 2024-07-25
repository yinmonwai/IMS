<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Investment Monitoring System</title>

    {{-- For Ajax --}}
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <script src="{{ mix('js/customJSFiles/engMya.js') }} "></script>
    <link rel="stylesheet" href="{{ asset('css/lang.css') }}">
    {{-- Pyidaungsu Font --}}
    {{-- <link rel="stylesheet" href="{{asset('css/customCssFiles/font.css') }}">
    --}}

    {{-- Bootstrap CDN --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous"></script>

    {{-- Custom color CSS File Link --}}
    <link rel="stylesheet" href="{{ asset('css/customCssFiles/colors.css') }}">

    {{-- JQUERY CDN --}}
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.3/dist/jquery.min.js"></script>

    {{-- <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.3/jquery.min.js" integrity="sha512-STof4xm1wgkfm7heWqFJVn58Hm3EtS31XFaagaa8VMReCXAkQnJZ+jEy8PCC/iT18dFy95WcExNHFTqLyp72eQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script> --}}

    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.2/css/dataTables.bootstrap5.min.css">
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.13.2/js/jquery.dataTables.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.13.2/js/dataTables.bootstrap5.min.js"></script>

    {{-- Font awesome CSS file link --}}
    <link rel="stylesheet" href="{{ asset('fontawesome/css/all.css') }}">
    <script src="{{ mix('js/customJSFiles/admins/myanmarNumToWord.js') }}"></script>

    {{-- <link href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.min.css" rel="stylesheet" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.min.js"></script> --}}
    <link href="https://cdn.jsdelivr.net/npm/sweetalert@1.1.3/dist/sweetalert.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/sweetalert@1.1.3/dist/sweetalert.min.js"></script>

    <script type="text/javascript" src="{{ asset('wintouni/tlsDebug.js') }}"></script>
    <script type="text/javascript" src="{{ asset('wintouni/tlsMyanmarConverter.js') }}"></script>
    <script type="text/javascript" src="{{ asset('wintouni/tlsMyanmarConverterData.js') }}"></script>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" />
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.2.0/dist/select2-bootstrap-5-theme.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <style>
        .card {
            box-shadow: 0 2px 4px 0 rgba(0, 0, 0, 0.2), 0 3px 10px 0 rgba(0, 0, 0, 0.19);
            background-image: url("{{ asset('images/dica-logo.jpg') }}");
        }

        .card:hover {
            box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19);
        }

        #buttonArea {
            padding-top: 100px;
            justify-content: center;
            align-items: center;
            margin: 10px;
            height: 70%;
        }

        /*
        .designButton {
            position: relative;
            background: #444;
            color: #fff;
            text-decoration: none;
            text-transform: uppercase;
            font-size: 1.3em;
            letter-spacing: 0.1em;
            padding: 10px 30px;
            transition: 0.5s;
        }

        .designButton:hover {
            letter-spacing: 0.2em;
            color: var(--clr);
            background: var(--clr);
            box-shadow: 0 0 35px var(--clr);
        }

        .designButton::before {
            content: '';
            position: absolute;
            inset: 2px;
            background: #27282c;
        }

        .designButton span {
            position: relative;
            z-index: 1;
        }

        .designButton i {
            position: absolute;
            inset: 0;
            display: block;
        }

        .designButton i::before {
            content: '';
            top: -4px;
            left: 90%;
            width: 12px;
            height: 10px;
            position: absolute;
            border: 2px solid var(--clr);
            background: #27282c;
            transform: translateX(-50%);
            transition: 0.5s;
        }

        .designButton:hover i::before {
            width: 20px;
            left: 10%;
        }

        .designButton i::after {
            content: '';
            bottom: -4px;
            left: 10%;
            width: 12px;
            height: 10px;
            position: absolute;
            border: 2px solid var(--clr);
            background: #27282c;
            transform: translateX(-50%);
            transition: 0.5s;
        }

        .designButton:hover i::after {
            width: 20px;
            left: 90%;
        } */
    </style>

</head>

<body>
    <div class="mb-2 px-3 d-flex align-items-center border-bottom">
        <img class="my-2 me-3" src="{{ asset('images/MIC-Logo.png') }}" height="35" alt="">
        <span style="font-size: 0.8rem;" class="text-green">Myanmar Investment Online (MyInO)</span>
        <x-lang class="ms-auto" />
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

    <!-- <div class="row justify-content-center my-5" id="buttonArea">
        <div class="col-md-4 text-center">
            <a href="" class="designButton" style="--clr:#6eff3e"><span>Before Permit</span><i></i></a>

            <a href="" class="designButton" style="--clr:#6eff3e"><span>After Permit</span><i></i></a>
        </div>
    </div> -->

    <div id="buttonArea" class="container mx-auto">
        <div class="row gap-5 justify-content-center">


            <div class="col-md-4">
                <a href="">
                    <div class="card" style="text-align: center;height:200px;border-radius:20px;"><span
                            style="margin: 0;position: absolute;top: 50%;left: 50%;transform: translate(-50%, -50%);font-size: 2rem; font-weight: bold;color:#00A652;">BEFORE
                            PERMIT</span></div>
                </a>
            </div>

            <div class="col-md-4">
                <a href="{{ route('home') }}">
                    <div class="card" style="text-align: center;height:200px;border-radius:20px;"><span
                            style="margin: 0;position: absolute;top: 50%;left: 50%;transform: translate(-50%, -50%);font-size: 2rem; font-weight: bold;color:#00A652">AFTER
                            PERMIT</span></div>
                </a>
            </div>


        </div>
    </div>




    {{-- JS File to handle language change --}}
    <script src="{{ mix('js/customJSFiles/engMya.js') }}"></script>

    <script src="{{ mix('js/customJSFiles/admins/myanmarNumToWord.js') }}"></script>

    @yield('scripts')
    <script src="{{ mix('js/customJSFiles/engNumMya.js') }}"></script>
</body>

</html>
