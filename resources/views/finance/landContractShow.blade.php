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
                    <th><span class="eng">Description</span><span class="mm">အကြောင်းအရာ</span></th>
                    <th><span class="eng">Old Land Contract by MIC</span><span class="mm">ကော်မရှင်မှခွင့်ပြုခဲ့သည့်
                            ယခင်မြေငှားစာချုပ်</span></th>
                    <th><span class="eng">New Land Contract</span><span class="mm">ယခုပြင်ဆင်ချုပ်ဆိုခဲ့သည့်
                            စာချုပ်</span></th>
                </thead>
                <tbody>
                    <tr>
                        <td>ငှားရမ်းမည့်မြေနေရာ</td>
                        <td>{{ $history->DetailAddress }}</td>
                        <td>{{ $amend->DetailAddress }}</td>
                    </tr>
                    <tr>
                        <td>ငှားရမ်းသည့်ပစ္စည်း</td>
                        <td>{{ $history->rentTypes == 1 ? 'မြေ' : 'မြေနှင့်အဆောက်အဦး' }}</td>
                        <td>{{ $amend->rentTypes == 1 ? 'မြေ' : 'မြေနှင့်အဆောက်အဦး' }}</td>
                    </tr>
                    <tr>
                        <td>မြေငှားကာလ</td>
                        <td>{{ $history->leasePeriod }} <br> (<span id="oldStart"></span> မှ <span id="oldEnd"></span>
                            ထိ)</td>
                        <td>{{ $amend->leasePeriod }} <br> (<span id="newStart"></span> မှ <span id="newEnd"></span>
                            ထိ)</td>
                    </tr>
                    <tr>
                        <td>မြေဧရိယာအကျယ်အဝန်း</td>
                        <td><?php echo en2mmNumber($history->landAreaAcres); ?> ဧက</td>
                        <td><?php echo en2mmNumber($amend->landAreaAcres); ?> ဧက</td>
                    </tr>
                    <tr>
                        <td>မြေငှားရမ်းခ</td>
                        <td>တစ်နှစ်လျှင် {{ $history->currency_id == 1 ? 'ကျပ် ' : '$ ' }} <?php echo en2mmNumber($history->leasePriceOneYear); ?></td>
                        <td>တစ်နှစ်လျှင် {{ $amend->currency_id == 1 ? 'ကျပ် ' : '$ ' }} <?php echo en2mmNumber($amend->leasePriceOneYear); ?></td>
                    </tr>
                    <tr>
                        <td>မြေပိုင်ရှင်အမည်</td>
                        <td>{{ $history->Name }}{{ $history->CompanyName }}{{ $history->GovernmentName }}</td>
                        <td>{{ $amend->Name }}{{ $history->CompanyName }}{{ $history->GovernmentName }}</td>
                    </tr>
                </tbody>
            </table>

            <table class="table table-bordered m-2 mt-5 text-center {{ $amendList->count() == 0 ? 'd-none' : '' }}">
                <thead>
                    <tr>
                        <th colspan="2">စာချုပ်ပါအချက်များ ပြင်ဆင်ချက်ပြ ဇယား</th>
                    </tr>
                    <tr>
                        <th width="50%"><span class="eng">Original</span><span class="mm">မူလ</span></th>
                        <th><span class="eng">Amend</span><span class="mm">ယခုပြင်ဆင်ချက်</span></th>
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
                <h4 class="mb-4"><span class="eng">Attachments</span><span class="mm">ဖိုင်တွဲများ</span></h4>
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
        <script src="{{ asset('js/customJSFiles/amend/landLeaseContract.js') }}"></script>
    @endsection
