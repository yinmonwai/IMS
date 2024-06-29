<h3 class="mb-4">Application Attachments</h3>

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
            <td> <a href="{{ route('file', $detail->PassportCopyAttach) }}" class="btn btn-sm btn-info">View</a> </td>
        </tr>
        <tr>
            <td>2</td>
            <td>Degree or Certificate</td>
            <td> <a href="{{ route('file', $detail->CertificateAttach) }}" class="btn btn-sm btn-info">View</a> </td>
        </tr>
        <tr>
            <td>3</td>
            <td>Notry of Degree or Certificate</td>
            <td> <a href="{{ route('file', $detail->NotryAttach) }}" class="btn btn-sm btn-info">View</a> </td>
        </tr>
        <tr>
            <td>4</td>
            <td>Labour Photo</td>
            <td> <a href="{{ route('file', $detail->LabourPhotoAttach) }}" class="btn btn-sm btn-info">View</a>
            </td>
        </tr>
        @if ($detail->CompanyAgreementAttach != '')
            <tr>
                <td>5</td>
                <td>Employee Contract</td>
                <td> <a href="{{ route('file', $detail->CompanyAgreementAttach) }}" class="btn btn-sm btn-info">View</a>
                </td>
            </tr>
        @endif
        @if ($detail->PledgeAllegianceAttach != '')
            <tr>
                <td>6</td>
                <td>Pledge of Allegiance</td>
                <td> <a href="{{ route('file', $detail->PledgeAllegianceAttach) }}" class="btn btn-sm btn-info">View</a>
                </td>
            </tr>
        @endif
        @if ($detail->TaxReturnsAttach != '')
            <tr>
                <td>7</td>
                <td>Tax returns (or) Audit reports (or) Proof of prior income tax payment</td>
                <td> <a href="{{ route('file', $detail->TaxReturnsAttach) }}" class="btn btn-sm btn-info">View</a>
                </td>
            </tr>
        @endif
        {{-- @if ($detail->LastQuarterlyReportAttach != '')
            <tr>
                <td>10</td>
                <td>Last Quarterly Report</td>
                <td> <a href="{{ route('file', $detail->LastQuarterlyReportAttach) }}" class="btn btn-sm btn-info">View</a>
                </td>
            </tr>
        @endif --}}
        @if ($detail->cvFormAtt != '')
            <tr>
                <td>8</td>
                <td>CV Form</td>
                <td> <a href="{{ route('file', $detail->cvFormAtt) }}" class="btn btn-sm btn-info">View</a>
                </td>
            </tr>
        @endif
        {{-- @if ($detail->CompanyExtractAttach != '')
            <tr>
                <td>12</td>
                <td>Company Extract Attachment</td>
                <td> <a href="{{ route('file', $detail->CompanyExtractAttach) }}" class="btn btn-sm btn-info">View</a>
                </td>
            </tr>
        @endif --}}
        {{-- @if ($detail->CurrentAppointedLabourLocal != '')
            <tr>
                <td>13</td>
                <td>Current Appointed Labour Local Attachment</td>
                <td> <a href="{{ route('file', $detail->CurrentAppointedLabourLocal) }}" class="btn btn-sm btn-info">View</a>
                </td>
            </tr>
        @endif --}}
        @if ($detail->receipt != '')
            <tr>
                <td>9</td>
                <td>Receipt</td>
                <td> <a href="{{ route('file', $detail->receipt) }}" class="btn btn-sm btn-info">View</a>
                </td>
            </tr>
        @endif
        @if ($detail->MICPermitAttach != '')
        <tr>
            <td>10</td>
            <td>MIC Permit</td>
            <td> <a href="{{ route('file', $detail->MICPermitAttach) }}" class="btn btn-sm btn-info">View</a>
            </td>
        </tr>
        @endif
        @if ($detail->CompanyResignAttach != '')
            <tr>
                <td>11</td>
                <td>Company Resign Letter</td>
                <td> <a href="{{ route('file', $detail->CompanyResignAttach) }}"
                        class="btn btn-sm btn-info">View</a>
                </td>
            </tr>
        @endif
        @if ($detail->form_12a != '')
            <tr>
                <td>12</td>
                <td>Form 12-A</td>
                <td> <a href="{{ route('file', $detail->form_12a) }}"
                        class="btn btn-sm btn-info">View</a>
                </td>
            </tr>
        @endif
        @if ($detail->other_attachment())
        @php
            $index = 13;
        @endphp
            @foreach ($detail->other_attachment as $item)
                <tr>
                    <td>{{ $index++ }}</td>
                    <td>{{ $item->title }}</td>
                    <td><a href="{{ route('file', $item->attachment) }}" class="btn btn-sm btn-info">View</a></td>
                </tr>
            @endforeach
        @endif

    </tbody>
</table>
