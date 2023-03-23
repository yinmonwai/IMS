{{-- origin table --}}
<table class="table table-bordered text-center mt-2">
    <thead>
        <tr>
            <th><span class="mm">အမည်</span> <span class="en"> Name</span></th>
            <th><span class="mm">ရင်းနှီးမြှုပ်နှံသူအမျိုးအစား</span> <span
                    class="en">Shareholder Type</span></th>
            <th><span class="mm">ဖွဲ့စည်းတည်ထောင်သည့်နိုင်ငံ/နိုင်ငံသား</span> <span
                    class="en">Incorporated Country</span></th>
            <th><span class="mm">ရင်နှီးမြှုပ်နှံသည့်အချိုး</span> <span class="en">Investment
                    Ratio</span></th>
        </tr>
    </thead>
    <tbody>
        @foreach ($shareHolder as $result)
            <tr>
                @if ($result->name != null)
                    <td>{{ $result->name }}</td>
                @elseif($result->CompanyName != null)
                    <td>{{ $result->CompanyName }}</td>
                @elseif($result->GovernmentName != null)
                    <td>{{ $result->GovernmentName }}</td>
                @endif
                <td>{{ $result->type }}</td>
                <td>{{ $result->nationality?->NationalityName }}{{$result->country?->CountryName}}</td>
                <td>{{ $result->ratio }}</td>
            </tr>
        @endforeach

    </tbody>
</table>

{{-- amend table --}}
<table class="table table-bordered text-center">
    <thead>
        <tr>
            <th><span class="mm">အမည်</span> <span class="en"> Name</span></th>
            <th><span class="mm">ရင်းနှီးမြှုပ်နှံသူအမျိုးအစား</span> <span
                    class="en">Shareholder Type</span></th>
            <th><span class="mm">ဖွဲ့စည်းတည်ထောင်သည့်နိုင်ငံ/နိုင်ငံသား </span> <span
                    class="en">Incorporated Country</span></th>
            <th><span class="mm">ရင်းနှီးမြှုပ်နှံသည့်အချိုး</span> <span
                    class="en">Investment Ratio</span></th>
            <th width="10%" class="sorting sorting_asc" tabindex="0"
                aria-controls="DirectorTbl" rowspan="1" colspan="1"
                aria-sort="ascending" style="width: 48px;">
                <span class="mm">လုပ်ဆောင်ချက်</span> <span class="en">Action</span>
            </th>
        </tr>
    </thead>
    <tbody id="investComTable">
    </tbody>
</table>
