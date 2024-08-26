<div id="land" class="tabcontent">
    <div class="mb-5">
        <h3 class="text-center my-4">ရင်းနှီးမြှုပ်နှံသည့်အရပ်ဒေသ(လက်ရှိလုပ်ငန်းတည်နေရာ)</h3>
        {{-- <table class="table table-bordered nowrap text-center" id="landTable" style="width: 100%; overflow-x: scroll">
                <thead>
                    <tr>
                        <td width="10%" rowspan="2" style="text-align:center;font-weight:bold;">
                            Action
                        </td>
                        <td colspan="2" style="text-align:center;font-weight:bold">
                            Period of land grant validity
                        </td>
                        <td rowspan="2" style="text-align:center;font-weight:bold;">
                            Detail Address
                        </td>
                        <td rowspan="2" style="text-align:center;font-weight:bold;">
                            Land Area(Acres)
                        </td>
                        <td rowspan="2" style="text-align:center;font-weight:bold;">
                            Lease Price
                        </td>
                    </tr>
                    <tr>
                        <td style="text-align:center;font-weight:bold;width:20%">
                            Start Date
                        </td>
                        <td style="text-align:center;font-weight:bold;width:20%">End Date</td>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($proposalLands as $val)
                        <tr>
                            <td>
                                <button class="btn btn-info btn-sm" type="button" value="{{$val->id}}" id="viewLandBtn"><i class="fas fa-clipboard"></i></button>
                            </td>
                            <td>{{Carbon\Carbon::parse($val->leaseStartDate)->format('d M Y')}}</td>
                            <td>{{Carbon\Carbon::parse($val->leaseEndDate)->format('d M Y')}}</td>
                            <td>{{$val->DetailAddress}}</td>
                            <td>{{$val->landAreaAcres}}</td>
                            <td>{{$val->leasePriceOneYear}}{{$val->leasePriceOneMonth}}{{$val->leasePriceOneYear ? 'per one year':'per one month'}}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table> --}}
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
        <div class="row p-3 mb-6 {{ $profile->permit_land->is_whole_myanmar ? 'd-none' : ''}}" id="permitLandDiv">
            <label>ရင်းနှီးမြှုပ်နှံမှုပြုလုပ်သည့် အရပ်ဒေသ(မြန်မာဘာသာဖြင့်ထည့်သွင်းရန်)</label>
            <textarea name="permitLand" class="form-control mt-1" disabled>{{ $profile->permit_land?->LandName }}</textarea>
        </div>
        <label class="mb-2">အသေးစိတ်ကြည့်ရှုရန်</label>
        <div id="landDiv" class="accordion">
            @php
                $mm_nums = ['၀', '၁', '၂', '၃', '၄', '၅', '၆', '၇', '၈', '၉'];
                $eng_nums = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];
            @endphp
            @foreach ($lands as $key => $land)
                <div class="accordion-item">
                    <div class="p-3 accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                            aria-expanded="false" data-bs-target="#land{{ $key }}"
                            aria-controls="collapse{{ $key }}">
                            @php
                                $no = $key + 1;
                                $heading = (string) $no;
                                $chs = str_split($heading);
                                foreach ($chs as $ch) {
                                    $heading = str_replace($eng_nums[(int) $ch], $mm_nums[(int) $ch], $heading);
                                }
                            @endphp
                            <span>ရင်းနှီးမြှုပ်နှံသည့်အရပ်ဒေသဆိုင်ရာ အသေးစိတ်အချက်အလက် -
                                {{ $heading }}</span>
                        </button>
                    </div>
                    <div id="land{{ $key }}" class="accordion-collapse collapse" data-bs-parent=""
                        style="width: 100%;">
                        <div class="container p-4">
                            <div class="row">
                                <h5>မြေပိုင်ရှင်</h5>
                                <div class="col-12">
                                    <fieldset class="form-group">
                                        <label>ပိုင်ရှင်အမျိုးအစား </label>
                                        <select class="form-control mt-2"
                                            @if ($profile->status == 1) disabled @endif disabled>
                                            @foreach ($ownerTypes as $val)
                                                <option @if ($val->id == $land->OwnerType) selected @endif
                                                    value="{{ $val->id }}">{{ $val->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </fieldset>
                                </div>
                            </div>

                            @if ($land->OwnerType == 1)
                                {{-- Individual --}}
                                <div class="row mt-3">
                                    <div class="col-12 ">
                                        <fieldset class="form-group">
                                            <label>မြေပိုင်ရှင်အမည်</label>
                                            <input type="text" value="{{ $land->Name }}" class="form-control mt-2"
                                                disabled>
                                    </div>
                                </div>
                            @elseif ($land->OwnerType == 2)
                                {{-- Company --}}
                                <div class="row mt-3">
                                    <div class="col-6 ">
                                        <fieldset class="form-group">
                                            <label>ကုမ္ပဏီအမည်</label>
                                            <input type="text" value="{{ $land->CompanyName }}"
                                                class="form-control mt-2" disabled>
                                        </fieldset>
                                    </div>
                                    <div class="col-6">
                                        <fieldset class="form-group">
                                            <label>ကုမ္ပဏီမှတ်ပုံတင်အမှတ်</label>
                                            <input type="text" value="{{ $land->CompanyRegistrationNo }}"
                                                class="form-control mt-2" disabled>
                                        </fieldset>
                                    </div>
                                </div>
                            @elseif($land->OwnerType == 3)
                                {{-- Government --}}
                                <div class="row mt-3">
                                    <div class="col-12">
                                        <fieldset class="form-group">
                                            <label>အစိုးရဌာနအမည်</label>
                                            <input type="text" value="{{ $land->GovernmentName }}"
                                                class="form-control mt-2" disabled>
                                        </fieldset>
                                    </div>
                                </div>
                            @endif

                            <div class="row landContact mt-3">
                                <h6><span class="mm ">မြေ/အဆောက်အအုံနှင့်စပ်လျဉ်း၍ ဆက်သွယ်ရမည့်
                                        ပုဂ္ဂိုလ်</h6>
                                <div class="col-6">
                                    <fieldset class="form-group">
                                        <label>အမည်</label>
                                        <input type="text" value="{{ $land->ContactName }}"
                                            class="form-control mt-2" name="landContactName" id="landContactName"
                                            disabled>
                                    </fieldset>
                                </div>
                                <div class="col-6">
                                    <fieldset class="form-group">
                                        <label>အလုပ်အကိုင်</label>
                                        <input type="text" value="{{ $land->ContactPosition ?? "-" }}"
                                            class="form-control mt-2" name="landContactPosition"
                                            id="landContactPosition" disabled>
                                    </fieldset>
                                </div>
                                <div class="col-6 mt-2">
                                    <fieldset class="form-group">
                                        <label>ဖုန်းနံပါတ်</label>
                                        <input type="text" value="{{ $land->ContactPhone ?? "-" }}"
                                            class="form-control mt-2" name="landContactPhone" id="landContactPhone"
                                            disabled>
                                    </fieldset>
                                </div>
                                <div class="col-6 mt-2">
                                    <fieldset class="form-group">
                                        <label>အီးမေးလ်လိပ်စာ</label>
                                        <input type="text" value="{{ $land->ContactEmail ?? "-" }}"
                                            class="form-control mt-2" name="landContactEmail" id="landContactEmail"
                                            disabled>
                                    </fieldset>
                                </div>
                            </div>

                            <div class="row mt-3">
                                <div class="col-md-12 mt-3">
                                    <label>မြေငှားသက်တမ်းကာလ
                                    </label>
                                    <br>
                                    <div class="form-group">
                                        <div class="row">
                                            <div class="col-sm-12">
                                                <table class="table table-bordered text-center">
                                                    <thead>
                                                        <tr>
                                                            <th>
                                                                <label>အကြောင်းအရာ</label>
                                                            </th>
                                                            <th>
                                                                <label>မြေငှားသက်တမ်း(စတင်)</label>
                                                            </th>
                                                            <th>
                                                                <label>မြေငှားသက်တမ်း(အထိ)</label>
                                                            </th>
                                                            <th>
                                                                <label>မြေငှားသက်တမ်းကာလ</label>
                                                            </th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="LandRent">
                                                        @forelse ($land->proposal_land_leases as $landRent)
                                                            <tr>
                                                                @switch($landRent->information)
                                                                    @case(0)
                                                                        <td> မူလ </td>
                                                                    @break

                                                                    @case(1)
                                                                        <td> ပထမအကြိမ် </td>
                                                                    @break

                                                                    @case(2)
                                                                        <td> ဒုတိယအကြိမ် </td>
                                                                    @break

                                                                    @case(3)
                                                                        <td> ထပ်တိုး </td>
                                                                    @break

                                                                    @default
                                                                        <td> - </td>
                                                                    @break
                                                                @endswitch
                                                                <td>{{ formatDateMM($landRent->leaseStartDate) }}
                                                                </td>
                                                                <td>{{ formatDateMM($landRent->leaseEndDate) }}
                                                                </td>
                                                                @php
                                                                    $periodArr = explode(',', $landRent->leasePeriod);
                                                                @endphp
                                                                <td>{{ formatPeriodMM($periodArr[0], $periodArr[1], $periodArr[2]) }}
                                                                </td>
                                                            </tr>
                                                        @empty
                                                            <tr>
                                                                <td class="text-center fw-bold text-secondary" style="height: 50px; vertical-align:middle;" colspan="9">No Data Added</td>
                                                            </tr>
                                                        @endforelse
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row mt-3">
                                <h5>တည်နေရာ</h5>

                                <div class="col-3">
                                    <fieldset class="form-group">
                                        <label>ပြည်နယ်/ တိုင်းဒေသကြီး</label>
                                        <select name="landRegion" class="form-control mt-2 abc" id="regionLandSelect"
                                            data-val="1" disabled>
                                            <option value="">Select</option>
                                            @foreach ($region as $result)
                                                <option data-lang_mm="{{ $result->RegionNameMM }}"
                                                    data-lang_en="{{ $result->RegionName }}"
                                                    @if ($result->id == $land->region_id) selected @endif
                                                    value="{{ $result->id }}">
                                                    {{ $result->RegionNameMM }}</option>
                                            @endforeach
                                        </select>
                                    </fieldset>
                                </div>

                                <div class="col-3">
                                    <fieldset class="form-group">
                                        <label>ခရိုင်</label>
                                        <select disabled name="landDistrict" class="form-control mt-2"
                                            id="districtLandSelect" disabled>
                                            <option value="">Select</option>
                                            @foreach ($district as $result)
                                                <option @if ($result->id == $land->district_id) selected @endif
                                                    value="{{ $result->id }}">
                                                    {{ $result->DistrictNameMM }}</option>
                                            @endforeach
                                        </select>
                                    </fieldset>
                                </div>

                                <div class="col-3">
                                    <fieldset class="form-group">
                                        <label>မြို့နယ်</label>
                                        <select disabled name="landTownship" class="form-control mt-2"
                                            id="townshipLandSelect" disabled>
                                            <option value="">Select</option>
                                            @foreach ($township as $result)
                                                <option @if ($result->id == $land->township_id) selected @endif
                                                    value="{{ $result->id }}">
                                                    {{ $result->TownshipName }}</option>
                                            @endforeach

                                        </select>
                                    </fieldset>
                                </div>
                                @isset($land->subtownship_id)
                                    <div class="col-3" id="subtownshipWrapper">
                                        <fieldset class="form-group">
                                            <label><span class="mm">မြို့နယ်ခွဲ</span><span
                                                    class="en">Subtownship</span></label>
                                            <input value="{{ $land->subtownship->subtownship_name }}" disabled
                                                name="landSubtownship" class="form-control mt-2 en" />
                                            <input value="{{ $land->subtownship->subtownship_name_mm }}" disabled
                                                name="landSubtownship" class="form-control mt-2 mm" />
                                        </fieldset>
                                    </div>
                                @endisset
                                <div class="col-3 ">
                                    <fieldset class="form-group">
                                        <label>ရပ်ကွက်</label>
                                        <input type="text" value="{{ $land->ward }}" class="form-control mt-2"
                                            name="landWard" id="landWard" disabled>
                                    </fieldset>
                                </div>

                                <div class="col-12 mt-3">
                                    <fieldset class="form-group">
                                        <label>လိပ်စာအသေးစိတ် </label> <b class="text-danger">*</b>
                                        <br />
                                        <textarea class="form-control" name="landAddress" id="landAddress" disabled>{{ $land->DetailAddress }}</textarea>
                                    </fieldset>
                                </div>
                            </div>

                            <h6 class="mt-3 mm">တည်နေရာသည် သက်ဆိုင်ရာ ဇုန်အတွင်း ရှိ၊ မရှိ ဖော်ပြပါ။</h6>
                            <div class="form-check form-check-inline mt-2">
                                <input disabled class="form-check-input" type="radio"
                                    @if ($land->businessZone_id) checked @endif value="1">
                                <label class="form-check-label">Yes</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input disabled class="form-check-input" type="radio"
                                    @if (!$land->businessZone_id) checked @endif value="0">
                                <label class="form-check-label">No</label>
                            </div>
                            @if ($land->businessZone_id)
                                <div class="row mt-1">
                                    <div class="col-6 mt-2 ">
                                        <fieldset class="form-group">
                                            <label>ပြည်နယ်/ တိုင်းဒေသကြီး</label>
                                            <select name="businessRegion" class="form-control mt-2 businessRegion"
                                                disabled>
                                                <option value="">Select</option>
                                                @foreach ($zones as $zone)
                                                    @if ($zone->id == $land->businessZone_id)
                                                        @foreach ($region as $result)
                                                            <option @if ($result->id == $zone->region_id) selected @endif
                                                                value="{{ $result->id }}">
                                                                {{ $result->RegionNameMM }}</option>
                                                        @endforeach
                                                    @endif
                                                @endforeach
                                            </select>
                                        </fieldset>
                                    </div>

                                    <div class="col-6 mt-2 BZone">
                                        <fieldset class="form-group">
                                            <label>စီးပွားရေး ဇုန်</label>
                                            <select name="businessZone" id="businessZone"
                                                class="form-control mt-2 businessZone" disabled>
                                                <option value="">Select</option>
                                                @foreach ($zones as $zone)
                                                    <option data-lang_mm="{{ $zone->nameMM }}"
                                                        data-lang_en="{{ $zone->name }}"
                                                        @if ($zone->id == $land->businessZone_id) selected @endif
                                                        value="{{ $zone->id }}">{{ $zone->nameMM }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </fieldset>
                                    </div>

                                </div>
                            @endif

                            <div class="row mt-2">
                                <div class="row" id="LandAeraTable">
                                    <div class="col-md-12 mt-3">
                                        <h5>
                                            <label>
                                                မြေဧရိယာ
                                            </label>
                                        </h5>
                                        <div class="form-group">
                                            <div class="row">
                                                <div class="col-sm-12">
                                                    <table class="table table-bordered text-center">
                                                        <thead class="align-middle">
                                                            <tr>
                                                                <th class="sorting">
                                                                    <label>အကြောင်းအရာ</label>
                                                                </th>
                                                                <th class="sorting" tabindex="0"
                                                                    aria-controls="DirectorTbl" rowspan="1"
                                                                    colspan="1">
                                                                    <label>အကျယ်အဝန်း(ဧက)</label>
                                                                </th>
                                                                <th class="sorting">
                                                                    <label>မြေအမျိုးအစား</label>
                                                                </th>
                                                                <th class="sorting sorting_asc" tabindex="0"
                                                                    aria-controls="DirectorTbl" rowspan="1"
                                                                    colspan="1" aria-sort="ascending"
                                                                    id="buildingActionCol">
                                                                    <label>မြေငှားရမ်းခနှုန်းထား</label>
                                                                </th>
                                                                <th class="sorting sorting_asc" tabindex="0"
                                                                    aria-controls="DirectorTbl" rowspan="1"
                                                                    colspan="1" aria-sort="ascending"
                                                                    id="buildingActionCol">
                                                                    <label>မြေငှားရမ်းခပေးချေမှု</label>
                                                                </th>
                                                                <th class="sorting sorting_asc" tabindex="0"
                                                                    aria-controls="DirectorTbl" rowspan="1"
                                                                    colspan="1" aria-sort="ascending"
                                                                    id="buildingActionCol">
                                                                    <label>ငွေကြေးပုံစံ</label>
                                                                </th>
                                                            </tr>
                                                        </thead>
                                                        <tbody id="landArea">
                                                            @forelse ($land->proposal_land_areas as $landArea)
                                                                <tr>
                                                                    @switch($landArea->information)
                                                                        @case(0)
                                                                            <td> မူလ </td>
                                                                        @break

                                                                        @case(1)
                                                                            <td> ပထမအကြိမ် </td>
                                                                        @break

                                                                        @case(2)
                                                                            <td> ဒုတိယအကြိမ် </td>
                                                                        @break

                                                                        @case(3)
                                                                            <td> ထပ်တိုး </td>
                                                                        @break

                                                                        @default
                                                                            <td> - </td>
                                                                        @break
                                                                    @endswitch
                                                                    <td>{{ $landArea->landAreaAcres }}
                                                                    </td>
                                                                    <td>{{ $landArea->landType }}
                                                                    </td>
                                                                    <td>{{ $landArea->leasePriceOneYear ? $landArea->leasePriceOneYear : $landArea->leasePriceOneMonth }}
                                                                    </td>
                                                                    <td>{{ $landArea->paymentType == 1 ? 'Per Year' : 'Per Month' }}
                                                                    </td>
                                                                    <td>{{ $landArea->currency_id == 1 ? 'USD' : 'MMK' }}
                                                                    </td>
                                                                </tr>
                                                            @empty
                                                            <tr>
                                                                <td class="text-center fw-bold text-secondary" style="height: 50px; vertical-align:middle;" colspan="9">No Data Added</td>
                                                            </tr>
                                                            @endforelse
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <label class="text-danger mt-2"> <span class="en">Others</span><span
                                class="mm">အခြားငှားရမ်းပစ္စည်းများရှိပါသလား?</span></label><br>
                            <div class="form-check form-check-inline my-2">
                                <input disabled class="form-check-input" @if ($land->otherRental) checked
                                @endif type="radio">
                                <label class="form-check-label" for="otherYes">Yes</label>
                            </div>
                            <div class="form-check form-check-inline my-2">
                                <input disabled class="form-check-input" type="radio" @if (!$land->otherRental) checked
                                @endif>
                                <label class="form-check-label" for="otherNo">No</label>
                            </div><br>

                            <div class="row mt-3 @if (!$land->otherRental) d-none @endif" id="otherRental">
                                <div class="col-12">
                                    <fieldset class="form-group">
                                        <label>ငှားရမ်းမည့် ပစ္စည်း </label> <b class="text-danger">*</b>
                                        <textarea class="form-control mt-2" name="rentTypes" id="rentTypes" disabled>{{ $land->otherRental }}</textarea>
                                    </fieldset>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-12 mt-3">
                                    အဆောက်အဦးအချက်အလက်</span>
                                    <br>

                                    <div class="form-group">
                                        <div class="row">
                                            <div class="col-sm-12">
                                                <table class="table table-bordered text-center">
                                                    <thead>
                                                        <tr>
                                                            <th class="sorting" tabindex="0" rowspan="1"
                                                                colspan="1" style="width: 133px;">
                                                                အရေအတွက်
                                                            </th>
                                                            <th class="sorting" tabindex="0" rowspan="1"
                                                                colspan="1" style="width: 134px;">
                                                                အတိုင်းအတာ
                                                            </th>
                                                            <th class="sorting" tabindex="0" rowspan="1"
                                                                colspan="1" style="width: 134px;">
                                                                ဧရိယာ
                                                            </th>
                                                            <th class="sorting" tabindex="0" rowspan="1"
                                                                colspan="1" style="width: 133px;">
                                                                အလွှာ
                                                            </th>

                                                        </tr>
                                                    </thead>
                                                    <tbody id="buildingInfo">
                                                        @forelse ($land->buildings as $building)
                                                            <tr>
                                                                <td>{{ $building->qty }}</td>
                                                                <td>{{ $building->unit == 'feet' ? 'စတုရန်းပေ' : 'စတုရန်းမီတာ' }}</td>
                                                                <td>{{ $building->area }}</td>
                                                                <td>{{ $building->floor }}</td>
                                                            </tr>
                                                        @empty
                                                            <td class="text-center fw-bold text-secondary" style="height: 50px; vertical-align:middle;" colspan="9">No Data Added</td>
                                                        @endforelse
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        <div class="row gap-2 mt-2">
            <x-file class="col" :item="$files->pull('land_lease_agreement_attach')" />
            <x-file class="col" :item="$files->pull('land_increase_decrease_approve_attach')" />
            <x-file class="col" :item="$files->pull('land_evidence_attach')" />
        </div>
    </div>
</div>
