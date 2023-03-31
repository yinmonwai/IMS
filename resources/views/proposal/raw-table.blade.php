<table id="{{ $id ?? '' }}"
    class="{{ $class ?? '' }} raw data-table text-center table row-border table-bordered hover align-middle"
    width="100%">
    <thead class="align-middle">
        <tr>
            <th rowspan="2">
                <span class="en">No</span>
                <span class="mm">စဉ်</span>
            </th>
            <th rowspan="2">
                <span class="en">Raw Material Name/HS Code</span>
                <span class="mm">ကုန်ကြမ်းအမည်/HSကုဒ်</span>
            </th>
            <th rowspan="2">
                <span class="en">Item Information</span>
                <span class="mm">ပစ္စည်းနှင့်ပတ်သက်သည့်အချက်အလက်</span>
            </th>
            <th rowspan="2">
                <span class="en">Unit</span>
                <span class="mm">ရေတွက်ပုံ</span>
            </th>
            <th rowspan="2">
                <span class="en">Qty</span>
                <span class="mm">အရေအတွက်</span>
            </th>
            <th rowspan="2">
                <span class="en">Remark</span>
                <span class="mm">မှတ်ချက်</span>
            </th>
            <th class="text-center" colspan="10">
                <span class="en">Qty Amends/Time</span>
                <span class="mm">ပြင်ဆင်ခဲ့သောအရေအတွက်/အကြိမ်</span>
            </th>
            <th rowspan="2">
                <span class="en">Unit Price(USD)</span>
                <span class="mm">တစ်ခုချင်းတန်ဖိုး (ဒေါ်လာ)</span>
            </th>
            <th rowspan="2">
                <span class="en">Total Amount</span>
                <span class="mm">စုစုပေါင်းတန်ဖိုး</span>
            </th>
            <th rowspan="2">
                <span class="en">Country of Origin</span>
                <span class="mm">တင်သွင်းသည့်နိုင်ငံ</span>
            </th>
            <th rowspan="2">
                <span class="en">Tax Exempted or Tax</span>
                <span class="mm">
                    အခွန်ကင်းလွတ် (သို့) အခွန်ပေးဆောင်</span>
            </th>
            <th rowspan="2">
                <span class="en">Imported Qty</span>
                <span class="mm">တင်သွင်းပြီးအရေအတွက်</span>
            </th>
            <th rowspan="2">
                <span class="en">Imported Amount</span>
                <span class="mm">တင်သွင်းပြီးတန်ဖိုး</span>
            </th>
            @unless($profile->freezed)
                <th rowspan="2" width="8%" class="{{ $profile->status == 2 ? 'd-none' : '' }} bg-light">
                    <span class="en">Action</span>
                    <span class="mm">လုပ်ဆောင်ချက်</span>
                </th>
            @endunless
        </tr>
        <tr>
            @foreach (range(1, 10) as $time)
                <th>{{ $time }}</th>
            @endforeach
        </tr>
    </thead>
    <tbody>{{ $slot ?? '' }}</tbody>
    <tfoot class="">
        <tr class="">
            <td class=""></td>
            <td colspan="15"></td>
            <td>Subtotal</td>
            <td class="text-nowrap text-center subtotal"></td>
            <td colspan="4"></td>
            @unless ($profile->freezed)
                <td class="bg-light"></td>
            @endunless
        </tr>
    </tfoot>
</table>
