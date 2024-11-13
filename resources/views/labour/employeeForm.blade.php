@php
    $isEdit = Request::route()->getName() === 'applyLabour.edit' || Request::route()->getName() === 'applyOpeningLabour.edit' || Request::route()->getName() === 'labourSendBack.edit';
    $isOpening = Request::route()->getName() === 'applyNewOpeningLabours' || Request::route()->getName() === 'applyOpeningLabour.edit';
    $isSendBack = Request::route()->getName() === 'labourSendBack.edit';

    $postURL = route('applyNewLabours.storeDraft');
    if ($isEdit && !$isOpening) {
        $postURL = route('applyLabour.update', $detail->id);
    }
    if ($isOpening) {
        $postURL = route('applyNewOpeningLabours.store');
    }
    if ($isEdit && $isOpening) {
        $postURL = route('applyOpeningLabour.update', $detail->id);
    }
    if ($isSendBack) {
        $postURL = route('labourSendBack.update', $detail->id);
    }

    $employeeName = $isEdit ? $detail->LabourName : '';
    $phoneNumber = $isEdit ? $detail->phone : '';
    $email = $isEdit ? $detail->email : '';
    $passportNo = $isEdit ? $detail->PassportNo : '';
    $visa_type = $isEdit ? $detail->visa_type : '';
    $nationality = $isEdit ? $detail->nationality->NationalityName : '';
    $arrivalDate = $isEdit ? $detail->ArrivalDate : '';
    $dateOfBirth = $isEdit ? $detail->DateOfBirth : '';
    $gender = $isEdit ? $detail->gender : '';
    $maritalStatus = $isEdit ? $detail->MaritalStatus : '';
    $countryID = $isEdit ? $detail->country->id : '';
    $passportIssueDate = $isEdit ? $detail->PassportIssueDate : '';
    $passportExpireDate = $isEdit ? $detail->PassportExpireDate : '';
    $stayExpireDate = $isEdit ? $detail->StayExpireDate : '';
    $stayExtensionTime = $isEdit ? $detail->StayExtensionTime : '';
    $entry = $isEdit ? $detail->entry : '';

    $position_detail = $isEdit ? $detail->position_detail : '';
    $currentSalary = $isEdit ? $detail->CurrentSalary : '';
    $currencyID = $isEdit ? $detail->currency_id : '';
    $previous_currencyID = $isEdit ? $detail->previous_currency_id : '';

    $foreignAddress = $isEdit ? $detail->ForeignAddress : '';
    $localAddress = $isEdit ? $detail->LocalAddress : '';

    $startWorkingDate = $isEdit ? $detail->StartWorkingDate : '';
    $endWorkingDate = $isEdit ? $detail->EndWorkingDate : '';
    $working_year = $isEdit ? $detail->working_year : '';
    $working_month = $isEdit ? $detail->working_month : '';
    $positionName = $isEdit ? $detail->position->PositionName : '';
    $occupation = $isEdit ? $detail->occupation : '';

    $comissionApprovalLetterNo = $isEdit && $isOpening ? $detail->ApproveLetterNo : '';
    $comissionApprovalDate = $isEdit && $isOpening ? $detail->ApproveDate : '';

    $workInMyanmar = $isEdit ? $detail->workInMyanmar : '';
    $previousCompanyName = $isEdit && $workInMyanmar === '1' ? $detail->PreviousCompanyName : '';
    $positionID = $isEdit && $workInMyanmar === '1' ? $detail->position->id : '';
    $previousSalary = $isEdit && $workInMyanmar === '1' ? $detail->salary : '';
    $previousTerm = $isEdit && $workInMyanmar === '1' ? $detail->WorkDuration : '';
    $permitNo = $isEdit && $workInMyanmar === '1' ? $detail->PermitNo : '';
    $permitDate = $isEdit && $workInMyanmar === '1' ? $detail->PermitDate : '';

    $workPermitId = $isEdit && $isOpening ? $detail->stay_extension->id : '';

    $graduated = $isEdit ? $detail->Graduated : '';

    $stayDuration = $isEdit ? $detail->stay_duration : '';

    if ($isOpening) {
        $educationLength = $isEdit ? count($detail->appointed_education) : 1;
        $educations = $isEdit ? $detail->appointed_education : [];
    } elseif ($isSendBack) {
        $educationLength = count($detail->education);
        $educations = $detail->education;
    } else {
        $educationLength = $isEdit ? count($detail->education_drafts) : 1;
        $educations = $isEdit ? $detail->education_drafts : [];
    }

    $passportCopyAttach = $isEdit ? $detail->PassportCopyAttach : '';
    $degreeCertificateAttach = $isEdit ? $detail->CertificateAttach : '';
    $notryAttach = $isEdit ? $detail->NotryAttach : '';
    $labourPhotoAttach = $isEdit ? $detail->LabourPhotoAttach : '';
    $companyAgreementAttach = $isEdit ? $detail->CompanyAgreementAttach : '';
    $pledgeAllegianceAttach = $isEdit ? $detail->PledgeAllegianceAttach : '';
    $taxReturnAttach = $isEdit ? $detail->TaxReturnsAttach : '';
    $form12aAttach = $isEdit ? ($detail->form_12a ? $detail->form_12a : '') : '';
    // $lastQuarterlyReportAttach = $isEdit ? $detail->LastQuarterlyReportAttach : '';
    // $companyExtractAttach = $isEdit ? $detail->CompanyExtractAttach : '';
    $cvFormAttach = $isEdit ? $detail->cvFormAtt : '';
    $permitAttach = $isEdit ? $detail->MICPermitAttach : '';
    $resignAttach = $isEdit ? $detail->CompanyResignAttach : '';
    $detaildraft = null;


@endphp


@extends('layouts.customLayout')

@section('navbar')
    <x-navbar />
@endsection


