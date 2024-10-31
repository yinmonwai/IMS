@extends('layouts.adminLayout')
@section('content')
    <link href="{{ asset('backend/css/lib/themify-icons.css') }}" rel="stylesheet">
    <link href="{{ asset('backend/css/lib/owl.carousel.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('backend/css/lib/owl.theme.default.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('backend/css/lib/weather-icons.css') }}" rel="stylesheet" />
    <link href="{{ asset('backend/css/lib/helper.css') }}" rel="stylesheet">
    <link href="{{ asset('backend/css/style.css') }}" rel="stylesheet">

    <div class="d-flex justify-content-between align-items-center">
        <h1 class="mb-4">Foreign Labour Information Report</h1>
    </div>

    <div class="mb-1">
        <div class="form-group row">
            <div class="col-12" class="text-right">
                <a href="/showApplication/9" class="btn" style="background: gray;color:white;">Back</a>
                <button id="excelReport" class="btn btn-success"><i class="fa fa-solid fa-download"></i>  Export Excel</button>
                <input type="hidden" value="{{$key}}" id="export_key">

                <div class="row mb-3">
                    <div class="col-sm-2">
                        <select class="form-select" name="foreign_report_no" id="foreign_report_no" style="height: 41px;">
                            <option value="0">Default</option>
                            <option value="1">General</option>
                            <option value="2">Nationality</option>
                            <option value="3">Company</option>
                        </select>
                    </div>
                    <div class="col-sm-10">
                        <div class="row" id="defaultLayout" style="background-color: white;">
                            <label class="w-10 m-2">Apply From:</label>
                            <input type="date" class="form-control w-15" id="fromDate" name="fromDate" style="border-radius:7px;"/>
                            <label class="w-10 m-2">Apply To:</label>
                            <input type="date" class="form-control w-15" id="toDate" name="toDate" style="border-radius:7px;"/>

                            {{-- <div class="w-20">
                                <select name="country_id" id="country_id" class="form-select">
                                    <option value="">Select Country</option>
                                    @foreach ($countries as $country)
                                        <option value="{{ $country->id }}">{{ $country->CountryName }}</option>
                                    @endforeach
                                </select>
                            </div> --}}
                            <div class="w-15">
                                <select name="sector_id" id="sector_id" class="form-select">
                                    <option value="">Select Sector</option>
                                    @foreach ($sectors as $sector)
                                        <option value="{{ $sector->id }}">{{ $sector->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="w-20">
                                <select name="nationality_id" id="nationality_id" class="form-select">
                                    <option value="">Select Nationality</option>
                                    @foreach ($nationalities as $nationality)
                                        <option value="{{ $nationality->id }}">{{ $nationality->NationalityName }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="w-20 m-2">
                                <select id="region_id" class="form-select businessRegion">
                                    <option value="">Select Region</option>
                                    @foreach ($regions as $region)
                                        <option value="{{ $region->id }}">{{ $region->RegionName }}</option>
                                    @endforeach
                                </select>
                            </div>
                            {{-- <div class="w-20 mt-2">
                                <select id="zone_id" class="form-select businessZone" disabled>
                                    <option value="">Select Zone</option>
                                </select>
                            </div> --}}
                            <div class="w-20 mt-2">
                                <select name="businessType_id" id="businessType_id" class="form-select">
                                    <option value="">Select BusinessType</option>
                                    @foreach ($businessTypes as $businessType)
                                        <option value="{{ $businessType->id }}">{{ $businessType->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <label class="w-10 m-2">Approve From:</label>
                            <input type="date" class="form-control w-15" id="approveFromDate" name="approveFromDate" style="border-radius:7px;"/>
                            <label class="w-10 m-2">Approve To:</label>
                            <input type="date" class="form-control w-15" id="approveToDate" name="ApproveToDate" style="border-radius:7px;"/>

                            <input type="text" class="form-control w-20 mt-2" id="searchData" name="searchData" placeholder="Search(Company Name,Permit No)" style="border-radius:7px;margin:0px 0px 3px 2px;"/>

                            <div class="w-15">
                                <button type="submit" id="search_btn" class="btn btn-primary m-2">
                                    <i class="fa fa-solid fa-search"></i> Search
                                </button>
                            </div>

                        </div>

                        <div class="row d-none" id="customYearMonth">
                            <label for="" class="w-5 m-2">Year:</label>
                            <select id="yearSelect" class="form-select w-10">
                                <!-- Populate with years -->
                            </select>
                            <label for="" class="w-5" style="margin:8px 15px 0px 0px;">Month: </label>
                            <select id="monthSelect" class="form-select w-10">
                                <option value="01">January</option>
                                <option value="02">February</option>
                                <option value="03">March</option>
                                <option value="04">April</option>
                                <option value="05">May</option>
                                <option value="06">June</option>
                                <option value="07">July</option>
                                <option value="08">August</option>
                                <option value="09">September</option>
                                <option value="10">October</option>
                                <option value="11">November</option>
                                <option value="12">December</option>
                            </select>
                            <div class="col w-20">
                                <button type="submit" id="search_btn" class="btn btn-primary">
                                    <i class="fa fa-solid fa-search"></i> Search
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div id="foreign_labour_export" class="modal fade" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" role="dialog"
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

        <table class="table w-100 table-bordered text-center display" id="adminForeignLabour">
            <thead id="change_header">
                <tr>
                    <th scope="col">No</th>
                    <th scope="col">Company Name</th>

                    <th scope="col">Permit/Endorsement No. and Date</th>
                    <th scope="col">Business Sector</th>
                    <th scope="col">Business Type</th>
                    <th scope="col">Investment location</th>
                    {{-- <th scope="col">Business Zone</th> --}}
                    <th scope="col">Form of Investment</th>

                    <th scope="col">Labour Name</th>
                    <th scope="col">Nationality</th>
                    <th scope="col">Gender</th>
                    <th scope="col">Passport</th>
                    <th scope="col">Position</th>
                    <th scope="col">Work Duration</th>
                    {{-- <th scope="col">Approved Letter No. and Date</th> --}}

                    <th scope="col">Education</th>
                    <th scope="col">Passport Duration</th>
                    <th scope="col">Stay Duration</th>
                    <th scope="col">Arrival Date to Myanmar</th>
                    <th scope="col">Apply Date</th>
                    <th scope="col">Approve Date</th>

                    <th scope="col">Proposal Appointed Local Labours</th>
                    <th scope="col">Proposal Appointed Foreign Labours</th>
                    <th scope="col">Actual Appointed Local Labours</th>
                    <th scope="col">Actual Appointed Foreign Labours</th>
                </tr>
            </thead>
            <tbody id="change_body">
                @foreach ($companies as $company)
                <tr>
                    <th scope="row">{{ $i++ }}</th>
                    <td class="com_name">{{$company->companyname}}</td>

                     {{-- <td>{{ $company->PermitNo }} / {{ $company->PermitDate }}</td> --}}

                     <td>
                        {{ en2mm($company->PermitNo) }}

                        {{$company->PermitDate ? '( '.en2mm(DateTime::createFromFormat('Y-m-d',  $company->PermitDate)->format('d-m-Y')).')' : ''}}

                    </td>
                    <td>{{ $company->sectorName }}</td>
                    <td>
                        {{-- {{ $company->businessType }},  --}}
                        {{ $company->BusinessTypeDes }}
                    </td>
                    <td>{{ $company->LandName }}</td>
                    {{-- <td>{{ $company->businessZone }}</td> --}}

                    @if($company->InvestmentType == 1)
                        <td>Wholly Myanmar Citizen Investment</td>
                    @endif
                    @if($company->InvestmentType == 2)
                        <td>Wholly Foreign Owned</td>
                    @endif
                    @if($company->InvestmentType == 3)
                        <td>Myanmar Citizen Investment</td>
                    @endif
                    @if($company->InvestmentType == 4)
                        <td>Joint Venture</td>
                    @endif
                    <td class="labour_name">{{$company->labourname}}</td>

                    <td class="country_name">{{$company->NationalityName}}</td>
                    <td class="gender">{{$company->gender == 0 ? 'Male' : 'Female' }}</td>
                    <td class="passport">{{$company->PassportNo}}</td>
                    <td class="position">{{$company->PositionName}}</td>
                    <td class="work_duration">
                        {{$company->working_year ? $company->working_year.' နှစ် ' : ''}}
                        {{$company->working_month? $company->working_month.' လ' : ''}}
                    </td>

                    {{-- <td>{{ $company->ApprovedLetterNo }} / {{ $company->ApprovedDate }}</td> --}}

                    <td class="education">
                        {{$company->edubackground ? $company->edubackground. ', ' : ''}}
                        {{$company->degreeName ? $company->degreeName. ', ' : ''}}
                        {{$company->major ? $company->major. ', ' : ''}}<br>
                        {{$company->certificateNo ? $company->certificateNo. ', ' : ''}}
                        {{$company->InstitutionName  ? $company->InstitutionName : ''}}
                    </td>

                    <td class="passportdate">{{ en2mm(\Carbon\Carbon::parse($company->PassportExpireDate)->format('d-m-Y')).' အထိ' }}</td>


                    <td class="stay">{{ en2mm(\Carbon\Carbon::parse($company->StayExpireDate)->format('d-m-Y')).' အထိ' }}</td>



                    <td class="arrive">{{ en2mm(\Carbon\Carbon::parse($company->ArrivalDate)->format('d-m-Y')) }}</td>



                    <td class="first_apply">{{ en2mm(\Carbon\Carbon::parse($company->FirstApplyDate)->format('d-m-y')) }}</td>
                    <td class="approve">{{ $company->approve_date ? en2mm(\Carbon\Carbon::parse($company->approve_date)->format('d-m-y')) : '-' }}</td>

                    <td class="local">{{$proposal_local_labours[$company->profile_id]}}</td>
                    <td class="foreign">{{$proposal_foreign_labours[$company->profile_id]}}</td>
                    <td class="a_local">{{$actual_local_labours[$company->profile_id]}}</td>
                    <td class="a_foreign">{{$actual_foreign_labours[$company->profile_id]}}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection

@section('scriptsAdmin')
    <script>
        const yearSelect = document.getElementById("yearSelect");

        // Populate years
        const currentYear = new Date().getFullYear();
        for (let year = currentYear - 10; year <= currentYear + 10; year++) {
            const option = document.createElement("option");
            option.value = year;
            option.textContent = year;
            yearSelect.appendChild(option);
        }
        // checkbox modal
        const checkboxData = [
            { label: "ကုမ္ပဏီအမည်", value: "1" },
            { label: "ခွင့်ပြုမိန့်/အတည်ပြုမိန့်အမှတ်နှင့် ရက်စွဲ", value: "2" },
            { label: "လုပ်ငန်းအမျိုးအစား", value: "3"},
            { label: "ရင်းနှီးမြုပ်နှံသည့် အရပ်ဒေသ", value: "4"},
            { label: "အလုပ်သမားအမည်", value: "5"},
            { label: "နိုင်ငံ", value: "6"},
            { label: "လိင်", value: "7"},
            { label: "နိုင်ငံကူးလက်မှတ်", value: "8"},
            { label: "ရာထူး", value: "9"},
            { label: "ခန့်ထားမည့်ကာလ", value: "10"},
            { label: "ကော်မရှင်ခွင့်ပြုစာအမှတ်နှင့် ရက်စွဲ", value: "11"},
            { label: "ပညာရေး", value: "12"},
            { label: "နိုင်ငံကူးလက်မှတ် သက်တမ်း", value: "13"},
            { label: "နေထိုင်ခွင့် ကာလ", value: "14"},
            { label: "မြန်မာပြည်သို့ရောက်ရှိသည့်နေ့", value: "15"},
            { label: "လျှောက်ထားသည့်နေ့", value: "16"},
            { label: "အဆိုပြုချက်ပါစာရင်း (ပြည်တွင်း)", value: "17"},
            { label: "အဆိုပြုချက်ပါစာရင်း (ပြည်ပ)", value: "18"},
            { label: "ခန့်ထားပြီးစာရင်း (ပြည်တွင်း)", value: "19"},
            { label: "ခန့်ထားပြီးစာရင်း (ပြည်ပ)", value: "20"},
            { label: "လက်ခံသည့်နေ့", value: "21"}
        ];

        const checkboxContainer = $("#checkboxContainer");

        checkboxData.forEach((data,index) => {
            const label = $("<label>");
            const checkbox = $("<input>").attr("type", "checkbox").addClass("m-2 checkbox-item").val(data.value);

            label.append(checkbox);
            label.append(document.createTextNode(data.label));
            checkboxContainer.append(label);
        });

        let exportColumns = [];

        checkboxContainer.on("change", "input[type='checkbox']", function() {
            const selectedValue = $(this).val();
            if ($(this).is(":checked")) {
                exportColumns.push(selectedValue);
                console.log('Export Columns number:',exportColumns);
            }else{
                const index = exportColumns.indexOf(selectedValue);
                if (index !== -1) {
                    exportColumns.splice(index, 1);
                }
            }
        });

        $(document).ready(function() {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            var adminForeignLabourTable = $('#adminForeignLabour').DataTable();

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
                    $('#adminForeignLabour').empty();

                    adminForeignLabourTable = $("#adminForeignLabour").DataTable({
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
                }else if(report_no == 1){
                    $.ajax({
                        method:'GET',
                        url: '/foreign_labour_filter/',
                        data:{
                            'year_month': year_month,
                            'report_no':report_no
                        },
                        success: function(res){
                            // console.log('Year and month',res.year,res.month);
                            adminForeignLabourTable.clear().destroy();
                            $('#adminForeignLabour').empty();

                            let year = res.year;
                            let month = res.month;
                            let appliedLabours = res.appliedLabours ? res.appliedLabours : '-';
                            let appliedCompanies = res.appliedCompanies ? res.appliedCompanies : '-';
                            let approvedLabours = res.approvedLabours ? res.approvedLabours : '-';
                            let approvedCompanies = res.approvedCompanies ? res.approvedCompanies : '-';
                            let rejectedLabours = res.rejectedLabours ? res.rejectedLabours : '-';
                            let rejectedCompanies = res.rejectedCompanies ? res.rejectedCompanies : '-';

                            adminForeignLabourTable = $("#adminForeignLabour").DataTable({
                                columns : [
                                    {title: 'ကုမ္ပဏီ'},
                                    {title: 'လူဦးရေ'},
                                    {title: 'ကုမ္ပဏီ'},
                                    {title: 'လူဦးရေ'},
                                    {title: 'ကုမ္ပဏီ'},
                                    {title: 'လူဦးရေ'}
                                ],
                                columnDefs : [
                                    { targets : "_all", className : "text-center" }
                                ]
                            });

                            $("#adminForeignLabour thead").prepend(`
                                <tr><th colspan="7" class="text-center"> ${year} ခုနှစ်၊ ${month} လအတွင်း နိုင်ငံခြားသားဝန်ထမ်းခန့်ထားမှုစာရင်း</th></tr>
                                <tr><th colspan="2" class="text-center">လျှောက်ထားသည့်အရေအတွက်</th>
                                    <th colspan="2" class="text-center">ခွင့်ပြုသည့်အရေအတွက်</th>
                                    <th colspan="2" class="text-center">ခွင့်မပြုသည့်အရေအတွက်</th>
                                </tr>
                            `);

                            body = '<tr>'+
                                    '<td>'+ appliedCompanies +'</td>'+
                                    '<td>'+ appliedLabours +'</td>'+
                                    '<td>'+ approvedCompanies +'</td>'+
                                    '<td>'+ approvedLabours +'</td>'+
                                    '<td>'+ rejectedCompanies +'</td>'+
                                    '<td class="text-center">'+ rejectedLabours +'</td>'+
                                '</tr>'
                                ;
                            adminForeignLabourTable.row.add($(body)).draw();
                        }
                    });
                }else if(report_no == 2){
                    $.ajax({
                        method:'GET',
                        url: '/foreign_labour_filter/',
                        data:{
                            'year_month': year_month,
                            'report_no':report_no
                        },
                        success: function(res){

                            adminForeignLabourTable.clear().destroy();
                            $('#adminForeignLabour').empty();

                            let year = res.year;
                            let month = res.month;
                            // console.log("Nationalities and labours",res.approvedNationalityLabours);
                            adminForeignLabourTable = $("#adminForeignLabour").DataTable({
                                columns : [
                                    {title: 'စဉ်'},
                                    {title: 'နိုင်ငံသား'},
                                    {title: 'အရေအတွက်'},
                                    {title: 'ရာခိုင်နှုန်း'}
                                ],
                                columnDefs : [
                                    { targets : "_all", className : "text-center" }
                                ]
                            });

                            $("#adminForeignLabour thead").prepend(`<tr><th colspan="4" class="text-center"> ${year} ခုနှစ်၊ ${month} လအတွင်း နိုင်ငံခြားသားဝန်ထမ်းခန့်ထားမှုစာရင်း</th></tr>`);

                            if(res.approvedNationalityLabours.length){

                                $.each(res.approvedNationalityLabours, function (index, data) {
                                    let percentage = 0;
                                    if(data.count){
                                        percentage = ((data.count / res.wholeCount ) * 100).toFixed(2);
                                    }
                                    body = `<tr>
                                        <td>${ ++index }</td>
                                        <td>${ data.NationalityName }</td>
                                        <td>${ data.count }</td>
                                        <td class="text-center">${ percentage } % </td>
                                    </tr>`;

                                    adminForeignLabourTable.row.add($(body));

                                });
                                adminForeignLabourTable.draw();
                            }
                        }
                    });
                }else if(report_no == 3){
                    $.ajax({
                        method:'GET',
                        url: '/foreign_labour_filter/',
                        data:{
                            'year_month': year_month,
                            'report_no':report_no
                        },
                        success: function(res){
                            let year = res.year;
                            let month = res.month;

                            adminForeignLabourTable.clear().destroy();
                            $('#adminForeignLabour').empty();

                            adminForeignLabourTable = $("#adminForeignLabour").DataTable({
                                columns : [
                                    { title : 'စဉ်' },
                                    { title : 'ကုမ္ပဏီအမည်' },
                                    { title : 'ခွင့်ပြုမိန့်/အတည်ပြုမိန့်အမှတ်နှင့်ရက်စွဲ' },
                                    { title : 'ခန့်ထားသူဦးရေ' }
                                ],
                                columnDefs : [
                                    { targets : "_all", className : "text-center" }
                                ]
                            });

                            $("#adminForeignLabour thead").prepend(`<tr><th colspan="4" class="text-center"> ${year} ခုနှစ်၊ ${month} လအတွင်း နိုင်ငံခြားသားဝန်ထမ်းခန့်ထားမှုစာရင်း</th></tr>`);

                            // header ='<tr>'+
                            //             '<th colspan="4" class="text-center">'+ year +' ခုနှစ်၊ '+ month +' လအတွင်း နိုင်ငံခြားသားဝန်ထမ်းခန့်ထားမှုစာရင်း</th>'+
                            //         '</tr>'+
                            //         '<tr>'+
                            //             '<th class="text-center">စဉ်</th>'+
                            //             '<th class="text-center">ကုမ္ပဏီအမည်</th>'+
                            //             '<th class="text-center">ခွင့်ပြုမိန့်/အတည်ပြုမိန့်အမှတ်နှင့်ရက်စွဲ</th>'+
                            //             '<th class="text-center">ခန့်ထားသူဦးရေ</th>'+
                            //         '</tr>';

                            if(res.approvedCompanyLabours.length){
                                $.each(res.approvedCompanyLabours, function (index, data) {
                                    body = `<tr>
                                        <td>${ ++index }</td>
                                        <td>${ data.CompanyName}</td>
                                        <td>${ data.PermitNo} / ${ data.PermitDate }</td>
                                        <td class="text-center">${ data.count}</td>
                                    `;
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
                    if(report_no == 2){
                        var url = URL.createObjectURL(blob);
                        var a = document.createElement('a');
                        a.href = url;
                        a.download = 'nationalities-labour-report.xlsx';
                        a.style.display = 'none';
                        document.body.appendChild(a);
                        a.click();
                        URL.revokeObjectURL(url);
                        document.body.removeChild(a);
                    }
                    if(report_no == 3){
                        var url = URL.createObjectURL(blob);
                        var a = document.createElement('a');
                        a.href = url;
                        a.download = 'companies-labour-report.xlsx';
                        a.style.display = 'none';
                        document.body.appendChild(a);
                        a.click();
                        URL.revokeObjectURL(url);
                        document.body.removeChild(a);
                    }
                },
            });
        });
        $(document).on('change','#foreign_report_no',function(e){
            let selectedValue = $('#foreign_report_no').val();
            if(selectedValue == '0'){
                // console.log("default");
                $('#defaultLayout').removeClass('d-none');
                $('#customYearMonth').addClass('d-none');
            }else{
                // console.log("other");
                $('#defaultLayout').addClass('d-none');
                $('#customYearMonth').removeClass('d-none');
            }
        });
        $(".businessRegion").change(function (e) {
            e.preventDefault();
            if ($(this).val() != "") {
                var select = $(this).val();
                var businessZone = "";
                $.ajax({
                    type: "get",
                    url: route("fetchBusinessZone"),
                    data: {
                        select: select,
                    },
                    dataType: "json",
                    success: function (response) {

                        if (response.businessZone.length !== 0) {
                            $.each(response.businessZone, function (key, item) {
                                businessZone +=`<option value="${item.id}"> ${item.name}</option>`;
                            });
                            $(".businessZone").removeAttr("disabled");
                            $(".businessZone").html(businessZone);
                            const value = self.businessZone._value;
                            delete self.businessZone._value;
                            value != null && (self.businessZone.value = value);
                        } else {
                            businessZone =`<option value="">No Zone</option>`;
                            $(".businessZone").html(businessZone);
                            $(".businessZone").attr("disabled", "true");
                        }
                    },
                });
            } else {
                businessZone = `<option value="">Select Zone</option>`;
                $(".businessZone").html(businessZone);
                $(".businessZone").attr("disabled", "true");
            }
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
