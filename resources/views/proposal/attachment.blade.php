<div id="attachment" class="tabcontent">
    <div class="container">
        <h3 class="text-center">
            <span class="mm">ပူးတွဲတင်ပြရမည့်စာရွက်စာတမ်းများ</span>
            <span class="en">Attachments</span>
        </h3>
    </div>

    {{-- <div class="row mt-2 {{ $profile->status == 2 ? 'd-none' : '' }}">
        <div class="col-6 form-group ">
            <fieldset class="form-group">
                <label><span class="mm">MIC ထောက်ခံချက် <span class="text-danger"
                            style="font-size: 13px;">(*ယခင်ကပါမစ်ပြင်ဆင်ခဲ့သောစာရွက်စာတမ်းများကိုပါပူးတွဲတင်ပြရန်)</span>
                    </span><span class="en">MIC Permit Attach <strong
                            class="text-danger">(*Including Previous Permit Amend Attach)</strong>
                    </span></label>
                <input type="file" class="form-control mt-2" name="MICPermitAttach"
                    accept="application/pdf">
            </fieldset>
        </div>
        <div class="col-6 form-group ">
            <fieldset class="form-group">
                <label><span class="mm">ကုမ္ပဏီလိုဂို </span><span class="en">Company Logo
                    </span></label>
                <input type="file" accept="image/*" class="form-control mt-2" name="comLogo">
            </fieldset>
        </div>
        <div class="col-6 form-group mt-2">
            <fieldset class="form-group">
                <label><span class="mm">ဆုံးဖြတ်ချက်စာရွက်စာတမ်း</span><span
                        class="en">Decision Attach </span></label>
                <input type="file" class="form-control mt-2" name="decisionAttach"
                    accept="application/pdf">
            </fieldset>
        </div>
        <div class="col-6 form-group mt-2">
            <fieldset class="form-group">
                <label><span class="mm">မြေငှားစာချုပ် </span><span class="en">Land Lease
                        Agreement </span></label>
                <input type="file" accept="application/pdf" class="form-control mt-2"
                    name="leaseAttach">
            </fieldset>
        </div>
        <div class="col-6 form-group mt-2">
            <fieldset class="form-group">
                <label><span class="mm">မြေပိုင်ဆိုင်မှုအထောက်အထား </span><span
                        class="en">Evidence of Owner of Land</span></label>
                <input type="file" accept="application/pdf" class="form-control mt-2"
                    name="landOwnerEvidence">
            </fieldset>
        </div>
        <div class="col-6 form-group mt-2">
            <fieldset class="form-group">
                <label><span class="mm">ကော်မရှင်ခွင့်ပြုခဲ့သည့် မူလအဆိုပြုချက်ပါ
                        စက်ပစ္စည်းစာရင်း</span><span class="en">Proposal Machine</span></label>
                <input type="file" accept="application/pdf" class="form-control mt-2"
                    name="proposalMachine">
            </fieldset>
        </div>
        <div class="col-6 form-group mt-2">
            <fieldset class="form-group">
                <label><span class="mm">ကော်မရှင်ခွင့်ပြုခဲ့သည့်
                        နောက်ဆုံးစက်ပစ္စည်းစာရင်း</span><span class="en">Updated proposal
                        machine</span></label>
                <input type="file" accept="application/pdf" class="form-control mt-2"
                    name="updatedMachine">
            </fieldset>
        </div>
    </div> --}}
    <div class="container my-5">
        <div class="row gap-3 profile-attach">
            <x-file class="col" :item="$files->pull('permit_attach')" :requiredClass="'required'"/>
            @foreach ($files->where('group', 0) as $item)
                <x-file :item="$item" />
            @endforeach
        </div>

        <x-additional-attachments class="mt-5" name="license" :items="$more_attaches->pull('license')">
            <span class="mm">သက်ဆိုင်ရာဝန်ကြီးဌာနများမှ ထုတ်ပေးသည့် ခွင့်ပြုမိန့်များ၊ လိုင်စင်များ</span>
            <span class="en">Licenses/permit issued by relevant ministries</span>
        </x-additional-attachments>


        <div class="mt-5">
            @php
                if (admin() == null) {
                    $group_1_attachments = [
                        'land_lease_agreement_attach' => App\Models\ProfileAttatchment::where('profile_id', auth()->user()->profile->id)->where('profile_attach_description_id', 28)->first(),
                        'product_sharing_contract_attach' => App\Models\ProfileAttatchment::where('profile_id', auth()->user()->profile->id)->where('profile_attach_description_id', 29)->first(),
                        'joint_venture_agreement_attach' => App\Models\ProfileAttatchment::where('profile_id', auth()->user()->profile->id)->where('profile_attach_description_id', 30)->first(),
                        'joint_operation_agreement_attach' => App\Models\ProfileAttatchment::where('profile_id', auth()->user()->profile->id)->where('profile_attach_description_id', 31)->first(),
                        'transfer_agreement_attach' => App\Models\ProfileAttatchment::where('profile_id', auth()->user()->profile->id)->where('profile_attach_description_id', 32)->first(),
                    ];
                }
            @endphp
            <h6 class="fw-bold mb-3">
                <span class="mm">ရင်းနှီးမြှုပ်နှံမှုဆိုင်ရာ စာချုပ်များ</span>
                <span class="en">Agreements concerning with Investment Project</span>
            </h6>
            <div class="container mt-3" hidden id="group_1_alert_div">
                <div class="alert alert-warning alert-dismissible fade show" role="alert">
                  <strong id="del_group_1_msg"></strong>
                  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">
                  </button>
                </div>
            </div>
            <div class="profile-attach">
                @foreach ($files->where('group', 1) as $item)
                    <div class="row gap-2 mt-2" id="{{$item->tag_name}}">
                        <x-file :item="$item" />
                    </div>
                    @if (isset($group_1_attachments[$item->tag_name]))
                    <button class="btn btn-danger mt-2" type="button" id="{{$item->tag_name}}_del"
                        onclick="delete_group_1_attach({{ auth()->user()->profile->id }}, '{{ $item->tag_name }}', '{{ $item->tag_name }}_del')">
                        Delete
                    </button>
                @endif
                @endforeach
            </div>

            <x-additional-attachments class="mt-5" name="contract" :items="$more_attaches->pull('contract')">
                <span class="mm">ရင်းနှီးမြှုပ်နှံမှုဆိုင်ရာ အခြားစာချုပ်များ</span>
                <span class="en">Other Agreements concerning with Investment Project</span>
            </x-additional-attachments>

        </div>

        <x-additional-attachments class="mt-5" name="other" :items="$more_attaches->pull('other')">
            <span class="mm">အခြားဖိုင်တွဲများ</span>
            <span class="en">Other Attachments</span>
        </x-additional-attachments>
    </div>
</div>
@push('scripts')
{{-- <script>
    $(document).ready(function () {
        $.ajaxSetup({
            headers: {
            "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
            },
        });
    });

    function delete_group_1_attach(id, attach, ele){
        $.ajax({
            method: 'DELETE',
            url: 'group_1_attach_del/',
            data: {profile_id : id, tag_name: attach},
            success: function (res){
                console.log(res);
                $('#group_1_alert_div').removeAttr('hidden');
                $('#del_group_1_msg').html(res.message);
                $(`#${ele}`).attr('hidden', true);
                $(`#${attach}`).find('a').attr('hidden', true);
            },
            error: function(error){
                console.log(error);
            }
        });
    }
</script> --}}
@endpush
