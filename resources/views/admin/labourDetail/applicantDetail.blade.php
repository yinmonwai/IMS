@extends('layouts.adminLayout')

@section('content')
    <div class="container ">
        <div class="row mt-3">
            <!-- name -->
            <h2 align="center" class="my-3">Applicant Detail</h2>
            <div class="col-md-6">
                <label for="name"><span class="en">Name</span><span class="mm">နာမည်</span></label>
                <input type="text" class="form-control" placeholder="Name" id="name" name="name"
                    value="{{ $applicant->LabourName }}" disabled>
            </div>
            <div class="col-md-6">
                <label for="phoneNo"><span class="en">Phone No</span><span class="mm">ဖုန်းနံပါတ်</span></label>
                <input type="text" class="form-control" placeholder="Phone No" id="phoneNo" name="phone"
                    value="{{ $applicant->phone }}" disabled>
            </div>

        </div>

        <div class="row mt-3">
            <!-- Phone No -->
            <div class="col-md-6">
                <label for="emailAddress"><span class="en">Email Address</span><span
                        class="mm">အီးမေးလ်လိပ်စာ</span></label>
                <input type="email" class="form-control" placeholder="Email Address" id="emailAddress" name="email"
                    value="{{ $applicant->email }}" disabled>
            </div>

            <!-- Email Address -->
            <div class="col-md-3">
                <label for="passportNo"><span class="en">Passport No</span><span
                        class="mm">နိုင်ငံကူးလက်မှတ်အမှတ်</span></label>
                <input type="text" class="form-control" placeholder="Passport No" id="passportNo" name="passportNo"
                    value="{{ $applicant->PassportNo }}" disabled>
            </div>
            <div class="col-md-3">
                <label for="passportNo"><span class="en">Type of Visa</span><span
                        class="mm">ဗီဇာအမျိုးအစား</span></label>
                <input type="text" class="form-control" placeholder="Type of Visa" id="visa_type" name="visa_type"
                    value="{{ $applicant->visa_type }}" disabled>
            </div>
        </div>

        <div class="row mt-3">
            <!-- Passport No -->
            <div class="col-md-6">
                <label for="nationality"><span class="en">Nationality</span><span
                        class="mm">နိုင်ငံသား</span></label>
                <select class="form-control" name="nationality_id" id="nationality" disabled>
                    <option value="">Choose</option>
                    @foreach ($nationalities as $n)
                        <option value="{{ $n->id }}"
                            {{ $n->NationalityName == $applicant->nationality->NationalityName ? 'selected' : '' }}>
                            {{ $n->NationalityName }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Nationality -->
            <div class="col-md-6">
                <label for="arrivalDate"><span class="en">Arrival Date</span><span
                        class="mm">မြန်မာနိုင်ငံသို့ရောက်ရှိသည့်နေ့</span></label>
                <input type="date" class="form-control" placeholder="Arrival Date" id="arrivalDate" name="arrivalDate"
                    value="{{ $applicant->ArrivalDate }}" disabled>
            </div>
        </div>

        <div class="row mt-3">
            <!-- Date of Birth -->
            <div class="col-md-6">
                <label for="dateOfBirth"><span class="en">Date of Birth</span><span class="mm">မွေးသက္ကရာဇ်
                        (လရက်နှစ်) </span></label>
                <input type="date" class="form-control" placeholder="Date of Birth" id="dateOfBirth" name="dateOfBirth"
                    value="{{ $applicant->DateOfBirth }}" disabled>
            </div>

            <!-- Gender -->
            <div class="col-md-6">
                <label for="gender"><span class="en">Gender</span><span class="mm">ကျား/မ</span></label>
                <select id="gender" class="form-control" name="gender" id="gender" disabled>
                    <option value="">Choose</option>
                    <option value="0" {{ $applicant->gender == '0' ? 'selected' : '' }}>Male</option>
                    <option value="1" {{ $applicant->gender == '1' ? 'selected' : '' }}>Female</option>
                </select>
            </div>
        </div>

        <select class="form-control d-none" disabled>

        </select>

        <div class="row mt-3">
            <!-- Marital Status -->
            <div class="col-md-3">
                <label for="maritalStatus"><span class="en">Marital Status</span><span class="mm">အိမ်ထောင်
                        <br>ရှိ/မရှိ</span></label>
                <select name="maritalStatus" id="maritalStatus" class="form-control" disabled>
                    <option>Choose</option>
                    <option value="0" {{ $applicant->MaritalStatus == '0' ? 'selected' : '' }}>Married</option>
                    <option value="1" {{ $applicant->MaritalStatus == '1' ? 'selected' : '' }}>Unmarried</option>
                    <option value="2" {{ $applicant->MaritalStatus == '2' ? 'selected' : '' }}>Divorced</option>
                </select>
            </div>

            <!-- Country of Passport Issue Date -->
            <div class="col-md-3">
                <label for="issueDate"><span class="en">Country of Passport Issue</span><span
                        class="mm">နိုင်ငံကူးလက်မှတ်<br>ထုတ်ပေးသည့်နိုင်ငံ</span></label>
                <select class="form-control" name="country_id" disabled>
                    <option value="">Choose</option>
                    @foreach ($countries as $c)
                        <option value="{{ $c->id }}" {{ $applicant->country->id == $c->id ? 'selected' : '' }}>
                            {{ $c->CountryName }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label for="issueDate"><span class="en">Issue/Date</span><span
                        class="mm">နိုင်ငံကူးလက်မှတ်<br>ထုတ်ပေးသည့်ရက်စွဲ</span></label>
                <input type="date" class="form-control" placeholder="Country of Passport Issue/Date" name="issueDate"
                    id="issueDate" value="{{ $applicant->PassportIssueDate }}" disabled>
            </div>
            <div class="col-md-3">
                <label for="issueDate"><span class="en">Passport Expire Date</span><span
                        class="mm">နိုင်ငံကူးလက်မှတ်<br>သက်တမ်းကုန်ဆုံးမည့်နေ့ရက်</span></label>
                <input type="date" class="form-control" placeholder="Password Expire Date" name="passportExpireDate"
                    id="issueDate" value="{{ $applicant->PassportExpireDate }}" disabled>
            </div>
        </div>

        <div class="row mt-3">
            {{-- Stay Duration --}}

             <div class="col-md-12">
                <label for="stayExpireDate"><span class="en">Duration Of Stay</span><span
                        class="mm">နေထိုင်ခွင့်သက်တမ်း</span></label>
                <input type="text" class="form-control" name="stayDuration" id="stayDuration"
                    value="{{ $applicant->stay_duration }}" disabled>
            </div>

            <!-- Stay Expire Date -->
            <div class="col-md-6 mt-3">
                <label for="stayExpireDate"><span class="en">Stay Expire Date</span><span
                        class="mm">နေထိုင်ခွင့်သက်တမ်းကုန်ဆုံးရက်</span></label>
                <input type="date" class="form-control" name="stayExpireDate" id="stayExpireDate"
                    value="{{ $applicant->StayExpireDate }}" disabled>
            </div>
            <!-- Stay Extention Time -->
            {{-- <div class="col-md-6">
                <label for="stayExtentionTime"><span class="en">Stay Extention Time</span><span
                        class="mm">နေထိုင်ခွင့်သက်တမ်းတိုးအကြိမ်ရေ</span></label>
                <input type="text" class="form-control" name="stayExtentionTime" id="stayExtentionTime"
                    value="{{ $applicant->StayExtensionTime }}" disabled>
            </div> --}}
            {{-- Entry --}}
            <div class="col-md-6 mt-3">
                <label for="entry">
                    <span class="en">Entry</span>
                    <span class="mm">ပြည်ဝင်ခွင့်</span>
                </label>
                <div class="form-group">
                    <input type="text" name="entry" id="entry" class="form-control" value="{{ $applicant->entry }}" disabled>
                </div>
            </div>

        </div>

        <div class="row mt-3">
            <!-- Work Duration(Form) -->
            <div class="col-md-6">
                <label for="workDurationFrom"><span class="en">Work Duration(From)</span><span
                        class="mm">အလုပ်လုပ်ကိုင်မည့်ကာလ(မှ)</span></label>
                <input type="date" class="form-control" name="startWorkingDate" id="workDurationFrom"
                    value="{{ $applicant->StartWorkingDate }}" disabled>
            </div>

            <!-- Work Duration(To) -->
            <div class="col-md-6">
                <label for="workDurationTo"><span class="en">Work Duration(To)</span><span
                        class="mm">အလုပ်လုပ်ကိုင်မည့်ကာလ(အထိ)</span></label>
                <input type="date" class="form-control" name="endWorkingDate" id="workDurationTo"
                    value="{{ $applicant->EndWorkingDate }}" disabled>
            </div>
        </div>

        <div class="row mt-3">
            <!-- Work Duration(Form) -->
            <div class="col-md-6">
                <label for="workYear"><span class="en">Work Year</span><span
                        class="mm">နှစ်</span></label>
                <input type="number" class="form-control" name="impYear" id="impYear"
                    value="{{ $applicant->working_year }}" disabled>
            </div>

            <!-- Work Duration(To) -->
            <div class="col-md-6">
                <label for="workMonth"><span class="en">Work Month</span><span
                        class="mm">လ</span></label>
                <input type="number" class="form-control" name="impMonth" id="impMonth"
                    value="{{ $applicant->working_month }}" disabled>
            </div>
        </div>

        <div class="row mt-3">
            <!-- Employee Position -->
            <div class="col-md-4">
                <label for="employeePositon"><span class="en">Labour Position</span><span
                        class="mm">ဝန်ထမ်းရာထူး</span></label>
                <select class="form-control" name="position_id" id="position" disabled>
                    <option value="">Choose</option>
                    @foreach ($positions as $p)
                        <option value="{{ $p->id }}"
                            {{ $applicant->position->PositionName == $p->PositionName ? 'selected' : '' }}>
                            {{ $p->PositionName }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label for="" class="required">
                    <span class="mm">ရာထူးအသေးစိတ်</span>
                    <span class="en">Position Detail</span>
                </label>
                <input disabled type="text" class="form-control" name="position_detail" value="{{$applicant->position_detail}}" required>
            </div>
            <div class="col-md-4">
                <label for="stayExtentionTime"><span class="en">Current Salary</span><span
                        class="mm">လက်ရှိလစာ</span></label>
                <div class="row">
                    <div class="col-9">
                        <input type="number" class="form-control"
                            name="currentSalary"value="{{ $applicant->CurrentSalary }}" disabled>
                    </div>
                    <div class="col-3">
                        <span>
                            <select class="form-control text-center" name="currency_id" disabled>
                                <option value="1" {{ $applicant->currency_id == '1' ? 'selected' : '' }}>$</option>
                                <option value="2" {{ $applicant->currency_id == '2' ? 'selected' : '' }}>MMK</option>
                            </select>
                        </span>
                    </div>
                </div>
            </div>

        </div>
        <div class="row mt-3">
            <!-- Comission Approval Letter No. -->
            <div class="col-md-6">
                <label><span class="mm">ပြည်တွင်းလိပ်စာ</span><span class="en"> Address in Local</span></label>
                <br />
                <textarea class="form-control" name="localAddress" required disabled>{{ $applicant->LocalAddress }}</textarea>
            </div>
            <div class="col-md-6">
                <label><span class="mm">ပြည်ပလိပ်စာ</span><span class="en"> Address in Local</span></label>
                <br />
                <textarea class="form-control" name="foreignAddress" required disabled>{{ $applicant->ForeignAddress }}</textarea>
            </div>
        </div>

        <div class="row mt-3">
            <!-- >Worked in Myanmar before -->
            <label class="mb-2"><span class="en">Worked In Myanmar Before?</span><span
                    class="mm">မြန်မာနိုင်ငံတွင်းအလုပ်လုပ်ကိုင်ခဲ့ဖူးခြင်း ရှိ/မရှိ ?</span></label>
            <div class="form-check mt-3">
                <input class="form-check-input" value="1" type="radio" name="workInMyanmar" disabled
                    id="yes" {{ $applicant->workInMyanmar == '1' ? 'checked' : '' }}>
                <label class="form-check-label" for="yes">
                    Yes
                </label>
            </div>
            <div class="form-check">
                <input class="form-check-input" value="0" type="radio" name="workInMyanmar" disabled
                    id="no" {{ $applicant->workInMyanmar == '0' ? 'checked' : '' }}>
                <label class="form-check-label" for="no">
                    No
                </label>
            </div>
        </div>
        <div id="ifyes" style="display: {{ $applicant->workInMyanmar == '0' ? 'none' : '' }};">
            <div class="row mt-3">
                <!-- nameOfPreviousCompany -->
                <div class="col-md-6">
                    <label for="nameOfPreviousCompany"><span class="en">Name of Previous Company</span><span
                            class="mm">ယခင်ကုမ္ပဏီအမည်</span></label>
                    <input type="text" class="form-control" name="previousCompanyName" id="nameOfPreviousCompany"
                        value="{{ $applicant->PreviousCompanyName }}" disabled>
                </div>
                <div class="col-md-6">
                    <label for="previousPosition"><span class="en">Position</span><span
                            class="mm">ရာထူး</span></label>
                    <select class="form-control" name="previous_position_id" id="position" disabled>
                        <option value="">Choose</option>
                        @foreach ($positions as $p)
                            <option value="{{ $p->id }}"
                                {{ $applicant->position->id == $p->id ? 'selected' : '' }}>
                                {{ $p->PositionName }}</option>
                        @endforeach
                        <option value="0">Other</option>
                    </select>
                </div>
            </div>
            <div class="row mt-3">
                <!-- Comission Approval Letter No. -->
                <div class="col-md-6">
                    <label><span class="mm">ခွင့်ပြုမိန့်အမှတ်</span><span class="en"> Permit No</span></label>
                    <br />
                    <textarea class="form-control" name="localAddress" required disabled>{{ $applicant->PermitNo }}</textarea>
                </div>
                <div class="col-md-6">
                    <label><span class="mm">ခွင့်ပြုရက်စွဲ</span><span class="en"> Permit Date</span></label>
                    <br />
                    <textarea class="form-control" name="foreignAddress" required disabled type="date">{{ $applicant->PermitDate }}</textarea>
                </div>
            </div>
            <div class="row mt-3">
                <!-- previousSalary -->
                <div class="col-md-6">
                    <label for="previousSalary"><span class="en">Salary/Wage</span><span
                            class="mm">လစာ</span></label>
                    <div class="row">
                        <div class="col-9">
                            <input type="text" class="form-control" name="previousSalary" id="previousSalary"
                                value="{{ $applicant->salary }}" disabled>
                        </div>
                        <div class="col-3">
                            <span>
                                <select class="form-control text-center" name="currency_id" disabled>
                                    <option value="1" {{ $applicant->currency_id == '1' ? 'selected' : '' }}>$</option>
                                    <option value="2" {{ $applicant->currency_id == '2' ? 'selected' : '' }}>MMK</option>
                                </select>
                            </span>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <!-- previousTerm -->
                    <label for="previousTerm"><span class="en">Term</span><span class="mm">ကာလ</span></label>
                    <input type="text" class="form-control" name="workDuration" id="previousTerm"
                        value="{{ $applicant->WorkDuration }}" disabled>
                </div>
            </div>
            <h4 class="my-4"><span class="en">Labour's Attachment</span><span
                    class="mm">ဝန်ထမ်း၏ပူးတွဲဖိုင်များ</span></h4>
            <div class="row ">
                <div class="col-md-3">
                    <label for=""><span class="en">MIC Permit</span><span class="mm">MIC မှ
                            ခန့်အပ်စာ</span></label>
                </div>
                <div class="col-md-3">
                    @if ($applicant->MICPermitAttach)
                        <a href="{{ route('file', $applicant->MICPermitAttach) }}" class="btn btn-sm btn-info">View</a>
                    @else
                        <div class="text-danger">No Attachment</div>
                    @endif
                </div>
                <div class="col-md-3">
                    <label for=""><span class="en">Resign Letter</span><span
                            class="mm">နှုတ်ထွက်စာ</span></label>
                </div>
                <div class="col-md-3">
                    @if ($applicant->CompanyResignAttach)
                        <a href="{{ route('file', $applicant->CompanyResignAttach) }}"
                            class="btn btn-sm btn-info">View</a>
                    @else
                        <div class="text-danger">No Attachment</div>
                    @endif
                </div>
            </div>
        </div>

        <hr>

        <h4 class="my-2" style="text-align: center;"><span class="en">Employee's Education (only higher education
                certificates or degree or diploma) </span><span class="mm">ဝန်ထမ်းပညာရေး (အထက်တန်းပညာရေးလက်မှတ်များ
                သို့မဟုတ် ဘွဲ့ သို့မဟုတ် ဒီပလိုမာများ)</span>
        </h4>
        <div class="mt-3">
            <input class="form-check-input" disabled id="graduate" name="graduated" value="1" type="radio"
                @if ($applicant->Graduated === '1') checked @endif>
            <label class="form-check-label" for="graduate">Graduated</label>
        </div>
        <div class="mt-3">
            <input class="form-check-input" disabled id="undergrad" name="graduated" type="radio" value="0"
                @if ($applicant->Graduated === '0') checked @endif>
            <label class="form-check-label" for="undergrad">Undergraduated</label>
        </div>
        @php
            $i = 0;
        @endphp
        @foreach ($applicant->education as $edu)
            <div class="row mt-3" id="dynamicForm">
                <div class="col-md-6 my-2">
                    <label for="courseName"><span class="en">Educational Background</span><span
                            class="mm">ပညာအရည်အချင်း</span></label>
                    <input type="text" class="form-control mt-2" name="eduBackground{{ $i }}"
                        id="eduBackground" value="{{ $edu->education_background->edubackground }}" disabled>
                </div>
                <div class="col-md-6 my-2">
                    <label for="degreeName"><span class="en">Degree Name</span><span
                            class="mm">ဘွဲ့အမည်</span></label>
                    <input type="text" class="form-control mt-2" name="degreeName{{ $i }}"
                        id="degreeName" value="{{ $edu->degreeName }}" disabled>
                </div>

                <div class="col-md-6 my-2">
                    <label for="certificateNumber"><span class="en">Certificate Number</span><span
                            class="mm">ဘွဲ့လက်မှတ်အမှတ်စဉ်</span></label>
                    <input type="text" class="form-control mt-2" name="certificateNumber{{ $i }}"
                        id="certificateNumber" value="{{ $edu->certificateNumber }}" disabled>
                </div>

                <div class="col-md-6 my-2">
                    <label for="major"><span class="en">Major</span><span
                            class="mm">အထူးပြုဘာသာရပ်</span></label>
                    <input type="text" class="form-control mt-2" name="major{{ $i }}"
                        id="major" value="{{ $edu->major }}" disabled>
                </div>

                <div class="col-md-6 my-2">
                    <label for="certificateNo"><span class="en">Teacher Training Certificate (If it is an education service business)</span><span
                            class="mm">ဆရာအတတ်သင်လက်မှတ်(ပညာရေး၀န်ဆောင်မှုလုပ်ငန်းဖြစ်ပါက)</span></label>
                    <input type="text" class="form-control mt-2" name="certificateNo{{ $i }}"
                        id="certificateNo" value="{{ $edu->certificateNo }}" disabled>
                </div>

                <div class="col-md-6 my-2">
                    <label for="institutionName"><span class="en">Institution Name</span><span
                            class="mm">တက္ကသိုလ်/အဖွဲ့အစည်းအမည်</span></label>
                    <input type="text" name="institutionName{{ $i }}" id="institutionName_0"
                        class="form-control mt-2" value="{{ $edu->InstitutionName }}" disabled>
                </div>

                <div class="col-md-6 my-2">
                    <label for="courseStartDate"><span class="en">Start Date</span><span
                            class="mm">စရက်</span></label>
                    <input type="text" class="form-control mt-2" name="courseStartDate{{ $i }}"
                        id="courseStartDate_0" value="{{ $edu->StartDate }}" disabled>
                </div>

                <div class="col-md-6 my-2">
                    <label for="courseEndDate"><span class="en">End Date</span><span
                            class="mm">ပြီးဆုံးရက် </span></label>
                    <input type="text" class="form-control mt-2" name="courseEndDate{{ $i }}"
                        id="courseEndDate_0" value="{{ $edu->EndDate }}" disabled>
                </div>

            </div>

            <hr>
            @php
                $i++;
            @endphp
        @endforeach
        <h4><span class="en">Labour's Attachment</span><span class="mm">ဝန်ထမ်း၏ပူးတွဲဖိုင်များ</span></h4>
        <div class="row mt-5 pb-4">
            <div class="col-6 mt-3 pb-5 border-bottom">
                <div class="row">
                    <div class="col-8">
                        <label for=""><span class="en">Passport Copy</span><span class="mm">နိုင်ငံကူးလက်မှတ်
                        မိတ္တူ</span></label>
                    </div>
                    @if($applicant->PassportCopyAttach)
                        <div class="col-4">
                            <a href="{{ route('file', $applicant->PassportCopyAttach) }}" class="btn btn-sm btn-info">View</a>
                        </div>
                    @else
                        <div class="text-danger">
                            No Attachment
                        </div>
                    @endif
                </div>
            </div>

            <div class="col-6 mt-3 pb-5 border-bottom">
                <div class="row">
                    <div class="col-8">
                        <label for=""><span class="en">Degree or Certificate</span><span class="mm">ဘွဲ့
                        သို့မဟုတ် လက်မှတ်</span></label>
                    </div>
                    @if($applicant->CertificateAttach)
                        <div class="col-4">
                            <a href="{{ route('file', $applicant->CertificateAttach) }}" class="btn btn-sm btn-info">View</a>
                        </div>
                    @else
                        <div class="text-danger">
                            No Attachment
                        </div>
                    @endif
                </div>
            </div>

            <div class="col-6 mt-3 pb-5 border-bottom">
                <div class="row">
                    <div class="col-8">
                        <label for=""><span class="en">Notry of Degree or Certificate</span><span
                        class="mm">နိုတြီ (ဘွဲ့ သို့မဟုတ် လက်မှတ်)</span></label>
                    </div>
                    @if($applicant->NotryAttach)
                        <div class="col-4">
                            <a href="{{ route('file', $applicant->NotryAttach) }} " class="btn btn-sm btn-info">View</a>
                        </div>
                    @else
                        <div class="text-danger">
                            No Attachment
                        </div>
                    @endif
                </div>
            </div>

            <div class="col-6 mt-3 pb-5 border-bottom">
                <div class="row">
                    <div class="col-8">
                        <label for=""><span class="en">Labour's Photo</span><span
                        class="mm">ဝန်ထမ်းဓာတ်ပုံ</span></label>
                    </div>
                    @if($applicant->LabourPhotoAttach)
                        <div class="col-4">
                            <a href="{{ route('file', $applicant->LabourPhotoAttach) }}" class="btn btn-sm btn-info">View</a>
                        </div>
                    @else
                        <div class="text-danger">
                            No Attachment
                        </div>
                    @endif
                </div>
            </div>

            <div class="col-6 mt-3 pb-5 border-bottom">
                <div class="row">
                    <div class="col-8">
                        <label for=""><span class="en">Employee Contract</span><span
                        class="mm">အလုပ်ခန့်ထားမှုဆိုင်ရာသဘောတူစာချုပ်(EC စာချုပ်)</span></label>
                    </div>
                    @if($applicant->CompanyAgreementAttach)
                        <div class="col-4">
                            <a href="{{ route('file', $applicant->CompanyAgreementAttach) }} " class="btn btn-sm btn-info">View</a>
                        </div>
                    @else
                        <div class="text-danger">
                            No Attachment
                        </div>
                    @endif
                </div>
            </div>

            <div class="col-6 mt-3 pb-5 border-bottom">
                <div class="row">
                    <div class="col-8">
                        <label for=""><span class="en">Pledge of Allegiance</span><span
                        class="mm">ကတိဝန်ခံချက် (အမည်မည်းစာရင်းနှင့်နိုင်ငံရေးကင်းရှင်းကြောင်း)</span></label>
                    </div>
                    @if($applicant->PledgeAllegianceAttach)
                        <div class="col-4">
                            <a href="{{ route('file', $applicant->PledgeAllegianceAttach) }}" class="btn btn-sm btn-info">View</a>
                        </div>
                    @else
                        <div class="text-danger">
                            No Attachment
                        </div>
                    @endif
                </div>
            </div>

            <div class="col-6 mt-3 pb-5 border-bottom">
                <div class="row">
                    <div class="col-8">
                        <label for=""><span class="en">Tax returns (or) Audit reports (or) Proof of prior income tax payment </span><span
                        class="mm">အခွန်ကင်းရှင်းကြောင်းအထောက်အထား (သို့) စာရင်းစစ်အစီရင်ခံစာ (သို့) ကြိုတင်ဝင်‌‌ငွေခွန် ထမ်းဆောင်ထားသည့် အထောက်အထား </span></label>
                    </div>
                    @if($applicant->TaxReturnsAttach)
                        <div class="col-4">
                            <a href="{{ route('file', $applicant->TaxReturnsAttach) }} " class="btn btn-sm btn-info">View</a>
                        </div>
                    @else
                        <div class="text-danger">
                            No Attachment
                        </div>
                    @endif
                </div>
            </div>

            <div class="col-6 mt-3 pb-5 border-bottom">
                <div class="row">
                    <div class="col-8">
                        <label for=""><span class="en">Last Quarterly Report</span><span
                        class="mm">နောက်ဆုံးတင်ပြခဲ့သည့် သုံးလပတ်အစီရင်ခံစာ</span></label>
                    </div>
                    @if($applicant->LastQuarterlyReportAttach)
                        <div class="col-4">
                            <a href="{{ route('file', $applicant->LastQuarterlyReportAttach) }}" class="btn btn-sm btn-info">View</a>
                        </div>
                    @else
                        <div class="text-danger">
                            No Attachment
                        </div>
                    @endif
                </div>
            </div>

            <div class="col-6 mt-3 pb-5 border-bottom">
                <div class="row">
                    <div class="col-8">
                        <label for=""><span class="en">CV Form </span><span
                        class="mm">ကိုယ်ရေးအချက်အလက်အကျဉ်း</span></label>
                    </div>
                    @if($applicant->cvFormAtt)
                        <div class="col-4">
                            <a href="{{ route('file', $applicant->cvFormAtt) }} " class="btn btn-sm btn-info">View</a>
                        </div>
                    @else
                        <div class="text-danger">
                            No Attachment
                        </div>
                    @endif
                </div>
            </div>

            <div class="col-6 mt-3 pb-5 border-bottom">
                <div class="row">
                    <div class="col-8">
                         <label for=""><span class="en">Company Extract Attachment</span><span
                        class="mm">ကုမ္ပဏီ အချက်အလက် အကျဉ်းချုပ်</span></label>
                    </div>
                    @if($applicant->CompanyExtractAttach)
                        <div class="col-4">
                            <a href="{{ route('file', $applicant->CompanyExtractAttach) }}" class="btn btn-sm btn-info">View</a>
                        </div>
                    @else
                        <div class="text-danger">
                            No Attachment
                        </div>
                    @endif
                </div>
            </div>

            <div class="col-6 mt-3 pb-5 border-bottom">
                <div class="row">
                    <div class="col-8">
                        <label for=""><span class="en">Receipt </span><span
                        class="mm">ငွေသွင်းချလန်</span></label>
                    </div>
                    @if($applicant->receipt)
                        <div class="col-4">
                        <a href="{{ route('file', $applicant->receipt) }} " class="btn btn-sm btn-info">View</a>
                        </div>
                    @else
                        <div class="text-danger">
                            No Attachment
                        </div>
                    @endif
                </div>
            </div>

            @if ($applicant->other_attachment)
                @foreach ($applicant->other_attachment as $add)
                    <div class="col-6 mt-3 pb-5 border-bottom">
                        <div class="row">
                            <div class="col-md-8 mt-4">
                                {{ $add->title }}
                            </div>

                            <div class="col-md-4 mt-4">
                                <a href="{{ route('file', $add->attachment) }}" class="btn btn-sm btn-info">View</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            @endif
        </div>
        <div style="float:right;" class="my-5">
            <a href="{{ url()->previous() }}" class="btn btn-danger">Back</a>
        </div>


    </div>
@endsection

@section('scripts')
    <script src="{{ mix('js/customJSFiles/admins/admins.js') }}"></script>
@endsection
