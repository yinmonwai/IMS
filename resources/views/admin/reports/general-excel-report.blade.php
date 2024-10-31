<table>
    @if ($report_no == 0)
        <thead>
            <tr>
                <th style="height: 30px;">စဥ်</th>
                @foreach ($headers as $header)
                    @if ($header == '1')
                        <th>ကုမ္ပဏီအမည်</th>
                    @endif
                    @if ($header == '2')
                        <th>ခွင့်ပြုမိန့်/အတည်ပြုမိန့်အမှတ်နှင့် ရက်စွဲ</th>
                    @endif
                    @if ($header == '3')
                        <th>လုပ်ငန်းအမျိုးအစား</th>
                    @endif
                    @if ($header == '4')
                        <th>ရင်းနှီးမြုပ်နှံသည့် အရပ်ဒေသ</th>
                    @endif
                    @if ($header == '5')
                        <th>အလုပ်သမားအမည်</th>
                    @endif
                    @if ($header == '6')
                        <th>နိုင်ငံ</th>
                    @endif
                    @if ($header == '7')
                        <th>လိင်</th>
                    @endif
                    @if ($header == '8')
                        <th>နိုင်ငံကူးလက်မှတ်</th>
                    @endif
                    @if ($header == '9')
                        <th>ရာထူး</th>
                    @endif
                    @if ($header == '10')
                        <th>ခန့်ထားမည့်ကာလ</th>
                    @endif
                     @if ($header == '11')
                        <th>ကော်မရှင်ခွင့်ပြုစာအမှတ်နှင့် ရက်စွဲ</th>
                    @endif

                    @if ($header == '12')
                        <th>ပညာရေး</th>
                    @endif
                    @if ($header == '13')
                        <th>နိုင်ငံကူးလက်မှတ် သက်တမ်း</th>
                    @endif
                    @if ($header == '14')
                        <th>နေထိုင်ခွင့် ကာလ</th>
                    @endif
                    @if ($header == '15')
                        <th>မြန်မာပြည်သို့ရောက်ရှိသည့်နေ့</th>
                    @endif
                    @if ($header == '16')
                        <th>လျှောက်ထားသည့်နေ့</th>
                    @endif
                    @if ($header == '17')
                        <th>အဆိုပြုချက်ပါစာရင်း (ပြည်တွင်း)</th>
                    @endif
                    @if ($header == '18')
                        <th>အဆိုပြုချက်ပါစာရင်း (ပြည်ပ)</th>
                    @endif
                    @if ($header == '19')
                        <th>ခန့်ထားပြီးစာရင်း (ပြည်တွင်း)</th>
                    @endif
                    @if ($header == '20')
                        <th>ခန့်ထားပြီးစာရင်း (ပြည်ပ)</th>
                    @endif
                    @if ($header == '21')
                        <th>လက်ခံသည့်နေ့</th>
                    @endif
                @endforeach
            </tr>
        </thead>
        <tbody>
            @foreach ($data['companies'] as $index=> $row)
            <tr>
                <td>{{ ++$index}}</td>
                @foreach ($headers as $header)
                    @if ($header == '1')
                        <td>{{ $row->companyname }}</td>
                    @endif
                    {{-- @if ($header == '2')

                        <td>{{ $row->PermitNo }} / {{ \Carbon\Carbon::parse($row->PermitDate)->format('d-m-Y') }}</td>

                    @endif --}}
                    @if ($header == '2')
                        <td>
                            {{ en2mm($row->PermitNo) }}

                            {{$row->PermitDate ? '( '.en2mm(DateTime::createFromFormat('Y-m-d',  $row->PermitDate)->format('d-m-Y')).')' : ''}}

                        </td>
                    @endif
                    @if ($header == '3')
                    <td>{{ $row->businessType }},
                            {{ $row->BusinessTypeDes }}
                        <td>{{ $row->LandName }}</td>
                    @endif
                    @if ($header == '5')
                        <td>{{ $row->labourname }}</td>
                    @endif
                    @if ($header == '6')
                        <td>{{ $row->NationalityName }}</td>
                    @endif
                    @if ($header == '7')
                        <td>{{ $row->gender == 0 ? 'Male' : 'Female'}}</td>
                    @endif
                    @if ($header == '8')
                        <td>{{ $row->PassportNo }}</td>
                    @endif
                    @if ($header == '9')
                        <td>{{ $row->PositionName }}</td>
                    @endif
                    @if ($header == '10')
                        <td>
                            {{$row->working_year ? $row->working_year.' နှစ် ' : ''}}
                            {{$row->working_month? $row->working_month.' လ' : ''}}
                        </td>
                    @endif
                    @if ($header == '11')
                        <td>{{ $row->ApprovedLetterNo }} / {{ \Carbon\Carbon::parse($row->approve_date)->format('d-m-y') }}</td>
                    @endif
                    @if ($header == '12')
                        <td>
                            {{$row->edubackground ? $row->edubackground. ', ' : ''}}
                            {{$row->degreeName ? $row->degreeName. ', ' : ''}}
                            {{$row->major ? $row->major. ', ' : ''}}<br>
                            {{$row->certificateNo ? $row->certificateNo. ', ' : ''}}
                            {{$row->InstitutionName  ? $row->InstitutionName : ''}}
                        </td>
                    @endif
                    @if ($header == '13')
                        <td>{{ \Carbon\Carbon::parse($row->PassportExpireDate)->format('d-m-y') }} အထိ</td>
                    @endif
                    @if ($header == '14')
                        <td>{{ \Carbon\Carbon::parse($row->StayExpireDate)->format('d-m-y') }} အထိ</td>
                    @endif
                    @if ($header == '15')
                        <td>{{ Carbon\Carbon::parse($row->ArrivalDate)->format('d-m-y') }}</td>
                    @endif
                    @if ($header == '16')
                        <td>{{ \Carbon\Carbon::parse($row->FirstApplyDate)->format('d-m-y') }}</td>
                    @endif
                    @if ($header == '17')
                    <td>{{ $data['proposal_local_labours'][$row->profile_id]}}</td>
                    @endif
                    @if ($header == '18')
                    <td>{{ $data['proposal_foreign_labours'][$row->profile_id]}}</td>
                    @endif
                    @if ($header == '19')
                    <td>{{ $data['actual_local_labours'][$row->profile_id]}}</td>
                    @endif
                    @if ($header == '20')
                        <td>{{ $data['actual_foreign_labours'][$row->profile_id]}}</td>
                    @endif
                    @if ($header == '21')
                        <td>{{ $row->approve_date ? \Carbon\Carbon::parse($row->approve_date)->format('d-m-y') : '-' }}</td>
                    @endif
                @endforeach
            </tr>
            @endforeach
        </tbody>
    @elseif ($report_no == 1)
        <thead>
            <tr>
                <th colspan="6" style="height: 30px;">{{ $year }} ခုနှစ်၊ {{ $month }} လအတွက် နိုင်ငံခြားသားဝန်ထမ်းခန့်ထားမှုစာရင်း</th>
            </tr>
            <tr>
                <th colspan="2" style="height: 30px;">လျှောက်ထားသည့်အရေအတွက်</th>
                <th colspan="2">ခွင့်ပြုသည့်အရေအတွက်</th>
                <th colspan="2">ခွင့်မပြုသည့်အရေအတွက်</th>
            </tr>
            <tr>
                <th style="height: 30px;">ကုမ္ပဏီ</th>
                <th>လူဦးရေ</th>
                <th>ကုမ္ပဏီ</th>
                <th>လူဦးရေ</th>
                <th>ကုမ္ပဏီ</th>
                <th class="text-center">လူဦးရေ</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td style="height: 30px;">{{ $data['appliedCompanies'] ? $data['appliedCompanies'] : '-'}}</td>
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
                <th colspan="4" style="height: 30px;">{{ $year }} ခုနှစ်၊ {{ $month }} လအတွက် နိုင်ငံခြားသားဝန်ထမ်းခန့်ထားမှုစာရင်း</th>
            </tr>
            <tr>
                <th style="height: 30px;">စဥ်</th>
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
                    <td style="height: 25px;">{{ ++$index }}</td>
                    <td>{{ $row->NationalityName }}</td>
                    <td>{{ $row->count }}</td>
                    <td>{{ number_format($percentage,2) }} %</td>
                </tr>
            @endforeach
        </tbody>
    @else
        <thead>
            <tr>
                <th colspan="4" style="height: 30px;">{{ $year }} ခုနှစ်၊ {{ $month }} လအတွင်း နိုင်ငံခြားသားဝန်ထမ်းခန့်ထားမှုစာရင်း</th>
            </tr>
            <tr>
                <th style="height: 30px;">စဥ်</th>
                <th>ကုမ္ပဏီအမည်</th>
                <th>ခွင့်ပြုမိန့်/ <br>အတည်ပြုမိန့်အမှတ်နှင့်ရက်စွဲ</th>
                <th>ခန့်ထားသူဦးရေ</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($data['mergeCompanyLabours'] as $index => $row)
                <tr>
                    <td style="height: 25px;">{{ ++$index }}</td>
                    <td>{{ $row->CompanyName }}</td>
                    <td>{{ $row->PermitNo }} / {{ $row->PermitDate }}</td>
                    <td>{{ $row->count }}</td>
                </tr>
            @endforeach
        </tbody>
    @endif
</table>
