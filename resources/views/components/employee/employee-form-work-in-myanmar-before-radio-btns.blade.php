<div class="row mt-5">
    <label class="mb-2"><span class="eng">Worked In Myanmar Before with MIC Permit?</span><span class="mm">MIC
            ခွင့်ပြုချက်ဖြင့် မြန်မာနိုင်ငံတွင်း အလုပ်လုပ်ကိုင်ခဲ့ဖူးခြင်း ရှိ/မရှိ ?</span></label>
    <div class="form-check mt-1">
        <input class="form-check-input workInMyan" value="1" type="radio" name="workInMyanmar" id="yes"
            @if ($workInMyanmar === '1') checked @endif>
        <label class="form-check-label" for="yes">
            Yes
        </label>
    </div>
    <div class="form-check mt-3">
        <input class="form-check-input workInMyan" value="0" type="radio" name="workInMyanmar" id="no"
            @if ($workInMyanmar !== '1') checked @endif>
        <label class="form-check-label" for="no">
            No
        </label>
    </div>
</div>
