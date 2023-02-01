<div id="attachment" class="tabcontent">
    <div class="container">
        <h3 class="text-center">
            <span class="mm">ပူးတွဲတင်ပြရမည့်စာရွက်စာတမ်းများ</span>
            <span class="eng">Attachments</span>
        </h3>
    </div>

    {{-- <div class="row mt-2 {{ $profile->status == 2 ? 'd-none' : '' }}">
        <div class="col-6 form-group ">
            <fieldset class="form-group">
                <label><span class="mm">MIC ထောက်ခံချက် <span class="text-danger"
                            style="font-size: 13px;">(*ယခင်ကပါမစ်ပြင်ဆင်ခဲ့သောစာရွက်စာတမ်းများကိုပါပူးတွဲတင်ပြရန်)</span>
                    </span><span class="eng">MIC Permit Attach <strong
                            class="text-danger">(*Including Previous Permit Amend Attach)</strong>
                    </span></label>
                <input type="file" class="form-control mt-2" name="MICPermitAttach"
                    accept="application/pdf">
            </fieldset>
        </div>
        <div class="col-6 form-group ">
            <fieldset class="form-group">
                <label><span class="mm">ကုမ္ပဏီလိုဂို </span><span class="eng">Company Logo
                    </span></label>
                <input type="file" accept="image/*" class="form-control mt-2" name="comLogo">
            </fieldset>
        </div>
        <div class="col-6 form-group mt-2">
            <fieldset class="form-group">
                <label><span class="mm">ဆုံးဖြတ်ချက်စာရွက်စာတမ်း</span><span
                        class="eng">Decision Attach </span></label>
                <input type="file" class="form-control mt-2" name="decisionAttach"
                    accept="application/pdf">
            </fieldset>
        </div>
        <div class="col-6 form-group mt-2">
            <fieldset class="form-group">
                <label><span class="mm">မြေငှားစာချုပ် </span><span class="eng">Land Lease
                        Agreement </span></label>
                <input type="file" accept="application/pdf" class="form-control mt-2"
                    name="leaseAttach">
            </fieldset>
        </div>
        <div class="col-6 form-group mt-2">
            <fieldset class="form-group">
                <label><span class="mm">မြေပိုင်ဆိုင်မှုအထောက်အထား </span><span
                        class="eng">Evidence of Owner of Land</span></label>
                <input type="file" accept="application/pdf" class="form-control mt-2"
                    name="landOwnerEvidence">
            </fieldset>
        </div>
        <div class="col-6 form-group mt-2">
            <fieldset class="form-group">
                <label><span class="mm">ကော်မရှင်ခွင့်ပြုခဲ့သည့် မူလအဆိုပြုချက်ပါ
                        စက်ပစ္စည်းစာရင်း</span><span class="eng">Proposal Machine</span></label>
                <input type="file" accept="application/pdf" class="form-control mt-2"
                    name="proposalMachine">
            </fieldset>
        </div>
        <div class="col-6 form-group mt-2">
            <fieldset class="form-group">
                <label><span class="mm">ကော်မရှင်ခွင့်ပြုခဲ့သည့်
                        နောက်ဆုံးစက်ပစ္စည်းစာရင်း</span><span class="eng">Updated proposal
                        machine</span></label>
                <input type="file" accept="application/pdf" class="form-control mt-2"
                    name="updatedMachine">
            </fieldset>
        </div>
    </div> --}}
    <div class="{{ $profile->status == 2 ? 'd-none' : '' }} container my-5">
        {{-- 23 att Start --}}
        <div class="row profile-attach">
            @foreach ($attachFile as $attch)
                <div class="col-12 form-group mt-3">
                    <fieldset class="form-group">
                        <label>
                            <span class="mm">{{ $attch->nameMM }}</span>
                            <span class="eng">{{ $attch->name }}</span>
                        </label>
                        <input type="file" accept="application/pdf" class="form-control mt-2"
                            name="{{ $attch->tag_name }}">
                    </fieldset>
                </div>
            @endforeach
        </div>
        {{-- 23 att end --}}

        {{-- License Attachments --}}
        <div class="attach-section">
            <h6 class="fw-bold mb-3">
                <span class="mm">သက်ဆိုင်ရာဝန်ကြီးဌာနများမှ ထုတ်ပေးသည့် ခွင့်ပြုမိန့်များ၊
                    လိုင်စင်များ</span>
                <span class="eng">Licenses/permit issued by relevant ministries</span>
            </h6>
            <div>
                <button id="dynamic-attach-add-more-btn" type="button" class="btn btn-outline-green"
                    onclick="addDynamicAttach('license-dynamic-attach-area', 'license')">
                    + Add More
                </button>
            </div>
            <div id="license-dynamic-attach-area" class="profile-attach">
            </div>
        </div>

        {{-- Contract Attachments --}}
        <div class="attach-section">
            <h6 class="fw-bold mb-3">
                <span class="mm">ရင်းနှီးမြှုပ်နှံမှုဆိုင်ရာ စာချုပ်များ</span>
                <span class="eng">Agreements concerning with Investment Project</span>
            </h6>
            {{-- att 5 start --}}
            <div class="row profile-attach">
                @foreach ($attachFileOne as $attchOne)
                    <div class="col-12 form-group mt-3">
                        <fieldset class="form-group">
                            <label>
                                <span class="mm">{{ $attchOne->nameMM }}</span>
                                <span class="eng">{{ $attchOne->name }}</span>
                            </label>
                            <input type="file" accept="application/pdf" class="form-control mt-2"
                                name="{{ $attchOne->tag_name }}">
                        </fieldset>
                    </div>
                @endforeach
            </div>
            {{-- att 5 end --}}

            <div class="attach-section">
                <h6 class="fw-bold mb-3">
                    <span class="mm">အခြားစာချုပ်များ</span>
                    <span class="eng">Other Contracts</span>
                </h6>
                <div>
                    <button id="dynamic-attach-add-more-btn" type="button"
                        onclick="addDynamicAttach('contract-dynamic-attach-area', 'contract')"
                        class="btn btn-outline-green">+ Add More</button>
                </div>
                <div id="contract-dynamic-attach-area" class="profile-attach">
                </div>
            </div>
        </div>

        {{-- Other Attachments --}}
        <div class="attach-section">
            <h6 class="fw-bold mb-3">
                <span class="mm">အခြားဖိုင်တွဲများ</span>
                <span class="eng">Other Attachments</span>
            </h6>
            <div>
                <button id="dynamic-attach-add-more-btn" type="button"
                    onclick="addDynamicAttach('other-dynamic-attach-area', 'other')" class="btn btn-outline-green">
                    + Add More
                </button>
            </div>
            <div id="other-dynamic-attach-area" class="profile-attach"></div>
        </div>
    </div>
    <hr>
    <div class="attach_show_area row mt-2">
        @if (count($profile->profile_attaches))
            @foreach ($profile->profile_attaches as $val)
                <div class="col-6 my-2">
                    <div class="row mt-3">
                        <div class="col-md-9">
                            <label for="">
                                <span class="eng">{{ $val->profile_attach_description->name }}</span>
                                <span class="mm">{{ $val->profile_attach_description->nameMM }}</span>
                            </label>
                        </div>
                        <div class="col-md-3">
                            <a href="{{ asset('public/' . $val->FilePath) }}" target="__blank"
                                class="btn btn-primary">View</a>
                        </div>
                    </div>
                </div>
            @endforeach
        @endif
    </div>

    {{-- Show Uploaded Attachments --}}
    @if (count($profile->profile_additional_attaches))
        <div class="additional_attaches">
            @if (count($additional_license_attaches))
                <div class="row license mt-4 mb-3">
                    <p class="fw-bold m-0">
                        <span class="mm">
                            သက်ဆိုင်ရာဝန်ကြီးဌာနများမှ ထုတ်ပေးသည့် ခွင့်ပြုမိန့်များ၊ လိုင်စင်များ
                        </span>
                        <span class="eng">
                            Licenses/permit issued by relevant ministries
                        </span>
                    </p>
                    @foreach ($additional_license_attaches as $val)
                        <div class="col-6 mb-2">
                            <div class="row mt-3">
                                <div class="col-md-9">
                                    <label for="">
                                        <span>
                                            {{ $val->description }}
                                        </span>
                                    </label>
                                </div>
                                <div class="col-md-3">
                                    <a href="{{ asset('public/' . $val->file_path) }}" target="__blank"
                                        class="btn btn-primary">View</a>
                                    <a class="btn btn-danger @if ($profile->status == 2) d-none @endif"
                                        href="{{ route('deleteProfileAtt', $val->id) }}">Delete</a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
            @if (count($additional_contract_attaches))
                <div class="row contract mt-4 mb-3">
                    <p class="fw-bold m-0">
                        <span class="mm">ရင်းနှီးမြှုပ်နှံမှုဆိုင်ရာ အခြားစာချုပ်များ</span>
                        <span class="eng">Other Agreements concerning with Investment
                            Project</span>
                    </p>
                    @foreach ($additional_contract_attaches as $val)
                        @if ($val->group == 'contract')
                            <div class="col-6 my-2">
                                <div class="row mt-3">
                                    <div class="col-md-9">
                                        <label for="">
                                            <span>
                                                {{ $val->description }}
                                            </span>
                                        </label>
                                    </div>
                                    <div class="col-md-3">
                                        <a href="{{ asset('public/' . $val->file_path) }}" target="__blank"
                                            class="btn btn-primary">View</a>
                                        <a class="btn btn-danger @if ($profile->status == 2) d-none @endif"
                                            href="{{ route('deleteProfileAtt', $val->id) }}">Delete</a>
                                    </div>
                                </div>
                            </div>
                        @endif
                    @endforeach
                </div>
            @endif
            @if (count($additional_other_attaches))
                <div class="row other mt-4 mb-3">
                    <p class="fw-bold m-0">
                        <span class="mm">အခြားဖိုင်တွဲများ</span>
                        <span class="eng">Other Attachments</span>
                    </p>
                    @foreach ($additional_other_attaches as $val)
                        @if ($val->group == 'other')
                            <div class="col-6 my-2">
                                <div class="row mt-3">
                                    <div class="col-md-9">
                                        <label for="">
                                            <span>
                                                {{ $val->description }}
                                            </span>
                                        </label>
                                    </div>
                                    <div class="col-md-3">
                                        <a href="{{ asset('public/' . $val->file_path) }}" target="__blank"
                                            class="btn btn-primary">View</a>
                                        <a class="btn btn-danger @if ($profile->status == 2) d-none @endif"
                                            href="{{ route('deleteProfileAtt', $val->id) }}">Delete</a>
                                    </div>
                                </div>
                            </div>
                        @endif
                    @endforeach
                </div>
            @endif
        </div>
    @endif
    <br>
