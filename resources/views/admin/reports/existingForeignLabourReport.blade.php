@extends('layouts.adminLayout')
@section('content')
    <link href="{{ asset('backend/css/lib/themify-icons.css') }}" rel="stylesheet">
    <link href="{{ asset('backend/css/lib/owl.carousel.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('backend/css/lib/owl.theme.default.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('backend/css/lib/weather-icons.css') }}" rel="stylesheet" />
    <link href="{{ asset('backend/css/lib/helper.css') }}" rel="stylesheet">
    <link href="{{ asset('backend/css/style.css') }}" rel="stylesheet">

    <div class="d-flex justify-content-between align-items-center">
        <h1 class="mb-4">Existing Foreign Labour Information Report</h1>
    </div>

    <div class="mb-1">
        <div class="form-group row">
            <div class="col-md-10">
                <div class="row" id="defaultLayout" style="background-color: white;">
                    <label class="w-10 m-2">Approve(From)</label>
                    <input type="date" class="form-control w-15" id="approveFrom" name="ApproveFrom" style="border-radius:7px;"/>
                    <label class="w-10 m-2">Approve(To)</label>
                    <input type="date" class="form-control w-15" id="approveTo" name="ApproveTo" style="border-radius:7px;"/>
                    <div class="w-15">
                        <button type="submit" id="search_btn" class="btn btn-primary m-1">
                            <i class="fa fa-solid fa-search"></i> Search
                        </button>
                    </div>

                </div>
            </div>
            <div class="col-12" class="text-right">
                <a href="/showApplication/9" class="btn" style="background: gray;color:white;">Back</a>
                <button id="existingForeignExcelReport" class="btn btn-success"><i class="fa fa-solid fa-download"></i>Export Excel</button>
            </div>
        </div>
        <table class="table w-100 table-bordered text-center display" id="adminAllForeignLabour">
            <thead id="change_header">
                <tr>
                    <th scope="col">စဉ်</th>
                    <th scope="col">ကုမ္ပဏီအမည်</th>
                    <th scope="col">ခွင့်ပြုမိန့်/အတည်ပြုမိန့်အမှတ်နှင့်ရက်စွဲ</th>
                    <th scope="col">ခွင့်ပြုမိန့်/အတည်ပြုမိန့်ပုံစံ(Permit Type)</th>
                    <th scope="col">လုပ်ငန်းအမျိုးအစား(ISIC code အရ)</th>
                    <th scope="col">လုပ်ငန်းအမျိုးအစား(ခွင့်ပြုမိန့်/အတည်ပြုမိန့်ပါ)</th>
                    <th scope="col">ရင်းနှီးမြှုပ်နှံမှုပုံစံ</th>
                    <th scope="col">လုပ်ငန်းဆောင်ရွက်မှုစနစ်</th>
                    <th scope="col">လုပ်ငန်းတည်နေရာ</th>
                    <th scope="col">နိုင်ငံခြားသားအမည်</th>
                    <th scope="col">ဖုန်းနံပါတ်</th>
                    <th scope="col">အီးမေးလ်</th>
                    <th scope="col">နိုင်ငံကူးလက်မှတ်အမှတ်</th>
                    <th scope="col">မွေးသက္ကရာဇ်(လရက်နှစ်)</th>
                    <th scope="col">ကျား/မ</th>
                    <th scope="col">နိုင်ငံသား</th>
                    <th scope="col">အလုပ်လုပ်ခွင့်ကာလ</th>
                    <th scope="col">ကော်မရှင့်ခွင့်ပြုသည့်ကာလ(မှ)</th>
                    <th scope="col">ကော်မရှင့်ခွင့်ပြုသည့်ကာလ(အထိ)</th>
                    <th scope="col">အိမ်ထောင် ရှိ/မရှိ</th>
                    <th scope="col">နိုင်ငံကူးလက်မှတ်ထုတ်ပေးသည့်နိုင်ငံ</th>
                    <th scope="col">ဝန်ထမ်းရာထူး</th>
                    <th scope="col">လက်ရှိလစာ</th>
                    <th scope="col">ပြည်တွင်းနေရပ်လိပ်စာအပြည့်အစုံ</th>
                    <th scope="col">ပြည်ပနေရပ်လိပ်စာအပြည့်အစုံ</th>
                    <th scope="col">ကော်မရှင်ခွင့်ပြုစာ အမှတ်</th>
                    <th scope="col">ကော်မရှင်ခွင့်ပြု ရက်</th>
                    <th scope="col">နေထိုင်ခွင့်သက်တမ်းတိုးအကြိမ်ရေ</th>
                    <th scope="col">နုတ်ထွက်တင်ပြသည့်နေ့</th>
                </tr>
            </thead>
            <tbody id="change_body">
                @foreach ($appointedEmployee as $emp)
                    @php
                        $profile = $emp->profile;
                        $work_d = \Carbon\Carbon::parse($emp->StartWorkingDate)->diff($emp->EndWorkingDate);

                        if ($work_d->d >= 27) {
                            $work_d->m += 1; // Add 1 to the month count
                        }

                        $w_year = $work_d->y ? $work_d->y .' နှစ် ': '';
                        $w_month = $work_d->m ? $work_d->m .' လ ': '';
                        $w_day = '';
                    @endphp
                    <tr>
                        <th scope="row">{{ $i++ }}</th>
                        <td class="com_name">{{ $profile->CompanyName }}</td>
                        <td>{{ $profile->PermitNo.' ('.en2mm(formatDateMM($profile->PermitDate)).')' }}</td>
                        <td>{{ $profile->user->permit_type_relation->nameMM }}</td>
                        <td>{{ $profile->businessActivity ? $profile->businessActivity->code.' - '.$profile->businessActivity->name : '-' }}</td>
                        <td>{{ $profile->BusinessTypeDes ?: '-' }}</td>
                        <td>{{ $profile->investment_type ? $profile->investment_type->descriptionNameMM : '-' }}</td>
                        <td>{{ $profile->business_system ? $profile->business_system->name : '-' }}</td>
                        <td>{{ $profile->permit_land->LandName }}</td>
                        <td>{{ $emp->LabourName }}</td>
                        <td>{{ $emp->phone }}</td>
                        <td>{{ $emp->email }}</td>
                        <td>{{ $emp->PassportNo }}</td>
                        <td>{{ en2mm(formatDateMM($emp->DateOfBirth)) }}</td>
                        <td>{{ $emp->gender == 1 ? 'ကျား' : 'မ' }}</td>
                        <td>{{ $emp->nationality->NationalityName }}</td>
                        <td>{{ $w_year.$w_month.$w_day }}</td>
                        <td>{{ formatDateMM($emp->StartWorkingDate) }}</td>
                        <td>{{ formatDateMM($emp->EndWorkingDate) }}</td>
                        <td>{{ $emp->MartialStatus == 1 ? 'ရှိ' : 'မရှိ' }}</td>
                        <td>{{ $emp->country->CountryName }}</td>
                        <td>{{ $emp->position->PositionName }}</td>
                        <td>{{ en2mm($emp->salary) }}</td>
                        <td>{{ $emp->LocalAddress }}</td>
                        <td>{{ $emp->ForeignAddress }}</td>
                        <td>{{ $emp->ApproveLetterNo }}</td>
                        <td>{{ formatDateMM($emp->ApproveDate) }}</td>
                        <td>{{ $emp->StayExtensionTime }}</td>
                        <td>{{ formatPeriodMM($emp->departure_date) }}</td>
                    </tr>
                @endforeach
                @foreach ($BO16_approved_labours as $emp)
                    @php
                        $profile = $emp->application_head->profile;
                        $work_d = \Carbon\Carbon::parse($emp->StartWorkingDate)->diff($emp->EndWorkingDate);

                        if ($work_d->d >= 27) {
                            $work_d->m += 1; // Add 1 to the month count
                        }

                        $w_year = $work_d->y ? $work_d->y .' နှစ် ': '';
                        $w_month = $work_d->m ? $work_d->m .' လ ': '';
                        $w_day = '';
                    @endphp
                    <tr>
                        <th scope="row">{{ $i++ }}</th>
                        <td class="com_name">{{ $profile->CompanyName }}</td>
                        <td>{{ $profile->PermitNo.' ('.en2mm(formatDateMM($profile->PermitDate)).')' }}</td>
                        <td>{{ $profile->user->permit_type_relation->nameMM }}</td>
                        <td>{{ $profile->businessActivity ? $profile->businessActivity->code.' - '.$profile->businessActivity->name : '-' }}</td>
                        <td>{{ $profile->BusinessTypeDes ?: '-' }}</td>
                        <td>{{ $profile->investment_type ? $profile->investment_type->descriptionNameMM : '-' }}</td>
                        <td>{{ $profile->business_system ? $profile->business_system->name : '-' }}</td>
                        <td>{{ $profile->permit_land->LandName }}</td>
                        <td>{{ $emp->LabourName }}</td>
                        <td>{{ $emp->phone }}</td>
                        <td>{{ $emp->email }}</td>
                        <td>{{ $emp->PassportNo }}</td>
                        <td>{{ en2mm(formatDateMM($emp->DateOfBirth)) }}</td>
                        <td>{{ $emp->gender == 1 ? 'ကျား' : 'မ' }}</td>
                        <td>{{ $emp->nationality->NationalityName }}</td>
                        <td>{{ $w_year.$w_month.$w_day }}</td>
                        <td>{{ formatDateMM($emp->StartWorkingDate) }}</td>
                        <td>{{ formatDateMM($emp->EndWorkingDate) }}</td>
                        <td>{{ $emp->MartialStatus == 1 ? 'ရှိ' : 'မရှိ' }}</td>
                        <td>{{ $emp->country->CountryName }}</td>
                        <td>{{ $emp->position->PositionName }}</td>
                        <td>{{ en2mm($emp->salary) }}</td>
                        <td>{{ $emp->LocalAddress }}</td>
                        <td>{{ $emp->ForeignAddress }}</td>
                        <td>{{ $emp->ApproveLetterNo }}</td>
                        <td>{{ formatDateMM($emp->application_head->ApprovedDate) }}</td>
                        <td>{{ $emp->StayExtensionTime }}</td>
                        <td>{{ formatPeriodMM($emp->departure_date) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection

@section('scriptsAdmin')
    <script>
        $(document).ready(function() {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            var adminForeignLabourTable = $('#adminAllForeignLabour').DataTable();

            $(document).on('click','#search_btn',function(e){
                let approveFrom = $('#approveFrom').val();
                let approveTo = $('#approveTo').val();
                adminForeignLabourTable.clear().destroy();
                $('#adminAllForeignLabour').empty();

                adminForeignLabourTable = $("#adminAllForeignLabour").DataTable({
                    columns : [
                        { title : 'စဉ်'},
                        { title : 'ကုမ္ပဏီအမည်' },
                        { title : 'ခွင့်ပြုမိန့်/အတည်ပြုမိန့်အမှတ်နှင့်ရက်စွဲ' },
                        { title : 'ခွင့်ပြုမိန့်/အတည်ပြုမိန့်ပုံစံ(Permit Type)' },
                        { title : 'လုပ်ငန်းအမျိုးအစား(ISIC code အရ)' },
                        { title : 'လုပ်ငန်းအမျိုးအစား(ခွင့်ပြုမိန့်/အတည်ပြုမိန့်ပါ)' },
                        { title : 'ရင်းနှီးမြှုပ်နှံမှုပုံစံ' },
                        { title : 'လုပ်ငန်းဆောင်ရွက်မှုစနစ်' },
                        { title : 'လုပ်ငန်းတည်နေရာ' },
                        { title : 'နိုင်ငံခြားသားအမည်' },
                        { title : 'ဖုန်းနံပါတ်' },
                        { title : 'အီးမေးလ်' },
                        { title : 'နိုင်ငံကူးလက်မှတ်အမှတ်' },
                        { title : 'မွေးသက္ကရာဇ်(လရက်နှစ်)' },
                        { title : 'ကျား/မ' },
                        { title : 'နိုင်ငံသား' },
                        { title : 'အလုပ်လုပ်ခွင့်ကာလ' },
                        { title : 'ကော်မရှင့်ခွင့်ပြုသည့်ကာလ(မှ)' },
                        { title : 'ကော်မရှင့်ခွင့်ပြုသည့်ကာလ(အထိ)' },
                        { title : 'အိမ်ထောင် ရှိ/မရှိ' },
                        { title : 'နိုင်ငံကူးလက်မှတ်ထုတ်ပေးသည့်နိုင်ငံ' },
                        { title : 'ဝန်ထမ်းရာထူး' },
                        { title : 'လက်ရှိလစာ' },
                        { title : 'ပြည်တွင်းနေရပ်လိပ်စာအပြည့်အစုံ' },
                        { title : 'ပြည်ပနေရပ်လိပ်စာအပြည့်အစုံ' },
                        { title : 'ကော်မရှင်ခွင့်ပြုစာ အမှတ်' },
                        { title : 'ကော်မရှင်ခွင့်ပြု ရက်' },
                        { title : 'နေထိုင်ခွင့်သက်တမ်းတိုးအကြိမ်ရေ' },
                        { title : 'နုတ်ထွက်တင်ပြသည့်နေ့' },
                    ]
                });

                $.ajax({
                    method:'GET',
                    url: '/exist_foreign_labour_filter/',
                    data:{
                        'approveFrom': approveFrom,
                        'approveTo' : approveTo,
                    },
                    success: function(res){
                        adminForeignLabourTable.clear().draw();
                        let i = 1;
                        if (res.appointedEmployee.length) {
                            $.each(res.appointedEmployee, function (index, emp) {
                                let profile = emp.profile;
                                // Parse dates
                                let startWorkingDate = new Date(emp.StartWorkingDate);
                                let endWorkingDate = new Date(emp.EndWorkingDate);

                                // Calculate the difference in years, months, and days
                                let years = endWorkingDate.getFullYear() - startWorkingDate.getFullYear();
                                let months = endWorkingDate.getMonth() - startWorkingDate.getMonth();
                                let days = endWorkingDate.getDate() - startWorkingDate.getDate();

                                // Adjust months and years if necessary
                                if (days < 0) {
                                    months -= 1;
                                    days += new Date(endWorkingDate.getFullYear(), endWorkingDate.getMonth(), 0).getDate();
                                }
                                if (months < 0) {
                                    years -= 1;
                                    months += 12;
                                }

                                // If days exceed 27, add one to months (following your PHP logic)
                                if (days >= 27) {
                                    months += 1;
                                    days = 0;  // reset days as per logic
                                }

                                // Format the output like in PHP
                                let w_year = years ? years + ' နှစ် ' : '';
                                let w_month = months ? months + ' လ ' : '';
                                let w_day = days ? days + ' ရက် ' : '';
                                body = `<tr>
                                    <td>${ i++ }</td>
                                    <td>${ profile.CompanyName}</td>
                                    <td>${ profile.PermitNo} (${en2mm_date(profile.PermitDate)})</td>
                                    <td>${ profile.user.permit_type_relation.nameMM }</td>
                                    <td>${ profile.business_activity ? profile.business_activity.code + ' - ' + profile.business_activity.name : '-' }</td>
                                    <td>${ profile.BusinessTypeDes ? profile.BusinessTypeDes : '-' }</td>
                                    <td>${ profile.investment_type ? profile.investment_type.descriptionNameMM : '-' }</td>
                                    <td>${ profile.business_system ? profile.business_system.name : '-' }</td>
                                    <td>${ profile.permit_land.LandName }</td>
                                    <td>${ emp.LabourName }</td>
                                    <td>${ emp.phone }</td>
                                    <td>${ emp.email }</td>
                                    <td>${ emp.PassportNo }</td>
                                    <td>${ en2mm_date(emp.DateOfBirth) }</td>
                                    <td>${ emp.gender == 1 ? 'ကျား' : 'မ' }</td>
                                    <td>${ emp.nationality.NationalityName }</td>
                                    <td>${ w_year+w_month+w_day }</td>
                                    <td>${ en2mm_date(emp.StartWorkingDate) }</td>
                                    <td>${ en2mm_date(emp.EndWorkingDate) }</td>
                                    <td>${ emp.MartialStatus == 1 ? 'ရှိ' : 'မရှိ' }</td>
                                    <td>${ emp.country.CountryName }</td>
                                    <td>${ emp.position.PositionName }</td>
                                    <td>${ emp.salary }</td>
                                    <td>${ emp.LocalAddress }</td>
                                    <td>${ emp.ForeignAddress }</td>
                                    <td>${ emp.ApproveLetterNo }</td>
                                    <td>${ en2mm_date(emp.ApproveDate) }</td>
                                    <td>${ emp.StayExtensionTime }</td>
                                    <td>${ en2mm_date(emp.departure_date) }</td>
                                </tr>`;
                                adminForeignLabourTable.row.add($(body));
                            });
                        }
                        if (res.BO16_approved_labours.length) {
                            $.each(res.BO16_approved_labours, function (index, emp) {
                                let profile = emp.application_head.profile;
                                // Parse dates
                                let startWorkingDate = new Date(emp.StartWorkingDate);
                                let endWorkingDate = new Date(emp.EndWorkingDate);

                                // Calculate the difference in years, months, and days
                                let years = endWorkingDate.getFullYear() - startWorkingDate.getFullYear();
                                let months = endWorkingDate.getMonth() - startWorkingDate.getMonth();
                                let days = endWorkingDate.getDate() - startWorkingDate.getDate();

                                // Adjust months and years if necessary
                                if (days < 0) {
                                    months -= 1;
                                    days += new Date(endWorkingDate.getFullYear(), endWorkingDate.getMonth(), 0).getDate();
                                }
                                if (months < 0) {
                                    years -= 1;
                                    months += 12;
                                }

                                // If days exceed 27, add one to months (following your PHP logic)
                                if (days >= 27) {
                                    months += 1;
                                    days = 0;  // reset days as per logic
                                }

                                // Format the output like in PHP
                                let w_year = years ? years + ' နှစ် ' : '';
                                let w_month = months ? months + ' လ ' : '';
                                let w_day = days ? days + ' ရက် ' : '';

                                body = `<tr>
                                    <td>${ i++ }</td>
                                    <td>${ profile.CompanyName}</td>
                                    <td>${ profile.PermitNo} (${en2mm_date(profile.PermitDate)})</td>
                                    <td>${ profile.user.permit_type_relation.nameMM }</td>
                                    <td>${ profile.business_activity ? profile.business_activity.code + ' - ' + profile.business_activity.name : '-' }</td>
                                    <td>${ profile.BusinessTypeDes ? profile.BusinessTypeDes : '-' }</td>
                                    <td>${ profile.investment_type ? profile.investment_type.descriptionNameMM : '-' }</td>
                                    <td>${ profile.business_system ? profile.business_system.name : '-' }</td>
                                    <td>${ profile.permit_land.LandName }</td>
                                    <td>${ emp.LabourName }</td>
                                    <td>${ emp.phone }</td>
                                    <td>${ emp.email }</td>
                                    <td>${ emp.PassportNo }</td>
                                    <td>${ en2mm_date(emp.DateOfBirth) }</td>
                                    <td>${ emp.gender == 1 ? 'ကျား' : 'မ' }</td>
                                    <td>${ emp.nationality.NationalityName }</td>
                                    <td>${ w_year+w_month+w_day }</td>
                                    <td>${ en2mm_date(emp.StartWorkingDate) }</td>
                                    <td>${ en2mm_date(emp.EndWorkingDate) }</td>
                                    <td>${ emp.MartialStatus == 1 ? 'ရှိ' : 'မရှိ' }</td>
                                    <td>${ emp.country.CountryName }</td>
                                    <td>${ emp.position.PositionName }</td>
                                    <td>${ emp.salary }</td>
                                    <td>${ emp.LocalAddress }</td>
                                    <td>${ emp.ForeignAddress }</td>
                                    <td>${ emp.ApproveLetterNo }</td>
                                    <td>${ en2mm_date(emp.ApproveDate) }</td>
                                    <td>${ emp.StayExtensionTime }</td>
                                    <td>${ en2mm_date(emp.departure_date) }</td>
                                </tr>`;
                                adminForeignLabourTable.row.add($(body));
                            });
                        }
                        adminForeignLabourTable.draw();
                    }
                });
            });
        });

        $(document).on('click','#existingForeignExcelReport', function(e){
            e.preventDefault();
            let approveFrom = $('#approveFrom').val();
            let approveTo = $('#approveTo').val();
            inputData = {
                'approveFrom': approveFrom,
                'approveTo': approveTo,
            };
            $.ajax({
                method: 'GET',
                url: '/existing_foreign_labour_export',
                data: inputData,
                xhrFields: {
                    responseType: 'blob'
                },
                success: function (blob) {
                    var url = URL.createObjectURL(blob);
                    var a = document.createElement('a');
                    a.href = url;
                    a.download = 'existing-foreign_labour-report.xlsx';
                    a.style.display = 'none';
                    document.body.appendChild(a);
                    a.click();
                    URL.revokeObjectURL(url);
                    document.body.removeChild(a);
                },
            });
        });
    </script>
    <style>
        .modal-body {
            overflow-y: auto; /* Add vertical scroll if needed */
            max-height: 70vh; /* Limit the maximum height of the modal body */
        }
        .text-center{
            text-align: center;
        }
    </style>
@endsection
