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

        table {
            width: 100%;
            border-collapse: collapse;
        }

        /* Zebra striping */
        tr:nth-of-type(odd) {
            background: #f4f6f9;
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

    <div class="container">
        <div class="tabcontent">
            <table class="hover nowrap cell-border text-center compact" id="myTableRaw">
                <thead>
                    <tr>
                        <th rowspan="2">#</th>
                        <th rowspan="2"><span class="eng">Item Name <br> HS Code</span><span class="mm">အမည်<br>HS
                                ကုတ်</span></th>
                        <th colspan="3"><span class="eng">Proposal</span><span class="mm">မူလခွင့်ပြု</span></th>
                        <th colspan="2"><span class="eng">Imported</span><span class="mm">ခွင့်ပြုပြီး</span></th>
                        <th colspan="2"><span class="eng">Returned</span><span class="mm">ပြန်လည်အပ်နှံပြီး</span>
                        </th>
                        <th colspan="2"><span class="eng">Appying</span><span class="mm">လျှောက်ထားဆဲ</span></th>
                        <th colspan="2"><span class="eng">Remain</span><span class="mm">လက်ကျန်</span></th>
                    </tr>
                    <tr>
                        <th><span class="eng">Qty</span><span class="mm">အရေအတွက်</span></th>
                        <th><span class="eng">Unit<br>Price</span><span class="mm">တစ်ခုချင်း<br>တန်ဖိုး</span></th>
                        <th><span class="eng">Amount</span><span class="mm">စုစုပေါင်း <br> တန်ဖိုး</span></th>
                        <th><span class="eng">Qty</span><span class="mm">အရေအတွက်</span></th>
                        <th><span class="eng">Amount</span><span class="mm">စုစုပေါင်း <br> တန်ဖိုး</span></th>
                        <th><span class="eng">Qty</span><span class="mm">အရေအတွက်</span></th>
                        <th><span class="eng">Amount</span><span class="mm">စုစုပေါင်း <br> တန်ဖိုး</span></th>
                        <th><span class="eng">Qty</span><span class="mm">အရေအတွက်</span></th>
                        <th><span class="eng">Amount</span><span class="mm">စုစုပေါင်း <br> တန်ဖိုး</span></th>
                        <th><span class="eng">Qty</span><span class="mm">အရေအတွက်</span></th>
                        <th><span class="eng">Amount</span><span class="mm">စုစုပေါင်း <br> တန်ဖိုး</span></th>
                    </tr>
                </thead>
                <tbody>
                    @php $i = 1; @endphp
                    @foreach ($amends as $val)
                        <tr>
                            <td>{{ $i++ }}</td>
                            <td>{{ $val->Description }} <br> {{ $val->hscode->code }}</td>
                            <td>{{ $val->Qty }}</td>
                            <td>{{ $val->UnitPrice }} $</td>
                            <td>{{ $val->TotalPrice }} $</td>
                            <td>{{ $val->AppliedQty }}</td>
                            <td>{{ $val->AppliedAmount }} $</td>
                            <td>{{ $val->ReturnedQty }}</td>
                            <td>{{ $val->ReturnedAmt }} $</td>
                            <td>{{ $val->ApplyingQty }}</td>
                            <td>{{ $val->ApplyingAmount }} $</td>
                            <td>{{ $val->BalanceQty }}</td>
                            <td>{{ $val->BalanceAmt }} $</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <br>
            <div class="mx-2">
                <h4>Attachments</h4>
                @foreach ($micLetters as $val)
                    <div class="row p-1 ">
                        <div class="col">
                            <span class="text-primary">မြန်မာနိုင်ငံရင်းနှီးမြှုပ်နှံမှုကော်မရှင်၏ {{ $val->LetterDate }}
                                ရက်စွဲပါစာအမှတ်၊ {{ $val->LetterNo }}</span>
                        </div>
                        <div class="col">
                            <a href="{{ URL::to($val->LetterAttach) }}" class="btn btn-outline-green">View</a>
                        </div>
                    </div>
                    <hr class="text-center" style="max-width: 95%;">
                @endforeach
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
        <!-- ------------------------------------------------------------------------------------------------ -->

        <!-- ------------------------------------------------------------------------- -->
        <script type="text/javascript">
            $(document).ready(function() {
                $('#myTableRaw').dataTable({
                    "scrollX": true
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
    @endsection

    @section('scripts')
        <script src="js/customJSFiles/machinery/machineryForm.js"></script>
    @endsection
