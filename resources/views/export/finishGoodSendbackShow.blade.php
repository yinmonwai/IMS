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
        <form action="{{ route('finishGoodReapply') }}" method="post" enctype="multipart/form-data">
            <button type="submit" class="btn btn-primary mt-4"
                style="margin-top:8px; height:40px; margin-left: 1010px; border-radius: 0;">
                ReApply
            </button>
            @csrf
            <input type="hidden" name="head_id" value="{{ $id }}">

            <div class="tabcontent">

                <label
                    class="mb-2 text-danger {{ $item_attaches->count() == 0 ? 'd-none' : '' }}">ပြန်လည်ပြင်ဆင်ရမည့်ဖိုင်များ</label>
                @foreach ($item_attaches as $attach)
                    <div class="row border-bottom p-2">
                        <div class="col">
                            <label>{{ $attach->attach_description->name }}</label>
                            <div class="row">
                                <div class="col-md-6">
                                    <input type="file" class="form-control" required name="attach{{ $attach->id }}">
                                </div>
                                <div class="col-md-2">
                                    <a href="{{ URL::to($attach->path) }}" class="btn btn-outline-green">View Old File</a>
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
                                    <input type="file" class="form-control" required name="invoice{{ $invoice->id }}">
                                </div>
                                <div class="col-md-2">
                                    <a href="{{ URL::to($invoice->InvoiceAttach) }}" class="btn btn-outline-green">View Old
                                        File</a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
                @if ($item_data != null)
                    <div class="row {{ $item_data->PermitNo != null ? '' : 'd-none' }}">
                        <div class="col-md-6 p-3">
                            <label for="permitno">စာနံပါတ် (မြန်မာလိုရိုက်ထည့်ပါ)</label>
                            <input id="permitno" type="text" class="form-control mt-1" name="permitNo"
                                value="{{ $item_data->PermitNo }}">
                            <small class="text-danger">ဥပမာ။ မရက-၉/န-ထွေ/၂၀၂၂(၂၀၄၃၉)</small>
                        </div>
                        <div class="col-md-6 p-3">
                            <label for="permitdate">စာနံပါတ်ထုတ်ပေးသည့်နေစွဲ</label>
                            <input id="permitdate" type="date" class="form-control mt-1" name="permitDate"
                                value="{{ $item_data->PermitDate }}">
                        </div>
                    </div>
                @endif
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
