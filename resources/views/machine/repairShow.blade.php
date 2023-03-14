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
            <table class="table table-bordered hover cell-border text-center" id="myTable">
                <thead style="vertical-align:middle; text-align:center;">
                    <tr>
                        <th colspan="1"></th>
                        <th colspan="4">မူလအဆိုပြချက်ပါ</th>
                        <th colspan="1">ပြန်လည်တင်ပို့မည့်</th>
                    </tr>
                    <tr>
                        <th>No</th>
                        <th>Description/ HS Code</th>
                        <th>Unit</th>
                        <th>Qty</th>
                        <th>UnitPrice</th>
                        <th>Qty</th>
                    </tr>
                </thead>

                <tbody>
                    @php
                        $i = 1;
                        $total = 0;
                    @endphp
                    @foreach ($machines as $val)
                        <tr>
                            <td>{{ $i++ }}</td>
                            <td>{{ $val->machine->Description }} <br> {{ $val->machine->first_hs_code->code }}</td>
                            <td>{{ $val->machine->Unit }}</td>
                            <td>{{ $val->machine->Qty }}</td>
                            <td>{{ $val->machine->UnitPrice }}</td>
                            <td>{{ $val->ReturnQty }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="row m-1 mt-4" style="border: 1px solid lightgray;">
                <div class="m-4">
                    <h4 class="mb-4">Attachments</h4>
                    @foreach ($micLetters as $val)
                        <div class="row p-1 ">
                            <div class="col">
                                <span class="text-primary">မြန်မာနိုင်ငံရင်းနှီးမြှုပ်နှံမှုကော်မရှင်၏
                                    {{ $val->LetterDate }} ရက်စွဲပါစာအမှတ်၊ {{ $val->LetterNo }}</span>
                            </div>
                            <div class="col">
                                <a href="{{ URL::to($val->LetterAttach) }}" class="btn btn-outline-green">View</a>
                            </div>
                        </div>
                        <hr class="text-center" style="max-width: 95%;">
                    @endforeach
                    @foreach ($item_attaches as $attach)
                        <div class="row p-1 ">
                            <div class="col">
                                <p>{{ $attach->attach_description->name }}</p>
                            </div>
                            <div class="col">
                                <a href="{{ URL::to($attach->path) }}" class="btn btn-outline-green">View</a>
                            </div>
                        </div>
                        <hr class="text-center" style="max-width: 95%;">
                    @endforeach
                    @foreach ($invoices as $val)
                        <div class="row p-1 ">
                            <div class="col">
                                <p>Invoice No: {{ $val->InvoiceNo }}/ {{ $val->InvoiceDate }}</p>
                            </div>
                            <div class="col">
                                <a href="{{ URL::to($val->InvoiceAttach) }}" class="btn btn-outline-green">View</a>
                            </div>
                        </div>
                        <hr class="text-center" style="max-width: 95%;">
                    @endforeach
                </div>
            </div>
            <div class=" d-flex justify-content-start mt-3">
                <a href="{{ URL::previous() }}" class="btn btn-outline-dark px-4 py-2">Back</a>
            </div>
        </div>
        <br><br>
        <!-- ------------------------------------------------------------------------------------------------ -->

        <!-- ------------------------------------------------------------------------- -->
        <script type="text/javascript">
            $(document).ready(function() {
                $('#myTable').DataTable({
                    "scrollY": '60vh',
                    "scrollCollapse": true,
                });
                $('#myTable1').DataTable({
                    "scrollY": '60vh',
                    "scrollCollapse": true,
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
