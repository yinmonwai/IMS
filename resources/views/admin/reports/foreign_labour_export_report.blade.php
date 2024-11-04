<table>
    <thead>
        <tr>
            <th>စဉ်</th>
            <th>ခန့်အပ်ပြီး၀န်ထမ်းအမည်</th>
            <th>နိုင်ငံသား</th>
            <th>ခန့်အပ်ထားသည့်ရာထူး</th>
            <th>ခန့်အပ်ထားသည့်ကာလ/နေထိုင်ခွင့်သက်တမ်းတိုး</th>
            <th>ကော်မရှင်ခွင့်ပြုစာအမှတ်/ရက်စွဲ</th>
        </tr>
    </thead>
    <tbody>
        @php
            $i = 1;
        @endphp
        @foreach ($appointed as $key => $app)
            <tr>
                <td>{{ en2mm($i++) }}</td>
                <td>{{ $appointed[$key]['LabourName'] }}</td>
                <td>{{ $appointed[$key]['NationalityName'] }}</td>
                <td>{{ formatDateMM($appointed[$key]['StartWorkingDate']).'မှ'.formatDateMM($appointed[$key]['EndWorkingDate']).' အထိ / ('. en2mm($appointed[$key]['StayExtensionMM']).')'}}</td>
                <td>{{ en2mm($appointed[$key]['ApproveLetterNo']).' / '.formatDateMM($appointed[$key]['ApproveDate']) }}</td>
            </tr>
        @endforeach
        @foreach ($headAppointed as $headKey => $app)
            <tr>
                <td>{{ en2mm($i++) }}</td>
                <td>{{ $headAppointed[$headKey]['LabourName'] }}</td>
                <td>{{ $headAppointed[$headKey]['NationalityName'] }}</td>
                <td>{{ formatDateMM($headAppointed[$headKey]['StartWorkingDate']).'မှ'.formatDateMM($headAppointed[$headKey]['EndWorkingDate']).' အထိ / ('. en2mm($headAppointed[$headKey]['StayExtensionMM']).')'}}</td>
                <td>{{ en2mm($headAppointed[$headKey]['ApproveLetterNo']).' / '.formatDateMM($headAppointed[$headKey]['ApproveDate']) }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
