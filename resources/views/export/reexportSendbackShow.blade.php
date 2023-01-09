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
        <form action="{{ route('itemReApply', $id) }}" method="post" enctype="multipart/form-data">
            <button type="submit" class="btn btn-primary mt-4"
                style="margin-top:8px; height:40px; margin-left: 1010px; border-radius: 0;">
                ReApply
            </button>
            @csrf
            <div class="tabcontent">
                <label
                    class="mb-2 text-danger {{ $item_attaches->count() == 0 ? 'd-none' : '' }}">ပြန်လည်ပြင်ဆင်ရမည့်ဖိုင်များ</label>
                @foreach ($item_attaches as $attach)
                    <div class="row border-bottom p-2">
                        <div class="col">
                            <label>{{ $attach->attach_description->name }}</label>
                            <div class="row">
                                <div class="col-md-6">
                                    <input type="file" class="form-control" required name="attach{{ $attach->id }}"
                                        accept=".pdf">
                                </div>
                                <div class="col-md-2">
                                    <a href="{{ URL::to($attach->path) }}" class="btn btn-outline-green">View Old File</a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
                @foreach ($micLetters as $val)
                    <div class="row mb-2 border-bottom p-2">
                        <div class="col">
                            <label>Letter no: {{ $val->LetterNo }}</label>
                            <div class="row">
                                <div class="col-md-6">
                                    <input type="file" class="form-control" required name="letter{{ $val->id }}"
                                        accept=".pdf">
                                </div>
                                <div class="col-md-2">
                                    <a href="{{ URL::to($val->LetterAttach) }}" class="btn btn-outline-green">View Old
                                        File</a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
                @foreach ($invoices as $invoice)
                    <div class="row border-bottom p-2">
                        <div class="col">
                            <label>Invoice No: {{ $invoice->InvoiceNo }}/ {{ $invoice->InvoiceDate }}</label>
                            <div class="row">
                                <div class="col-md-6">
                                    <input type="file" class="form-control" required name="invoice{{ $invoice->id }}"
                                        accept=".pdf">
                                </div>
                                <div class="col-md-2">
                                    <a href="{{ URL::to($invoice->InvoiceAttach) }}" class="btn btn-outline-green">View Old
                                        File</a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
                <br><br>
            </div>
        </form>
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
