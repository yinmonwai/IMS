<tr>
    <td>{{ $loop->index + 1 }}</td>
    <td>{{$val->Description}} <br> {{$val->hs_code?->code}}</td>
    <td>{{ $val->Unit }}</td>
    <td>
        <x-countries :val="$val" />
    </td>
    <td>{{ $val->IsTaxExempted == 1 ? 'အခွန်ကင်းလွတ်' : 'အခွန်ပေးဆောင်' }}</td>

    <td>{{ $val->proposal_qty ?? '-' }}</td>
    <td>{{ unit($val->proposal_price) }}</td>
    <td>{{ unit($val->proposal_total) }}</td>

    <td>{{ $val->is_amended ? $val->amend_qty : '-' }}</td>
    <td>{{ $val->is_amended ? $val->amend_price : '-' }}</td>
    <td>{{ $val->is_amended ? $val->amend_total : '-' }}</td>

    <td>{{ $val->ImportQty ?? '-' }}</td>
    <td>{{ unit($val->ImportAmount) }}</td>

    <td>{{ $val->balance_qty }}</td>
    <td>{{ unit($val->balance_total) }}</td>
</tr>
