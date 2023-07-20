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
            <td> <a href="{{ asset($detail->PassportCopyAttach) }}" class="btn btn-sm btn-info">View</a> </td>
        </tr>
        <tr>
            <td>2</td>
            <td><span class="en">Degree or Certificate</span> <span class="mm">ဘွဲ့ သို့မဟုတ် လက်မှတ်</span></td>
            <td> <a href="{{ asset($detail->CertificateAttach) }}" class="btn btn-sm btn-info">View</a> </td>
        </tr>
        <tr>
            <td>3</td>
            <td><span class="en">Notry of Degree or Certificate</span><span class="mm">နိုတြီ (ဘွဲ့လက်မှတ် သို့မဟုတ် အစိုးရအသိအမှတ်ပြုသင်တန်းဆင်းလက်မှတ်)</span></td>
            <td> <a href="{{ asset($detail->NotryAttach) }}" class="btn btn-sm btn-info">View</a> </td>
        </tr>
        <tr>
            <td>4</td>
            <td><span class="en">Labour Photo</span><span class="mm">အလုပ်သမားဓာတ်ပုံ</span></td>
            <td> <a href="{{ asset($detail->LabourPhotoAttach) }}" class="btn btn-sm btn-info">View</a>
            </td>
        </tr>
        <tr>
            <td>5</td>
            <td><span class="en">Employee Contract</span><span class="mm">အလုပ်ခန့်ထားမှုဆိုင်ရာသဘောတူစာချုပ်(EC စာချုပ်)</span></td>
            <td> <a href="{{ asset($detail->CompanyAgreementAttach) }}" class="btn btn-sm btn-info">View</a>
            </td>
        </tr>
        <tr>
            <td>6</td>
            <td><span class="en">Pledge of Allegiance</span><span class="mm">ကတိဝန်ခံချက်</span></td>
            <td> <a href="{{ asset($detail->PledgeAllegianceAttach) }}" class="btn btn-sm btn-info">View</a>
            </td>
        </tr>
        <tr>
            <td>7</td>
            <td><span class="en">Tax returns (or) Audit reports (or) Proof of prior income tax payment</span><span class="mm">အခွန်ကင်းရှင်းကြောင်းအထောက်အထား (သို့) စာရင်းစစ်အစီရင်ခံစာ (သို့) ကြိုတင်ဝင်‌‌ငွေခွန် ထမ်းဆောင်ထားသည့် အထောက်အထား</span></td>
            <td> <a href="{{ asset($detail->TaxReturnsAttach) }}" class="btn btn-sm btn-info">View</a>
            </td>
        </tr>
        <tr>
            <td>8</td>
            <td><span class="en">Last Quarterly Report</span><span class="mm">နောက်ဆုံးတင်ပြခဲ့သည့် သုံးလပတ်စာရင်း</span></td>
            <td> <a href="{{ asset($detail->LastQuarterlyReportAttach) }}" class="btn btn-sm btn-info">View</a>
            </td>
        </tr>

        @if ($detail->MICPermitAttach != '')
            <tr>
                <td>9</td>
                <td>
                    <span class="en">MIC Permit</span>
                    <span class="mm">MIC မှ ခန့်အပ်စာ</span>
                </td>
                <td> <a href="{{ asset($detail->MICPermitAttach) }}" class="btn btn-sm btn-info">View</a>
                </td>
            </tr>
        @endif
        @if ($detail->CompanyResignAttach != '')
            <tr>
                <td>10</td>
                <td>
                    <span class="en">Company Resign Letter</span>
                    <span class="mm">နှုတ်ထွက်စာ</span>
                </td>
                <td> <a href="{{ asset($detail->CompanyResignAttach) }}"
                        class="btn btn-sm btn-info">View</a>
                </td>
            </tr>
        @endif
    </tbody>
</table>
