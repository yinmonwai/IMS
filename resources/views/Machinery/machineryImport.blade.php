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
        <p class="heading">_____ Company Limited</p>
        <p class="heading">List of Machiery To Be Imported (Brand New)</p>
        <div class="mt-3 tabcontent">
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
                        <td style="text-align: center;"><button class="btn btn-danger">Edit</button></td>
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
                        <td style="text-align: center;"><button class="btn btn-danger">Edit</button></td>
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
                        <td style="text-align: center;"><button class="btn btn-danger">Edit</button></td>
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
                        <td style="text-align: center;"><button class="btn btn-danger">Edit</button></td>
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
                        <td style="text-align: center;"><button class="btn btn-danger">Edit</button></td>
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
                        <td style="text-align: center;"><button class="btn btn-danger">Edit</button></td>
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
                        <td style="text-align: center;"><button class="btn btn-danger">Edit</button></td>
                        <td style="text-align: center;"><button class="btn btn-danger">Delete</button></td>





                    </tr>
                </tbody>
                <tfoot>
                    <tr>
                        <td></td>
                        <td colspan="5">Total(US$)</td>
                        <td colspan="2">705,350</td>


                    </tr>
                    <tr>
                        <td></td>
                        <td colspan="5">Total US$ in millions</td>
                        <td colspan="2">0,705</td>

                    </tr>

                </tfoot>

            </table>
            <p style="color: red; font-size: 15px;"><span class="eng">Note : The equipment is imported from China,
                    Indonesia
                    and Thailand.</span><span class="mm">မှတ်ချက်။ ။ စက်ပစ္စည်းများကို တရုတ်၊ အင်ဒိုနီးရှားနှင့်
                    ထိုင်းနိုင်ငံမှတင်သွင်းမည်ဖြစ်ပါသည်။</span></p>
        </div>

    </div>
    </div>
@endsection

@section('scripts')
@endsection
