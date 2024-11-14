<table>
    <thead>
        <tr>
            <th>စဉ်</th>
            <th>ကုမ္ပဏီအမည်</th>
            <th>ခွင့်ပြုမိန့်/အတည်ပြုမိန့်အမှတ်နှင့်ရက်စွဲ</th>
            <th>ခွင့်ပြုမိန့်/အတည်ပြုမိန့်ပုံစံ(Permit Type)</th>
            <th>လုပ်ငန်းအမျိုးအစား(ISIC code အရ)</th>
            <th>လုပ်ငန်းအမျိုးအစား(ခွင့်ပြုမိန့်/အတည်ပြုမိန့်ပါ)</th>
            <th>ရင်းနှီးမြှုပ်နှံမှုပုံစံ</th>
            <th>လုပ်ငန်းဆောင်ရွက်မှုစနစ်</th>
            <th>လုပ်ငန်းတည်နေရာ</th>
            <th>နိုင်ငံခြားသားအမည်</th>
            <th>ဖုန်းနံပါတ်</th>
            <th>အီးမေးလ်</th>
            <th>နိုင်ငံကူးလက်မှတ်အမှတ်</th>
            <th>မွေးသက္ကရာဇ်(လရက်နှစ်)</th>
            <th>ကျား/မ</th>
            <th>နိုင်ငံသား</th>
            <th>အလုပ်လုပ်ခွင့်ကာလ</th>
            <th>ကော်မရှင့်ခွင့်ပြုသည့်ကာလ(မှ)</th>
            <th>ကော်မရှင့်ခွင့်ပြုသည့်ကာလ(အထိ)</th>
            <th>အိမ်ထောင် ရှိ/မရှိ</th>
            <th>နိုင်ငံကူးလက်မှတ်ထုတ်ပေးသည့်နိုင်ငံ</th>
            <th>ဝန်ထမ်းရာထူး</th>
            <th>လက်ရှိလစာ</th>
            <th>ပြည်တွင်းနေရပ်လိပ်စာအပြည့်အစုံ</th>
            <th>ပြည်ပနေရပ်လိပ်စာအပြည့်အစုံ</th>
            <th>ကော်မရှင်ခွင့်ပြုစာ အမှတ်</th>
            <th>ကော်မရှင်ခွင့်ပြု ရက်</th>
            <th>နေထိုင်ခွင့်သက်တမ်းတိုးအကြိမ်ရေ</th>
            <th>နုတ်ထွက်တင်ပြသည့်နေ့</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($appointed as $emp)
            @php
                $profile = $emp->profile;
                $work_d = \Carbon\Carbon::parse($emp->StartWorkingDate)->diff($emp->EndWorkingDate);

                if ($work_d->d >= 27) {
                    $work_d->m += 1; // Add 1 to the month count
                }

                $w_year = $work_d->y ? $work_d->y .' နှစ် ': '';
                $w_month = $work_d->m ? $work_d->m .' လ ': '';
                $w_day = '';
            @endphp
            <tr>
                <th>{{ $i++ }}</th>
                <td>{{ $profile->CompanyName }}</td>
                <td>{{ $profile->PermitNo.' ('.en2mm(formatDateMM($profile->PermitDate)).')' }}</td>
                <td>{{ $profile->user->permit_type_relation->nameMM }}</td>
                <td>{{ $profile->businessActivity ? $profile->businessActivity->code.' - '.$profile->businessActivity->name : '-' }}</td>
                <td>{{ $profile->BusinessTypeDes ?: '-' }}</td>
                <td>{{ $profile->investment_type ? $profile->investment_type->descriptionNameMM : '-' }}</td>
                <td>{{ $profile->business_system ? $profile->business_system->name : '-' }}</td>
                <td>{{ $profile->permit_land->LandName }}</td>
                <td>{{ $emp->LabourName }}</td>
                <td>{{ $emp->phone }}</td>
                <td>{{ $emp->email }}</td>
                <td>{{ $emp->PassportNo }}</td>
                <td>{{ en2mm(formatDateMM($emp->DateOfBirth)) }}</td>
                <td>{{ $emp->gender == 1 ? 'ကျား' : 'မ' }}</td>
                <td>{{ $emp->nationality->NationalityName }}</td>
                <td>{{ $w_year.$w_month.$w_day }}</td>
                <td>{{ formatDateMM($emp->StartWorkingDate) }}</td>
                <td>{{ formatDateMM($emp->EndWorkingDate) }}</td>
                <td>{{ $emp->MartialStatus == 1 ? 'ရှိ' : 'မရှိ' }}</td>
                <td>{{ $emp->country->CountryName }}</td>
                <td>{{ $emp->position->PositionName }}</td>
                <td>{{ en2mm($emp->salary) }}</td>
                <td>{{ $emp->LocalAddress }}</td>
                <td>{{ $emp->ForeignAddress }}</td>
                <td>{{ $emp->ApproveLetterNo }}</td>
                <td>{{ formatDateMM($emp->ApproveDate) }}</td>
                <td>{{ $emp->StayExtensionTime }}</td>
                <td>{{ formatPeriodMM($emp->departure_date) }}</td>
            </tr>
        @endforeach
        @foreach ($headAppointed as $emp)
            @php
                $profile = $emp->application_head->profile;
                $work_d = \Carbon\Carbon::parse($emp->StartWorkingDate)->diff($emp->EndWorkingDate);

                if ($work_d->d >= 27) {
                    $work_d->m += 1; // Add 1 to the month count
                }

                $w_year = $work_d->y ? $work_d->y .' နှစ် ': '';
                $w_month = $work_d->m ? $work_d->m .' လ ': '';
                $w_day = '';
            @endphp
            <tr>
                <th>{{ $i++ }}</th>
                <td>{{ $profile->CompanyName }}</td>
                <td>{{ $profile->PermitNo.' ('.en2mm(formatDateMM($profile->PermitDate)).')' }}</td>
                <td>{{ $profile->user->permit_type_relation->nameMM }}</td>
                <td>{{ $profile->businessActivity ? $profile->businessActivity->code.' - '.$profile->businessActivity->name : '-' }}</td>
                <td>{{ $profile->BusinessTypeDes ?: '-' }}</td>
                <td>{{ $profile->investment_type ? $profile->investment_type->descriptionNameMM : '-' }}</td>
                <td>{{ $profile->business_system ? $profile->business_system->name : '-' }}</td>
                <td>{{ $profile->permit_land->LandName }}</td>
                <td>{{ $emp->LabourName }}</td>
                <td>{{ $emp->phone }}</td>
                <td>{{ $emp->email }}</td>
                <td>{{ $emp->PassportNo }}</td>
                <td>{{ en2mm(formatDateMM($emp->DateOfBirth)) }}</td>
                <td>{{ $emp->gender == 1 ? 'ကျား' : 'မ' }}</td>
                <td>{{ $emp->nationality->NationalityName }}</td>
                <td>{{ $w_year.$w_month.$w_day }}</td>
                <td>{{ formatDateMM($emp->StartWorkingDate) }}</td>
                <td>{{ formatDateMM($emp->EndWorkingDate) }}</td>
                <td>{{ $emp->MartialStatus == 1 ? 'ရှိ' : 'မရှိ' }}</td>
                <td>{{ $emp->country->CountryName }}</td>
                <td>{{ $emp->position->PositionName }}</td>
                <td>{{ en2mm($emp->salary) }}</td>
                <td>{{ $emp->LocalAddress }}</td>
                <td>{{ $emp->ForeignAddress }}</td>
                <td>{{ $emp->ApproveLetterNo }}</td>
                <td>{{ formatDateMM($emp->application_head->ApprovedDate) }}</td>
                <td>{{ $emp->StayExtensionTime }}</td>
                <td>{{ formatPeriodMM($emp->departure_date) }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
