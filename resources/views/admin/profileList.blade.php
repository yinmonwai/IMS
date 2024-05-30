@extends('layouts.adminLayout')


@section('content')
    <link href="{{ asset('backend/css/style.css') }}" rel="stylesheet">
    {{-- Tab Menu Route --}}
    <h1 class="mb-4">Company Profile</h1>

    <ul class="nav nav-pills mb-2">
        @if (auth()->user()->rank->id==4 || auth()->user()->rank->id==5)
            <li class="nav-item">
                <a class="nav-link @if ( $status === 'applied' ) active @endif" href="{{ route('profiles.index', ['status' => 'applied']) }}">Applied <span class="badge badge-danger">{{$status_counts['applied'] . '/' . $status_counts['applied']}}</span></a>
            </li>
        @endif
        @if (auth()->user()->rank->id!=6 && auth()->user()->rank->id!=7 && auth()->user()->rank->id!=8)
            <li class="nav-item">
                <a class="nav-link @if ( $status == 'assign' ) active @endif" href="{{ route('profiles.index', ['status' => 'assign']) }}">Assign <span class="badge badge-danger">{{(($a_f == null || $a_f == 2) ? $status_counts['assigned'] : $status_counts['assign_to']) . '/' . $status_counts['total_assigned']}}</span></a>
            </li>
        @endif
        <li class="nav-item">
            <a class="nav-link  @if ( $status === 'submitted' ) active @endif" href="{{ route('profiles.index', ['status' => 'submitted']) }}">Submitted <span class="badge badge-success">{{$status_counts['submitted'] . '/' . $status_counts['submitted']}}</span></a>
        </li>
        <li class="nav-item">
            <a class="nav-link  @if ( $status === 'savedraft' ) active @endif" href="{{ route('profiles.index', ['status' => 'savedraft']) }}">Save Draft <span class="badge badge-danger">{{$status_counts['savedraft'] . '/' . $status_counts['savedraft']}}</span></a>
        </li>
        <li class="nav-item">
            <a class="nav-link  @if ( $status === 'inprocess' ) active @endif" href="{{ route('profiles.index', ['status' => 'inprocess']) }}">In process <span class="badge badge-success">{{$status_counts['inprocess'] . '/' . $status_counts['inprocess']}}</span></a>
        </li>
        <li class="nav-item">
            <a class="nav-link  @if ( $status === 'sendback' ) active @endif" href="{{ route('profiles.index', ['status' => 'sendback']) }}">Sendback <span class="badge badge-success">{{$status_counts['sendback'] . '/' . $status_counts['sendback']}}</span></a>
        </li>
        @if (auth()->user()->rank->id!=6 && auth()->user()->rank->id!=7 && auth()->user()->rank->id!=8)
            <li class="nav-item">
                <a class="nav-link  @if ( $status === 'resubmit' ) active @endif" href="{{ route('profiles.index', ['status' => 'resubmit']) }}">Resubmit <span class="badge badge-danger">{{$status_counts['resubmit'] . '/' . $status_counts['resubmit_total']}}</span></a>
            </li>
        @endif
        <li class="nav-item">
            <a class="nav-link  @if ( $status === 'turndown' ) active @endif" href="{{ route('profiles.index', ['status' => 'turndown']) }}">Turn Down <span class="badge badge-danger">{{$status_counts['turndown'] . '/' . $status_counts['turndown_total']}}</span></a>
        </li>
        <li class="nav-item">
            <a class="nav-link  @if ( $status === 'approved' ) active @endif" href="{{ route('profiles.index', ['status' => 'approved']) }}">Approved <span class="badge badge-success">{{$status_counts['approved'] . '/' . $status_counts['approved']}}</span></a>
        </li>
        <li class="nav-item">
            <a class="nav-link  @if ( $status === 'rejected' ) active @endif" href="{{ route('profiles.index', ['status' => 'rejected']) }}">Rejected <span class="badge badge-success">{{$status_counts['reject'] . '/' . $status_counts['reject']}}</span></a>
        </li>
        <li class="nav-item">
            <a class="nav-link  @if ( $status === 'all' ) active @endif" href="{{ route('profiles.index', ['status' => 'all']) }}">All <span class="badge badge-success">{{$status_counts['all'] . '/' . $status_counts['all']}}</span></a>
        </li>
    </ul>

    <div>
        @if ($status === 'assign' && (admin()->rank->id ==  4 || admin()->rank->id == 5))
            <div class="mb-2 col-md-6">
                <form method="GET" action="{{ route('assignfilter') }}" class="d-flex">
                    @csrf
                    <input type="hidden" name="status" value="{{ $status }}">
                    <input type="text" class="form-control mx-2" id="company" name="company" value="{{$com_name}}" placeholder="Company Name"/>
                    <select name="assign_filter" id="assign_filter" class="form-select mx-2">
                        <option value="2" @if ($a_f == 2) selected @endif>Assigned By</option>
                        <option value="1"@if ($a_f == 1) selected @endif>Assigned To</option>
                    </select>
                    <button type="submit" id="assignfilter_submit" class="btn btn-primary mx-2">Filter</button>
                </form>
            </div>
        @endif
        @if ($status === 'all')
            <div class="mb-2 col-md-12">
                <form method="GET" action="{{ route('statusfilter') }}" class="d-flex">
                    @csrf
                    <input type="hidden" name="status" value="{{ $status }}">
                    <div class="mx-3">
                        <label for="">Status List</label>
                        <select name="profile_status" id="profile_status" class="form-select">
                           <option value="all" @if($fil_status == "all") selected @endif selected>All</option>
                           <option value="sendback" @if($fil_status == "sendback") selected @endif>Send Back</option>
                           <option value="applied" @if($fil_status == "applied") selected @endif>Applied</option>
                           <option value="savedraft" @if($fil_status == "savedraft") selected @endif>Save Draft</option>
                           <option value="inprocess" @if($fil_status == "inprocess") selected @endif>In Process</option>
                           <option value="approve" @if($fil_status == "approve") selected @endif>Approve</option>
                           <option value="reject" @if($fil_status == "reject") selected @endif>Reject</option>
                           <option value="assign" @if($fil_status == "assign") selected @endif>Assign</option>
                           <option value="submitted" @if($fil_status == "submitted") selected @endif>Submitted</option>
                           <option value="turndown" @if($fil_status == "turndown") selected @endif>Turn Down</option>
                           <option value="resubmit" @if($fil_status == "resubmit") selected @endif>Resubmit</option>
                        </select>
                    </div>
                    <div class="mx-3">
                        <label for="">Assigned Admins</label>
                        <select name="assigned_admin" id="assigned_admin" class="form-select">
                            <option value="" selected>Choose Admin</option>
                            @foreach ($admins as $admin)
                                <option value="{{ $admin->id }}" @if($admin->id == $ass_admin) selected @endif>
                                    {{ $admin->UserName }} ({{ $admin->profiles_count }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mx-3">
                        <label for="">Company Name</label>
                        <input type="text" class="form-control mr-2" id="c_name" name="c_name" value="{{$com_name}}"/>
                    </div>
                    <div class="mx-3">
                        <label for="">Start Date</label>
                        <input type="date" class="form-select mr-2" id="startDate" name="startDate" value="{{$startDate}}"/>
                    </div>
                    <div class="mx-3">
                        <label for="">End Date</label>
                        <input type="date" class="form-select mr-2" id="endDate" name="endDate" value="{{$endDate}}"/>
                    </div>
                    <div class="mx-3">
                        <label for="" class="invisible">Filter</label>
                        <button type="submit" id="profilefilter_submit" class="btn btn-primary form-select">Filter</button>
                    </div>
                </form>
            </div>
        @endif
        @if ($status != 'assign' && $status != 'all')
        <div class="mb-2 col-md-8">
            <form method="GET" action="{{ route('profilecom_search') }}" class="d-flex">
                @csrf
                <input type="hidden" name="status" value="{{ $status }}">
                <div class="mx-3">
                    <label for="">Company Name</label>
                    <input type="text" class="form-control mr-2" id="com_name" name="com_name" value="{{$com_name}}"/>
                </div>
                <div class="mx-3">
                    <label for="" class="invisible">Search</label>
                    <button type="submit" id="com_search" class="btn btn-primary form-select">Search</button>
                </div>
            </form>
        </div>
        @endif
        <table class="table w-100 table-bordered text-center">
            <thead class="text-center">
                <tr>
                    <th scope="col">No</th>
                    <th scope="col">Company Name</th>
                    @if ($status === 'all')
                        <th scope="col">Status</th>
                        {{-- <th scope="col">Latest Assigned</th>
                        <th scope="col">Assigned History</th> --}}
                    @endif
                    @if ($status === 'assign' || $status === 'savedraft' || $status === 'inprocess' || $status === 'turndown' || $status === 'all' || $status === 'resubmit' || $status === 'submitted')
                        <th scope="col">Assigned By</th>
                        <th scope="col">Assigned To</th>
                    @endif
                    @if ($status === 'turndown')
                        <th scope="col">Turn Down By</th>
                    @endif
                    <th scope="col">Apply Date</th>
                    <th scope="col">Approve Date</th>
                    <th scope="col">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($profiles as $profile)
                    <tr>
                        <th>{{ $loop->index + 1 }}</th>
                        <th>{{ $profile->CompanyName }}</th>
                        @if ($status === 'all')
                            <th>
                                @if ($profile->status == 0)
                                    <span class="badge badge-dark">Send Back</span>
                                @elseif ($profile->status == 1 && $profile->profile_remark->isNotEmpty())
                                    <span class="badge badge-warning">In Process</span>
                                @elseif ($profile->status == 8 && $profile->profile_remark->isNotEmpty())
                                    <span class="badge badge-warning">Save Draft</span>
                                @elseif ($profile->status == 7
                                //  && $profile->profile_condition_remark->isNotEmpty() && $profile->profile_remark->isEmpty()
                                )
                                    <span class="badge badge-info">ReSubmit</span>
                                @elseif ($profile->status == 4 && $profile->profile_remark->isEmpty())
                                    <span class="badge badge-info">Assign</span>
                                @elseif ($profile->status == 1 && $profile->profile_remark->isEmpty())
                                    <span class="badge badge-primary">Applied</span>
                                @elseif ($profile->status == 2)
                                    <span class="badge badge-success">Approved</span>
                                @elseif ($profile->status == 6)
                                    <span class="badge badge-primary">Turn Down</span>
                                @elseif ($profile->status == 5)
                                    <span class="badge badge-pink">Submitted</span>
                                @elseif ($profile->status == 3)
                                    <span class="badge badge-danger">Rejected</span>
                                @endif
                            </th>
                            {{-- <th>
                                @php $caseOfficerNames = []; @endphp
                                @foreach ($profile->profile_remark as $assign)
                                    @if ($assign->caseOfficer_name)
                                        @php $caseOfficerNames[] = $assign->caseOfficer_name->UserName; @endphp
                                    @endif
                                @endforeach
                                <span>{{ implode(', ', $caseOfficerNames) ?: '-' }}</span>
                            </th>
                            <th>
                                @php $caseOfficerHistoryNames = []; @endphp
                                @foreach ($profile->profile_remark_history as $assign)
                                    @if ($assign->caseOfficer_name)
                                        @php $caseOfficerHistoryNames[] = $assign->caseOfficer_name->UserName; @endphp
                                    @endif
                                @endforeach
                                <span>{{ implode(', ', $caseOfficerHistoryNames) ?: '-' }}</span>
                            </th> --}}
                        @endif
                        @if ($status === 'assign' || $status === 'inprocess' || $status === 'turndown' || $status === 'all' || $status === 'resubmit' || $status === 'submitted' || $status === 'savedraft')
                            <th>{{ $profile->assignby_admin?->UserName }}</th>
                            <th>{{ $profile->assign_admin?->UserName }}</th>
                        @endif
                        @if ($status === 'turndown' && $profile->profile_condition_remark->isNotEmpty())
                            <th>{{  $profile->profile_condition_remark->first()->director_name ? $profile->profile_condition_remark->first()->director_name->UserName : 'Director' }}</th>
                        @endif
                            <th>{{$profile->apply_date ? \Carbon\Carbon::parse($profile->apply_date)->format('m-d-Y') : '-' }} </th>
                            <th>{{$profile->ApproveDate ? \Carbon\Carbon::parse($profile->ApproveDate)->format('m-d-Y') : '-' }} </th>
                        <th>
                            @if ( $status === 'applied' )
                                <a href="{{ route('profiles.show', ['id' => $profile->id]) }}" class="btn btn-success">Show</a>
                            @endif
                            @if ( $status === 'assign' )
                                <a href="{{ route('profiles.show', ['id' => $profile->id]) }}" class="btn btn-success">Show</a>
                            @endif
                            @if ( $status === 'savedraft' )
                                <a href="{{ route('profiles.show', ['id' => $profile->id]) }}" class="btn btn-success">Show</a>
                            @endif
                            @if ( $status === 'inprocess' )
                                <a href="{{ route('profiles.show', ['id' => $profile->id]) }}" class="btn btn-success">Show</a>
                            @endif
                            @if ( $status === 'submitted' )
                            <a href="{{ route('profiles.show', ['id' => $profile->id]) }}" class="btn btn-success">Show</a>
                            @endif
                            @if ( $status === 'approved' )
                                <a href="{{ route('profiles.show', ['id' => $profile->id]) }}" class="btn btn-success">Show</a>
                            @endif
                            @if ( $status === 'sendback' )
                                <a href="{{ route('profiles.show', ['id' => $profile->id]) }}" class="btn btn-success">Show</a>
                            @endif
                            @if ( $status === 'rejected' )
                                <a href="{{ route('profiles.show', ['id' => $profile->id]) }}" class="btn btn-success">Show</a>
                            @endif
                            @if ( $status === 'turndown' )
                                <a href="{{ route('profiles.show', ['id' => $profile->id]) }}" class="btn btn-success">Show</a>
                            @endif
                            @if ( $status === 'resubmit' )
                                <a href="{{ route('profiles.show', ['id' => $profile->id]) }}" class="btn btn-success">Show</a>
                            @endif
                            @if ( $status === 'all' )
                                <a href="{{ route('profiles.show', ['id' => $profile->id]) }}" class="btn btn-success">Show</a>
                            @endif
                        </th>
                    </tr>
                @endforeach
            </tbody>
        </table>
        @if ($fil_status == null && $com_name == null && $a_f == null)
            <div class="d-flex justify-content-center mt-2">
                <p>{{ $profiles->links() }}</p>
            </div>
        @endif
    </div>
@endsection
