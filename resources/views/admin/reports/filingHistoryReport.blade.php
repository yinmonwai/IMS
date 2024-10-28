<table>
    <thead>
        <tr>
            <th>စဥ်</th>
            <th>ရည်ညွှန်းနံပါတ်</th>
            <th>ကုမ္ပဏီအမည်</th>
            <th>လျှောက်ထားသည့်နေ့</th>
            <th>Case Assign By</th>
            <th>ခေါင်းစဉ်</th>
            <th>အခြေအနေ</th>
            <th>Section</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($application_heads as $head)
            <tr>
                <td>{{ $loop->index + 1 }}</td>
                <td>{{ $head->ReferenceID }}</td>
                <td>{{ $head->CompanyName }}</td>
                <td>{{ en2mm(\Carbon\Carbon::parse($head->FirstApplyDate)->format('d-m-Y')) }}</td>
                <td>{{ $head->caseAssignOfficer }}</td>
                <td>{{ $head->subject }}</td>
                <td>{{ $head->name }}</td>
                <td>{{ $head->SectionName }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
