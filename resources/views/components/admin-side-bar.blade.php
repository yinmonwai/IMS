@php
    $routeID = '';

    if (Request::route()->getName() === 'showApplication') {
        $routeID = Request::route()->id;
    }

@endphp
<style>
    .nav a.active {
        color: white;
    }
</style>
<header id="header" class="header body-pd">
    <div class="header_toggle">
        <i id="header-toggle" class="bx bx-menu"></i>
    </div>
    {{-- <div class="d-flex">
        <span style="">{{Auth::user()->UserName}}</span>
        <a class="ms-3 text-dark" href="{{ route('admin.logout') }}">Logout</a>
    </div> --}}


    <div class="d-flex">
        <div class="dropdown">
            <button id="dropdownMenuButton1" style="border:none; background:transparent; margin-right:100px; width:100px;"
                class="dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                Welcome : {{ Auth::user()->UserName }}
            </button>
            <ul style="width: 100px;" class="dropdown-menu" aria-labelledby="dropdownMenuButton1">
                <li><a class="dropdown-item" href="{{ route('changePassword') }}">Change Password</a></li>
                <li><a class="dropdown-item" href="{{ route('admin.logout') }}"> Logout</a>
                </li>

        </div>

    </div>

</header>
<div id="nav-bar" class="l-navbar show">
    <nav class="nav">
        <div>
            <a href="#" class="nav_logo">
                <i class="bx bx-layer nav_logo-icon "></i>
                <span class="nav_logo-name">IMS</span>
            </a>

            <div class="nav_list">


                @if (Auth::user()->rank_id == 1)
                    <a href="{{ route('dashboard') }}" class="nav_link">
                        <i class="bx bx-grid-alt nav_icon"></i>
                        <span class="nav_name">Dashboard</span>
                    </a>
                    <a href="{{ route('adminManagement') }}" class="nav_link">
                        <i class='bx bxs-user-rectangle'></i>
                        <span class="nav_name">Admin Management</span>
                    </a>
                    <a href="{{ route('rankCaseOfficerRelation') }}" class="nav_link">
                        <i class='bx bxs-user-rectangle'></i>
                        <span class="nav_name">Rank Management</span>
                    </a>
                    <a href="{{ route('formManagement') }}" class="nav_link">
                        <i class='bx bxs-user-rectangle'></i>
                        <span class="nav_name">Form Management</span>
                    </a>
                    <a href="{{ route('adminSection') }}" class="nav_link">
                        <i class='bx bxs-user-rectangle'></i>
                        <span class="nav_name">Admin Section</span>
                    </a>
                @elseif (Auth::user()->rank_id == 9)
                    <a href="{{ route('checkLabourCase') }}" class="nav_link">
                        <i class='bx bxs-inbox nav_icon'></i>
                        <span class="nav_name">Check Labour Case</span>
                    </a>
                @else
                    <a href="{{ route('dashboard') }}" class="nav_link">
                        <i class="bx bx-grid-alt nav_icon"></i>
                        <span class="nav_name">Dashboard</span>
                    </a>

                    @if (Auth::user()->rank->IsCaseAssignmentOfficer == 1)
                        <a href="{{ route('showApplication', 0) }}"
                            class="nav_link @if ($routeID === '0') active @endif">
                            <i class='bx bxs-box nav_icon'></i>
                            <span class="nav_name">New Cases</span>
                        </a>
                    @endif

                    @if (Auth::user()->rank_id < 5)
                        <a href="{{ route('showApplication', 2) }}"
                            class="nav_link @if ($routeID === '2') active @endif">
                            <i class='bx bxs-inbox nav_icon'></i>
                            <span class="nav_name">Assign</span>
                        </a>
                    @endif


                    <a href="{{ route('showApplication', 1) }}"
                        class="nav_link @if ($routeID === '1') active @endif">
                        <i class='bx bxs-inbox nav_icon'></i>
                        <span class="nav_name">Inbox</span>
                    </a>
                    <a href="{{ route('showApplication', 3) }}"
                        class="nav_link @if ($routeID === '3') active @endif">
                        <i class='bx bxs-archive-out nav_icon'></i>
                        <span class="nav_name">Outbox</span>
                    </a>
                    <a href="{{ route('showApplication', 4) }}"
                        class="nav_link @if ($routeID === '4') active @endif">
                        <i class='bx bxs-time'></i>
                        <span class="nav_name">In Process</span>
                    </a>
                    {{-- <a href="{{ route('showApplication',8) }}" class="nav_link @if ($routeID === '8') active @endif">
                        <i class='bx bx-dollar-circle'></i>
                        <span class="nav_name">Payment</span>
                    </a> --}}
                    {{-- <a href="{{ route('showApplication',4) }}" class="nav_link">
                        <i class='bx bxs-time'></i>
                        <span class="nav_name">Turn Down</span>
                    </a> --}}
                    <a href="{{ route('showApplication', 6) }}"
                        class="nav_link @if ($routeID === '6') active @endif">
                        <i class='bx bxs-check-square'></i>
                        <span class="nav_name">Approved</span>
                    </a>
                    <a href="{{ route('showApplication', 5) }}"
                        class="nav_link @if ($routeID === '5') active @endif">
                        <i class='bx bxs-message-square-x'></i>
                        <span class="nav_name">Rejected</span>
                    </a>

                    <a href="{{ route('showApplication', 7) }}"
                        class="nav_link @if ($routeID === '7') active @endif">
                        <i class='bx bxs-chevron-left-square'></i>
                        <span class="nav_name">Send Back</span>
                    </a>

                    <!-- Admin Profile  -->
                    <a href="{{ route('profiles.index') }}"
                        class="nav_link @if (Route::is('profiles.index')) active @endif">
                        <i class='bx bxs-inbox nav_icon'></i>
                        <span class="nav_name">Profile</span>
                    </a>
                    <a href="{{ route('showApplication', 9) }}"
                        class="nav_link @if ($routeID === '9') active @endif">
                        <i class='bx bxs-inbox nav_icon'></i>
                        <span class="nav_name">Report</span>
                    </a>
                    <a href="{{ route('myinoAPI') }}" class="nav_link">
                        <i class='bx bxs-inbox nav_icon'></i>
                        <span class="nav_name">Get Phase-I Data</span>
                    </a>
                @endif



            </div>
        </div>
    </nav>
</div>
