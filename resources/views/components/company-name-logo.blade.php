@php
  $uri = Route::getCurrentRoute()->uri;
  $isLoginRegisterPage = $uri === "login" || $uri === "admin" || $uri === "register" || $uri === "password/reset";

@endphp

<style>
    .bold{
        font-weight: 900;
        color: red;
    }

    .nav_bg{
        background-position: center;
        background-repeat: no-repeat;
        background-size: cover;
        background-image: url("images/edit-one.jpg");
       
    }
</style>

<div class=" px-3 d-flex align-items-center border-bottom">
    <img class="my-2 me-3" src="{{asset('images/MIC-Logo.png')}}" height="35" alt="">
    <span style="font-size: 0.8rem;" class="text-green">Myanmar Investment Online (MyInO)</span>
</div>

{{-- Logo, Company Name and Eng/Mya Button --}}
<!-- <div class="py-4 d-flex justify-content-center bd-highlight nav_bg" style=" height:120px">
        <a target="_blank" href="https://www.dica.gov.mm/"><img src="{{asset('images/dica-logo.jpg')}}" class="img-responsive" height="90"></a>
        <div style="width:800px;">
            <h6 class="text-dark fw-normal text-center" id="headText"><span class="eng">The Republic of The Union of Myanmar</span><span class="mm">ပြည်ထောင်စုသမ္မတမြန်မာနိုင်ငံတော်</span></h6>
            <h6 class="text-dark fw-normal text-center"><span  class="eng">Ministry of Investment and Foreign Economic Relations</span><span class="mm">ရင်းနှီးမြှုပ်နှံမှုနှင့်နိုင်ငံခြားစီးပွားဆက်သွယ်ရေး၀န်ကြီးဌာန</span></h6>
            <h5 class="text-secondary text-center"><span class="eng">Directorate of Investment and Company Administration</span><span class="mm">ရင်းနှီးမြှုပ်နှံမှုနှင့်ကုမ္ပဏီများညွှန်ကြားမှုဦးစီးဌာန</span></h5>
        </div>
        <a target="_blank" href="http://www.mifer.gov.mm/"><img src="{{asset('images/mifer_logo.jpg')}}" height="90" alt=""></a>
</div> -->
        <!-- <a class="logo" href="#">
            <img src="images/edit-one.jpg" height="120" alt="">
        </a> -->

        <header>
            <div class="container-fluid">
                <!-- Logo -->
                
                <!--<div class="col-md-2 hidden-sm hidden-xs">
                    <span class="pull-right" style="padding-top:5px;">
                        <a class="logo" href="https://www.dica.gov.mm/en/information-myanmar-investment-commission-mic">
                            <img src="~/images/mic_logo.png" height="90" alt="" />
                        </a>
                    </span>
                </div>-->
                <img src="images/edit-one.jpg" width="100%" height="135px;" alt="">
            </div><!-- /.container -->
        </header>

    
    @if(!$isLoginRegisterPage)
    <div class="px-3 d-flex justify-content-end">
        <!-- <span style="cursor: pointer" data-language-change="mm" id="myanmar">မြန်မာ</span>
        <span>/</span>
        <span style="cursor: pointer" data-language-change="eng" id="english">Eng</span> -->

        <span style="cursor: pointer">
            &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; 
            <a style="text-decoration: none;" href="{{ route('logout') }}" class="text-reset ml-5"></a>

        <span style="cursor: pointer" data-language-change="eng">
        <!-- <a style="text-decoration: none;" href="{{ route('logout') }}" class="text-reset ml-5"
                            onclick="event.preventDefault();
                                            document.getElementById('logout-form').submit();">
                                <span class="eng">Logout</span>
                                <span class="mm">ထွက်မည်</span>
                            </a> -->

        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
            @csrf
        </form>
        </span>
    </div>

   
@endif


