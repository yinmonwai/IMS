<div id="director_list" class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog"
    aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <input type="text" hidden id="director_id" name="id">
                <h5 id="exampleModalLabel" class="modal-title"><span class="mm">ရင်းနှီးမြှုပ်နှံသူ ဒါရိုက်တာ၏
                        အချက်အလက်</span><span class="en">Director's Information </span></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body row">
                <div id="errorDirector"></div>
                <div class="col-4 form-group">
                    <fieldset class="form-group">
                        <label class="required"><span class="mm">အမည်</span><span class="en">Name </span></label>
                        <input class="form-control directorName" name="directorName">
                    </fieldset>
                </div>
                <div class="col-4 form-group">
                    <fieldset class="form-group">
                        <label class="required"><span class="mm">ဖုန်း</span><span class="en">Phone Number </span></label>
                        <input class="form-control directorPhone" name="directorPhone">
                    </fieldset>
                </div>
                <div class="col-4 form-group">
                    <fieldset class="form-group">
                        <label class="required"><span class="mm">အီးမေး</span><span class="en">Email </span></label>
                        <input type="email" class="form-control directorEmail" name="directorEmail">
                    </fieldset>
                </div>
                <div class="col-6 form-group mt-2">
                    <fieldset class="form-group">
                        <label class="required"><span class="mm">နိုင်ငံသား</span><span class="en">Nationality</span></label>
                        <select id="dirnationality" class="form-control directorNationality" name="directorNationality">
                            <option value="">Select</option>
                            @foreach ($nationality as $result)
                                <option value="{{ $result->NationalityName }}">{{ $result->NationalityName }}
                                </option>
                            @endforeach
                        </select>
                    </fieldset>
                </div>
                <div class="col-6 form-group mt-2">
                    <fieldset class="form-group">
                        <label class="required"><span class="mm">နိုင်ငံသားစိစစ်ရေးကဒ်ပြားအမှတ်/ပတ်စ်ပို့ </span><span
                                class="en">NRC/Passport </span></label>
                        <input type="email" class="form-control directorNrcandPass" name="directorNrcandPass">
                    </fieldset>
                </div>
                <div class="col-12 form-group mt-3">
                    <fieldset class="form-group">
                        <label class="required"><span class="mm">ပြည်တွင်း/ပြည်ပလိပ်စာအပြည့်အစုံ </span><span class="en">
                                Address In Details </span></label>
                        <textarea class="form-control directorAddress" name="‌address"></textarea>
                    </fieldset>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary addDirector">Save Changes</button>
            </div>
        </div>
    </div>
</div>
