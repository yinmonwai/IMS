@extends('layouts.customLayout')


@section('navbar')
    <x-navbar />
@endsection


@section('content')
    <style>
        .tabcontent {
            padding: 16px 22px;
            border: 1px solid;
            border-width: 2px;
            border-color: #eae5e5;
        }

        <blade media|%20screen%20and%20(min-width%3A%20676px)%20%7B%0D>.modal-dialog {
            max-width: 700px;
            /* New width for default modal */
        }
        }
    </style>

    <div class="container ">
        <div>
            <div class="row">
                <div class="col-6">
                    <p class="my-5 "><span class="mm">သို့</span><span class="eng">To </span> <strong> <br /><br />
                            &nbsp; &nbsp; &nbsp; &nbsp;<span class="mm "> ဥက္ကဋ္ဌ</span> <span class="eng">Chairman
                            </span> <br /> &nbsp; &nbsp; &nbsp; &nbsp;<span class="eng"> Myanmar Investment
                                Commission</span><span class="mm ">မြန်မာနိုင်ငံရင်းနှီးမြှုပ်နှံကော်မရှင်</span>
                        </strong></p>
                </div>
                <div class="col-6">
                    <p class="my-5 text-end fw-bold">BO21</p>
                </div>
            </div>
            <p class="mt-4 "><span class="eng mr-5">Subject:</span><span class="mm mr-5">အကြောင်းအရာ။</span>
                <span class="eng"><b>Apply Construction Period Extend</b></span>
                <span class="mm"><b>တည်ဆောက်ရေးကာလတိုးမြှင့်ခွင့်ပြုပါရန် တင်ပြခြင်း</b></span>
            </p>
            <p class="mt-3 fst-italic eng">We hereby request for a letter of approval by the Myanmar Investment Commission
                (MIC) to extend construction period.</p>
            <p class="mt-3 fst-italic mm">တည်ဆောက်ရေးကာလတိုးမြှင့်ခွင့်ပြုပါရန် တင်ပြအပ်ပါသည်။</p>
        </div>
        <form action="{{ route('storeConstructionPeriod') }}" enctype="multipart/form-data" method="post"
            enctype="multipart/form-data">
            @csrf
            <div class="mb-5 tabcontent">
                <h4>Construction Period Extension</h4>
                <hr>
                <h5></h5>
                <label><b> <span class="mm">ယခင်တည်ဆောက်ရေးကာလအချက်အလက်</span> <span class="eng">Previous
                            Construction Period Information</span> </b> </label>
                <div class="row mt-2">
                    <div class="col-sm-12">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>
                                        <span class="mm">အကြောင်းအရာ</span> <span class="eng">Information</span>
                                    </th>
                                    <th>
                                        <span class="mm">တည်ဆောက်ရေးကာလ </span> <span class="eng">Construction Period
                                            Date</span>
                                    </th>
                                    <th>
                                        <span class="mm">တည်ဆောက်ရေးကာလသက်တမ်း </span> <span class="eng">Construction
                                            Period</span>
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($profile->construction_period as $result)
                                    <tr>
                                        @if ($result->ApplyTimes == 0)
                                            <td>မူလ</td>
                                        @elseif($result->ApplyTimes == 1)
                                            <td>ပထမအကြိမ်</td>
                                        @elseif($result->ApplyTimes == 2)
                                            <td>ဒုတိယအကြိမ်</td>
                                        @elseif($result->ApplyTimes == 3)
                                            <td>ထပ်တိုး</td>
                                        @endif
                                        <td>{{ $result->construction_date_from }} မှ {{ $result->construction_date_to }} ထိ
                                        </td>
                                        @if ($result->ConstructionYear != null && $result->ConstructionMonth != null && $result->ConstructionDay != null)
                                            <td>{{ $result->ConstructionYear }}နှစ် {{ $result->ConstructionMonth }}လ
                                                {{ $result->ConstructionDay }}ရက်</td>
                                        @elseif($result->ConstructionYear != null && $result->ConstructionMonth != null && $result->ConstructionDay == null)
                                            <td>{{ $result->ConstructionYear }}နှစ် {{ $result->ConstructionMonth }}လ </td>
                                        @elseif($result->ConstructionYear != null && $result->ConstructionMonth == null && $result->ConstructionDay != null)
                                            <td>{{ $result->ConstructionYear }}နှစ် {{ $result->ConstructionDay }}ရက်</td>
                                        @elseif($result->ConstructionYear == null && $result->ConstructionMonth != null && $result->ConstructionDay != null)
                                            <td> {{ $result->ConstructionMonth }}လ {{ $result->ConstructionDay }}ရက်</td>
                                        @elseif($result->ConstructionYear != null && $result->ConstructionMonth == null && $result->ConstructionDay == null)
                                            <td>{{ $result->ConstructionYear }}နှစ် </td>
                                        @elseif($result->ConstructionYear == null && $result->ConstructionMonth != null && $result->ConstructionDay == null)
                                            <td>{{ $result->ConstructionMonth }}လ </td>
                                        @endif
                                    </tr>
                                @endforeach

                            </tbody>
                        </table>
                    </div>
                </div>
                <br>
                <label> <b> <span class="mm">ယခုတိုးမြှင့်ခြင်း</span> <span class="eng">Construction Period
                            Extend</span> </b> </label>
                <div class="row mt-2">
                    <div class="col-md-4">
                        <label for=""> <span class="eng">Extend Construction Period (In Year)</span><span
                                class="mm">တည်ဆောက်ရေးကာလသက်တမ်းတိုး (နှစ်)</span></label>
                        <input type="number" class="form-control mt-1" name="constructYear">
                    </div>
                    <div class="col-md-4">
                        <label for=""><span class="eng">Extend Construction Period (In Month) </span><span
                                class="mm">တည်ဆောက်ရေးကာလသက်တမ်းတိုး (လ)</span></label>
                        <input type="number" class="form-control mt-1" name="constructMonth">
                    </div>
                    <div class="col-md-4">
                        <label for=""><span class="eng">Extend Construction Period (In Day) </span><span
                                class="mm">တည်ဆောက်ရေးကာလသက်တမ်းတိုး (ရက်)</span></label>
                        <input type="number" class="form-control mt-1" name="constructDay">
                    </div>
                </div>
                <div class="row mt-2">
                    <div class="col-md-6">
                        <label for=""> <span class="eng">New Extention Date (From)</span><span
                                class="mm">သက်တမ်းတိုးရက်စွဲ (မှ)</span></label>
                        <input type="date" class="form-control mt-1" name="extendDateFrom" required>
                    </div>
                    <div class="col-md-6">
                        <label for=""> <span class="eng">New Extention Date (To)</span><span
                                class="mm">သက်တမ်းတိုးရက်စွဲ (အထိ)</span></label>
                        <input type="date" class="form-control mt-1" name="extendDateTo" required>
                    </div>
                </div>
                <div class="row mt-2">
                    <div class="col-12 ">
                        <fieldset class="form-group">
                            <label><span class="mm">တည်ဆောက်ရေးကာလသက်တမ်းတိုးရသည့်အကြောင်းအရင်း</span><span
                                    class="eng">Construction Extend Reasons </span></label>
                            <br />
                            <textarea class="form-control" name="amendReason" required></textarea>
                        </fieldset>
                    </div>
                </div>
                <hr>
                <div class="row mt-2">
                    <div class="col-md-6">
                        <label for=""><span class="eng">Cover letter (describe the specific reasons)</span><span
                                class="mm">ကုမ္ပဏီ၏ တင်ပြစာ (ခိုင်လုံသည့် အကြောင်းအရင်းဖော်ပြချက်)</span></label>
                        <input type="file" class="form-control mt-1" name="coverLetter" required>
                    </div>
                    <div class="col-md-6">
                        <label for=""><span class="eng">Progress in Construction or Renovation with percentage
                                and Photos</span><span class="mm">စက်ရုံတည်ဆောက်ဆဲ ဓါတ်ပုံအထောက်အထားများနှင့်
                                တည်ဆောက်ပြီစီးမှု ရာခိုင်နှုန်းဖော်ပြချက်</span></label>
                        <input type="file" class="form-control mt-1" name="ConstructionAttach" required>
                    </div>
                </div>

                <div class="row mt-2">
                    <div class="col-md-6">
                        <label for=""><span class="eng">Imported Machinery List and Balance </span><span
                                class="mm">တင်သွင်းခွင့်ပြုစာရင်းနှင့် တင်သွင်းရန်ကျန်စာရင်းများ </span></label>
                        <input type="file" class="form-control mt-1" name="machineAttach" required>
                        <small style="color:red;"><span class="eng">( mention with MIC approval Letter No.)</span><span
                                class="mm">( ကော်မရှင် ခွင့်ပြုစာအမှတ် )</span></small>
                    </div>
                    <div class="col-md-6">
                        <label for=""><span class="eng">Board Of Director Resolution </span><span
                                class="mm"> ဒါရိုက်တာအဖွဲအစည်းအဝေးဆုံးဖြတ်ချက်</span></label>
                        <input type="file" class="form-control mt-1" name="bod" required>
                    </div>
                </div>
                <hr>
                <div class="d-flex justify-content-end mt-4">
                    <button type="submit" class="btn btn-green me-2">Submit</button>
                    <a href="" class="btn btn-outline-danger">Cancel</a>
                </div>
            </div>
        </form>
        <br>
    </div>
@endsection
