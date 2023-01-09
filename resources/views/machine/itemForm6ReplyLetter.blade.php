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
                    {{ Request::route()->getName() === 'machineForm6ReplyLetter' ? 'Machine List' : 'Raw List' }}
                </button>
            </div> -->
        <div class="tab">
            <button class="tablinks notesheet btn btn-success" onclick="openCity(event, 'NoteSheet')" id="defaultOpen"
                style="opacity: 0.8; border-radius:0;">Reply Letter</button>
            <button class="tablinks replyletter btn btn-success" onclick="openCity(event, 'ReplyLetter')"
                style="opacity: 0.8; border-radius:0; margin-left:-6px;">
                {{ Request::route()->getName() === 'machineForm6ReplyLetter' ? 'Machine List' : 'Raw List' }}</button>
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

                <input type="text" hidden id="count1" value="{{ $taxexempted[0]->count }}" />
                <input type="text" hidden id="amount1" value="{{ $taxexempted[0]->amount }}" />
                <input type="text" hidden id="count2" value="{{ $tax[0]->count }}" />
                <input type="text" hidden id="amount2" value="{{ $tax[0]->amount }}" />

                <script type="text/javascript">
                    $(document).ready(function() {
                        var count1 = document.getElementById("count1").value;
                        document.getElementById("taxExemptedCount").innerHTML = uniConvert(count1);

                        var amount1 = document.getElementById("amount1").value;
                        document.getElementById("taxExemptedAmount").innerHTML = uniConvert(amount1);
                        var count2 = document.getElementById("count2").value;
                        document.getElementById("taxCount").innerHTML = uniConvert(count2);
                        var amount2 = document.getElementById("amount2").value;
                        document.getElementById("taxAmount").innerHTML = uniConvert(amount2);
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
                    <p style="margin-left:70px;">{{ $application_head->CompanyName }}</p>
                @endif
                <div class="row">
                    <div class="col-md-12">
                        <p style="display:inline-block;"></p>

                        <p><span>အကြောင်းအရာ။</span><span
                                style="margin-left:3%;"><b>{{ $application_head->subject }}</b></span></p>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <p style="display:inline-block;">ရည်ညွှန်းချက်။</p>

                        <p style="display:inline-block;margin-left:40px;">ကုမ္ပဏီ၏ <span class="finalApplyDate"></span>
                            ရက်စွဲပါစာအမှတ် {{ $application_head->ReferenceID }}</p>
                    </div>
                </div>
                <br>
                <p style="display: inline-block;">၁။</p>
                <p style="display: inline-block;margin-left:20px;"><span class="ms-4">ကုမ္ပဏီ၏ အချက်အလက်များမှာ
                        အောက်ပါအတိုင်းဖြစ်ပါသည်-</span></p>
                <div class="row" style="margin-left: 28px;">
                    <div class="col-md-3">
                        <p style="margin-left:20px;">(က) ကုမ္ပဏီအမည်</p>
                    </div>
                    <div class="col-md-9">
                        <p> {{ $application_head->profile->CompanyName }} </p>
                    </div>

                    <div class="col-md-3">
                        <p style="margin-left:20px;">(ခ) ခွင့်ပြုမိန့်/အတည်ပြုမိန့် <br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;အမှတ်
                            နှင့် ရက်စွဲ</p>
                    </div>
                    <div class="col-md-9">
                        <p> {{ $application_head->profile->PermitNo }} <span id="PermitDate"></span></p>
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
                        <p> {{ $application_head->profile->LocalAddress }}</p>
                    </div>

                    <div class="col-md-3">
                        <p style="margin-left:20px;">(င) လုပ်ငန်းအမျိုးအစား</p>
                    </div>
                    <div class="col-md-9">
                        <p> {{ $application_head->profile->businessActivity->nameMM }}</p>
                    </div>
                </div>
                <br>
                @if ($receiver != null && $receiver->Description != null)
                    <p style="line-height: 2;">{!! $receiver->Description !!}</p>
                @else
                    <p>၂။ <span style="margin-left: 40px;">ကုမ္ပဏီက ရည်ညွှန်းပါစာဖြင့် တင်ပြလာခြင်းအပေါ်
                            အောက်ပါအတိုင်းခွင့်ပြုကြောင်း အကြောင်းကြားပါသည်-</span></p>
                @endif
                <table class="table cell-border table-bordered border-dark mt-4">

                    <tbody class="text-center">
                        <tr>
                            <th>စဉ်</th>
                            <th>ပစ္စည်းအရေအတွက်</th>
                            <th>တန်ဖိုး</th>
                            <th>မှတ်ချက်</th>
                        </tr>
                        <tr>
                            <td>(က)</td>
                            <td><span id="taxExemptedCount"></span> မျိုး</td>
                            <td><span id="taxExemptedAmount"></span> $</td>
                            <td>မြန်မာနိုင်ငံရင်းနှီးမြှုပ်နှံမှု ပုဒ်မ ၇၇
                                ({{ Request::route()->getName() === 'machineForm6ReplyLetter' ? 'က' : 'ခ' }}) အရ
                                အခွန်အကောက် ကင်းလွတ်ခွင့်ဖြင့် တင်သွင်းခွင့် ပြုသည်။</td>
                        </tr>
                        <tr style="display: {{ $tax[0]->count == 0 ? 'none' : '' }};">
                            <td>(ခ)</td>
                            <td><span id="taxCount"></span> မျိုး</td>
                            <td><span id="taxAmount"></span></td>
                            <td>အခွန်အကောက်ပေးဆောင်တင်သွင်းရန်။</td>
                        </tr>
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
                                <p class="ms-5">ရုံးလက်ခံ၊မျှောစာတွဲ</p>
                            @endif
                        </div>

                    </div>
                </div>
            </div>
            @if (Request::route()->getName() === 'machineForm6ReplyLetter')
                <a href="{{ route('machineForm6.print', $application_head->id) }}" class="btn btn-primary my-5"
                    style="margin-left:60px;" target="blank">Print</a>
            @else
                <a href="{{ route('rawForm6.print', $application_head->id) }}" class="btn btn-primary my-5"
                    style="margin-left:60px;" target="blank">Print</a>
            @endif
        </div>
        <div id="ReplyLetter" class="tabcontent mb-5 position-relative p-4">
            @php
                $total_all = 0;
                if (Request::route()->getName() === 'machineForm6ReplyLetter') {
                    $item1 = $machineItems;
                    $item2 = $buildingItems;
                
                    $thead1 = 'ပြည်ပမှတင်သွင်းမည့် စက်ပစ္စည်း/ လုပ်ငန်းသုံးစာရင်း';
                    $thead2 = 'ပြည်ပမှတင်သွင်းမည့် ဆောက်လုပ်ရေးသုံး ပစ္စည်းစာရင်း';
                } else {
                    $item1 = $raws;
                
                    $thead1 = 'ပြည်ပမှတင်သွင်းမည့် ကုန်ကြမ်းပစ္စည်းစာရင်း';
                }
            @endphp
            <table class="table table-bordered display hover cell-border text-center data-table" id="myTable"
                width="100%">
                <thead style="vertical-align:middle; text-align:center;">
                    <tr class="tr">
                        <th colspan="8"><b>{{ $thead1 }}</b></th>
                    </tr>
                    <tr>
                        <th>No</th>
                        <th>Description/ HS Code</th>
                        <th>Unit</th>
                        <th>Qty</th>
                        <th>Unit Price</th>
                        <th>Total Price</th>
                        <th>Country of <br>Origin</th>
                    </tr>
                </thead>

                <tbody>
                    @php
                        $i = 1;
                        $total = 0;
                    @endphp
                    @foreach ($item1 as $val)
                        @php
                            $subTotal = $val->TotalPrice;
                            $total += $subTotal;
                            $total_all += $total;
                        @endphp
                        <tr>
                            <td>{{ $i++ }}</td>
                            <td>{{ $val->Description }} <br> {{ $val->sec_hs_code->code }}</td>
                            <td>{{ $val->Unit }}</td>
                            <td>{{ $val->Qty }}</td>
                            <td>{{ $val->UnitPrice }} $</td>
                            <td>{{ $subTotal }} $</td>
                            <td>{{ $val->country->CountryName }}</td>
                        </tr>
                    @endforeach

                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="6" class="text-center">Total Value</td>
                        <td colspan="1">{{ $total }} $</td>
                    </tr>
                </tfoot>
            </table>
            <br><br>
            @if (Request::route()->getName() === 'machineForm6ReplyLetter')
                <table class="table table-bordered display hover cell-border data-table" id="myTable1" width="100%">
                    <thead style="vertical-align:middle; text-align:center;">
                        <tr class="tr">
                            <th colspan="8"><b>{{ $thead2 }}</b></th>
                        </tr>
                        <tr>
                            <th>No</th>
                            <th>Description/ HS Code</th>
                            <th>Unit</th>
                            <th>Qty</th>
                            <th>Unit Price</th>
                            <th>Total Price</th>
                            <th>Country of <br>Origin</th>
                        </tr>
                    </thead>

                    <tbody>
                        @php
                            $i = 1;
                            $total = 0;
                        @endphp
                        @foreach ($item2 as $val)
                            @php
                                $subTotal = $val->TotalPrice;
                                $total += $subTotal;
                                $total_all += $total;
                            @endphp
                            <tr>
                                <td>{{ $i++ }}</td>
                                <td>{{ $val->Description }} <br> {{ $val->sec_hs_code->code }}</td>
                                <td>{{ $val->Unit }}</td>
                                <td>{{ $val->Qty }}</td>
                                <td>{{ $val->UnitPrice }} $</td>
                                <td>{{ $subTotal }} $</td>
                                <td>{{ $val->country->CountryName }}</td>
                            </tr>
                        @endforeach

                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="6" class="text-center">Total Value</td>
                            <td colspan="1">{{ $total }} $</td>
                        </tr>
                    </tfoot>
                </table>
            @endif
            <br><br>
            {{-- <span class="badge bg-primary p-2 my-3" style="font-size: 16px; margin-left: 80%;">Total Value - {{$total_all}} $</span> --}}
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
    <!-- ------------------------------------------------------------------------------------------------------------------------------ -->
@endsection
