<div id="submit" class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
    aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="width: 478px;height: 370px!important">
        <div class="modal-content py-4">
            <div class="modal-body text-center">

                <img src="{{ asset('images/warning.png') }}" alt="" width="100px" height="100px"><br>
                <label style="font-size: 25px;"> <b>Are you sure ?</b> </label> <br>
                <p class="my-4 px-2 fs-4 lh-lg">
                    <span class="mm">
                        လျှောက်ထားသူမှပေးအပ်သည့် ဖြည်သွင်းထားသော အချက်အလက်အားလုံးသည် ပြည်စုံမှန်ကန်မှုရှိကြောင်းသေချာပါသလား
                        <br />
                        Submit လုပ်ပီးပါက ပြင်ဆင်၍ မရတော့ပါ။
                    </span>
                    <span class="en">
                        Is it guaranteed that all the extracted information provided by the applicant is correct?
                        <br />
                        Once submitted, it cannot be modified.
                    </span>
                </p>
                <div class="d-flex gap-3 justify-content-center">
                    <button type="button" class="btn btn-secondary btn-lg" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" form="myForm" name="apply" value="1"
                        class="btn btn-danger btn-lg px-4 bypass-unload">Yes</button>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    $('#submit').on('shown.bs.modal', () => $('[name=btnApprove]').focus())
</script>
