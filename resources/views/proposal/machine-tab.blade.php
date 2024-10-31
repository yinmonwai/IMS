@extends('proposal')
@section('form')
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
            <h5 class="text-center"><span class="en">{{ $type->name }}</span><span
                    class="mm">{{ $type->name_mm }}</span></h5>
            @include('proposal.machine-table', [
                'id' => 'exempt-machine-' . $type->id,
                'class' => 'exempted',
            ])
        </section>
    @endforeach
    <div class="my-3 d-flex gap-2 flex-wrap" style="font-size: 1.45rem;">
        <span class="text-white badge bg-info p-2">
            <span class="en">Exempted Machines Total</span><span class="mm">စုစုပေါင်းတန်ဖိုး(အခွန်ကင်းလွတ်)</span>
            - <span id="exemptMachineTotal"></span> $
        </span>
        <span class="imported-machine-total text-white badge bg-info p-2">
            <span class="en">Imported Exempted Machines Total</span><span class="mm">တင်သွင်းပြီးစုစုပေါင်းတန်ဖိုး(အခွန်ကင်းလွတ်)</span>
            - <span id="importedExemptMachineTotal"></span> $
        </span>
    </div>
    <p class="imported-machine-alert alert alert-danger d-none">
        <span class="en"><strong>Imported Exempted Machines Total</strong> must not exceed <strong>Exempted Machines Total</strong></span>
        <span class="mm"><strong>တင်သွင်းပြီးစုစုပေါင်းတန်ဖိုး(အခွန်ကင်းလွတ်)</strong>သည် <strong>စုစုပေါင်းတန်ဖိုး(အခွန်ကင်းလွတ်)</strong> ထက်ကျော်လွန်၍မရပါ</span>
    </p>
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
    @foreach ($machine_types as $type)
        <section class="mt-3">
            <h5 class="text-center">
                <span class="en">{{ $type->name }}</span>
                <span class="mm">{{ $type->name_mm }}</span>
            </h5>
        @include('proposal.machine-table', ['id' => 'tax'.$type->id, 'class' => 'tax', 'bid' => 'taxMachine'])
    @endforeach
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
    <div class="container mt-3" hidden id="machine_alert_div">
        <div class="alert alert-warning alert-dismissible fade show" role="alert">
        <strong id="del_machine_msg"></strong>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">
        </button>
        </div>
    </div>
    @php
        $machinery_list_att = App\Models\ProfileAttatchment::where('profile_id', auth()->user()->profile->id)->where('profile_attach_description_id', 9)->first();
        $balance_machinery_list_att = App\Models\ProfileAttatchment::where('profile_id', auth()->user()->profile->id)->where('profile_attach_description_id', 12)->first();
        $construction_list_att = App\Models\ProfileAttatchment::where('profile_id', auth()->user()->profile->id)->where('profile_attach_description_id', 17)->first();
        $balance_construction_list_att = App\Models\ProfileAttatchment::where('profile_id', auth()->user()->profile->id)->where('profile_attach_description_id', 20)->first();
    @endphp
    <x-yes-no-file class="mt-3" name="updated_machinery_list">
        <span class="en">Have you ever amended Machinery List?</span>
        <span class="mm">စက်ပစ္စည်းစာရင်းအား ပြင်ဆင်ခဲ့ခြင်းရှိပါသလား</span>
    </x-yes-no-file>

    <div class="row mt-2" id="machinery_list_attach">
        <x-file class="col" :item="$files->pull('machinery_list_attach')" />
    </div>
    @if ($machinery_list_att && !$profile->freezed)
        <button class="btn btn-danger mt-2" id="machinery_list_attach_del" type="button" onclick="delete_machine_att({{auth()->user()->profile->id}}, 'machinery_list_attach', 'machinery_list_attach_del')">Delete</button>
    @endif
    <div class="row mt-2" id="balance_machinery_list_attach">
        <x-file class="col" :item="$files->pull('balance_machinery_list_attach')" />
    </div>
    @if ($balance_machinery_list_att && !$profile->freezed)
        <button class="btn btn-danger mt-2" id="balance_machinery_list_attach_del" type="button" onclick="delete_machine_att({{auth()->user()->profile->id}}, 'balance_machinery_list_attach', 'balance_machinery_list_attach_del')">Delete</button>
    @endif
    <br>

    <x-yes-no-file class="mt-3" name="updated_construction_list">
        <span class="en">Have you ever amended Construction Material List?</span>
        <span class="mm">ဆောက်လုပ်ရေးပစ္စည်းစာရင်းအား ပြင်ဆင်ခဲ့ခြင်းရှိပါသလား</span>
    </x-yes-no-file>

    <div class="row mt-2" id="construction_list_attach">
        <x-file class="col" :item="$files->pull('construction_list_attach')" />
    </div>
    @if ($construction_list_att && !$profile->freezed)
        <button class="btn btn-danger mt-2" id="construction_list_attach_del" type="button" onclick="delete_machine_att({{auth()->user()->profile->id}}, 'construction_list_attach', 'construction_list_attach_del')">Delete</button>
    @endif
    <div class="row mt-2" id="balance_construction_list_attach">
        <x-file class="col" :item="$files->pull('balance_construction_list_attach')" />
    </div>
    @if ($balance_construction_list_att && !$profile->freezed)
        <button class="btn btn-danger mt-2" id="balance_construction_list_attach_del" type="button" onclick="delete_machine_att({{auth()->user()->profile->id}}, 'balance_construction_list_attach', 'balance_construction_list_attach_del')">Delete</button>
    @endif
</div>
<script>
    function delete_machine_att(id, attach, ele){
        $.ajax({
            method: 'DELETE',
            url: 'machine_attach_del/',
            data: {profile_id : id, tag_name: attach},
            success: function (res){
                $('#machine_alert_div').removeAttr('hidden');
                $('#del_machine_msg').html(res.message);
                $(`#${ele}`).attr('hidden', true);
                $(`#${attach}`).find('a').attr('hidden', true);
            },
            error: function(error){
                console.log(error);
            }
        });
    }
</script>
@endsection
@push('modal')
    @include('proposal.machine-modal')
@endpush
@push('scripts')
    <script src="{{ url('js/customJSFiles/proposal/item/proposalMachine.js') }}"></script>
@endpush
