@extends('proposal')
@section('form')
<div id="raw" class="tabcontent">
    <p class="text-danger my-2 text-center">
        <span class="en">** Enter the current raw list which are from the current proposal</span>
        <span class="mm">** ယခုလက်ရှိ အဆိုပြုချက်ပါ ကုန်ကြမ်းပစ္စည်းစာရင်းအား
            ထည့်သွင်းရပါမည်။</span>
    </p>
    <label style="font-weight: bold;"><span class="en">Detail Value of Raw Materials</span><span
            class="mm">ကုန်ကြမ်းပစ္စည်းများ၏ အသေးစိတ်စာရင်း</span></label><br>
    <label class="text-secondary"><span class="en">Foreign Purchase</span><span
            class="mm">ပြည်ပဝယ်ယူမှု</span></label><br><br>
    <button id="rawTable1" type="button"
        class="btn btn-sm btn-success {{ $profile->status == 2 ? 'd-none' : '' }} my-3" data-bs-toggle="modal"
        data-bs-target="#RawModal">
        <i class="fa fa-plus-circle"></i>
        <span class="mm">အသစ်ထည့်ပါ</span><span class="en">Add</span>
    </button>
    @include('proposal.raw-table', ['id' => 'myRawTable1'])
    <br>
    <label class="text-secondary"><span class="en">Local Purchase</span><span
            class="mm">ပြည်တွင်းဝယ်ယူမှု</span></label><br><br>
    <button id="rawTable2" type="button"
        class="btn btn-sm btn-success {{ $profile->status == 2 ? 'd-none' : '' }} my-3" data-bs-toggle="modal"
        data-bs-target="#RawModal">
        <i class="fa fa-plus-circle"></i>
        <span class="mm">အသစ်ထည့်ပါ</span><span class="en">Add</span>
    </button>
    @include('proposal.raw-table', ['id' => 'myRawTable2'])
    <br>
    <span class="badge bg-info my-3 p-2 text-white" style="font-size: 16px;">
        <span class="en">Total Value</span><span class="mm">စုစုပေါင်းတန်ဖိုး</span> - <span
            id="rawTotal"></span> $
    </span>
    <!-- Raw Modal -->
    <x-yes-no-file class="mt-3" name="updated_raw_list">
        <span class="en">Have you ever amended Raw Material List?</span>
        <span class="mm">ကုန်ကြမ်းပစ္စည်းစာရင်းအား ပြင်ဆင်ခဲ့ခြင်းရှိပါသလား</span>
    </x-yes-no-file>
    <div class="container mt-3" hidden id="raw_alert_div">
        <div class="alert alert-warning alert-dismissible fade show" role="alert">
            <strong id="del_raw_msg"></strong>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">
            </button>
        </div>
    </div>
    @php
        $raw_list_att = App\Models\ProfileAttatchment::where('profile_id', auth()->user()->profile->id)->where('profile_attach_description_id', 13)->first();
        $balance_raw_list_att = App\Models\ProfileAttatchment::where('profile_id', auth()->user()->profile->id)->where('profile_attach_description_id', 16)->first();
    @endphp
    <div class="row mt-2" id="raw_list_attach">
        <x-file class="col" :item="$files->pull('raw_list_attach')" />
    </div>
    @if ($raw_list_att && !$profile->freezed)
        <button class="btn btn-danger mt-2" id="raw_list_attach_del" type="button" onclick="delete_raw_att({{auth()->user()->profile->id}}, 'raw_list_attach', 'raw_list_attach_del')">Delete</button>
    @endif
    <div class="row mt-2" id="balance_raw_list_attach">
        <x-file class="col" :item="$files->pull('balance_raw_list_attach')" />
    </div>
    @if ($balance_raw_list_att && !$profile->freezed)
        <button class="btn btn-danger mt-2" id="balance_raw_list_attach_del" type="button" onclick="delete_raw_att({{auth()->user()->profile->id}}, 'balance_raw_list_attach', 'balance_raw_list_attach_del')">Delete</button>
    @endif
</div>
<script>
    function delete_raw_att(id, attach, ele){
        $.ajax({
            method: 'DELETE',
            url: 'raw_attach_del/',
            data: {profile_id : id, tag_name: attach},
            success: function (res){
                $('#raw_alert_div').removeAttr('hidden');
                $('#del_raw_msg').html(res.message);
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
    @include('proposal.raw-modal')
@endpush
@push('scripts')
    <script src="{{ mix('js/customJSFiles/proposal/item/ProposalRaw.js') }}"></script>
@endpush
