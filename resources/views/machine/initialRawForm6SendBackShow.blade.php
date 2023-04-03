@extends('layouts.customLayout')


@section('navbar')
    <x-navbar />
@endsection

@section('content')
    <style>
        .tabcontent {
            padding: 16px 22px;
            border: 1px solid;
            border-width: 2px;
            border-color: #eae5e5;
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
            background: #eee;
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

    <div class="container ">
        <form action="{{ route('itemReApply', $id) }}" method="post" enctype="multipart/form-data">
            <button type="submit" class="btn btn-primary mt-4 mb-2" style="margin-top:8px; height:40px; margin-left: 1030px;">
                ReApply
            </button>
            @csrf
            <input type="hidden" name="head_id" value="{{ $id }}">
            <div class="tabcontent">
                <label
                    class="mb-2 text-danger {{ $item_attaches->count() == 0 ? 'd-none' : '' }}">
                    <span class="mm">ပြန်လည်ပြင်ဆင်ရမည့်ဖိုင်များ</span>
                    <span class="en">Files to be modified</span>
                </label>
                @foreach ($item_attaches as $attach)
                    <div class="row border-bottom p-2">
                        <div class="col">
                            <label class="required">
                                <span class="mm">{{ $attach->attach_description->nameMM }} </span>
                                <span class="en">{{ $attach->attach_description->name }} </span>
                            </label>
                            <div class="row">
                                <div class="col-md-6">
                                    <input type="file" id="reAttach" class="form-control" required name="attach{{ $attach->id }}"
                                        accept=".pdf">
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
                                    <input type="file" id="reAttachInvoice" class="form-control" required name="invoice{{ $invoice->id }}"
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
            <div>
                <a href="{{url()->previous()}}" type="button" class="btn btn-outline-danger mt-3 mb-5">Back</a>
            </div>
        </form>
    </div>
@endsection
