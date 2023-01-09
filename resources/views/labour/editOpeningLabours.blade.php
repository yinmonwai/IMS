@extends('layouts.customLayout')


@section('navbar')
    <x-navbar />
@endsection


@section('content')
    <div class="container">
        <h2 class="mb-4">Labour Form</h2>
        <form method="POST" action="{{ route('applyOpeningLabour.update', $appointLabourOpening->id) }}"
            enctype="multipart/form-data">
            @csrf

            <div class="row mt-3">
                <!-- name -->

                <div class="col-md-6">
                    <label for="name"><span class="eng">Name</span><span class="mm">နာမည်</span></label>
                    <input type="text" class="form-control" placeholder="Name" id="name" name="name"
                        value="{{ $appointLabourOpening->LabourName }}">
                </div>
                <div class="col-md-6">
                    <label for="phoneNo"><span class="eng">Phone No</span><span
                            class="mm">ဖုန်းနံပါတ်</span></label>
                    <input type="text" class="form-control" placeholder="Phone No" id="phoneNo" name="phone"
                        value="{{ $appointLabourOpening->phone }}">
                </div>

            </div>

            <div class="row mt-3">
                <!-- Phone No -->
                <div class="col-md-6">
                    <label for="emailAddress"><span class="eng">Email Address</span><span
                            class="mm">အီးမေးလ်လိပ်စာ</span></label>
                    <input type="email" class="form-control" placeholder="Email Address" id="emailAddress" name="email"
                        value="{{ $appointLabourOpening->email }}">
                </div>

                <!-- Email Address -->
                <div class="col-md-6">
                    <label for="passportNo"><span class="eng">Passport No</span><span
                            class="mm">နိုင်ငံကူးလက်မှတ်အမှတ်</span></label>
                    <input type="text" class="form-control" placeholder="Passport No" id="passportNo" name="passportNo"
                        value="{{ $appointLabourOpening->PassportNo }}">
                </div>
            </div>

            <div class="row mt-3">
                <!-- Passport No -->
                <div class="col-md-6">
                    <label for="nationality"><span class="eng">Nationality</span><span
                            class="mm">နိုင်ငံသား</span></label>
                    <select class="form-control" name="nationality_id" id="nationality">
                        <option value="">Choose</option>
                        @foreach ($nationalities as $n)
                            <option value="{{ $n->id }}"
                                {{ $n->NationalityName == $appointLabourOpening->nationality->NationalityName ? 'selected' : '' }}>
                                {{ $n->NationalityName }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Nationality -->
                <div class="col-md-6">
                    <label for="arrivalDate"><span class="eng">Arrival Date</span><span
                            class="mm">မြန်မာနိုင်ငံသို့ရောက်ရှိသည့်နေ့</span></label>
                    <input type="date" class="form-control" placeholder="Arrival Date" id="arrivalDate"
                        name="arrivalDate" value="{{ $appointLabourOpening->ArrivalDate }}">
                </div>
            </div>

            <div class="row mt-3">
                <!-- Date of Birth -->
                <div class="col-md-6">
                    <label for="dateOfBirth"><span class="eng">Date of Birth</span><span class="mm">မွေးသက္ကရာဇ်
                            (လရက်နှစ်) </span></label>
                    <input type="date" class="form-control" placeholder="Date of Birth" id="dateOfBirth"
                        name="dateOfBirth" value="{{ $appointLabourOpening->DateOfBirth }}">
                </div>

                <!-- Gender -->
                <div class="col-md-6">
                    <label for="gender"><span class="eng">Gender</span><span class="mm">ကျား/မ</span></label>
                    <select id="gender" class="form-control" name="gender" id="gender">
                        <option value="">Choose</option>
                        <option value="0" {{ $appointLabourOpening->gender == '0' ? 'selected' : '' }}>Male</option>
                        <option value="1" {{ $appointLabourOpening->gender == '1' ? 'selected' : '' }}>Female</option>
                    </select>
                </div>
            </div>

            <div class="row mt-3">
                <!-- Marital Status -->
                <div class="col-md-3">
                    <label for="maritalStatus"><span class="eng">Marital Status</span><span class="mm">အိမ်ထောင်
                            ရှိ/မရှိ</span></label>
                    <select name="maritalStatus" id="maritalStatus" class="form-control">
                        <option value="">Choose</option>
                        <option value="0" {{ $appointLabourOpening->MartialStatus == '0' ? 'selected' : '' }}>Married
                        </option>
                        <option value="1" {{ $appointLabourOpening->MartialStatus == '1' ? 'selected' : '' }}>
                            Unmarried
                        </option>
                        <option value="2" {{ $appointLabourOpening->MartialStatus == '2' ? 'selected' : '' }}>
                            Divorced
                        </option>
                    </select>
                </div>

                <!-- Country of Passport Issue Date -->
                <div class="col-md-3">
                    <label for="issueDate"><span class="eng">Country of Passport Issue</span><span
                            class="mm">နိုင်ငံကူးလက်မှတ်ထုတ်ပေးသည့်နိုင်ငံ</span></label>
                    <select class="form-control" name="country_id">
                        <option value="">Choose</option>
                        @foreach ($countries as $c)
                            <option value="{{ $c->id }}"
                                {{ $appointLabourOpening->country->id == $c->id ? 'selected' : '' }}>{{ $c->CountryName }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="issueDate"><span class="eng">Issue/Date</span><span
                            class="mm">နိုင်ငံကူးလက်မှတ်ထုတ်ပေးသည့်ရက်စွဲ</span></label>
                    <input type="date" class="form-control" placeholder="Country of Passport Issue/Date"
                        name="issueDate" id="issueDate" value="{{ $appointLabourOpening->PassportIssueDate }}">
                </div>
                <div class="col-md-3">
                    <label for="issueDate"><span class="eng">Passport Expire Date</span><span
                            class="mm">နိုင်ငံကူးလက်မှတ်သက်တမ်းကုန်ဆုံးမည့်နေ့ရက်</span></label>
                    <input type="date" class="form-control" placeholder="Password Expire Date"
                        name="passportExpireDate" id="issueDate"
                        value="{{ $appointLabourOpening->PassportExpireDate }}">
                </div>
            </div>

            <div class="row mt-3">
                <!-- Stay Expire Date -->
                <div class="col-md-4">
                    <label for="stayExpireDate"><span class="eng">Stay Expire Date</span><span
                            class="mm">နေထိုင်ခွင့်သက်တမ်းကုန်ဆုံးရက်</span></label>
                    <input type="date" class="form-control" name="stayExpireDate" id="stayExpireDate"
                        value="{{ $appointLabourOpening->StayExpireDate }}">
                </div>
                <!-- Stay Extention Time -->
                <div class="col-md-4">
                    <label for="stayExtentionTime"><span class="eng">Stay Extention Time</span><span
                            class="mm">နေထိုင်ခွင့်သက်တမ်းတိုးအကြိမ်ရေ</span></label>
                    <input type="text" class="form-control" name="stayExtentionTime" id="stayExtentionTime"
                        value="{{ $appointLabourOpening->StayExtensionTime }}">
                </div>
                <div class="col-md-4">
                    <label for="stayExtentionTime"><span class="eng">Current Salary</span><span
                            class="mm">လက်ရှိလစာ</span></label>
                    <div class="row">
                        <div class="col-9">
                            <input type="number" class="form-control"
                                name="currentSalary"value="{{ $appointLabourOpening->CurrentSalary }}">
                        </div>
                        <div class="col-3">
                            <span>
                                <select class="form-control text-center" name="currency_id">
                                    <option value="1"
                                        {{ $appointLabourOpening->currency_id == '1' ? 'selected' : '' }}>$</option>
                                    <option value="2"
                                        {{ $appointLabourOpening->currency_id == '2' ? 'selected' : '' }}>MMK</option>
                                </select>
                            </span>
                        </div>
                    </div>


                </div>
            </div>

            <div class="row mt-3">
                <!-- Work Duration(Form) -->
                <div class="col-md-6">
                    <label for="workDurationFrom"><span class="eng">Work Duration(From)</span><span
                            class="mm">အလုပ်လုပ်ကိုင်မည့်ကာလ(မှ)</span></label>
                    <input type="date" class="form-control" name="startWorkingDate" id="workDurationFrom"
                        value="{{ $appointLabourOpening->StartWorkingDate }}">
                </div>

                <!-- Work Duration(To) -->
                <div class="col-md-6">
                    <label for="workDurationTo"><span class="eng">Work Duration(To)</span><span
                            class="mm">အလုပ်လုပ်ကိုင်မည့်ကာလ(အထိ)</span></label>
                    <input type="date" class="form-control" name="endWorkingDate" id="workDurationTo"
                        value="{{ $appointLabourOpening->EndWorkingDate }}">
                </div>
            </div>

            <div class="row mt-3">
                <!-- Employee Position -->
                <div class="col-md-6">
                    <label for="employeePositon"><span class="eng">Labour Position</span><span
                            class="mm">ဝန်ထမ်းရာထူး</span></label>
                    <select class="form-control" name="position_id" id="position">
                        <option value="">Choose</option>
                        @foreach ($positions as $p)
                            <option value="{{ $p->id }}"
                                {{ $appointLabourOpening->position->PositionName == $p->PositionName ? 'selected' : '' }}>
                                {{ $p->PositionName }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Occupation -->
                <div class="col-md-6">
                    <label for="occupation"><span class="eng">Occupation</span><span
                            class="mm">အလုပ်အကိုင်</span></label>
                    <input type="text" class="form-control" name="occupation" id="occupation"
                        value="{{ $appointLabourOpening->occupation }}">
                </div>
            </div>
            <div class="row mt-3">
                <!-- Comission Approval Letter No. -->
                <div class="col-md-6">
                    <label for="previousSalary"><span class="eng">Comission Approval Letter No.</span><span
                            class="mm">လစာ</span></label>
                    <input type="text" class="form-control" name="approveLetterNo"
                        value="{{ $appointLabourOpening->ApproveLetterNo }}">
                </div>
                <div class="col-md-6">
                    <!-- Commision Approval Date -->
                    <label for="previousTerm"><span class="eng">Comission Approval Date</span><span
                            class="mm">ကာလ</span></label>
                    <input type="date" class="form-control" name="approveDate"
                        value="{{ $appointLabourOpening->ApproveDate }}">
                </div>
            </div>

            <div class="row mt-3">
                <!-- >Worked in Myanmar before -->
                <label class="mb-2"><span class="eng">Worked In Myanmar Before?</span><span
                        class="mm">မြန်မာနိုင်ငံတွင်းအလုပ်လုပ်ကိုင်ခဲ့ဖူးခြင်း ရှိ/မရှိ ?</span></label>
                <div class="form-check mt-3">
                    <input class="form-check-input" value="1" type="radio" name="workInMyanmar" id="yes"
                        {{ $appointLabourOpening->workInMyanmar == '1' ? 'checked' : '' }}>
                    <label class="form-check-label" for="yes">
                        Yes
                    </label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" value="0" type="radio" name="workInMyanmar" id="no"
                        {{ $appointLabourOpening->workInMyanmar == '0' ? 'checked' : '' }}>
                    <label class="form-check-label" for="no">
                        No
                    </label>
                </div>
            </div>
            <div id="ifyes" style="display: {{ $appointLabourOpening->workInMyanmar == '0' ? 'none' : '' }};">
                <div class="row mt-3">
                    <!-- nameOfPreviousCompany -->
                    <div class="col-md-6">
                        <label for="nameOfPreviousCompany"><span class="eng">Name of Previous Company</span><span
                                class="mm">ယခင်ကုမ္ပဏီအမည်</span></label>
                        <input type="text" class="form-control" name="previousCompanyName" id="nameOfPreviousCompany"
                            value="{{ $appointLabourOpening->PreviousCompanyName }}">
                    </div>
                    <div class="col-md-6">
                        <label for="previousPosition"><span class="eng">Position</span><span
                                class="mm">ရာထူး</span></label>
                        <select class="form-control" name="previous_position_id" id="position">
                            <option value="">Choose</option>
                            @foreach ($positions as $p)
                                <option value="{{ $p->id }}"
                                    {{ $appointLabourOpening->position->id == $p->id ? 'selected' : '' }}>
                                    {{ $p->PositionName }}</option>
                            @endforeach
                            <option value="0">Other</option>
                        </select>
                    </div>
                </div>

                <div class="row mt-3">
                    <!-- previousSalary -->
                    <div class="col-md-6">
                        <label for="previousSalary"><span class="eng">Salary/Wage</span><span
                                class="mm">လစာ</span></label>
                        <input type="text" class="form-control" name="previousSalary" id="previousSalary"
                            value="{{ $appointLabourOpening->salary }}">
                    </div>
                    <div class="col-md-6">
                        <!-- previousTerm -->
                        <label for="previousTerm"><span class="eng">Term</span><span class="mm">ကာလ</span></label>
                        <input type="text" class="form-control" name="workDuration" id="previousTerm"
                            value="{{ $appointLabourOpening->WorkDuration }}">
                    </div>
                </div>
            </div>
            <hr>

            <h4 style="text-align: center;"><span class="eng">Employee's Education (only higher education certificates
                    or degree or diploma) </span><span class="mm">ဝန်ထမ်းပညာရေး (အထက်တန်းပညာရေးလက်မှတ်များ သို့မဟုတ်
                    ဘွဲ့ သို့မဟုတ် ဒီပလိုမာများ)</span>
            </h4>

            @php
                $i = 0;
            @endphp
            @foreach ($appointLabourOpening->appointed_education as $edu)
                <div class="row mt-5" id="dynamicForm">
                    <div class="col-md-12">
                        <label for="courseName"><span class="eng">Course Name</span><span
                                class="mm">သင်တန်းအမည်</span></label>
                        <input type="text" class="form-control" name="courseName{{ $i }}"
                            id="courseName_0" value="{{ $edu->CourseName }}">
                    </div>

                    <div class="col-md-12 mt-3">
                        <label for="institutionName"><span class="eng">Institution Name</span><span
                                class="mm">အဖွဲ့အစည်းအမည်</span></label>
                        <input type="text" name="institutionName{{ $i }}" id="institutionName_0"
                            class="form-control" value="{{ $edu->InstitutionName }}">
                    </div>

                    <div class="col-md-6 mt-3">
                        <label for="courseStartDate"><span class="eng">Start Date</span><span
                                class="mm">စရက်</span></label>
                        <input type="date" class="form-control" name="courseStartDate{{ $i }}"
                            id="courseStartDate_0" value="{{ $edu->StartDate }}">
                    </div>

                    <div class="col-md-6 mt-3">
                        <label for="courseEndDate"><span class="eng">End Date</span><span
                                class="mm">ဆုံးရက်</span></label>
                        <input type="date" class="form-control" name="courseEndDate{{ $i }}"
                            id="courseEndDate_0" value="{{ $edu->EndDate }}">
                    </div>

                    <div class="row mt-3">
                        <label for="institutionAddress"><span class="eng">Institution Address</span><span
                                class="mm">အဖွဲ့အစည်းလိပ်စာ</span></label>
                        <textarea name="institutionAddress{{ $i }}" id="institutionAddress_0" class="form-control m-3">{{ $edu->Address }}</textarea>
                    </div>
                </div>
                <div class="row mt-3 justify-content-end">
                    <button type="button" data-id="{{ $i }}" style="width: 200px;"
                        class="btn btn-danger remove">Delete</button></td>
                    </tr>
                </div>
                <hr>
                @php
                    $i++;
                @endphp
            @endforeach
            <input type="hidden" name="eduLength" value="{{ $i }}">

            <div class="row justify-content-center">
                <button type="button" class="btn btn-success" style="width: 200px;" name="add" id="add">+
                    Add More Education</button>
            </div>
            <hr>

            <h4><span class="eng">Labour's Attachment</span><span class="mm">ဝန်ထမ်း၏ပူးတွဲဖိုင်များ</span></h4>
            <div class="row mt-5">
                <div class="col-md-3">
                    <label for=""><span class="eng">Passport Copy</span><span class="mm">နိုင်ငံကူးလက်မှတ်
                            မိတ္တူ</span></label>
                </div>
                <div class="col-md-3">
                    <a href="{{ URL::to($appointLabourOpening->PassportCopyAttach) }}"
                        class="btn btn-sm btn-info">View</a>
                </div>
                <div class="col-md-3">
                    <label for=""><span class="eng">Degree or Certificate</span><span class="mm">ဘွဲ့
                            သို့မဟုတ် လက်မှတ်</span></label>
                </div>
                <div class="col-md-3">
                    <a href="{{ URL::to($appointLabourOpening->CertificateAttach) }}"
                        class="btn btn-sm btn-info">View</a>
                </div>
            </div>
            <hr>
            <div class="row mt-5">
                <div class="col-md-3">
                    <label for=""><span class="eng">Commision Permit</span><span
                            class="mm">ကော်မရှင်ခွင့်ပြုမိန့်</span></label>
                </div>
                <div class="col-md-3">
                    <a href="{{ URL::to($appointLabourOpening->PermitAttach) }}" class="btn btn-sm btn-info">View</a>
                </div>
                <div class="col-md-3">
                    <label for=""><span class="eng">Air Ticket</span><span
                            class="mm">လေယာဉ်လက်မှတ်</span></label>
                </div>
                <div class="col-md-3">
                    <a href="{{ URL::to($appointLabourOpening->AirTicketAttach) }}" class="btn btn-sm btn-info">View</a>
                </div>
            </div>
            <hr>
            <div class="row mt-5">
                <div class="col-md-3">
                    <label for=""><span class="eng">Labour's Photo</span><span
                            class="mm">ဝန်ထမ်းဓာတ်ပုံ</span></label>
                </div>
                <div class="col-md-3">
                    <a href="{{ URL::to($appointLabourOpening->LabourPhotoAttach) }}"
                        class="btn btn-sm btn-info">View</a>
                </div>
                <div class="col-md-3">
                    <label for=""><span class="eng">Labour's Signature</span><span
                            class="mm">ဝန်ထမ်းလက်မှတ်</span></label>
                </div>
                <div class="col-md-3">
                    <a href="{{ URL::to($appointLabourOpening->LabourSignAttach) }}" class="btn btn-sm btn-info">View</a>
                </div>
            </div>
            <hr class="mb-5">


            <p style="color:red;"><b>***</b><span class="eng">If you want to update your current attached files, Please
                    reupload.. </span><span class="mm">လက်ရှိ ပူးတွဲပါဖိုင်များကို အပ်ဒိတ်လုပ်လိုပါက ကျေးဇူးပြု၍
                    ပြန်တင်ပါ။</span></p>
            <div class="row">
                <div class="col-md-6">
                    <label for=""><span class="eng">Passport Copy</span><span class="mm">နိုင်ငံကူးလက်မှတ်
                            မိတ္တူ</span></label>
                    <input type="file" class="form-control" name="passport_attach" id="">
                    <input type="hidden" name="old_att1" value="{{ $appointLabourOpening->PassportCopyAttach }}">
                </div>
                <div class="col-md-6">
                    <label for=""><span class="eng">Degree or Certificate</span><span class="mm">ဘွဲ့
                            သို့မဟုတ် လက်မှတ်</span></label>
                    <input type="file" name="certificate_attach" id="" class="form-control">
                    <input type="hidden" name="old_att2" value="{{ $appointLabourOpening->CertificateAttach }}">
                </div>
            </div>

            <div class="row mt-3">
                <div class="col-md-6">
                    <label for=""><span class="eng">Commision Permit</span><span
                            class="mm">ကော်မရှင်ခွင့်ပြုမိန့်</span></label>
                    <input type="file" name="permit_attach" id="" class="form-control">
                    <input type="hidden" name="old_att3" value="{{ $appointLabourOpening->PermitAttach }}">
                </div>
                <div class="col-md-6">
                    <label for=""><span class="eng">Air Ticket</span><span
                            class="mm">လေယာဉ်လက်မှတ်</span></label>
                    <input type="file" name="airTicket_attach" id="" class="form-control">
                    <input type="hidden" name="old_att4" value="{{ $appointLabourOpening->AirTicketAttach }}">
                </div>
            </div>

            <div class="row mt-3">
                <div class="col-md-6">
                    <label for=""><span class="eng">Labour's Photo</span><span
                            class="mm">ဝန်ထမ်းဓာတ်ပုံ</span></label>
                    <input type="file" class="form-control" name="labourPhoto_attach" id="">
                    <input type="hidden" name="old_att5" value="{{ $appointLabourOpening->LabourPhotoAttach }}">
                </div>
                <div class="col-md-6">
                    <label for=""><span class="eng">Labour's Signature</span><span
                            class="mm">ဝန်ထမ်းလက်မှတ်</span></label>
                    <input type="file" class="form-control" name="labourSign_attach" id="">
                    <input type="hidden" name="old_att6" value="{{ $appointLabourOpening->LabourSignAttach }}">
                </div>
            </div>

            <div style="float:right;" class="my-5">
                <button type="submit" class="btn btn-primary">Update</button>
                <a href="{{ route('applyOpeningLabour') }}" class="btn btn-danger">Back</a>
            </div>

        </form>
    </div>
@endsection

@section('scripts')
    <script src="{{ asset('js/customJSFiles/employees/employeeForm.js') }}"></script>
@endsection
