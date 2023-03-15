@php
    $total = [
        'proposal' => $items->sum('proposal_total'),
        'amend' => $items->sum('amend_total'),
        'approved' => $items->sum('ImportAmount'),
        'balance' => $items->sum('balance_total'),
    ];
@endphp
<table id="{{ $id ?? '' }}"
    class="{{ $class ?? '' }} machine data-table text-center table row-border table-bordered hover align-middle"
    width="100%">
    <thead class="align-middle">
        <tr>
            <th rowspan="2"><span class="en">No</span><span class="mm">စဉ်</span></th>
            <th rowspan="2"><span class="en">Item Name/HS Code</span><span
                    class="mm">ပစ္စည်းအမည်/HSကုဒ်နံပါတ်</span></th>
            <th rowspan="2"><span class="en">Unit</span><span class="mm">ရေတွက်ပုံ</span></th>
            <th rowspan="2"><span class="en">Country of Origin</span><span
                    class="mm">တင်သွင်းသည့်နိုင်ငံ</span></th>
            <th rowspan="2"><span class="en">Machine Type</span><span class="mm">စက်ပစ္စည်းအမျိုးအစား</span>
            </th>
            <th colspan="3">Proposal</th>
            <th colspan="3">Amend</th>
            <th colspan="2">Approved</th>
            <th colspan="2">Balance</th>

            @unless($profile->freezed)
                <th rowspan="2" width="8%" class="{{ $profile->status == 2 ? 'd-none' : '' }} bg-light"><span
                        class="en">Action</span><span class="mm">လုပ်ဆောင်ချက်</span></th>
            @endunless
        </tr>
        <tr>
            <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span></th>
            <th><span class="en">Unit Price(USD)</span><span class="mm">တစ်ခုချင်းတန်ဖိုး (ဒေါ်လာ)</span></th>
            <th><span class="en">Total Amount</span><span class="mm">စုစုပေါင်းတန်ဖိုး</span></th>

            <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span></th>
            <th><span class="en">Unit Price(USD)</span><span class="mm">တစ်ခုချင်းတန်ဖိုး (ဒေါ်လာ)</span></th>
            <th><span class="en">Total Amount</span><span class="mm">စုစုပေါင်းတန်ဖိုး</span></th>

            <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span></th>
            <th><span class="en">Total Amount</span><span class="mm">စုစုပေါင်းတန်ဖိုး</span></th>

            <th><span class="en">Qty</span><span class="mm">အရေအတွက်</span></th>
            <th><span class="en">Total Amount</span><span class="mm">စုစုပေါင်းတန်ဖိုး</span></th>
        </tr>
    </thead>
    <tbody>
        {{ $slot ?? '' }}
    </tbody>
    <tfoot class="">
        <tr class="bg-light">
            <td colspan="5">Total</td>

            <td></td>
            <td></td>
            <td class="text-nowrap text-center">{{ $total['proposal'] }}</td>

            <td></td>
            <td></td>
            <td class="text-nowrap text-center">{{ $total['amend'] }}</td>

            <td></td>
            <td class="text-nowrap text-center">{{ $total['approved'] }}</td>

            <td></td>
            <td class="text-nowrap text-center">{{ $total['balance'] }}</td>
        </tr>
    </tfoot>
</table>
