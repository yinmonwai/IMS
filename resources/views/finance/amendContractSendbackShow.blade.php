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

        <form action="{{ route('amendContractReapply', $application_head->id) }}" method="post" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="head_id" value="{{ $id }}">

            <div class="my-5 tabcontent">
                <label class="my-2 text-danger">
                   <span class="mm">ပြန်လည်ပြင်ဆင်ရမည့်ဖိုင်များ</span>
                   <span class="en">Attachments that need to be amended</span>
                </label>
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-triangle"></i> <!-- Font Awesome exclamation triangle icon -->
                        <ul class="list-unstyled">
                            @foreach ($errors->all() as $error)
                                <li><i class="fas fa-caret-right"></i> {{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                @foreach ($attaches as $attach)
                    <div class="row mb-2 border-bottom p-2">
                        <div class="col">
                            <label class="mb-2">
                                <span class="en">{{ $attach->attach_description->name }}</span>
                                <span class="mm">{{ $attach->attach_description->nameMM }}</span>
                            </label>
                            <div class="row">
                                <div class="col-md-6">
                                    <input type="file" class="form-control" required name="attach{{ $attach->id }}"
                                        accept=".pdf">
                                </div>
                                <div class="col-md-2">
                                    <a href="{{ route('file', $attach->path) }}" class="btn btn-outline-green">View Old File</a>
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
@endsection
