<h3 class="mb-4"> 
    <span class="en">Application Attachment</span>
    <span class="mm">လျှောက်လွှာ ဖိုင်တွဲများ</span>
</h3>

<table class="table table-inverse table-responsive">
    <thead>
        <tr>
            <th scope="col"><span class="mm">စဉ်</span><span class="en">No.</span></th>
            <th scope="col"><span class="mm">ဖိုင်တွဲများ</span><span class="en">Attachment</span></th>
            <th scope="col"><span class="mm">လုပ်ဆောင်ချက်</span><span class="en">Action</span></th>

        </tr>
    </thead>
    <tbody>
        <tr>
            <td>1</td>
            <td><span class="en">Passport Copy</span> <span class="mm">နိုင်ငံကူးလက်မှတ် မိတ္တူ</span></td>
            <td> <a href="{{ asset('public/' . $detail->PassportCopyAttach) }}" class="btn btn-sm btn-info">View</a> </td>
        </tr>
        <tr>
            <td>2</td>
            <td><span class="en">Degree or Certificate</span> <span class="mm">ဘွဲ့ သို့မဟုတ် လက်မှတ်</span></td>
            <td> <a href="{{ asset('public/' . $detail->CertificateAttach) }}" class="btn btn-sm btn-info">View</a> </td>
        </tr>
        <tr>
            <td>3</td>
            <td><span class="en">Notry of Degree or Certificate</span><span class="mm">ဘွဲ့အမှတ်အသား သို့မဟုတ် လက်မှတ်</span></td>
            <td> <a href="{{ asset('public/' . $detail->NotryAttach) }}" class="btn btn-sm btn-info">View</a> </td>
        </tr>
        <tr>
            <td>4</td>
            <td><span class="en">Labour Photo</span><span class="mm">အလုပ်သမားဓာတ်ပုံ</span></td>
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
