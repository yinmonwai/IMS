<table>
    @if ($report_no == 0)
        <thead>
            <tr>
                <th>စဥ်</th>
                <th>ကုမ္ပဏီအမည်</th>
                <th>ခွင့်ပြုမိန့်/အတည်ပြုမိန့်အမှတ်နှင့် ရက်စွဲ</th>
                <th>လုပ်ငန်းအမျိုးအစား</th>
                <th>ရင်းနှီးမြုပ်နှံသည့် အရပ်ဒေသ</th>
                <th>အလုပ်သမားအမည်</th>
                <th>နိုင်ငံ</th>
                <th>လိင်</th>
                <th>နိုင်ငံကူးလက်မှတ်</th>
                <th>ရာထူး</th>
                <th>ခွင့်ပြု့သည့်ကာလ</th>
                <th>ကော်မရှင်ခွင့်ပြုစာအမှတ်နှင့် ရက်စွဲ</th>
                <th>ပညာရေး</th>
                <th>နိုင်ငံကူးလက်မှတ် သက်တမ်း</th>
                <th>နေထိုင်ခွင့် ကာလ</th>
                <th>မြန်မာပြည်သို့ရောက်ရှိမည့်နေ့</th>
                <th>လျှောက်ထားသည့်နေ့</th>
                <th>အဆိုပြုချက်ပါစာရင်း (ပြည်တွင်း)</th>
                <th>အဆိုပြုချက်ပါစာရင်း (ပြည်ပ)</th>
                <th>ခန့်ထားပြီးစာရင်း (ပြည်တွင်း)</th>
                <th>ခန့်ထားပြီးစာရင်း (ပြည်ပ)</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($data['companies'] as $index=> $row)
            <tr>
                <td>{{ ++$index}}</td>
                <td>{{ $row->companyname}}</td>
                <td>{{ $row->PermitNo}} / {{$row->PermitDate}}</td>
                <td>{{ $row->businessType}}</td>
                <td>{{ $row->LandName}}</td>
                <td>{{ $row->labourname}}</td>
                <td>{{ $row->CountryName}}</td>
                <td>{{ $row->gender == 0 ? 'Male' : 'Female'}}</td>
                <td>{{ $row->PassportNo}}</td>
                <td>{{ $row->PositionName}}</td>
                <td>
                    {{$row->working_year ? $row->working_year.' နှစ် ' : ''}}
                    {{$row->working_month? $row->working_month.' လ' : ''}}
                </td>
                <td>{{ $row->ApprovedLetterNo }} / {{ $row->ApprovedDate }}</td>
                <td class="education">
                    {{$row->edubackground ? $row->edubackground. ', ' : ''}}
                    {{$row->degreeName ? $row->degreeName. ', ' : ''}}
                    {{$row->major ? $row->major. ', ' : ''}}<br>
                    {{$row->certificateNo ? $row->certificateNo. ', ' : ''}}
                    {{$row->InstitutionName  ? $row->InstitutionName : ''}}
                </td>
                <td>{{ $row->PassportExpireDate}} အထိ</td>
                <td>{{ $row->StayExpireDate}} အထိ</td>
                <td>{{ $row->ArrivalDate}}</td>
                <td>{{ $row->FirstApplyDate}}</td>
                <td>{{ $data['proposal_local_labours'][$row->profile_id]}}</td>
                <td>{{ $data['proposal_foreign_labours'][$row->profile_id]}}</td>
                <td>{{ $data['actual_local_labours'][$row->profile_id]}}</td>
                <td>{{ $data['actual_foreign_labours'][$row->profile_id]}}</td>
            </tr>
            @endforeach
        </tbody>
    @elseif ($report_no == 1)
        <thead>
            <tr>
                <th colspan="6">{{ $year }} ခုနှစ်၊ {{ $month }} လအတွက် နိုင်ငံခြားသားဝန်ထမ်းခန့်ထားမှုစာရင်း</th>
            </tr>
            <tr>
                <th colspan="2">လျှောက်ထားသည့်အရေအတွက်</th>
                <th colspan="2">ခွင့်ပြုသည့်အရေအတွက်</th>
                <th colspan="2">ခွင့်မပြုသည့်အရေအတွက်</th>
            </tr>
            <tr>
                <th>ကုမ္ပဏီ</th>
                <th>လူဦးရေ</th>
                <th>ကုမ္ပဏီ</th>
                <th>လူဦးရေ</th>
                <th>ကုမ္ပဏီ</th>
                <th class="text-center">လူဦးရေ</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>{{ $data['appliedCompanies'] ? $data['appliedCompanies'] : '-'}}</td>
                <td>{{ $data['appliedLabours'] ? $data['appliedLabours'] : '-' }}</td>
                <td>{{ $data['approvedCompanies'] ? $data['approvedCompanies'] : '-' }}</td>
                <td>{{ $data['approvedLabours'] ? $data['approvedLabours'] : '-' }}</td>
                <td>{{ $data['rejectedCompanies'] ? $data['rejectedCompanies'] : '-' }}</td>
                <td class="text-center">{{ $data['rejectedLabours'] ? $data['rejectedLabours'] : '-' }}</td>
            </tr>
        </tbody>
    @elseif ($report_no == 2)
        <thead>
            <tr>
                <th colspan="4">{{ $year }} ခုနှစ်၊ {{ $month }} လအတွက် နိုင်ငံခြားသားဝန်ထမ်းခန့်ထားမှုစာရင်း</th>
            </tr>
            <tr>
                <th>စဥ်</th>
                <th>နိုင်ငံသား</th>
                <th>အရေအတွက်</th>
                <th>ရာခိုင်နှုန်း</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($data['mergeNationalityLabours'] as $index => $row)
            @php
                $percentage = 0;
                if($row->count){
                    $percentage = (($row->count / $data['wholeCount'] ) * 100);
                }
            @endphp
                <tr>
                    <td>{{ ++$index }}</td>
                    <td>{{ $row->NationalityName }}</td>
                    <td>{{ $row->count }}</td>
                    <td>{{ number_format($percentage,2) }} %</td>
                </tr>
            @endforeach
        </tbody>
    @else
        <thead>
            <tr>
                <th colspan="4">{{ $year }} ခုနှစ်၊ {{ $month }} လအတွင်း နိုင်ငံခြားသားဝန်ထမ်းခန့်ထားမှုစာရင်း</th>
            </tr>
            <tr>
                <th>စဥ်</th>
                <th>ကုမ္ပဏီအမည်</th>
                <th>ခွင့်ပြုမိန့်/ <br>အတည်ပြုမိန့်အမှတ်နှင့်ရက်စွဲ</th>
                <th>ခန့်ထားသူဦးရေ</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($data['mergeCompanyLabours'] as $index => $row)
                <tr>
                    <td>{{ ++$index }}</td>
                    <td>{{ $row->CompanyName }}</td>
                    <td>{{ $row->PermitNo }} / {{ $row->PermitDate }}</td>
                    <td>{{ $row->count }}</td>
                </tr>
            @endforeach
        </tbody>
    @endif
</table>
