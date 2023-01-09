@extends('layouts.customLayout')


@section('navbar')
    <x-navbar />
@endsection


@section('content')
    <div class="container ">
        <div class="row mt-3">
            <!-- name -->
            <h1 align="center">User Detail</h1>
            <div class="col-md-6">
                <label for="name"><span class="eng">Name</span><span class="mm">နာမည်</span></label>
                <input type="text" class="form-control" placeholder="Name" id="name" name="name"
                    value="{{ $appointLabourOpening->LabourName }}" disabled>
            </div>
            <div class="col-md-6">
                <label for="phoneNo"><span class="eng">Phone No</span><span class="mm">ဖုန်းနံပါတ်</span></label>
                <input type="text" class="form-control" placeholder="Phone No" id="phoneNo" name="phone"
                    value="{{ $appointLabourOpening->phone }}" disabled>
            </div>

        </div>

        <div class="row mt-3">
            <!-- Phone No -->
            <div class="col-md-6">
                <label for="emailAddress"><span class="eng">Email Address</span><span
                        class="mm">အီးမေးလ်လိပ်စာ</span></label>
                <input type="email" class="form-control" placeholder="Email Address" id="emailAddress" name="email"
                    value="{{ $appointLabourOpening->email }}" disabled>
            </div>

            <!-- Email Address -->
            <div class="col-md-6">
                <label for="passportNo"><span class="eng">Passport No</span><span
                        class="mm">နိုင်ငံကူးလက်မှတ်အမှတ်</span></label>
                <input type="text" class="form-control" placeholder="Passport No" id="passportNo" name="passportNo"
                    value="{{ $appointLabourOpening->PassportNo }}" disabled>
            </div>
        </div>

        <div class="row mt-3">
            <!-- Passport No -->
            <div class="col-md-6">
                <label for="nationality"><span class="eng">Nationality</span><span
                        class="mm">နိုင်ငံသား</span></label>
                <select class="form-control" name="nationality_id" id="nationality" disabled>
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
                <input type="date" class="form-control" placeholder="Arrival Date" id="arrivalDate" name="arrivalDate"
                    value="{{ $appointLabourOpening->ArrivalDate }}" disabled>
            </div>
        </div>

        <div class="row mt-3">
            <!-- Date of Birth -->
            <div class="col-md-6">
                <label for="dateOfBirth"><span class="eng">Date of Birth</span><span class="mm">မွေးသက္ကရာဇ်
                        (လရက်နှစ်) </span></label>
                <input type="date" class="form-control" placeholder="Date of Birth" id="dateOfBirth" name="dateOfBirth"
                    value="{{ $appointLabourOpening->DateOfBirth }}" disabled>
            </div>

            <!-- Gender -->
            <div class="col-md-6">
                <label for="gender"><span class="eng">Gender</span><span class="mm">ကျား/မ</span></label>
                <select id="gender" class="form-control" name="gender" id="gender" disabled>
                    <option value="">Choose</option>
                    <option value="0" {{ $appointLabourOpening->gender == '0' ? 'selected' : '' }}>Male</option>
                    <option value="1" {{ $appointLabourOpening->gender == '1' ? 'selected' : '' }}>Female</option>
                </select>
            </div>
        </div>
        <div class="row mt-3">
            <!-- work duration from -->
            <div class="col-md-6">
                <label for="dateOfBirth"><span class="eng">Work Duration From</span><span
                        class="mm">အလုပ်လုပ်ကိုင်မည့်ကာလ (မှ) </span></label>
                <input type="date" class="form-control" placeholder="Date of Birth" id="dateOfBirth" name=""
                    value="{{ $appointLabourOpening->StartWorkingDate }}" disabled>
            </div>

            <!-- work duration to -->
            <div class="col-md-6">
                <label for="dateOfBirth"><span class="eng">Work Duration to</span><span
                        class="mm">အလုပ်လုပ်ကိုင်မည့်ကာလ (အထိ) </span></label>
                <input type="date" class="form-control" placeholder="Date of Birth" id="dateOfBirth" name=""
                    value="{{ $appointLabourOpening->EndWorkingDate }}" disabled>
            </div>
        </div>

        <div class="row mt-3">
            <!-- Marital Status -->
            <div class="col-md-6">
                <label for="maritalStatus"><span class="eng">Marital Status</span><span class="mm">အိမ်ထောင်
                        ရှိ/မရှိ</span></label>
                <select name="maritalStatus" id="maritalStatus" class="form-control" disabled>
                    <option value="">Choose</option>
                    <option value="0" {{ $appointLabourOpening->MartialStatus == '0' ? 'selected' : '' }}>Married
                    </option>
                    <option value="1" {{ $appointLabourOpening->MartialStatus == '1' ? 'selected' : '' }}>Unmarried
                    </option>
                    <option value="2" {{ $appointLabourOpening->MartialStatus == '2' ? 'selected' : '' }}>Divorced
                    </option>
                </select>
            </div>

            <!-- Country of Passport Issue Date -->
            <div class="col-md-6">
                <label for="issueDate"><span class="eng">Country of Passport Issue</span><span
                        class="mm">နိုင်ငံကူးလက်မှတ်ထုတ်ပေးသည့်နိုင်ငံ</span></label>
                <select class="form-control" name="country_id" disabled>
                    <option value="">Choose</option>
                    @foreach ($countries as $c)
                        <option value="{{ $c->id }}"
                            {{ $appointLabourOpening->country->id == $c->id ? 'selected' : '' }}>{{ $c->CountryName }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="row mt-3">
            <!-- Employee Position -->
            <div class="col-md-6">
                <label for="employeePositon"><span class="eng">Labour Position</span><span
                        class="mm">ဝန်ထမ်းရာထူး</span></label>
                <select class="form-control" name="position_id" id="position" disabled>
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
                <label for="stayExtentionTime"><span class="eng">Current Salary</span><span
                        class="mm">လက်ရှိလစာ</span></label>
                <div class="mt-2 row">
                    <div class="col-9">
                        <input type="number" class="form-control" name="currentSalary"
                            value="{{ $appointLabourOpening->CurrentSalary }}" disabled>
                    </div>
                    <div class="col-3">
                        <span>
                            <select class="form-control text-center" name="currency_id" disabled>
                                <option value="1" @if ($appointLabourOpening->currency_id === '1') selected @endif>$</option>
                                <option value="2" @if ($appointLabourOpening->currency_id === '2') selected @endif>MMK</option>
                            </select>
                        </span>
                    </div>
                </div>
            </div>
        </div>
        <div class="row mt-3">
            <div class="col-md-6">
                <fieldset class="form-group">
                    <label><span class="mm">ပြည်တွင်းလိပ်စာ</span><span class="eng"> Address in
                            Local</span></label>
                    <br />
                    <textarea class="form-control" name="localAddress" disabled>{{ $appointLabourOpening->LocalAddress }}</textarea>
                </fieldset>
            </div>
            <div class="col-md-6">
                <fieldset class="form-group">
                    <label><span class="mm">ပြည်ပလိပ်စာ</span><span class="eng"> Address in Foreign</span></label>
                    <br />
                    <textarea class="form-control" name="foreignAddress" disabled>{{ $appointLabourOpening->ForeignAddress }}</textarea>
                </fieldset>
            </div>
        </div>
        <div class="row mt-3">
            <!-- Comission Approval Letter No. -->
            <div class="col-md-6">
                <label for="previousSalary"><span class="eng">Comission Approval Letter No.</span><span
                        class="mm">လစာ</span></label>
                <input type="text" class="form-control" name="approveLetterNo"
                    value="{{ $appointLabourOpening->ApproveLetterNo }}" disabled>
            </div>
            <div class="col-md-6">
                <!-- Commision Approval Date -->
                <label for="previousTerm"><span class="eng">Comission Approval Date</span><span
                        class="mm">ကာလ</span></label>
                <input type="date" class="form-control" name="approveDate"
                    value="{{ $appointLabourOpening->ApproveDate }}" disabled>
            </div>
        </div>

        <div class="row mt-3">

            <div class="col-md-6">
                <label for="previousSalary"><span class="eng">Stay Extension Times</span><span
                        class="mm">လစာ</span></label>
                <input type="text" class="form-control" name="approveLetterNo"
                    value="{{ $appointLabourOpening->StayExtensionTime }}" disabled>
            </div>
            <div class="col-md-6">
                <label for="employeePositon"><span class="eng">Work Permit</span><span
                        class="mm">အလုပ်လုပ်ခွင့်ကာလ</span></label>
                <select id="gender" class="form-control" name="gender" id="gender" disabled>
                    <option value="">Choose</option>
                    @foreach ($stayExtension as $s)
                        <option value="{{ $s->id }}"
                            {{ $appointLabourOpening->stayExtension_id == $s->id ? 'selected' : '' }}>
                            {{ $s->StayExtensionMM }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <hr>

        <h4><span class="eng">Labour's Attachment</span><span class="mm">ဝန်ထမ်း၏ပူးတွဲဖိုင်များ</span></h4>
        <div class="row mt-5">
            <div class="col-md-3">
                <label for=""><span class="eng">Passport Copy</span><span class="mm">နိုင်ငံကူးလက်မှတ်
                        မိတ္တူ</span></label>
            </div>
            <div class="col-md-3">
                <a href="{{ URL::to($appointLabourOpening->PassportCopyAttach) }}" class="btn btn-sm btn-info">View</a>
            </div>
            <div class="col-md-3">
                <label for=""><span class="eng">Appointed Letter (MIC Permit)</span><span
                        class="mm">ခန့်အပ်စာ</span></label>
            </div>
            <div class="col-md-3">
                <a href="{{ URL::to($appointLabourOpening->MICPermitAttach) }}" class="btn btn-sm btn-info">View</a>
            </div>
        </div>
        <hr>
        <div class="row mt-5">
            <div class="col-md-3">
                <label for=""><span class="eng">Labour's Photo</span><span
                        class="mm">ဝန်ထမ်းဓာတ်ပုံ</span></label>
            </div>
            <div class="col-md-3">
                <a href="{{ URL::to($appointLabourOpening->LabourPhotoAttach) }}" class="btn btn-sm btn-info">View</a>
            </div>

        </div>
        <div style="float:right;" class="my-5">
            <a href="{{ route('appointedLabour.index') }}" class="btn btn-danger">Back</a>
        </div>


    </div>
@endsection

@section('scripts')
    <script src="{{ asset('js/customJSFiles/employees/employeeForm.js') }}"></script>
@endsection
