@php
    $investor_type = "Individual";

    $investor_label= "Investor Name";
    $investor_label_mm= "ရင်းနှီးမြှုပ်နှံသူအမည်";

    $address_label = "Local Address";
    $address_label_mm = "ပြည်တွင်းလိပ်စာ";

    $registration_label;
    $registration_label_mm;

    $nationality_label;
    $nationality_label_mm;

    $registration_no;
    $investor_name = $investor->InvestorName;
    $phone = $investor->phoneNo;
    $email = $investor->emailAddress;
    $address = $investor->LocalAddress;

@endphp
{{-- မြန်မာနိုင်ငံသား --}}
@if($investor->investorType=="1")
    @php
    $registration_label = "Registration No";
    $registration_label_mm = "မှတ်ပုံတင်အမှတ်";
    $registration_no = $investor->NRC;
    $fax = $investor->investor_individual_local_fax;

    @endphp
{{-- နိုင်ငံခြားသား --}}
@elseif ($investor->investorType=="0")
    @php
        $registration_label = "Passport No";
        $registration_label_mm = "နိုင်ငံကူးလက်မှတ်အမှတ်";

        $nationality_label ="Nationality";
        $nationality_label_mm ="နိုင်ငံသား";

        $registration_no = $investor->InvestorPassport;
        $fax = $investor->investor_individual_foreign_fax;
        $foreign_address = $investor->ForeignAddress;

    @endphp
@endif
<tr>
    <td width="300">
        <span class="en">{{ $type }}</span>
        <span class="mm">{{ $type_mm }}</span>
    </td>
    <td> {{ $investor_type }}</td>
</tr>
<tr>
    <td>
        <span class="en">{{ $investor_label }}</span>
        <span class="mm">{{ $investor_label_mm }}</span>
    </td>
    <td>
        {{ $investor_name }}
    </td>
</tr>
<tr>
    <tr>
        <td>
            <span class="en">{{ $registration_label }}</span>
            <span class="mm">{{ $registration_label_mm }}</span>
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
        <td>
            <span class="en">{{ $phone_label }}</span>
            <span class="mm">{{ $phone_label_mm }}</span>
        </td>
        <td>{{ $phone }}</td>
    </tr>
    <tr>
        <td>
            <span class="en">{{ $fax_label }}</span>
            <span class="mm">{{ $fax_label_mm }}</span>
        </td>
        <td>{{ $fax }}</td>
    </tr>
    <tr>
        <td>
            <span class="en">{{ $email_label }}</span>
            <span class="mm">{{ $email_label_mm }}</span>
        </td>
        <td>{{ $email }}</td>
    </tr>
    <tr>
        <td>
            <span class="en">{{ $address_label }}</span>
            <span class="mm">{{ $address_label_mm }}</span>
        </td>
        <td>{{ $address }}</td>
    </tr>
    @if ($investor->investorType == "0")
        <tr>
            <td>
                <span class="en">{{ $foreign_address_label }}</span>
                <span class="mm">{{ $foreign_address_label_mm }}</span>
            </td>
            <td>{{ $foreign_address }}</td>
        </tr>
        <tr>
            <td>
                <span class="en">{{ $nationality_label }}</span>
                <span class="mm">{{ $nationality_label_mm }}</span>
            </td>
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
