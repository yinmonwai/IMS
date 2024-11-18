
<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Reference ID</th>
            <th>Company Name</th>
            <th>First Applied Date</th>
            <th>Case Assigned By</th>
            <th>Subject</th>
            <th>Section</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($heads as $index => $app_head)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $app_head->ReferenceID }}</td>
                <td>{{ $app_head->CompanyName }}</td>
                <td>{{ formatDateMM($app_head->FirstApplyDate) }}</td>
                <td>{{ $app_head->caseAssignOfficer }} - {{ $app_head->caseofficer }}</td>
                <td>{{ $app_head->subject }}</td>
                <td>{{ $app_head->SectionName }}</td>
            </tr>
        @endforeach
    </tbody>
</table>






