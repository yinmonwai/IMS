@php
    $isCompany = Request::route()->getName() === 'admin.company.amend';
    $isInvestor = Request::route()->getName() === 'admin.investor.amend';
    $isParent = Request::route()->getName() === 'admin.parentCom.amend';
    $isFormofInvest = Request::route()->getName() === 'admin.formofInvest.amend';
    $increaseInvPeriod = Request::route()->getName() === 'appDetailIncreaseInvPeriod';
    $changeBusinessShow = Request::route()->getName() === 'appDetailChangeTypeofBusiness';
    $changeLocofInv = Request::route()->getName() === 'appDetailChangeLocOfInv';
@endphp

@extends('layouts.adminLayout')
@section('content')
    <script type="text/javascript" src="{{ asset('wintouni/tlsDebug.js') }}"></script>
    <script type="text/javascript" src="{{ asset('wintouni/tlsMyanmarConverter.js') }}"></script>
    <script type="text/javascript" src="{{ asset('wintouni/tlsMyanmarConverterData.js') }}"></script>
    <script src="{{ asset('js/customJSFiles/amend/amendReplyLetter.js') }}"></script>
    <style>
        .tabcontent {
            padding: 6px 12px;
            border: 1px solid #ccc;
        }

        .button1 {
            background-color: blue;
            color: white;
        }

        .button2 {
            background-color: green;
            color: white;
        }

        .button3 {
            background-color: purple;
            color: white;
        }

        .deletebutton {
            width: 100px;
            background-color: red;
            color: white;
            border: none;
            margin-bottom: 5px;
        }

        .fSize {
            font-size: 16px;
        }

        .tr:nth-of-type(odd) {
            background: #eee;
        }
    </style>
    <div class="" style="margin-top: 100px;">
        <div class="tab">
            <button class="tablinks notesheet btn btn-primary" onclick="openCity(event, 'NoteSheet')" id="defaultOpen"
                style="opacity: 0.8; border-radius:0;">Note Sheet</button>
            <button class="tablinks amendcard btn btn-primary" onclick="openCity(event, 'AmendCard')"
                style="opacity: 0.8; border-radius:0; margin-left:-6px;">Amend Card</button>
            @if ($changeLocofInv)
                <button class="tablinks replyletter btn btn-primary" onclick="openCity(event, 'ReplyLetter')"
                    style="opacity: 0.8; border-radius:0; margin-left:-6px;">Reply Letter</button>
            @endif
        </div>

        <div id="NoteSheet" class="tabcontent mb-5">
            @if (session()->has('message'))
                <div class="alert alert-danger">
                    {{ session()->get('message') }}
                </div>
            @endif
            <div class="d-xl-flex justify-content-between align-items-start">
                <p class="mt-3 mb-2 ml-2">ရုံးတွင်းစာအကျဉ်းချုပ် <br>သို့မဟုတ် စာကြမ်းရေးရန်အတွက်</p>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#NoteSheetModal">Print</button>
            </div>

            <div class="container">
                <div class="row">
                    <div class="col-md-9">

                    </div>

                    <div class="col-md-3">
                        <p>
                            ရက်စွဲ : <span id="date1"></span>
                        </p>
                    </div>

                    <input type="text" hidden id="date_sourceID"
                        value="{{ \Carbon\Carbon::parse($application_head->ApprovedDate)->format('d-m-Y') }}" />
                    <script type="text/javascript">
                        $(document).ready(function() {
                            var dd = document.getElementById("date_sourceID").value;
                            document.getElementById("date1").innerHTML = uniConvert(dd);
                        });
                    </script>
                </div>

                <div class="row mt-3">
                    <div class="col-md-2">
                        <p>အကြောင်းအရာ ။</p>
                    </div>
                    <div class="col-md-10">
                        <span style="line-height:200%;">
                            <strong>{{ $application_head->profile->CompanyName }} က
                                {{ $application_head->subject }}</strong>
                        </span>
                    </div>
                </div>
                <br>
                @php
                    $quarterly = DB::table('quarterly_period_reports')
                        ->where('profile_id', $profile->id)
                        ->orderBy('id', 'desc')
                        ->get();
                @endphp

                <div class="d-flex justify-content-between">
                    <p style="font-weight: bold;">ကုမ္ပဏီတင်ပြချက်</p>
                    <a href="" data-bs-toggle="modal" data-bs-target="#quarterlyReport"> <u>
                            သုံးလပတ်အစီရင်ခံစာကြည့်ရန်</u></a>
                    <x-quarterly-report-modal :quarterly="$quarterly" />
                </div>
                {{-- Applicant detail --}}

                <div class="row mt-3">
                    <table class="table table-bordered table-responsive text-center {{ $changeLocofInv ? 'd-none' : '' }}">
                        <thead>
                            <tr>
                                <th></th>
                                <th>မူလ</th>
                                @if ($increaseInvPeriod)
                                    <th>ယခုတိုးမြှင့်</th>
                                @endif
                                <th>ယခုပြင်ဆင်ချက်</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if ($isInvestor)
                                <tr>
                                    <td>
                                        ရင်းနှီးမြှုပ်နှံသူအမည်
                                    </td>
                                    <td>
                                        {{ $investorAmendHistory->InvestorName }}
                                    </td>
                                    <td>
                                        {{ $investorAmend->InvestorName }}
                                    </td>
                                </tr>
                                <tr>
                                <tr>
                                    <td>
                                        မှတ်ပုံတင်အမှတ်/နိုင်ငံကူးလက်မှတ်အမှတ်
                                    </td>
                                    <td>
                                        @if ($investorAmendHistory->InvestorNationality_id == 119)
                                            {{ $investorAmendHistory->NRC }}
                                        @else
                                            {{ $investorAmendHistory->InvestorPassport }}
                                        @endif
                                    </td>
                                    <td>
                                        @if ($investorAmend->InvestorNationality_id == 119)
                                            {{ $investorAmend->NRC }}
                                        @else
                                            {{ $investorAmend->InvestorPassport }}
                                        @endif
                                    </td>
                                </tr>
                                <td>
                                    နိုင်ငံသား
                                </td>
                                <td>
                                    {{ $investorAmendHistory->nationality->NationalityName }}
                                </td>
                                <td>
                                    {{ $investorAmend->nationality->NationalityName }}
                                </td>
                                </tr>
                                @if ($investorAmend->InvestorNationality_id == 119)
                                    <tr>
                                        <td>
                                            လိပ်စာ
                                        </td>
                                        <td>
                                            {{ $investorAmendHistory->LocalAddress }}
                                        </td>
                                        <td>
                                            {{ $investorAmend->LocalAddress }}
                                        </td>
                                    </tr>
                                @else
                                    <tr>
                                        <td>
                                            ပြည်တွင်းလိပ်စာ
                                        </td>
                                        <td>
                                            {{ $investorAmendHistory->LocalAddress }}
                                        </td>
                                        <td>
                                            {{ $investorAmend->LocalAddress }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            ပြည်ပလိပ်စာ
                                        </td>
                                        <td>
                                            {{ $investorAmendHistory->ForeignAddress }}
                                        </td>
                                        <td>
                                            {{ $investorAmend->ForeignAddress }}
                                        </td>
                                    </tr>
                                @endif
                            @elseif($isCompany)
                                <tr>
                                    <td>
                                        ကုမ္ပဏီအမည်
                                    </td>
                                    <td>
                                        {{ $companyAmendHistory->CompanyName }}
                                    </td>
                                    <td>
                                        {{ $companyAmend->CompanyName }}
                                    </td>
                                </tr>
                            @elseif($isParent)
                                <tr>
                                    <td>
                                        ပင်မအဖွဲ့အစည်းအမည်
                                    </td>
                                    <td>
                                        {{ $parentComAmendHistory->ParentCompanyName }}
                                    </td>
                                    <td>
                                        {{ $parentComAmend->ParentCompanyName }}
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        လိပ်စာ
                                    </td>
                                    <td>
                                        {{ $parentComAmendHistory->parentAddress }}
                                    </td>
                                    <td>
                                        {{ $parentComAmend->parentAddress }}
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        ဖွဲ့စည်းရာအရပ်
                                    </td>
                                    <td>
                                        {{ $parentComAmendHistory->country->CountryName }}
                                    </td>
                                    <td>
                                        {{ $parentComAmend->country->CountryName }}
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        ပင်မအဖွဲ့အစည်း၏ကုမ္ပဏီမှတ်ပုံတင်အမှတ်
                                    </td>
                                    <td>
                                        {{ $parentComAmendHistory->ParentRegistrationNo }}
                                    </td>
                                    <td>
                                        {{ $parentComAmend->ParentRegistrationNo }}
                                    </td>
                                </tr>
                            @elseif($isFormofInvest)
                                <tr>
                                    <td>
                                        ရင်းနှီးမြှုပ်နှံမှုပုံစံ
                                    </td>
                                    <td>
                                        {{ $investFormHistory->InvestmentType }}
                                    </td>
                                    <td>
                                        {{ $investForm->InvestmentType }}
                                    </td>
                                </tr>
                            @endif
                            @if ($increaseInvPeriod)
                                <input type="text" hidden id="oldStartDate_Y"
                                    value="{{ \Carbon\Carbon::parse($history->InvestmentStartDate)->format('Y') }}" />
                                <input type="text" hidden id="oldStartDate_M"
                                    value="{{ \Carbon\Carbon::parse($history->InvestmentStartDate_M)->format('m') }}" />
                                <input type="text" hidden id="oldStartDate_D"
                                    value="{{ \Carbon\Carbon::parse($history->InvestmentStartDate_D)->format('d') }}" />

                                <input type="text" hidden id="oldEndDate_Y"
                                    value="{{ \Carbon\Carbon::parse($history->InvestmentEndDate)->format('Y') }}" />
                                <input type="text" hidden id="oldEndDate_M"
                                    value="{{ \Carbon\Carbon::parse($history->InvestmentEndDate)->format('m') }}" />
                                <input type="text" hidden id="oldEndDate_D"
                                    value="{{ \Carbon\Carbon::parse($history->InvestmentEndDate)->format('d') }}" />

                                <input type="text" hidden id="newStartDate_Y"
                                    value="{{ \Carbon\Carbon::parse($amend->InvestmentStartDate)->format('Y') }}" />
                                <input type="text" hidden id="newStartDate_M"
                                    value="{{ \Carbon\Carbon::parse($amend->InvestmentStartDate)->format('m') }}" />
                                <input type="text" hidden id="newStartDate_D"
                                    value="{{ \Carbon\Carbon::parse($amend->InvestmentStartDate)->format('d') }}" />

                                <input type="text" hidden id="newEndDate_Y"
                                    value="{{ \Carbon\Carbon::parse($amend->InvestmentEndDate)->format('Y') }}" />
                                <input type="text" hidden id="newEndDate_M"
                                    value="{{ \Carbon\Carbon::parse($amend->InvestmentEndDate)->format('m') }}" />
                                <input type="text" hidden id="newEndDate_D"
                                    value="{{ \Carbon\Carbon::parse($amend->InvestmentEndDate)->format('d') }}" />
                                <tr>
                                    <td>
                                        ရင်းနှီးမြှုပ်နှံမှုသက်တမ်း
                                    </td>
                                    <td>
                                        {{ $history->InvestmentPeriod }} (<span id="oldStart"></span> မှ <span
                                            id="oldEnd"></span> အထိ)
                                    </td>
                                    <td>
                                        {{ $amend->InvestmentPeriod }}
                                    </td>
                                    <td>
                                        @php
                                            $year = $history->InvYear + $amend->InvYear;
                                            $month = $history->InvMonth + $amend->InvMonth;
                                            $day = $history->InvDay + $amend->InvDay;

                                        @endphp
                                        @if ($year != 0 && $month != 0 && $day != 0)
                                            {{ en2mmNumber($year) }}နှစ် {{ en2mmNumber($month) }}လ
                                            {{ en2mmNumber($day) }}ရက်
                                        @elseif($year != 0 && $month != 0 && $day == 0)
                                            {{ en2mmNumber($year) }}နှစ် {{ en2mmNumber($month) }}လ
                                        @elseif($year != 0 && $month == 0 && $day != 0)
                                            {{ en2mmNumber($year) }}နှစ် {{ en2mmNumber($day) }}ရက်
                                        @elseif($year == 0 && $month != 0 && $day != 0)
                                            {{ en2mmNumber($month) }}လ {{ en2mmNumber($day) }}ရက်
                                        @elseif($year != 0 && $month == 0 && $day == 0)
                                            {{ en2mmNumber($year) }}နှစ်
                                        @elseif($year == 0 && $month != 0 && $day == 0)
                                            {{ en2mmNumber($month) }}လ
                                        @endif

                                        (<span id="newStart"></span> မှ <span id="newEnd"></span> အထိ)
                                    </td>
                                </tr>
                            @endif
                            @if ($changeBusinessShow)
                                @if ($amend->ChangeType == 0)
                                    <tr>
                                        <td>လုပ်ငန်းအမျိုးအစား(ISIC Code)</td>
                                        <td>{{ $history->businessActivity->code }}|{{ $history->businessActivity->name }}
                                        </td>
                                        <td>{{ $amend->businessActivity->code }}|{{ $amend->businessActivity->name }}</td>
                                    </tr>
                                @endif
                                <tr>
                                    <td>လုပ်ငန်းအမျိုးအစား (အသေးစိတ်)</td>
                                    <td>{{ $history->BusinessTypeDes }}</td>
                                    <td>{{ $amend->BusinessTypeDes }}</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                    @if ($increaseInvPeriod)
                        <table class="table table-bordered table-responsive text-center mt-5">
                            <thead>
                                <tr>
                                    <th>မြေကွက်လိပ်စာ</th>
                                    <th>မြေငှားသက်တမ်း</th>
                                    <th>ပိုင်ရှင်အမျိုးအစား</th>
                                    <th>ပိုင်ရှင်အမည်</th>
                                    <th>ဧရိယာအကျယ်အဝန်</th>
                                    <th>မြေအမျိုးအစား</th>
                                    <th>မြေငှားရမ်းခ</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>{{ $land->DetailAddress }}</td>
                                    <td>{{ $land->leasePeriod }}({{ en2mmNumber($land->leaseStartDate) }} မှ
                                        {{ en2mmNumber($land->leaseEndDate) }} အထိ)</td>
                                    <td>{{ $land->owner_type->nameMM }}</td>
                                    <td>{{ $land->Name }}{{ $land->CompanyName }}{{ $land->GovernmentName }}</td>
                                    <td>{{ en2mmNumber($land->landAreaAcres) }} ဧက</td>
                                    <td>{{ $land->land_type->nameMM }}</td>
                                    @php
                                        $currency = '';
                                        if ($land->currency_id == 1) {
                                            $currency = '$';
                                        } else {
                                            $currency = 'ကျပ်';
                                        }
                                    @endphp
                                    <td>{{ $currency . ' ' . en2mmNumber($land->leasePriceOneYear) }}</td>
                                </tr>
                            </tbody>
                        </table>
                    @endif
                </div>
                @if ($changeLocofInv)
                    <table class="table table-bordered cell-border text-center mt-3" width="100%">
                        <thead style="vertical-align:middle; text-align:center;">
                            <tr>
                                <th><span class="eng">အကြောင်းအရာ</span><span class="mm">အကြောင်းအရာ</span></th>
                                <th>မူလ</th>
                                @if ($application_head->AmmendType == 'locIncrease')
                                    <th>တိုးချဲ့မည့်မြေနေရာ</th>
                                @elseif($application_head->AmmendType == 'locDecrease')
                                    <th>လျှော့ချမည့်မြေနေရာ</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $oldCount = count($oldLands);
                                $newCount = count($newLands);
                                $deleteCount = count($deletedLands);
                                $unEditCount = count($unEditedLands);
                            @endphp
                            <tr>
                                <td>ငှားရမ်းမည့်မြေနေရာ</td>
                                <td>{{ $oldPermitLand->LandName }}</td>
                                @if ($application_head->AmmendType == 'locIncrease')
                                    <td>
                                        @php $i = 0; @endphp
                                        @foreach ($newLands as $val)
                                            @if (++$i === $newCount)
                                                {{ $val->DetailAddress }}
                                            @else
                                                {{ $val->DetailAddress }}/
                                            @endif
                                        @endforeach
                                    </td>
                                @elseif($application_head->AmmendType == 'locDecrease')
                                    <td>
                                        @php $i = 0; @endphp
                                        @foreach ($deletedLands as $val)
                                            @if (++$i === $deleteCount)
                                                {{ $val->DetailAddress }}
                                            @else
                                                {{ $val->DetailAddress }}/
                                            @endif
                                        @endforeach
                                    </td>
                                @endif
                            </tr>
                            <tr>
                                <td>ငှားရမ်းမည့်ပစ္စည်း</td>
                                <td>
                                    @php $i = 0; @endphp
                                    @foreach ($oldLands as $val)
                                        @if (++$i === $oldCount)
                                            {{ $val->rentTypes == 1 ? 'မြေ' : 'မြေနှင့်အဆောက်အဦး' }}
                                        @else
                                            {{ $val->rentTypes == 1 ? 'မြေ' : 'မြေနှင့်အဆောက်အဦး' }}/
                                        @endif
                                    @endforeach
                                </td>
                                @if ($application_head->AmmendType == 'locIncrease')
                                    <td>
                                        @php $i = 0; @endphp
                                        @foreach ($newLands as $val)
                                            @if (++$i === $newCount)
                                                {{ $val->rentTypes == 1 ? 'မြေ' : 'မြေနှင့်အဆောက်အဦး' }}
                                            @else
                                                {{ $val->rentTypes == 1 ? 'မြေ' : 'မြေနှင့်အဆောက်အဦး' }}/
                                            @endif
                                        @endforeach
                                    </td>
                                @elseif($application_head->AmmendType == 'locDecrease')
                                    <td>
                                        @php $i = 0; @endphp
                                        @foreach ($deletedLands as $val)
                                            @if (++$i === $deleteCount)
                                                {{ $val->rentTypes == 1 ? 'မြေ' : 'မြေနှင့်အဆောက်အဦး' }}
                                            @else
                                                {{ $val->rentTypes == 1 ? 'မြေ' : 'မြေနှင့်အဆောက်အဦး' }}/
                                            @endif
                                        @endforeach
                                    </td>
                                @endif
                            </tr>
                            <tr>
                                <td>မြေငှားကာလ</td>
                                <td>
                                    @php $i = 0; @endphp
                                    @foreach ($oldLands as $val)
                                        @if (++$i === $oldCount)
                                            {{ $val->leasePeriod }}
                                        @else
                                            {{ $val->leasePeriod }}/
                                        @endif
                                    @endforeach
                                </td>
                                @if ($application_head->AmmendType == 'locIncrease')
                                    <td>
                                        @php $i = 0; @endphp
                                        @foreach ($newLands as $val)
                                            @if (++$i === $newCount)
                                                {{ $val->leasePeriod }}
                                            @else
                                                {{ $val->leasePeriod }}/
                                            @endif
                                        @endforeach
                                    </td>
                                @elseif($application_head->AmmendType == 'locDecrease')
                                    <td>
                                        @php $i = 0; @endphp
                                        @foreach ($deletedLands as $val)
                                            @if (++$i === $deleteCount)
                                                {{ $val->leasePeriod }}
                                            @else
                                                {{ $val->leasePeriod }}/
                                            @endif
                                        @endforeach
                                    </td>
                                @endif
                            </tr>
                            <tr>
                                <td>မြေဧရိယာ အကျယ်အဝန်း</td>
                                <td>
                                    @php $i = 0; @endphp
                                    @foreach ($oldLands as $val)
                                        @if (++$i === $oldCount)
                                            <?php echo en2mmNumber($val->landAreaAcres); ?>
                                        @else
                                            <?php echo en2mmNumber($val->landAreaAcres); ?>/
                                        @endif
                                    @endforeach
                                    ဧက
                                </td>
                                @if ($application_head->AmmendType == 'locIncrease')
                                    <td>
                                        @php $i = 0; @endphp
                                        @foreach ($newLands as $val)
                                            @if (++$i === $newCount)
                                                <?php echo en2mmNumber($val->landAreaAcres); ?>
                                            @else
                                                <?php echo en2mmNumber($val->landAreaAcres); ?>/
                                            @endif
                                        @endforeach
                                        ဧက
                                    </td>
                                @elseif($application_head->AmmendType == 'locDecrease')
                                    <td>
                                        @php $i = 0; @endphp
                                        @foreach ($deletedLands as $val)
                                            @if (++$i === $deleteCount)
                                                <?php echo en2mmNumber($val->landAreaAcres); ?>
                                            @else
                                                <?php echo en2mmNumber($val->landAreaAcres); ?>/
                                            @endif
                                        @endforeach
                                        ဧက
                                    </td>
                                @endif
                            </tr>
                            <tr>
                                <td>မြေငှားရမ်းခ(တစ်နှစ်)</td>
                                <td>
                                    @php $i = 0; @endphp
                                    @foreach ($oldLands as $val)
                                        @php
                                            $currency = '';
                                            if ($val->currency_id == 1) {
                                                $currency = '$';
                                            } else {
                                                $currency = 'ကျပ်';
                                            }
                                        @endphp
                                        @if (++$i === $oldCount)
                                            <?php echo $currency . ' ' . en2mmNumber($val->leasePriceOneYear); ?>
                                        @else
                                            <?php echo $currency . ' ' . en2mmNumber($val->leasePriceOneYear); ?>/
                                        @endif
                                    @endforeach
                                </td>
                                @if ($application_head->AmmendType == 'locIncrease')
                                    <td>
                                        @php $i = 0; @endphp
                                        @foreach ($newLands as $val)
                                            @php
                                                $currency = '';
                                                if ($val->currency_id == 1) {
                                                    $currency = '$';
                                                } else {
                                                    $currency = 'ကျပ်';
                                                }
                                            @endphp
                                            @if (++$i === $newCount)
                                                <?php echo $currency . ' ' . en2mmNumber($val->leasePriceOneYear); ?>
                                            @else
                                                <?php echo $currency . ' ' . en2mmNumber($val->leasePriceOneYear); ?>/
                                            @endif
                                        @endforeach
                                    </td>
                                @elseif($application_head->AmmendType == 'locDecrease')
                                    <td>
                                        @php $i = 0; @endphp
                                        @foreach ($deletedLands as $val)
                                            @php
                                                $currency = '';
                                                if ($val->currency_id == 1) {
                                                    $currency = '$';
                                                } else {
                                                    $currency = 'ကျပ်';
                                                }
                                            @endphp
                                            @if (++$i === $newCount)
                                                <?php echo $currency . ' ' . en2mmNumber($val->leasePriceOneYear); ?>
                                            @else
                                                <?php echo $currency . ' ' . en2mmNumber($val->leasePriceOneYear); ?>/
                                            @endif
                                        @endforeach
                                    </td>
                                @endif
                            </tr>
                            <tr>
                                <td>မြေအမျိုးအစား</td>
                                <td>
                                    @php $i = 0; @endphp
                                    @foreach ($oldLands as $val)
                                        @if (++$i === $oldCount)
                                            <span class="eng">{{ $val->land_type->name }}</span>
                                            <span class="mm">{{ $val->land_type->nameMM }}</span>
                                        @else
                                            <span class="eng">{{ $val->land_type->name }}</span>/
                                            <span class="mm">{{ $val->land_type->nameMM }}</span>/
                                        @endif
                                    @endforeach
                                </td>
                                @if ($application_head->AmmendType == 'locIncrease')
                                    <td>
                                        @php $i = 0; @endphp
                                        @foreach ($newLands as $val)
                                            @if (++$i === $newCount)
                                                <span class="eng">{{ $val->land_type->name }}</span>
                                                <span class="mm">{{ $val->land_type->nameMM }}</span>
                                            @else
                                                <span class="eng">{{ $val->land_type->name }}/ </span>
                                                <span class="mm">{{ $val->land_type->nameMM }}/ </span>
                                            @endif
                                        @endforeach
                                    </td>
                                @elseif($application_head->AmmendType == 'locDecrease')
                                    <td>
                                        @php $i = 0; @endphp
                                        @foreach ($deletedLands as $val)
                                            @if (++$i === $deleteCount)
                                                <span class="eng">{{ $val->land_type->name }}</span>
                                                <span class="mm">{{ $val->land_type->nameMM }}</span>
                                            @else
                                                <span class="eng">{{ $val->land_type->name }}/ </span>
                                                <span class="mm">{{ $val->land_type->nameMM }}/ </span>
                                            @endif
                                        @endforeach
                                    </td>
                                @endif
                            </tr>
                            <tr>
                                <td>မြေပိုင်ဆိုင်မှု အမျိုးအစား</td>
                                <td>
                                    @php $i = 0; @endphp
                                    @foreach ($oldLands as $val)
                                        @if (++$i === $oldCount)
                                            {{ $val->owner_type->nameMM }}
                                        @else
                                            {{ $val->owner_type->nameMM }}/
                                        @endif
                                    @endforeach
                                </td>
                                @if ($application_head->AmmendType == 'locIncrease')
                                    <td>
                                        @php $i = 0; @endphp
                                        @foreach ($newLands as $val)
                                            @if (++$i === $newCount)
                                                {{ $val->owner_type->nameMM }}
                                            @else
                                                {{ $val->owner_type->nameMM }}/
                                            @endif
                                        @endforeach
                                    </td>
                                @elseif($application_head->AmmendType == 'locDecrease')
                                    <td>
                                        @php $i = 0; @endphp
                                        @foreach ($deletedLands as $val)
                                            @if (++$i === $deleteCount)
                                                {{ $val->owner_type->nameMM }}
                                            @else
                                                {{ $val->owner_type->nameMM }}/
                                            @endif
                                        @endforeach
                                    </td>
                                @endif
                            </tr>
                            <tr>
                                <td>အမည်</td>
                                <td>
                                    @php $i = 0; @endphp
                                    @foreach ($oldLands as $val)
                                        @if (++$i === $oldCount)
                                            {{ $val->Name }}{{ $val->CompanyName }}{{ $val->GovernmentName }}
                                        @else
                                            {{ $val->Name }}{{ $val->CompanyName }}{{ $val->GovernmentName }}/
                                        @endif
                                    @endforeach
                                </td>
                                @if ($application_head->AmmendType == 'locIncrease')
                                    <td>
                                        @php $i = 0; @endphp
                                        @foreach ($newLands as $val)
                                            @if (++$i === $newCount)
                                                {{ $val->Name }}{{ $val->CompanyName }}{{ $val->GovernmentName }}
                                            @else
                                                {{ $val->Name }}{{ $val->CompanyName }}{{ $val->GovernmentName }}/
                                            @endif
                                        @endforeach
                                    </td>
                                @elseif($application_head->AmmendType == 'locDecrease')
                                    <td>
                                        @php $i = 0; @endphp
                                        @foreach ($deletedLands as $val)
                                            @if (++$i === $deleteCount)
                                                {{ $val->Name }}{{ $val->CompanyName }}{{ $val->GovernmentName }}
                                            @else
                                                {{ $val->Name }}{{ $val->CompanyName }}{{ $val->GovernmentName }}/
                                            @endif
                                        @endforeach
                                    </td>
                                @endif
                            </tr>
                        </tbody>
                    </table>
                    <br>
                    <table class="table table-bordered cell-border text-center mt-3" width="100%">
                        <thead style="vertical-align:middle; text-align:center;">
                            <tr>
                                <th><span class="eng">အကြောင်းအရာ</span><span class="mm">အကြောင်းအရာ</span></th>
                                <th>ယခု ပြင်ဆင်ချက်</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $oldCount = count($oldLands);
                                $newCount = count($newLands);
                                $unEditCount = count($unEditedLands);
                            @endphp
                            <tr>
                                <td>ငှားရမ်းမည့်မြေနေရာ</td>
                                <td>
                                    {{ $newPermitLand->LandName }}
                                </td>
                            </tr>
                            <tr>
                                <td>ငှားရမ်းမည့်ပစ္စည်း</td>
                                <td>
                                    @foreach ($unEditedLands as $val)
                                        {{ $val->rentTypes == 1 ? 'မြေ' : 'မြေနှင့်အဆောက်အဦး' }}/
                                    @endforeach
                                    @php $i = 0; @endphp
                                    @foreach ($newLands as $val)
                                        @if (++$i === $newCount)
                                            {{ $val->rentTypes == 1 ? 'မြေ' : 'မြေနှင့်အဆောက်အဦး' }}
                                        @else
                                            {{ $val->rentTypes == 1 ? 'မြေ' : 'မြေနှင့်အဆောက်အဦး' }}/
                                        @endif
                                    @endforeach
                                </td>
                            </tr>
                            <tr>
                                <td>မြေငှားကာလ</td>
                                <td>
                                    @foreach ($unEditedLands as $val)
                                        {{ $val->leasePeriod }}/
                                    @endforeach
                                    @php $i = 0; @endphp
                                    @foreach ($newLands as $val)
                                        @if (++$i === $newCount)
                                            {{ $val->leasePeriod }}
                                        @else
                                            {{ $val->leasePeriod }}/
                                        @endif
                                    @endforeach
                                </td>
                            </tr>
                            <tr>
                                <td>မြေဧရိယာ အကျယ်အဝန်း</td>
                                <td>
                                    @php $i = 0; @endphp
                                    @foreach ($unEditedLands as $val)
                                        <?php echo en2mmNumber($val->landAreaAcres); ?>/
                                    @endforeach
                                    @php $i = 0; @endphp
                                    @foreach ($newLands as $val)
                                        @if (++$i === $newCount)
                                            <?php echo en2mmNumber($val->landAreaAcres); ?>
                                        @else
                                            <?php echo en2mmNumber($val->landAreaAcres); ?>/
                                        @endif
                                    @endforeach
                                    ဧက
                                </td>
                            </tr>
                            <tr>
                                <td>မြေငှားရမ်းခ(တစ်နှစ်)</td>
                                <td>
                                    @php $i = 0; @endphp
                                    @foreach ($unEditedLands as $val)
                                        @php
                                            $currency = '';
                                            if ($val->currency_id == 1) {
                                                $currency = '$';
                                            } else {
                                                $currency = 'ကျပ်';
                                            }
                                        @endphp
                                        <?php echo $currency . ' ' . en2mmNumber($val->leasePriceOneYear); ?> /
                                    @endforeach
                                    @php $i = 0; @endphp
                                    @foreach ($newLands as $val)
                                        @php
                                            $currency = '';
                                            if ($val->currency_id == 1) {
                                                $currency = '$';
                                            } else {
                                                $currency = 'ကျပ်';
                                            }
                                        @endphp
                                        @if (++$i === $newCount)
                                            <?php echo $currency . ' ' . en2mmNumber($val->leasePriceOneYear); ?>
                                        @else
                                            <?php echo $currency . ' ' . en2mmNumber($val->leasePriceOneYear); ?>/
                                        @endif
                                    @endforeach
                                </td>
                            </tr>
                            <tr>
                                <td>မြေအမျိုးအစား</td>
                                <td>
                                    @foreach ($unEditedLands as $val)
                                        <span class="eng">{{ $val->land_type->name }}/ </span>
                                        <span class="mm">{{ $val->land_type->nameMM }}/ </span>
                                    @endforeach
                                    @php $i = 0; @endphp
                                    @foreach ($newLands as $val)
                                        @if (++$i === $newCount)
                                            <span class="eng">{{ $val->land_type->name }}</span>
                                            <span class="mm">{{ $val->land_type->nameMM }}</span>
                                        @else
                                            <span class="eng">{{ $val->land_type->name }}/ </span>
                                            <span class="mm">{{ $val->land_type->nameMM }}/ </span>
                                        @endif
                                    @endforeach
                                </td>
                            </tr>
                            <tr>
                                <td>မြေပိုင်ဆိုင်မှု အမျိုးအစား</td>
                                <td>
                                    @foreach ($unEditedLands as $val)
                                        {{ $val->owner_type->nameMM }}/
                                    @endforeach
                                    @php $i = 0; @endphp
                                    @foreach ($newLands as $val)
                                        @if (++$i === $newCount)
                                            {{ $val->owner_type->nameMM }}
                                        @else
                                            {{ $val->owner_type->nameMM }}/
                                        @endif
                                    @endforeach
                                </td>
                            </tr>
                            <tr>
                                <td>အမည်</td>
                                <td>
                                    @foreach ($unEditedLands as $val)
                                        {{ $val->Name }}{{ $val->CompanyName }}{{ $val->GovernmentName }}/
                                    @endforeach
                                    @php $i = 0; @endphp
                                    @foreach ($newLands as $val)
                                        @if (++$i === $newCount)
                                            {{ $val->Name }}{{ $val->CompanyName }}{{ $val->GovernmentName }}
                                        @else
                                            {{ $val->Name }}{{ $val->CompanyName }}{{ $val->GovernmentName }}/
                                        @endif
                                    @endforeach
                                </td>
                            </tr>
                        </tbody>
                    </table>
                @endif
                @if ($changeLocofInv)
                    @if ($application_head->IsIncreaseInv == 1)
                        <p class="text-danger my-2">ကုမ္ပဏီသည် မတည်တိုးအားလျှောက်ထားပြီးဖြစ်ပါသည်။</p>
                    @else
                        <p class="text-danger my-2">ကုမ္ပဏီသည် မတည်တိုးအားလျှောက်ထားဆဲဖြစ်ပါသည်။</p>
                    @endif
                @endif
                @if ($changeBusinessShow)
                    <div class="row my-3 text-primary ms-3" style="line-height: 2;">
                        <ul>
                            <li>မူလ လုပ်ငန်းအမျိုးအစားနှင့် ပြောင်းလဲ (သို့မဟုတ်) တိုးချဲ့မည့် လုပ်ငန်းအမျိုးအစားသည် ISIC
                                Code တူညီခြင်း {{ $amend->ChangeType == '0' ? 'မရှိပါ။' : 'ရှိပါသည်။' }}</li>
                            <li>လုပ်ငန်းအမျိုးအစား ပြောင်းလဲခြင်းကြောင့် ရင်းနှီးမြှုပ်နှံမှု ပြောင်းလဲခြင်း
                                {{ $question->IsChangeInv == '0' ? 'မရှိပါ။' : 'ရှိပါသည်။' }}</li>
                            <li>လုပ်ငန်းအမျိုးအစား ပြောင်းလဲခြင်းကြောင့် လုပ်သားအင်အား ပြောင်းလဲမှု
                                {{ $question->IsChangeEmployee == '0' ? 'မရှိပါ။' : 'ရှိပါသည်။' }}</li>
                            <li>လုပ်ငန်းအမျိုးအစား ပြောင်းလဲခြင်းကြောင့် စက်ပစ္စည်းများ ပြောင်းလဲမှု
                                {{ $question->IsChangeMachine == 0 ? 'မရှိပါ။' : 'ရှိပါသည်။' }}</li>
                            <li>လုပ်ငန်းအမျိုးအစား ပြောင်းလဲခြင်းကြောင့် ကုန်ကြမ်းပစ္စည်းများ ပြောင်းလဲမှု
                                {{ $question->IsChangeRaw == 0 ? 'မရှိပါ။' : 'ရှိပါသည်။' }}</li>
                        </ul>
                    </div>
                    <table class="hover nowrap cell-border text-center compact" id="historyTable" width="100%">
                        <thead>
                            <tr class="tr">
                                <th colspan="8"><span style="margin-left: 30em;">မူလထုတ်ကုန်ပစ္စည်းစာရင်း</span></th>
                            </tr>
                            <tr>
                                <th>#</th>
                                <th>ထုတ်ကုန်အမည်/ HS ကုတ်နံပါတ်</th>
                                <th>ထုတ်ကုန်တံဆိပ်</th>
                                <th>တင်ပို့မည့်နိုင်ငံ</th>
                                <th>အရေအတွက်</th>
                                <th>ဈေးနှုန်း</th>
                                <th>တန်ဖိုး</th>
                                <th>တင်ပို့မည့်ပုံစံ</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $i=1; @endphp
                            @foreach ($historyProducts as $val)
                                <tr>
                                    <td>{{ $i++ }}</td>
                                    <td>{{ $val->Description }} <br> {{ $val->hscode->code }}</td>
                                    <td>{{ $val->Brand }}</td>
                                    @php
                                        $countryName = '';
                                        $arr = explode(',', $val->country_id);
                                        foreach ($arr as $id) {
                                            $country = DB::table('countries')
                                                ->where('id', $id)
                                                ->first();
                                            if ($country != null) {
                                                $countryName .= $country->CountryName . ',';
                                            } else {
                                                $countryName = '-';
                                            }
                                        }
                                    @endphp
                                    <td>{{ $countryName }}</td>
                                    <td>{{ $val->Qty }}</td>
                                    <td>{{ $val->UnitPrice }} $</td>
                                    <td>{{ $val->TotalPrice }} $</td>
                                    <td>{{ $val->export->ExportTypeMM }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <br>
                    <table class="hover nowrap cell-border text-center compact" id="amendTable" width="100%">
                        <thead>
                            <tr class="tr">
                                <th colspan="8"><span
                                        style="margin-left: 30em;">{{ $question->ChangeType == 1 ? 'တိုးမြှင့်' : 'ပြင်ဆင်မည့်' }}ထုတ်ကုန်ပစ္စည်းစာရင်း</span>
                                </th>
                            </tr>
                            <tr>
                                <th>#</th>
                                <th>ထုတ်ကုန်အမည်/ HS ကုတ်နံပါတ်</th>
                                <th>ထုတ်ကုန်တံဆိပ်</th>
                                <th>တင်ပို့မည့်နိုင်ငံ</th>
                                <th>အရေအတွက်</th>
                                <th>ဈေးနှုန်း</th>
                                <th>တန်ဖိုး</th>
                                <th>တင်ပို့မည့်ပုံစံ</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $i=1; @endphp
                            @foreach ($amendProducts as $val)
                                <tr>
                                    <td>{{ $i++ }}</td>
                                    <td>{{ $val->Description }} <br> {{ $val->hscode->code }}</td>
                                    <td>{{ $val->Brand }}</td>
                                    @php
                                        $countryName = '';
                                        $arr = explode(',', $val->country_id);
                                        foreach ($arr as $id) {
                                            $country = DB::table('countries')
                                                ->where('id', $id)
                                                ->first();
                                            if ($country != null) {
                                                $countryName .= $country->CountryName . ',';
                                            } else {
                                                $countryName = '-';
                                            }
                                        }
                                    @endphp
                                    <td>{{ $countryName }}</td>
                                    <td>{{ $val->Qty }}</td>
                                    <td>{{ $val->UnitPrice }} $</td>
                                    <td>{{ $val->TotalPrice }} $</td>
                                    <td>{{ $val->export->ExportTypeMM }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <br>
                    <table class="hover nowrap cell-border text-center compact" id="compareTable">
                        <thead>
                            <tr class="tr">
                                <th colspan="15"><span style="margin-left: 30em;">မူလထုတ်ကုန်နှင့် ပြင်ဆင်မှု
                                        နှိုင်းယှဉ်ဖော်ပြချက်ဇယား</span></th>
                            </tr>
                            <tr>
                                <th colspan="8"><span style="margin-left: 30em;">မူလ</span></th>
                                <th colspan="7"><span style="margin-left: 30em;">ပြင်ဆင်ချက်</span></th>
                            </tr>
                            <tr>
                                <th>#</th>
                                <th>ထုတ်ကုန်အမည်/ HS ကုတ်နံပါတ်</th>
                                <th>ထုတ်ကုန်တံဆိပ်</th>
                                <th>တင်ပို့မည့်နိုင်ငံ</th>
                                <th>အရေအတွက်</th>
                                <th>ဈေးနှုန်း</th>
                                <th>တန်ဖိုး</th>
                                <th>တင်ပို့မည့်ပုံစံ</th>
                                <th>ထုတ်ကုန်အမည်/ HS ကုတ်နံပါတ်</th>
                                <th>ထုတ်ကုန်တံဆိပ်</th>
                                <th>တင်ပို့မည့်နိုင်ငံ</th>
                                <th>အရေအတွက်</th>
                                <th>ဈေးနှုန်း</th>
                                <th>တန်ဖိုး</th>
                                <th>တင်ပို့မည့်ပုံစံ</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $i = 1; @endphp
                            @foreach ($historyProducts as $val)
                                @php
                                    $Pamend = DB::table('app_detail_product_amends as am')
                                        ->join('hs_codes', 'hs_codes.id', '=', 'am.proposalHsCode_id')
                                        ->leftjoin('countries', 'countries.id', 'am.country_id')
                                        ->join('form_of_investments as f', 'f.id', 'am.ExportType')
                                        ->select('am.*', 'hs_codes.code', 'countries.CountryName', 'f.ExportTypeMM')
                                        ->where('applicationHead_id', $application_head->id)
                                        ->where('am.proposal_id', $val->proposal_id)
                                        ->first();
                                @endphp
                                <tr class="{{ $Pamend->IsEdit == 1 ? 'bg-light' : '' }}">
                                    <td>{{ $i++ }}</td>
                                    <td>{{ $val->Description }} <br> {{ $val->hscode->code }}</td>
                                    <td>{{ $val->Brand }}</td>
                                    @php
                                        $countryName = '';
                                        $arr = explode(',', $val->country_id);
                                        foreach ($arr as $id) {
                                            $country = DB::table('countries')
                                                ->where('id', $id)
                                                ->first();
                                            if ($country != null) {
                                                $countryName .= $country->CountryName . ',';
                                            } else {
                                                $countryName = '-';
                                            }
                                        }
                                    @endphp
                                    <td>{{ $countryName }}</td>
                                    <td>{{ $val->Qty }}</td>
                                    <td>{{ $val->UnitPrice }} $</td>
                                    <td>{{ $val->TotalPrice }} $</td>
                                    <td>{{ $val->export->ExportTypeMM }}</td>
                                    {{-- delete raw --}}
                                    @if ($Pamend->IsActive == 0)
                                        <td>{{ $i++ }}</td>
                                        <td>-</td>
                                        <td>-</td>
                                        <td>-</td>
                                        <td>-</td>
                                        <td>-</td>
                                        <td>-</td>
                                    @else
                                        <td>{{ $Pamend->Description }} <br> {{ $Pamend->code }}</td>
                                        <td>{{ $Pamend->Brand }}</td>
                                        @php
                                            $countryName = '';
                                            $arr = explode(',', $Pamend->country_id);
                                            foreach ($arr as $id) {
                                                $country = DB::table('countries')
                                                    ->where('id', $id)
                                                    ->first();
                                                if ($country != null) {
                                                    $countryName .= $country->CountryName . ',';
                                                } else {
                                                    $countryName = '-';
                                                }
                                            }
                                        @endphp
                                        <td>{{ $countryName }}</td>
                                        <td>{{ $Pamend->Qty }}</td>
                                        <td>{{ $Pamend->UnitPrice }} $</td>
                                        <td>{{ $Pamend->TotalPrice }} $</td>
                                        <td>{{ $Pamend->ExportTypeMM }}</td>
                                    @endif

                                </tr>
                            @endforeach
                            @foreach ($addProducts as $val)
                                <tr>
                                    <td>{{ $i++ }}</td>
                                    <td>-</td>
                                    <td>-</td>
                                    <td>-</td>
                                    <td>-</td>
                                    <td>-</td>
                                    <td>-</td>
                                    <td>-</td>

                                    <td>{{ $val->Description }} <br> {{ $val->hscode->code }}</td>
                                    <td>{{ $val->Brand }}</td>
                                    @php
                                        $countryName = '';
                                        $arr = explode(',', $val->country_id);
                                        foreach ($arr as $id) {
                                            $country = DB::table('countries')
                                                ->where('id', $id)
                                                ->first();
                                            if ($country != null) {
                                                $countryName .= $country->CountryName . ',';
                                            } else {
                                                $countryName = '-';
                                            }
                                        }
                                    @endphp
                                    <td>{{ $countryName }}</td>
                                    <td>{{ $val->Qty }}</td>
                                    <td>{{ $val->UnitPrice }} $</td>
                                    <td>{{ $val->TotalPrice }} $</td>
                                    <td>{{ $val->export->ExportTypeMM }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <br>
                    <table class="hover nowrap cell-border text-center compact" id="rawAmendTable" width="100%">
                        <thead style="vertical-align:middle; text-align:center;">
                            <tr class="tr">
                                <th colspan="7"><span style="margin-left: 20em;">တိုးမြှင့်ထုတ်ကုန်အတွက်
                                        ပြင်ဆင်/ထပ်မံတင်သွင်းလိုသည့်ကုန်ကြမ်းပစ္စည်းစာရင်း</span></th>
                            </tr>
                            <tr>
                                <th>#</th>
                                <th>ကုန်ကြမ်းအမည်</th>
                                <th>HS ကုတ်နံပါတ်</th>
                                <th>ရေတွက်ပုံ</th>
                                <th>အရေအတွက်</th>
                                <th>တစ်ခုချင်းတန်ဖိုး</th>
                                <th>စုစုပေါင်းတန်ဖိုး</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $i=1; @endphp
                            @foreach ($amendRaws as $val)
                                <tr>
                                    <td>{{ $i++ }}</td>
                                    <td>{{ $val->Description }}</td>
                                    <td>{{ $val->hscode->code }}</td>
                                    <td>{{ $val->Unit }}</td>
                                    <td>{{ $val->Qty }}</td>
                                    <td>{{ $val->UnitPrice }} $</td>
                                    <td>{{ $val->TotalPrice }} $</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <br>
                @endif
                @if ($isCompany)
                    <div class="row mt-3 text-primary ms-3" style="line-height: 2;">
                        <ul>
                            <li>MyCO တွင်အမည်တူမရှိကြောင်း စိစစ်ထားပြီးဖြစ်ပါသည်။</li>
                            @if ($question->IsChangeShare = 1)
                                <li>အစုရှယ်ယာ ပြောင်းလဲခြင်းရှိပါကြောင်း တင်ပြအပ်ပါသည်။</li>
                            @else
                                <li>အစုရှယ်ယာ ပြောင်းလဲခြင်းမရှိကြောင်း တင်ပြအပ်ပါသည်။</li>
                            @endif
                        </ul>
                    </div>
                @endif
                @if ($isParent)
                    <div class="row mt-3 text-primary ms-3" style="line-height: 2;">
                        <ul>
                            @if ($question->IsChangeShare = 1)
                                <li>အစုရှယ်ယာ ပြောင်းလဲခြင်းရှိပါကြောင်း တင်ပြအပ်ပါသည်။</li>
                            @else
                                <li>အစုရှယ်ယာ ပြောင်းလဲခြင်းမရှိကြောင်း တင်ပြအပ်ပါသည်။</li>
                            @endif
                        </ul>
                    </div>
                @endif
                <div class="row mt-3">
                    <div class=" {{ $isParent || $isInvestor ? 'col-12' : 'col-6' }}">
                        <label for="">ပြောင်းလဲရသည့်အကြောင်းအရင်း -<span class="text-danger">
                                {{ $application_head->reason }}</span> </label>
                    </div>
                </div>
                <div class="mx-2 my-3">
                    <h4>Attachments</h4>
                    @foreach ($attaches as $attach)
                        <div class="row">
                            <div class="col">
                                <p>{{ $attach->attach_description->nameMM }}</p>
                            </div>
                            <div class="col">
                                <a href="{{ URL::to($attach->path) }}" class="btn btn-outline-green">View</a>
                            </div>
                        </div>
                        <hr class="text-center" style="max-width: 95%;">
                    @endforeach
                </div>
                <!-- attach modal -->
                <div class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" id="attachModal" tabindex="-1" role="dialog"
                    aria-labelledby="attachModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered" role="document">
                        <div class="modal-content">

                            <div class="modal-body" id="attachBody">
                                <div>
                                    <!-- the result to be displayed apply here -->
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- form Id (outbox, inprocess, turndown, reject) not allow to show  --}}
                <form action="{{ route('applicationSend') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <input type="hidden" name="application_head_id" value="{{ $application_head->id }}">
                    {{-- Check List | only show for assign and reapply state(case officer) --}}
                    <div class="{{ $formId > 2 ? 'd-none' : '' }}">
                        <div class="mt-3 {{ Auth::user()->id == $application_head->caseOfficer_id ? '' : 'd-none' }}"
                            style="margin-top: 5px;">
                            @foreach ($checklists as $cl)
                                <input type="checkbox" id="check{{ $cl->id }}"
                                    name="checkList{{ $cl->id }}" value="{{ $cl->id }}" class="mb-3">
                                <label for="check{{ $cl->id }}" class="mb-3">
                                    {{ $cl->checklist }}
                                </label>
                                <br>
                            @endforeach
                        </div>
                    </div>

                    {{-- Selected Check List --}}
                    {{-- hide from assign and reapply state --}}
                    <div class="mt-3 {{ $application_head->status_id <= 2 || $application_head->status_id == 10 ? 'd-none' : '' }}"
                        style="margin-top: 5px;">

                        @foreach ($selectedLists as $sl)
                            @if ($sl->isChecked == 1)
                                <input type="checkbox" id="check1" checked disabled>
                                <label for="check1" class="mb-3">
                                    {{ $sl->app_type_checklist->checklist }}
                                </label>
                                <br>
                            @else
                                <input type="checkbox" id="check1" disabled>
                                <label for="check1" class="mb-3 text-danger">
                                    {{ $sl->app_type_checklist->checklist }}
                                </label>
                                <br>
                            @endif
                        @endforeach
                    </div>

                    <div class="container-fluid mt-5" style="border-bottom: 1px solid lightgrey;">

                        @for ($i = 1; $i <= $application_head->InvestorApplyTimes; $i++)
                            @php
                                $remarks = DB::select(DB::raw("SELECT remarks.*, a1.UserName as a1_name,a2.UserName as a2_name, r1.RankNameMM as r1_name, r2.RankNameMM as r2_name FROM remarks left join admins as a1 on remarks.fromAdmin_id=a1.id left join admins as a2 on remarks.toAdmin_id=a2.id left join ranks as r1 on remarks.fromRank_id=r1.id left join ranks as r2 on remarks.toRank_id=r2.id  WHERE remarks.applicationHead_id = $application_head->id and remarks.ApplyTimes = $i"));
                            @endphp
                            @foreach ($remarks as $r)
                                <div class="container-fluid mt-5" style="border-bottom: 1px solid lightgrey;">
                                    <div class="row">
                                        <div class="col-md-2">

                                        </div>
                                        <div class="col-md-4">
                                            <p style="text-decoration: underline;">ရေးသွင်းသူ</p>
                                        </div>
                                        <div class="col-md-4">
                                            <p style="text-decoration: underline;">ကြီးကြပ်သူ</p>
                                        </div>
                                    </div>

                                    <div class="row mt-3">
                                        <div class="col-md-2">
                                            အမည် -
                                        </div>
                                        <div class="col-md-4">
                                            <p>{{ $r->a1_name }}</p>
                                        </div>
                                        <div class="col-md-4">
                                            <p>{{ $r->a2_name }}</p>
                                        </div>
                                    </div>

                                    <div class="row mt-3">
                                        <div class="col-md-2">
                                            ရာထူး -
                                        </div>
                                        <div class="col-md-4">
                                            <p>{{ $r->r1_name }}</p>
                                        </div>
                                        <div class="col-md-4">
                                            <p>{{ $r->r2_name }}</p>
                                        </div>
                                    </div>

                                    <div class="row mt-3">
                                        <div class="col-md-2">
                                            မှတ်ချက် -
                                        </div>
                                        <div class="col-md-10">
                                            <p>{{ $r->comment }}</p>
                                        </div>
                                    </div>
                                    @php
                                        $remark_attachs = DB::table('remark_attachments')
                                            ->where('remark_id', $r->id)
                                            ->get();
                                    @endphp

                                    <div class="row mt-4">
                                        @foreach ($remark_attachs as $ra)
                                            <div class="col-md-3">
                                                {{ $ra->description }}
                                            </div>
                                            <div class="col-md-3">
                                                <a href="{{ URL::to($ra->path) }}"
                                                    class="btn btn-outline-green">View</a>
                                            </div>
                                        @endforeach
                                    </div>

                                    <div class="row mt-3 mb-2">
                                        <div class="col-10">
                                            <small style="color: blue;">Sent :
                                                {{ Carbon\Carbon::parse($r->created_at)->format('d M Y H:i:s') }}</small>
                                        </div>
                                        {{-- <div class="col {{($formId > 1) ? 'd-none':''}}">
                    <a class="btn btn-sm rounded btn-danger button" href="" onclick="return confirm('Are you sure to delete?')">Delete</a>
                  </div> --}}
                                    </div>


                                </div>
                            @endforeach

                            @php
                                $sendback_history = DB::select(DB::raw("SELECT sb.*,admins.UserName FROM send_back_histories as sb join admins on admins.id=sb.sendbackAdmin_id WHERE sb.applicationHead_id = $application_head->id and sb.ApplyTimes = $i"));
                            @endphp
                            @foreach ($sendback_history as $sh)
                                <div style="background-color: lightcyan;">
                                    <div class="p-3">
                                        <p>Send Back by {{ $sh->UserName }}</p>
                                        <p>မှတ်ချက် - {{ $sh->SendBackComment }}</p>
                                    </div>
                                </div>
                            @endforeach
                        @endfor

                    </div>


                    <div class="mt-3 {{ $application_head->status_id == 2 ? '' : 'd-none' }}">
                        <label for="" class="mt-2 text-danger">Assign Comment -
                            {{ $application_head->assign_mgs }}</label>
                    </div>

                    {{-- hide except from inbox form --}}
                    <div class="{{ $formId > 2 ? 'd-none' : '' }}">
                        <div class="row mt-3">
                            <div class="col-md-1 mt-3"></div>
                            <div class="col-md-5 mt-3"><strong><u>စိစစ်သူ</u></strong></div>

                            <div class="col-md-1 mt-3"></div>
                            <div class="col-md-5 mt-3"><strong><u>ပေးပို့မည့်သူ</u></strong></div>

                            <div class="col-md-1 mt-3">အမည်</div>
                            <div class="col-md-5 mt-3">{{ Auth::user()->UserName }}</div>

                            <div class="col-md-1 mt-3">အမည်</div>
                            <div class="col-md-5 mt-3">
                                <select class="form-control id" name="ToAdminID" style="font-size: 15px !important;"
                                    required>
                                    <option value="">Choose</option>
                                    @foreach ($admins as $ad)
                                        <option value="{{ $ad->id }}">{{ $ad->UserName }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-1 mt-3">ရာထူး</div>
                            @if (Auth::user()->id == 1)
                                <div class="col-md-5 mt-3">System Adminstrator</div>
                            @else
                                <div class="col-md-5 mt-3">{{ Auth::user()->rank->RankNameMM }}</div>
                            @endif

                            <div class="col-md-1 mt-3">ရာထူး</div>
                            <div class="col-md-5 mt-3"><input type="text" class="" name="ToRankID"
                                    id="torank" style="border: none; height: 30px;" readonly></div>
                        </div>
                        <br>



                        {{-- hide in apply / instruction received (case officer assign state) --}}
                        <div class="row mt-5 {{ $application_head->status_id == 1 || $application_head->status_id == 5 ? 'd-none' : '' }}"
                            style="margin-top: 5px;">

                            <div class="col-md-2 lable">မှတ်ချက် : </div>
                            <div class="col-md-8 radio">
                                <input type="radio" id="choose" name="Remark" value="option1" checked>
                                <label for="choose">မှတ်ချက်ရွေးရန်</label>
                                &nbsp;&nbsp;

                                <input type="radio" id="write" name="Remark" value="option2">
                                <label for="write">မှတ်ချက်ထည့်သွင်းရန်</label>
                                <br>

                                <select class="form-control col-md-8 box option1" name="Comment1"
                                    style="font-size: 15px !important;">
                                    <option value="-">Choose</option>

                                    <option value="တင်ပြအပ်ပါသည်။" class="">တင်ပြအပ်ပါသည်။</option>
                                    <option value="ဆက်လက်ဆောင်ရွက်ပါ။" class="">ဆက်လက်ဆောင်ရွက်ပါ။</option>
                                    <option value="ခွင့်ပြုသည်။">ခွင့်ပြုသည်။</option>
                                    <option value="ခွင့်မပြုပါ။">ခွင့်မပြုပါ။</option>
                                </select>

                                <div class="col-md-8">
                                    <textarea name="Comment2" style="height: 200px; width: 800px;" class="form-control box option2"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- only for case assign officer assign state) --}}
                    <div class="row mt-5 {{ $application_head->status_id == 1 || $application_head->status_id == 5 ? '' : 'd-none' }}"
                        style="margin-top: 5px;">

                        <div class="col-md-2 lable">မှတ်ချက် : </div>
                        <div class="col-md-8">
                            <div class="col-md-8">
                                <textarea name="assign_mgs" style="height: 200px; width: 800px;" class="form-control box"
                                    placeholder="Enter Assign Comment"></textarea>
                            </div>
                        </div>
                    </div>
                    <br>

                    {{-- Dynamic Attachments --}}
                    <div class="my-5 {{ $formId > 2 || $application_head->status_id == 1 ? 'd-none' : '' }}">
                        <h5>Attachments</h5>
                        <div id="dynamic-attach-area" class="mt-3 px-2">
                            <div class="d-flex">
                                <input type="file" class="form-control" accept="application/pdf" name="addatt[]" />
                                <input type="text" class="form-control ms-3" placeholder="description"
                                    name="addDesc[]">
                                {{-- <button class="ms-2 btn btn-sm btn-danger" style="">Delete</button> --}}
                            </div>
                        </div>
                        <div class="mt-3 d-flex justify-content-center">
                            <button type="button" onclick="addDynamicAttach()" id="dynamic-attach-add-more-btn"
                                class="btn btn-outline-green">+ Add More</button>
                        </div>
                    </div>


                    {{-- ----------------------- BUTTONS ------------------- --}}
                    <div id="buttons-section" class="my-4">

                        {{-- allow access case assignment officer (apply/ instruction received) --}}
                        @if (($application_head->status_id == 1 || $application_head->status_id == 5) &&
                            Auth::user()->rank->IsCaseAssignmentOfficer == 1)
                            <button type="submit" class="btn btn-primary d-inlne"
                                style="font-weight: lighter; font-size: 16px; width: 120px;" name="assign"
                                value="assign">Assign ချမည်</button>
                        @endif

                        {{-- Instruction Request --}}

                        <a href="" class="btn btn-info {{ $application_head->status_id == 1 ? '' : 'd-none' }}"
                            style="font-weight: lighter; font-size: 16px; width: 160px;" data-bs-toggle="modal"
                            data-bs-target="#requestModal">Request Instruction</a>

                        {{-- Instruction Return --}}
                        <a href=""
                            class="btn btn-info {{ $application_head->status_id == 4 && Auth::user()->rank_id == 8 ? '' : 'd-none' }}"
                            style="font-weight: lighter; font-size: 16px; width: 160px;" data-bs-toggle="modal"
                            data-bs-target="#returnModal">Return Instruction</a>



                        <button type="submit"
                            class="btn btn-primary {{ $application_head->status_id == 1 || $application_head->status_id == 5 || $application_head->status_id == 9 || $application_head->status_id == 11 || $application_head->status_id == 12 || $application_head->status_id == 7 ? 'd-none' : '' }}"
                            style="font-weight: lighter; font-size: 15px; width: 80px;" name="submit"
                            value="submit">Submit
                        </button>

                        @if (Auth::user()->rank_id >= 2)
                            <a href=""
                                class="btn btn-success ml-3 my-4 {{ $application_head->status_id == 1 || $application_head->status_id == 5 || $application_head->status_id == 9 ? 'd-none' : '' }}"
                                data-bs-toggle="modal" data-bs-target="#approveModal"
                                style="font-weight: lighter; font-size: 15px;">Approve</a>
                        @endif

                        @if (Auth::user()->rank_id >= 2)
                            <a href=""
                                class="btn btn-warning ml-3 my-4 {{ $application_head->status_id == 1 || $application_head->status_id == 5 || $application_head->status_id == 12 || $application_head->status_id == 9 || $application_head->status_id == 11 || $application_head->status_id == 7 ? 'd-none' : '' }}"
                                data-bs-toggle="modal" data-bs-target="#sendBackModal"
                                style="font-weight: lighter; font-size: 15px;">Send Back</a>
                        @endif

                        @if (Auth::user()->rank_id >= 2)
                            <a href=""
                                class="btn btn-danger ml-3 my-4 {{ $application_head->status_id == 1 || $application_head->status_id == 5 || $application_head->status_id == 12 || $application_head->status_id == 9 || $application_head->status_id == 11 || $application_head->status_id == 7 ? 'd-none' : '' }}"
                                data-bs-toggle="modal" data-bs-target="#rejectModal"
                                style="font-weight: lighter; font-size: 15px;">Reject</a>
                        @endif
                    </div>



                    {{-- hide except from inbox form --}}
                    {{-- <div class="{{($formId > 1) ? 'd-none':''}}">

        <button type="submit" class="btn btn-primary {{($application_head->status_id == 1 || $application_head->status_id == 5) ? 'd-none':''}}" style="font-weight: lighter; font-size: 15px; width: 80px;" name="submit" value="submit">Submit
        </button>
      </div> --}}

                </form>


                <!-- instruction request Modal -->
                <div class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" id="requestModal" tabindex="-1" role="dialog" aria-labelledby="requestModal"
                    aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="exampleModalLabel">လမ်းညွှန်မှုတောင်းခံရန်</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <form action="{{ route('instructionRequest', $application_head->id) }}" method="POST">
                                    @csrf

                                    <div class="form-group">
                                        <textarea class="form-control" name="Comment" style="height: 300px;" placeholder="မှတ်ချက်ရေးပါ ...." required></textarea>
                                    </div>

                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary"
                                            data-bs-dismiss="modal">Close</button>
                                        <button type="submit" class="btn btn-primary">Submit</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- instruction retrun Modal -->
                <div class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" id="returnModal" tabindex="-1" role="dialog" aria-labelledby="returnModal"
                    aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="exampleModalLabel">လမ်းညွှန်မှုပြန်ပို့ရန်</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <form action="{{ route('instructionReturn', $application_head->id) }}" method="POST">
                                    @csrf

                                    <div class="form-group">
                                        <textarea class="form-control" name="Comment" style="height: 300px;" placeholder="မှတ်ချက်ရေးပါ ...." required></textarea>
                                    </div>

                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary"
                                            data-bs-dismiss="modal">Close</button>
                                        <button type="submit" class="btn btn-primary">Submit</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- approve request Modal -->
                <div class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" id="approveModal" tabindex="-1" role="dialog" aria-labelledby="requestModal"
                    aria-hidden="true">
                    <div class="modal-dialog {{ $changeLocofInv ? 'modal-lg' : '' }} modal-dialog-centered"
                        role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="exampleModalLabel">အစည်းအဝေးမှတ်တမ်းဖြည့်သွင်းရန်</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <form action="{{ route('approve', $application_head->id) }}" method="POST">
                                    @csrf
                                    <div class="row mb-3">
                                        <div class="col-6">
                                            <fieldset class="form-group">
                                                <label><span>အစည်းအဝေးကျင်းပသည့်ရက်စွဲ</span></label>
                                                <input type="date" class="form-control mt-3" name="meetingDate"
                                                    required>
                                            </fieldset>
                                        </div>
                                        <div class="col-6">
                                            <fieldset class="form-group">
                                                <label><span>အကြိမ်မြောက်</span></label>
                                                <input type="text" class="form-control mt-3" name="meetingTimes"
                                                    required>
                                            </fieldset>
                                        </div>
                                    </div>
                                    @if ($changeLocofInv)
                                        <div class="row">
                                            <div class="col-md-12">
                                                <label class="mb-1">Permit တွင် ဖြည့်စွက်မည့် မြေနေရာအား
                                                    ပြန်လည်ပြင်ဆင်လိုပါက ပြန်ထည့်သွင်းရန်</label>
                                                <textarea name="permitLand" class="form-control" rows="3">
                    {{ $newPermitLand->LandName }}
                  </textarea>
                                            </div>
                                        </div>
                                    @endif
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary"
                                            data-bs-dismiss="modal">Close</button>
                                        <button type="submit" class="btn btn-primary">Submit</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                {{-- Note Sheet Modal --}}
                <div class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" id="NoteSheetModal" tabindex="-1" role="dialog"
                    aria-labelledby="NoteSheetModal" aria-hidden="true">
                    <div class="modal-dialog modal-lg" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="exampleModalLabel">စိစစ်ချက်များ ထည့်သွင်းရန်</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <form action=" {{ route('printAmendNotesheet', $application_head->id) }}"
                                    method="POST">
                                    @csrf
                                    <div class="row form-group">
                                        <div class="col-md-4">
                                            <label class="mb-1 ">ရေးသွင်းသူ</label>
                                            <select name="written_by" class="form-control">
                                                @foreach ($adminPerson as $admin)
                                                    <option value="{{ $admin->id }}"
                                                        @if ($notesheet != null) {{ $notesheet->writtenBy_id == $admin->id ? 'selected' : '' }} @endif>
                                                        {{ $admin->UserName }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="mb-1 ">စိစစ်သူ</label>
                                            <select name="check_by" id="" class="form-control">
                                                @foreach ($adminPerson as $admin)
                                                    <option value="{{ $admin->id }}"
                                                        @if ($notesheet != null) {{ $notesheet->checkBy_id == $admin->id ? 'selected' : '' }} @endif>
                                                        {{ $admin->UserName }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="mb-1 ">ကြီးကြပ်သူ</label>
                                            <select name="manage_by" id="" class="form-control">
                                                @foreach ($adminPerson as $admin)
                                                    <option value="{{ $admin->id }}"
                                                        @if ($notesheet != null) {{ $notesheet->manageBy_id == $admin->id ? 'selected' : '' }} @endif>
                                                        {{ $admin->UserName }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="form-group mt-3">
                                        <label class="mb-1">စိစစ်တင်ပြချက်များရေးပါ။</label>
                                        <textarea class="form-control summernote1" name="Comment" style="height: 300px;" required>
                @if ($notesheet != null && $notesheet->ChecklistComment != null)
{!! $notesheet->ChecklistComment !!}
@endif
              </textarea>
                                    </div>


                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary"
                                            data-bs-dismiss="modal">Close</button>
                                        <button type="submit" class="btn btn-primary" name="noteSheetSubmit"
                                            value="{{ $notesheet != null ? '1' : '' }}">Submit</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- send back Modal -->
                <div class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" id="sendBackModal" tabindex="-1" role="dialog"
                    aria-labelledby="sendBackModal" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered" role="document" style="max-width: 600px;">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="exampleModalLabel">မှတ်ချက်ထည့်သွင်းရန်</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <form action="{{ route('sendback', $application_head->id) }}" method="POST">
                                    @csrf
                                    <small class="text-danger">ပြန်လည်ပြင်ဆင်ရမည့် အကြောင်းအရာ အားရွေးချယ်ပါ။</small>

                                    <table class="table table-bordered table-responsive text-center mt-3">
                                        <thead>
                                            <tr>
                                                <th></th>
                                                <th>အကြောင်းအရာ</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @if ($isInvestor)
                                                <tr>
                                                    <td>
                                                        <input type="checkbox" name="name" value="1">
                                                    </td>
                                                    <td>
                                                        ရင်းနှီးမြှုပ်နှံသူအမည်
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>
                                                        <input type="checkbox" name="address" value="1">
                                                    </td>
                                                    <td>
                                                        လိပ်စာ
                                                    </td>

                                                </tr>
                                                <tr>
                                                    <td>
                                                        <input type="checkbox" name="nationality" value="1">
                                                    </td>
                                                    <td>
                                                        နိုင်ငံသား
                                                    </td>
                                                </tr>
                                            @elseif($isCompany)
                                                <tr>
                                                    <td>
                                                        <input type="checkbox" name="companyName" value="1">
                                                    </td>
                                                    <td>
                                                        ကုမ္ပဏီအမည်
                                                    </td>
                                                </tr>
                                            @elseif($isParent)
                                                <tr>
                                                    <td>
                                                        <input type="checkbox" name="parentComName" value="1">
                                                    </td>
                                                    <td>
                                                        ပင်မအဖွဲ့အစည်းအမည်
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>
                                                        <input type="checkbox" name="parentRegNo" value="1">
                                                    </td>
                                                    <td>
                                                        ကုမ္ပဏီမှတ်ပုံတင်အမှတ်
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>
                                                        <input type="checkbox" name="parentAddress" value="1">
                                                    </td>
                                                    <td>
                                                        လိပ်စာ
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>
                                                        <input type="checkbox" name="parentCountry" value="1">
                                                    </td>
                                                    <td>
                                                        ဖွဲ့စည်းရာအရပ်
                                                    </td>
                                                </tr>
                                            @elseif($isFormofInvest)
                                                <tr>
                                                    <td>
                                                        <input type="checkbox" name="formOfInvest" value="1">
                                                    </td>
                                                    <td>
                                                        ရင်းနှီးမြှုပ်နှံမှုပုံစံ
                                                    </td>
                                                </tr>
                                            @elseif($increaseInvPeriod)
                                                <tr>
                                                    <td>
                                                        <input type="checkbox" name="increasePeriod" value="1">
                                                    </td>
                                                    <td>တိုးမြှင့်မည့်ရင်းနှီးမြှုပ်နှံမှုသက်တမ်း </td>
                                                </tr>
                                            @elseif($changeBusinessShow)
                                                <tr>
                                                    <td>
                                                        <input type="checkbox" name="businessType" value="1">
                                                    </td>
                                                    <td>{{ $amend->BusinessTypeDes }}</td>
                                                </tr>
                                            @endif

                                            @foreach ($attaches as $attach)
                                                <tr>
                                                    <td>
                                                        <input type="checkbox" name="attach{{ $attach->id }}"
                                                            class="mr-4" id="des{{ $attach->id }}">
                                                    </td>
                                                    <td>
                                                        <label
                                                            for="des{{ $attach->id }}">{{ $attach->attach_description->nameMM }}</label>
                                                    </td>
                                                </tr>
                                            @endforeach

                                        </tbody>
                                    </table>

                                    <div class="form-group">
                                        <textarea class="form-control" name="Comment" style="height: 150px;" placeholder="မှတ်ချက်ရေးပါ ...." required></textarea>
                                    </div>

                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary"
                                            data-bs-dismiss="modal">Close</button>
                                        <button type="submit" class="btn btn-primary">Send Back</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>


                {{-- reject --}}
                {{-- allow access from AD --}}

                <!-- reject Modal -->
                <div class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" id="rejectModal" tabindex="-1" role="dialog" aria-labelledby="rejectModal"
                    aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="exampleModalLabel">မှတ်ချက်ထည့်သွင်းရန်</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <form action="{{ route('reject', $application_head->id) }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="application_head_id" value="application_head->id">
                                    <div class="form-group">
                                        <textarea class="form-control" name="Comment" style="height: 300px;" placeholder="မှတ်ချက်ရေးပါ ...." required></textarea>
                                    </div>

                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary"
                                            data-bs-dismiss="modal">Close</button>
                                        <button type="submit" class="btn btn-primary">Submit</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>


            </div>

        </div>
    </div>

    {{-- reply letter --}}
    <div id="AmendCard" class="tabcontent mb-5">

        <div class="container" style="line-height: 30px;">
            <div style="display: flex;justify-content: center;">
                <img src="{{ asset('images/mm.png') }}" height="170">
            </div>
            @if ($application_head->PermitDate == null)
                <input type="text" hidden id="permit_Y"
                    value="{{ \Carbon\Carbon::parse($profile->PermitDate)->format('Y') }}" />
                <input type="text" hidden id="permit_M"
                    value="{{ \Carbon\Carbon::parse($profile->PermitDate)->format('m') }}" />
                <input type="text" hidden id="permit_D"
                    value="{{ \Carbon\Carbon::parse($profile->PermitDate)->format('d') }}" />
            @else
                <input type="text" hidden id="permit_Y"
                    value="{{ \Carbon\Carbon::parse($application_head->PermitDate)->format('Y') }}" />
                <input type="text" hidden id="permit_M"
                    value="{{ \Carbon\Carbon::parse($application_head->PermitDate)->format('m') }}" />
                <input type="text" hidden id="permit_D"
                    value="{{ \Carbon\Carbon::parse($application_head->PermitDate)->format('d') }}" />
            @endif
            <input type="text" hidden id="approve_Y"
                value="{{ \Carbon\Carbon::parse($application_head->ApprovedDate)->format('Y') }}" />
            <input type="text" hidden id="approve_M"
                value="{{ \Carbon\Carbon::parse($application_head->ApprovedDate)->format('m') }}" />
            <input type="text" hidden id="approve_D"
                value="{{ \Carbon\Carbon::parse($application_head->ApprovedDate)->format('d') }}" />

            <input type="text" hidden id="meeting_Y"
                value="{{ \Carbon\Carbon::parse($application_head->meetingDate)->format('Y') }}" />
            <input type="text" hidden id="meeting_M"
                value="{{ \Carbon\Carbon::parse($application_head->meetingDate)->format('m') }}" />
            <input type="text" hidden id="meeting_D"
                value="{{ \Carbon\Carbon::parse($application_head->meetingDate)->format('d') }}" />


            <div class="text-center mb-5" style="font-size:19px;">
                <p class="headfont">{{ $micInfo->government }}</p>
                <p class="headfont"><b>{{ $micInfo->minestry }}</b></p>
                <p style="headfont"><b><span id="permitDate"></span>ပါ @if ($profile->formOfInvestment == 'Permit')
                            ခွင့်ပြုမိန့်အမှတ် (
                        @else
                            အတည်ပြုမိန့်အမှတ် (
                        @endif
                        {{ $application_head->PermitNo == null ? $profile->PermitNo : $application_head->PermitNo }} )
                        တွင်
                        ပြင်ဆင်ချက်</b></p>
                <p class="headfont"><b>
                        @if ($isCompany)
                            {{ $companyAmendHistory->CompanyName }}
                        @else
                            {{ $profile->CompanyName }}
                        @endif
                    </b>
                </p>
            </div>

            <div style="padding-left:5%;" class="fSize">
                <p style="display: inline-block;">၁။</p>
                <p style="display: inline-block;margin-left:20px;"><span class="ms-4">
                        @if ($increaseInvPeriod)
                            ရင်းနှီးမြှုပ်နှံမှုသက်တမ်းကို
                        @elseif($changeBusinessShow)
                            ရင်းနှီးမြှုပ်နှံမှုလုပ်ငန်းအမျိုးအစားကို
                        @elseif($changeLocofInv)
                            ရင်းနှီးမြှုပ်နှံသည့်အရပ်ဒေသကို
                        @else
                            ကုမ္ပဏီအချက်အလက်ကို
                        @endif အောက်ပါအတိုင်း ပြောင်းလဲပြင်ဆင်လိုက်သည်-
                    </span></p>
            </div>
            <div style="padding-left: 10%;" class="fSize">
                <table style="line-height:40px;">
                    @if ($isCompany)
                        <tr style="margin-left: 30px;">
                            <td style="width:400px;"><span style="margin-left: 13px;"><b>(ဎ) မြန်မာနိုင်ငံတွင်
                                        ဖွဲ့စည်းမည့် ကုမ္ပဏီအမည်</b></span></td>
                            <td><span> {{ $companyAmend->CompanyName }}</span></td>
                        </tr>
                    @elseif($isInvestor)
                        @if ($investorAmend->InvestorName != null)
                            <tr style="margin-left: 30px;">
                                <td style="width:250px;"><span style="margin-left: 13px;"><b>(က)
                                            ရင်းနှီးမြှုပ်နှံသူအမည်</b></span></td>
                                <td><span style="margin-left: 10px;"> {{ $investorAmend->InvestorName }}</span></td>
                            </tr>
                        @endif
                        @if ($investorAmend->InvestorNationality_id != null)
                            <tr style="margin-left: 30px;">
                                <td style="width:250px;"> <span style="margin-left: 13px;"><b>(ခ) နိုင်ငံသား</b></span>
                                </td>
                                <td><span style="margin-left: 10px;">
                                        {{ $investorAmend->nationality->NationalityName }}</span></td>
                            </tr>
                        @endif
                        @if ($investorAmend->InvestorNationality_id == 119)
                            <tr style="margin-left: 30px;">
                                <td style="width:250px;"> <span style="margin-left: 13px;"><b>(ဂ) နေရပ်လိပ်စာ</b></span>
                                </td>
                                <td><span style="margin-left: 10px;"> {{ $investorAmend->LocalAddress }}</span></td>
                            </tr>
                        @else
                            <tr style="margin-left: 30px;">
                                <td style="width:250px;"> <span style="margin-left: 13px;"><b>(ဂ) နေရပ်လိပ်စာ</b></span>
                                </td>
                                <td><span style="margin-left: 10px;"> {{ $investorAmend->ForeignAddress }}</span></td>
                            </tr>
                        @endif
                    @elseif($isParent)
                        <tr>
                            <td style="width:300px;"> <span style="margin-left: 13px;"><b>(ဃ)
                                        ပင်မအဖွဲ့အစည်းအမည်နှင့်လိပ်စာ</b></span></td>
                            <td><span
                                    style="margin-left: 40px;">{{ $parentComAmend->ParentCompanyName }},{{ $parentComAmend->parentAddress }}</span>
                            </td>
                        </tr>
                        <tr>
                            <td style="width:250px;"> <span style="margin-left: 13px;"><b>(င) ဖွဲ့စည်းရာအရပ်</b></span>
                            </td>
                            <td><span style="margin-left: 40px;"> {{ $parentComAmend->country->CountryName }}</span></td>
                        </tr>
                    @elseif($isFormofInvest)
                        <tr style="margin-left: 30px;">
                            <td style="width:250px;"> <span style="margin-left: 13px;"><b>(ဍ)
                                        ရင်းနှီးမြှုပ်နှံမှုပုံစံ</b></span></td>
                            <td><span style="margin-left: 40px;"> {{ $investForm->InvestmentType }}</span></td>
                        </tr>
                    @elseif($increaseInvPeriod)
                        <tr>
                            <td style="width: 250px;vertical-align: top; vertical-align:top;"> <span
                                    style="margin-left: 13px;"><b>(ဌ) ရင်းနှီးမြှုပ်နှံမှုသက်တမ်း</b></span> </td>
                            <td> <b>{{ $history->InvestmentPeriod }} + {{ $amend->InvestmentPeriod }} (<span
                                        id="newStart1"></span> မှ <span id="newEnd1"></span> အထိ)
                                </b></td>
                        </tr>
                    @elseif($changeBusinessShow)
                        <tr style="margin-left: 30px;">
                            <td> <span style="margin-left: 13px;"><b>(စ) ရင်းနှီးမြှုပ်နှံသည့်လုပ်ငန်းအမျိုးအစား</b></span>
                            </td>
                            <td><b><span style="margin-left: 40px;"> {{ $amend->BusinessTypeDes }} </span>
                                </b></td>
                        </tr>
                    @elseif($changeLocofInv)
                        <tr style="margin-left: 30px;">
                            <td> <span style="margin-left: 13px;"><b>(ဆ) ရင်းနှီးမြှုပ်နှံသည့်အရပ်ဒေသ</b></span></td>
                            <td><b><span style="margin-left: 40px;"> {{ $newPermitLand->LandName }} </span>
                                </b></td>
                        </tr>
                    @endif

                </table>
            </div>

            <div style="padding-left: 5%; margin-top: 10px;" class="fSize">

                <p style="display: inline-block;">၂။</p>
                <p style="display: inline-block;margin-left:20px;"><span class="ms-4">ကုမ္ပဏီအနေဖြင့်
                        မူလကော်မရှင်ဆုံးဖြတ်ချက်တွင် ဖော်ပြထားသည့် စည်းကမ်းသတ်မှတ်ချက်များနှင့်အညီ လိုက်နာဆောင်‌ရွက်ရမည်။
                    </span></p>
            </div>

            <div style="padding-left: 5%;" class="fSize">
                <p style="margin-left:63px;">
                    <span><b>မှတ်ချက်။</b></span><span style="margin-left: 25px;">
                        ({{ $application_head->meetingTimes }}) ကြိမ်မြောက် မြန်မာနိုင်ငံရင်းနှီးမြှုပ်နှံမှုကော်မရှင်
                        အစည်းအဝေးဆုံးဖြတ်ချက်<br><span style="margin-left: 95px;" id="meetingDate"></span>။</span>
                </p>
            </div>
            <div class="my-5 text-center fSize" style="line-height:40px;">
                <div class="row mt-3">
                    <div class="col">

                    </div>
                    <div class="col-md-3">
                        <img src="#" width="100">
                    </div>
                </div>
                <div class="row">
                    <div class="col">

                    </div>
                    <div class="col-md-3">
                        <span>{{ $micInfo->adminPosition }}</span>
                    </div>
                </div>

                <div class="row">
                    <div class="col">

                    </div>
                    <div class="col-md-3">
                        <span>({{ $micInfo->adminName }})</span>
                    </div>
                </div>
            </div>
            <div class="my-2 fSize" style="padding-left: 5%;">
                <div class="row ms-2">
                    <div class="col">

                        <p class="ms-5">ရက်စွဲ၊ <span id="approveDate"></span> </p>
                        <p class="ms-5">နေရာ၊ ရန်ကုန်မြို့ </p>

                    </div>

                </div>
            </div>
        </div>
        <a href="@if ($isInvestor) {{ route('investor.amend.print', $application_head->id) }}
    @elseif($isCompany){{ route('company.amend.print', $application_head->id) }}
    @elseif($isParent){{ route('parent.amend.print', $application_head->id) }}
    @elseif($increaseInvPeriod){{ route('printIncreaseInvPeriod', $application_head->id) }}
    @elseif($changeBusinessShow){{ route('printChangeTypeOfBusiness', $application_head->id) }}
    @elseif($changeLocofInv){{ route('printChangeLocOfInvAmend', $application_head->id) }}
    @elseif($isFormofInvest){{ route('formffInvest.amend.print', $application_head->id) }} @endif"
            class="btn btn-primary my-5" style="margin-left:60px;" target="blank">Print</a>
    </div>
    {{-- reply letter --}}
    @if ($changeLocofInv)
        <div id="ReplyLetter" class="tabcontent mb-5 position-relative" style="">
            <div class="container">
                <div class="row">
                    <div class="col-md-3 col-sm-2">
                        <img src="{{ asset('images/MIC-Logo.png') }}" height="170">
                    </div>
                    <div class="col-md-6 text-center col-sm-7 mt-5" style="font-size:18px;">
                        <p class="headfont">{{ $micInfo->government }}</p>
                        <p class="headfont"><b>{{ $micInfo->minestry }}</b></p>
                        <p class="headfont">{{ $micInfo->address }}</p>
                    </div>
                </div>
                <input type="text" hidden id="approveLetterNo" value="{{ $letter_head }}" />
                <input type="text" hidden id="approveLetterNo_sourceID"
                    value="{{ $application_head->ApprovedLetterNo }}" />

                <input type="text" hidden id="approveDate_Y"
                    value="{{ \Carbon\Carbon::parse($application_head->ApprovedDate)->format('Y') }}" />
                <input type="text" hidden id="approveDate_M"
                    value="{{ \Carbon\Carbon::parse($application_head->ApprovedDate)->format('m') }}" />
                <input type="text" hidden id="approveDate_D"
                    value="{{ \Carbon\Carbon::parse($application_head->ApprovedDate)->format('d') }}" />

                <input type="text" hidden id="permit_Y"
                    value="{{ \Carbon\Carbon::parse($application_head->PermitDate)->format('Y') }}" />
                <input type="text" hidden id="permit_M"
                    value="{{ \Carbon\Carbon::parse($application_head->PermitDate)->format('m') }}" />
                <input type="text" hidden id="permit_D"
                    value="{{ \Carbon\Carbon::parse($application_head->PermitDate)->format('d') }}" />

                <input type="text" hidden id="final_Y"
                    value="{{ \Carbon\Carbon::parse($application_head->FinalApplyDate)->format('Y') }}" />
                <input type="text" hidden id="final_M"
                    value="{{ \Carbon\Carbon::parse($application_head->FinalApplyDate)->format('m') }}" />
                <input type="text" hidden id="final_D"
                    value="{{ \Carbon\Carbon::parse($application_head->FinalApplyDate)->format('d') }}" />

                {{-- <input type="text" hidden id="totalAmount" value="{{ $amount}}" /> --}}
                <input type="text" hidden id="date_sourceID"
                    value="{{ \Carbon\Carbon::parse(now())->format('d-m-Y') }}" />

                <script type="text/javascript">
                    $(document).ready(function() {
                        var dd = document.getElementById("date_sourceID").value;
                        document.getElementById("date1").innerHTML = uniConvert(dd);

                        var py = document.getElementById("form6_Y").value;
                        var pm = document.getElementById("form6_M").value;
                        var pd = document.getElementById("form6_D").value;
                        var pd = pd.replace(/^0+/, '');
                        document.getElementById("Form6PermitDate").innerHTML = uniConvert(pd) + "-" + uniConvert(pm) + "-" +
                            uniConvert(py);
                    });
                </script>
                <div class="row mt-3">
                    <div class="col-md-6">
                        <p>တယ်လီဖုန်း&nbsp;- {{ $micInfo->phone }}</p>
                    </div>
                    <div class="col-md-6" style="text-align: right;">
                        <!-- <p style="margin-right:50px;" id="ApproveLetterNo"></p> -->
                        <p>စာအမှတ်၊ <span id="ApproveLetterNo"></span></p>

                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <p>ဖက်(စ်)&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;- {{ $micInfo->fax }}</p>
                    </div>
                    <div class="col-md-6" style="text-align: right;">
                        <p>ရက်စွဲ၊ <span id="ApproveDate"></span></p>
                    </div>
                </div>
                <br>
                <p>သို့</p>
                @if ($receiver != null && $receiver->SendTo != null)
                    {!! $receiver->SendTo !!}
                @else
                    <p style="margin-left:70px;">မန်နေဂျင်းဒါရိုက်တာ</p>
                    @if ($application_head->status_id == 9)
                        <p style="margin-left:70px;">{{ $application_head->CompanyName }}</p>
                    @else
                        <p style="margin-left:70px;">{{ $application_head->profile->CompanyName }}</p>
                    @endif
                @endif
                <div class="row">
                    <div class="col-md-12">
                        <p style="display:inline-block;">အကြောင်းအရာ။</p>
                        <p style="display:inline-block;margin-left:40px;"><b>{{ $application_head->subject }}</b></p>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <p style="display:inline-block;">ရည် ညွှန်း ချက်။</p>
                        <p style="display:inline-block;margin-left:40px;">ကုမ္ပဏီ၏ <span class="finalApplyDate"></span>
                            ရက်စွဲပါစာအမှတ် {{ $application_head->ReferenceID }}</p>
                    </div>
                </div>
                <br>
                <p>၁။<span class="ms-4">ကုမ္ပဏီ၏ အချက်အလက်များမှာ အောက်ပါအတိုင်းဖြစ်ပါသည်-</span></p>
                @if ($application_head->status_id == 9)
                    <div class="row" style="margin-left: 28px;">
                        <div class="col-md-3">
                            <p style="margin-left:20px;">(က) ကုမ္ပဏီအမည်</p>
                        </div>
                        <div class="col-md-9">
                            <p> {{ $application_head->CompanyName }} </p>
                        </div>

                        <div class="col-md-3">
                            <p style="margin-left:20px;">(ခ) ခွင့်ပြုမိန့်/အတည်ပြုမိန့်
                                <br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;အမှတ် နှင့် ရက်စွဲ
                            </p>
                        </div>
                        <div class="col-md-9">
                            <p> {{ $application_head->PermitNo }} <span id="PermitDate"></span></p>
                        </div>

                        <div class="col-md-3">
                            <p style="margin-left:20px;">(ဂ) ရင်းနှီးမြှုပ်နှံမှုပုံစံ</p>
                        </div>
                        <div class="col-md-9">
                            <p> {{ $application_head->investment_type->descriptionNameMM }}</p>
                        </div>

                        <div class="col-md-3">
                            <p style="margin-left:20px;">(ဃ) လုပ်ငန်းတည်နေရာ</p>
                        </div>
                        <div class="col-md-9">
                            <p> {{ $application_head->LocalAddress }}</p>
                        </div>

                        <div class="col-md-3">
                            <p style="margin-left:20px;">(င) လုပ်ငန်းအမျိုးအစား</p>
                        </div>
                        <div class="col-md-9">
                            <p> {{ $application_head->status_id == 9 ? $application_head->business_activity->nameMM : '' }}
                            </p>
                        </div>
                    </div>
                @else
                    <div class="row" style="margin-left: 28px;">
                        <div class="col-md-3">
                            <p style="margin-left:20px;">(က) ကုမ္ပဏီအမည်</p>
                        </div>
                        <div class="col-md-9">
                            <p> {{ $application_head->profile->CompanyName }} </p>
                        </div>

                        <div class="col-md-3">
                            <p style="margin-left:20px;">(ခ) ခွင့်ပြုမိန့်/အတည်ပြုမိန့်
                                <br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;အမှတ် နှင့် ရက်စွဲ
                            </p>
                        </div>
                        <div class="col-md-9">
                            <p> {{ $application_head->profile->PermitNo }} <span id="PermitDate"></span></p>
                        </div>

                        <div class="col-md-3">
                            <p style="margin-left:20px;">(ဂ) ရင်းနှီးမြှုပ်နှံမှုပုံစံ</p>
                        </div>
                        <div class="col-md-9">
                            <p> {{ $application_head->profile->investment_type->descriptionNameMM }}</p>
                        </div>

                        <div class="col-md-3">
                            <p style="margin-left:20px;">(ဃ) လုပ်ငန်းတည်နေရာ</p>
                        </div>
                        <div class="col-md-9">
                            <p> {{ $application_head->permit_land->LandName }}</p>
                        </div>

                        <div class="col-md-3">
                            <p style="margin-left:20px;">(င) လုပ်ငန်းအမျိုးအစား</p>
                        </div>
                        <div class="col-md-9">
                            <p> {{ $application_head->profile->businessActivity->nameMM }}</p>
                        </div>
                    </div>
                @endif
                <br>
                @if ($receiver != null && $receiver->Description != null)
                    <p style="line-height: 2">{!! $receiver->Description !!}</p>
                @else
                    <p>၂။ <span class="ms-4">ကုမ္ပဏီက မြန်မာနိုင်ငံရင်းနှီးမြှုပ်နှံမှုနည်းဉပဒေ ၁၇၇ အရ တင်ပြလာခြင်းနှင့်
                            စပ်လျဉ်း၍ ရင်းနှီးမြှုပ်နှံသည့်အရပ်ဒေသကို အောက်ပါအတိုင်း ပြောင်းရွှေ့ခွင့်ပြုသည်-</span></p>
                @endif

                <table class="table table-bordered cell-border text-center mt-3"
                    style="max-width: 90%; margin-left: 50px; border:black;">
                    <tr>
                        <th width="50%">မူလ</th>
                        <th width="50%">ပြင်ဆင်ချက်</th>
                    </tr>
                    <tr>
                        <td>{{ $oldPermitLand->LandName }}</td>
                        <td>{{ $newPermitLand->LandName }}</td>
                    </tr>
                </table>
                <p>၃။ <span class="ms-4">မြေငှားစာချုပ်ပြင်ဆင်ချက် ချုပ်ဆိုပြီးပါက ကော်မရှင်သို့ မိတ္တူ ၅ စုံပေးပို့ရန်
                        အကြောင်းကြားပါသည်။</span></p>
                <div class="my-5 text-center" style="line-height:40px;">
                    <div class="row mt-3">
                        <div class="col">

                        </div>
                        <div class="col-md-3">
                            <img src="#" width="100">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col">

                        </div>
                        <div class="col-md-3">
                            <span> {{ $micInfo->adminPosition }}</span>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col">

                        </div>
                        <div class="col-md-3">
                            <span>({{ $micInfo->adminName }})</span>
                        </div>
                    </div>
                </div>
                <div class="my-5">
                    <div class="row mt-3 ms-2">
                        <div class="col">
                            <p>မိတ္တူကို <button
                                    class="btn btn-sm btn-outline-primary ms-4 {{ Auth::user()->rank->IsCaseOfficer == 1 ? '' : 'd-none' }}"
                                    data-bs-toggle="modal" data-bs-target="#sendToModal">Edit</button></p>
                            @if ($receiver != null && $receiver->CopyTo != null)
                                {!! $receiver->CopyTo !!}
                            @else
                                <p class="ms-5">ညွှန်ကြားရေးမှူးချုပ်၊ ပြည်တွင်းအခွန်များဦးစီးဌာန</p>
                                <p class="ms-5">ညွှန်ကြားရေးမှူးချုပ်၊ အကောက်ခွန်ဦးစီးဌာန</p>
                                <p class="ms-5">ညွှန်ကြားရေးမှူးချုပ်၊ ကုန်သွယ်ရေးဦးစီးဌာန</p>
                                <p class="ms-5">ရင်းနှီးမြှုပ်နှံမှုဌာနခွဲ ()၊ ရင်းနှီးမြှုပ်နှံမှုနှင့်
                                    ကုမ္ပဏီများညွှန်ကြားမှုဦးစီးဌာန</p>
                                <p class="ms-5">ရုံးလက်ခံ</p>
                                <p class="ms-5">မျှောစာတွဲ </p>
                            @endif
                        </div>

                    </div>
                </div>
            </div>
            <a href="{{ route('printChangeLocOfInv', $application_head->id) }}" class="btn btn-primary my-5"
                style="margin-left:60px;" target="blank">Print</a>

        </div>

        <div class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" id="sendToModal" tabindex="-1" role="dialog" aria-labelledby="sendToModal"
            aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered" role="document" style="min-width: 1000px;">
                <div class="modal-content">
                    <div class="modal-header">
                        <p class="modal-title text-danger" id="exampleModalLabel">ပေးပို့မည့်တာဝန်ခံ/ ဌာနများ နှင့်
                            မိတ္တူကို ထည့်သွင်းပြင်ဆင်ပါ။</p>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form action="{{ route('replyLetterSendTo', $application_head->id) }}" method="POST">
                            <input type="hidden" name="formId" value="{{ $formId }}">
                            @csrf
                            <div class="form-group mt-3">
                                <label class="mb-1 text-primary">သို့</label>
                                <textarea class="form-control summernote" name="sendTo">
                @if ($receiver != null && $receiver->SendTo != null)
<p style="line-height:2;">{!! $receiver->SendTo !!}</p>
@else
<p style="line-height: 2">
                    <span style="margin-left:70px;">မန်နေဂျင်းဒါရိုက်တာ</span><br>
                    @if ($application_head->status_id == 9)
<span style="margin-left:70px;">{{ $application_head->CompanyName }}</span><br>
@else
<span style="margin-left:70px;">{{ $application_head->profile->CompanyName }}</span><br>
@endif
                  </p>
@endif
              </textarea>
                            </div>
                            <div class="form-group mt-3">
                                <label class="mb-1 text-primary">အမှတ်စဉ် ၂ အားပြင်လည်ပြင်ဆင်လိုပါက ထည့်သွင်းပါရန်</label>
                                <textarea class="form-control summernote1" name="description">
                @if ($receiver != null && $receiver->Description != null)
{!! $receiver->Description !!}
@else
၂။<span style="margin-left:40px;">ကုမ္ပဏီက မြန်မာနိုင်ငံရင်းနှီးမြှုပ်နှံမှုနည်းဉပဒေ ၁၇၇ အရ တင်ပြလာခြင်းနှင့် စပ်လျဉ်း၍ ရင်းနှီးမြှုပ်နှံသည့်အရပ်ဒေသကို အောက်ပါအတိုင်း ပြောင်းရွှေ့ခွင့်ပြုသည်-</span><br>
@endif
              </textarea>
                            </div>
                            <div class="form-group mt-3">
                                <label class="mb-1 text-primary">မိတ္တူ</label>
                                <textarea class="form-control summernote" name="copyTo">
                @if ($receiver != null && $receiver->CopyTo != null)
{!! $receiver->CopyTo !!}
@else
<p style="line-height: 2">
                  <span style="margin-left: 45px;">ညွှန်ကြားရေးမှူးချုပ်၊ ပြည်တွင်းအခွန်များဦးစီးဌာန</span><br>
                  <span style="margin-left: 45px;">ညွှန်ကြားရေးမှူးချုပ်၊ အကောက်ခွန်ဦးစီးဌာန</span><br>
                  <span style="margin-left: 45px;">ညွှန်ကြားရေးမှူးချုပ်၊ ကုန်သွယ်ရေးဦးစီးဌာန</span><br>
                  <span style="margin-left: 45px;">ရင်းနှီးမြှုပ်နှံမှုဌာနခွဲ ()၊ ရင်းနှီးမြှုပ်နှံမှုနှင့် ကုမ္ပဏီများညွှန်ကြားမှုဦးစီးဌာန</span><br>
                  <span style="margin-left: 45px;">ရုံးလက်ခံ</span><br>
                  <span style="margin-left: 45px;">မျှောစာတွဲ </span><br>
                </p>
@endif
              </textarea>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                <button type="submit" name="btnSubmit" class="btn btn-primary"
                                    value="{{ $receiver != null ? '1' : '' }}">Submit</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endif
    <script>
        var toname = "{{ URL::route('toAdminName') }}";

        $('#historyTable').DataTable({
            "scrollX": true,
            scrollY: '300px',
            scrollCollapse: true,
            dom: 'Bfrtip',
            buttons: [
                'excel', 'pdf', 'print'
            ]
        });
        $('#amendTable').DataTable({
            "scrollX": true,
            scrollY: '300px',
            scrollCollapse: true,
            dom: 'Bfrtip',
            buttons: [
                'excel', 'pdf', 'print'
            ]
        });
        $('#rawAmendTable').DataTable({
            "scrollX": true,
            scrollY: '300px',
            scrollCollapse: true,
            dom: 'Bfrtip',
            buttons: [
                'excel', 'pdf', 'print'
            ]
        });
        $('#compareTable').DataTable({
            "scrollX": true,
            scrollY: '300px',
            scrollCollapse: true,
            dom: 'Bfrtip',
            buttons: [
                'excel', 'pdf', 'print'
            ]
        });
    </script>
    <script>
        $('#shareholderInfo').on('show.bs.modal', function(event) {
            var button = $(event.relatedTarget);
            var name = button.data('name');
            var type = button.data('type');
            var nationality = button.data('nationality');
            var country = button.data('country');
            var passport = button.data('passport');
            var company = button.data('company');
            var comRegNo = button.data('register');
            var govName = button.data('gov');
            var govAddress = button.data('govaddress');
            var qty = button.data('qty');
            var rate = button.data('rate');
            var ratio = button.data('ratio');
            var totalmmk = button.data('totalmmk');
            var totalusd = button.data('totalusd');

            let first_shareHolder = "";
            let second_shareHolder = "";
            let third_shareHolder = "";

            $('#shareQty').val(qty);
            $('#shareRate').val(rate);
            $('#shareRatio').val(ratio);
            $('#shareTotalUSD').val(totalmmk);
            $('#shareTotalMMK').val(totalusd);

            first_shareHolder += ` <div class="col form-group">
                            <fieldset class="form-group">
                                <label ><span class="mm"> အဖွဲ့အစည်း အမျိုးအစား </span></label>
                                <select class="form-control " disabled>
                                    <option >${type}</option>
                                </select>
                            </fieldset>
                          </div>`;
            if (name != '') {
                first_shareHolder += ` <div class="col-6 form-group" >
                              <fieldset class="form-group">
                                  <label ><span class="mm">အမည်</span></label>
                                  <input type="text" disabled  class="form-control" value="${name}">
                              </fieldset>
                          </div>`;
            } else if (company != '') {
                first_shareHolder += `    <div class="col-6 form-group " >
                                  <fieldset class="form-group">
                                      <label ><span class="mm">ကုမ္ပဏီအမည်</span></label>
                                      <input type="text" disabled  class="form-control " value="${company}">
                                  </fieldset>
                              </div>
                              `;

                third_shareHolder += `<div class="col-6 form-group " >
                                  <fieldset class="form-group">
                                      <label ><span class="mm">ကုမ္ပဏီမှတ်ပုံတင်အမှတ်</span></label>
                                      <input type="text" disabled  class="form-control " value="${comRegNo}">
                                  </fieldset>
                          </div>
                          <div class="col-6 form-group ">
                                  <fieldset class="form-group">
                                      <label ><span class="mm"> နိုင်ငံ</span></label>
                                      <select class="form-control" disabled>
                                          <option value="">${country}</option>
                                      </select>
                                  </fieldset>
                          </div>`;
            } else if (govName != '') {
                first_shareHolder += `<div class="col-6 form-group ">
                                      <fieldset class="form-group">
                                          <label ><span class="mm">အစိုးရဌာနအမည်</span></label>
                                          <input type="text" disabled  class="form-control" value="${govName}">
                                      </fieldset>
                            </div>`;
            }

            if (name != '') {
                second_shareHolder = `<div class="col-4 form-group ">
                                  <fieldset class="form-group">
                                      <label ><span class="mm"> နိုင်ငံသား </span></label>
                                      <select class="form-control" disabled>
                                          <option value="">${nationality}</option>
                                      </select>
                                  </fieldset>
                              </div>
                              <div class="col-4 form-group ">
                                  <fieldset class="form-group">
                                      <label ><span class="mm"> နိုင်ငံ</span></label>
                                      <select class="form-control" disabled>
                                          <option value="">${country}</option>
                                      </select>
                                  </fieldset>
                              </div>
                              <div class="col-4 form-group">
                                  <fieldset class="form-group">
                                      <label ><span class="mm"> နိုင်ငံကူးလက်မှတ်အမှတ်</span></label>
                                      <input type="text" disabled  class="form-control" value="${passport}">
                                  </fieldset>
                              </div>`;
            } else if (govName != '') {
                second_shareHolder = ` <div class="col-12 mt-3">
                                      <fieldset class="form-group">
                                          <label ><span class="mm">နေရပ်လိပ်စာအသေးစိတ် (အမှတ်၊ လမ်း၊ ရပ်ကွက်၊ မြို့နယ်၊ မြို့၊ နိုင်ငံ)</span></label> <b class="text-danger">*</b>
                                          <br/>
                                          <textarea class="form-control" disabled >${govAddress}</textarea>
                                      </fieldset>
                                  </div>`;
            }
            $('.first_shareHolder').html(first_shareHolder);
            $('.second_shareHolder').html(second_shareHolder);
            $('.third_shareHolder').html(third_shareHolder);
        });
    </script>
    <script>
        $(document).ready(function() {
            $(document).on('change', '.id', function(e) {
                e.preventDefault();
                var id = $(this).val();
                //alert(id);

                if (id != 0) {
                    $.ajax({
                        url: toname,
                        data: {
                            "_token": "{{ csrf_token() }}",
                            "id": id
                        },
                        type: 'post',
                        dataType: 'json',
                        success: function(result) {
                            $('#torank').empty();
                            $.each(result, function(k, v) {
                                var torank = document.getElementById('torank');

                                torank.value = v.RankNameMM;

                            });

                        },
                        error: function() {
                            //handle errors
                            alert('error...');
                        }
                    });
                } else {
                    // $('#torank').empty();
                    $('#torank').val('');
                }
            });


            $(".option2").hide();

            $('input[type="radio"]').click(function() {
                var inputValue = $(this).attr("value");
                var targetBox = $("." + inputValue);
                $(".box").not(targetBox).hide();
                $(targetBox).show();
            });

            $(document).on("click", ".mytab11", function() {
                // alert('hello');
                $('#NoteSheet').hide();
                $('#ReplyLetter').show();

                $(".notesheet").removeClass("active");
                $(".replyletter").addClass("active");
            });

            $(document).on("click", ".mytab22", function() {
                // alert('hello');
                $('#NoteSheet').show();
                $('#ReplyLetter').hide();

                $(".replyletter").removeClass("active");
                $(".notesheet").addClass("active");
            });
        });
    </script>

    <script>
        function openCity(evt, cityName) {
            var i, tabcontent, tablinks;
            tabcontent = document.getElementsByClassName("tabcontent");
            for (i = 0; i < tabcontent.length; i++) {
                tabcontent[i].style.display = "none";
            }
            tablinks = document.getElementsByClassName("tablinks");
            for (i = 0; i < tablinks.length; i++) {
                tablinks[i].className = tablinks[i].className.replace(" active", "");
            }
            document.getElementById(cityName).style.display = "block";
            evt.currentTarget.className += " active";
        }

        // Get the element with id="defaultOpen" and click on it
        document.getElementById("defaultOpen").click();
    </script>

    {{-- attach modal --}}
    <script type="text/javascript">
        $(document).on('click', '#attachBtn', function(event) {
            event.preventDefault();
            let href = $(this).attr('data-attr');
            $.ajax({
                url: href,
                beforeSend: function() {
                    $('#loader').show();
                },
                // return the result
                success: function(result) {
                    $('#attachModal').modal("show");
                    $('#attachBody').html(result).show();
                },
                complete: function() {
                    $('#loader').hide();
                },
                error: function(jqXHR, testStatus, error) {
                    console.log(error);
                    alert("Page " + href + " cannot open. Error:" + error);
                    $('#loader').hide();
                },
                timeout: 8000
            })
        });
    </script>

    <!-- ------------------------------------------------------------------------------------------------------------------------------ -->
@endsection

@section('scriptsAdmin')
    <script src="{{ asset('js/customJSFiles/admins/admins.js') }}"></script>
    <script src="{{ asset('js/sweetAlert/sweetAlert.js') }}"></script>
    <script src="https://unpkg.com/myanmar-num-to-word@latest"></script>

    <script type="text/javascript">
        $(document).ready(function() {
            $('.summernote').summernote({
                height: 250,
                toolbar: false,
                tabDisable: false
            }).on("summernote.enter", function(we, e) {
                $(this).summernote('pasteHTML', '<br>&VeryThinSpace;');
                e.preventDefault();
            });

            $('.summernote1').summernote({
                height: 150,
                toolbar: false,
                tabDisable: false
            }).on("summernote1.enter", function(we, e) {
                $(this).summernote('pasteHTML', '<br>&VeryThinSpace;');
                e.preventDefault();
            });

        });
    </script>
    <script>
        // Dynamic Attachment Form
        var i = 0;
        const dynamicAttachArea = document.getElementById("dynamic-attach-area");
        const dynamicAttachAddMoreBtn = document.getElementById("dynamic-attach-add-more-btn");

        function addDynamicAttach() {
            dynamicAttachArea.insertAdjacentHTML("beforeend",
                `
    <div class="d-flex mt-3" id='dynamic-attach-input-${i}'>
        <input type="file" class="form-control" accept="application/pdf" name="addatt[]" />
        <input type="text" class="form-control ms-3" placeholder="description" name="addDesc[]">
        <button type='button' onclick="deleteDyanmicAttach('dynamic-attach-input-${i}')" class="ms-2 btn btn-sm btn-danger" style="">Delete</button>
    </div>
    `);

            i++;
            dynamicAttachAddMoreBtn.scrollIntoView();
        }

        function deleteDyanmicAttach(id) {
            dynamicAttachArea.removeChild(document.getElementById(id));
        }
    </script>
    <?php
    function en2mmNumber($content)
    {
        $en = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];
        $my = ['၀', '၁', '၂', '၃', '၄', '၅', '၆', '၇', '၈', '၉'];

        return str_replace($en, $my, (string) $content);
    }
    ?>
    @if ($increaseInvPeriod)
        <script src="{{ asset('js/customJSFiles/amend/increaseInvPeriod.js') }}"></script>
    @endif
@endsection
