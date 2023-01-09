<h3 class="mb-4">Application Attachment</h3>

<table class="table table-inverse table-responsive text-center">
    <thead>
        <tr>
            <th scope="col">No</th>
            <th scope="col">Attachment</th>
            <th scope="col">Action</th>

        </tr>
    </thead>
    <tbody>
        <tr>
            <td>1</td>
            <td>Passport Copy</td>
            <td> <a href="{{ asset('public/' . $detail->PassportCopyAttach) }}" class="btn btn-sm btn-info">View</a> </td>
        </tr>
        <tr>
            <td>2</td>
            <td>Degree or Certificate</td>
            <td> <a href="{{ asset('public/' . $detail->CertificateAttach) }}" class="btn btn-sm btn-info">View</a> </td>
        </tr>
        <tr>
            <td>3</td>
            <td>Notry of Degree or Certificate</td>
            <td> <a href="{{ asset('public/' . $detail->NotryAttach) }}" class="btn btn-sm btn-info">View</a> </td>
        </tr>
        <tr>
            <td>4</td>
            <td>Labour Photo</td>
            <td> <a href="{{ asset('public/' . $detail->LabourPhotoAttach) }}" class="btn btn-sm btn-info">View</a>
            </td>
        </tr>

        @if ($detail->MICPermitAttach != '')
            <tr>
                <td>5</td>
                <td>MIC Permit</td>
                <td> <a href="{{ asset('public/' . $detail->MICPermitAttach) }}" class="btn btn-sm btn-info">View</a>
                </td>
            </tr>
        @endif
        @if ($detail->CompanyResignAttach != '')
            <tr>
                <td>6</td>
                <td>Company Resign Letter</td>
                <td> <a href="{{ asset('public/' . $detail->CompanyResignAttach) }}"
                        class="btn btn-sm btn-info">View</a>
                </td>
            </tr>
        @endif
    </tbody>
</table>
