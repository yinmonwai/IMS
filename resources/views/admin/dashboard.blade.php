@extends('layouts.adminLayout')

@section('content')
    <link href="{{ asset('backend/css/lib/calendar2/pignose.calendar.min.css') }}" rel="stylesheet">

    <link href="{{ asset('backend/css/lib/themify-icons.css') }}" rel="stylesheet">
    <link href="{{ asset('backend/css/lib/owl.carousel.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('backend/css/lib/owl.theme.default.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('backend/css/lib/weather-icons.css') }}" rel="stylesheet" />
    <link href="{{ asset('backend/css/lib/helper.css') }}" rel="stylesheet">
    <link href="{{ asset('backend/css/style.css') }}" rel="stylesheet">
    <div class="content-wrap">
        <div class="main">
            <div class="container-fluid">

                <!-- /# row -->
                <section id="main-content">
                    <div class="row">
                        <div class="col-lg-3">
                            {{-- <a href="{{ admin()->can('approve') ? '#' : route('showApplication', 0) }}"> --}}
                                <div class="card" style="padding: 15px;text-align: center;">
                                    <div class="stat-widget-one">
                                        <div class="stat-icon dib"><i class="ti-notepad  color-danger border-danger"></i>
                                        </div>
                                        <div class="stat-content dib">
                                            <div class="stat-text" style="color: grey;">New Case</div>
                                            <div class="stat-digit" style="color: #dc3545; font-size: 3em;">
                                                {{ $newcase }}</div>
                                        </div>
                                    </div>
                                </div>
                            {{-- </a> --}}
                        </div>
                        <div class="col-lg-3">
                            {{-- <a href="{{ admin()->can('approve') ? '#' : route('showApplication', 3) }}"> --}}
                                <div class="card" style="padding: 15px;text-align: center;">
                                    <div class="stat-widget-one">
                                        <div class="stat-icon dib"><i
                                                class="ti-pencil-alt color-primary border-primary"></i>
                                        </div>
                                        <div class="stat-content dib">
                                            <div class="stat-text" style="color: grey;">In-Process</div>
                                            <div class="stat-digit" style="color: #0d6efd; font-size: 3em;">
                                                {{ $inprocess }}</div>
                                        </div>
                                    </div>
                                </div>
                            {{-- </a> --}}
                        </div>
                        <div class="col-lg-3">
                            {{-- <a href="{{ admin()->can('approve') ? '#' : route('showApplication', 6) }}"> --}}
                                <div class="card" style="padding: 15px;text-align: center;">
                                    <div class="stat-widget-one">
                                        <div class="stat-icon dib"><i class="ti-stamp color-success border-success"></i>
                                        </div>
                                        <div class="stat-content dib">
                                            <div class="stat-text" style="color: grey;">Approve</div>
                                            <div class="stat-digit" style="color: #198754; font-size: 3em;">
                                                {{ $approve }}</div>
                                        </div>
                                    </div>
                                </div>
                            {{-- </a> --}}
                        </div>
                        <div class="col-lg-3">
                            {{-- <a href="{{ admin()->can('approve') ? '#' : route('showApplication', 5) }}"> --}}
                                <div class="card" style="padding: 15px;text-align: center;">
                                    <div class="stat-widget-one">
                                        <div class="stat-icon dib"><i class="ti-na color-warning border-warning "></i></div>
                                        <div class="stat-content dib">
                                            <div class="stat-text" style="color: grey;">Reject</div>
                                            <div class="stat-digit" style="color: orange; font-size: 3em;">
                                                {{ $reject }}</div>
                                        </div>
                                    </div>
                                </div>
                            {{-- </a> --}}
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-lg-7">
                            <div class="card">
                                <br />
                                <div class="card-title" style="text-align:center;color:darkcyan;">
                                    <h4>All Sections</h4>
                                </div>
                                <div class="card-body">
                                    <div class=" m-t-20" id="barchart" style="height:400px"></div>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-5">
                            <div class="card">
                                <br />
                                <div class="card-title" style="text-align:center;color:darkcyan;">
                                    @foreach (Auth::user()->sections as $result)
                                        <h4>{{ $result->SectionName }}</h4>
                                    @endforeach
                                </div>
                                <div class="card-body">
                                    <div id="piechart" style="height:400px" class="m-t-20"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </div>
@endsection

@section('scriptsAdmin')
    <script src="https://cdn.jsdelivr.net/npm/echarts@5.3.0/dist/echarts.min.js"></script>

    <script>
        var chartDom = document.getElementById('piechart');
        var myChart = echarts.init(chartDom);
        var option;

        option = {


            tooltip: {
                trigger: 'item'
            },
            legend: {
                orient: 'vertical',
                left: 'left'
            },
            series: [{
                name: 'Access From',
                type: 'pie',
                radius: '50%',
                data: [{
                        value: {{ $inprocess }},
                        name: 'In-Process'
                    },
                    {
                        value: {{ $approve }},
                        name: 'Approve'
                    },
                    {
                        value: {{ $reject }},
                        name: 'Reject'
                    },
                    {
                        value: {{ $newcase }},
                        name: 'New Case'
                    },
                ],
                emphasis: {
                    itemStyle: {
                        shadowBlur: 10,
                        shadowOffsetX: 0,
                        shadowColor: 'rgba(0, 0, 0, 0.5)'
                    }
                }
            }]
        };

        myChart.setOption(option);
    </script>
    <script>
        var chartDom = document.getElementById('barchart');
        var myChart = echarts.init(chartDom);
        var option;

        option = {
            legend: {},
            tooltip: {},
            dataset: {
                source: [
                    ['product', 'New Case', 'In-Process', 'Approve', 'Reject'],
                    ['Labour ', {{ $labourNewCase }}, {{ $labourInprocess }}, {{ $labourApprove }},
                        {{ $labourReject }}
                    ],
                    ['Item ', {{ $itemNewCase }}, {{ $itemInprocess }}, {{ $itemInprocess }},
                        {{ $itemReject }}
                    ],
                    ['Finance ', {{ $financeNewCase }}, {{ $financeInprocess }}, {{ $financeApprove }},
                        {{ $financeReject }}
                    ],
                ]
            },
            xAxis: {
                type: 'category'
            },
            yAxis: {},
            // Declare several bar series, each will be mapped
            // to a column of dataset.source by default.
            series: [{
                type: 'bar',
                color: '#dc3545'
            }, {
                type: 'bar'
            }, {
                type: 'bar'
            }, {
                type: 'bar'
            }]
        };

        myChart.setOption(option);
    </script>
@endsection
