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
        .tr {
            background: #f4f6f9;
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

            <div class="mt-4">
                <form action="{{ route('sendback', $id) }}" method="POST">
                    @csrf
                    <div class="m-2 mb-5">
                        <label class="mb-2 text-danger">ပြန်လည်ပြင်ဆင်လိုသည့်ဖိုင်အား ရွေးချယ်ပါ။</label>
                        @foreach ($item_attaches as $attach)
                            <div class="row border-bottom p-2">
                                <div class="col">
                                    <p>
                                        <input type="checkbox" name="attach{{ $attach->id }}" class="mr-4"
                                            id="des{{ $attach->id }}">
                                        <label for="des{{ $attach->id }}">{{ $attach->attach_description->name }}</label>
                                    </p>
                                </div>
                                <div class="col">
                                    <a href="{{ URL::to($attach->path) }}" class="btn btn-outline-green">View</a>
                                </div>
                            </div>
                        @endforeach
                        @foreach ($invoices as $val)
                            <div class="row border-bottom p-2">
                                <div class="col">
                                    <p>
                                        <input type="checkbox" name="invoice{{ $val->id }}" class="mr-2"
                                            id="invoice{{ $val->id }}">
                                        <label for="invoice{{ $val->id }}">{{ $val->InvoiceNo }}/
                                            {{ $val->InvoiceDate }}</label>
                                    </p>
                                </div>
                                <div class="col">
                                    <a href="{{ URL::to($val->InvoiceAttach) }}" class="btn btn-outline-green">View</a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <div class="m-2 my-4 ">
                        <label class=" text-danger">ခွင့်ပြုမိန့်အမှတ်နှင့် ရက်စွဲအား ပြန်လည်ပြင်ဆင်လိုပါက
                            ရွေးချယ်ပါ။</label>
                        <div class="row border-bottom p-3">
                            @if ($item_data->PermitNo != null)
                                <div class="col-md-12">
                                    <input type="checkbox" name="permit" class="mr-4">
                                    <span class="text-primary">MIC Approve Letter No -
                                        မြန်မာနိုင်ငံရင်းနှီးမြှုပ်နှံမှုကော်မရှင်၏ {{ $item_data->PermitNo }}
                                        ({{ Carbon\Carbon::parse($item_data->PermitDate)->format('d-m-Y') }})</span>
                                </div>
                            @endif
                        </div>
                    </div>
                    <div class="form-group m-2 mt-3">
                        <label class="mb-1 text-danger">ပြင်ဆင်လိုသည့် မှတ်ချက်ရေးပါ။</label>
                        <textarea class="form-control" name="Comment" style="height: 200px;" placeholder="မှတ်ချက်ရေးပါ ...." required></textarea>
                    </div>

                    <button type="submit" class="btn btn-success my-4"
                        style="font-weight: lighter; font-size: 16px; width: 120px;" name="assign" value="assign">Send
                        Back</button>
                    <a href="{{ url()->previous() }}" class="ms-3 btn btn-outline-danger">Back</a>
                </form>
            </div>

        </div>
    </div>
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
