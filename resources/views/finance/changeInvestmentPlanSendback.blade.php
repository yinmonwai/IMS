@extends('layouts.customLayout')


@section('navbar')
    <x-navbar />
@endsection


@section('content')
    <!-- ---------------------------------------------------------------------------------------------------------------------------- -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.3/jquery.min.js" integrity="sha512-STof4xm1wgkfm7heWqFJVn58Hm3EtS31XFaagaa8VMReCXAkQnJZ+jEy8PCC/iT18dFy95WcExNHFTqLyp72eQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script type="text/javascript" src="{{ asset('wintouni/tlsDebug.js') }}"></script>
    <script type="text/javascript" src="{{ asset('wintouni/tlsMyanmarConverter.js') }}"></script>
    <script type="text/javascript" src="{{ asset('wintouni/tlsMyanmarConverterData.js') }}"></script>

    <style>
        .tabcontent {
            padding: 6px 12px;
            border: 1px solid #ccc;
        }
    </style>
    <div class="container" style="margin-top: 100px;">

        <div id="NoteSheet" class="tabcontent mb-5">

            <div class="container mt-3">
                <div class="row">
                    <div class="col-md-10">

                    </div>

                    <div class="col-md-2">
                        <p>
                            <span class="mm">ရက်စွဲ : {{formatDateMM(now())}}</span>
                            <span class="en">Date: {{formatDateEN(now())}}</span>
                        </p>
                    </div>

                    {{-- <input type="text" hidden id="date_sourceID"
                        value="{{ \Carbon\Carbon::parse(now())->format('d-m-Y') }}" />
                    <script>
                        $(document).ready(function() {
                            var dd = document.getElementById("date_sourceID").value;
                            document.getElementById("date1").innerHTML = uniConvert(dd);
                        });
                    </script> --}}
                </div>

                <div class="row mt-3">
                    <div class="col-md-2">
                        <p><span class="en">Subject :</span><span class="mm">အကြောင်းအရာ ။</span></p>
                    </div>
                    <div class="col-md-10">
                        <span style="line-height:200%;">
                            <strong><span class="mm">{{ $application_head->profile->CompanyName }} မှ
                                {{ $application_head->subject }}</span>
                            <span class="en">{{ $application_head->profile->CompanyName }}'s
                                submission for permission to amend investment contribution</span></strong>
                        </span>
                    </div>
                </div>

                <br>
                <div class="row">
                    <div class="col-md-12">
                        <label>
                            <span class="mm">ပြန်လည်ပြင်ဆင်ရမည့်အကြောင်းအရာ</span>
                            <span class="en">Inforamtion that needs to be amended</span>
                        </label>
                    </div>
                </div>
                <h5></h5>
                <div class="container formborder">
                    <form action="{{ route('financeUpdate', $application_head->id) }} " enctype="multipart/form-data"
                        method="POST">
                        @csrf
                        <div class="row mt-3 {{ $capital->checkCapital == null ? 'd-none' : '' }}">
                            <div class="col-md-12">
                                <table class="table table-bordered text-center mt-3">
                                    <thead>
                                        <tr>
                                            <th rowspan="2" style="width: 30%">
                                                <span class="mm">အမျိုးအစား</span> <span
                                                    class="en">Categories</span>
                                            </th>
                                            <th rowspan="1" colspan="3" style="width: 40%">
                                                <span class="mm">ပြင်ဆင်မည့်ထည့်ဝင်မှုပုံစံ</span> <span
                                                    class="en">Investment Plan to be Change</span>
                                            </th>
                                        </tr>
                                        <tr>
                                            <th colspan="1">
                                                <span class="mm">မြန်မာကျပ်ငွေစုစုပေါင်းပမာဏ<br>(ကျပ်သန်း) </span> <span
                                                    class="en">Total Amount in Myanmar Kyat</span>
                                            </th>
                                            <th colspan="1">
                                                <span
                                                    class="mm">မြန်မာကျပ်ငွေစုစုပေါင်းပမာဏနှင့်တူညီသော<br>(အမေရိကန်ဒေါ်လာသန်း)
                                                </span> <span class="en">Equivalent Amount in USD</span>
                                            </th>
                                            <th colspan="1">
                                                <span class="mm">စုစုပေါင်းပမာဏ
                                                    {{ $capital->currency_id == 1 ? '(ဒေါ်လာ)' : '(မြန်မာကျပ်)' }} </span>
                                                <span class="en">Total Amount
                                                    {{ $capital->currency_id == 1 ? '(In USD)' : '(In MMK)' }} </span>
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td> <span class="mm">ငွေသား </span> <span class="en">Cash and
                                                    Equivalents</span> </td>
                                            <td><input type="number" class="form-control " min="0" name="cashMMK"
                                                    value="{{ $capital->cashMMK }}"></td>
                                            <td><input type="number" class="form-control " min="0" name="cashUSD"
                                                    value="{{ $capital->cashUSD }}"></td>
                                            <td><input type="number" class="form-control " min="0" name="cashTotal"
                                                    value="{{ $capital->cashTotal }}"></td>

                                        </tr>
                                        <tr>
                                            <td> <span class="mm">စက်ပစ္စည်းများ နှင့် စက်ကိရိယာများ</span> <span
                                                    class="en"> Machinery and Equipment</span></td>
                                            <td><input type="number" class="form-control " min="0" name="machineMMK"
                                                    value="{{ $capital->machineMMK }}"></td>
                                            <td><input type="number" class="form-control " min="0" name="machineUSD"
                                                    value="{{ $capital->machineUSD }}"></td>
                                            <td><input type="number" class="form-control " min="0"
                                                    name="machineTotal" value="{{ $capital->machineTotal }}"></td>
                                        </tr>
                                        <tr>
                                            <td> <span class="mm">ကုန်ကြမ်းပစ္စည်းများ</span> <span class="en"> Raw
                                                    Materials</span></td>

                                            <td><input type="number" class="form-control " min="0" name="rawMMK"
                                                    value="{{ $capital->rawMMK }}"></td>
                                            <td><input type="number" class="form-control " min="0" name="rawUSD"
                                                    value="{{ $capital->rawUSD }}"></td>
                                            <td><input type="number" class="form-control " min="0" name="rawTotal"
                                                    value="{{ $capital->rawTotal }}"></td>
                                        </tr>
                                        <tr>
                                            <td> <span class="mm">ဆောက်လုပ်ရေးသုံးပစ္စည်းများ</span> <span
                                                    class="en">Construction Materials</span> </td>
                                            <td><input type="number" class="form-control " min="0"
                                                    name="constructionMMK" value="{{ $capital->constructionMMK }}"></td>
                                            <td><input type="number" class="form-control " min="0"
                                                    name="constructionUSD" value="{{ $capital->constructionUSD }}"></td>
                                            <td><input type="number" class="form-control " min="0"
                                                    name="constructionTotal" value="{{ $capital->constructionTotal }}">
                                            </td>
                                        </tr>
                                        <tr>
                                            <td> <span class="mm">စက်တပ်ယာဉ်များ</span> <span
                                                    class="en">Vehicles</span> </td>
                                            <td><input type="number" class="form-control " min="0"
                                                    name="vehicleMMK" value="{{ $capital->vehicleMMK }}"></td>
                                            <td><input type="number" class="form-control " min="0"
                                                    name="vehicleUSD" value="{{ $capital->vehicleUSD }}"></td>
                                            <td><input type="number" class="form-control " min="0"
                                                    name="vehicleTotal" value="{{ $capital->vehicleTotal }}"></td>
                                        </tr>
                                        <tr>
                                            <td> <span class="mm">မြေ/ အဆောက်အဦးငှားရမ်းခ သို့မဟုတ် တန်ဖိုး</span>
                                                <span class="en">Land and Building</span>
                                            </td>
                                            <td><input type="number" class="form-control " min="0"
                                                    name="buildingMMK" value="{{ $capital->buildingMMK }}"></td>
                                            <td><input type="number" class="form-control " min="0"
                                                    name="buildingUSD" value="{{ $capital->buildingUSD }}"></td>
                                            <td><input type="number" class="form-control " min="0"
                                                    name="buildingTotal" value="{{ $capital->buildingTotal }}"></td>
                                        </tr>
                                        <tr>
                                            <td> <span class="mm">ပရိဘောဂနှင့် လုပ်ငန်းသုံးပစ္စည်းများ</span> <span
                                                    class="en">Furniture and Fixtures</span> </td>
                                            <td><input type="number" class="form-control " min="0"
                                                    name="furnitureMMK" value="{{ $capital->furnitureMMK }}"></td>
                                            <td><input type="number" class="form-control " min="0"
                                                    name="furnitureUSD" value="{{ $capital->furnitureUSD }}"></td>
                                            <td><input type="number" class="form-control " min="0"
                                                    name="furnitureTotal" value="{{ $capital->furnitureTotal }}"></td>
                                        </tr>
                                        <tr>
                                            <td> <span class="mm">တီထွင်မှု ပိုင်ဆိုင်ခွင့် ၊ စက်မှုဒီဇိုင်း၊
                                                    ကုန်အမှတ်တံဆိပ်၊ မူပိုင်ခွင့်
                                                    စသည်တို့အပါအဝင်ဥပဒေများအရအသိဉာဏ်ဆိုင်ရာပစ္စည်းများကိုတန်ဖိုးဖြတ်နိုင်သောအခွင့်အရေးများ
                                                    (intellectual property rights) ၏ တန်ဖိုးပမာဏ</span> <span
                                                    class="en">Itellectual property rights under any laws</span> </td>
                                            <td><input type="number" class="form-control " min="0"
                                                    name="intellectualMMK" value="{{ $capital->intellectualMMK }}"></td>
                                            <td><input type="number" class="form-control " min="0"
                                                    name="intellectualUSD" value="{{ $capital->intellectualUSD }}"></td>
                                            <td><input type="number" class="form-control " min="0"
                                                    name="intellectualTotal" value="{{ $capital->intellectualTotal }}">
                                            </td>
                                        </tr>
                                        @foreach ($otherCapital as $result)
                                            @if ($result->description)
                                                <tr>
                                                    <td>{{ $result->description }} </td>
                                                    <td><input type="number" class="form-control " min="0"
                                                            name="otherMMK{{ $result->id }}"
                                                            value="{{ $result->otherMMK }}"></td>
                                                    <td><input type="number" class="form-control " min="0"
                                                            name="otherUSD{{ $result->id }}"
                                                            value="{{ $result->otherUSD }}"></td>
                                                    <td><input type="number" class="form-control " min="0"
                                                            name="otherTotal{{ $result->id }}"
                                                            value="{{ $result->otherTotal }}"></td>
                                                </tr>
                                            @else
                                                <tr>
                                                    <td>{{ $result->other_capital->description }} </td>
                                                    <td><input type="number" class="form-control " min="0"
                                                            name="otherMMK{{ $result->id }}"
                                                            value="{{ $result->otherMMK }}"></td>
                                                    <td><input type="number" class="form-control " min="0"
                                                            name="otherUSD{{ $result->id }}"
                                                            value="{{ $result->otherUSD }}"></td>
                                                    <td><input type="number" class="form-control " min="0"
                                                            name="otherTotal{{ $result->id }}"
                                                            value="{{ $result->otherTotal }}"></td>
                                                </tr>
                                            @endif
                                        @endforeach


                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <label class="my-2 text-danger">
                            <span class="mm">ပြန်လည်ပြင်ဆင်ရမည့်ဖိုင်များ</span>
                            <span class="en">Files that need to be amended</span>
                        </label>
                        @foreach ($attaches as $attach)
                            <div class="row mb-2 border-bottom p-2">
                                <div class="col">
                                    <label>
                                        <span class="en">{{ $attach->attach_description->name }}</span>
                                        <span class="mm">{{ $attach->attach_description->nameMM }}</span>
                                    </label>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <input type="file" class="form-control" required
                                                name="attach{{ $attach->id }}" accept=".pdf">
                                        </div>
                                        <div class="col-md-2">
                                            <a href="{{ URL::to($attach->path) }}" class="btn btn-outline-green">View Old
                                                File</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                        <!-- Name -->
                        <div class=" d-flex justify-content-end mt-5">
                            <button class="btn btn-green me-2">Submit</button>
                            <a href="{{ route('home') }}" class="btn btn-outline-danger">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- ------------------------------------------------------------------------------------------------------------------------------ -->
@endsection

@section('scripts')
@endsection
