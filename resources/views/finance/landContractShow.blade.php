@extends('layouts.customLayout')


@section('navbar')
    <x-navbar />
@endsection


@section('content')
    <style>
        .tabcontent {
            margin-left: 25px;
            width: 96%;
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
            <input type="text" hidden id="oldStartDate_Y"
                value="{{ \Carbon\Carbon::parse($history->landRentFrom)->format('Y') }}" />
            <input type="text" hidden id="oldStartDate_M"
                value="{{ \Carbon\Carbon::parse($history->landRentFrom)->format('m') }}" />
            <input type="text" hidden id="oldStartDate_D"
                value="{{ \Carbon\Carbon::parse($history->landRentFrom)->format('d') }}" />

            <input type="text" hidden id="oldEndDate_Y"
                value="{{ \Carbon\Carbon::parse($history->landRentTo)->format('Y') }}" />
            <input type="text" hidden id="oldEndDate_M"
                value="{{ \Carbon\Carbon::parse($history->landRentTo)->format('m') }}" />
            <input type="text" hidden id="oldEndDate_D"
                value="{{ \Carbon\Carbon::parse($history->landRentTo)->format('d') }}" />

            <input type="text" hidden id="newStartDate_Y"
                value="{{ \Carbon\Carbon::parse($amend->landRentFrom)->format('Y') }}" />
            <input type="text" hidden id="newStartDate_M"
                value="{{ \Carbon\Carbon::parse($amend->landRentFrom)->format('m') }}" />
            <input type="text" hidden id="newStartDate_D"
                value="{{ \Carbon\Carbon::parse($amend->landRentFrom)->format('d') }}" />

            <input type="text" hidden id="newEndDate_Y"
                value="{{ \Carbon\Carbon::parse($amend->landRentTo)->format('Y') }}" />
            <input type="text" hidden id="newEndDate_M"
                value="{{ \Carbon\Carbon::parse($amend->landRentTo)->format('m') }}" />
            <input type="text" hidden id="newEndDate_D"
                value="{{ \Carbon\Carbon::parse($amend->landRentTo)->format('d') }}" />

            <table class="table table-bordered m-2 text-center {{ $history->count() == 0 ? 'd-none' : '' }}">
                <thead>
                    <th><span class="en">Description</span><span class="mm">အကြောင်းအရာ</span></th>
                    <th><span class="en">Old Land Contract by MIC</span><span class="mm">ကော်မရှင်မှခွင့်ပြုခဲ့သည့်
                            ယခင်မြေငှားစာချုပ်</span></th>
                    <th><span class="en">New Land Contract</span><span class="mm">ယခုပြင်ဆင်ချုပ်ဆိုခဲ့သည့်
                            စာချုပ်</span></th>
                </thead>
                <tbody>
                    <tr>
                        <td>
                            <span class="mm">ငှားရမ်းမည့်မြေနေရာ</span>
                            <span class="en">Land to be leased</span>
                        </td>
                        <td>{{ $history->DetailAddress }}</td>
                        <td>{{ $amend->DetailAddress }}</td>
                    </tr>
                    <tr>
                        <td>
                            <span class="en">Rental property</span>
                            <span class="mm">ငှားရမ်းသည့်ပစ္စည်း</span>
                        </td>
                        <td>
                            <span class="mm">{{ $history->rentTypes == 1 ? 'မြေ' : 'မြေနှင့်အဆောက်အဦး' }}</span>
                            <span class="en">{{ $history->rentTypes == 1 ? 'Land' : 'LandAndBuilding' }}</span>
                        </td>
                        <td>
                            <span class="mm">{{ $amend->rentTypes == 1 ? 'မြေ' : 'မြေနှင့်အဆောက်အဦး' }}</span>
                            <span class="en">{{ $amend->rentTypes == 1 ? 'Land' : 'LandAndBuilding' }}</span>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <span class="mm">မြေငှားကာလ</span>
                            <span class="en">Land lease period</span>
                        </td>
                        <td>
                            {{ $history->leasePeriod }} <br> (<span id="oldStart"></span> မှ <span id="oldEnd"></span>
                                ထိ)
                        </td>
                        <td>
                            {{ $amend->leasePeriod }} <br> (<span id="newStart"></span> မှ <span id="newEnd"></span>
                            ထိ)
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <span class="mm">မြေဧရိယာအကျယ်အဝန်း</span>
                            <span class="en">Land Area</span>
                        </td>
                        <td>
                            <span class="mm"><?php echo en2mmNumber($history->landAreaAcres); ?> ဧက</span>
                            <span class="en"> {{ $history->landAreaAcres }} Acres</span>
                        </td>
                        <td>
                            <span class="mm"><?php echo en2mmNumber($amend->landAreaAcres); ?> ဧက</span>
                            <span class="en">{{ $amend->landAreaAcres }} Acres</span>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <span class="mm">မြေငှားရမ်းခ</span>
                            <span class="en">Land rent</span>
                        </td>
                        <td>
                            <span class="mm">တစ်နှစ်လျှင် {{ $history->currency_id == 1 ? 'ကျပ် ' : '$ ' }} <?php echo en2mmNumber($history->leasePriceOneYear); ?></span>
                            <span class="en"> {{ $history->currency_id == 1 ? 'Kyat ' : '$ ' }} {{ $history->leasePriceOneYear }} per year</span>
                        </td>
                        <td>
                            <span class="mm">တစ်နှစ်လျှင် {{ $amend->currency_id == 1 ? 'ကျပ် ' : '$ ' }} <?php echo en2mmNumber($amend->leasePriceOneYear); ?></span>
                            <span class="en">{{ $amend->currency_id == 1 ? 'Kyat ' : '$ ' }} {{ $amend->leasePriceOneYear }} per year</span>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <span class="mm">မြေပိုင်ရှင်အမည်</span>
                            <span class="en">Land Owner</span>
                        </td>
                        <td>{{ $history->Name }}{{ $history->CompanyName }}{{ $history->GovernmentName }}</td>
                        <td>{{ $amend->Name }}{{ $history->CompanyName }}{{ $history->GovernmentName }}</td>
                    </tr>
                </tbody>
            </table>

            <table class="table table-bordered m-2 mt-5 text-center {{ $amendList->count() == 0 ? 'd-none' : '' }}">
                <thead>
                    <tr>
                        <th colspan="2">
                            <span class="en">Table showing amendment of contract points</span>
                            <span class="mm">စာချုပ်ပါအချက်များ ပြင်ဆင်ချက်ပြ ဇယား</span>
                        </th>
                    </tr>
                    <tr>
                        <th width="50%"><span class="en">Original</span><span class="mm">မူလ</span></th>
                        <th><span class="en">Amend</span><span class="mm">ယခုပြင်ဆင်ချက်</span></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($amendList as $val)
                        <tr>
                            <td>{{ $val->Original }}</td>
                            <td>{{ $val->Amend }}</td>
                        </tr>
                    @endforeach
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
                <h4 class="mb-4"><span class="en">Attachments</span><span class="mm">ဖိုင်တွဲများ</span></h4>
                @foreach ($attaches as $attach)
                    <div class="row">
                        <div class="col">
                            <p>
                                <span class="mm">{{ $attach->attach_description->nameMM }}</span>
                                <span class="en">{{ $attach->attach_description->name }}</span>
                            </p>
                        </div>
                        <div class="col">
                            <a href="{{ route('file', $attach->path) }}" class="btn btn-outline-green">View</a>
                        </div>
                    </div>
                    <hr class="text-center" style="max-width: 95%;">
                @endforeach
            </div>
            <a href="{{ URL::previous() }}" class="btn btn-outline-dark">Back</a>
        </div>
        <br><br>
        <script src="{{ mix('js/customJSFiles/amend/landLeaseContract.js') }}"></script>
    @endsection
