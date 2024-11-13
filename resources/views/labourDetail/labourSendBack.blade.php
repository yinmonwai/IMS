@extends('layouts.customLayout')

@section('navbar')
    <x-navbar />
@endsection

@section('content')
    <div id="headers-section" class="mx-auto" style="width: 90%;">
        <h4 class="text-secondary"><span class="en">ReApply Employees</span></h4>
        {{-- Backend Modify - * Add dynamic value to '12' --}}

    </div>
    @php
        $detail = $details->first();
    @endphp
    @if ($sendback_attachments)
        <form action="{{ route('reapplyLabour.draftFiles') }}" enctype="multipart/form-data" method="POST" class="mx-auto" style="width: 80%; max-width:1200px;">
            @csrf
            @if (count($details) != 0)
                <div class="mt-2">
                    <h5 style="font-weight: bold;">
                        <span class="mm">ဖိုင်တွဲများ</span>
                        <span class="en">Attachments</span>
                    </h5>
                </div>
                <input type="hidden" name="application_head_id" value="{{$application_head->id}}">
                @foreach ($sendback_attachments as $attach)
                    <input type="hidden" value="{{$detail->$attach ?: null}}" name="{{$attach.'_old'}}">
                    <div class="mt-3">
                        <label class="required" for="last_quarter">
                            <span class="en">
                                @switch($attach)
                                    @case('LastQuarterlyReportAttach')
                                        Last Quarterly Report
                                    @break
                                    @case('CompanyExtractAttach')
                                        Company Extract Attachment
                                    @break
                                    @case('CurrentAppointedLabourLocal')
                                        Current Appointed Labours List (Local)
                                    @break
                                    @case('delegate_att')
                                        Delegate Attachment
                                    @break
                                @endswitch
                            </span>
                            <span class="mm">
                                @switch($attach)
                                    @case('LastQuarterlyReportAttach')
                                        နောက်ဆုံးတင်ပြခဲ့သည့် သုံးလပတ်အစီရင်ခံစာ
                                    @break
                                    @case('CompanyExtractAttach')
                                        ကုမ္ပဏီ အချက်အလက် အကျဉ်းချုပ်
                                    @break
                                    @case('CurrentAppointedLabourLocal')
                                        လက်ရှိခန့်ထားပြီးပြည်တွင်းဝန်ထမ်းစာရင်း
                                    @break
                                    @case('delegate_att')
                                        ကိုယ်စားလှယ်လွှဲစာ
                                    @break
                                @endswitch
                            </span>
                        </label>
                        <input class="mt-2 form-control" accept="application/pdf" name="{{$attach}}" type="file"/>
                        @if ($detail->$attach)
                            <a href="{{route('file', $detail->$attach)}}" class="mt-2 btn btn-outline-green">View</a>
                        @endif
                    </div>
                @endforeach
                <div class="mt-3">
                    <button type="submit" class="btn btn-success">Save Files</button>
                </div>
            @endif
        </form>
    @endif

    <div id="buttons-section" class="d-flex mx-auto justify-content-end" style="width: 80%; max-width:1200px;">
        <div class="me-3 d-inline">
            <a href="{{ route('labourSendBack.reapply', $application_head->id) }}" class="btn btn-green">ReApply</a>
        </div>

    </div>

    <div id="data-table-section" class="mx-auto my-5" style="width: 80%; max-width:1200px;">
        <table class="table">
            <thead>
                <tr>
                    <th scope="col" style="width: 10%;"><span class="en">No.</span><span class="mm">စဉ်</span>
                    </th>
                    <th scope="col" style="width: 30%;"><span class="en">Name</span><span class="mm">နာမည်</span>
                    </th>
                    <th scope="col" style="width: 30%;"><span class="en">Passport No.</span><span
                            class="mm">နိုင်ငံကူးလက်မှတ်အမှတ်</span></th>
                    <th scope="col" style="width: 20%;"><span class="en">Nationality</span><span
                            class="mm">နိုင်ငံသား</span></th>
                    <th scope="col"><span class="en">Action</span><span
                        class="mm">လုပ်ဆောင်ချက်</span></th>
                </tr>
            </thead>
            <tbody>
                @php
                    $i = 1;
                @endphp
                @foreach ($details as $detail)
                    <tr>
                        <th scope="row">{{ $i++ }}</th>
                        <td>{{ $detail->LabourName }}</td>
                        <td>{{ $detail->PassportNo }}</td>
                        <td>{{ $detail->nationality->NationalityName }}</td>
                        <td>
                            <button class="btn btn-green rounded-pill action-button" type="button" id="btn_"
                                data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fas fa-ellipsis-h"></i>
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="btn_">
                                <li><a href="{{ route('labourSendBack.edit', $detail->id) }}" class="dropdown-item">Edit</a>
                                </li>
                                {{-- <li>
                                    <form action="{{ route('labourSendBack.delete', $detail->id) }}" method="post"
                                        class="dropdown-item">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-0 text-danger"
                                            style="border:none;background:transparent;"
                                            onclick="return confirm('Are you sure to delete?');">Delete</button>
                                    </form>
                                </li> --}}
                            </ul>
                        </td>
                    </tr>
                @endforeach


            </tbody>
        </table>
        <div class="container">
            <button type="button" onclick="history.back();" class="btn btn-outline-danger">Cancel</button>
        </div>
    </div>
@endsection
