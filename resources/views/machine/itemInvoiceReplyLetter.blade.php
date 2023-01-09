@extends('layouts.customLayout')

@section('navbar')
    <x-navbar />
@endsection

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
        <!-- <div class="tab">
                <button class="tablinks notesheet btn btn-primary" onclick="openCity(event, 'NoteSheet')" id="defaultOpen" style="background-color: green; opacity: 0.9; border-radius:0;">Reply Letter</button>
                <button class="tablinks replyletter btn btn-primary" onclick="openCity(event, 'ReplyLetter')" style="background-color: green; opacity: 0.9; border-radius:0; margin-left:-4px;">
                    {{ Request::route()->getName() === 'machineInvoiceReplyLetter' ? 'Machine List' : 'Raw List' }}
                </button>
            </div> -->

        <div class="tab">
            <button class="tablinks notesheet btn btn-success" onclick="openCity(event, 'NoteSheet')" id="defaultOpen"
                style="opacity: 0.8; border-radius:0;">Reply Letter</button>
            <button class="tablinks replyletter btn btn-success" onclick="openCity(event, 'ReplyLetter')"
                style="opacity: 0.8; border-radius:0; margin-left:-6px;">
                {{ Request::route()->getName() === 'machineInvoiceReplyLetter' ? 'Machine List' : 'Raw List' }}</button>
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
                {{-- <input type="text" hidden id="permitNo" value="{{$item_data->PermitNo}}" /> --}}

                <script type="text/javascript">
                    $(document).ready(function() {

                        var py = document.getElementById("form6_Y").value;
                        var pm = document.getElementById("form6_M").value;
                        var pd = document.getElementById("form6_D").value;
                        var pd = pd.replace(/^0+/, '');
                        document.getElementById("Form6PermitDate").innerHTML = uniConvert(pd) + "-" + uniConvert(pm) + "-" +
                            uniConvert(py);

                        // var permit = document.getElementById("permitNo").value;
                        // document.getElementById("Form6PermitNo").innerHTML = uniConvert(permit);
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
                        <p style="display:inline-block;margin-left:40px;"><b>{{ $application_head->subject }}</b></p>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <p style="display:inline-block;">ရည် ညွှန်း ချက်။</p>

                        <p style="display:inline-block;margin-left:42px;"><span class="me-4">(၁)</span>ကုမ္ပဏီ၏ <span
                                class="finalApplyDate"></span> ရက်စွဲပါစာ၊ {{ $application_head->ReferenceID }}</p>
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
                        <p>၂။ <span class="ms-4">ကုမ္ပဏီက ရည်ညွှန်း ( ၂ )ပါစာဖြင့် တင်ပြလာခြင်းကိစ္စနှင့် စပ်လျဉ်း၍
                                မြန်မာနိုင်ငံ ရင်းနှီးမြှုပ်နှံမှုကော်မရှင်က ရည်ညွှန်း (၁) ပါစာဖြင့် ခွင့်ပြုထားသည့်
                                ပစ္စည်းများအနက်မှ ရင်းနှီးမြှုပ်နှံမှုဥပဒေပုဒ်မ ၇၇
                                ({{ Request::route()->getName() === 'machineInvoiceReplyLetter' ? 'က' : 'ခ' }}) အရ
                                အခွန်အကောက် ကင်းလွတ်ခွင့်ဖြင့် သက်ဆိုင်ရာ ဌာနများ၏ လုပ်ထုံးလုပ်နည်းများနှင့်အညီ
                                အောက်ပါအတိုင်း တင်သွင်းခွင့်ပြုပါသည်-</span></p>
                    @else
                        <p>၂။ <span class="ms-4">ကုမ္ပဏီက ရည်ညွှန်း ( ၂ )ပါစာဖြင့် တင်ပြလာခြင်းကိစ္စနှင့် စပ်လျဉ်း၍
                                မြန်မာနိုင်ငံ ရင်းနှီးမြှုပ်နှံမှုကော်မရှင်က ရည်ညွှန်း (၁) ပါစာဖြင့် ခွင့်ပြုထားသည့်
                                ပစ္စည်းများအနက်မှ အခွန်ပေးဆောင်ဖြင့် သက်ဆိုင်ရာ ဌာနများ၏ လုပ်ထုံးလုပ်နည်းများနှင့်အညီ
                                အောက်ပါအတိုင်း တင်သွင်းခွင့်ပြုပါသည်-</span></p>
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
                    <div class="row mt-3 ms-2">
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
            </div>
            @if (Request::route()->getName() === 'machineInvoiceReplyLetter')
                <a href="{{ route('machineInvoice.print', $application_head->id) }}" class="btn btn-primary my-5"
                    style="margin-left:60px;" target="blank">Print</a>
            @else
                <a href="{{ route('rawInvoice.print', $application_head->id) }}" class="btn btn-primary my-5"
                    style="margin-left:60px;" target="blank">Print</a>
            @endif
        </div>
        <div id="ReplyLetter" class="tabcontent mb-5 position-relative p-4">
            @php
                $total_all = 0;
                if (Request::route()->getName() === 'machineInvoiceReplyLetter') {
                    $item1 = $machineItems;
                    $item2 = $buildingItems;
                
                    $thead1 = 'ပြည်ပမှတင်သွင်းမည့် စက်ပစ္စည်း/လုပ်ငန်းသုံး ပစ္စည်းစာရင်း';
                    $thead2 = 'ပြည်ပမှတင်သွင်းမည့် ဆောက်လုပ်ရေးသုံး ပစ္စည်းစာရင်း';
                } else {
                    $item1 = $raws;
                
                    $thead1 = 'ပြည်ပမှတင်သွင်းမည့် ကုန်ကြမ်းပစ္စည်းစာရင်း';
                }
            @endphp
            <table
                class="table table-bordered hover cell-border data-table text-center {{ $item1->count() == 0 ? 'd-none' : '' }}"
                id="myTable" width="100%">
                <thead style="vertical-align:middle; text-align:center;">
                    <tr class="tr">
                        <th colspan="7">{{ $thead1 }}</th>
                    </tr>
                    <tr>
                        <th>No</th>
                        <th>Description</th>
                        <th>HS Code</th>
                        <th>Unit</th>
                        <th>Qty</th>
                        <th>Unit Price</th>
                        <th>Amount</th>
                    </tr>
                </thead>

                <tbody>
                    @php
                        $i = 1;
                        $total = 0;
                    @endphp
                    @foreach ($item1 as $val)
                        @php
                            $total += $val->ImportAmount;
                        @endphp
                        <tr>
                            <td>{{ $i++ }}</td>
                            <td>{{ $val->Description }}</td>
                            <td>{{ $val->code }}</td>
                            <td>{{ $val->Unit }}</td>
                            <td>{{ $val->ImportQty }}</td>
                            <td>{{ $val->ImportPrice }} $</td>
                            <td>{{ $val->ImportAmount }} $</td>
                        </tr>
                    @endforeach
                    @php
                        $total_all += $total;
                    @endphp
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="6" class="text-center">စုစုပေါင်း</td>
                        <td colspan="1">{{ $total }} $</td>
                    </tr>
                </tfoot>
            </table>
            <br>
            @if (Request::route()->getName() === 'machineInvoiceReplyLetter' && $item2->count() != 0)
                <table class="table table-bordered hover cell-border data-table text-center" id="myTable1"
                    width="100%">
                    <thead style="vertical-align:middle; text-align:center;">
                        <tr class="tr">
                            <th colspan="7">{{ $thead2 }}</th>
                        </tr>
                        <tr>
                            <th>No</th>
                            <th>Description</th>
                            <th>HS Code</th>
                            <th>Unit</th>
                            <th>Qty</th>
                            <th>Unit Price</th>
                            <th>Amount</th>
                        </tr>
                    </thead>

                    <tbody>
                        @php
                            $i = 1;
                            $total = 0;
                        @endphp
                        @foreach ($item2 as $val)
                            @php
                                $total += $val->ImportAmount;
                            @endphp
                            <tr>
                                <td>{{ $i++ }}</td>
                                <td>{{ $val->Description }}</td>
                                <td>{{ $val->code }}</td>
                                <td>{{ $val->Unit }}</td>
                                <td>{{ $val->ImportQty }}</td>
                                <td>{{ $val->ImportPrice }} $</td>
                                <td>{{ $val->ImportAmount }} $</td>
                            </tr>
                        @endforeach
                        @php
                            $total_all += $total;
                        @endphp
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="6" class="text-center">စုစုပေါင်း</td>
                            <td colspan="1">{{ $total }} $</td>
                        </tr>
                    </tfoot>
                </table>
            @endif

            <span class="badge bg-primary p-2 my-3" style="font-size: 16px; margin-left: 80%;">Total Value -
                {{ $total_all }} $</span>
        </div>
    </div>
    <script type="text/javascript">
        $(document).ready(function() {
            $('#myTable').DataTable();
            $('#myTable1').DataTable();
            $('#myTable2').DataTable();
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
    <script src="{{ asset('js/customJSFiles/engNumMya.js') }}"></script>
    <!-- ------------------------------------------------------------------------------------------------------------------------------ -->
@endsection
