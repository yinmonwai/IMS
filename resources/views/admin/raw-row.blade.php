<tr>
    <td>{{ $loop->index + 1 }}</td>
    {{-- <td>{{$val->Description}}</td> --}}
    <td>{{ $val->Description }} <br> {{ $val->hs_code?->code }}</td>
    <td>
        {{ $val->apply_times ? ($val->apply_times == 0 ? 'As Per Proposal' : ucfirst(num_to_word($val->apply_times))) . ' Amend' : '-' }}
    </td>
    <td>{{ $val->Unit }}</td>
    <td>{{ $val->apply_times > 0 ? '-' : $val->Qty }}</td>
    @foreach (range(1, 10) as $time)
        <td>{{ $val->apply_times == $time ? $val->Qty : optional($val->qty_amends_keyed)[$time]?->qty }}</td>
    @endforeach
    <td>{{ $val->UnitPrice }} $</td>
    <td>{{ $val->TotalPrice }} $</td>
    <td><x-countries :val="$machine"/></td>
    <td>{{ $val->IsTaxExempted == 1 ? 'အခွန်ကင်းလွတ်' : 'အခွန်ပေးဆောင်' }}</td>
    <td>{{ $val->ImportQty }}</td>
    <td>{{ $val->ImportAmount }} $</td>
</tr>
