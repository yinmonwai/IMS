@php
    $investor_type = "Company";
    $investor_label = "ကုမ္ပဏီအမည်";
    $registration_label = "ကုမ္ပဏီမှတ်ပုံတင်အမှတ်";
    $registration_date_label = "ကုမ္ပဏီမှတ်ပုံတင်ထုတ်သည့်ရက်စွဲ";
    $address_label = "ကုမ္ပဏီလိပ်စာ";
    $nationality_label ="နိုင်ငံ";

    $investor_name = $investor->investor_company_name;
    $registration_no = $investor->investor_company_registration_no;
    $registration_date = $investor->investor_company_registration_date;
    $phone = $investor->investor_company_phone;
    $fax = $investor->investor_company_fax;
    $email = $investor->investor_company_email;
    $address = $investor->investor_company_address;

@endphp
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
    </tr>
    <tr>
        <td>{{ $registration_date_label }}</td>
        <td>{{ $registration_date }}</td>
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
    <tr>
        <td>{{ $nationality_label }}</td>
        @foreach ($country as $result)
            @if ($result->id == $investor->investor_company_country_id)
                @php
                    $nationality = $result->CountryName;
                @endphp
            @endif
        @endforeach
        <td>{{ $nationality }}</td>
    </tr>
</tr>
