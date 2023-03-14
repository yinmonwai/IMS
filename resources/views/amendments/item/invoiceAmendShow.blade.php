@extends('layouts.customLayout')


@section('navbar')
    <x-navbar />
@endsection


@section('content')
    <style>
        .tabcontent {
            padding: 10px;
            border: 1px solid #eae5e5;
        }

        @media screen and (min-width: 676px) {
            .modal-dialog {
                max-width: 700px;
                /* New width for default modal */
            }
        }

        .tb_price {
            width: 100%;
            margin-left: 30px;
            margin-bottom: 30px;
            text-align: center;
            border: 1px solid black;
            border-collapse: collapse;
        }

        .tb_price th,
        .tb_price td {
            border: 1px solid black;
            border-collapse: collapse;
            padding: 5px;
        }
    </style>

    <div class="container">
        <h5 class="text-center my-5"><u>ကော်မရှင်ခွင့်ပြုပြီး ကုန်ပို့လွှာ (Invoice) ပြင်ဆင်ခြင်း</u></h5>
        <div class="tabcontent">
            @if ($amend || $history)
                <table class="tb_price mt-4" style="width:95%;">
                    <tbody>
                        <tr>
                            <th width="50%"><b>မူလ</b></th>
                            <th width="50%"><b>ယခုပြင်ဆင်ချက်</b></th>
                        </tr>

                        @if ($amend->InvoiceNo != null)
                            <tr>
                                <td>{{ $history->InvoiceNo }}</td>
                                <td>{{ $amend->InvoiceNo }}</td>
                            </tr>
                        @endif
                        @if ($amend->InvoiceDate != null)
                            <tr>
                                <td>{{ $history->InvoiceDate }}</td>
                                <td>{{ $amend->InvoiceDate }}</td>
                            </tr>
                        @endif
                        @if ($amend->PortOfLoading != null)
                            <tr>
                                <td>{{ $history->PortOfLoading }}</td>
                                <td>{{ $amend->PortOfLoading }}</td>
                            </tr>
                        @endif
                        @if ($amend->CountryOfOrigin != null)
                            <tr>
                                <td>{{ $history->CountryOfOrigin }}</td>
                                <td>{{ $amend->CountryOfOrigin }}</td>
                            </tr>
                        @endif
                        @if ($amend->PortOfDestination != null)
                            <tr>
                                <td>{{ $history->PortOfDestination }}</td>
                                <td>{{ $amend->PortOfDestination }}</td>
                            </tr>
                        @endif
                        @if ($amend->ModeOfTransoport != null)
                            <tr>
                                <td>{{ $history->ModeOfTransoport }}</td>
                                <td>{{ $amend->ModeOfTransoport }}</td>
                            </tr>
                        @endif
                        @if ($amend->TermOfPayment != null)
                            <tr>
                                <td>{{ $history->TermOfPayment }}</td>
                                <td>{{ $amend->TermOfPayment }}</td>
                            </tr>
                        @endif
                        @if ($amend->Buyer != null)
                            <tr>
                                <td>{{ $history->Buyer }}</td>
                                <td>{{ $amend->Buyer }}</td>
                            </tr>
                        @endif
                        @if ($amend->Seller != null)
                            <tr>
                                <td>{{ $history->Seller }}</td>
                                <td>{{ $amend->Seller }}</td>
                            </tr>
                        @endif
                        </tr>
                    </tbody>
                </table>
                <h4 class="m-4 mt-2"><u>Attachment</u></h4>
                <div class="row m-4">
                    <div class="col-md-3">
                        မူလ ကုန်ပို့လွှာ
                    </div>
                    <div class="col-md-3">
                        <a href="{{ URL::to($history->InvoiceAttach) }}" class="btn btn-outline-green">View</a>
                    </div>
                    <div class="col-md-3">
                        ယခုပြင်ဆင်မည့်ကုန်ပို့လွှာ
                    </div>
                    <div class="col-md-3">
                        <a href="{{ URL::to($amend->InvoiceAttach) }}" class="btn btn-outline-green">View</a>
                    </div>
                </div>
            @endif
            @foreach ($attaches as $attach)
                <div class="row m-4">
                    <div class="col">
                        <p>{{ $attach->attach_description->name }}</p>
                    </div>
                    <div class="col">
                        <a href="{{ URL::to($attach->path) }}" class="btn btn-outline-green">View</a>
                    </div>
                </div>
                <hr class="text-center" style="max-width: 95%;">
            @endforeach
        </div>
        <br><br>
        <a href="{{ URL::previous() }}" class="btn btn-outline-dark">Back</a>
    </div>
    <br><br>
    <!-- ------------------------------------------------------------------------------------------------ -->

    <!-- ------------------------------------------------------------------------- -->
    <script type="text/javascript">
        $(document).ready(function() {
            $('#myTable').DataTable({
                "scrollY": '60vh',
                "scrollCollapse": true,
            });
            $('#myTable1').DataTable({
                "scrollY": '60vh',
                "scrollCollapse": true,
            });
            $('#myTable2').DataTable({
                "scrollY": '60vh',
                "scrollCollapse": true,
            });
            $('#myTable3').DataTable({
                "scrollY": '60vh',
                "scrollCollapse": true,
            });
        });
    </script>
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

@section('scripts')
    <script src="js/customJSFiles/machinery/machineryForm.js"></script>
@endsection
