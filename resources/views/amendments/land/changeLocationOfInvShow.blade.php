@extends('layouts.customLayout')


@section('navbar')
    <x-navbar />
@endsection


@section('content')
    <style>
        .tabcontent {
            margin-left: 25px;
            width: 100%;
            padding: 10px;
            border: 1px solid #eae5e5;
        }

        @media screen and (min-width: 676px) {
            .modal-dialog {
                max-width: 700px;
                /* New width for default modal */
            }
        }
    </style>

    <div class="container">
        <div class="tabcontent mt-5">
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
            <?php
            function en2mmNumber($content)
            {
                $en = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];
                $my = ['၀', '၁', '၂', '၃', '၄', '၅', '၆', '၇', '၈', '၉'];
            
                return str_replace($en, $my, (string) $content);
            }
            ?>
            <br>
            <div class="mx-2">
                <h4>Attachments</h4>
                @foreach ($attaches as $attach)
                    <div class="row">
                        <div class="col">
                            <p>{{ $attach->attach_description->name }}</p>
                        </div>
                        <div class="col">
                            <a href="{{ URL::to($attach->path) }}" class="btn btn-outline-green">View</a>
                        </div>
                    </div>
                    <hr class="text-center" style="max-width: 95%;">
                @endforeach
            </div>
        </div>
        <br><br>
        <script src="{{ asset('js/customJSFiles/amend/changLocOfInvShow.js') }}"></script>
    @endsection
