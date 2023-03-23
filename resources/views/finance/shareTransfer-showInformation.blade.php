{{-- share holder information show// unuse --}}
<div class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" id="shareholderDetail" tabindex="-1" aria-labelledby="exampleModalLabel"
aria-hidden="true">
<div class="modal-dialog modal-lg">
    <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel"><span class="mm"> အစုရှယ်ယာရှင် ၏
                    အချက်အလက်များ</span><span class="en"> Shareholder Information</span></h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body ">
            <div class="row first_shareHolder">


            </div>
            <div class="row second_shareHolder  mt-3">

            </div>
            <div class="row third_shareHolder  mt-3">

            </div>
            <div class="row mt-3">
                <div class="col-6">
                    <fieldset class="form-group">
                        <label><span class="mm">အရေအတွက်</span><span class="en">Number of
                                Share</span></label>
                        <input type="number" id="shareQty" class="form-control  mt-2">
                    </fieldset>
                </div>

                <div class="col-6">
                    <fieldset class="form-group">
                        <label><span class="mm">ရှယ်ယာအချိုး</span><span class="en">Share Ratio
                            </span></label>
                        <input type="number" id="shareRatio" class="form-control   mt-2">
                    </fieldset>
                </div>
            </div>
            <div class="row mt-3">
                <div class="col-4">
                    <fieldset class="form-group">
                        <label><span class="mm">တစ်စုနှုန်းထား</span><span class="en">Share issued
                                price</span></label>
                        <input type="text" class="form-control   mt-2" id="shareRate">
                </div>
                <div class="col-4">
                    <fieldset class="form-group">
                        <label><span class="mm">စုစုပေါင်းတန်ဖိုး</span><span class="en">Total
                                Amount</span></label>
                        <input type="text" class="form-control  mt-2" id="shareTotal">
                    </fieldset>
                </div>
                <div class="col-4">
                    <label><span class="mm"> ငွေကြေးပုံစံ </span><span class="en"> Currency</span></label>
                    <select class="form-control mt-2" name="currency" id="currency">
                        <option value="">Select</option>
                        @foreach ($currencies as $result)
                            <option value="{{ $result->id }}">{{ $result->type }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div id="ultimate_shareholder">
                <div class="row mt-3">
                    <div class="col-12 mt-3">
                        <fieldset class="form-group">
                            <h5>
                                <span class="mm">အဆင့်အမြင့်ဆုံး ရင်းနှီးမြှုပ်နှံသူ အချက်အလက်</span>
                                <span class="en">Ultimate Investor's Information</span>
                            </h5>
                            <hr style="color: green;" />
                        </fieldset>
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col-6 mt-3">
                        <fieldset class="form-group">
                            <label class="required"><span class="mm">အဆင့်အမြင့်ဆုံးရင်းနှီးမြှုပ်နှံသူအမည်</span><span class="en">Ultimate Investor Name</span></label>
                            <input id="ultiInvest" type="text" class="form-control ultiInvest" name="ultiInvest">
                        </fieldset>
                    </div>
                    <div class="col-6 mt-3">
                        <fieldset class="form-group">
                            <label class="required"><span class="mm">အဆင့်အမြင့်ဆုံးရင်းနှီးမြှုပ်နှံသူနိုင်ငံ</span><span class="en">Ultmate Investor Country</span></label>
                            <select id="ultiCountry" class="form-control ultiCountry1" name="ultiCountry">
                                <option value="">Select</option>
                                @foreach ($countries as $result)
                                    <option value="{{ $result->id }}">{{ $result->CountryName }}</option>
                                @endforeach
                            </select>
                        </fieldset>
                    </div>
                </div>
            </div>
            <div class="row mt-3">
                <div class="col-12 mt-3">
                    <fieldset class="form-group">
                        <h5>
                            <span class="mm">အစုရှယ်ယာရှင်၏ ရင်းနှီးမြှုပ်နှံမှု ထည့်ဝင်မှု စာရင်း</span>
                            <span class="en">List of shareholder's investment contributions</span>
                        </h5>
                        <hr style="color: green;" />
                    </fieldset>
                </div>
            </div>
            <div class="row mt-3">
                <div class="col-4 mt-3">
                    <fieldset class="form-group totalForm">
                        <label><span class="mm">ငွေသားထည့်ဝင်မှု</span><span class="en">In
                                Cash</span></label>
                        <input id="incash" type="number" class="form-control amout" name="incash">
                    </fieldset>
                </div>
                <div class="col-4 mt-3">
                    <fieldset class="form-group totalForm">
                        <label><span class="mm">ငွေ​သားမဟုတ်သည့် ထည့်ဝင်မှု</span><span class="en">In
                                Kind</span></label>
                        <input id="inkind" type="number" class="form-control amout" name="inkind">
                    </fieldset>
                </div>
                <div class="col-4 mt-3">
                    <fieldset class="form-group totalForm">
                        <label><span class="mm">ချေး​ငွေထည့်ဝင်မှု</span><span
                                class="en">Loan</span></label>
                        <input id="loan" type="number" class="form-control amout" name="loan">
                    </fieldset>
                </div>
            </div>
            <div class="row mt-3">
                <div class="col-4 mt-3">
                    <fieldset class="form-group">
                        <label><span class="mm">စုစု​ပေါင်းရင်းနှီးမြှုပ်နှံ​ငွေ</span><span
                                class="en">Total Currency</span></label>
                        <input id="ckltotal2" class="form-control total" type="number" name="ckltotal">
                    </fieldset>
                </div>
                <div class="col-4 mt-2">
                    <fieldset class="form-group">
                        <label><span class="mm">ငွေကြေးပုံစံ</span><span class="en">Currency
                            </span></label>
                        <select id="currency2_id" class="form-control currency mt-2" name="currency">
                            <option value="">Select</option>
                            @foreach ($currencies as $result)
                                <option value="{{ $result->id }}">{{ $result->type }}</option>
                            @endforeach
                        </select>
                    </fieldset>
                </div>
                <div class="col-4 mt-3">
                    <fieldset class="form-group">
                        <label><span class="mm">စုစု​ပေါင်းရင်းနှီးမြှုပ်နှံ​မှု(%)</span><span
                                class="en">Total %</span></label>
                        <input id="totalpercent" type="number" class="form-control total" name="totalpercent">
                    </fieldset>
                </div>
                <div class="mt-2">
                    <p id="overText" class="float-end text-danger" style="font-size: 0.8rem;"></p>
                </div>
            </div>


        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        </div>
    </div>
</div>
</div>
<script>
    // $(document).ready(function(){
        // this click function is under amendFormofInvest.js
    //     $(document).on("click", ".edit_investmentCom", function (e) {
    //         e.preventDefault();
    //         var shareholder_id = $(this).val();
    //         // console.log(shareholder_id);
    //         $.ajax({
    //             type: "GET",
    //             url: investComDetail,
    //             data: { sharholderID: shareholder_id },
    //             dataType: "json",
    //             success: function (response) {
    //                 let first_shareHolder = "";
    //                 let second_shareHolder = "";
    //                 let third_shareHolder = "";
    //                 if (response.status == 404) {
    //                     $("#success_message").html("");
    //                     $("#success_message").addClass("alert alert-danger");
    //                     $("#success_message").text(response.message);
    //                 } else {
    //                     $("#shareQty").val(response.shareholder.qty);
    //                     $("#shareRate").val(response.shareholder.rate);
    //                     $("#shareRatio").val(response.shareholder.ratio);
    //                     $("#shareTotal").val(response.shareholder.total);
    //                     $("#currency").val(response.shareholder.currency_id);
    //                     $("#ultiInvest").val(response.shareholder.ultiInvest);
    //                     $("#ultiCountry").val(response.shareholder.ultiCountry);
    //                     $("#incash").val(response.shareholder.incash);
    //                     $("#inkind").val(response.shareholder.inkind);
    //                     $("#loan").val(response.shareholder.loan);
    //                     $("#ckltotal2").val(response.shareholder.ckltotal);
    //                     $("#currency2_id").val(response.shareholder.currency2_id);
    //                     $("#totalpercent").val(response.shareholder.totalpercent);
    //                     var nationName = "";
    //                     for (var i = 0; i < nationality.length; i++) {
    //                         if (
    //                             response.shareholder.nationality_id ==
    //                             nationality[i]["id"]
    //                         ) {
    //                             nationName = nationality[i]["NationalityName"];
    //                             break;
    //                         }
    //                     }
    //                     var countryName = "";
    //                     for (var i = 0; i < country.length; i++) {
    //                         if (
    //                             response.shareholder.country_id == country[i]["id"]
    //                         ) {
    //                             countryName = country[i]["CountryName"];
    //                             break;
    //                         }
    //                     }

    //                     first_shareHolder += ` <div class="col-6 form-group ">
    //                                                         <fieldset class="form-group">
    //                                                             <label >
    //                                                                 <span class="mm">အဖွဲ့အစည်း အမျိုးအစား</span>
    //                                                                 <span class="en">Organization Type</span>
    //                                                             </label>
    //                                                             <select class="form-control">
    //                                                                 <option value="">${response.shareholder.type}</option>
    //                                                             </select>
    //                                                         </fieldset>
    //                                                 </div>`;
    //                     if (response.shareholder.name != null) {
    //                         first_shareHolder += ` <div class="col-6 form-group" >
    //                                                     <fieldset class="form-group">
    //                                                         <label >
    //                                                             <span class="mm">အမည်</span>
    //                                                             <span class="en">Name</span>
    //                                                         </label>
    //                                                         <input type="text"  class="form-control" value="${response.shareholder.name}">
    //                                                     </fieldset>
    //                                                 </div>`;
    //                     } else if (response.shareholder.CompanyName != null) {
    //                         first_shareHolder += `    <div class="col-6 form-group " >
    //                                                         <fieldset class="form-group">
    //                                                             <label >
    //                                                                 <span class="mm">ကုမ္ပဏီအမည်</span>
    //                                                                 <span class="en">Company Name</span>
    //                                                             </label>
    //                                                             <input type="text"  class="form-control " value="${response.shareholder.CompanyName}">
    //                                                         </fieldset>
    //                                                     </div>
    //                                                     `;

    //                         third_shareHolder += `<div class="col-4 form-group " >
    //                                                         <fieldset class="form-group">
    //                                                             <label >
    //                                                                 <span class="mm">ကုမ္ပဏီမှတ်ပုံတင်အမှတ်</span>
    //                                                                 <span class="en">Registration Number</span>
    //                                                             </label>
    //                                                             <input type="text" class="form-control " value="${response.shareholder.CompanyRegistrationNo}">
    //                                                         </fieldset>
    //                                                 </div>
    //                                                 <div class="col-4 form-group " >
    //                                                         <fieldset class="form-group">
    //                                                             <label >
    //                                                                 <span class="mm">ကုမ္ပဏီမှတ်ပုံတင်ရသည့်ရက်စွဲ</span>
    //                                                                 <span class="en">Company Registration Date</span>
    //                                                             </label>
    //                                                             <input type="text" class="form-control " value="${response.shareholder.CompanyRegistrationDate}">
    //                                                         </fieldset>
    //                                                 </div>
    //                                                 <div class="col-4 form-group ">
    //                                                         <fieldset class="form-group">
    //                                                             <label >
    //                                                                 <span class="mm"> နိုင်ငံ</span>
    //                                                                 <span class="en"> Country</span>
    //                                                             </label>
    //                                                             <select class="form-control">
    //                                                                 <option value="">${countryName}</option>
    //                                                             </select>
    //                                                         </fieldset>
    //                                                 </div>`;
    //                     } else if (response.shareholder.GovernmentName != null) {
    //                         first_shareHolder += `<div class="col-6 form-group ">
    //                                                             <fieldset class="form-group">
    //                                                                 <label >
    //                                                                     <span class="mm">အစိုးရဌာနအမည်</span>
    //                                                                     <span class="en">Government Department/Organization</span>
    //                                                                 </label>
    //                                                                 <input type="text"  class="form-control" value="${response.shareholder.GovernmentName}">
    //                                                             </fieldset>
    //                                                 </div>`;
    //                     }

    //                     if (response.shareholder.name != null) {
    //                         second_shareHolder = `<div class="col-6 form-group ">
    //                                                         <fieldset class="form-group">
    //                                                             <label >
    //                                                                 <span class="mm"> နိုင်ငံသား </span>
    //                                                                 <span class="en">Nationality</span>
    //                                                             </label>
    //                                                             <select class="form-control">
    //                                                                 <option value="">${nationName}</option>
    //                                                             </select>
    //                                                         </fieldset>
    //                                                     </div>
    //                                                     <div class="col-6 form-group">
    //                                                         <fieldset class="form-group">
    //                                                             <label >
    //                                                                 <span class="mm"> နိုင်ငံကူးလက်မှတ်အမှတ်</span>
    //                                                                 <span class="en">NRC No./Passport No.</span>
    //                                                             </label>
    //                                                             <input type="text"  class="form-control" value="${response.shareholder.passport}">
    //                                                         </fieldset>
    //                                                     </div>`;
    //                     } else if (response.shareholder.GovernmentName != null) {
    //                         second_shareHolder = ` <div class="col-12 mt-3">
    //                                                             <fieldset class="form-group">
    //                                                                 <label >
    //                                                                     <span class="mm">နေရပ်လိပ်စာအသေးစိတ် (အမှတ်၊ လမ်း၊ ရပ်ကွက်၊ မြို့နယ်၊ မြို့၊ နိုင်ငံ)</span>
    //                                                                     <span class="en">Detail Address</span>
    //                                                                 </label> <b class="text-danger">*</b>
    //                                                                 <br/>
    //                                                                 <textarea class="form-control" >${response.shareholder.GovernmentAddress}</textarea>
    //                                                             </fieldset>
    //                                                         </div>`;
    //                     }
    //                     $(".first_shareHolder").html(first_shareHolder);
    //                     $(".second_shareHolder").html(second_shareHolder);
    //                     $(".third_shareHolder").html(third_shareHolder);
    //                 }
    //             },
    //             error: function (response) {
    //                 console.log(response);
    //             },
    //         });
    //     });
    // });
</script>
