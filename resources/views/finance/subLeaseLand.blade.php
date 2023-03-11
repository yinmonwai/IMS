@php
    $subLeaseLandDetail = Request::route()->getName() === 'subLeaseLandDetail';
@endphp
@extends('layouts.customLayout')
@section('navbar')
    <x-navbar />
@endsection


@section('content')
    <style>
        .tabcontent {
            padding: 16px 22px;
            border: 1px solid;
            border-width: 2px;
            border-color: #eae5e5;
        }

        <blade media|%20screen%20and%20(min-width%3A%20676px)%20%7B%0D>.modal-dialog {
            max-width: 700px;
            /* New width for default modal */
        }
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        /* Zebra striping */
        tr:nth-of-type(odd) {
            background: #eee;
        }

        th {
            color: black;
            font-weight: bold;
        }

        table.dataTable thead th,
        table.dataTable thead td {
            padding: 10px 18px;
            border-bottom: 1px solid #eae5e5;
        }

        table.dataTable tfoot td {
            padding: 10px 18px 6px 18px;
            border-top: 1px solid #eae5e5;
        }
    </style>

    <span class="en"></span><span class="mm"></span>

    <div class="container">
        <div class="mb-5 tabcontent">
            <p style="font-weight:bold; text-align: right;"><span class="en">Form 15</span><span class="mm">ပုံစံ
                    (၁၅)</span></p>
            <h3 style="text-align:center;font-size:1.2rem;font-weight: bold;"><span class="en">Letter of Notification for
                    Sub-lease Land or Buildings</span><span class="mm">မြေ / အဆောက်အအုံအား တဆင့်ငှားရမ်းထားကြောင်း
                    အကြောင်းကြားခြင်း</span></h3>
            <div class="mb-2">
                <p class="my-5 "><span class="mm">သို့</span><span class="en">To </span> <strong> <br /><br />
                        &nbsp; &nbsp; &nbsp; &nbsp;<span class="mm "> ဥက္ကဋ္ဌ</span> <span class="en">Chairman
                        </span> <br /> &nbsp; &nbsp; &nbsp; &nbsp;<span class="en"> Myanmar Investment
                            Commission</span><span class="mm ">မြန်မာနိုင်ငံရင်းနှီးမြှုပ်နှံကော်မရှင်</span> </strong>
                </p>
                <p class="mt-4 "><span class="en mr-5">Subject:</span><span class="mm mr-5">အကြောင်းအရာ။</span>
                    <span class="en"><b>Sub-lease Land or Building</b></span>
                    <span class="mm"><b>မြေကိုတစ်ဆင့်ပြန်လည်ငှားရမ်းခွင့်ပြုပါရန် တင်ပြခြင်း</b></span>
                </p>
                <p class="mt-3 fst-italic en">We do hereby here notify for sub-lease or buildings to carry out the
                    investment activities with the following information according to the Myanamar Investment Rules 135:</p>
                <p class="mt-3 fst-italic mm">မြေ၊ အဆောက်အအုံအား တစ်ဆင့်ပြန်လည်ငှားရမ်းထားပါကြောင်း အောက်ပါအချက်အလက်များကို
                    ဖော်ပြ၍ မြန်မာနိုင်ငံရင်းနှီးမြှုပ်နှံမှုနည်းဥပဒေ ၁၃၅ နှင့်အညီ အကြောင်းကြားအပ်ပါသည်-</p>
            </div>
            <form action="{{ route('submitSubLeaseLand') }}" method="post" enctype="multipart/formdata">
                @csrf
                <div class="tabcontent my-2">
                    <p class="text-danger required"><span class="en">Please choose sub-lease land address. </span><span
                            class="mm">တစ်ဆင့်ပြန်လည်ငှားရမ်းမည့် မြေကွက်အား ရွေးချယ်ပါ။ </span></p>
                    <select class="form-control form-select" name="land" id="land_id">
                        <option value="">Select</option>
                        @foreach ($lands as $val)
                            <option value="{{ $val->id }}">{{ $val->DetailAddress }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="tabcontent mt-2">
                    <p style="font-weight:bold;"><span class="en">Investor who make sub-lease land or
                            buildings</span><span class="mm">တစ်ဆင့်ငှားရမ်းထားသည့် ရင်းနှီးမြုပ်နှံသူအမည်</span></p>
                    <div class="row my-2">
                        <div class="col-md-6">
                            <label class="required" for=""><span class="en">Name </span><span class="mm">အမည် </span></label>
                            <input type="text" class="form-control mt-1" name="name" required
                                value="{{ $subLeaseLandDetail ? $subLand->name : '' }}">
                        </div>
                        <div class="col-md-6">
                            <label class="required" for=""><span class="en">Father’s Name </span><span
                                    class="mm">အဖအမည် </span></label>
                            <input type="text" class="form-control mt-1" name="fatherName" required
                                value="{{ $subLeaseLandDetail ? $subLand->fatherName : '' }}">
                        </div>
                    </div>

                    <div class="row my-2">
                        <div class="col-md-6">
                            <label class="required" for=""><span class="en">Citizenship </span><span
                                    class="mm">နိုင်ငံသား </span></label>
                            @if ($subLeaseLandDetail)
                                <select class="form-select" disabled>
                                    @foreach ($nationality as $val)
                                        <option value="{{ $val->id }}"
                                            {{ $val->id == $subLand->citizenship ? 'selected' : '' }}>
                                            {{ $val->NationalityName }}</option>
                                    @endforeach
                                </select>
                            @else
                                <select class="form-control mt-1 form-select" name="citizenship" required id="nationality">
                                    <option value="">Select</option>
                                    @foreach ($nationality as $val)
                                        <option value="{{ $val->id }}">{{ $val->NationalityName }}</option>
                                    @endforeach
                                </select>
                            @endif
                        </div>
                        @if ($subLeaseLandDetail && $subLand->nrc != null)
                            <div class="col-md-6">
                                <label for=""><span class="en">National Registration Card No</span><span
                                        class="mm">နိုင်ငံသားစိစစ်ရေးကတ်အမှတ်</span></label>
                                <input type="text" class="form-control mt-1" value="{{ $subLand->nrc }}" disabled>
                            </div>
                        @elseif($subLeaseLandDetail && $subLand->passport != null)
                            <div class="col-md-6" id="passport">
                                <label for=""><span class="en">Passport No</span><span
                                        class="mm">နိုင်ငံကူးလက်မှတ်အမှတ်</span> </label>
                                <input type="text" class="form-control mt-1" value="{{ $subLand->passport }}" disabled>
                            </div>
                        @else
                            <div class="col-md-6 d-none" id="nrc">
                                <label class="required" for=""><span class="en">National Registration Card No </span><span
                                        class="mm">နိုင်ငံသားစိစစ်ရေးကတ်အမှတ် </span></label>
                                <input type="text" class="form-control nrc mt-1" name="nrc">
                            </div>
                            <div class="col-md-6" id="passport">
                                <label class="required" for=""><span class="en">Passport No </span><span
                                        class="mm">နိုင်ငံကူးလက်မှတ်အမှတ် </span> </label>
                                <input type="text" class="form-control passport mt-1" name="passport">
                            </div>
                        @endif

                    </div>

                    <div class="row my-2">
                        <div class="col-md-12">
                            <label class="required" for=""><span class="en">Address </span><span
                                    class="mm">နေရပ်လိပ်စာ </span></label>
                            <textarea name="address" id="" cols="30" rows="2" class="form-control mt-1" required>{{ $subLeaseLandDetail ? $subLand->address : '' }}</textarea>
                        </div>
                    </div>

                    <div class="row my-2">
                        <div class="col-md-6">
                            <label class="required" for=""><span class="en">Phone /Fax </span><span class="mm">တယ်လီဖုန်း /
                                    ဖက်စ် </span></label>
                            <input type="number" class="form-control mt-1" name="phone" required
                                value="{{ $subLeaseLandDetail ? $subLand->phone : '' }}">
                        </div>
                        <div class="col-md-6">
                            <label class="required" for=""><span class="en">E-mail Address </span><span
                                    class="mm">အီးမေးလ်လိပ်စာ </span> </label>
                            <input type="email" class="form-control mt-1" name="email" required
                                value="{{ $subLeaseLandDetail ? $subLand->email : '' }}">
                        </div>
                    </div>

                    <div class="row my-2">
                        <div class="col-md-12">
                            <label class="required" for=""><span class="en">Name of Parent Company </span><span
                                    class="mm">ပင်မကုမ္ပဏီအမည် </span> </label>
                            <input type="text" class="form-control mt-1" name="parentCompany" required
                                value="{{ $subLeaseLandDetail ? $subLand->parentCompany : '' }}">
                        </div>
                    </div>

                    <div class="row my-2">
                        <div class="col-md-12">
                            <label class="required" for=""><span class="en">Type of Investment Business </span><span
                                    class="mm">ရင်းနှီးမြှုပ်နှံမှုဆောင်ရွက်လျက်ရှိသည့်လုပ်ငန်းအမျိုးအစား </span>
                            </label>
                            <input type="text" class="form-control mt-1" name="invType" required
                                value="{{ $subLeaseLandDetail ? $subLand->invType : '' }}">
                        </div>
                    </div>

                    <div class="row my-2">
                        <div class="col-md-12">
                            <label class="required" for=""><span class="en">Address of Parent Company </span><span
                                    class="mm">ပင်မကုမ္ပဏီ တည်ရှိရာလိပ်စာ </span></label>
                            <textarea name="parentCompanyAddress" id="" cols="30" rows="2" class="form-control mt-1"
                                required>{{ $subLeaseLandDetail ? $subLand->parentCompanyAddress : '' }}</textarea>
                        </div>
                    </div>
                </div>
                <div class="tabcontent mt-2">
                    <p style="font-weight:bold;"><span class="en">Particulars Relating to Owner of Land /
                            Building(s)</span><span class="mm">မြေ / အဆောက်အအုံ၏
                            ပိုင်ရှင်နှင့်စပ်လျဥ်းသောအချက်အလက်များ</span></p>
                    <div class="row my-2">
                        <div class="col-md-6">
                            <label for=""><span class="en">Name of owner/Organization</span><span
                                    class="mm">ပိုင်ရှင်အမည်/အဖွဲ့အစည်း</span></label>
                            <input type="text" class="form-control mt-1 landOwner" name="landOwner" readonly
                                value="{{ $subLeaseLandDetail ? $subLand->landOwner : '' }}">
                        </div>
                        <div class="col-md-6">
                            <label for=""><span class="en">Type of Land</span><span
                                    class="mm">မြေအမျိုးအစား</span> </label>
                            <input type="text" class="form-control mt-1" name="landType" id="landType" readonly
                                value="{{ $subLeaseLandDetail ? $subLand->landType : '' }}">
                        </div>
                    </div>

                    <div class="row my-2">
                        <div class="col-md-12">
                            <label for=""><span class="en">Initial Period Permitted to Use the Land (Validity
                                    of Land Grant)</span><span class="mm">မူလမြေအသုံးပြုခွင့်ရရှိထားသောကာလ
                                    (မြေငှားဂရမ်သက်တမ်း)</span> </label>
                            <input type="text" class="form-control mt-1" name="rentPeriod" id="rentPeriod" readonly
                                value="{{ $subLeaseLandDetail ? $subLand->rentPeriod : '' }}">
                        </div>
                    </div>
                </div>
                <div class="tabcontent mt-2">
                    <p style="font-weight:bold;"><span class="en">Lessor</span><span
                            class="mm">အငှားချထားသူ</span></p>
                    <div class="row my-2">
                        <div class="col-md-6">
                            <label for=""><span class="en">Name / Company’s Name/ Department/
                                    Organization</span><span class="mm">အမည်/ကုမ္ပဏီအမည်/ငှာန/အဖွဲ့အစည်း</span></label>
                            <input type="text" class="form-control mt-1" name="renterName" id="renter" readonly
                                value="{{ $subLeaseLandDetail ? $subLand->renterName : '' }}">
                        </div>
                        <div class="col-md-6">
                            <label for=""><span class="en">Registration Card No</span><span
                                    class="mm">မှတ်ပုံတင်အမှတ်</span> </label>
                            <input type="text" class="form-control mt-1 nrcNo" name="renterNrc" readonly
                                value="{{ $subLeaseLandDetail ? $subLand->renterNrc : '' }}">
                        </div>
                    </div>

                    <div class="row my-1">
                        <div class="col-md-12">
                            <label for=""><span class="en">Address</span><span
                                    class="mm">နေရပ်လိပ်စာ</span> </label>
                            <textarea name="localAddress" id="localAddress" cols="30" rows="2" class="form-control mt-1" readonly>{{ $subLeaseLandDetail ? $subLand->localAddress : '' }}</textarea>
                        </div>
                    </div>
                </div>

                <div class="tabcontent mt-2">
                    <p style="font-weight:bold;"><span class="en">Particulars of the Proposed Sub-lease
                            Land</span><span class="mm">တစ်ဆင့်ငှားရမ်းသည့်မြေနှင့်စပ်လျဥ်းသည့်အချက်အလက်များ</span></p>

                    <div class="row my-2">
                        <div class="col-md-6">
                            <label for=""><span class="en">Area of Land </span><span
                                    class="mm">မြေဧရိယာအကျယ်အဝန်း</span></label>
                            <input type="number" class="form-control mt-1" name="landAcre" id="landAcre" readonly
                                step="any" value="{{ $subLeaseLandDetail ? $subLand->landAcre : '' }}">
                        </div>

                        <div class="col-md-6">
                            <label class="required" for=""><span class="en">Size and Number of Building (s) </span><span
                                    class="mm">အဆောက်အအုံအရွယ်အစား / အရေအတွက် </span> </label>
                            <input type="text" class="form-control mt-1" name="noOfBuilding" id="noOfBuilding"
                                required value="{{ $subLeaseLandDetail ? $subLand->noOfBuilding : '' }}">
                        </div>
                    </div>

                    <div class="row my-2">
                        <div class="col-md-6">
                            <label class="required" for=""><span class="en"> Value of Building </span><span
                                    class="mm">အဆောက်အအုံတန်ဖိုး (ခန့်မှန်း) </span> </label>
                            <input type="number" class="form-control mt-1" name="buildingAmount" id="buildingAmount"
                                required step="any"
                                value="{{ $subLeaseLandDetail ? $subLand->buildingAmount : '' }}">
                        </div>

                        <div class="col-md-6">
                            <label for=""><span class="en">Permitted period to use the land </span><span
                                    class="mm">မြေ / အဆောက်အအုံ အသုံးပြုခွင့်သက်တမ်း</span> </label>
                            <input type="text" class="form-control mt-1" name="landPeriod" id="landPeriod" readonly
                                value="{{ $subLeaseLandDetail ? $subLand->landPeriod : '' }}">
                        </div>
                    </div>

                    <div class="row my-2">
                        <div class="col-md-12">
                            <label for=""> <span class="en">Location (Ward, Township, State
                                    /Region)</span><span class="mm">တည်နေရာ (ရပ်ကွက်၊ မြို့နယ်၊ ပြည်နယ်/
                                    တိုင်းဒေသကြီး)</span></label>
                            <textarea name="landAddress" id="landAddress" cols="30" rows="2" class="form-control mt-1" readonly>{{ $subLeaseLandDetail ? $subLand->landAddress : '' }}</textarea>
                        </div>
                    </div>
                </div>
                <div class="row mt-4">
                    <div class="col-md-12">
                        <label for=""><span class="en">Land / Building(s) Lease Rate (per square meter per
                                year)</span><span class="mm">မြေ/ အဆောက်အအုံ ငှားရမ်းခနှုန်း
                                (တစ်နှစ်လျှင်တစ်စတုရန်းမီးတာအတွက်)</span></label>
                        <input type="number" name="landPrice" id="landPrice" class="form-control mt-1" readonly
                            step="any" value="{{ $subLeaseLandDetail ? $subLand->landPrice : '' }}">
                    </div>
                </div>
                <div class="row my-2">
                    <div class="col-md-12">
                        <label class="required" for=""><span class="en">Land Use Premium – ( LUP )Rate per Acre </span><span
                                class="mm">မြေအသုံးချမှုပရီမီယံကြေး (Land Use Perminum- LUP) </span></label>
                        <input type="number" name="premiumPrice" id="premiumPrice" class="form-control mt-1" required
                            step="any" value="{{ $subLeaseLandDetail ? $subLand->premiumPrice : '' }}">
                    </div>
                </div>
                <hr>
                <div class="d-flex justify-content-end mt-4">
                    <button type="submit" class="btn btn-green me-2 d-none" id="submitBtn">Submit</button>
                    <a href="" class="btn btn-outline-danger">Cancel</a>
                </div>
            </form>
        </div>

    </div>
    <script type="text/javascript">
        $('#nationality').change(function(event) {
            if ($('#nationality').val() == 119) {
                $('#nrc').removeClass('d-none');
                $('#passport').addClass('d-none');
                $('.nrc').attr('required','true');
                $('.passport').removeAttr('required');
            } else {
                $('#nrc').addClass('d-none');
                $('#passport').removeClass('d-none');
                $('.passport').attr('required','true');
                $('.nrc').removeAttr('required');
            }
        });
        var searchSubLeaseLand = "{{ route('searchSubLeaseLand') }}";
        $('#land_id').change(function(event) {
            event.preventDefault();
            if ($('#land_id').val() != "")
                $('#submitBtn').removeClass('d-none');
            else
                $('#submitBtn').addClass('d-none');
            jQuery.ajax({
                url: searchSubLeaseLand,
                type: 'GET',
                dataType: 'json',
                data: {
                    id: $(this).val()
                },
                success: function(res) {
                    var period = res.land.leasePeriod + ' (' + res.land.leaseStartDate + ' မှ ' + res
                        .land.leaseEndDate + ' အထိ)';
                    var owner = '';
                    if (res.land.Name != null) {
                        owner = res.land.Name;
                    } else if (res.land.CompanyName != null) {
                        owner = res.land.CompanyName;
                    } else {
                        owner = res.land.GovernmentName;
                    }

                    var nrc = '';
                    if (res.profile.NRC != null) {
                        nrc = res.profile.NRC;
                    } else {
                        nrc = res.profile.InvestorPassport;
                    }

                    $('.landOwner').val(owner);
                    $('#rentPeriod').val(period);
                    $('#landType').val(res.land.nameMM);
                    $('#renter').val(res.profile.InvestorName);
                    $('.nrcNo').val(nrc);
                    $('#localAddress').val(res.profile.LocalAddress);
                    $('#landAcre').val(res.land.landAreaAcres);
                    $('#noOfBuilding').val(res.land.Name);
                    $('#buildingAmount').val(res.land.Name);
                    $('#landPeriod').val(res.land.leasePeriod);
                    $('#landAddress').val(res.land.DetailAddress);
                    $('#landPrice').val(res.land.leasePriceOneYear);
                },
                error: function(res) {
                    console.log(res);
                }
            });

        });
    </script>
    <br>
@endsection
