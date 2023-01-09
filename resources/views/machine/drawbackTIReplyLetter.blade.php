@extends('layouts.customLayout')

@section('navbar')
    <x-navbar />
@endsection

@php
    $isImportDrawback = Request::route()->getName() === 'drawbackTIApprove';
    $isExportDrawback = Request::route()->getName() === 'exportDrawbackTIApprove';
@endphp
@section('content')
    <!-- ---------------------------------------------------------------------------------------------------------------------------- -->
    <script type="text/javascript" src="{{ asset('wintouni/tlsDebug.js') }}"></script>
    <script type="text/javascript" src="{{ asset('wintouni/tlsMyanmarConverter.js') }}"></script>
    <script type="text/javascript" src="{{ asset('wintouni/tlsMyanmarConverterData.js') }}"></script>
    <script src="{{ asset('js/customJSFiles/admins/replyLetter.js') }}"></script>
    <style>
        .tabcontent {
            padding: 12px 40px;
            border: 1px solid black;
        }

        .headfont {
            font-size: 20px;
        }

        p {
            font-size: 18px;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
        }

        /* Zebra striping */
        .tr:nth-of-type(odd) {
            background: #eee;
        }

        .data-table.dataTable thead th,
        .data-table.dataTable thead td {
            padding: 10px 18px;
            border-bottom: 1px solid #eae5e5;
        }

        .data-table.dataTable tfoot td {
            padding: 10px 18px 6px 18px;
            border-top: 1px solid #eae5e5;
            background-color: #eae5e5;
        }
    </style>
    <div class="container" style="margin-top: 100px;">
        <div class="tab">
            <button class="tablinks notesheet btn btn-primary" onclick="openCity(event, 'NoteSheet')" id="defaultOpen"
                style="background-color: green; opacity: 0.9; border-radius:0;">Reply Letter</button>
            <button class="tablinks replyletter btn btn-primary" onclick="openCity(event, 'ReplyLetter')"
                style="background-color: green; opacity: 0.9; border-radius:0; margin-left:-4px;">
                Machine List
            </button>
        </div>
        <div id="NoteSheet" class="tabcontent mb-5">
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
                @if ($receiver != null && $receiver->SendTo != null)
                    {!! $receiver->SendTo !!}
                @else
                    <p style="margin-left:70px;">ပြည်ထောင်စုဝန်ကြီးရုံး</p>
                    <p style="margin-left:70px;">စီမံကိန်းနှင့်ဘဏ္ဍာရေးဝန်ကြီးဌာန</p>
                    <p style="margin-left:70px;">ပြည်ထောင်စုဝန်ကြီးရုံး</p>
                    <p style="margin-left:70px;">စီးပွားရေးနှင့်ကူးသန်းရောင်းဝယ်ရေးဝန်ကြီးဌာန</p>
                    <p style="margin-left:70px;">တာဝန်ခံအရာရှိ</p>
                    <p style="margin-left:70px;">ပြည်တွင်းအခွန်များဦးစီးဌာန</p>
                    <p style="margin-left:70px;">ဌာနဆိုင်ရာပူးပေါင်းလုပ်ငန်းအဖွဲ့</p>
                    <p style="margin-left:70px;">တာဝန်ခံအရာရှိ</p>
                    <p style="margin-left:70px;">အကောက်ခွန်ဦးစီးဌာန</p>
                    <p style="margin-left:70px;">ဌာနဆိုင်ရာပူးပေါင်းလုပ်ငန်းအဖွဲ့</p>
                    <p style="margin-left:70px;">တာဝန်ခံအရာရှိ</p>
                    <p style="margin-left:70px;">ကုန်သွယ်ရေးဦးစီးဌာန</p>
                    <p style="margin-left:70px;">ဌာနဆိုင်ရာပူးပေါင်းလုပ်ငန်းအဖွဲ့</p>
                @endif

                <div class="row">
                    <div class="col-md-12">
                        <p style="display:inline-block;">အကြောင်းအရာ။</p>
                        <p style="display:inline-block;margin-left:40px;">
                            <b>{{ $application_head->subject }}</b>
                        </p>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">

                        <p style="display:inline-block;">ရည်ညွှန်းချက်။</p>
                        @if ($isImportDrawback)
                            <p style="display:inline-block;margin-left:40px;">(၁)
                            <p style="display:inline-block;margin-left: 10px;">ကုမ္ပဏီ၏ <span class="finalApplyDate"></span>
                                ရက်စွဲပါစာအမှတ် {{ $application_head->ReferenceID }}</p>
                            </p>
                        @elseif($isExportDrawback)
                            <span style="margin-left: 46px"> (၁) <p style="display:inline-block;margin-left: 20px;">ကုမ္ပဏီ၏
                                    <span class="finalApplyDate"></span> ရက်စွဲပါစာအမှတ်
                                    {{ $application_head->ReferenceID }}
                                </p></span>
                            @if ($receiver != null && $receiver->ApproveLetter != null)
                                {!! $receiver->ApproveLetter !!}
                            @else
                                @php $i=2; @endphp
                                @foreach ($micLetters as $val)
                                    <p style="margin-left:162px;"><span
                                            class="me-4">({{ en2mmNumber($i++) }})</span>မြန်မာနိုင်ငံရင်းနှီးမြှုပ်နှံမှုကော်မရှင်၏
                                        {{ en2mmNumber($val->LetterDate) }} နေ့စွဲပါစာအမှတ်၊ {{ $val->LetterNo }}</p>
                                @endforeach
                            @endif
                        @endif
                    </div>
                </div>
                <br>
                <p>၁။<span class="ms-4">ကုမ္ပဏီ၏ အချက်အလက်များမှာ အောက်ပါအတိုင်းဖြစ်ပါသည်-</span></p>
                <div class="row" style="margin-left: 28px;">
                    <div class="col-md-3">
                        <p style="margin-left:20px;">(က) ကုမ္ပဏီအမည်</p>
                    </div>
                    <div class="col-md-9">
                        <p> {{ $application_head->CompanyName }} </p>
                    </div>

                    <div class="col-md-3">
                        <p style="margin-left:20px;">(ခ) ခွင့်ပြုမိန့်/အတည်ပြုမိန့် <br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;အမှတ်
                            နှင့် ရက်စွဲ</p>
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
                        <p> {{ $application_head->business_activity->nameMM }}</p>
                    </div>
                </div>
                <br>
                @if ($receiver != null && $receiver->Description != null)
                    <p style="line-height: 2">{!! $receiver->Description !!}</p>
                @else
                    @if (Request::route()->getName() != 'rawInvoiceTaxReplyLetter')
                        <p>၂။ <span class="ms-4">ကုမ္ပဏီက ရည်ညွှန်းပါစာဖြင့် တင်ပြလာခြင်းကိစ္စနှင့် စပ်လျဉ်း၍
                                ပူးတွဲပါပစ္စည်းများအား draw back စနစ်ဖြင့် စီမံကိန်းနှင့်ဘဏ္ဍာရေးဝန်ကြီးဌာန၏
                                လုပ်ထုံးလုပ်နည်းနှင့်အညီ တင်သွင်းခွင့်ပြုကြောင်း အကြောင်းကြားအပ်ပါသည်။</span></p>
                    @else
                        <p>၂။ <span class="ms-4">ကုမ္ပဏီက ရည်ညွှန်းပါစာဖြင့် တင်ပြလာခြင်းကိစ္စနှင့် စပ်လျဉ်း၍
                                ပူးတွဲပါပစ္စည်းများအား draw back စနစ်ဖြင့် စီမံကိန်းနှင့်ဘဏ္ဍာရေးဝန်ကြီးဌာန၏
                                လုပ်ထုံးလုပ်နည်းနှင့်အညီ ပြန်လည်တင်ပို့ခွင့်ပြုကြောင်း အကြောင်းကြားအပ်ပါသည်။</span></p>
                    @endif
                @endif

                <table class="table cell-border table-bordered border-dark mt-4">
                    <tbody class="text-center">
                        <tr>
                            <th>စဉ်</th>
                            <th>ကုန်ပို့လွှာအမှတ်နှင့် ရက်စွဲ</th>
                            <th>အမေရိကန်ဒေါ်လာ</th>
                        </tr>
                        @php
                            $i = 1;
                        @endphp
                        @foreach ($invoices as $invoice)
                            <tr>
                                <td>({{ en2mmNumber($i++) }})</td>
                                <td>{{ $invoice->InvoiceNo }} /{{ $invoice->InvoiceDate }}</td>
                                <td>{{ en2mmNumber($invoice->Amount) }} $</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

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
                <div class="my-5">
                    <div class="col">
                        <p>မိတ္တူကို</p>
                        @if ($receiver != null && $receiver->CopyTo != null)
                            {!! $receiver->CopyTo !!}
                        @else
                            <p class="ms-5">ညွှန်ကြားရေးမှူးချုပ်၊ ပြည်တွင်းအခွန်များဦးစီးဌာန</p>
                            <p class="ms-5">ညွှန်ကြားရေးမှူးချုပ်၊ အကောက်ခွန်ဦးစီးဌာန</p>
                            <p class="ms-5">ညွှန်ကြားရေးမှူးချုပ်၊ ကုန်သွယ်ရေးဦးစီးဌာန</p>
                            <p class="ms-5">ရုံးလက်ခံ၊မျှောစာတွဲ </p>
                        @endif
                    </div>
                </div>
            </div>
            @if ($isImportDrawback)
                <a href="{{ route('drawBack.print', $application_head->id) }}" class="btn btn-primary my-5"
                    style="margin-left:60px;" target="blank">Print</a>
            @elseif($isExportDrawback)
                <a href="{{ route('exportDrawBack.print', $application_head->id) }}" class="btn btn-primary my-5"
                    style="margin-left:60px;" target="blank">Print</a>
            @endif
        </div>
        <div id="ReplyLetter" class="tabcontent mb-5 position-relative p-4">
            @if ($isImportDrawback)
                <table class="table table-bordered hover cell-border text-center" id="myTable1">
                    <thead style="vertical-align:middle; text-align:center;">
                        <tr class="tr">
                            <th>No</th>
                            <th>Description/ HS Code</th>
                            <th>Unit</th>
                            <th>Unit Price</th>
                            <th>Qty</th>
                            <th>Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $i = 1;
                            $total = 0;
                        @endphp
                        @foreach ($drawback as $val)
                            @php
                                $total += $val->TotalPrice;
                            @endphp
                            <tr>
                                <td>{{ $i++ }}</td>
                                <td>{{ $val->Description }} <br> {{ $val->code }}</td>
                                <td>{{ $val->Unit }}</td>
                                <td>{{ $val->UnitPrice }} $</td>
                                <td>{{ $val->Qty }}</td>
                                <td>{{ $val->TotalPrice }} $</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr class="tr">
                            <td colspan="5" class="text-center">စုစုပေါင်း</td>
                            <td colspan="1">{{ $total }} $</td>
                        </tr>
                    </tfoot>
                </table>
            @elseif($isExportDrawback)
                <table class="table table-bordered hover cell-border text-center" id="myTable1">
                    <thead style="vertical-align:middle; text-align:center;">
                        <tr class="tr">
                            <th>No</th>
                            <th>Description/ HS Code</th>
                            <th>Unit</th>
                            <th>Unit Price</th>
                            <th>Qty</th>
                            <th>Amount</th>
                        </tr>
                    </thead>

                    <tbody>
                        @php
                            $i = 1;
                            $total = 0;
                        @endphp
                        @foreach ($drawbackExport as $val)
                            @php
                                $total += $val->Qty * $val->drawback->UnitPrice;
                            @endphp
                            <tr>
                                <td>{{ $i++ }}</td>
                                <td>{{ $val->drawback->Description }} <br> {{ $val->drawback->hsCode->code }}</td>
                                <td>{{ $val->drawback->Unit }}</td>
                                <td>{{ $val->drawback->UnitPrice }} $</td>
                                <td>{{ $val->Qty }}</td>
                                <td>{{ $val->Qty * $val->drawback->UnitPrice }} $</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr class="tr">
                            <td colspan="5" class="text-center">စုစုပေါင်း</td>
                            <td colspan="1">{{ $total }} $</td>
                        </tr>
                    </tfoot>
                </table>
            @endif
            <br>
        </div>
    </div>
    <script type="text/javascript">
        $(document).ready(function() {
            $('#myTable1').DataTable();
        });
    </script>
    <script type="text/javascript">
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
    <?php
    function en2mmNumber($content)
    {
        $en = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];
        $my = ['၀', '၁', '၂', '၃', '၄', '၅', '၆', '၇', '၈', '၉'];
    
        return str_replace($en, $my, (string) $content);
    }
    ?>
    <!-- ------------------------------------------------------------------------------------------------------------------------------ -->
@endsection
