@php
    $investor_type = "Government";
    $investor_label = "အစိုးရဌာနအမည်";
    $registration_label = "ဝန်ကြီးဌာနအမည်";
    $address_label = "လိပ်စာ";

    $investor_name=$investor->investor_gov_department_name;
    $registration_no = $investor->investor_gov_ministry_name;
    $phone = $investor->investor_gov_phone;
    $fax = $investor->investor_gov_fax;
    $email = $investor->investor_gov_email;
    $address = $investor->investor_gov_address;

@endphp
<tr>
    <td width="300">ရင်းနှီးမြှုပ်နှံသူအမျိုးအစား</td>
    <td> {{ $investor_type }}</td>
</tr>
<tr>
    <td>{{ $investor_label }}</td>
    <td>{{ $investor_name }}</td>
</tr>
<tr>
    <tr>
        <td>{{ $registration_label }}</td>
        <td>{{ $registration_no }}</td>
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
</tr>
