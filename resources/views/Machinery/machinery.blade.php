@extends('layouts.customLayout')


@section('navbar')
    <x-navbar />
@endsection


@section('content')
    <style>
        .tabcontent {
            padding: 6px 12px;
            border: 1px solid;
            border-width: 2px;
            border-color: #adad85;
        }
    </style>
    <div class="container">
        <form action="#" method="#">
            <div class="row">

                <div class="col-md-2 col-sm-12">
                    <label class="mt-2 mr-1">Item Code</b></label>
                    <input type="text" id="search" class="form-control" placeholder="" name="" value="">
                </div>

                <div class="col-md-2 col-sm-12">
                    <label class="mt-2 mr-1">Category</b></label>
                    <input type="text" id="search" class="form-control" placeholder="" name="" value="">
                </div>

                <div class="col-md-1 col-sm-12">
                    <button class="btn btn-primary" style="margin-top: 32px;">
                        <i class="fa fa-search" aria-hidden="true"></i></button>
                </div>

                <div class="col-md-7 col-sm-12 mt-4">
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#staticBackdrop"
                        style="margin-top:8px; height:40px; float:right;">
                        Add
                    </button>
                </div>
            </div>
            <!-- ------------------------------------------------------------------------------------------------ -->
            <!-- Modal -->
            <div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
                aria-labelledby="staticBackdropLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header" style="background-color: green; color:white;">
                            <h5 class="modal-title" id="staticBackdropLabel">Import</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div>
                                <table class="table" style="text-align: center;">
                                    <tbody>
                                        <tr>
                                            <td>No</td>
                                            <td>HS Code</td>
                                            <td>Description</td>
                                            <td>Quantity</td>
                                        </tr>

                                        <tr>
                                            <td>1</td>
                                            <td>1234</td>
                                            <td>Just Description</td>
                                            <td style="display: flex; justify-content: center;"><input type="text"
                                                    class="form-control" style="width: 150px;"></td>
                                        </tr>

                                        <tr>
                                            <td>2</td>
                                            <td>2345</td>
                                            <td>Just Description</td>
                                            <td style="display: flex; justify-content: center;"><input type="text"
                                                    class="form-control" style="width: 150px;"></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <a class="btn btn-secondary" data-bs-dismiss="modal">Close</button>

                                <a href="{{ route('machinery.import') }}" class="btn btn-primary">Add</a>

                        </div>
                    </div>
                </div>
            </div>
            <!-- ------------------------------------------------------------------------- -->
        </form>

        <div class="mt-3 tabcontent">
            <table class="table table-bordered" style="text-align: center;">
                <thead style="vertical-align:middle; text-align:center;">
                    <tr>
                        <th>No</th>
                        <th>Description</th>
                        <th>HS Code</th>
                        <th>Unit</th>
                        <th>Unit Price</th>
                        <th>Quantity</th>
                        <th>Total Price</th>
                        <th></th>
                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td>1</td>
                        <td>...</td>
                        <td>...</td>
                        <td>...</td>
                        <td>...</td>
                        <td>...</td>
                        <td>...</td>
                        <td>
                            <input type="checkbox" style="width: 20px; height:20px;">
                        </td>
                    </tr>


                    <tr>
                        <td>1</td>
                        <td>...</td>
                        <td>...</td>
                        <td>...</td>
                        <td>...</td>
                        <td>...</td>
                        <td>...</td>
                        <td>
                            <input type="checkbox" style="width: 20px; height:20px;">
                        </td>
                    </tr>


                    <tr>
                        <td>1</td>
                        <td>...</td>
                        <td>...</td>
                        <td>...</td>
                        <td>...</td>
                        <td>...</td>
                        <td>...</td>
                        <td>
                            <input type="checkbox" style="width: 20px; height:20px;">
                        </td>
                    </tr>

                    <tr>
                        <td>1</td>
                        <td>...</td>
                        <td>...</td>
                        <td>...</td>
                        <td>...</td>
                        <td>...</td>
                        <td>...</td>
                        <td>
                            <input type="checkbox" style="width: 20px; height:20px;">
                        </td>
                    </tr>

                </tbody>

            </table>
        </div>

    </div>
@endsection

@section('scripts')
    <script src="js/customJSFiles/machinery/machineryForm.js"></script>
@endsection
