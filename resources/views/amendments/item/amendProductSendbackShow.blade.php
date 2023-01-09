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
    </style>

    <div class="container ">
        <form action="{{ route('itemReApply', $id) }}" method="post" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="id" value="{{ $id }}" id="head_id">

            <div class="my-5 tabcontent">
                <label class="my-2 text-danger">ပြန်လည်ပြင်ဆင်ရမည့်ဖိုင်များ</label>
                @foreach ($attaches as $attach)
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
                <hr>
                <div class="d-flex justify-content-end mt-4">
                    <button class="btn btn-green me-2">Reapply</button>
                    <a href="{{ url()->previous() }}" class="ms-3 btn btn-outline-danger">Cancel</a>
                </div>
            </div>
        </form>
    </div>
@endsection
