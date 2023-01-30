<div id="land" class="tabcontent">
    <div class="container mb-5">
        <h3 class="my-4 text-center"><span class="mm">ရင်းနှီးမြှုပ်နှံသည့်အရပ်ဒေသ(လုပ်ငန်းတည်နေရာ)</span><span
                class="eng">Land Data</span></h3>

        @unless($profile->status == 2)
            <button data-show-modal="landDiv" type="button" class="add btn btn-sm btn-success mb-1">
                <i class="fa fa-plus-circle"></i>
                <span class="mm">အသစ်ထည့်ပါ</span>
                <span class="eng">Add</span>
            </button>
        @endunless
        <table id="landTable" class="table-bordered nowrap table text-center" style="width: 100%; overflow-x: scroll">
            <thead>
                <tr>
                    <td width="10%" rowspan="2" style="text-align:center;font-weight:bold;">
                        <span class="mm">လုပ်ဆောင်ချက်</span>
                        <span class="eng">Action</span>
                    </td>
                    <td colspan="2" style="text-align:center;font-weight:bold">
                        <span class="eng">Period of land grant validity</span>
                        <span class="mm">မြေငှားခွင့်ပြုသည့်ကာလ</span>
                    </td>
                    <td rowspan="2" style="text-align:center;font-weight:bold;">
                        <span class="eng">Detail Address</span>
                        <span class="mm">လိပ်စာအသေးစိတ်</span>
                    </td>
                    <td rowspan="2" style="text-align:center;font-weight:bold;">
                        <span class="eng">Land Area(Acres)</span>
                        <span class="mm">မြေဧရိယာ</span>
                    </td>
                    <td rowspan="2" style="text-align:center;font-weight:bold;">
                        <span class="eng">Lease Price per one year</span>
                        <span class="mm">တစ်နှစ်စာငှားရမ်းမည့်တန်ဖိုး</span>
                    </td>
                    <td rowspan="2" style="text-align:center;font-weight:bold;">
                        <span class="eng">Lease Price per one month</span>
                        <span class="mm">တစ်လစာငှားရမ်းမည့်တန်ဖိုး</span>
                    </td>
                    <td rowspan="2" style="text-align:center;font-weight:bold;">
                        <span class="eng">Currency</span>
                        <span class="mm">ငွေကြေးပုံစံ</span>
                    </td>
                </tr>
                <tr>
                    <td style="text-align:center;font-weight:bold;width:20%">
                        <span class="mm">စတင်သောနေ့</span>
                        <span class="eng">Start Date</span>
                    </td>
                    <td style="text-align:center;font-weight:bold;width:20%">
                        <span class="mm">ပြီးဆုံးသောနေ့</span>
                        <span class="eng">End Date</span>
                    </td>
                </tr>
            </thead>
            <tbody id="landInfo">

            </tbody>
        </table>
        <div id="permitLandDiv" class="row p-3">
            <label>
                <span class="mm">
                    Permit တွင်ဖြည့်စွက်မည့် မြေနေရာ အသေးစိတ်
                    <small class="text-danger">
                        ** မြေကွက်တစ်ကွက်ထက်ပိုပါက မြေကွက်အမှတ်အား အစဉ်လိုက် ပေါင်းရေးပေးပါရန် **
                    </small>
                </span>
                <span class="eng">
                    Detail Information of Place(s) of Investment Project that will be doscribed on the
                    Permit/ Endorsement
                    <small class="text-danger">
                        ** If the place(s) of Investment project is carried out on more than one plot,
                        please describe all the plot numbers in order **
                    </small>
                </span>
            </label>
            <textarea name="permitLand" class="form-control mt-1" {{ $profile->status == 2 ? 'disabled' : '' }}>{{ $profile->permit_land->LandName }}</textarea>
            <span class="mm">
                <small class="text-danger">
                    ဥပမာ။ အမှတ် ၁၅၀၊ ၁၅၄၊ ၁၅၆ မြောင်းတကာစက်မှုဇုန်၊ မှော်ဘီမြို့နယ်၊
                    ရန်ကုန်တိုင်းဒေသကြီး
                </small>
            </span>
            <span class="eng">
                <small class="text-danger">
                    Example။ No. 150, 154, 156 Myaung Ta Kar Industrial Zone, Hmawbi Township, Yangon
                    Region
                </small>
            </span>
        </div>
    </div>
</div>
