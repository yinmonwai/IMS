@php
    $investor_type = "Individual";
    $investor_label= "ရင်းနှီးမြှုပ်နှံသူအမည်";
    $address_label = "ပြည်တွင်းလိပ်စာ";
    $registration_label;
    $registration_no;
    $nationality_label;

    $investor_name = $investor->InvestorName;
    $phone = $investor->phoneNo;
    $email = $investor->emailAddress;
    $address = $investor->LocalAddress;

@endphp
{{-- မြန်မာနိုင်ငံသား --}}
@if($investor->investorType=="1")
    @php
    $registration_label = "မှတ်ပုံတင်အမှတ်";
        $registration_no = $investor->NRC;
        $fax = $investor->investor_individual_local_fax;

    @endphp
{{-- နိုင်ငံခြားသား --}}
@elseif ($investor->investorType=="0")
    @php
        $registration_label = "နိုင်ငံကူးလက်မှတ်အမှတ်";
        $nationality_label ="နိုင်ငံသား";

        $registration_no = $investor->InvestorPassport;
        $fax = $investor->investor_individual_foreign_fax;
        $foreign_address = $investor->ForeignAddress;

    @endphp
@endif
<tr>
    <td width="300">ရင်းနှီးမြှုပ်နှံသူအမျိုးအစား</td>
    <td> {{ $investor_type }}</td>
</tr>
<tr>
    <td>
        {{ $investor_label }}
    </td>
    <td>
        {{ $investor_name }}
    </td>
</tr>
<tr>
    <tr>
        <td>
            {{ $registration_label }}
        </td>
        <td>{{ $registration_no }}</td>
        {{-- <td>
            @if ($investor->InvestorNationality_id == 119)
                {{ $investor->NRC }}
            @else
                {{ $investor->InvestorPassport }}
            @endif
        </td> --}}
        {{-- <td>
            @if ($investorAmend->InvestorNationality_id == 119)
                {{ $investorAmend->NRC }}
            @else
                {{ $investorAmend->InvestorPassport }}
            @endif
        </td> --}}
    </tr>
    <tr>
        <td>{{ $phone_label }}</td>
        <td>{{ $phone }}</td>
    </tr>
    <tr>
        <td>{{ $fax_label }}</td>
        <td>{{ $fax }}</td>
    </tr>
    <tr>
        <td>{{ $email_label}}</td>
        <td>{{ $email }}</td>
    </tr>
    <tr>
        <td>{{ $address_label }}</td>
        <td>{{ $address }}</td>
    </tr>
    @if ($investor->investorType == "0")
        <tr>
            <td>{{ $foreign_address_label }}</td>
            <td>{{ $foreign_address }}</td>
        </tr>
        <tr>
            <td>{{ $nationality_label }}</td>
            @foreach ($nationality as $result)
                @if ($result->id == $investor->InvestorNationality_id)
                    @php
                        $origin_nationality = $result->NationalityName;
                    @endphp
                @endif
            @endforeach
            <td>{{ $origin_nationality }}</td>
        </tr>
    @endif
    {{-- <td></td>
                <td>
                    နိုင်ငံသား
                </td>
                <td>
                    {{ $investor?->nationality?->NationalityName }}
                </td>
                <td>
                    {{ $investorAmend->nationality?->NationalityName }}
                </td> --}}
</tr>
{{-- @if ($investorAmend->InvestorNationality_id == 119)
    <tr>
    <td></td>
        <td>
            လိပ်စာ
        </td>
        <td>
            {{ $investor->LocalAddress }}
        </td>
        <td>
            {{ $investorAmend->LocalAddress }}
        </td>
    </tr>
@else
    <tr>
        <td></td>
        <td>
            ပြည်တွင်းလိပ်စာ
        </td>
        <td>
            {{ $investor->LocalAddress }}
        </td>
        <td>
            {{ $investorAmend->LocalAddress }}
        </td>
    </tr>
    <tr>
    <td></td>

        <td>
            ပြည်ပလိပ်စာ
        </td>
        <td>
            {{ $investor->ForeignAddress }}
        </td>
        <td>
            {{ $investorAmend->ForeignAddress }}
        </td>
    </tr>
@endif --}}
