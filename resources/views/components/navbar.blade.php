
<style>
    nav{
        list-style: none;
        height: 40px;
        margin: 12px 0 30px 0;
        color: white;
    }


    .nav-items-container{
        display: flex;
        height: 100%;
        align-items: center;
        padding-left: 20px;
    }

    .nav-item{
        display: flex;
        height: 100%;
        align-items: center;
        padding: 0 23px;
        position: relative;
    }

    .nav-item:hover{
        background: #0B7135;
        cursor: pointer;
    }

    .nav-item>a{
        color: white;
        text-decoration: none;
    }

    .sub-nav-1, .sub-nav-2{
        z-index: 100;
        position: absolute;
        display: none;
        background: white;
        padding: 0;
        box-shadow: rgba(50, 50, 93, 0.25) 0px 6px 12px -2px, rgba(0, 0, 0, 0.3) 0px 3px 7px -3px;
    }

    .sub-nav-1{
        top: 100%;
        left: 0;
        width: 100%;
    }

    .nav-item:hover>.sub-nav-1{
        display: block;
    }

    .sub-nav-1-item, .sub-nav-2-item{
        padding: 10px 15px;
        position: relative;
    }

    .sub-nav-1-item a, .sub-nav-2-item a{
        text-decoration: none;
        color: #00ab46;
        font-size: 1.13em;

    }


    .sub-nav-1-item:hover, .sub-nav-2-item:hover {
        background: #0B7135;
        color: white;
    }

    .sub-nav-1-item:hover>a, .sub-nav-2-item:hover>a{
        color: white;
    }

    .sub-nav-2{
        width: 482px;
        right: -482px;
        top:0;
    }

    .sub-nav-1-item:hover>.sub-nav-2{
        display: block;
    }

    .active, .btn:hover {
        background: #0B7135;
        color: white;
        }
</style>

<nav class="bg-green shadow">

    <ul class="nav-items-container">
        @php
         $profile=DB::table('profiles')->where('user_id',Auth::user()->id)
                                       ->where('status','2')->count();

         $profileDetail=DB::table('profiles')->where('user_id',Auth::user()->id)->first();
        @endphp
        <li class="nav-item {{ Request::is('home') ? 'active' : '' }}" >
            <a href="{{url('home')}}">
                <span class="eng">Home</span>
                <span class="mm">မူလစာမျက်နှာ</span>
            </a>
        </li>
        <li class="nav-item {{ Request::is('profile') ? 'active' : '' }}">
            <a href="{{url('profile')}}">
                <span class="eng">Profile</span>
                <span class="mm">ကုမ္ပဏီ အချက်အလက်များ</span>
            </a>
        </li>
        <li class="nav-item {{$profile == 0 ? 'd-none':''}} {{ Request::is('applyForms') ? 'active' : '' }}">
            <a href="{{ url('applyForms') }}">
                <span class="eng">Apply Forms</span>
                <span class="mm">လျှောက်လွှာများ</span>
            </a>
        </li>
    </ul>
</nav>
