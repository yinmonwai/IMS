@extends('layouts.adminLayout')



@section('content')
    <!-- ---------------------------------------------------------------------------------------------------------------------------- -->

    <style>
        .tabcontent {
            padding: 6px 12px;
            border: 1px solid #ccc;
        }

        .button1 {
            background-color: blue;
            color: white;
        }

        .button2 {
            background-color: green;
            color: white;
        }

        .button3 {
            background-color: purple;
            color: white;
        }

        .deletebutton {
            width: 100px;
            background-color: red;
            color: white;
            border: none;
            margin-bottom: 5px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        /* Zebra striping */
        .tr:nth-of-type(odd) {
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
    <div class="" style="margin-top: 100px;">
        <div class="tab">

        </div>

        <div id="NoteSheet" class="tabcontent mb-5">
            @if (session()->has('message'))
                <div class="alert alert-danger">
                    {{ session()->get('message') }}
                </div>
            @endif
            <h6 class="text-danger my-3">အခွန်ကင်းလွတ်ခွင့်နှင့် ကိုက်ညီမှုမရှိသော
                {{ Request::route()->getName() === 'machineForm6Approve' ? 'ပစ္စည်း' : 'ကုန်ကြမ်း' }}များအား ရွေးချယ်ပါ။
            </h6>
            <div class="mt-4">
                @php
                    $total_all = 0;
                    if (Request::route()->getName() === 'machineForm6Approve') {
                        $item1 = $machineItems;
                        $item2 = $workingItems;
                        $item3 = $buildingItems;
                    
                        $thead1 = 'စက်ပစ္စည်းစာရင်း';
                        $thead2 = 'လုပ်ငန်းသုံး ပစ္စည်းစာရင်း';
                        $thead3 = 'ဆောက်လုပ်ရေးသုံး ပစ္စည်းစာရင်း';
                    } else {
                        $item1 = $directRaws;
                        $item2 = $indirectRaws;
                        $item3 = $packagingRaws;
                    
                        $thead1 = 'Direct Raws';
                        $thead2 = 'In-Direct Raws';
                        $thead3 = 'Packaging Raws';
                    }
                @endphp
                <form action="{{ route('approve', $id) }}" method="POST">
                    @csrf

                    <table class="table table-bordered  hover cell-border" id="myTable">
                        <thead style="vertical-align:middle; text-align:center;">
                            <tr class="tr">
                                <th colspan="10"><b>{{ $thead1 }}</b></th>
                            </tr>
                            <tr>
                                <th>No</th>
                                <th>Description</th>
                                <th>HS Code</th>
                                <th>Unit</th>
                                <th>Unit Price</th>
                                <th>Quantity</th>
                                <th>Total Price</th>
                                <th>Imported Country</th>
                                <th></th>
                            </tr>
                        </thead>

                        <tbody>
                            @php
                                $i = 1;
                                $total = 0;
                                $total_all = 0;
                            @endphp
                            @foreach ($item1 as $val)
                                @php
                                    $qty = $val->Qty;
                                    $unitPrice = $val->UnitPrice;
                                    $subTotal = $qty * $unitPrice;
                                    $total += $subTotal;
                                    $total_all += $total;
                                    
                                    if (Request::route()->getName() === 'machineForm6Approve') {
                                        $editHistory = DB::table('proposal_machine_edit_histories')
                                            ->join('hs_codes', 'hs_codes.id', 'proposal_machine_edit_histories.hsCode_id')
                                            ->join('countries', 'countries.id', 'proposal_machine_edit_histories.country_id')
                                            ->select('proposal_machine_edit_histories.*', 'countries.CountryName', 'hs_codes.name')
                                            ->where('proposal_machine_edit_histories.machine_id', $val->id)
                                            ->orderBy('updated_at', 'desc')
                                            ->get();
                                    } else {
                                        $editHistory = DB::table('proposal_raw_edit_histories')
                                            ->join('hs_codes', 'hs_codes.id', 'proposal_raw_edit_histories.hsCode_id')
                                            ->join('countries', 'countries.id', 'proposal_raw_edit_histories.country_id')
                                            ->select('proposal_raw_edit_histories.*', 'countries.CountryName', 'hs_codes.name')
                                            ->where('proposal_raw_edit_histories.raw_id', $val->id)
                                            ->orderBy('updated_at', 'desc')
                                            ->get();
                                    }
                                    
                                @endphp

                                <tr style="background-color: {{ count($editHistory) != 0 ? '#f0fdfd' : 'none' }};">
                                    <td>{{ $i++ }}</td>
                                    <td>
                                        @if (count($editHistory) != 0)
                                            <a href="" title="View Proposal Data" data-bs-toggle="modal"
                                                data-bs-target="#proposalModal"
                                                data-des="{{ $editHistory[0]->Description }}"
                                                data-hscode="{{ $editHistory[0]->name }}"
                                                data-unit="{{ $editHistory[0]->Unit }}"
                                                data-price="{{ $editHistory[0]->UnitPrice }}"
                                                data-qty="{{ $editHistory[0]->Qty }}"
                                                data-country="{{ $editHistory[0]->CountryName }}"><u>{{ $val->Description }}</u></a>
                                        @else
                                            {{ $val->Description }}
                                        @endif
                                    </td>
                                    <td>{{ $val->hs_code->name }}</td>
                                    <td>{{ $val->Unit }}</td>
                                    <td>{{ $val->UnitPrice }} $</td>
                                    <td>{{ $val->Qty }}</td>
                                    <td>{{ $subTotal }} $</td>
                                    <td>{{ $val->country->CountryName }}</td>
                                    <td><input type="checkbox" name="checkbox{{ $val->id }}" checked></td>
                                </tr>
                            @endforeach

                        </tbody>
                        <tfoot>
                            <tr class="tr">
                                <td colspan="6" class="text-center">Total Value</td>
                                <td colspan="3">{{ $total }} $</td>
                            </tr>
                        </tfoot>
                    </table>
                    <br><br>
                    <table class="table table-bordered  hover cell-border" id="myTable1">
                        <thead style="vertical-align:middle; text-align:center;">
                            <tr class="tr">
                                <th colspan="10"><b>{{ $thead2 }}</b></th>
                            </tr>
                            <tr>
                                <th>No</th>
                                <th>Description</th>
                                <th>HS Code</th>
                                <th>Unit</th>
                                <th>Unit Price</th>
                                <th>Quantity</th>
                                <th>Total Price</th>
                                <th>Imported Country</th>
                                <th></th>
                            </tr>
                        </thead>

                        <tbody>
                            @php
                                $i = 1;
                                $total = 0;
                            @endphp
                            @foreach ($item2 as $val)
                                @php
                                    $qty = $val->Qty;
                                    $unitPrice = $val->UnitPrice;
                                    $subTotal = $qty * $unitPrice;
                                    $total += $subTotal;
                                    $total_all += $total;
                                    
                                    if (Request::route()->getName() === 'machineForm6Approve') {
                                        $editHistory = DB::table('proposal_machine_edit_histories')
                                            ->join('hs_codes', 'hs_codes.id', 'proposal_machine_edit_histories.hsCode_id')
                                            ->join('countries', 'countries.id', 'proposal_machine_edit_histories.country_id')
                                            ->select('proposal_machine_edit_histories.*', 'countries.CountryName', 'hs_codes.name')
                                            ->where('proposal_machine_edit_histories.machine_id', $val->id)
                                            ->orderBy('updated_at', 'desc')
                                            ->get();
                                    } else {
                                        $editHistory = DB::table('proposal_raw_edit_histories')
                                            ->join('hs_codes', 'hs_codes.id', 'proposal_raw_edit_histories.hsCode_id')
                                            ->join('countries', 'countries.id', 'proposal_raw_edit_histories.country_id')
                                            ->select('proposal_raw_edit_histories.*', 'countries.CountryName', 'hs_codes.name')
                                            ->where('proposal_raw_edit_histories.raw_id', $val->id)
                                            ->orderBy('updated_at', 'desc')
                                            ->get();
                                    }
                                    
                                @endphp

                                <tr style="background-color: {{ count($editHistory) != 0 ? '#f0fdfd' : 'none' }};">
                                    <td>{{ $i++ }}</td>
                                    <td>
                                        @if (count($editHistory) != 0)
                                            <a href="" title="View Proposal Data" data-bs-toggle="modal"
                                                data-bs-target="#proposalModal"
                                                data-des="{{ $editHistory[0]->Description }}"
                                                data-hscode="{{ $editHistory[0]->name }}"
                                                data-unit="{{ $editHistory[0]->Unit }}"
                                                data-price="{{ $editHistory[0]->UnitPrice }}"
                                                data-qty="{{ $editHistory[0]->Qty }}"
                                                data-country="{{ $editHistory[0]->CountryName }}"><u>{{ $val->Description }}</u></a>
                                        @else
                                            {{ $val->Description }}
                                        @endif
                                    </td>
                                    <td>{{ $val->hs_code->name }}</td>
                                    <td>{{ $val->Unit }}</td>
                                    <td>{{ $val->UnitPrice }} $</td>
                                    <td>{{ $val->Qty }}</td>
                                    <td>{{ $subTotal }} $</td>
                                    <td>{{ $val->country->CountryName }}</td>
                                    <td><input type="checkbox" name="checkbox{{ $val->id }}" checked></td>
                                </tr>
                            @endforeach

                        </tbody>
                        <tfoot>
                            <tr class="tr">
                                <td colspan="6" class="text-center">Total Value</td>
                                <td colspan="3">{{ $total }} $</td>
                            </tr>
                        </tfoot>
                    </table>
                    <br><br>
                    <table class="table table-bordered  hover cell-border" id="myTable2">
                        <thead style="vertical-align:middle; text-align:center;">
                            <tr class="tr">
                                <th colspan="10"><b>{{ $thead3 }}</b></th>
                            </tr>
                            <tr>
                                <th>No</th>
                                <th>Description</th>
                                <th>HS Code</th>
                                <th>Unit</th>
                                <th>Unit Price</th>
                                <th>Quantity</th>
                                <th>Total Price</th>
                                <th>Imported Country</th>
                                <th></th>
                            </tr>
                        </thead>

                        <tbody>
                            @php
                                $i = 1;
                                $total = 0;
                            @endphp
                            @foreach ($item3 as $val)
                                @php
                                    $qty = $val->Qty;
                                    $unitPrice = $val->UnitPrice;
                                    $subTotal = $qty * $unitPrice;
                                    $total += $subTotal;
                                    $total_all += $total;
                                    
                                    if (Request::route()->getName() === 'machineForm6Approve') {
                                        $editHistory = DB::table('proposal_machine_edit_histories')
                                            ->join('hs_codes', 'hs_codes.id', 'proposal_machine_edit_histories.hsCode_id')
                                            ->join('countries', 'countries.id', 'proposal_machine_edit_histories.country_id')
                                            ->select('proposal_machine_edit_histories.*', 'countries.CountryName', 'hs_codes.name')
                                            ->where('proposal_machine_edit_histories.machine_id', $val->id)
                                            ->orderBy('updated_at', 'desc')
                                            ->get();
                                    } else {
                                        $editHistory = DB::table('proposal_raw_edit_histories')
                                            ->join('hs_codes', 'hs_codes.id', 'proposal_raw_edit_histories.hsCode_id')
                                            ->join('countries', 'countries.id', 'proposal_raw_edit_histories.country_id')
                                            ->select('proposal_raw_edit_histories.*', 'countries.CountryName', 'hs_codes.name')
                                            ->where('proposal_raw_edit_histories.raw_id', $val->id)
                                            ->orderBy('updated_at', 'desc')
                                            ->get();
                                    }
                                    
                                @endphp

                                <tr style="background-color: {{ count($editHistory) != 0 ? '#f0fdfd' : 'none' }};">
                                    <td>{{ $i++ }}</td>
                                    <td>
                                        @if (count($editHistory) != 0)
                                            <a href="" title="View Proposal Data" data-bs-toggle="modal"
                                                data-bs-target="#proposalModal"
                                                data-des="{{ $editHistory[0]->Description }}"
                                                data-hscode="{{ $editHistory[0]->name }}"
                                                data-unit="{{ $editHistory[0]->Unit }}"
                                                data-price="{{ $editHistory[0]->UnitPrice }}"
                                                data-qty="{{ $editHistory[0]->Qty }}"
                                                data-country="{{ $editHistory[0]->CountryName }}"><u>{{ $val->Description }}</u></a>
                                        @else
                                            {{ $val->Description }}
                                        @endif
                                    </td>
                                    <td>{{ $val->hs_code->name }}</td>
                                    <td>{{ $val->Unit }}</td>
                                    <td>{{ $val->UnitPrice }} $</td>
                                    <td>{{ $val->Qty }}</td>
                                    <td>{{ $subTotal }} $</td>
                                    <td>{{ $val->country->CountryName }}</td>
                                    <td><input type="checkbox" name="checkbox{{ $val->id }}" checked></td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr class="tr">
                                <td colspan="6" class="text-center">Total Value</td>
                                <td colspan="3">{{ $total }} $</td>
                            </tr>
                        </tfoot>
                    </table>
                    <span class="badge bg-primary p-1 mt-3" style="font-size: 16px; float: right;">Total Value -
                        {{ $total_all }} $</span> <br>

                    <button type="submit" class="btn btn-success my-4"
                        style="font-weight: lighter; font-size: 16px; width: 120px;" name="assign"
                        value="assign">Approve</button>
                    <a href="{{ url()->previous() }}" class="ms-3 btn btn-outline-danger">Back</a>
                </form>
            </div>

        </div>
    </div>

    <!-- Proposal Modal -->
    <div class="modal fade" id="proposalModal" tabindex="-1" aria-labelledby="proposalModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="proposalModalLabel">Proposal Data</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body m-2">
                    <div class="row">
                        <div class="col">Description</div>
                        <div class="col" id="des"></div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col">HS Code</div>
                        <div class="col" id="code"></div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col">Unit</div>
                        <div class="col" id="unit"></div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col">Unit Price</div>
                        <div class="col" id="unitPrice"></div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col">Quantity</div>
                        <div class="col" id="qty"></div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col">Country</div>
                        <div class="col" id="country"></div>
                    </div>
                    <hr>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <script type="text/javascript">
        $('#proposalModal').on('show.bs.modal', function(event) {
            var button = $(event.relatedTarget);

            var des = button.data('des');
            var code = button.data('hscode');
            var unit = button.data('unit');
            var unitPrice = button.data('price');
            var qty = button.data('qty');
            var country = button.data('country');
            var modal = $(this);

            modal.find('.modal-body #des').text(des);
            modal.find('.modal-body #code').text(code);
            modal.find('.modal-body #unit').text(unit);
            modal.find('.modal-body #unitPrice').text(unitPrice);
            modal.find('.modal-body #qty').text(qty);
            modal.find('.modal-body #country').text(country);
        });
    </script>
    <script type="text/javascript">
        $(document).ready(function() {
            $('#myTable').DataTable();
            $('#myTable1').DataTable();
            $('#myTable2').DataTable();
        });
    </script>


    <!-- ------------------------------------------------------------------------------------------------------------------------------ -->
@endsection

@section('scriptsAdmin')
    <script src="{{ asset('js/customJSFiles/admins/admins.js') }}"></script>
    <script src="https://unpkg.com/myanmar-num-to-word@latest"></script>

    <script>
        // Dynamic Attachment Form
        var i = 0;
        const dynamicAttachArea = document.getElementById("dynamic-attach-area");
        const dynamicAttachAddMoreBtn = document.getElementById("dynamic-attach-add-more-btn");

        function addDynamicAttach() {
            dynamicAttachArea.insertAdjacentHTML("beforeend",
                `
    <div class="d-flex mt-3" id='dynamic-attach-input-${i}'>
        <input type="file" class="form-control" accept="application/pdf" name="addatt[]" />
        <input type="text" class="form-control ms-3" placeholder="description" name="addDesc[]">
        <button type='button' onclick="deleteDyanmicAttach('dynamic-attach-input-${i}')" class="ms-2 btn btn-sm btn-danger" style="">Delete</button>
    </div>
    `);

            i++;
            dynamicAttachAddMoreBtn.scrollIntoView();
        }

        function deleteDyanmicAttach(id) {
            dynamicAttachArea.removeChild(document.getElementById(id));
        }
    </script>
@endsection
