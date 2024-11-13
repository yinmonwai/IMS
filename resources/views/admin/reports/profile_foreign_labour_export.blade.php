<table>
    <thead>
        <tr>
            <th>စဉ်</th>
            <th>အမည်</th>
            <th>ဖုန်းနံပါတ်</th>
            <th> အီးမေးလ် </th>
            <th> နိုင်ငံကူးလက်မှတ်အမှတ် </th>
            <th> မွေးသက္ကရာဇ် (လရက်နှစ်) </th>
            <th> ကျား/မ </th>
            <th> နိုင်ငံသား </th>
            <th> အလုပ်လုပ်ခွင့်ကာလ </th>
            <th>ကော်မရှင့်ခွင့်ပြုသည့်ကာလ(မှ) </th>
            <th>ကော်မရှင့်ခွင့်ပြုသည့်ကာလ (အထိ)</th>
            <th>အိမ်ထောင် ရှိ/မရှိ</th>
            <th>နိုင်ငံကူးလက်မှတ်ထုတ်ပေးသည့်နိုင်ငံ</th>
            <th>ဝန်ထမ်းရာထူး</th>
            <th>လက်ရှိလစာ</th>
            <th>ပြည်တွင်းနေရပ်လိပ်စာအပြည့်အစုံ</th>
            <th>ပြည်ပနေရပ်လိပ်စာအပြည့်အစုံ</th>
            <th>ကော်မရှင်ခွင့်ပြုစာ အမှတ်</th>
            <th>ကော်မရှင်ခွင့်ပြု ရက်</th>
            <th>နေထိုင်ခွင့်သက်တမ်းတိုးအကြိမ်ရေ</th>
            <th>Resign</th>
        </tr>
    </thead>
    <tbody>
        @php $i=1; @endphp
        @foreach ($appointed_employees as $result)
            <tr>
                <td>{{ $i++ }}</td>
                <td>{{ $result->LabourName }}</td>
                <td>{{ $result->phone }}</td>
                <td>{{ $result->email }}</td>
                <td>{{ $result->PassportNo }}</td>
                <td>{{ formatDateMM($result->DateOfBirth) }}</td>
                <td>{{ $result->gender == 1 ? 'ကျား' : 'မ' }}</td>
                <td>{{ $result->nationality?->NationalityName }}</td>
                <td>{{ $result->stay_extension?->StayExtensionMM }}</td>
                <td>{{ formatDateMM($result->StartWorkingDate) }}</td>
                <td>{{ formatDateMM($result->EndWorkingDate) }}</td>
                <td>{{ $result->MartialStatus == 1 ? 'အိမ်ထောင်ရှိ' : 'အိမ်ထောင်မရှိ' }}</td>
                <td>{{ $result->country?->CountryName }}</td>
                <td>{{ $result->position?->PositionName }}</td>
                <td>{{ $result->CurrentSalary }}{{ $result->currency_id == 1 ? '$' : 'MMK' }}
                </td>
                <td>{{ $result->LocalAddress }}</td>
                <td>{{ $result->ForeignAddress }}</td>
                <td>{{ $result->ApproveLetterNo }}</td>
                <td>{{ formatDateMM($result->ApproveDate) }}</td>
                <td>{{ $result->StayExtensionTime }}</td>
                <td>{{ $result->ResignStatus }}</td>
            </tr>
        @endforeach
        @foreach ($Bo16_approved_labours as $result)
            <tr>
                <td>{{ $i++ }}</td>
                <td>{{ $result->LabourName }}</td>
                <td>{{ $result->phone }}</td>
                <td>{{ $result->email }}</td>
                <td>{{ $result->PassportNo }}</td>
                <td>{{ formatDateMM($result->DateOfBirth) }}</td>
                <td>{{ $result->gender == 1 ? 'ကျား' : 'မ' }}</td>
                <td>{{ $result->nationality?->NationalityName }}</td>
                <td>{{ $result->application_head->stay_extension ? $result->application_head->stay_extension->StayExtensionMM : '' }}</td>
                <td>{{ formatDateMM($result->StartWorkingDate) }}</td>
                <td>{{ formatDateMM($result->EndWorkingDate) }}</td>
                <td>{{ $result->MartialStatus == 1 ? 'အိမ်ထောင်ရှိ' : 'အိမ်ထောင်မရှိ' }}</td>
                <td>{{ $result->country?->CountryName }}</td>
                <td>{{ $result->position?->PositionName }}</td>
                <td>{{ $result->CurrentSalary }}{{ $result->currency_id == 1 ? '$' : 'MMK' }}
                </td>
                <td>{{ $result->LocalAddress }}</td>
                <td>{{ $result->ForeignAddress }}</td>
                <td> - </td>
                <td>{{ formatDateMM($result->ApproveDate) }}</td>
                <td>{{ $result->StayExtensionTime ? $result->stayExtensionTime : 0 }}</td>
                <td>{{ $result->ResignStatus }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
