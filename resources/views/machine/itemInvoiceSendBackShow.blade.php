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
        <form action="{{ route('exportImportReApply', $id) }}" method="post" enctype="multipart/form-data">
            @csrf
            <div class="my-5 tabcontent">
                <label class="mb-2 text-danger">ပြန်လည်ပြင်ဆင်ရမည့်ဖိုင်များ</label>
                @foreach ($item_attaches as $attach)
                    <div class="row mb-2 border-bottom p-2">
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
                @foreach ($invoices as $val)
                    <div class="row mb-2 border-bottom p-2">
                        <div class="col">
                            <div class="row">
                                <div class="col">
                                    <label>Invoice No: {{ $val->InvoiceNo }}</label>
                                    <input type="file" class="form-control" required name="invoice{{ $val->id }}"
                                        accept=".pdf">
                                </div>
                                <div class="col mt-4">
                                    <a href="{{ URL::to($val->InvoiceAttach) }}" class="btn btn-outline-green">View Old
                                        File</a>
                                </div>
                                <div class="col">
                                    <label>Sale Contract </label>
                                    <input type="file" class="form-control" required name="contract{{ $val->id }}"
                                        accept=".pdf">
                                </div>
                                <div class="col mt-4">
                                    <a href="{{ URL::to($val->SaleContractAttach) }}" class="btn btn-outline-green">View
                                        Old File</a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
                <button type="submit" class="btn btn-primary" style="margin-top:8px; height:40px;">
                    ReApply
                </button>
            </div>
        </form>
    </div>
    <script type="text/javascript">
        $(document).ready(function() {
            $('#myTable').DataTable();
        });
    </script>
@endsection
