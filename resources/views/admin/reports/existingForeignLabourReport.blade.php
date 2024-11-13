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
            <div class="col-12" class="text-right">
                <a href="/showApplication/9" class="btn" style="background: gray;color:white;">Back</a>
                <button id="excelReport" class="btn btn-success"><i class="fa fa-solid fa-download"></i>  Export Excel</button>
                <input type="hidden" value="{{$key}}" id="export_key">
            </div>
        </div>
        <div id="existing_foreign_labour_export" class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog"
        aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        Select Headers to Export Excel
                    </div>
                    <div class="modal-body m-2">
                        <div class="col">
                            <div class="row" id="checkboxContainer">

                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button class="btn btn-primary" id="customColumnsExport">Export</button>
                    </div>
                </div>
            </div>
        </div>
        <table class="table w-100 table-bordered text-center display" id="adminAllForeignLabour">
            <thead id="change_header">
                <tr>
                    <th scope="col">စဉ်</th>
                    <th scope="col">ကုမ္ပဏီအမည်</th>
                    <th scope="col">ခွင့်ပြုမိန့်/အတည်ပြုမိန့် အမှတ်နှင့် ရက်စွဲ</th>
                    <th scope="col">ခွင့်ပြုမိန့်/အတည်ပြုမိန့် ပုံစံ(Permit Type)</th>
                    <th scope="col">လုပ်ငန်းအမျိုးအစား (ISIC code အရ)</th>
                    <th scope="col">လုပ်ငန်းအမျိုးအစား (ခွင့်ပြုမိန့်/အတည်ပြုမိန့်ပါ)</th>
                    <th scope="col">ရင်းနှီးမြှုပ်နှံမှုပုံစံ</th>
                    <th scope="col">လုပ်ငန်း ဆောင်ရွက်မှုစနစ်</th>
                    <th scope="col">လုပ်ငန်းတည်နေရာ</th>
                    <th scope="col">နိုင်ငံခြားသားအမည်</th>
                    <th scope="col">ဖုန်းနံပါတ်</th>
                    <th scope="col">အီးမေးလ်</th>
                    <th scope="col">နိုင်ငံကူးလက်မှတ်အမှတ်</th>
                    <th scope="col">မွေးသက္ကရာဇ် (လရက်နှစ်)</th>
                    <th scope="col">ကျား/မ</th>
                    <th scope="col">နိုင်ငံသား</th>
                    <th scope="col">အလုပ်လုပ်ခွင့်ကာလ</th>
                    <th scope="col">ကော်မရှင့်ခွင့်ပြုသည့်ကာလ(မှ)</th>
                    <th scope="col">ကော်မရှင့်ခွင့်ပြုသည့်ကာလ (အထိ)</th>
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
                        $profile = $emp->profile->where('status', 2)->first();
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
                        $profile = $emp->application_head->profile->where('status', 2)->first();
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

                let report_no = $('#foreign_report_no').val();

                let year = $('#yearSelect').val();
                let month = $('#monthSelect').val();
                let year_month = year + '-' + month;

                let header = '';
                let body = '';

                if(report_no == 0){

                    let fromDate = $('#fromDate').val();
                    let toDate = $('#toDate').val();
                    let approveFromDate = $('#approveFromDate').val();
                    let approveToDate = $('#approveToDate').val();
                    let search = $('#searchData').val();
                    // let country_id = $('#country_id').val();
                    let sector_id = $('#sector_id').val();
                    let nationality_id = $('#nationality_id').val();
                    // let zone_id = $('#zone_id').val();
                    let businessType_id = $('#businessType_id').val();

                    adminForeignLabourTable.clear().destroy();
                    $('#adminAllForeignLabour').empty();

                    adminForeignLabourTable = $("#adminAllForeignLabour").DataTable({
                        columns : [
                            {title: 'No'},
                            {title: 'Company Name'},
                            {title: 'Permit/Endorsement No. and Date'},
                            {title: 'Business Sector'},
                            { title : 'Business Type' },
                            { title : 'Investment location' },
                            // { title : 'Business Zone' },
                            { title : 'Form of Investment' },
                            { title : 'Labour Name' },
                            { title : 'Nationality' },
                            { title : 'Gender' },
                            { title : 'Passport' },
                            { title : 'Position' },
                            { title : 'Work Duration' },
                            // { title : 'Approved Letter No. and Date' },
                            { title : 'Education' },
                            { title : 'Passport Duration' },
                            { title : 'Stay Duration' },
                            { title : 'Arrival Date to Myanmar' },
                            { title : 'Apply Date' },
                            { title : 'Approve Date' },
                            { title : 'Proposal Appointed Local Labours' },
                            { title : 'Proposal Appointed Foreign Labours' },
                            { title : 'Actual Appointed Local Labours' },
                            { title : 'Actual Appointed Foreign Labours' },
                        ]
                    });

                    $.ajax({
                        method:'GET',
                        url: '/foreign_labour_filter/',
                        data:{
                            'report_no': report_no,
                            'year_month': year_month,
                            'fromDate' : fromDate,
                            'toDate' : toDate,
                            'approveFromDate': approveFromDate,
                            'approveToDate' : approveToDate,
                            // 'country_id': country_id,
                            'sector_id': sector_id,
                            'nationality_id': nationality_id,
                            // 'zone_id': zone_id,
                            'businessType_id': businessType_id,
                            'search': search
                        },
                        success: function(res){
                            adminForeignLabourTable.clear().draw();
                            if(res.companies.length){
                                $.each(res.companies, function (index, company) {
                                    let year = company.working_year ? company.working_year + 'နှစ်' :'';
                                    let month = company.working_month ? company.working_month +'လ' :'';
                                    //tempory hide approveLetter in table
                                    let approveLetter = (company.ApprovedLetterNo == null && company.ApprovedDate == null) ? '-' : (company.ApprovedLetterNo + '/' + company.ApprovedDate);
                                    let education = (company.edubackground ? company.edubackground + ',' : '' )+
                                        (company.degreeName ? company.degreeName + ',' : '') +
                                        (company.major ? company.major + ',' : '' )+
                                        (company.certificateNo ? company.certificateNo + ',' : '')+
                                        (company.InstitutionName ? company.InstitutionName : '');

                                    let investmentType = company.InvestmentType == 1 ? 'Wholly Myanmar Citizen Investment' :
                                        (company.InvestmentType == 2 ? 'Wholly Foreign Owned' :
                                        (company.InvestmentType == 3 ? 'Myanmar Citizen Investment' : 'Joint Venture'));
                                    body = `<tr>
                                        <td>${ ++index}</td>
                                        <td>${ company.companyname}</td>
                                        <td>${ company.PermitNo} (${en2mm_date(company.PermitDate)})</td>
                                        <td>${ company.sectorName} </td>
                                        <td>${ company.BusinessTypeDes}</td>
                                        <td>${ company.LandName}</td>
                                        <td>${ investmentType }</td>
                                        <td>${ company.labourname}</td>
                                        <td>${ company.NationalityName}</td>
                                        <td>${ company.gender == 0? 'Male' : 'Female'}</td>
                                        <td>${ company.PassportNo}</td>
                                        <td>${ company.PositionName}</td>
                                        <td> ${ year + month }</td>

                                        <td>${ education}</td>
                                        <td>${ en2mm_date(company.PassportExpireDate)} အထိ</td>
                                        <td>${ en2mm_date(company.StayExpireDate)} အထိ</td>
                                        <td>${ en2mm_date(company.ArrivalDate)}</td>
                                        <td>${ en2mm_date(company.FirstApplyDate)}</td>
                                        <td>${ company.approve_date ? en2mm_date(company.approve_date) : '-'}</td>
                                        <td>${ res.proposal_local_labours[company.profile_id]}</td>
                                        <td>${ res.proposal_foreign_labours[company.profile_id]}</td>
                                        <td>${ res.actual_local_labours[company.profile_id]}</td>
                                        <td class="text-center">${ res.actual_foreign_labours[company.profile_id]}</td>
                                    </tr>`;

                                    adminForeignLabourTable.row.add($(body));
                                });
                                adminForeignLabourTable.draw();
                            }
                        }
                    });
                }
            });
        });
        $(document).on('click','#customColumnsExport',function(e){
            // console.log('All export columns in array:',exportColumns);
            let key = $('#export_key').val();
            let report_no = $('#foreign_report_no').val();
            let fromDate = $('#fromDate').val();
            let toDate = $('#toDate').val();
            let approveFromDate = $('#approveFromDate').val();
            let approveToDate = $('#approveToDate').val();
            let search = $('#searchData').val();
            // let country_id = $('#country_id').val();
            let sector_id = $('#sector_id').val();
            let nationality_id = $('#nationality_id').val();
            // let zone_id = $('#zone_id').val();
            let businessType_id = $('#businessType_id').val();

            let inputData = {
                'report_no' : report_no,
                'fromDate' : fromDate,
                'toDate' : toDate,
                'approveFromDate' : approveFromDate,
                'approveToDate' : approveToDate,
                'search' : search,
                'columns' : exportColumns,
                // 'country_id' : country_id,
                'sector_id' : sector_id,
                'nationality_id' : nationality_id,
                // 'zone_id' : zone_id,
                'businessType_id' : businessType_id
            };
            $.ajax({
                method: 'GET',
                url: '/export_excel/'+ key,
                data: inputData,
                xhrFields: {
                    responseType: 'blob'
                },
                success: function (blob) {
                    // report_no == 0
                    var url = URL.createObjectURL(blob);
                    var a = document.createElement('a');
                    a.href = url;
                    a.download = 'foreign-labour-report.xlsx';
                    a.style.display = 'none';
                    document.body.appendChild(a);
                    a.click();
                    URL.revokeObjectURL(url);
                    document.body.removeChild(a);
                    $('#foreign_labour_export').modal('hide');
                },
            });

        });
        $(document).on('click','#excelReport', function(e){
            e.preventDefault();
            let key = $('#export_key').val();
            let report_no = $('#foreign_report_no').val();

            let inputData = null;
            if(report_no == 0){
                $("#foreign_labour_export").modal("show");
            }else{
                let year = $('#yearSelect').val();
                let month = $('#monthSelect').val();
                let year_month = year + '-' + month;
                inputData = {
                    'year_month': year_month,
                    'report_no': report_no,
                };
            }

            $.ajax({
                method: 'GET',
                url: '/export_excel/'+ key,
                data: inputData,
                xhrFields: {
                    responseType: 'blob'
                },
                success: function (blob) {
                    if(report_no == 1){
                        var url = URL.createObjectURL(blob);
                        var a = document.createElement('a');
                        a.href = url;
                        a.download = 'general-labour-report.xlsx';
                        a.style.display = 'none';
                        document.body.appendChild(a);
                        a.click();
                        URL.revokeObjectURL(url);
                        document.body.removeChild(a);
                    }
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
