<div style="margin-top: 80em;margin-bottom: 10px;">
    <span style="margin-left:30px;">Ref: {{ $referenceID }}</span>
    <span style="margin-left: 39em;">ပူးတွဲ</span>
</div>
<table class="tb_price">
    <thead>
        <tr class="tr">
            <th colspan="7"><b>{{ $title ?? ''}}</b></th>
        </tr>
        <tr>
            <th>စဉ်</th>
            <th>{{ $name ?? '' }}</th>
            <th>HS ကုတ်</th>
            <th>ရေတွက်ပုံ</th>
            <th>အရေအတွက်</th>
            <th>တစ်ခုချင်းတန်ဖိုး</th>
            <th>စုစုပေါင်းတန်ဖိုး</th>
            @if ($hasCountry)
                <th>တင်သွင်းသည့်နိုင်ငံ</th>
            @endif
        </tr>
    </thead>
    @foreach ($raws as $val)
        @php
            $sum = $raws->sum($total);
        @endphp
        <tr>
            <td>{{ ++$loop->index }}</td>
            <td>{{ $val->Description }}</td>
            <td> {{ $val->hs_code->code }}</td>
            <td>{{ $val->Unit }}</td>
            <td>{{ $val->$qty }}</td>
            <td>{{ $val->$price }} $</td>
            <td>{{ $val->$total }} $</td>
            @if ($hasCountry)
                <td>{{ $val->country != null ? $val->country->CountryName : '-' }}</td>
            @endif
        </tr>
    @endforeach
    <tr>
        <td colspan="6" style="text-align: center;">စုစုပေါင်းတန်ဖိုး</td>
        <td colspan="1">{{ $sum }} $</td>
    </tr>
</table>
{{-- table under ($application_head->applicationType_id == 12 || $application_head->applicationType_id == 13) --}}
{{-- <table class="tb_price">
        <thead>
            <tr class="tr">
                <th colspan="7"><b>ပြည်ပသို့ပြန်လည်တင်ပို့မည့် {{ $itemName }}စာရင်း</b></th>
            </tr>
            <tr>
                <th>စဉ်</th>
                <th>{{ $itemName }}အမည်</th>
                <th>HS ကုတ်</th>
                <th>ရေတွက်ပုံ</th>
                <th>အရေအတွက်</th>
                <th>တစ်ခုချင်းတန်ဖိုး</th>
                <th>စုစုပေါင်းတန်ဖိုး</th>
            </tr>
        </thead>
        @php
            // $total = 0;
        @endphp
        @foreach ($items as $val)
            @php
                // $total += $val->ReExportAmount;
                $total = $items->sum('ReExportAmount');
            @endphp
            <tr>
                <td>{{ ++$loop->index }}</td>
                <td>{{ $val->Description }}/ {{ $val->code }}</td>
                <td>{{ $val->Unit }}</td>
                <td>{{ $val->ReExportQty }}</td>
                <td>{{ $val->ReExportPrice }} $</td>
                <td>{{ $val->ReExportAmount }} $</td>
            </tr>
        @endforeach
        <tr>
            <td colspan="5" style="text-align: center;">စုစုပေါင်းတန်ဖိုး</td>
            <td colspan="1">{{ $total }} $</td>
        </tr>
    </table> --}}
