@php
    $investor_type = "Company";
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
        <span class="en">{{ $label ?? $label_mm }}</span>
        <span class="mm">{{ $label_mm ?? $label }}</span>
    </td>
    <td>
        {{ $name }}
    </td>
</tr>
<tr>
    <tr>
        <td>
            <span class="mm"> {{ $registration_label_mm }}</span>
            <span class="en">{{ $registration_label }}</span>
        </td>
        <td>{{ $registration_no }}</td>
    </tr>
    <tr>
        <td>
            <span class="mm">{{ $registration_date_label_mm }}</span>
            <span class="en">{{ $registration_date_label }}</span>
        </td>
        <td>{{ $registration_date }}</td>
    </tr>
    <tr>
        <td>
            <span class="mm">{{ $phone_label_mm }}</span>
            <span class="en">{{ $phone_label }}</span>
        </td>
        <td>{{ $phone }}</td>
    </tr>
    <tr>
        <td>
            <span class="mm">{{ $fax_label_mm }}</span>
            <span class="en">{{ $fax_label }}</span>
        </td>
        <td>{{ $fax }}</td>
    </tr>
    <tr>
        <td>
            <span class="mm">{{ $email_label_mm }}</span>
            <span class="en">{{ $email_label }}</span>
        </td>
        <td>{{ $email }}</td>
    </tr>
    <tr>
        <td>
            <span class="mm">{{ $address_label_mm  }}</span>
            <span class="en">{{ $address_label  }}</span>
        </td>
        <td>{{ $address }}</td>
    </tr>
    <tr>
        <td>
            <span class="mm">{{ $nationality_label_mm }}</span>
            <span class="en">{{ $nationality_label }}</span>
        </td>
        <td>{{ $nationality }}</td>
    </tr>
</tr>
