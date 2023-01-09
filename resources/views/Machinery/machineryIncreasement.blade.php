@extends('layouts.customLayout')


@section('navbar')
    <x-navbar />
@endsection


@section('content')
    <style>
        .heading {
            text-align: center;
            font-size: 17px;
        }

        td {
            text-align: center;
            vertical-align: middle;
        }
    </style>
    <div class="container">

        <div class="mt-3 tabcontent">
            <div class="my-3  d-flex justify-content-end">
                <a href="{{ route('machineryIncreasement.Add') }}" class="btn btn-green" style="width: 200px;">Add</a>
            </div>
            <table class="table table-bordered">
                <thead style="vertical-align:middle; text-align:center;">
                    <tr>
                        <th>No</th>
                        <th>Description</th>
                        <th>HS Code</th>
                        <th>Unit</th>
                        <th>Quantity</th>
                        <th>Unit Price (US$)</th>
                        <th>Total Price (US$)</th>
                        <th colspan="2">Action</th>
                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td>1</td>
                        <td style="text-align: left;">Two-Pin</td>
                        <td>87089900</td>
                        <td>Set</td>
                        <td>5</td>
                        <td>3,450</td>
                        <td>17,250</td>
                        <td style="text-align: center;"><button class="btn btn-warning">Edit</button></td>
                        <td style="text-align: center;"><button class="btn btn-danger">Delete</button></td>
                    </tr>
                    <tr>
                        <td>1</td>
                        <td style="text-align: left;">Two-Pin</td>
                        <td>87089900</td>
                        <td>Set</td>
                        <td>5</td>
                        <td>3,450</td>
                        <td>17,250</td>
                        <td style="text-align: center;"><button class="btn btn-warning">Edit</button></td>
                        <td style="text-align: center;"><button class="btn btn-danger">Delete</button></td>




                    </tr>
                    <tr>
                        <td>1</td>
                        <td style="text-align: left;">Two-Pin</td>
                        <td>87089900</td>
                        <td>Set</td>
                        <td>5</td>
                        <td>3,450</td>
                        <td>17,250</td>
                        <td style="text-align: center;"><button class="btn btn-warning">Edit</button></td>
                        <td style="text-align: center;"><button class="btn btn-danger">Delete</button></td>




                    </tr>
                    <tr>
                        <td>1</td>
                        <td style="text-align: left;">Two-Pin</td>
                        <td>87089900</td>
                        <td>Set</td>
                        <td>5</td>
                        <td>3,450</td>
                        <td>17,250</td>
                        <td style="text-align: center;"><button class="btn btn-warning">Edit</button></td>
                        <td style="text-align: center;"><button class="btn btn-danger">Delete</button></td>




                    </tr>
                    <tr>
                        <td>1</td>
                        <td style="text-align: left;">Two-Pin</td>
                        <td>87089900</td>
                        <td>Set</td>
                        <td>5</td>
                        <td>3,450</td>
                        <td>17,250</td>
                        <td style="text-align: center;"><button class="btn btn-warning">Edit</button></td>
                        <td style="text-align: center;"><button class="btn btn-danger">Delete</button></td>




                    </tr>
                    <tr>
                        <td>1</td>
                        <td style="text-align: left;">Two-Pin</td>
                        <td>87089900</td>
                        <td>Set</td>
                        <td>5</td>
                        <td>3,450</td>
                        <td>17,250</td>
                        <td style="text-align: center;"><button class="btn btn-warning">Edit</button></td>
                        <td style="text-align: center;"><button class="btn btn-danger">Delete</button></td>




                    </tr>
                    <tr style="border-bottom-width: 1px;">
                        <td>1</td>
                        <td style="text-align: left;">Two-Pin</td>
                        <td>87089900</td>
                        <td>Set</td>
                        <td>5</td>
                        <td>3,450</td>
                        <td>17,250</td>
                        <td style="text-align: center;"><button class="btn btn-warning">Edit</button></td>
                        <td style="text-align: center;"><button class="btn btn-danger">Delete</button></td>
                    </tr>
                </tbody>


            </table>

        </div>

    </div>
    </div>
@endsection

@section('scripts')
    <script src="js/customJSFiles/machinery/machineryForm.js"></script>
@endsection
