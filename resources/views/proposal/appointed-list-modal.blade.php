<div id="appointed_list" class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog"
    aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 id="exampleModalLabel" class="modal-title"><span class="mm">ခန့်ထားပြီးနိုင်ငံခြားသားဝန်ထမ်း
                    </span><span class="en">Appointed Labour
                    </span></h5>
                <button type="button" class="btn-close appointed_close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="addAppointedLabour" method="POST" enctype="multipart/form-data">
                <div class="modal-body" style="height: 500px;overflow-y: auto;">
                    <div id="errorAppointedLabour"></div>
                    <div class="row mx-auto">
                        <div class="col-md-6">
                            <label for="empName" class="en required">Name</label> <label for="empName"
                                class="mm required">အမည်</label>
                            <input required id="empName" type="text " class="form-control" name="name">
                        </div>
                        <div class="col-md-6">
                            <label for="phoneNo" class="en required"> Phone No. </label> <label for="phoneNo"
                                class="mm required"> ဖုန်းနံပါတ် </label>
                            <input required id="phoneNo" class="form-control" name="phone">
                        </div>
                    </div>
                    <div class="row mx-auto mt-2">
                        <div class="col-md-6">
                            <label for="empEmail" class="en required">Email</label> <label for="empEmail" class="mm required">
                                အီးမေးလ် </label>
                            <input required id="empEmail" type="email " class="form-control" name="email">
                        </div>
                        <div class="col-md-6">
                            <label for="empPassport" class="en required"> Passport No </label> <label for="empPassport"
                                class="mm required"> နိုင်ငံကူးလက်မှတ်အမှတ် </label>
                            <input required id="empPassport" class="form-control" name="passportNo">
                        </div>
                    </div>
                    <div class="row mx-auto mt-2">
                        <div class="col-md-6">
                            <label for="empDob" class="en required"> Date of Birth </label> <label for="empDob"
                                class="mm required"> မွေးသက္ကရာဇ် (လရက်နှစ်) </label>
                            <input required id="empDob" type="date" class="form-control" name="dateOfBirth">
                        </div>
                        <div class="col-md-6">
                            <label for="empGender" class="en required"> Gender </label> <label for="empGender"
                                class="mm required"> ကျား/မ </label>
                            <select required id="empGender" class="form-control" name="gender">
                                <option value="">Choose</option>
                                <option data-lang_mm="ကျား" data-lang_en="Male" value="1">Male</option>
                                <option data-lang_mm="မ" data-lang_en="Female" value="2">Female</option>
                            </select>
                        </div>
                    </div>
                    <div class="row mx-auto mt-2">
                        <div class="col-md-6">
                            <label for="empNationality" class="en mb-2 required"> Nationality </label> <label
                                for="empNationality" class="mm mb-2 required"> နိုင်ငံသား </label>
                            <select required id="empNationality" class="form-control" name="nationality_id">
                                <option value="">Choose</option>
                                @foreach ($nationality as $n)
                                    <option value="{{ $n->id }}">{{ $n->NationalityName }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="empWorkPermit" class="en required"> Work Permit </label> <label for="empWorkPermit"
                                class="mm required"> ကော်မရှင်ခန့်ထားခွင့်ပြုသည့်ကာလ </label>
                            <select required id="empWorkPermit" onchange="workDurationApproveDate()"
                                class="form-control mt-2" name="workPermit">
                                <option value="">Choose</option>
                                @foreach ($work_permit_durations as $duration)
                                    <option data-lang_en="{{ $duration->duration }}" data-lang_mm="{{ $duration->duration_mm }}"  value="{{ $duration->id }}">{{ $duration->duration }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="row mx-auto mt-2">
                        <div class="col-md-6">
                            <label for="empMicFrom" class="en required"> MIC Aprrove Duration (From) </label> <label
                                for="empMicFrom" class="mm required"> ကော်မရှင့်ခွင့်ပြုသည့်ကာလ(မှ) </label>
                            <input required id="empMicFrom" type="date" onchange="workDurationApproveDate()"
                                class="form-control" name="startWorkingDate">
                        </div>
                        <div class="col-md-6">
                            <label for="empMicTo" class="en required"> MIC Aprrove Duration (To) </label> <label
                                for="empMicTo" class="mm required"> ကော်မရှင့်ခွင့်ပြုသည့်ကာလ(အထိ) </label>
                            <input required id="empMicTo" type="date" class="form-control" name="endWorkingDate"
                                readonly>
                        </div>
                    </div>

                    <div class="row mx-auto mt-2">
                        <div class="col-md-6">
                            <label for="empMarital" class="en required"> Marital Status </label> <label for="empMarital"
                                class="mm required"> အိမ်ထောင် ရှိ/မရှိ </label>
                            <select required id="empMarital" class="form-control mt-2" name="maritalStatus">
                                <option value="">Choose</option>
                                <option data-lang_mm="အိမ်ထောင်ရှိ" data-lang_en="Married" value="1">Married</option>
                                <option data-lang_mm="အိမ်ထောင်မရှိ" data-lang_en="Unmarried" value="2">Unmarried</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="empCountry" class="en mb-2 required"> Country of Passport Issue </label> <label
                                for="empCountry" class="mm mb-2 required"> နိုင်ငံကူးလက်မှတ်ထုတ်ပေးသည့်နိုင်ငံ </label>
                            <select required id="empCountry" class="form-control empCountry"
                                name="passport_country_id">
                                <option value="">Choose</option>
                                @foreach ($countries as $c)
                                    <option value="{{ $c->id }}">{{ $c->CountryName }} </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="row mx-auto mt-2">
                        <div class="col-md-6">
                            <label for="empPosition" class="en mb-2 required"> Labour Position </label> <label
                                for="empPosition" class="mm mb-2 required"> ဝန်ထမ်းရာထူး </label>
                            <select required id="empPosition" class="form-control" name="position_id">
                                <option value="">Choose</option>
                                @foreach ($f_positions as $p)
                                    <option value="{{ $p->id }}">{{ $p->PositionName }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="empSalary" class="en required"> Current Salary </label> <label for="empSalary"
                                class="mm required"> လက်ရှိလစာ </label>
                            <div class="row mt-2">
                                <div class="col-9">
                                    <input required type="number" id="empSalary" class="form-control"
                                        name="currentSalary" min="0">
                                </div>
                                <div class="col-3">
                                    <select required id="empCurrency" class="form-control required" name="currency_id">
                                        <option value="1">USD</option>
                                        <option value="2">MMK</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row mx-auto mt-2">
                        <div class="col-md-6">
                            <label class="mb-2 required"><span class="mm">ပြည်တွင်းနေရပ်လိပ်စာအပြည့်အစုံ</span><span
                                    class="en"> Address in Local</span></label>
                            <br />
                            <textarea id="empLocalAddress" class="form-control" name="localAddress"></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="mb-2 required"><span class="mm">ပြည်ပနေရပ်လိပ်စာအပြည့်အစုံ</span><span
                                    class="en"> Address in Foreign</span></label>
                            <br />
                            <textarea id="empForeignAddress" class="form-control" name="foreignAddress"></textarea>
                        </div>
                    </div>
                    <div class="row mx-auto mt-2">
                        <div class="col-md-6">
                            <label for="empApprovalLetter" class="required"><span class="en"> MIC Approval Letter No.
                                </span><span class="mm"> ကော်မရှင်ခွင့်ပြုစာ အမှတ် </span></label>
                            <input required id="empApprovalLetter" class="form-control mt-2" name="approveLetterNo">
                        </div>
                        <div class="col-md-6">
                            <label for="comission-approval-date" class="required"><span class="en">MIC Approval
                                    Date</span><span class="mm">ကော်မရှင်ခွင့်ပြု ရက်</span></label>
                            <input required id="comission-approval-date" type="date"
                                onchange="workDurationApproveDate()" class="form-control mt-2" name="approveDate">
                        </div>
                    </div>
                    <div class="row mx-auto mt-2">
                        <div class="col-md-6">
                            <label for="empStayExtension" class="required"><span class="en"> Stay Extension Times </span><span
                                    class="mm"> နေထိုင်ခွင့်သက်တမ်းတိုးအကြိမ်ရေ </span></label>
                            <input required id="empStayExtension" type="number" class="form-control mt-2"
                                min="0" name="stayExtentionTime">
                        </div>
                    </div>
                    <hr class="my-3">
                    <div id="labourAttachment" class="row mx-auto mt-2">

                    </div>
                    <div class="row mx-auto mt-2">
                        {{-- Attachments Section --}}
                        <h5 class="text-secondary"><span class="en">Labour's Attachments</span><span
                                class="mm">ဝန်ထမ်း၏ပူးတွဲဖိုင်များ</span></h5>
                        <div class="col-md-6">
                            <label for="appointed-letter-attach"><span class="en">Appointed Letter (MIC Permit)
                                </span><span class="mm"> MIC မှ ခန့်အပ်စာ </span></label>
                                <div class="row">
                                    <div class="col-md-10 mt-2">
                                        <input required id="appointed-letter-attach" type="file" data-del-btn="del_appointed_letter_att" accept="application/pdf"
                                               class="form-control labour_file" name="appointed_letter" required>
                                    </div>
                                    <div class="col-md-2 mt-2">
                                        <button type="button" id="del_appointed_letter_att" class='btn btn-outline-danger del_att_btn w-100' data-del-input="appointed-letter-attach" style="display: none;"><i class="fas fa-trash"></i></button>
                                    </div>
                                </div>
                        </div>
                        <div class="col-md-6">
                            <label for="labour-notry-attach"><span class="en"> Labour's Photo </span><span
                                    class="mm"> ဝန်ထမ်းဓာတ်ပုံ </span></label>
                                <div class="row">
                                    <div class="col-md-10 mt-2">
                                        <input required id="labour-notry-attach" type="file" data-del-btn="del_labour_photo_att" accept="image/*"
                                            class="form-control labour_file" name="labourPhoto_attach" required>
                                    </div>
                                    <div class="col-md-2 mt-2">
                                        <button type="button" id="del_labour_photo_att" class='btn btn-outline-danger del_att_btn w-100' data-del-input="labour-notry-attach" style="display: none;"><i class="fas fa-trash"></i></button>
                                    </div>
                                </div>
                        </div>
                        <div class="col-md-12 my-2">
                            <label for="passportAtt"><span class="en"> Passport Copy (Including Final Arrival
                                    Date) </span><span class="mm"> နိုင်ငံကူးလက်မှတ် မိတ္တူ
                                    (နောက်ဆုံးရောက်ရှိသည့်နေ့ ကိုပါပူးတွဲတင်ပြရမည်) </span></label>
                                <div class="row">
                                    <div class="col-md-11 mt-2">
                                        <input required id="passportAtt" type="file" data-del-btn="del_passport_att" accept="application/pdf"
                                            class="form-control labour_file" name="passport_attach" required>
                                    </div>
                                    <div class="col-md-1 mt-2">
                                        <button type="button" id="del_passport_att" class='btn btn-outline-danger del_att_btn w-100' data-del-input="passportAtt" style="display: none;"><i class="fas fa-trash"></i></button>
                                    </div>
                                </div>
                        </div>
                        <div class="col-md-12">
                            <label for="pledge-allegiance-attach"><span class="en">Pledge of
                                    Allegiance</span><span class="mm">ကတိဝန်ခံချက်</span></label>
                                <div class="row">
                                    <div class="col-md-11 mt-2">
                                        <input required type="file" data-del-btn="del_pledge_att" id="pledge-allegiance-attach" accept="application/pdf"
                                            class="form-control labour_file" name="PledgeAllegianceAttach" required>
                                    </div>
                                    <div class="col-md-1 mt-2">
                                        <button type="button" id="del_pledge_att" class='btn btn-outline-danger del_att_btn w-100' data-del-input="pledge-allegiance-attach" style="display: none;"><i class="fas fa-trash"></i></button>
                                    </div>
                                </div>
                        </div>
                        <div class="col-md-12 mt-2">
                            <label for="pledge-allegiance-attach"><span class="en">Labour Card</span>
                                <span class="mm">အလုပ်သမားမှတ်ပုံတင်ကဒ်ပြုလုပ်ပြီးပါက</span></label>
                            <div class="row">
                                <div class="col-md-11 mt-2">
                                    <input type="file" data-del-btn="del_labour_card_att" id="labour_card_attach" accept="application/pdf"
                                        class="form-control labour_file" name="labourCardAttach">
                                </div>
                                <div class="col-md-1 mt-2">
                                    <button type="button" id="del_labour_card_att" class='btn btn-outline-danger del_att_btn w-100' data-del-input="labour_card_attach" style="display: none;"><i class="fas fa-trash"></i></button>
                                </div>
                            </div>
                        </div>
                        <input id="labourId" name="labourId" class="form-control" hidden>
                        <div id="more-attach" class="mt-3">
                            <div id="more-attach-append-area">
                                <p class="fs-5">Additional Attachments</p>
                            </div>
                            <div id="add-more-attachs-btn" class="d-flex justify-content-center mt-3">
                                <button type="button" onclick="addMoreAttachment()"
                                    class="btn btn-outline-green btn-sm">+ Add New Attachment</button>
                            </div>

                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary appointed_close" data-bs-dismiss="modal">Close</button>
                    <button id="empSubmit" type="submit" class="btn btn-primary" name="empSubmit">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>
