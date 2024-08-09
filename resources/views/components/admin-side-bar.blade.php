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
            <a href="{{ route('downloadSql') }}" class="btn btn-success">Download Database</a>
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
                    <a href="{{ route('userManagement') }}" class="nav_link">
                        <i class='bx bxs-user-rectangle'></i>
                        <span class="nav_name">User Management</span>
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
                    <a href="{{ route('formRankManagement') }}" class="nav_link">
                        <i class='bx bxs-user-rectangle'></i>
                        <span class="nav_name">Form Rank Management</span>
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
                    <a href="{{ route('showApplication', 8) }}" class="nav_link">
                        <svg xmlns="http://www.w3.org/2000/svg" width="19" height="19" fill="currentColor" class="bi bi-clock-history" viewBox="0 0 16 16">
                            <path d="M8.515 1.019A7 7 0 0 0 8 1V0a8 8 0 0 1 .589.022zm2.004.45a7 7 0 0 0-.985-.299l.219-.976q.576.129 1.126.342zm1.37.71a7 7 0 0 0-.439-.27l.493-.87a8 8 0 0 1 .979.654l-.615.789a7 7 0 0 0-.418-.302zm1.834 1.79a7 7 0 0 0-.653-.796l.724-.69q.406.429.747.91zm.744 1.352a7 7 0 0 0-.214-.468l.893-.45a8 8 0 0 1 .45 1.088l-.95.313a7 7 0 0 0-.179-.483m.53 2.507a7 7 0 0 0-.1-1.025l.985-.17q.1.58.116 1.17zm-.131 1.538q.05-.254.081-.51l.993.123a8 8 0 0 1-.23 1.155l-.964-.267q.069-.247.12-.501m-.952 2.379q.276-.436.486-.908l.914.405q-.24.54-.555 1.038zm-.964 1.205q.183-.183.35-.378l.758.653a8 8 0 0 1-.401.432z"/>
                            <path d="M8 1a7 7 0 1 0 4.95 11.95l.707.707A8.001 8.001 0 1 1 8 0z"/>
                            <path d="M7.5 3a.5.5 0 0 1 .5.5v5.21l3.248 1.856a.5.5 0 0 1-.496.868l-3.5-2A.5.5 0 0 1 7 9V3.5a.5.5 0 0 1 .5-.5"/>
                        </svg>
                        <span class="case_style">
                            Filing History
                            <span class="badge bg-danger" id="all_case_count"></span>
                        </span>
                    </a>

                    @if (Auth::user()->rank->IsCaseAssignmentOfficer == 1)
                        <a href="{{ route('showApplication', 0) }}"
                            class="nav_link @if ($routeID === '0') active @endif">
                            <i class='bx bxs-box nav_icon'></i>
                            <span class="case_style">New Cases<span class="badge bg-danger" id="new_case_count"></span></span>
                        </a>
                    @endif

                    @if (Auth::user()->rank_id < 5)
                        <a href="{{ route('showApplication', 2) }}"
                            class="nav_link @if ($routeID === '2') active @endif">
                            <i class='bx bxs-inbox nav_icon'></i>
                            <span class="case_style">Assign <span class="badge bg-danger" id="assign_count"></span></span>
                        </a>
                    @endif

                    <a href="{{ route('showApplication', 10) }}"
                        class="nav_link @if ($routeID === '10') active @endif">
                        <i class='fas fa-user nav_icon' style='font-size: 1.2em;'></i>
                        <span class="case_style">Users<span class="badge bg-danger" id="users_count"></span></span>
                    </a>
                    <a href="{{ route('showApplication', 1) }}"
                        class="nav_link @if ($routeID === '1') active @endif">
                        <i class='bx bxs-inbox nav_icon'></i>
                        <span class="case_style">Inbox <span class="badge bg-danger" id="inbox_count"></span></span>
                    </a>
                    <a href="{{ route('showApplication', 3) }}"
                        class="nav_link @if ($routeID === '3') active @endif">
                        <i class='bx bxs-archive-out nav_icon'></i>
                        <span class="case_style">Outbox <span class="badge bg-danger" id="outbox_count"></span></span>
                    </a>
                    <a href="{{ route('showApplication', 4) }}"
                        class="nav_link @if ($routeID === '4') active @endif">
                        <i class='bx bxs-time'></i>
                        <span class="case_style">In Process <span class="badge bg-danger" id="in_process_count"></span></span>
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
                        <span class="case_style">Approved <span class="badge bg-danger" id="approve_count"></span></span>
                    </a>
                    <a href="{{ route('showApplication', 5) }}"
                        class="nav_link @if ($routeID === '5') active @endif">
                        <i class='bx bxs-message-square-x'></i>
                        <span class="case_style">Rejected <span class="badge bg-danger" id="reject_count"></span></span>
                    </a>

                    <a href="{{ route('showApplication', 7) }}"
                        class="nav_link @if ($routeID === '7') active @endif">
                        <i class='bx bxs-chevron-left-square'></i>
                        <span class="case_style">Send Back <span class="badge bg-danger" id="sendback_count"></span></span>
                    </a>

                    <!-- Admin Profile  -->
                    <a href="{{ route('profiles.index') }}"
                        class="nav_link @if (Route::is('profiles.*')) active @endif">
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
<style>
    .case_style{
        display: flex;
        justify-content: space-between; /* Distribute space evenly between content and badge */
        align-items: center; /* Align items vertically */
        width: 150px; /* Adjust the desired fixed width */
    }
</style>
<script>
    $(document).ready(function(){
        $.ajax({
            type: "GET",
            url: route('notificationCount'),
            dataType: "json",
            success: function(response){
                console.log('New Cases Count',response);
                console.log(response.all_users);
                $('#all_case_count').append(response.all_cases);
                $('#new_case_count').append(response.newcase);
                $('#assign_count').append(response.assign);
                $('#inbox_count').append(response.inbox);
                $('#outbox_count').append(response.outbox);
                $('#in_process_count').append(response.inprocess);
                $('#approve_count').append(response.approve);
                $('#reject_count').append(response.reject);
                $('#sendback_count').append(response.sendback);
                $('#sendback_count').append(response.sendback);
                $('#users_count').append(response.all_users);
        }});
    });
</script>
