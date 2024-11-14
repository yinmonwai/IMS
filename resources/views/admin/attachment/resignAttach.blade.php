<h3 class="mb-4">Resign Attachment
</h3>

<table class="table table-inverse table-responsive">
    <thead>
        <tr>
            <th scope="col">No.</th>
            <th scope="col">Attachment</th>
            <th scope="col">Action</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>1</td>
            <td>Resign</td>
            <td> <a href="{{ route('file', $detail->SystemResignAttach) }}" class="btn btn-sm btn-info">View</a> </td>
        </tr>
        <tr>
            <td>2</td>
            <td>MIC Permit Letter</td>
            <td> <a href="{{ route('file', $detail->MICPermitResign) }}" class="btn btn-sm btn-info">View</a> </td>
        </tr>
        <tr>
            <td>3</td>
            <td>Airline Ticket</td>
            <td> <a href="{{ route('file', $detail->AirlineTicket) }}" class="btn btn-sm btn-info">View</a>
            </td>
        </tr>
        @if ($detail->Passport)
        <tr>
            <td>4</td>
            <td>Passport</td>
            <td> <a href="{{route('file', $detail->Passport)}}" class="btn btn-sm btn-info">View</a>
            </td>
        </tr>
        @endif
    </tbody>
</table>
