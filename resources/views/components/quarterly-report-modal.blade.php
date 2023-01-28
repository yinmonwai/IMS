<div class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" id="quarterlyReport" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Quarterly Report</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <table class="table table-bordered text-center">
                    <thead>
                        <tr>
                            <th scope="col">စဥ်</th>
                            <th scope="col">အစီရင်ခံစာတင်ပြသည့်သုံးလပတ်</th>
                            <th scope="col">နှစ်</th>
                            <th scope="col">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $i = 1;
                        @endphp
                        @foreach ($quarterly as $result)
                            <tr>
                                <td scope="row">{{ $i++ }}</td>
                                @if ($result->quarterlyPeriod == 1)
                                    <td>January - March </td>
                                @elseif($result->quarterlyPeriod == 2)
                                    <td>April - June</td>
                                @elseif($result->quarterlyPeriod == 3)
                                    <td>July - September</td>
                                @else
                                    <td>October - December</td>
                                @endif
                                <td>{{ \Carbon\Carbon::parse($result->quarterly_period_from_date)->format('Y') }}</td>
                                <td>
                                    <a href="{{ route('quarterlyReportAdmin', $result->id) }}"
                                        class="btn btn-success btn-sm">Show</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
