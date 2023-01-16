<table id="{{ $id }}"
    class="{{ $class ?? '' }} machine data-table text-center table row-border table-bordered hover align-middle"
    width="100%">
    <thead class="align-middle">
        <tr>
            <th><span class="eng">No</span><span class="mm">စဉ်</span></th>
            <th><span class="eng">Item Name/HS Code</span><span class="mm">ပစ္စည်းအမည်</span></th>
            <th><span class="eng">Unit</span><span class="mm"> ရေတွက်ပုံ</span></th>
            <th><span class="eng">Qty</span><span class="mm"> အရေအတွက်</span></th>
            <th><span class="eng">Unit Price in USD</span><span class="mm">
                    တစ်ခုချင်းတန်ဖိုး (ဒေါ်လာ)</span></th>
            <th><span class="eng">Total Amount</span><span class="mm">
                    စုစုပေါင်းတန်ဖိုး</span></th>
            <th><span class="eng">Country of Origin</span><span class="mm">
                    တင်သွင်းသည့်နိုင်ငံ</span></th>
            <th><span class="eng">Machine Type</span><span class="mm">
                    စက်ပစ္စည်းအမျိုးအစား</span></th>
            <th><span class="eng">Imported Qty</span><span class="mm">
                    တင်သွင်းပြီးအရေအတွက်</span></th>
            <th><span class="eng">Imported Amount</span><span class="mm">
                    တင်သွင်းပြီးတန်ဖိုး</span></th>
            <th width="8%" class="{{ $profile->status == 2 ? 'd-none' : '' }}"><span
                    class="eng">Action</span><span class="mm">လုပ်ဆောင်ချက်</span></th>
        </tr>
    </thead>
    <tbody></tbody>
    <tfoot>
        <tr style="display: none;">
            <td style="border-bottom:inherit" colspan="5">Subtotal</td>
            <td style="border-bottom:inherit"></td>
            <td style="border-bottom:inherit" colspan="5"></td>
        </tr>
    </tfoot>
</table>
