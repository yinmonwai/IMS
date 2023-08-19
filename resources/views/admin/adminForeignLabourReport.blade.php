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
        {{-- <div>
            <input type="hidden" value="{{$key}}" id="export_key">
            <button type="button" class="btn btn-primary export_btn">Export</button>
            <a href="{{ url()->previous() }}" class="btn btn-danger">Back</a>
        </div> --}}
        {{-- <form>
            <div class="row align-items-center">
                <div class="col-md-5">
                    <div class="input-group">
                        <span class="input-group-text">Start Apply Date</span>
                        <input type="date" class="form-control" id="start_date" name="start_date">
                    </div>
                </div>
                <div class="col-md-5">
                    <div class="input-group">
                        <span class="input-group-text">End Apply Date</span>
                        <input type="date" class="form-control" id="end_date" name="end_date">
                    </div>
                </div>
                <div class="col-md-2">
                    <button type="button" id="filter_button" class="btn btn-success">Filter</button>
                </div>
            </div>
        </form> --}}
        {{-- <form> --}}
            {{-- @csrf --}}
            <div class="form-group row">
                <div class="col-8" class="text-right">
                    <a href="/showApplication/9" class="btn" style="background: gray;color:white;">Back</a>
                    <button id="excelReport" class="btn btn-success"><i class="fa fa-solid fa-download"></i>  Export Excel</button>
                    <input type="hidden" value="{{$key}}" id="export_key">
                    <div class="d-flex flex-row bd-highlight mb-3">
                        <div class="p-2 bd-highlight mt-2">
                            <label for="">Select:</label>
                        </div>
                        <div class="p-2 bd-highlight">
                            <input type="month" class="form-control" style="height: 38px;" id="year_month" name="year_month"/>
                        </div>
                        <div class="m-2">
                            <select class="form-select" name="foreign_report_no" id="foreign_report_no">
                                <option value="0">Default</option>
                                <option value="1">General</option>
                                <option value="2">Nationality</option>
                                <option value="3">Company</option>
                            </select>
                        </div>
                        <div class="col-md mt-2">
                            <button type="submit" id="search_btn" class="btn btn-primary">
                                <i class="fa fa-solid fa-search"></i> Search
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        {{-- </form> --}}
        <table class="table w-100 table-bordered text-center">
            <thead id="change_header">
                <tr>
                    <th scope="col">No</th>
                    <th scope="col">Company Name</th>

                    <th scope="col">Permit/Endorsement No. and Date</th>
                    <th scope="col">Business Type</th>
                    <th scope="col">Investment location</th>


                    <th scope="col">Labour Name</th>
                    <th scope="col">Country</th>
                    <th scope="col">Gender</th>
                    <th scope="col">Passport</th>
                    <th scope="col">Position</th>
                    <th scope="col">Work Duration</th>

                    <th scope="col">Approved Letter No. and Date</th>


                    <th scope="col">Education</th>
                    <th scope="col">Passport Duration</th>
                    <th scope="col">Stay Duration</th>
                    <th scope="col">Arrival Date to Myanmar</th>
                    <th scope="col">Apply Date</th>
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

                    <td>{{ $company->PermitNo }} / {{ $company->PermitDate }}</td>
                    <td>{{ $company->businessType }}</td>
                    <td>{{ $company->LandName }}</td>


                    <td class="labour_name">{{$company->labourname}}</td>
                    <td class="country_name">{{$company->CountryName}}</td>
                    <td class="gender">{{$company->gender == 0 ? 'Male' : 'Female' }}</td>
                    <td class="passport">{{$company->PassportNo}}</td>
                    <td class="position">{{$company->PositionName}}</td>
                    <td class="work_duration">
                        {{$company->working_year ? $company->working_year.' နှစ် ' : ''}}
                        {{$company->working_month? $company->working_month.' လ' : ''}}
                    </td>

                    <td>{{ $company->ApprovedLetterNo }} / {{ $company->ApprovedDate }}</td>


                    <td class="education">
                        {{$company->edubackground ? $company->edubackground. ', ' : ''}}
                        {{$company->degreeName ? $company->degreeName. ', ' : ''}}
                        {{$company->major ? $company->major. ', ' : ''}}<br>
                        {{$company->certificateNo ? $company->certificateNo. ', ' : ''}}
                        {{$company->InstitutionName  ? $company->InstitutionName : ''}}
                    </td>
                    <td class="passportdate">{{$company->PassportExpireDate.' အထိ'}}</td>
                    <td class="stay">{{$company->StayExpireDate.' အထိ'}}</td>
                    <td class="arrive">{{$company->ArrivalDate}}</td>
                    <td class="first_apply">{{$company->FirstApplyDate}}</td>
                    <td class="local">{{$proposal_local_labours[$company->profile_id]}}</td>
                    <td class="foreign">{{$proposal_foreign_labours[$company->profile_id]}}</td>
                    <td class="a_local">{{$actual_local_labours[$company->profile_id]}}</td>
                    <td class="a_foreign">{{$actual_foreign_labours[$company->profile_id]}}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        {{-- <table class="table w-100 table-bordered text-center" id="adminForeignLabour">
            <thead class="text-center">
                <tr>
                    <th scope="col">No</th>
                    <th scope="col">Company Name</th>

                    <th scope="col">Permit/Endorsement No. and Date</th>
                    <th scope="col">Business Type</th>
                    <th scope="col">Investment location</th>


                    <th scope="col">Labour Name</th>
                    <th scope="col">Country</th>
                    <th scope="col">Gender</th>
                    <th scope="col">Passport</th>
                    <th scope="col">Position</th>
                    <th scope="col">Work Duration</th>

                    <th scope="col">Approved Letter No. and Date</th>


                    <th scope="col">Education</th>
                    <th scope="col">Passport Duration</th>
                    <th scope="col">Stay Duration</th>
                    <th scope="col">Arrival Date to Myanmar</th>
                    <th scope="col">Apply Date</th>
                    <th scope="col">Proposal Appointed Local Labours</th>
                    <th scope="col">Proposal Appointed Foreign Labours</th>
                    <th scope="col">Actual Appointed Local Labours</th>
                    <th scope="col">Actual Appointed Foreign Labours</th>

                    <th scope="col">Remarks</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($companies as $company)
                <tr>
                    <th scope="row">{{ $i++ }}</th>
                    <td class="com_name">{{$company->companyname}}</td>

                    <td>{{ $company->PermitNo }} / {{ $company->PermitDate }}</td>
                    <td>{{ $company->businessType }}</td>
                    <td>{{ $company->LandName }}</td>


                    <td class="labour_name">{{$company->labourname}}</td>
                    <td class="country_name">{{$company->CountryName}}</td>
                    <td class="gender">{{$company->gender == 0 ? 'Male' : 'Female' }}</td>
                    <td class="passport">{{$company->PassportNo}}</td>
                    <td class="position">{{$company->PositionName}}</td>
                    <td class="work_duration">
                        {{$company->working_year ? $company->working_year.' နှစ် ' : ''}}
                        {{$company->working_month? $company->working_month.' လ' : ''}}
                    </td>

                    <td>{{ $company->ApprovedLetterNo }} / {{ $company->ApprovedDate }}</td>


                    <td class="education">
                        {{$company->edubackground ? $company->edubackground. ', ' : ''}}
                        {{$company->degreeName ? $company->degreeName. ', ' : ''}}
                        {{$company->major ? $company->major. ', ' : ''}}<br>
                        {{$company->certificateNo ? $company->certificateNo. ', ' : ''}}
                        {{$company->InstitutionName  ? $company->InstitutionName : ''}}
                    </td>
                    <td class="passportdate">{{$company->PassportExpireDate.' အထိ'}}</td>
                    <td class="stay">{{$company->StayExpireDate.' အထိ'}}</td>
                    <td class="arrive">{{$company->ArrivalDate}}</td>
                    <td class="first_apply">{{$company->FirstApplyDate}}</td>
                    <td class="local">{{$proposal_local_labours[$company->profile_id]}}</td>
                    <td class="foreign">{{$proposal_foreign_labours[$company->profile_id]}}</td>
                    <td class="a_local">{{$actual_local_labours[$company->profile_id]}}</td>
                    <td class="a_foreign">{{$actual_foreign_labours[$company->profile_id]}}</td>
                    <td>-</td>

                </tr>
                @endforeach
            </tbody>
        </table> --}}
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
            var adminForeignLabourTable = $('#adminForeignLabour').DataTable();
            $(document).on('click', '#filter_button', function (e) {
                e.preventDefault();
                let end_date = $('#end_date').val();
                let start_date = $('#start_date').val();
                $.ajax({
                    method: 'GET',
                    url: '/foreign_labour_filter',
                    data: {'start_date': start_date, 'end_date': end_date},
                    success:function(res){
                        adminForeignLabourTable.clear().destroy();
                        adminForeignLabourTable = $('#adminForeignLabour').DataTable();
                        console.log('Those are companies',res.companies);
                        var table = $.each(res.companies, function(index, company) {
                            adminForeignLabourTable.row.add([
                                index + 1,
                                company.companyname,
                                company.labourname,
                                company.CountryName,
                                company.gender == 0 ? 'Male' : 'Female',
                                company.PassportNo,
                                company.PositionName,
                                `${company.working_year + ' နှစ်' || ''} ${company.working_month + ' လ' || ''}`,
                                `${company.edubackground + ', ' || ''} ${company.degreeName + ', ' || ''} ${company.major + ', ' || ''} ${company.certificateNo + ', ' || ''} ${company.InstitutionName + '.' || ''}`,
                                company.PassportExpireDate,
                                company.StayExpireDate,
                                company.ArrivalDate,
                                company.FirstApplyDate,
                                res.proposal_local_labours[company.profile_id],
                                res.proposal_foreign_labours[company.profile_id],
                                res.actual_local_labours[company.profile_id],
                                res.actual_foreign_labours[company.profile_id],
                            ]);
                        });
                        adminForeignLabourTable.draw();
                    }
                })
            });
            $(document).on('click', '.export_btn', function (e) {
                e.preventDefault();
                let end_date = $('#end_date').val();
                let start_date = $('#start_date').val();
                let key = $('#export_key').val();
                $.ajax({
                    method: 'GET',
                    url: '/export_excel/'+ key,
                    data: {'start_date': start_date, 'end_date': end_date},
                    xhrFields: {
                        responseType: 'blob'
                    },
                    success: function (blob) {
                        var url = URL.createObjectURL(blob);
                        var a = document.createElement('a');
                        a.href = url;
                        a.download = 'admin-foreign-labour.xlsx';
                        a.style.display = 'none';
                        document.body.appendChild(a);
                        a.click();
                        URL.revokeObjectURL(url);
                        document.body.removeChild(a);
                    },
                })
            });
            function DateFilter() {
                let end_date = $('#end_date').val();
                let start_date = $('#start_date').val();
                if (start_date && end_date) {
                    $('#filter_button').attr('disabled', false);
                    $('.export_btn').attr('disabled', false);
                } else if (!start_date && !end_date){
                    $('.export_btn').attr('disabled', false);
                } else  {
                    $('#filter_button').attr('disabled', true);
                    $('.export_btn').attr('disabled', true);
                }
            }
            // $('#start_date, #end_date').on('input', DateFilter);
        });
        $(document).on('click','#search_btn',function(e){
            let report_no = $('#foreign_report_no').val();
            let year_month = $('#year_month').val();

            console.log('Report No',report_no);
            console.log('year_month',year_month);

            let header = '';
            let body = '';
            if(report_no == 0){
                body = '';
                header = '<tr>'+
                    '<th scope="col">No</th>'+
                    '<th scope="col">Company Name</th>'+
                    '<th scope="col">Permit/Endorsement No. and Date</th>'+
                    '<th scope="col">Business Type</th>'+
                    '<th scope="col">Investment location</th>'+
                    '<th scope="col">Labour Name</th>'+
                    '<th scope="col">Country</th>'+
                    '<th scope="col">Gender</th>'+
                    '<th scope="col">Passport</th>'+
                    '<th scope="col">Position</th>'+
                    '<th scope="col">Work Duration</th>'+
                    '<th scope="col">Approved Letter No. and Date</th>'+
                    '<th scope="col">Education</th>'+
                    '<th scope="col">Passport Duration</th>'+
                    '<th scope="col">Stay Duration</th>'+
                    '<th scope="col">Arrival Date to Myanmar</th>'+
                    '<th scope="col">Apply Date</th>'+
                    '<th scope="col">Proposal Appointed Local Labours</th>'+
                    '<th scope="col">Proposal Appointed Foreign Labours</th>'+
                    '<th scope="col">Actual Appointed Local Labours</th>'+
                    '<th scope="col">Actual Appointed Foreign Labours</th>'+
                '</tr>';

                $.ajax({
                    method:'GET',
                    url: '/foreign_labour_filter/',
                    data:{
                        'report_no':report_no
                    },
                    success: function(res){
                        console.log('Foreign Labour',res);
                        $.each(res.companies, function (index, company) {
                            let year = company.working_year ? company.working_year + 'နှစ်' :'';
                            let month = company.working_month ? company.working_month +'လ' :'';
                            let approveLetter = (company.ApprovedLetterNo == null && company.ApprovedDate == null) ? '-' : (company.ApprovedLetterNo + '/' + company.ApprovedDate);
                            let education = (company.edubackground ? company.edubackground + ',' : '' )+
                                (company.degreeName ? company.degreeName + ',' : '') +
                                (company.major ? company.major + ',' : '' )+
                                (company.certificateNo ? company.certificateNo + ',' : '')+
                                (company.InstitutionName ? company.InstitutionName : '');

                            body += `<tr>
                                    <td>${ ++index}</td>
                                    <td>${ company.companyname}</td>
                                    <td>${ company.PermitNo} / ${company.PermitDate}</td>
                                    <td>${ company.businessType}</td>
                                    <td>${ company.LandName}</td>
                                    <td>${ company.labourname}</td>
                                    <td>${ company.CountryName}</td>
                                    <td>${ company.gender == 0? 'Male' : 'Female'}</td>
                                    <td>${ company.PassportNo}</td>
                                    <td>${ company.PositionName}</td>
                                    <td> ${ year + month }</td>
                                    <td>${ approveLetter }</td>
                                    <td>${ education}</td>
                                    <td>${ company.PassportExpireDate} အထိ</td>
                                    <td>${ company.StayExpireDate} အထိ</td>
                                    <td>${ company.ArrivalDate}</td>
                                    <td>${ company.FirstApplyDate}</td>
                                    <td>${ res.proposal_local_labours[company.profile_id]}</td>
                                    <td>${ res.proposal_foreign_labours[company.profile_id]}</td>
                                    <td>${ res.actual_local_labours[company.profile_id]}</td>
                                    <td>${ res.actual_foreign_labours[company.profile_id]}</td>
                                </tr>`;
                        });

                        $('#change_header').html(header);
                        $('#change_body').html(body);
                    }
                });
            }
            if(report_no == 1){
                body = '';
                $.ajax({
                    method:'GET',
                    url: '/foreign_labour_filter/',
                    data:{
                        'year_month': year_month,
                        'report_no':report_no
                    },
                    success: function(res){
                        // console.log('Year and month',res.year,res.month);
                        let year = res.year;
                        let month = res.month;
                        let appliedLabours = res.appliedLabours ? res.appliedLabours : '-';
                        let appliedCompanies = res.appliedCompanies ? res.appliedCompanies : '-';
                        let approvedLabours = res.approvedLabours ? res.approvedLabours : '-';
                        let approvedCompanies = res.approvedCompanies ? res.approvedCompanies : '-';
                        let rejectedLabours = res.rejectedLabours ? res.rejectedLabours : '-';
                        let rejectedCompanies = res.rejectedCompanies ? res.rejectedCompanies : '-';

                        header ='<tr>'+
                                    '<th colspan="7"> '+ year +' ခုနှစ်၊ '+ month +' အတွက် နိုင်ငံခြားသားဝန်ထမ်းခန့်ထားမှုစာရင်း</th>'+
                                '</tr>' +
                                '<tr>'+
                                    '<th colspan="2">လျှောက်ထားသည့်အရေအတွက်</th>'+
                                    '<th colspan="2">ခွင့်ပြုသည့်အရေအတွက်</th>'+
                                    '<th colspan="2">ခွင့်မပြုသည့်အရေအတွက်</th>'+
                                '</tr>'+
                                '<tr>'+
                                    '<th>ကုမ္ပဏီ</th>'+
                                    '<th>လူဦးရေ</th>'+
                                    '<th>ကုမ္ပဏီ</th>'+
                                    '<th>လူဦးရေ</th>'+
                                    '<th>ကုမ္ပဏီ</th>'+
                                    '<th>လူဦးရေ</th>'+
                                '</tr>';

                        body = '<tr>'+
                                '<td>'+ appliedCompanies +'</td>'+
                                '<td>'+ appliedLabours +'</td>'+
                                '<td>'+ approvedCompanies +'</td>'+
                                '<td>'+ approvedLabours +'</td>'+
                                '<td>'+ rejectedCompanies +'</td>'+
                                '<td class="text-center">'+ rejectedLabours +'</td>'+
                            '</tr>'
                            ;
                        $('#change_header').html(header);
                        $('#change_body').html(body);
                    }
                });
            }
            if(report_no == 2){
                body = '';
                $.ajax({
                    method:'GET',
                    url: '/foreign_labour_filter/',
                    data:{
                        'year_month': year_month,
                        'report_no':report_no
                    },
                    success: function(res){
                        // console.log('Year and month',res.year,res.month);
                        let year = res.year;
                        let month = res.month;
                        // console.log("Nationalities and labours",res.approvedNationalityLabours);
                        header ='<tr>'+
                                    '<th colspan="5">'+ year +' ခုနှစ်၊ '+ month +'အတွက် နိုင်ငံခြားသားဝန်ထမ်းခန့်ထားမှုစာရင်း</th>'+
                                '</tr>'+
                                '<tr>'+
                                    '<th>စဉ်</th>'+
                                    '<th>နိုင်ငံသား</th>'+
                                    '<th>အရေအတွက်</th>'+
                                    '<th>ရာခိုင်နှုန်း</th>'+
                                '</tr>';

                        if(res.approvedNationalityLabours.length){
                            $.each(res.approvedNationalityLabours, function (index, data) {
                                let percentage = 0;
                                if(data.count){
                                    percentage = ((data.count / res.wholeCount ) * 100).toFixed(2);
                                }
                                body += `<tr>
                                    <td>${ ++index }</td>
                                    <td>${ data.NationalityName }</td>
                                    <td>${ data.count }</td>
                                    <td class="text-center">${ percentage } % </td>
                                </tr>`;
                            });
                        }else{
                            body += `<tr><td colspan="5" class="text-center">No Data Have</td></tr>`;
                        }
                        $('#change_header').html(header);
                        $('#change_body').html(body);
                    }
                });
            }
            if(report_no == 3){
                body = '';
                $.ajax({
                    method:'GET',
                    url: '/foreign_labour_filter/',
                    data:{
                        'year_month': year_month,
                        'report_no':report_no
                    },
                    success: function(res){
                        // console.log('Year and month',res.year,res.month);
                        let year = res.year;
                        let month = res.month;
                        header ='<tr>'+
                                    '<th colspan="4">'+ year +' ခုနှစ်၊ '+ month +'အတွင်း နိုင်ငံခြားသားဝန်ထမ်းခန့်ထားမှုစာရင်း</th>'+
                                '</tr>'+
                                '<tr>'+
                                    '<th>စဉ်</th>'+
                                    '<th>ကုမ္ပဏီအမည်</th>'+
                                    '<th>ခွင့်ပြုမိန့်/အတည်ပြုမိန့်အမှတ်နှင့်ရက်စွဲ</th>'+
                                    '<th>ခန့်ထားသူဦးရေ</th>'+
                                '</tr>';

                        if(res.approvedCompanyLabours.length){
                            // console.log('Hello');
                            $.each(res.approvedCompanyLabours, function (index, data) {
                                body += `<tr>
                                    <td>${ ++index }</td>
                                    <td>${ data.CompanyName}</td>
                                    <td>${ data.PermitNo} / ${ data.PermitDate }</td>
                                    <td class="text-center">${ data.count}</td>
                                `;
                            });
                        }else{
                            body +=`<tr><td colspan="4" class="text-center">No Data Have</td></tr>`;
                        }
                        $('#change_header').html(header);
                        $('#change_body').html(body);
                    }
                });
            }

        });
    </script>
@endsection
