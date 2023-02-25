<tr>
    <td>{{ $loop->index + 1 }}</td>
    {{-- <td>{{$val->Description}} <br> {{$val->sec_hs_code?->code}}</td> --}}
    <td>
        {{ $val->apply_times ? ($val->apply_times == 0 ? 'As Per Proposal' : ucfirst(num_to_word($val->apply_times))) . ' Amend' : '-' }}
    </td>
    <td>{{ $val->Description }}</td>
    <td>{{ $val->Unit }}</td>
    <td>{{ $val->apply_times > 0 ? '-' : $val->Qty }}</td>
    @foreach (range(1, 10) as $time)
        <td>{{ $val->apply_times == $time ? $val->Qty : optional($val->qty_amends_keyed)[$time]?->qty }}</td>
    @endforeach
    <td>{{ $val->UnitPrice }} $</td>
    <td>{{ $val->TotalPrice }} $</td>
    <td>
        <x-countries :val="$val" />
    </td>
    <td>{{ $val->machine_type?->name_mm }}</td>
    <td>{{ $val->ImportQty }}</td>
    <td>{{ $val->ImportAmount }} $</td>
</tr>
