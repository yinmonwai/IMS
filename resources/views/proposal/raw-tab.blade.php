<div id="raw" class="tabcontent">
    <p class="text-danger my-2 text-center">
        <span class="en">** Enter the current raw list which are from the current proposal</span>
        <span class="mm">** ယခုလက်ရှိ အဆိုပြုချက်ပါ ကုန်ကြမ်းပစ္စည်းစာရင်းအား
            ထည့်သွင်းရပါမည်။</span>
    </p>
    <label style="font-weight: bold;"><span class="en">Detail Value of Raw Materials</span><span
            class="mm">ကုန်ကြမ်းပစ္စည်းများ၏ အသေးစိတ်စာရင်း</span></label><br>
    <label class="text-secondary"><span class="en">Foreign Purchase</span><span
            class="mm">ပြည်ပဝယ်ယူမှု</span></label><br><br>
    <button id="rawTable1" type="button"
        class="btn btn-sm btn-success {{ $profile->status == 2 ? 'd-none' : '' }} my-3" data-bs-toggle="modal"
        data-bs-target="#RawModal">
        <i class="fa fa-plus-circle"></i>
        <span class="mm">အသစ်ထည့်ပါ</span><span class="en">Add</span>
    </button>
    <table id="myRawTable1" class="table-bordered display hover cell-border data-table table text-center"
        width="100%">
        <thead style="vertical-align:middle; text-align:center;">
            <tr>
                <th><span class="en">No</span><span class="mm">စဉ်</span></th>
                <th><span class="en">Raw Material Name/HS Code</span><span
                        class="mm">ကုန်ကြမ်းအမည်/HSကုတ်</span></th>
                <th><span class="en">Unit</span><span class="mm"> ရေတွက်ပုံ</span></th>
                <th><span class="en">Qty</span><span class="mm"> အရေအတွက်</span></th>
                <th><span class="en">Unit Price in USD</span><span class="mm">
                        တစ်ခုချင်းတန်ဖိုး (ဒေါ်လာ)</span></th>
                <th><span class="en">Total Amount</span><span class="mm">
                        စုစုပေါင်းတန်ဖိုး</span></th>
                <th><span class="en">Country of Origin</span><span class="mm">
                        တင်သွင်းသည့်နိုင်ငံ</span></th>
                <th><span class="en">Tax incentive or Tax</span><span class="mm">
                        အခွန်ကင်းလွတ် (သို့) အခွန်ပေးဆောင်</span></th>
                <th><span class="en">Import Qty</span><span class="mm">
                        တင်သွင်းပြီးအရေအတွက်</span></th>
                <th><span class="en">Import Amount</span><span class="mm">
                        တင်သွင်းပြီးတန်ဖိုး</span></th>
                <th width="8%" class="{{ $profile->status == 2 ? 'd-none' : '' }}"><span
                        class="en">Action</span><span class="mm">လုပ်ဆောင်ချက်</span></th>
            </tr>
        </thead>

        <tbody id="rawForeign"></tbody>

    </table>
    <br>
    <label class="text-secondary"><span class="en">Local Purchase</span><span
            class="mm">ပြည်တွင်းဝယ်ယူမှု</span></label><br><br>
    <button id="rawTable2" type="button"
        class="btn btn-sm btn-success {{ $profile->status == 2 ? 'd-none' : '' }} my-3" data-bs-toggle="modal"
        data-bs-target="#RawModal">
        <i class="fa fa-plus-circle"></i>
        <span class="mm">အသစ်ထည့်ပါ</span><span class="en">Add</span>
    </button>
    <table id="myRawTable2" class="table-bordered display hover cell-border data-table table text-center"
        width="100%">
        <thead style="vertical-align:middle; text-align:center;">
            <tr>
                <th><span class="en">No</span><span class="mm">စဉ်</span></th>
                <th><span class="en">Raw Material Name/HS Code</span><span
                        class="mm">ကုန်ကြမ်းအမည်/HSကုတ်</span></th>
                <th><span class="en">Unit</span><span class="mm"> ရေတွက်ပုံ</span></th>
                <th><span class="en">Qty</span><span class="mm"> အရေအတွက်</span></th>
                <th><span class="en">Unit Price in USD</span><span class="mm">
                        တစ်ခုချင်းတန်ဖိုး (ဒေါ်လာ)</span></th>
                <th><span class="en">Total Amount</span><span class="mm">
                        စုစုပေါင်းတန်ဖိုး</span></th>
                <th><span class="en">Country of Origin</span><span class="mm">
                        တင်သွင်းသည့်နိုင်ငံ</span></th>
                <th><span class="en">Tax incentive or Tax</span><span class="mm">
                        အခွန်ကင်းလွတ် (သို့) အခွန်ပေးဆောင်</span></th>
                <th><span class="en">Import Qty</span><span class="mm">
                        တင်သွင်းပြီးအရေအတွက်</span></th>
                <th><span class="en">Import Amount</span><span class="mm">
                        တင်သွင်းပြီးတန်ဖိုး</span></th>
                <th width="8%" class="{{ $profile->status == 2 ? 'd-none' : '' }}"><span
                        class="en">Action</span><span class="mm">လုပ်ဆောင်ချက်</span></th>
            </tr>
        </thead>

        <tbody id="rawLocal"></tbody>

    </table>
    <br>
    <span class="badge bg-info my-3 p-2 text-white" style="font-size: 16px;">
        <span class="en">Total Value</span><span class="mm">စုစုပေါင်းတန်ဖိုး</span> - <span
            id="rawTotal"></span> $
    </span>
    <!-- Raw Modal -->
</div>
