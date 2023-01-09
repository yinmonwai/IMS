@extends('layouts.customLayout')

@section('navbar')
    <x-navbar />
@endsection

@section('content')
    <style>
        .tabcontent {
            padding: 16px 18px;
            border: 1px solid;
            border-width: 2px;
            border-color: #eae5e5;
            margin: 10px 60px;
        }
    </style>

    <div>
        <div class="tabcontent">
            <!-- <h1 style="font-size: 2em;">Payment </h1>
                <hr> -->
            <div class="row">
                <div class="col-5">
                    <div style="text-align:center;">
                        <img src="{{ asset('images/dica-logo.jpg') }}" alt=""
                            style="width:100px; height:100px;margin:10px 20px;">
                        <p>The Republic of The Union of Myanmar</p>
                        <p for="">Ministry of Investment and Foreign Economic Relations</p>
                        <p for="" style="color:green;">Directorate of Investment and Company Administration</p>
                        <p for="" style="color:orange;">Online Payment System for Myanamar Investment Commision</p>
                    </div>

                    <div style="text-align:center;border:2px solid;margin: 2px 100px;border-color:green;" class="mt-3">
                        <p style="margin-bottom: 3px;">Apply New Labour Application Form </p>
                        <p style="margin-bottom: 3px;" for="">Fees : 50000 Kyats</p>
                    </div>

                </div>
                <div class="col-7">
                    <h2>Payment Detail</h2>
                    <p>Complete your purchase by providing you payement details</p>
                    <div class="row mt-5">
                        <div class="col-4">
                            <label for="">Company Registration Number:</label>
                        </div>
                        <div class="col-5">
                            <input type="text" class="form-control">
                        </div>
                    </div>

                    <div class="row mt-2">
                        <div class="col-4">
                            <label for="">Name:</label>
                        </div>
                        <div class="col-5">
                            <input type="text" class="form-control">
                        </div>
                    </div>

                    <div class="row mt-2">
                        <div class="col-4">
                            <label for="">Address:</label>
                        </div>
                        <div class="col-5">
                            <input type="text" class="form-control">
                        </div>
                    </div>

                    <div class="row mt-2">
                        <div class="col-4">
                            <label for="">Form Fees:</label>
                        </div>
                        <div class="col-5">
                            <input type="text" class="form-control">
                        </div>
                    </div>

                    <div class="row mt-2">
                        <div class="col-4">
                            <label for="">Contact Email:</label>
                        </div>
                        <div class="col-5">
                            <input type="text" class="form-control">
                        </div>
                    </div>

                    <div class="row mt-2">
                        <div class="col-4">
                            <label for="">Phone Number:</label>
                        </div>
                        <div class="col-5">
                            <input type="text" class="form-control">
                        </div>
                    </div>

                    <div class="row mt-2">
                        <div class="col-4">

                        </div>
                        <div class="col-5">
                            <input type="text" class="form-control" style="width:210px;display: inline;" readonly>
                            <button class="btn btn-primary" style="display: inline;margin-bottom: 3px;">Generate
                                Code</button>
                        </div>
                    </div>

                    <div class="row mt-2">
                        <div class="col-4">
                            <label for="">Enter the text shown above:</label>
                        </div>
                        <div class="col-5">
                            <input type="text" class="form-control">
                        </div>
                    </div>


                    <div class="row mt-2">
                        <div class="col-4">

                        </div>
                        <div class="col-5">
                            <div class="d-flex justify-content-end mt-4" style="padding-left:20px;">
                                <button type="submit" class="btn btn-success me-2">Pay With MPU</button>
                                <a href="" class="btn btn-outline-danger">Cancel</a>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
        <br><br>
    </div>
@endsection
