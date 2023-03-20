<style>
    nav {
        list-style: none;
        height: 50px;
        margin: 12px 0 30px 0;
        color: white;
    }

    .nav-items-container {
        display: flex;
        height: 100%;
        align-items: center;
        padding-left: 20px;
    }

    .nav-item {
        display: flex;
        height: 100%;
        align-items: center;
        position: relative;
    }

    .nav-item:hover {
        background: #0B7135;
        cursor: pointer;
    }

    .nav-item>a {
        color: white;
        text-decoration: none;
        padding: 6px 14px;
    }

    .sub-nav-1,
    .sub-nav-2 {
        z-index: 100;
        position: absolute;
        display: none;
        background: white;
        padding: 0;
        box-shadow: rgba(50, 50, 93, 0.25) 0px 6px 12px -2px, rgba(0, 0, 0, 0.3) 0px 3px 7px -3px;
    }

    .sub-nav-1 {
        top: 100%;
        left: 0;
        width: 100%;
    }

    .nav-item:hover>.sub-nav-1 {
        display: block;
    }

    .sub-nav-1-item,
    .sub-nav-2-item {
        padding: 10px 15px;
        position: relative;
    }

    .sub-nav-1-item a,
    .sub-nav-2-item a {
        text-decoration: none;
        color: #00ab46;
        font-size: 1.13em;
    }

    .sub-nav-1-item:hover,
    .sub-nav-2-item:hover {
        background: #0B7135;
        color: white;
        padding-top: 10px;
        padding-bottom: 10px;
    }

    .sub-nav-1-item:hover>a,
    .sub-nav-2-item:hover>a {
        color: white;
        height: 100px;
    }

    .sub-nav-2 {
        width: 482px;
        right: -482px;
        top: 0;
    }

    .sub-nav-1-item:hover>.sub-nav-2 {
        display: block;
    }

    .nav-item.active,
    .btn:hover {
        background: #0B7135;
        color: white;
    }

    .dropbtn {
        background-color: #00AB46;
        color: white;
        padding: 7px;
        font-size: 16px;
        border: none;
        cursor: pointer;
    }

    .dropbtn:hover,
    .dropbtn:focus {
        background-color: #0B7135;
    }

    .dropdown {
        position: relative;
        display: inline-block;
    }

    .dropdown-content {
        display: none;
        position: absolute;
        background-color: #f1f1f1;
        min-width: max-content;
        overflow: auto;
        box-shadow: 0px 8px 16px 0px rgba(0, 0, 0, 0.2);
        right: 0;
        z-index: 1;
    }

    .dropdown-content a {
        color: black;
        padding: 12px 16px;
        text-decoration: none;
        display: block;
    }

    .dropdown a:hover {
        background-color: #ddd;
    }

    .show {
        display: block;
    }
</style>

{{-- <nav class="bg-green shadow">

    <ul class="nav-items-container d-flex"> --}}
@php
    $profile = DB::table('profiles')
        ->where('user_id', Auth::user()->id)
        ->where('status', '2')
        ->count();

    $profileDetail = DB::table('profiles')
        ->where('user_id', Auth::user()->id)
        ->first();
@endphp
{{-- <li class="nav-item {{ Request::is('home') ? 'active' : '' }}" >
            <a href="{{url('home')}}">
                <span class="en">Home</span>
                <span class="mm">မူလစာမျက်နှာ</span>
            </a>
        </li>
        <li class="nav-item {{ Request::is('profile') ? 'active' : '' }}">
            <a href="{{url('profile')}}">
                <span class="en">Profile</span>
                <span class="mm">ကုမ္ပဏီ အချက်အလက်များ</span>
            </a>
        </li>
        <li class="nav-item {{$profile == 0 ? 'd-none':''}} {{ Request::is('applyForms') ? 'active' : '' }}">
            <a href="{{ url('applyForms') }}">
                <span class="en">Apply Forms</span>
                <span class="mm">လျှောက်လွှာများ</span>
            </a>
        </li>

        <li class="ml-auto p-2">
            a
        </li>



    </ul>


</nav> --}}

<nav class="navbar p-0 px-2 bg-green shadow">
    <ul class="nav gap-1">
        @php
            $profile = DB::table('profiles')
                ->where('user_id', Auth::user()->id)
                ->where('status', '2')
                ->count();

            $profileDetail = DB::table('profiles')
                ->where('user_id', Auth::user()->id)
                ->first();
        @endphp
        <li class="nav-item {{ Request::is('home') ? 'active' : '' }}">
            <a href="{{ url('home') }}" class="mx-1">
                <span class="en">Home</span>
                <span class="mm">မူလစာမျက်နှာ</span>
            </a>
        </li>
        <li class="nav-item {{ Request::is('profile') ? 'active' : '' }}">
            <a href="{{ url('profile') }}">
                <span class="en">Profile</span>
                <span class="mm">ကုမ္ပဏီ အချက်အလက်များ</span>
            </a>
        </li>
        <li class="nav-item {{ $profile == 0 ? 'd-none' : '' }} {{ Request::is('applyForms') ? 'active' : '' }}">
            <a href="{{ url('applyForms') }}">
                <span class="en">Apply Forms</span>
                <span class="mm">လျှောက်လွှာများ</span>
            </a>
        </li>

    </ul>
    <div class="d-flex gap-2 align-items-center">
        <x-lang />
        <div class="dropdown">
            <button onclick="myFunction()" class="dropbtn" style="font-weight: bold;">{{ Auth::user()->name }}&nbsp;<img
                    src="{{ asset('images/arrow-204-48.png') }}" style="pointer-events: none;" width="15" height="15"></button>
            <div id="myDropdown" class="dropdown-content">
                <a href="{{ route('user.index') }}">
                    <div class="en">Update User Info</div>
                    <div class="mm">အသုံးပြုသူအချက်အလက်ပြင်ဆင်မည်</div>
                </a>
                <a style="text-decoration: none;" href="{{ route('logout') }}" class="text-reset ml-5"
                    onclick="event.preventDefault();
                                                document.getElementById('logout-form').submit();">
                    <span class="en" style="color:black">Logout</span>
                    <span class="mm" style="color:black">ထွက်မည်</span>
                </a>

            </div>
        </div>
    </div>
</nav>

<script>
    /* When the user clicks on the button,
toggle between hiding and showing the dropdown content */
    function myFunction() {
        document.getElementById("myDropdown").classList.toggle("show");
    }

    // Close the dropdown if the user clicks outside of it
    window.onclick = function(event) {
        if (!event.target.matches('.dropbtn')) {
            var dropdowns = document.getElementsByClassName("dropdown-content");
            var i;
            for (i = 0; i < dropdowns.length; i++) {
                var openDropdown = dropdowns[i];
                if (openDropdown.classList.contains('show')) {
                    openDropdown.classList.remove('show');
                }
            }
        }
    }
</script>
<style>
    .navbar {
        position: sticky;
        top: 0;
        z-index: 10;
    }

    input::-webkit-outer-spin-button,
    input::-webkit-inner-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }

    input[type=number] {
        -moz-appearance: textfield;
        /* Firefox */
    }
</style>
