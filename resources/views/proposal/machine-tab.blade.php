<div id="machine" class="tabcontent">
    <h3 class="text-center">
        <span class="en">Detail Value of Machinery & Equipment</span>
        <span class="mm">စက်ပစ္စည်းနှင့် စက်ကိရိယာများ၏ အသေးစိတ်စာရင်း</span>
    </h3>
    <p class="text-danger my-2 text-center">
        <span class="en">** Enter the machine list which are from the current proposal</span>
        <span class="mm">** ယခုလက်ရှိ အဆိုပြုချက်ပါ စက်ပစ္စည်းစာရင်းအား ထည့်သွင်းရပါမည်။</span>
    </p>
    <!-- <div class="valueValidate mt-2 mb-2">
    <input class="form-control w-25">
</div> -->
    <h4 class="text-secondary">
        <span class="en">Foreign Purchase</span>
        <span class="mm">ပြည်ပဝယ်ယူမှု</span>
    </h4>
    <h5 class="text-secondary">
        <span class="en">List of machines and equipment to be imported under tax exemption and
            relief</span>
        <span class="mm">အခွန်ကင်းလွတ်ခွင့် သက်သာခွင့်ဖြင့် တင်သွင်းလိုသည့် စက်ပစ္စည်းနှင့်
            စက်ကိရိယာများစာရင်း</span>
    </h5>
    <button id="table1" type="button"
        class="btn btn-sm btn-success {{ $profile->status == 2 ? 'd-none' : '' }} my-3" data-bs-toggle="modal"
        data-bs-target="#MachineModal">
        <i class="fa fa-plus-circle"></i>
        <span class="mm">အသစ်ထည့်ပါ</span><span class="en">Add</span>
    </button>
    @foreach ($machine_types as $type)
        <section class="mt-3">
            <h5 class="text-center"><span class="en">{{ $type->name }}</span><span class="mm">{{ $type->name_mm }}</span></h5>
            @include('proposal.machine-table', [
                'id' => 'exempt-machine-' . $type->id,
                'class' => 'exempted',
            ])
        </section>
    @endforeach
    <span class="badge bg-info my-3 p-2 text-white" style="font-size: 16px;">
        <span class="en">Exempted Machines Total</span><span class="mm">စုစုပေါင်းတန်ဖိုး(အခွန်ကင်းလွတ်)</span>
        - <span id="exemptMachineTotal"></span> $
    </span>
    <hr />
    <h4 class="text-secondary"><span class="en">Foreign Purchase</span><span class="mm">ပြည်ပဝယ်ယူမှု</span>
    </h4>
    <h5 class="text-secondary"><span class="en">List of machines and equipment to be imported
            with tax </span><span class="mm">အခွန်ပေးဆောင်၍ တင်သွင်းလိုသည့် စက်ပစ္စည်းနှင့်
            စက်ကိရိယာများစာရင်း </span></h5>
    <button id="table2" type="button"
        class="btn btn-sm btn-success {{ $profile->status == 2 ? 'd-none' : '' }} my-3" data-bs-toggle="modal"
        data-bs-target="#MachineModal">
        <i class="fa fa-plus-circle"></i>
        <span class="mm">အသစ်ထည့်ပါ</span><span class="en">Add</span>
    </button>
    @include('proposal.machine-table', ['id' => 'myTable2', 'bid' => 'taxMachine'])
    <hr />
    <h4 class="text-secondary"><span class="en">Local Purchase</span><span class="mm">ပြည်တွင်းဝယ်ယူမှု</span>
    </h4>
    <button id="table3" type="button"
        class="btn btn-sm btn-success {{ $profile->status == 2 ? 'd-none' : '' }} my-3" data-bs-toggle="modal"
        data-bs-target="#MachineModal">
        <i class="fa fa-plus-circle"></i>
        <span class="mm">အသစ်ထည့်ပါ</span><span class="en">Add</span>
    </button>
    @include('proposal.machine-table', ['id' => 'myTable3', 'bid' => 'localMachine'])

    {{-- <br>
<span class="badge bg-info my-3 p-2 text-white" style="font-size: 16px;">
    <span class="en">Total Value</span><span class="mm">စုစုပေါင်းတန်ဖိုး</span> - <span
        id="machineTotal"></span> $
</span> --}}
</div>
