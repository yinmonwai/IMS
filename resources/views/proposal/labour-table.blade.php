@php
    $current_route = Route::current()->uri;
@endphp
<div class="col-md-12" style="overflow-x:scroll;">
    <div class="dataTables_wrapper form-inline dt-bootstrap">
        <table id="InitEmpTbl" class="table-bordered nowrap table text-center"
            style="width: 100%; overflow-x: scroll;">
            <thead>
                <tr>
                    <th rowspan="3" class="sorting sorting_asc {{ ($current_route == 'profile/labour') ? ($profile->status == 2 ? 'd-none' : '') : '' }}">
                        <span class="mm">လုပ်ဆောင်ချက်</span> <span class="en">Action</span>
                    </th>
                    <th rowspan="3" class="sorting" colspan="1">
                        <span class="mm">စဉ်</span> <span class="en">No</span>
                    </th>
                    <th rowspan="3" class="sorting" tabindex="0" aria-controls="InitEmpTbl" colspan="1">
                        <span class="mm">ဝန်ထမ်းအမျိုးအစား <br> (according to
                            ISCO-08)</span> <span class="en">Employment Classification
                            <br>(according to ISCO-08)</span>
                    </th>
                    <th colspan="6" style="text-align:center;" rowspan="1"><span class="en">Maximum
                            Employees in 10 Years </span> <span class="mm">၁၀နှစ်အတွင်းအများဆုံးခန့်ထားမည့်
                            စုစုပေါင်းဝန်ထမ်း</span></th>
                </tr>
                <tr>
                    @if ($current_route == 'profile/labour')
                        <th colspan="3" style="text-align:center;" rowspan="1">
                            <span class="en">Local Staff </span> <span class="mm">မြန်မာနိုင်ငံသား</span>
                        </th>
                        <th colspan="3" style="text-align:center;" rowspan="1">
                            <span class="en">Expatriates</span> <span class="mm">နိုင်ငံခြားသား</span>
                        </th>
                    @else
                        <th colspan="3" style="text-align:center;" rowspan="1">
                            <span class="en">Local Staff </span> <span class="mm">မြန်မာနိုင်ငံသား</span>
                        </th>
                    @endif
                </tr>
                <tr>
                    @if ($current_route == 'profile/labour')
                        <th style="width: 50px;text-align:center;">
                            <span class="en">MIC Approved Quantity </span> <span
                                class="mm">အဆိုပြုချက်ပါအရေအတွက် </span>
                        </th>
                        <th style="width: 50px;text-align:center;">
                            <span class="en">Appointed Employees </span> <span
                                class="mm">ခန့်ထားပြီး၀န်ထမ်းအရေအတွက် </span>
                        </th>
                        <th style="width: 100px;text-align:center;">
                            <span class="en">Increased Employees </span> <span
                                class="mm">တိုးမြှင့်ပြီး၀န်ထမ်းအရေအတွက် </span>
                        </th>
                        <th style="width: 50px;text-align:center;">
                            <span class="en">MIC Approved Quantity </span> <span
                                class="mm">အဆိုပြုချက်ပါအရေအတွက် </span>
                        </th>
                        <th style="width: 50px;text-align:center;">
                            <span class="en">Appointed Employees </span> <span
                                class="mm">ခန့်ထားပြီး၀န်ထမ်းအရေအတွက် </span>
                        </th>
                        <th style="width: 100px;text-align:center;">
                            <span class="en">Increased Employees </span> <span
                                class="mm">တိုးမြှင့်ပြီး၀န်ထမ်းအရေအတွက် </span>
                        </th>
                    @else
                        <th style="width: 50px;text-align:center;">
                            <span class="en">MIC Approved Quantity </span> <span
                                class="mm">အဆိုပြုချက်ပါအရေအတွက် </span>
                        </th>
                        <th style="width: 50px;text-align:center;">
                            <span class="en">Appointed Employees </span> <span
                                class="mm">ခန့်ထားပြီး၀န်ထမ်းအရေအတွက် </span>
                        </th>
                        <th style="width: 100px;text-align:center;">
                            <span class="en">Increased Employees </span> <span
                                class="mm">တိုးမြှင့်ပြီး၀န်ထမ်းအရေအတွက် </span>
                        </th>
                    @endif

                </tr>
            </thead>
            @if ($current_route == 'profile/labour')
                <tbody class="empTable">

                </tbody>
            @else
                <tbody>
                    @foreach ($positions as $position)
                    <tr>
                        <td>
                            <span class="d-flex flex-col justify-content-center">
                                {{-- <button class="btn btn-danger delete_emp btn-sm m-1" type="submit" data-bs-toggle="modal" data-bs-target="#emp_del_modal"><i class="far fa-trash-alt"></i></button> --}}
                                <!-- Modal -->
                                {{-- <div class="modal fade" id="emp_del_modal" tabindex="-1" role="dialog" aria-labelledby="deleteModalCenterTitle" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title text-primary" id="emp_del_title">Delete Confirmation</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                                                </button>
                                            </div>
                                            <div class="modal-body">
                                                <p class="text-sm">Are you sure you want to delete?</p>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                <form action="{{ route('form_emp_del', $position->id) }}" method="POST" class="p-1">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-primary">Delete</button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div> --}}
                                <button class="btn btn-warning btn-sm m-1" type="button" data-bs-target="#emp_edit_modal" data-bs-toggle="modal" data-btn="edit"><i class="far fa-edit"></i></button>
                                @include('proposal.applylabour_edit_modal')
                            </span>
                        </td>
                        <td>{{ $loop->index + 1 }}</td>
                        <td> {{ $position->PositionName }} </td>
                        <td>{{ $position->employee_local->quantity }}</td>
                        <td>{{ $position->employee_local->PermittedList }}</td>
                        <td>{{ $position->employee_inc_local->quantity }}</td>
                    </tr>
                    @endforeach

                </tbody>
            @endif
            <tfoot>
                <tr>
                @php
                  $colspanValue = ($profile->status == 2) ? 2 : 3;
                @endphp
                    <th colspan="{{ ($current_route == 'profile/labour') ? $colspanValue : 3 }}" rowspan="1" class="text-center">
                        <span class="mm">
                            စုစုပေါင်း
                        </span> <span class="en">Total </span>
                    </th>
                    @if ($current_route == 'profile/labour')
                        <th rowspan="1" colspan="1"  class="mmtotal"></th>
                        <th rowspan="1" colspan="1" class="mmPermit"></th>
                        <th rowspan="1" colspan="1" class="mmIncrease"></th>

                        <th rowspan="1" colspan="1"  class="forTotal"></th>
                        <th rowspan="1" colspan="1" class="forPermit"></th>
                        <th rowspan="1" colspan="1" class="forIncrease"></th>
                    @else
                        <th rowspan="1" colspan="1"  class="mmtotal">{{ $local['proposal'] }}</th>
                        <th rowspan="1" colspan="1" class="mmPermit">{{ $local['permitted']  }}</th>
                        <th rowspan="1" colspan="1" class="mmIncrease">{{ $local['increased'] }}</th>
                    @endif

                </tr>
            </tfoot>
        </table>
    </div>
</div>
