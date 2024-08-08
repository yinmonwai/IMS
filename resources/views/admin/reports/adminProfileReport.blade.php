@extends('layouts.adminLayout')
@section('content')
    <link href="{{ asset('backend/css/lib/themify-icons.css') }}" rel="stylesheet">
    <link href="{{ asset('backend/css/lib/owl.carousel.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('backend/css/lib/owl.theme.default.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('backend/css/lib/weather-icons.css') }}" rel="stylesheet" />
    <link href="{{ asset('backend/css/lib/helper.css') }}" rel="stylesheet">
    <link href="{{ asset('backend/css/style.css') }}" rel="stylesheet">
    <div>
        <h2>Company Profile Registration Report</h2>
        {{-- {{ route('registerSearch') }} --}}
        <form action="{{ route('adminProfileSearch') }}" method="post" enctype="multipart/form-data">
            @csrf
            <div class="form-group row">
                <div class="col-8" class="text-right">
                    <a href="/showApplication/9" class="btn" style="background: gray;color:white;">Back</a>
                    <button id="excelReport" class="btn btn-success"><i class="fa fa-solid fa-download"></i>  Export Excel</button>
                    <button type="button" id="chartReport" class="btn btn-success"><i class="fa fa-solid fa-download"></i>  Export Chart</button>
                    <button type="button" id="switch_view" class="btn btn-warning" value="0">Chart View</button>
                    <input type="hidden" value="{{$key}}" id="export_key">
                    <div id="register_table_search_filter" class="d-flex flex-row bd-highlight mb-3">
                        <div class="p-2 bd-highlight mt-2">
                            <label for="">Start Date</label>
                        </div>
                        <div class="p-2 bd-highlight">
                            <input type="date" class="form-control" id="startDate" name="startDate" @if ($startDate)
                                value="{{ $startDate }}"
                            @endif/>
                        </div>
                        <div class="p-2 bd-highlight mt-2"><label for="">End Date</label></div>
                        <div class="p-2 bd-highlight">
                            <input type="date" class="form-control" id="endDate" name="endDate" @if ($endDate)
                                value="{{ $endDate }}"
                            @endif />
                        </div>
                        <div class="col-md mt-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fa fa-solid fa-search"></i> Search
                            </button>
                        </div>
                    </div>
                    <div id="register_chart_search_filter" class="d-flex flex-row bd-highlight mb-3 w-100">
                        <div class="p-2 bd-highlight mt-2">
                            <label for="">Start Date</label>
                        </div>
                        <div class="p-2 bd-highlight">
                            <input type="date" class="form-control" id="startDateChart" name="startDateChart"/>
                        </div>
                        <div class="p-2 bd-highlight mt-2"><label for="">End Date</label></div>
                        <div class="p-2 bd-highlight">
                            <input type="date" class="form-control" id="endDateChart" name="endDateChart"/>
                        </div>
                        <div class="col-md mt-2">
                            <button type="button" class="btn btn-primary" id="search_chart">
                                <i class="fa fa-solid fa-search"></i> Search
                            </button>
                        </div>
                        <div class="mt-3">
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="date_type" id="day_chart" value="day" checked>
                                <label class="form-check-label" for="day_chart">
                                    Day
                                </label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="date_type" id="month_chart" value="month">
                                <label class="form-check-label" for="month_chart">
                                    Month
                                </label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="date_type" id="year_chart" value="year">
                                <label class="form-check-label" for="year_chart">
                                    Year
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-4">
                    <div style="display:flex;justify-content:end;" class="mt-4">
                    </div>
                </div>
            </div>
        </form>

    </div>
    <table class="table w-100 table-bordered text-center" id="adminProfileReport">
        <thead>
            <tr>
                <th scope="col">No</th>
                <th scope="col">Company Name</th>
                <th scope="col">Permit No</th>
                <th scope="col">Apply Date</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($profiles as $profile)
            <tr>
                <th>{{ $loop->iteration }}</th>
                <th>{{ $profile->CompanyName }}</th>
                <th>{{ $profile->PermitNo }}</th>
                <th>{{$profile->apply_date ? \Carbon\Carbon::parse($profile->apply_date)->format('d-m-Y') : '-' }} </th>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div id="admin_profile_report_chart_wrapper">
        <canvas id="adminProfileReportChart"></canvas>
    </div>
