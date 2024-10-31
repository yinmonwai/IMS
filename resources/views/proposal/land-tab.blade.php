@extends('proposal')
@section('form')
    <div id="land" class="tabcontent">
        <div class="container mb-5">
            <h3 class="my-4 text-center"><span class="mm">ရင်းနှီးမြှုပ်နှံသည့်အရပ်ဒေသ (လက်ရှိလုပ်ငန်းတည်နေရာ)</span><span
                    class="en">Land Data</span></h3>

            @unless($profile->status == 2)
                <button data-show-modal="landDiv" type="button" class="add btn btn-sm btn-success mb-1">
                    <i class="fa fa-plus-circle"></i>
                    <span class="mm">အသစ်ထည့်ပါ</span>
                    <span class="en">Add</span>
                </button>
            @endunless
            <table id="landTable" class="table-bordered nowrap table text-center" style="width: 100%; overflow-x: scroll">
                <thead>
                    <tr>
                        @unless($profile->freezed)
                            <td width="10%" rowspan="2" style="text-align:center;font-weight:bold;">
                                <span class="mm">လုပ်ဆောင်ချက်</span>
                                <span class="en">Action</span>
                            </td>
                        @endunless
                        <td colspan="2" style="text-align:center;font-weight:bold">
                            <span class="en">Period of land grant validity</span>
                            <span class="mm">မြေငှားခွင့်ပြုသည့်ကာလ</span>
                        </td>
                        <td rowspan="2" style="text-align:center;font-weight:bold;">
                            <span class="en">Detail Address</span>
                            <span class="mm">လိပ်စာအသေးစိတ်</span>
                        </td>
                        <td rowspan="2" style="text-align:center;font-weight:bold;">
                            <span class="en">Land Area(Acres)</span>
                            <span class="mm">မြေဧရိယာ</span>
                        </td>
                        <td rowspan="2" style="text-align:center;font-weight:bold;">
                            <span class="en">Lease Price per one year</span>
                            <span class="mm">တစ်နှစ်စာငှားရမ်းမည့်တန်ဖိုး</span>
                        </td>
                        <td rowspan="2" style="text-align:center;font-weight:bold;">
                            <span class="en">Lease Price per one month</span>
                            <span class="mm">တစ်လစာငှားရမ်းမည့်တန်ဖိုး</span>
                        </td>
                        <td rowspan="2" style="text-align:center;font-weight:bold;">
                            <span class="en">Currency</span>
                            <span class="mm">ငွေကြေးပုံစံ</span>
                        </td>
                    </tr>
                    <tr>
                        <td style="text-align:center;font-weight:bold;width:20%">
                            <span class="mm">စတင်သောနေ့</span>
                            <span class="en">Start Date</span>
                        </td>
                        <td style="text-align:center;font-weight:bold;width:20%">
                            <span class="mm">ပြီးဆုံးသောနေ့</span>
                            <span class="en">End Date</span>
                        </td>
                    </tr>
                </thead>
                <tbody id="landInfo">

                </tbody>
            </table>
            <label class='text-danger form-label'>
                <span class="mm">မြန်မာနိုင်ငံတစ်ဝန်းလုံး ဟုတ်/မဟုတ်</span>
                <span class="en">All over Myanmar yes/no? </span>
            </label>
            <div class="d-flex gap-2">
                <div class="form-check form-check-inline">
                    <input id="whole_myn_yes_input" type="radio" class="form-check-input" name="is_whole_myanmar"
                        value="1" @checked($profile->permit_land->is_whole_myanmar) @disabled($profile->freezed)>
                    <label class="form-check-label text-dark" for="whole_myn_yes_input">Yes</label>
                </div>
                <div class="form-check form-check-inline">
                    <input id="whole_myn_no_input" type="radio" class="form-check-input" name="is_whole_myanmar"
                        value="0" @checked(!$profile->permit_land->is_whole_myanmar) @disabled($profile->freezed)>
                    <label class="form-check-label text-dark" for="whole_myn_no_input">
                        No
                    </label>
                </div>
            </div>
            <div id="permitLandDiv" class="row p-3" @class(['d-none' => $profile->permit_land->is_whole_myanmar])>
                <label>
                    <span class="mm">
                        ရင်းနှီးမြှုပ်နှံမှုပြုလုပ်သည့် အရပ်ဒေသ မြေနေရာ အသေးစိတ်(မြန်မာဘာသာဖြင့်ထည့်သွင်းရန်)
                        <small class="text-danger">
                            ** မြေကွက်တစ်ကွက်ထက်ပိုပါက မြေကွက်အမှတ်အား အစဉ်လိုက် ပေါင်းရေးပေးပါရန် **
                        </small>
                    </span>
                    <span class="en">
                        Detail Information of Place(s) of Investment Project that will be described on the
                        Permit/ Endorsement(Please Fill with Myanmar Language)<br>
                        <small class="text-danger">
                            ** If the place(s) of Investment project is carried out on more than one plot,
                            please describe all the plot numbers in order **
                        </small>
                    </span>
                </label>
                <textarea name="permitLand" id="permit_land_name" class="form-control mt-1" {{ $profile->status == 2 ? 'disabled' : '' }}>{{ $profile->permit_land->LandName }}</textarea>
                <span class="mm">
                    <small class="text-danger">
                        ဥပမာ။ အမှတ် ၁၅၀၊ ၁၅၄၊ ၁၅၆ မြောင်းတကာစက်မှုဇုန်၊ မှော်ဘီမြို့နယ်၊
                        ရန်ကုန်တိုင်းဒေသကြီး
                    </small>
                </span>
                <span class="en">
                    <small class="text-danger">
                        Example။ No. 150, 154, 156 Myaung Ta Kar Industrial Zone, Hmawbi Township, Yangon
                        Region
                    </small>
                </span>
            </div>
            <div class="container mt-3" hidden id="land_alert_div">
                <div class="alert alert-warning alert-dismissible fade show" role="alert">
                  <strong id="del_land_msg"></strong>
                  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">
                  </button>
                </div>
            </div>
                @php
                    $land_lease_att = App\Models\ProfileAttatchment::where('profile_id', auth()->user()->profile->id)->where('profile_attach_description_id', 28)->first();
                    // $land_increase_decrease_att = App\Models\ProfileAttatchment::where('profile_id', auth()->user()->profile->id)->where('profile_attach_description_id', 43)->first();
                    // $land_evidence_att = App\Models\ProfileAttatchment::where('profile_id', auth()->user()->profile->id)->where('profile_attach_description_id', 2)->first();
                @endphp
                <div class="row gap-2 mt-2" id="land_lease_agreement_attach">
                    <x-file class="col" :item="$files->pull('land_lease_agreement_attach')" />
                </div>
                @if ($land_lease_att && !$profile->freezed)
                    <button class="btn btn-danger mt-2" id="land_lease_agreement_attach_del" type="button" onclick="delete_land_att({{auth()->user()->profile->id}}, 'land_lease_agreement_attach', 'land_lease_agreement_attach_del')">Delete</button>
                @endif
                <div class="row gap-2 mt-2">
                    <x-files class="col" :item="$files->pull('land_increase_decrease_approve_attach')" />
                    <x-files class="col" :item="$files->pull('land_evidence_attach')" />
                </div>
                {{-- <div class="row gap-2 mt-2" id="land_increase_decrease_approve_attach">
                    <x-file class="col" :item="$files->pull('land_increase_decrease_approve_attach')" />
                </div>
                @if ($land_increase_decrease_att)
                    <button class="btn btn-danger mt-2" id="land_increase_decrease_approve_attach_del" type="button" onclick="delete_land_att({{auth()->user()->profile->id}}, 'land_increase_decrease_approve_attach', 'land_increase_decrease_approve_attach_del')">Delete</button>
                @endif
                <div class="row gap-2 mt-2" id="land_evidence_attach">
                    <x-file class="col" :item="$files->pull('land_evidence_attach')" />
                </div>
                @if ($land_evidence_att)
                    <button class="btn btn-danger mt-2" id="land_evidence_attach_del" type="button" onclick="delete_land_att({{auth()->user()->profile->id}}, 'land_evidence_attach', 'land_evidence_attach_del')">Delete</button>
                @endif --}}
            </div>
        </div>
    </div>
