<div id="submit" class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
    aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="width: 478px;height: 370px!important">
        <div class="modal-content">
            <div class="modal-body text-center">

                <img src="{{ asset('images/warning.png') }}" alt="" width="100px" height="100px"><br>
                <label style="font-size: 25px;"> <b>Are you sure ?</b> </label> <br>
                <p class="my-4 px-2 fs-4 lh-lg">
                    <span class="mm">
                        လျှောက်ထားသူမှပေးအပ်သည့် ဖြည်သွင်းထားသော အချက်အလက်အားလုံးသည် မှန်ကန်မှုရှိကြောင်းအာမခံပါသလား
                        <br />
                        Submit လုပ်ပီးပါက ပြင်ဆင်၍ မရတော့ပါ။
                    </span>
                    <span class="en">
                        [en]
                        လျှောက်ထားသူမှပေးအပ်သည့် ဖြည်သွင်းထားသော အချက်အလက်အားလုံးသည် မှန်ကန်မှုရှိကြောင်းအာမခံပါသလား
                        <br />
                        Submit လုပ်ပီးပါက ပြင်ဆင်၍ မရတော့ပါ။
                    </span>
                </p>
                <div>
                    <button type="button" class="btn btn-secondary btn-lg me-3" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" form="myForm" name="btnApprove" value="1" class="btn btn-lg"
                        style="color: white;background-color:  orangered">Yes</button>
                </div>
            </div>
        </div>
    </div>
</div>