</div>
<script>
    /**
     * Dynamic Add More Attachments Feature (button)
     */
    var i = 0;
    const dynamicAttachAddMoreBtn = document.getElementById("dynamic-attach-add-more-btn");

    function addDynamicAttach(area, prefix) {
        const dynamicAttachArea = document.getElementById(area);
        const upperPrefix = prefix.charAt(0).toUpperCase() + prefix.slice(1);
        console.log(upperPrefix)

        dynamicAttachArea.insertAdjacentHTML("beforeend",
            `
            <div class="row my-3" id='${prefix}-dynamic-attach-input-${i}'>
                <div class="col-md-5">
                    <input class="form-control" placeholder="Description" name="add${upperPrefix}Att[][desc]">
                </div>
                <div class="col-md-5">
                    <input type="file" class="form-control" accept="application/pdf" name="add${upperPrefix}Att[][attach]" />
                </div>
                <div class="col-md-2">
                    <button type='button' onclick="deleteDyanmicAttach('${area}', '${prefix}-dynamic-attach-input-${i}')" class="btn btn-danger">Delete</button>
                </div>
            </div>
            `);

        i++;
        // dynamicAttachAddMoreBtn.scrollIntoView();
    }

    function deleteDyanmicAttach(area, id) {
        const dynamicAttachArea = document.getElementById(area);
        dynamicAttachArea.removeChild(document.getElementById(id));
    }
</script>
