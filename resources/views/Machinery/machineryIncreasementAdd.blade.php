@extends('layouts.customLayout')


@section('navbar')
    <x-navbar />
@endsection


@section('content')
    <style>
        .border {
            padding: 20px 20px;
            border: 1px solid black;
            background-color: #f5f5f0;
        }
    </style>
    <div class="container border">
        <p style="font-size:20px;">Add Machinery Increasement</p>
        <hr>
        <form action="">
            <div class="row mt-3">
                <div class="col-md-6">
                    <label for="">Description</label>
                    <input type="text" class="form-control">
                </div>

                <div class="col-md-6">
                    <label for="">HS Code</label>
                    <input type="text" class="form-control">
                </div>
            </div>

            <div class="row mt-3">
                <div class="col-md-6">
                    <label for="">Unit</label>
                    <input type="text" class="form-control">
                </div>

                <div class="col-md-6">
                    <label for="">Quantity</label>
                    <input type="text" class="form-control">
                </div>
            </div>

            <div class="row mt-3">
                <div class="col-md-6">
                    <label for="">Unit Price (US$)</label>
                    <input type="text" class="form-control">
                </div>


            </div>
            <hr>
            <div class="row mt-3">
                <div class="d-flex justify-content-center">
                    <a href="" class="btn btn-green" style="width: 150px;">Add</a>
                    <a href="{{ route('machineryIncreasement.home') }}" class="btn btn-danger"
                        style="width: 150px; margin-left:10px;">Back</a>
                </div>

            </div>
        </form>

    </div>
@endsection

@section('scripts')
    <script src="js/customJSFiles/machinery/machineryForm.js"></script>
@endsection
