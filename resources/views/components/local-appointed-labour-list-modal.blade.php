<div class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" id="local-modal-appointed" aria-hidden="true" aria-labelledby="exampleModalToggleLabel"
    tabindex="-1">
    <div class="modal-dialog modal-xl ">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">ခန့်ထားပြီးပြည်တွင်း၀န်ထမ်းအချက်အလက်များ</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <table class="table table-bordered">

                    <thead>
                        <tr>
                            <th scope="col">စဉ်</th>
                            <th scope="col">ခန့်အပ်ထားသည့်ရာထူး</th>
                            <th scope="col">အ‌ရေအတွက်</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $i = 1;
                            $total_permitted_list = 0;
                        @endphp
                        @foreach ($proposalLocalAppointed as $result)
                            @php
                                $total_permitted_list += $result->PermittedList;
                            @endphp
                            @if ($result->PermittedList != 0)
                                <tr>
                                    <td>{{ $i++ }}</td>
                                    <td>{{ $result->position->PositionName }}</td>
                                    <td>{{ $result->PermittedList }}</td>
                                </tr>
                            @endif
                        @endforeach
                        <tr>
                            <td colspan="2"> Total Permitted List </td>
                            <td>{{$total_permitted_list}}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>

        </div>
    </div>
</div>