@endsection
@section('scriptsAdmin')
    <script>
        $(document).ready(function() {
            $('#adminProfileReport').DataTable();

            $(document).on('click','#excelReport', function(e){
                e.preventDefault();
                let start_date = $('#startDate').val();
                let end_date = $('#endDate').val();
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
                        a.download = 'admin-companyprofile-registration.xlsx';
                        a.style.display = 'none';
                        document.body.appendChild(a);
                        a.click();
                        URL.revokeObjectURL(url);
                        document.body.removeChild(a);
                    },
                });
            });

            //switch view
            const ctx = document.getElementById('adminProfileReportChart');
            let chart_labels = [];
            let chart_data = [];

            var regChart = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: chart_labels,
                    datasets: [{
                        label: 'Companies',
                        data: chart_data,
                        backgroundColor:  'rgba(255, 99, 132, 0.2)',
                        borderColor: 'rgba(255, 99, 132, 1)',
                        borderWidth: 1
                    }]
                },
                options: {
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });

            $('#switch_view').on('click', function() {
                $(this).val($(this).val() == 0 ? 1 : 0).html($(this).val() == 0 ? 'Chart View' : 'Table View');
                wrapper();
            });

            function wrapper(){
                if ($('#switch_view').val() == 0) {
                    $('#adminProfileReport_wrapper, #excelReport').removeClass('hidden');
                    $('#register_table_search_filter').removeClass('hidden').addClass('d-flex');
                    $('#register_chart_search_filter').addClass('hidden').removeClass('d-flex');
                    $('#admin_profile_report_chart_wrapper, #chartReport').addClass('hidden');
                } else {
                    $('#adminProfileReport_wrapper, #excelReport').addClass('hidden');
                    $('#register_table_search_filter').addClass('hidden').removeClass('d-flex');
                    $('#register_chart_search_filter').removeClass('hidden').addClass('d-flex');
                    $('#admin_profile_report_chart_wrapper, #chartReport').removeClass('hidden');
                }
            }

            wrapper();

            let date_type = null;
            let chart_start_date = null;
            let chart_end_date = null;

            $('input[name="date_type"]').on('change', function(){
                date_type = $(this).val();
                fetch_chart_data(date_type, chart_start_date, chart_end_date)
            });
            $('input[name="date_type"]:checked').trigger('change');

            $('#chartReport').on('click', function(){
                let image = regChart.toBase64Image('image/jpeg', 1);
                let link = document.createElement('a');
                link.href = image;
                link.download = 'company_profile_reg.jpeg';
                link.click();
            });

            $('#search_chart').on('click', function(){
                chart_start_date = $('#startDateChart').val();
                chart_end_date = $('#endDateChart').val();
                fetch_chart_data(date_type, chart_start_date, chart_end_date)
            })

            function fetch_chart_data(date_type, start_date, end_date){
                chart_labels = [];
                chart_data = [];
                $.ajax({
                    method: 'GET',
                    url: route('fetch_company_reg_chart'),
                    data: {'date_type' : date_type, 'start_date' : start_date, 'end_date' : end_date},
                    success: function(res){
                        console.log(res);
                        res.data.forEach(v => {
                            let apply_date = v.period;
                            chart_labels.push(apply_date);
                            chart_data.push(v.count);
                        });
                        regChart.data.labels = chart_labels; // Update chart labels
                        regChart.data.datasets[0].data = chart_data; // Update chart data
                        regChart.update(); // Update the chart
                    },
                    error: function(error){
                        alert(error.statusText);
                    },
                })
            }
        });
    </script>
@endsection