@section('content')
    <div class="container mb-5">

        @if ($isOpening)
            <h2 class="mb-5">Appointed Labour</h2>
        @else
            <h4 class="mb-5 fw-bold text-secondary">
                <span class="en">Curriculum Vitae for Employee</span>
                <span class="mm">လျှောက်ထားသည့်နိုင်ငံခြားသား၏ အချက်အလက်များ</span>
            </h4>
        @endif
        @if ($detaildraft)
            <input type="hidden" class="oldpass" value="{{json_encode($detaildraft)}}">
        @endif
        <input type="hidden" id="apply_date" value="{{$isEdit ? json_encode($detail->created_at->toISOString()) : null}}">
        @error('passportNo')
            <div class="alert alert-danger">{{ $message }}</div>
        @enderror
        <span id="applyAlert" class="d-none text-danger"> ** ယခုလျှောက်ထားသူသည် လျှောက်ထားဆဲဖြစ်နေပါသဖြင့်
            ထပ်မံလျှောက်ထား၍မရပါ။ **</span>
        <form id="employee-form" class="pb-5" method="POST" action="{{ $postURL }}" enctype="multipart/form-data">
            @csrf
            @if ($errors->any())
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-triangle"></i> <!-- Font Awesome exclamation triangle icon -->
                    <ul class="list-unstyled">
                        @foreach ($errors->all() as $error)
                            <li><i class="fas fa-caret-right"></i> {{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <div id="error-messages" class="text-danger mt-3"></div>

            {{-- Name and Phone Input Fields --}}
            <x-employee.employee-form-input-fields-layout>
                {{-- <x-employee.employee-form-input-field labelEng="Name" labelMM="နာမည်" type="text" id="name" name="name" :value="$employeeName" /> --}}
                <div class="col-md-6">
                    <label class="required" for="name"><span class="en">Name </span><span class="mm">နာမည် </span></label>
                    <input type="text" class="form-control mt-2" id="name" name="name"
                        value="{{ $employeeName }}" onchange="checkApplicant('name', 'dateOfBirth', 'passportNo')" required>
                </div>
                <x-employee.employee-form-input-field labelEng="Phone No. " labelMM="ဖုန်းနံပါတ် " type="tel"
                    id="phoneNo" name="phone" :value="$phoneNumber" />
            </x-employee.employee-form-input-fields-layout>


            {{-- Email and Passport No. --}}
            <x-employee.employee-form-input-fields-layout>
                <x-employee.employee-form-input-field labelEng="Email" labelMM="အီးမေးလ်" type="email" id="email"
                    name="email" :value="$email" />
                {{-- <x-employee.employee-form-input-field labelEng="Passport No." labelMM="နိုင်ငံကူးလက်မှတ်အမှတ်" type="text" id="passportNo" name="passportNo" :value="$passportNo" /> --}}
                <div class="col-md-3">
                    <label class="required" for="passportNo"><span class="en">Passport No </span><span
                            class="mm">နိုင်ငံကူးလက်မှတ်အမှတ် </span></label>
                    <input type="hidden" value="{{$passportNo}}" id="previouspassport">
                    <input type="text" class="form-control mt-2" id="passportNo" name="passportNo"
                        value="{{ $passportNo }}" onchange="checkApplicant('name', 'dateOfBirth', 'passportNo')" required>
                    <div class="alert alert-danger d-none" id="passportunique">Passport Already Exists!</div>
                </div>
                <div class="col-md-3">
                    <label class="required" for="visa_type"><span class="en">Type of Visa</span><span
                            class="mm">ဗီဇာအမျိုးအစား</span></label>
                    <input type="text" class="form-control mt-2" id="visa_type" name="visa_type"
                        value="{{ $visa_type }}" required>
                </div>
            </x-employee.employee-form-input-fields-layout>

            @if ($isOpening)
                {{-- Date of Birth and Gender Select --}}
                <x-employee.employee-form-input-fields-layout>
                    <x-employee.employee-form-input-field labelEng="Date of Birth" labelMM="မွေးသက္ကရာဇ် (လရက်နှစ်)"
                        type="date" name="dateOfBirth" :value="$dateOfBirth" />

                    <div class="col-md-6">
                        <label for="gender"><span class="en">Gender</span><span class="mm">ကျား/မ</span></label>
                        <select id="gender" class="mt-2 form-control" name="gender" id="gender">
                            <option value="">Choose</option>
                            <option data-lang_en="Male" data-lang_mm="ကျား" value="0" @if ($gender === '0') selected @endif>Male</option>
                            <option data-lang_en="Female" data-lang_mm="မ" value="1" @if ($gender === '1') selected @endif>Female</option>
                        </select>
                    </div>
                </x-employee.employee-form-input-fields-layout>
            @endif
            {{-- Nationality Select and Arrival Date --}}

            <x-employee.employee-form-input-fields-layout>
                <div class="col-md-6">
                    <label class="required" for="nationality"><span class="en">Nationality </span><span
                            class="mm">နိုင်ငံသား </span></label>
                    <select required class="mt-2 form-control" name="nationality_id" id="nationality">
                        <option value="">Choose</option>
                        @foreach ($nationalities as $n)
                            <option value="{{ $n->id }}" @if ($n->NationalityName === $nationality) selected @endif>
                                {{ $n->NationalityName }}</option>
                        @endforeach
                    </select>
                </div>
                @if (!$isOpening)
                    <x-employee.employee-form-input-field labelEng="Arrival Date" labelMM="မြန်မာနိုင်ငံသို့ရောက်ရှိသည့်နေ့"
                        type="date" id="arrivalDate" name="arrivalDate" :value="$arrivalDate" />
                    <span class="text-danger text-end fw-bold" id="date_vili"></span>
                @endif
                @if ($isOpening)
                    <div class="col-md-6">
                        <label for="employeePositon"><span class="en">Work Permit</span><span
                                class="mm">အလုပ်လုပ်ခွင့်ကာလ</span></label>
                        <select class="mt-2 form-control" name="workPermit" id="workPermit">
                            <option value="">Choose</option>
                            @foreach ($stayExtension as $s)
                                <option value="{{ $s->id }}" @if ($workPermitId === $s->id) selected @endif>
                                    {{ $s->StayExtensionMM }}</option>
                            @endforeach
                        </select>
                    </div>
                @endif
            </x-employee.employee-form-input-fields-layout>



            @if (!$isOpening)
                {{-- Date of Birth and Gender Select --}}
                <x-employee.employee-form-input-fields-layout>
                    {{-- <x-employee.employee-form-input-field labelEng="Date of Birth" labelMM="မွေးသက္ကရာဇ် (လရက်နှစ်)" type="date" id="dateOfBirth" name="dateOfBirth" :value="$dateOfBirth" /> --}}
                    <div class="col-md-6">
                        <label class="required" for="dateOfBirth"><span class="en">Date of Birth </span><span class="mm">မွေးသက္ကရာဇ်
                                (လ/ရက်/နှစ်) </span></label>
                        <input type="date" class="form-control mt-2" id="dateOfBirth" name="dateOfBirth"
                            value="{{ $dateOfBirth }}" onchange="checkApplicant('name', 'dateOfBirth', 'passportNo')"
                            required>
                    </div>

                    <div class="col-md-6">
                        <label class="required" for="gender"><span class="en">Gender</span><span class="mm">ကျား/မ </span></label>
                        <select required id="gender" class="mt-2 form-control" name="gender" id="gender">
                            <option value="">Choose</option>
                            <option value="0" @if ($gender === '0') selected @endif>Male</option>
                            <option value="1" @if ($gender === '1') selected @endif>Female</option>
                        </select>
                    </div>
                </x-employee.employee-form-input-fields-layout>
            @endif




            <x-employee.employee-form-input-fields-layout>
                <div class="col-md-6 ">
                    <label class="required" for="workDurationFrom"><span class="en">
                            @if ($isOpening)
                                MIC Aprrove Duration (From)
                            @else
                                Work Permit Duration (From)
                            @endif
                        </span><span class="mm">
                            @if ($isOpening)
                                ကော်မရှင့်ခွင့်ပြုသည့်ကာလ(မှ)
                            @else
                                အလုပ်လုပ်ကိုင်မည့်ကာလ (မှ)
                            @endif
                        </span></label>
                    <input required type="date" @if ($isOpening) oninput="workDurationApproveDate()" @endif
                        class="form-control mt-2" id="workDurationFrom" name="startWorkingDate"
                        value="{{ $startWorkingDate }}">
                </div>
                @if ($isOpening)
                    <x-employee.employee-form-input-field labelEng="MIC Aprrove Duration (To)"
                        labelMM="ကော်မရှင့်ခွင့်ပြုသည့်ကာလ (အထိ)" type="date" required id="workDurationTo"
                        name="endWorkingDate" :value="$endWorkingDate" />
                @else
                    <x-employee.employee-form-input-field labelEng="Work Permit Duration (To)" required
                        labelMM="အလုပ်လုပ်ကိုင်မည့်ကာလ (အထိ)" style="background-color: var(--bs-form-control-disabled-bg); opacity:1;" readonly type="date" id="workDurationTo" name="endWorkingDate"
                        :value="$endWorkingDate" />
                @endif
                <div class="col-6 mt-3">
                    <label for=""><span class="mm">နှစ်</span><span class="en">Year</span></label>
                    <input type="number" name="impyear" class="form-control" id="impYear" value="{{$working_year}}">
                </div>
                <div class="col-6 mt-3">
                    <label for=""><span class="mm">လ</span><span class="en">Month</span></label>
                    <input type="number" name="impmonth" class="form-control" id="impMonth" value="{{$working_month}}">
                </div>
                {{-- <div class="col-4 mt-3">
                    <label for=""><span class="mm">ရက်</span><span class="en">Day</span></label>
                    <input type="number" name="impday" class="form-control" id="impDay">
                </div> --}}
            </x-employee.employee-form-input-fields-layout>
            {{-- Marital Status Select and Country of Passport Issue Select --}}
            <x-employee.employee-form-input-fields-layout>

                <div class="col-md-6">
                    <label class="required" for="maritalStatus"><span class="en">Marital Status </span><span class="mm">အိမ်ထောင် ရှိ/မရှိ </span></label>
                    <select required name="maritalStatus" id="maritalStatus" class="mt-2 form-control">
                        <option value="">Choose</option>
                        <option value="0" data-lang_mm="မရှိ" data-lang_en="Unmarried" @if ($maritalStatus === '0') selected @endif >Married</option>
                        <option value="1" data-lang_mm="ရှိ" data-lang_en="Married" @if ($maritalStatus === '1') selected @endif >Unmarried</option>
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="required" for="issueDate"><span class="en">Country of Passport Issue </span><span class="mm">နိုင်ငံကူးလက်မှတ်ထုတ်ပေးသည့်နိုင်ငံ </span></label>
                    <select required class="mt-2 form-control" name="country_id">
                        <option value="">Choose</option>
                          @foreach ($countries as $c)
                    <option value="{{ $c->id }}" @if ($countryID === $c->id) selected @endif>
                        {{ $c->CountryName }} </option>
                    @endforeach
                    </select>
                </div>
            </x-employee.employee-form-input-fields-layout>

            @if (!$isOpening)
                {{-- Passport Issue Date and Passport Expire Date --}}
                <x-employee.employee-form-input-fields-layout>
                    <x-employee.employee-form-input-field labelEng="Issue/Date" labelMM="နိုင်ငံကူးလက်မှတ်ထုတ်ပေးသောနေ့"
                        type="date" id="issueDate" name="issueDate" :value="$passportIssueDate" />
                    <x-employee.employee-form-input-field labelEng="Passport Expire Date"
                        labelMM="နိုင်ငံကူးလက်မှတ်သက်တမ်းကုန်ဆုံးမည့်နေ့ရက်" type="date" id="passport-expire-date"
                        name="passportExpireDate" :value="$passportExpireDate" />
                </x-employee.employee-form-input-fields-layout>


                <div class="col-12" style="margin-top: 40px">
                    <label for="stayDuration" class="required mb-2">
                        <span class="en">Duration Of Stay</span>
                        <span class="mm">နေထိုင်ခွင့်သက်တမ်း</span>
                    </label>
                    <div class="form-group">
                        <input type="text" value="{{ $stayDuration }}" class="form-control"     id="stayDuration" name="stayDuration" required>
                    </div>
                </div>

                {{-- Stay Expire Date and Stay Extension Time --}}
                <x-employee.employee-form-input-fields-layout>
                    <x-employee.employee-form-input-field labelEng="Stay Expire Date"
                        labelMM="နေထိုင်ခွင့်သက်တမ်းကုန်ဆုံးရက်" type="date" id="stayExpireDate"
                        name="stayExpireDate" :value="$stayExpireDate" />

                    <x-employee.employee-form-input-field labelEng="Entry"
                        labelMM="ပြည်ဝင်ခွင့်" type="text" id="entry"
                        name="entry" :value="$entry" />


                    {{-- <div class="col-md-6">
                        <label for="Work Duration"><span class="en">Stay Extension Time </span><span
                                class="mm">နေထိုင်ခွင့်သက်တမ်းတိုးကာလ </span></label>
                        <select class="mt-2 form-control" name="stayExtentionTime" id="stayExtentionTime">
                            <option value="">Choose</option>
                            <option value="၆လ" data-lang_en="6-months" data-lang_mm="၆လ" @if ('၆လ' === $stayExtensionTime) selected @endif>6-months</option>
                            <option value="၁နှစ်" data-lang_en="1-year" data-lang_mm="၁နှစ်" @if ('၁နှစ်' === $stayExtensionTime) selected @endif>1-year</option>
                            <option value="၁နှစ်ခွဲ" data-lang_en="1 & half year" data-lang_mm="၁နှစ်ခွဲ" @if ('၁နှစ်ခွဲ' === $stayExtensionTime) selected @endif>1 & half year</option>
                        </select>
                    </div> --}}

                    {{-- <div class="col-md-6">
                        <label for="entry">
                            <span class="en">Entry</span>
                            <span class="mm">ပြည်ဝင်ခွင့်</span>
                        </label>
                        <span style="font: 18px bold; color: red;">*</span>

                        <div class="form-group mt-2">
                            @if ($status == 1)
                                <input type="text" name="entry" id="entry" class="form-control"
                                required>
                            @else
                                <input type="text" name="entry" id="entry" class="form-control" value="{{ $detail->entry }}">
                            @endif
                        </div>
                    </div> --}}
                </x-employee.employee-form-input-fields-layout>
            @endif
            {{-- Work Duration From Date and Work Duration To Date --}}

            {{-- Employee Position Select and Currency --}}
            <x-employee.employee-form-input-fields-layout>
                <div class="col-md-4">
                    <label class="required" for="employeePositon"><span class="en">Labour Position </span><span
                            class="mm">ဝန်ထမ်းရာထူး </span></label>
                    <select class="mt-2 form-control" name="position_id" id="position" required>
                        <option value="">Choose</option>
                        @foreach ($positions as $p)
                            <option value="{{ $p->id }}" @if ($positionName === $p->PositionName) selected @endif>
                                {{ $p->PositionName }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label for="" class="required">
                        <span class="mm">ရာထူးအသေးစိတ်</span>
                        <span class="en">Position Detail</span>
                    </label>
                    <input type="text" class="form-control mt-2" name="position_detail" value="{{$position_detail}}" required>
                </div>
                <div class="col-md-4">
                    <label class="required" for=""><span class="en">Current Salary </span><span
                            class="mm">လက်ရှိလစာ </span></label>
                    <div class="mt-2 row">
                        <div class="col-9">
                            <input type="number" class="form-control" name="currentSalary"
                                value="{{ $currentSalary }}" required min="0">
                        </div>
                        <div class="col-3">
                            <span>
                                <select class="form-control text-center" name="currency_id">
                                    <option value="1" @if ($currencyID === '1') selected @endif>$</option>
                                    <option value="2" @if ($currencyID === '2') selected @endif>MMK</option>
                                </select>
                            </span>
                        </div>
                    </div>
                </div>
            </x-employee.employee-form-input-fields-layout>

            {{-- foreign and local address --}}

            <x-employee.employee-form-input-fields-layout>
                <div class="col-md-6">
                    <fieldset class="form-group">
                        <label class="mb-2 required"><span class="mm">ပြည်တွင်းနေရပ်လိပ်စာအပြည့်အစုံ </span><span
                                class="en"> Address in Local </span></label>
                        <br />
                        <textarea class="form-control" name="localAddress" required>{{ $localAddress }}</textarea>
                    </fieldset>
                </div>
                <div class="col-md-6">
                    <fieldset class="form-group">
                        <label class="mb-2 required"><span class="mm">ပြည်ပနေရပ်လိပ်စာအပြည့်အစုံ </span><span class="en">
                                Address in Foreign </span></label>
                        <br />
                        <textarea class="form-control" name="foreignAddress" required>{{ $foreignAddress }}</textarea>
                    </fieldset>
                </div>
            </x-employee.employee-form-input-fields-layout>


            @if ($isOpening)
                {{-- Comission Approval Letter No. and Comission Approval Date --}}
                <x-employee.employee-form-input-fields-layout>
                    <x-employee.employee-form-input-field labelEng="Comission Approval Letter No."
                        labelMM="ကော်မရှင်ခွင့်ပြုစာ အမှတ်" type="text" id="comission-approval-letter-no"
                        name="approveLetterNo" :value="$comissionApprovalLetterNo" />
                    <div class="col-md-6 ">
                        <label for="comission-approval-date"><span class="en">Comission Approval Date</span><span
                                class="mm">ကော်မရှင်ခွင့်ပြု ရက်</span></label>
                        <input type="date" onchange="workDurationApproveDate()" class="form-control mt-2"
                            id="comission-approval-date" name="approveDate" value="{{ $comissionApprovalDate }}">
                    </div>

                </x-employee.employee-form-input-fields-layout>

                <x-employee.employee-form-input-fields-layout>
                    <x-employee.employee-form-input-field labelEng="Stay Extension Times"
                        labelMM="နေထိုင်ခွင့်သက်တမ်းတိုးအကြိမ်ရေ" type="number" id="stayExtentionTime"
                        name="stayExtentionTime" :value="$stayExtensionTime" />

                </x-employee.employee-form-input-fields-layout>
            @endif


            @if (!$isOpening)
                {{-- Work in Myanmar Before Radio Buttons --}}
                <x-employee.employee-form-work-in-myanmar-before-radio-btns :workInMyanmar="$workInMyanmar" :isEdit="$isEdit" />

                {{-- Show this section only when radio button 'yes' is checked --}}
                <div id="ifyes" style="display: @if ($workInMyanmar === '1') block @else none @endif">

                    {{-- Previous Company Name and Position Select --}}
                    <x-employee.employee-form-input-fields-layout>
                        <x-employee.employee-form-input-field labelEng="Name of Previous Company"
                            labelMM="ယခင်ကုမ္ပဏီအမည်" type="text" id="nameOfPreviousCompany"
                            name="previousCompanyName" :value="$previousCompanyName" :required="$workInMyanmar === '1'" />
                        <div class="col-md-6">
                            <label class="required" for="previousPosition"><span class="en">Position </span><span
                                    class="mm">ရာထူး </span></label>
                            <select class="mt-2 form-control" name="previous_position_id" id="previousPosition"
                                @if ($workInMyanmar === '1') required @endif>
                                <option id="if-no-default" value="">Choose</option>
                                @foreach ($positions as $p)
                                    <option value="{{ $p->id }}"
                                        @if ($positionID === $p->id) selected @endif>{{ $p->PositionName }}</option>
                                @endforeach
                                <option value="0">Other</option>
                            </select>
                        </div>
                    </x-employee.employee-form-input-fields-layout>

                    {{-- Permit no and date --}}
                    <x-employee.employee-form-input-fields-layout>
                        <x-employee.employee-form-input-field labelEng="Permit No" labelMM="ခွင့်ပြုမိန့်အမှတ်"
                            type="text" id="permitNo" name="permitNo" :value="$permitNo" :required="$workInMyanmar === '1'" />
                        <x-employee.employee-form-input-field labelEng="Permit Date" labelMM="ခွင့်ပြုရက်စွဲ"
                            type="date" id="permitDate" name="permitDate" :value="$permitDate" :required="$workInMyanmar === '1'" />
                    </x-employee.employee-form-input-fields-layout>

                    {{-- Previous Salary and Term --}}
                    <x-employee.employee-form-input-fields-layout>
                        <x-employee.employee-form-input-field labelEng="Salary/Wage" labelMM="လစာ" type="number"
                            id="previousSalary" name="previousSalary" :value="$previousSalary" :required="$workInMyanmar === '1'" />
                        <div class="col-md-2">
                            <label class="required" for="previous_currency"><span class="en">Currency</span><span
                                class="mm">ငွေကြေး</span></label>
                            <select class="form-control mt-2" id ="previous_currency" name="previous_currency_id" >
                                @foreach ($currencies as $currency)
                                    <option value="{{ $currency->id }}" {{ $previous_currencyID == $currency->id ? 'selected' : '' }}>
                                        {{ $currency->type }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="required" for="previousTerm"><span class="en">Term</span><span
                                    class="mm">ကာလ</span></label>
                            <input type="text" class="form-control mt-2" id="previousTerm" name="workDuration"
                                value="{{ $previousTerm }}" @if ($workInMyanmar === '1') required @endif>
                        </div>
                    </x-employee.employee-form-input-fields-layout>


                    @if ($isEdit)
                        <x-employee.uploaded-appointed-letter-resigned-letter-view :appointedLetterAttachLink="$permitAttach" :resignedLetterAttachLink="$resignAttach" />

                        <input type="hidden" name="oldPermit" value="{{ $permitAttach }}">
                        <input type="hidden" name="oldResign" value="{{ $resignAttach }}">
                    @endif

                    @if ($permitAttach != '')
                        <p class="mt-5" style="color:red;"><b>***</b>
                            <span class="en">If you want to update your current attached files, Please
                                reupload..</span>
                            <span class="mm">လက်ရှိ ပူးတွဲပါဖိုင်များကို အပ်ဒိတ်လုပ်လိုပါက ကျေးဇူးပြု၍
                                ပြန်တင်ပါ။</span>
                        </p>
                    @endif

                    {{-- Appointed Letter and Resigned Letter --}}
                    <x-employee.employee-form-input-fields-layout>
                        <x-employee.employee-form-input-field labelEng="Appointed Letter (MIC Permit)"
                            labelMM="MIC မှ ခန့်အပ်စာ" type="file" accept="application/pdf"
                            id="appointed-letter-attach" name="appointed_letter" :required="$workInMyanmar === '1' && !$isEdit" />
                        <x-employee.employee-form-input-field labelEng="Resigned Letter" labelMM="နှုတ်ထွက်စာ"
                            type="file" accept="application/pdf" id="resigned-letter-attach" name="resigned_letter"
                            :required="$workInMyanmar === '1' && !$isEdit" />
                    </x-employee.employee-form-input-fields-layout>
                </div>

                <hr class="my-5">

                {{-- Employee Education --}}
                <h5 class="text-secondary"><span class="en">Employee's Education (only higher education certificates
                        or degree or diploma) </span><span class="mm">ဝန်ထမ်းပညာရေး (အထက်တန်းပညာရေးလက်မှတ်များ
                        သို့မဟုတ် ဘွဲ့ သို့မဟုတ် ဒီပလိုမာများ)</span></h5>

                <div class="mt-5">
                    <p class="required">
                        <span class="en">Employee Education Level</span>
                        <span class="mm">အလုပ်သမား၏ ပညာအရည်အချင်း</span>
                    </p>
                    <div class="mt-3">
                        <input required id="graduate" name="graduated" value="1" type="radio"
                            @if ($graduated === '1') checked @endif>
                        <label for="graduate">
                            <span class="en">Graduated</span>
                            <span class="mm">ဘွဲ့ရ</span>
                        </label>
                    </div>
                    <div class="mt-3">
                        <input id="undergrad" name="graduated" type="radio" value="0"
                            @if ($graduated === '0') checked @elseif ($graduated == null) checked @endif>
                        <label for="undergrad">
                            <span class="en">Undergraduated</span>
                            <span class="mm">ဘွဲ့ကြို</span>
                        </label>
                    </div>
                    <hr>
                </div>


                {{-- $detail->education_drafts --}}
                <input type="hidden" value="{{ json_encode($edubackgrounds) }}" id="edubackground"/>
                <div class="row" id="dynamicForm">
                    @if ($isEdit)
                        @foreach ($educations as $key => $edu)
                            <x-employee.employee-form-educations
                            :graduated="$edu->Graduated"
                            :edubg="$edu->education_background_id"
                            :edubackgrounds="$edubackgrounds"
                            :institutionName="$edu->InstitutionName"
                            :startDate="$edu->StartDate"
                            :endDate="$edu->EndDate ?? ''"
                            :address="$edu->Address"
                            :id="$key"
                            :degreeName="$edu->degreeName"
                            :major="$edu->major"
                            :certificateNo="$edu->certificateNo"
                            :certificateNum="$edu->certificateNumber"/>
                        @endforeach
                    @else
                        <x-employee.employee-form-educations />
                    @endif
                </div>

                {{-- Add More Education Button --}}
                <div class="row justify-content-center">
                    <button type="button" class="mt-4 btn btn-outline-green" style="width: 200px;" name="add"
                        id="add">+ Add More Education</button>
                </div>
            @endif
            <hr class="my-5">

            {{-- Attachments Section --}}
            <h5 class="text-secondary"><span class="en">Labour's Attachments</span><span
                    class="mm">ဝန်ထမ်း၏ပူးတွဲဖိုင်များ</span></h5>

            @if ($isEdit && !$isOpening)
                {{-- Display Uploaded Employee Attachments --}}
                <x-employee.employee-form-uploaded-attachments
                :passportCopyAttachLink="$passportCopyAttach"
                :degreeCertificateAttachLink="$degreeCertificateAttach"
                :notryAttachLink="$notryAttach"
                :labourPhotoAttachLink="$labourPhotoAttach"
                :companyAgreementAttachLink="$companyAgreementAttach"
                :pledgeAllegianceAttachLink="$pledgeAllegianceAttach"
                :taxReturnAttachLink="$taxReturnAttach"
                :cvFormAttachLink="$cvFormAttach"
                :receiptFormAttachLink="$detail->receipt"
                :form12aAttachLink="$form12aAttach"
                />

                <p class="mt-5" style="color:red;"><b>***</b>
                    <span class="en">If you want to update your current attached files, Please reupload..</span>
                    <span class="mm">လက်ရှိ ပူးတွဲပါဖိုင်များကို အပ်ဒိတ်လုပ်လိုပါက ကျေးဇူးပြု၍ ပြန်တင်ပါ။</span>
                </p>

                <input type="hidden" name="oldPassport" value="{{ $passportCopyAttach }}">
                <input type="hidden" name="oldCertificate" value="{{ $degreeCertificateAttach }}">
                <input type="hidden" name="oldNotry" value="{{ $notryAttach }}">
                <input type="hidden" name="oldLabourPhoto" value="{{ $labourPhotoAttach }}">
                <input type="hidden" name="oldCompanyAgreement" value="{{ $companyAgreementAttach }}">
                <input type="hidden" name="oldPledgeAllegiance" value="{{ $pledgeAllegianceAttach }}">
                <input type="hidden" name="oldTaxReturns" value="{{ $taxReturnAttach }}">
                {{-- <input type="hidden" name="oldLastQuarterlyReport" value="{{$lastQuarterlyReportAttach}}">
                <input type="hidden" name="oldCompanyExtract" value="{{$companyExtractAttach}}"> --}}
                <input type="hidden" name="oldCvForm" value="{{$cvFormAttach}}">
                <input type="hidden" name="oldForm12A" value="{{$form12aAttach}}">
            @endif
            @if ($isOpening && $isEdit)
                <div class="row">
                    <div class="pb-3 border-bottom d-flex col align-items-start justify-content-between">
                        <p><span class="en">Passport Copy </span><span class="mm">နိုင်ငံကူးလက်မှတ် မိတ္တူ</span>
                        </p>
                        <a href="{{ route('file', $passportCopyAttach) }}" class="btn btn-outline-green">View</a>
                    </div>
                    <div class="pb-3 border-bottom d-flex col align-items-start justify-content-between"
                        style="margin-left: 200px;">
                        <p><span class="en">Labour's Photo</span><span class="mm">ဝန်ထမ်းဓာတ်ပုံ</span></p>
                        <a href="{{ route('file', $labourPhotoAttach) }}" class="btn btn-outline-green">View</a>
                    </div>
                    <div class="pb-3 border-bottom d-flex col align-items-start justify-content-between">
                        <p><span class="en">Appointed Letter (MIC Permit)</span><span class="mm">ခန့်အပ်စာ</span>
                        </p>
                        <a href="{{ route('file', $permitAttach) }}" class="btn btn-outline-green">View</a>
                    </div>
                </div>

                <p class="mt-5" style="color:red;"><b>***</b>
                    <span class="en">If you want to update your current attached files, Please reupload..</span>
                    <span class="mm">လက်ရှိ ပူးတွဲပါဖိုင်များကို အပ်ဒိတ်လုပ်လိုပါက ကျေးဇူးပြု၍ ပြန်တင်ပါ။</span>
                </p>
                <input type="hidden" name="oldPassport" value="{{ $passportCopyAttach }}">
                <input type="hidden" name="oldPermit" value="{{ $permitAttach }}">
                <input type="hidden" name="oldLabourPhoto" value="{{ $labourPhotoAttach }}">
            @endif

            @if (!$isOpening)
                <x-employee.employee-form-input-fields-layout>
                    <x-employee.employee-form-input-field labelEng="Passport Copy (Including Final Arrival Date)"
                        labelMM="နိုင်ငံကူးလက်မှတ် မိတ္တူ (နောက်ဆုံးရောက်ရှိသည့်နေ့စာမျက်နှာ ကိုပါပူးတွဲတင်ပြရမည်)"
                        type="file" accept="application/pdf" id="passport-attach" name="passport_attach"
                        :required="$isEdit ? false : true" />
                    <x-employee.employee-form-input-field labelEng="Degree or Certificate"
                        labelMM="ဘွဲ့လက်မှတ် သို့မဟုတ် အစိုးရအသိအမှတ်ပြုသင်တန်းဆင်းလက်မှတ်" accept="application/pdf"
                        type="file" id="degree-certificate" name="certificate_attach" :required="$isEdit ? false : true" />
                </x-employee.employee-form-input-fields-layout>

                <x-employee.employee-form-input-fields-layout>
                    <x-employee.employee-form-input-field labelEng="Notary of Degree or Certificate"
                        labelMM="နိုတြီ (ဘွဲ့လက်မှတ် သို့မဟုတ် အစိုးရအသိအမှတ်ပြုသင်တန်းဆင်းလက်မှတ်)" type="file"
                        accept="application/pdf" id="labour-notry-attach" name="notry_attach" :required="$isEdit ? false : true" />
                    <x-employee.employee-form-input-field labelEng="Labour's Photo" labelMM="ဝန်ထမ်းဓာတ်ပုံ"
                        type="file" accept="image/*" id="labour-notry-attach" name="labourPhoto_attach"
                        :required="$isEdit ? false : true" />
                    {{-- <x-employee.employee-form-input-field labelEng="Labour's Signature" labelMM="ဝန်ထမ်းလက်မှတ်" type="file" accept="image/*" id="labourSign-attach" name="labourSign_attach" :required="$isEdit ? false : true" /> --}}
                </x-employee.employee-form-input-fields-layout>

                <x-employee.employee-form-input-fields-layout>
                    <x-employee.employee-form-input-field labelEng="Pledge of Allegiance" labelMM="ကတိဝန်ခံချက်(အမည်မည်းစာရင်းနှင့်နိုင်ငံရေးကင်းရှင်းကြောင်း)"
                        type="file" accept="application/pdf" id="pledge_allegiance" name="PledgeAllegiance"
                        :required="$isEdit ? false : true" />
                    <x-employee.employee-form-input-field labelEng="Employee Contract"
                        labelMM="အလုပ်ခန့်ထားမှုဆိုင်ရာသဘောတူစာချုပ်(EC စာချုပ်)" type="file" accept="application/pdf"
                        id="company_agreement" name="company_agreement" :required="$isEdit ? false : true" />
                    <a class="fw-bold" style="font-size: 14px; color: red;" target="_blank" href="{{ asset('/files/pledge.docx') }}">
                        <span class="en">(Pledge of Allegiance Format Example)</span>
                        <span class="mm">(ကတိဝန်ခံချက် နမူနာ)</span>
                    </a>
                </x-employee.employee-form-input-fields-layout>

                {{-- Note Toe --}}
                {{-- <x-employee.employee-form-input-fields-layout>
                    <x-employee.employee-form-input-field labelEng="List of employment (as per proposal)"
                        labelMM="အဆိုပြုချက်ပါ ပြည်တွင်း/ပြည်ပဝန်ထမ်းအင်အားစာရင်းမိတ္တူ" type="file"
                        accept="application/pdf" id="list_employment" name="list_employment" :required="$isEdit ? false : true" />
                    <x-employee.employee-form-input-field labelEng="Appointed List of employment"
                        labelMM="လက်ရှိခန့်ထားပြီး ပြည်တွင်း/ပြည်ပ ဝန်ထမ်းအင်အားစာရင်း" type="file"
                        accept="application/pdf" id="appointed_employment" name="appointed_employment"
                        :required="$isEdit ? false : true" />
                </x-employee.employee-form-input-fields-layout> --}}

                {{-- <x-employee.employee-form-input-fields-layout> --}}

                    {{-- <x-employee.employee-form-input-field
                        labelEng="Last Quarterly Report"
                        labelMM="နောက်ဆုံးတင်ပြခဲ့သည့် သုံးလပတ်အစီရင်ခံစာ"
                        type="file" accept="application/pdf" id="last_quarter" name="LastQuarter" :required="$isEdit ? false : true" /> --}}
                {{-- </x-employee.employee-form-input-fields-layout> --}}
                <x-employee.employee-form-input-fields-layout>
                    <x-employee.employee-form-input-field
                        labelEng="CV Form(Standard Form)"
                        labelMM="ကိုယ်ရေးအချက်အလက်အကျဉ်း(သတ်မှတ်ပုံစံဖြစ်စေရန်)"
                        type="file" accept="application/pdf" id="cv_form" name="cv_form" :required="$isEdit ? false : true" />

                    {{-- <x-employee.employee-form-input-field
                        labelEng="Company Extract Attachment"
                        labelMM="ကုမ္ပဏီ အချက်အလက် အကျဉ်းချုပ်"
                        type="file" accept="application/pdf" id="company_extract" name="CompanyExtract" :required="$isEdit ? false : true" /> --}}
                    <x-employee.employee-form-input-field
                        labelEng="Receipt"
                        labelMM="ငွေသွင်းချလန်"
                        type="file" accept="application/pdf" id="receipt" name="receipt" :required="$isEdit ? false : true" />
                    <a class="fw-bold" style="font-size: 14px; color: red;" target="_blank" href="{{ asset(env('CVFORM_PATH')) }}">
                        <span class="en">(Cv-form Format Example)</span>
                        <span class="mm">(ကိုယ်‌‌ရေးအချက်အလက်အကျဥ်း နမူနာ)</span>
                    </a>
                </x-employee.employee-form-input-fields-layout>

                <x-employee.employee-form-input-fields-layout>
                    <x-employee.employee-form-input-field
                    labelEng="Tax returns (or) Audit reports (or) Proof of prior income tax payment"
                    labelMM="အခွန်ကင်းရှင်းကြောင်းအထောက်အထား (သို့) စာရင်းစစ်အစီရင်ခံစာ (သို့) ကြိုတင်ဝင်‌‌ငွေခွန် ထမ်းဆောင်ထားသည့် အထောက်အထား"
                    type="file" accept="application/pdf" id="tax_returns" name="TaxReturns" :required="$isEdit ? false : true" />

                    <x-employee.employee-form-input-field
                    labelEng="Form 12-A"
                    labelMM="ဖောင် ၁၂-အေ"
                    type="file" accept="application/pdf" id="form_12a" name="form_12a" :required="$isEdit ? false : true" />
                </x-employee.employee-form-input-fields-layout>
            @endif
            @if ($isOpening)
                <x-employee.employee-form-input-fields-layout>
                    <x-employee.employee-form-input-field labelEng="Appointed Letter (MIC Permit)"
                        labelMM="MIC မှ ခန့်အပ်စာ" type="file" accept="application/pdf" name="appointed_letter"
                        :required="$isEdit ? false : true" />
                    <x-employee.employee-form-input-field labelEng="Labour's Photo" labelMM="ဝန်ထမ်းဓာတ်ပုံ"
                        type="file" accept="image/*" id="labour-notry-attach" name="labourPhoto_attach"
                        :required="$isEdit ? false : true" />
                </x-employee.employee-form-input-fields-layout>
                <x-employee.employee-form-input-fields-layout>
                    <x-employee.employee-form-input-field labelEng="Passport Copy (Including Final Arrival Date)"
                        labelMM="နိုင်ငံကူးလက်မှတ် မိတ္တူ (နောက်ဆုံးရောက်ရှိသည့်နေ့ ကိုပါပူးတွဲတင်ပြရမည်)" type="file"
                        accept="application/pdf" id="passport-attach" name="passport_attach" :required="$isEdit ? false : true" />
                </x-employee.employee-form-input-fields-layout>
            @endif
            <div id="more-attachments" class="mt-3">
                <div id="more-attachments-append-area">
                    <p class="fs-5">
                        <span class="en">Additional Attachments</span>
                        <span class="mm">အခြားပူးတွဲပါဖိုင်များ</span>
                    </p>
                    @if ($isEdit)
                        @if ($other_attachments)
                            @foreach ($other_attachments as $other)
                                <div class="col-md-12 form-previous-row">
                                    <input type="hidden" name="other_attach_id[{{$loop->index}}]" value="{{$other->id}}">
                                    <div class="attachment-field d-flex justify-content-between mb-3">
                                        <div class="col-md-4" style="margin-right: 20px;">
                                            <input type="text" name="edit_titles[{{ $loop->index }}]" class="form-control" value="{{$other->title}}" required>
                                        </div>
                                        <div class="col-md-5" style="margin-right: 20px;">
                                            <input type="file" name="edit_attachments[{{ $loop->index }}]" class="form-control file" accept="application/pdf">
                                        </div>
                                        <div class="col-md-3">
                                            <a href="{{ route('file', $other->attachment) }}" class="btn btn-outline-green">View</a>
                                            <button class="btn btn-danger" type="button" onclick="removePreviousAttachment(this)" data-attach-id={{$other->id}} data-labour-id={{$other->labourDraft_id ?? $other->labour_id}}>Delete</button>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @endif
                    @endif
                </div>
                <div id="add-more-attachs-btn" class="d-flex justify-content-center mt-3">
                    <button type="button" onclick="addMoreAttach()"
                        class="btn btn-outline-green btn-sm">+ Add New Attachment</button>
                </div>
            </div>

            <div class="mt-5 d-flex justify-content-end">
                <button type="submit" class="btn btn-green" id="submitBtn">Save Draft</button>
                {{-- <a href="{{$isOpening ? url('applyOpeningLabour') : url('applyLabour', 1)}}" class="ms-3 btn btn-outline-danger">Back</a> --}}
                <a href="{{ url()->previous() }}" class="ms-3 btn btn-outline-danger">Back</a>
            </div>

        </form>


    </div>
    <script>
        var i = 0;
        function addMoreAttach() {
            var attachmentFields = `
                <div class="col-md-12 form-row">
                    <div class="attachment-field d-flex justify-content-between mb-3">
                        <div class="col-md-4" style="margin-right: 20px;">
                            <input type="text" name="titles[${i}]" class="form-control" required>
                        </div>
                        <div class="col-md-5" style="margin-right: 20px;">
                            <input type="file" name="attachments[${i}]" class="form-control file" accept="application/pdf" required>
                        </div>
                        <div class="col-md-3">
                            <button type="button" onclick="removeAttachment(this)" class="btn btn-danger btn-md">Delete</button>
                        </div>
                    </div>
                </div>
            `;

            // Increment i for the next attachment fields
            i++;

            // Append the attachment fields to the attachments-container
            $("#more-attachments-append-area").append(attachmentFields);
        }

        function removeAttachment(button) {
            $(button).closest(".form-row").remove();
        }
        $(document).ready(function () {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
        });
        function removePreviousAttachment(button){
            var attachmentId = $(button).data('attach-id');
            var labourId = $(button).data('labour-id');
            $.ajax({
                url: '/delete-other-attachment/?attachId=' + attachmentId + '&labourId=' + labourId,
                method: 'DELETE',
                success: function (response) {
                    $(button).closest(".form-previous-row").remove();
                    console.log(response.message);
                },
                error: function (xhr, status, error) {
                    alert('Error deleting attachment: ' + xhr.responseJSON.error);
                }
            });
        }
    </script>
    <script type="text/javascript">
        // check passport expire date no more than today date
        $('#passport-expire-date').change(function(event) {
            var expireDate = document.getElementById('passport-expire-date').value;
            const d = new Date().toISOString().split('T')[0];
            var btn = document.getElementById('submitBtn');

            if (expireDate < d) {
                btn.disabled = true;
                btn.style.background = 'darkgrey';
                $('#dateAlert').empty();
                document.getElementById('passport-expire-date').insertAdjacentHTML(
                    "afterend",
                    "<span class='text-danger' id='dateAlert'>Need to be more than today date.</span>"
                );
            } else {
                btn.disabled = false;
                btn.style.background = '#00ab46';
                $('#dateAlert').empty();
            }
        });
    </script>
    @if (!$isOpening)
        @foreach ($appHeads as $appHead)
            <script type="text/javascript">
                var appDetail = @json($appHead->application_detail_labours);

                function checkApplicant(name, dob, passport) {
                    var isDisabled = false;
                    var name = document.getElementById('name').value;
                    var dob = document.getElementById('dateOfBirth').value;
                    var passport = document.getElementById('passportNo').value;
                    var btn = document.getElementById('submitBtn');
                    console.log('dob' + dob);
                    for (var i = 0; i < appDetail.length; i++) {
                        if (name.trim() == appDetail[i]['LabourName'] && passport.trim() == appDetail[i]['PassportNo'] && dob ==
                            appDetail[i]['DateOfBirth']) {
                            isDisabled = true;
                            break;
                        }
                    }
                    console.log(isDisabled);
                    if (isDisabled == true) {
                        $('#applyAlert').removeClass('d-none');
                        btn.setAttribute('disabled', 'disabled');
                        btn.style.background = 'darkgrey';
                        document.getElementById('applyAlert').scrollIntoView();
                    } else {
                        $('#applyAlert').addClass('d-none');
                        btn.removeAttribute('disabled');
                        btn.style.background = '#00ab46';
                    }
                }
            </script>
        @endforeach
    @endif
@endsection


@section('scripts')
    <script>
        EDUCATION_LENGTH = {{ $educationLength - 1 }};
        IS_OPENING =
            @if ($isOpening)
                true
            @else
                false
            @endif ;
            var edubgs = document.getElementById('edubackground').value;
            var edubgjson = JSON.parse(edubgs);
    </script>
    <script src="{{ mix('js/customJSFiles/employees/employeeForm.js') }}"></script>
    {{-- <script>
        @if (!$isOpening)
            $(document).ready(function() {
                $('#stayExpireDate').change(function(event) {
                    var stayExpire = new Date(document.getElementById('stayExpireDate').value);

                    var btn = document.getElementById('submitBtn');
                    let today = new Date();
                    var oneMonthAdd = new Date(
                        today.getFullYear(),
                        today.getMonth() + 1,
                        today.getDate()
                    );
                    stayExpire = new Date(
                        stayExpire.getFullYear(),
                        stayExpire.getMonth(),
                        stayExpire.getDate() - 1
                    )
                    console.log(stayExpire);
                    console.log(oneMonthAdd);
                    if (oneMonthAdd > stayExpire) {
                        btn.disabled = true;
                        btn.style.background = 'darkgrey';
                        $('#expireAlert').empty();
                        document.getElementById('stayExpireDate').insertAdjacentHTML(
                            "afterend",
                            "<span class='text-danger' id='expireAlert'>Need to be more than one month.</span>"
                        );
                    } else {
                        btn.disabled = false;
                        btn.style.background = '#00ab46';
                        $('#expireAlert').empty();
                    }
                });
            });
        @endif
    </script> --}}

    <script>
        $(document).ready(function() {
            $("#workDurationFrom, #impYear, #impMonth").on('input',function() {
                var year = parseInt(document.getElementById('impYear').value)|| 0;
                var month = parseInt(document.getElementById('impMonth').value) || 0;
                // var day = parseInt(document.getElementById('impDay').value) || 0;
                if (year || month || day) {
                     // console.log(year, month, day);
                    var noOfmonths = (year * 12) + month;
                    // console.log(noOfmonths);
                    dt = new Date(document.getElementById('workDurationFrom').value);
                    console.log(dt);
                    dt.setMonth(dt.getMonth() + noOfmonths);
                    // dt.setDate(dt.getDate() + day);
                    // dt.setDate(dt.getDate() - 1)
                    console.log(dt);
                    $('#workDurationTo').val(dt.toISOString().split('T')[0]);
                }else{
                    $('#workDurationTo').val("");
                }
            });

        });

        @if ($isOpening)


            function workDurationApproveDate() {


                let comApprove = $('#comission-approval-date').val();
                let workDurationFrom = $('#workDurationFrom').val();
                var btn = document.getElementById('submitBtn');
                if (comApprove != workDurationFrom) {
                    $('#Alert').empty();
                    btn.disabled = true;
                    btn.style.background = 'darkgrey';
                    document.getElementById('comission-approval-date').insertAdjacentHTML(
                        "afterend",
                        "<span class='text-danger' id='Alert'>Commision Approve date must equal to Work Permit Duration (From) </span>"
                    );
                } else {
                    btn.disabled = false;
                    btn.style.background = '#00ab46';
                    $('#Alert').empty();
                }
            }
        @endif
    </script>
    <script>
        $('#arrivalDate').on('input', function() {
            let _apply_date = $('#apply_date').val();
            let apply_date = _apply_date ? new Date(JSON.parse(_apply_date)) : new Date();
            let inputDate = $('#arrivalDate').val();
            var selectedDate = new Date(inputDate);
            let currentDate = apply_date;
            let maxDate = new Date(selectedDate);

            maxDate.setDate(selectedDate.getDate() + 31); // Set max date to be 30 days from the selected date

            if (selectedDate > currentDate || maxDate < currentDate) {
                let errorMessage = "Selected date must be within 30 days from the current date.";
                $('#date_vili').html(errorMessage);
                $('#submitBtn').prop('disabled', true);
            } else {
                console.log('Valid date');
                $('#date_vili').html('');
                $('#submitBtn').prop('disabled', false); // Enable submit button if date is valid
            }
        });
        $('#passportNo').on('input', function(){
            let newPassport = $(this).val();
            let oldPassport = JSON.parse($('.oldpass').val());
            let selectedPassport = $('#previouspassport').val();

            if (newPassport === selectedPassport) {
                console.log('Editing the current passport');
                $('#passportunique').addClass('d-none');
                $('#submitBtn').removeClass('d-none');
            } else {
                if (oldPassport.includes(newPassport)) {
                    $('#passportunique').removeClass('d-none');
                    $('#submitBtn').addClass('d-none');
                } else {
                    $('#passportunique').addClass('d-none');
                    $('#submitBtn').removeClass('d-none');
                }
            }
        });
    </script>
    <script>
        function validateUniqueCertificateNumbers() {
            const certificateNumbers = document.getElementsByName('certificateNumber[]');
            const certificateNos = document.getElementsByName('certificateNo[]');
            let certificates = [];

            for (let i = 0; i < certificateNumbers.length; i++) {
                if (certificates.includes(certificateNumbers[i].value)) {
                    alert('Duplicate Certificate Number found: ' + certificateNumbers[i].value);
                    return false;
                }
                certificates.push(certificateNumbers[i].value);
            }

            certificates = []; // Reset the array to check for certificateNo
            for (let i = 0; i < certificateNos.length; i++) {
                if (certificates.includes(certificateNos[i].value)) {
                    alert('Duplicate Certificate No found: ' + certificateNos[i].value);
                    return false;
                }
                certificates.push(certificateNos[i].value);
            }

            return true;
        }

        document.getElementById('submitBtn').addEventListener('click', function(event) {
            if (!validateUniqueCertificateNumbers()) {
                event.preventDefault(); // Prevent form submission if validation fails
            }
        });
    </script>
@endsection