@endsection
@push('modal')
    @include('proposal.land-modal')
    @include('proposal.land-rent-modal')
    @include('proposal.land-area-modal')
    @include('proposal.land-building-modal')
@endpush
@push('scripts')
    <script src="{{ mix('js/customJSFiles/profile/land.js') }}"></script>
    <script src="{{ mix('js/customJSFiles/profile/landRent.js') }}"></script>
    <script src="{{ mix('js/customJSFiles/profile/landAera.js') }}"></script>
    <script src="{{ mix('js/customJSFiles/profile/buildingInformation.js') }}"></script>
    <script>
        $(document).ready(function() {
            $(".loanAttach").hide();
            $('.landCompany').hide();
            $('.landGov').hide();
            $('.landContact').show();
            //land data
            $('.landOwnerType').change(function(e) {
                e.preventDefault();
                var select = $(this).val();
                if (select == '1') {
                    $('.landCompany').hide();
                    $('.landCompany').find("input").val("");
                    $('.landGov').hide();
                    $('.landGov').find("input").val("");
                    $('.landContact').show();
                    $('.landContact').find("input").val("");
                    $('.landIndividaul').show();
                } else if (select == '2') {
                    $('.landCompany').show();
                    $('.landGov').hide();
                    $('.landGov').find("input").val("");
                    $('.landIndividaul').find("input").val("");
                    $('.landContact').show();
                    $('.landContact').find("input").val("");
                    $('.landIndividaul').hide();
                } else {
                    $('.landCompany').hide();
                    $('.landCompany').find("input").val("");
                    $('.landGov').show();
                    $('.landContact').show();
                    $('.landContact').find("input").val("");
                    $('.landIndividaul').hide();
                    $('.landIndividaul').find("input").val("");
                }
            });

            $(document).on('change', 'input[type=radio][name="is_whole_myanmar"]:checked', function() {
                const value = Boolean(+this.value);
                $('#permitLandDiv').toggleClass('d-none', value).find('input, select, textarea').prop('disabled', freezed || value)
                $('#permitLandDiv').find('input[type=radio]').trigger('change')
            })
            $('input[type=radio][name="is_whole_myanmar"]').trigger('change');

        });
    </script>
    <script>
        function calculateLandLeasePeriod() {

            // var year = parseInt(document.getElementById('leasePeriod_year').value);
            // var month = parseInt(document.getElementById('leasePeriod_month').value);
            // var noOfmonths = (year*12) + month;
            // dt = new Date(document.getElementById('capitalFrom').value);
            // dt.setMonth( dt.getMonth() + noOfmonths);
            // dt.setDate(dt.getDate() - 1)
            // console.log(dt);
            // $('#capitalTo').val(dt.toISOString().split('T')[0]);

            var year = parseInt($('#leasePeriod_year').val()) || 0;
            var month = parseInt($('#leasePeriod_month').val()) || 0;
            var day = parseInt($('#leasePeriod_date').val()) || 0;

            if (year || month || day) {
                var noOfmonths = (year * 12) + month;
                dt = new Date($('#landRentFrom').val());
                // console.log(dt.getDate(), dt.getMonth(), dt.getFullYear());

                dt.setMonth(dt.getMonth() + noOfmonths);
                dt.setDate(dt.getDate() + day);
                dt.setDate(dt.getDate() - 1);
                var land_endDate = dt.toISOString().split('T')[0];
                $('#landRentTo').val(land_endDate);
            } else {
                $('#landRentTo').val("");
            }

            // var fromDate = document.getElementById('landRentFrom').value;
            // var toDate = document.getElementById('landRentTo').value;

            // try {
            // 	var result = getDateDifference(new Date(fromDate), new Date(toDate));
            // 	var period = '';
            // 	if(result.years != 0){
            // 		period = period.concat(uniConvert(result.years)+'နှစ် ');
            // 	}
            // 	if(result.months != 0){
            // 		period = period.concat(uniConvert(result.months)+'လ ');
            // 	}
            // 	$("#leasePeriod").val(period);

            // } catch (e) {
            // 	console.error(e);
            // }
        }
        // function calculateInvPeriod() {

        // 	var fromDate = document.getElementById('investmentStartDate').value;
        // 	var toDate = document.getElementById('investmentEndDate').value;

        // 	try {
        // 		var result = getDateDifference(new Date(fromDate), new Date(toDate));
        // 		var period = '';
        // 		if(result.years != 0){
        // 			period = period.concat(uniConvert(result.years)+'နှစ် ');
        // 		}
        // 		if(result.months != 0){
        // 			period = period.concat(uniConvert(result.months)+'လ ');
        // 		}
        // 		if(result.days != 0){
        // 			period = period.concat(uniConvert(result.days)+'ရက်');
        // 		}
        // 		$("#invPeriod").val(period);

        // 	} catch (e) {
        // 		console.error(e);
        // 	}
        // }

        function getDateDifference(startDate, endDate) {
            if (startDate > endDate) {
                console.log('Start date must be before end date');
                return null;
            }
            var startYear = startDate.getFullYear();
            var startMonth = startDate.getMonth();
            var startDay = startDate.getDate();

            var endYear = endDate.getFullYear();
            var endMonth = endDate.getMonth();
            var endDay = endDate.getDate();

            // We calculate February based on end year as it might be a leep year which might influence the number of days.
            var february = (endYear % 4 == 0 && endYear % 100 != 0) || endYear % 400 == 0 ? 29 : 28;
            var daysOfMonth = [31, february, 31, 30, 31, 30, 31, 31, 30, 31, 30, 31];

            var startDateNotPassedInEndYear = (endMonth < startMonth) || endMonth == startMonth && endDay < startDay;
            var years = endYear - startYear - (startDateNotPassedInEndYear ? 1 : 0);

            var months = (12 + endMonth - startMonth - (endDay < startDay ? 1 : 0)) % 12;

            // (12 + ...) % 12 makes sure index is always between 0 and 11
            var days = startDay <= endDay ? endDay - startDay : daysOfMonth[(12 + endMonth - 1) % 12] - startDay + endDay;

            return {
                years: years,
                months: months,
                days: days
            };
        }

        function delete_land_att(id, attach, ele){
            $.ajax({
                method: 'DELETE',
                url: 'land_attach_del/',
                data: {profile_id : id, tag_name: attach},
                success: function (res){
                    $('#land_alert_div').removeAttr('hidden');
                    $('#del_land_msg').html(res.message);
                    $(`#${ele}`).attr('hidden', true);
                    $(`#${attach}`).find('a').attr('hidden', true);
                },
                error: function(error){
                    console.log(error);
                }
            });
        }
    </script>
@endpush
