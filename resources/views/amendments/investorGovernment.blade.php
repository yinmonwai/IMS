@php
    $investor_type = "Government";
    $address_label_mm = "လိပ်စာ";
    $address_label = "Address";

@endphp
<tr>
    <td width="300">
        <span class="en">{{ $type }}</span>
        <span class="mm">{{ $type_mm }}</span>
    </td>
    <td> {{ $investor_type }}</td>
</tr>
<tr>
    <td>
        <span class="en">{{ $label1 }}</span>
        <span class="mm">{{ $label1_mm }}</span>
    </td>
    <td>{{ $name }}</td>
</tr>
<tr>
    <tr>
        <td>
            <span class="en">{{ $label2 }}</span>
            <span class="mm">{{ $label2_mm }}</span>
        </td>
        <td>{{ $registration_no }}</td>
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
</tr>
