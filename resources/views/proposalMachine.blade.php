@extends('layouts.customLayout')


@section('navbar')
    <x-navbar />
@endsection


@section('content')
    <style>
        .tabcontent {
            padding: 40px 50px;
            /*border: 1px solid;
                border-width: 1px;
                border-color: #eae5e5;*/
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
            border-top: 1px solid lightgray;
        }

        .modal-header {
            display: flex;
            flex-shrink: 0;
            align-items: center;
            justify-content: space-between;
            padding: 6px 6px;
            border-bottom: 1px solid #00ab46;
            border-top-left-radius: calc(.3rem - 1px);
            border-top-right-radius: calc(.3rem - 1px);
        }
    </style>

    <div class="container-fluid ">

        <div class="mt-3 mb-5 tabcontent">

            <button type="button" class="btn btn-sm btn-success my-3" data-bs-toggle="modal" data-bs-target="#MachineModal"
                style="float: right;" id="table1">
                <i class="fa fa-plus-circle"></i>
                <span class="mm">အသစ်ထည့်ပါ</span><span class="eng">Add</span>
            </button>
            <table class="table table-bordered display hover cell-border" id="myTable1">
                <thead style="vertical-align:middle; text-align:center;">
                    <tr>
                        <th colspan="10"><b>စက်ပစ္စည်းစာရင်း (အခွန်ကင်းလွတ်)</b></th>
                    </tr>
                    <tr>
                        <th>#</th>
                        <th width="20%">Description</th>
                        <th width="40%">HS Code</th>
                        <th>Unit</th>
                        <th>Unit Price</th>
                        <th>Quantity</th>
                        <th>Import Form</th>
                        <th>Imported Country</th>
                        <th>Total Price</th>
                        <th width="8%">Action</th>
                    </tr>
                </thead>


            </table>
            <br>

            <button type="button" class="btn btn-sm btn-success my-3" data-bs-toggle="modal" data-bs-target="#MachineModal"
                style="float: right;" id="table2">
                <i class="fa fa-plus-circle"></i>
                <span class="mm">အသစ်ထည့်ပါ</span><span class="eng">Add</span>
            </button>
            <table class="table table-bordered display hover cell-border" id="myTable2">
                <thead style="vertical-align:middle; text-align:center;">
                    <tr>
                        <th colspan="10"><b>စက်ပစ္စည်း (အခွန်ပေးဆောင်)</b></th>
                    </tr>
                    <tr>
                        <th>#</th>
                        <th width="20%">Description</th>
                        <th width="40%">HS Code</th>
                        <th>Unit</th>
                        <th>Unit Price</th>
                        <th>Quantity</th>
                        <th>Import Form</th>
                        <th>Imported Country</th>
                        <th>Total Price</th>
                        <th width="8%">Action</th>
                    </tr>
                </thead>

            </table>
            <br>

            <button type="button" class="btn btn-sm btn-success my-3" data-bs-toggle="modal" data-bs-target="#MachineModal"
                style="float: right;" id="table3">
                <i class="fa fa-plus-circle"></i>
                <span class="mm">အသစ်ထည့်ပါ</span><span class="eng">Add</span>
            </button>
            <table class="table table-bordered display hover cell-border" id="myTable3">
                <thead style="vertical-align:middle; text-align:center;">
                    <tr>
                        <th colspan="10"><b>လုပ်ငန်းသုံး ပစ္စည်း (အခွန်ကင်းလွတ်)</b></th>
                    </tr>
                    <tr>
                        <th>#</th>
                        <th width="20%">Description</th>
                        <th width="40%">HS Code</th>
                        <th>Unit</th>
                        <th>Unit Price</th>
                        <th>Quantity</th>
                        <th>Import Form</th>
                        <th>Imported Country</th>
                        <th>Total Price</th>
                        <th width="8%">Action</th>
                    </tr>
                </thead>

            </table>
            <br>

            <button type="button" class="btn btn-sm btn-success my-3" data-bs-toggle="modal" data-bs-target="#MachineModal"
                style="float: right;" id="table4">
                <i class="fa fa-plus-circle"></i>
                <span class="mm">အသစ်ထည့်ပါ</span><span class="eng">Add</span>
            </button>
            <table class="table table-bordered display hover cell-border" id="myTable4">
                <thead style="vertical-align:middle; text-align:center;">
                    <tr>
                        <th colspan="10"><b>လုပ်ငန်းသုံး ပစ္စည်း (အခွန်ပေးဆောင်)</b></th>
                    </tr>
                    <tr>
                        <th>#</th>
                        <th width="20%">Description</th>
                        <th width="40%">HS Code</th>
                        <th>Unit</th>
                        <th>Unit Price</th>
                        <th>Quantity</th>
                        <th>Import Form</th>
                        <th>Imported Country</th>
                        <th>Total Price</th>
                        <th width="8%">Action</th>
                    </tr>
                </thead>

            </table>
            <br>

            <button type="button" class="btn btn-sm btn-success my-3" data-bs-toggle="modal" data-bs-target="#MachineModal"
                style="float: right;" id="table5">
                <i class="fa fa-plus-circle"></i>
                <span class="mm">အသစ်ထည့်ပါ</span><span class="eng">Add</span>
            </button>
            <table class="table table-bordered display hover cell-border" id="myTable5">
                <thead style="vertical-align:middle; text-align:center;">
                    <tr>
                        <th colspan="10"><b>ဆောက်လုပ်ရေးသုံး ပစ္စည်း (အခွန်ကင်းလွတ်)</b></th>
                    </tr>
                    <tr>
                        <th>#</th>
                        <th width="20%">Description</th>
                        <th width="40%">HS Code</th>
                        <th>Unit</th>
                        <th>Unit Price</th>
                        <th>Quantity</th>
                        <th>Import Form</th>
                        <th>Imported Country</th>
                        <th>Total Price</th>
                        <th width="8%">Action</th>
                    </tr>
                </thead>

            </table>
            <br>
            <button type="button" class="btn btn-sm btn-success my-3" data-bs-toggle="modal" data-bs-target="#MachineModal"
                style="float: right;" id="table6">
                <i class="fa fa-plus-circle"></i>
                <span class="mm">အသစ်ထည့်ပါ</span><span class="eng">Add</span>
            </button>
            <table class="table table-bordered display hover cell-border" id="myTable6">
                <thead style="vertical-align:middle; text-align:center;">
                    <tr>
                        <th colspan="10"><b>ဆောက်လုပ်ရေးသုံး ပစ္စည်း (အခွန်ပေးဆောင်)</b></th>
                    </tr>
                    <tr>
                        <th>#</th>
                        <th width="20%">Description</th>
                        <th width="40%">HS Code</th>
                        <th>Unit</th>
                        <th>Unit Price</th>
                        <th>Quantity</th>
                        <th>Import Form</th>
                        <th>Imported Country</th>
                        <th>Total Price</th>
                        <th width="8%">Action</th>
                    </tr>
                </thead>

            </table>

            <span class="badge bg-info p-2 my-3" style="font-size: 16px; margin-left: 88%;">Total Value - $</span>
        </div>

        <!-- Machine Modal -->
        <div class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" id="MachineModal" tabindex="-1" role="dialog" aria-labelledby="MachineModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document" style="min-width: 70%;">
                <form class="form" action="" method="post"></form>
                <div class="modal-content">
                    <div class="modal-header text-white" style="background-color: #00ab46;">
                        <h5 class="modal-title" id="exampleModalLabel">
                            <i class="fa fa-user-o" aria-hidden="true"></i><span
                                class="mm">ပစ္စည်းအချက်အလက်</span><span class="eng">New Machine Information </span>

                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body row container">
                        <input type="hidden" name="" id="table_id">
                        <input type="hidden" name="id" id="id">
                        <div class="row mt-2">
                            <div class="col-md-12">
                                <label class="modallabel">
                                    <span class="eng">Description</span> <span class="mm">အကြောင်းအရာ </span>
                                </label>
                                <input type="text" class="form-control description" name="description">

                            </div>

                        </div>
                        <div class="row mt-2">
                            <div class="col-md-6">
                                <label class="modallabel col-md-12 " style="padding:0px;"><span class="mm">HS
                                        ကုတ်နံပါတ်</span><span class="eng">HS Code </span></label>
                                <select class="form-control hsCode_id" name="hsCode_id">
                                    <option value="">Select</option>
                                    @foreach ($hsCode as $code)
                                        <option class="code{{ $code->id }}" value="{{ $code->id }}">
                                            {{ $code->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="modallabel">
                                    <span class="eng">Unit</span> <span class="mm">ယူနစ် </span>
                                </label>
                                <input type="text" class="form-control unit" name="unit">
                            </div>

                        </div>
                        <div class="row mt-2">
                            <div class="col-md-6">
                                <label class="modallabel col-md-6 " style="padding:0px;"><span
                                        class="mm">ဈေးနှုန်း</span><span class="eng">Unit Price</span></label>
                                <input type="text" class="form-control unitPrice" name="unitPrice">
                            </div>
                            <div class="col-md-6">
                                <label class="modallabel col-md-12 " style="padding:0px;"><span
                                        class="mm">Currency</span><span class="eng">Currency </span></label>
                                <select class="form-control currency_id" name="currency_id">
                                    <option value="1">USD</option>
                                    <option value="2">MMK</option>
                                </select>
                            </div>

                        </div>
                        <div class="row mt-2">
                            <div class="col-md-6">
                                <label class="modallabel col-md-6 " style="padding:0px;"><span
                                        class="mm">အရေအတွက်</span><span class="eng">Quantity</span></label>
                                <input type="text" class="form-control qty" name="qty">
                            </div>
                            <div class="col-md-6">
                                <label class="modallabel col-md-6 " style="padding:0px;"><span
                                        class="mm">စုစုပေါင်း</span><span class="eng">Total Price</span></label>
                                <input type="text" class="form-control totalPrice" name="totalPrice" disabled>
                            </div>
                        </div>
                        <div class="row mt-2">
                            <div class="col-md-6">
                                <label class="modallabel col-md-12 " style="padding:0px;"><span
                                        class="mm">တင်သွင်းသည့်ပုံစံ</span><span class="eng">Import From
                                    </span></label>
                                <select class="form-control importType_id" name="importType_id">
                                    <option class="import1" value="1">Foreign</option>
                                    <option class="import2" value="2">Local</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="modallabel col-md-12 " style="padding:0px;"><span
                                        class="mm">တင်သွင်းသည့်နိုင်ငံ</span><span class="eng">Imported Country
                                    </span></label>
                                <select class="form-control country_id" name="country_id">
                                    <option value="8">Select</option>
                                    @foreach ($countries as $country)
                                        <option class="country{{ $country->id }}" value="{{ $country->id }}">
                                            {{ $country->CountryName }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-success btnSave">Save</button>
                        <button type="submit" class="btn btn-success btnUpdate">Update</button>
                    </div>
                </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        var addMachine = "{{ URL::route('proposal.addMachine') }}";
        var updateMachine = "{{ URL::route('proposal.updateMachine') }}";
        var deleteProposalMachine = "{{ URL::route('proposal.deleteProposalMachine') }}";
        var fetchMachineTaxExempted = "{{ URL::route('proposal.fetchMachineTaxExempted') }}";
        var fetchMachineTax = "{{ URL::route('proposal.fetchMachineTax') }}";
        var fetchWorkingMachineTaxExempted = "{{ URL::route('proposal.fetchWorkingMachineTaxExempted') }}";
        var fetchWorkingMachineTax = "{{ URL::route('proposal.fetchWorkingMachineTax') }}";
        var fetchBuildingMachineTaxExempted = "{{ URL::route('proposal.fetchBuildingMachineTaxExempted') }}";
        var fetchBuildingMachineTax = "{{ URL::route('proposal.fetchBuildingMachineTax') }}";
    </script>
    <script src="{{ asset('js/customJSFiles/proposal/machine/proposalMachine.js') }}"></script>
@endsection
