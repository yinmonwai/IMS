@extends('layouts.customLayout')


@section('navbar')
    <x-navbar />
@endsection

@php
    $isImportDrawback = Request::route()->getName() === 'drawbackTISendback';
    $isExportDrawback = Request::route()->getName() === 'drawbackTIExportSendback';
@endphp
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
            <input type="hidden" name="head_id" value="{{ $id }}">

            <div class="tabcontent">
                <label
                    class="mb-2 text-danger {{ $item_attaches->count() && $invoices->count() == 0 ? 'd-none' : '' }}">ပြန်လည်ပြင်ဆင်ရမည့်ဖိုင်များ</label>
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
                    <div class="row border-bottom p-2">
                        <div class="col">
                            <label>Invoice : {{ $val->InvoiceNo }}/ {{ $val->InvoiceDate }}</label>
                            <div class="row">
                                <div class="col-md-6">
                                    <input type="file" class="form-control" required name="invoice{{ $val->id }}"
                                        accept=".pdf">
                                </div>
                                <div class="col-md-2">
                                    <a href="{{ URL::to($val->InvoiceAttach) }}" class="btn btn-outline-green">View Old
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
    </div>
    <!-- ------------------------------------------------------------------------------------------------ -->
@endsection
