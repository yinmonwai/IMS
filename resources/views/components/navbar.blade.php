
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
        padding-top:10px;
        padding-bottom:10px;
    }

    .sub-nav-1-item:hover>a, .sub-nav-2-item:hover>a{
        color: white;
        height:100px;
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


.dropbtn {
  background-color: #00AB46;

  color: white;
  font-weight:bold;
  padding: 8px;
  margin-left:20px;
  font-size: 15px;
  border: none;
  cursor: pointer;
}

.dropdown {
  position: relative;
  display: inline-block;
}

.dropdown-content {
  display: none;
  position: absolute;
  right: 0;
  background-color: #f9f9f9;
  min-width: 160px;
  box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
  z-index: 1;
}

.dropdown-content a {
  color: black;
  padding: 12px 16px;
  text-decoration: none;
  display: block;
}

.dropdown-content a:hover {background-color: #f1f1f1;}

.dropdown:hover .dropdown-content {
  display: block;
}

.dropdown:hover .dropbtn {
  background-color: #3e8e41;
}    
     
      

</style>

<!-- <nav class="bg-green shadow">

    <ul class="nav-items-container d-flex">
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

        <li class="ml-auto p-2">
            a
        </li>
 
        
        
    </ul>

            
</nav> -->


<!-- Navbar -->
<nav class="navbar bg-green shadow" style="height:50px;margin:0px;margin-bottom:10px;margin-top:10px;">
  <!-- Container wrapper -->
  <div class="container-fluid">

      <!-- Left links -->
      <ul class="nav-items-container d-flex" style="margin-bottom: 0px;">
        @php
         $profile=DB::table('profiles')->where('user_id',Auth::user()->id)
                                       ->where('status','2')->count();

         $profileDetail=DB::table('profiles')->where('user_id',Auth::user()->id)->first();
        @endphp
        <li class="nav-item {{ Request::is('home') ? 'active' : '' }}" >
            <a href="{{url('home')}}" style="padding:5px;margin-left: 10px;margin-right: 10px;" class="mx-1">
                <span class="eng">Home</span>
                <span class="mm">မူလစာမျက်နှာ</span>
            </a>
        </li>
        <li class="nav-item {{ Request::is('profile') ? 'active' : '' }}">
            <a href="{{url('profile')}}" style="padding:5px;margin-left: 10px;margin-right: 10px;">
                <span class="eng">Profile</span>
                <span class="mm">ကုမ္ပဏီ အချက်အလက်များ</span>
            </a>
        </li>
        <li class="nav-item {{$profile == 0 ? 'd-none':''}} {{ Request::is('applyForms') ? 'active' : '' }}">
            <a href="{{ url('applyForms') }}" style="padding:5px;margin-left: 10px;margin-right: 10px;">
                <span class="eng">Apply Forms</span>
                <span class="mm">လျှောက်လွှာများ</span>
            </a>
        </li>
   
        
    </ul>
      <!-- Left links -->
   

    <!-- Right elements -->
    <div class="d-flex align-items-center">
         <!-- Icon -->
        <span class="me-3" style="cursor:pointer" data-language-change="mm" id="myanmar">
            <img src="{{asset('images/myanmar.png')}}" width="35" height="35" >
        </span>
        
        <span class="me-3">/</span>

        <span class="me-3" style="cursor:pointer" data-language-change="eng" id="english">
            <img src="{{asset('images/uk.png')}}" width="35" height="35" >
        </span>

        
       
        <div class="dropdown">
        <button class="dropbtn">{{ Auth::user()->name }} &nbsp;  <img src="{{asset('images/arrow-down.png')}}" width="15" height="15" ></button>
        <div class="dropdown-content">
          <a style="text-decoration: none;" href="{{ route('logout') }}" class="text-reset ml-5"
                            onclick="event.preventDefault();
                                            document.getElementById('logout-form').submit();">
                                <span class="eng" style="color:black">Logout</span>
                                <span class="mm" style="color:black">ထွက်မည်</span>
                            </a>
       
        </div>
        </div>

    </div>
    <!-- Right elements -->
  </div>
  <!-- Container wrapper -->
</nav>
<!-- Navbar -->

