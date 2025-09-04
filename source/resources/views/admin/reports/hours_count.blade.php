@extends('admin.layouts.app')
@section('title', 'Hours Count Report')

@php( $bookingYears = $datas['bookingYears'])
@php( $currentYear = $datas['currentYear'])
@php( $hoursCountData = $datas['hoursCountData'])

@php( $totalOnceOffHours = 0)
@php( $totalRepeatHours = 0)
@php( $totalAllHours = 0)

@section('content')

    <section role="main" class="content-body">

        <!-- header -->
        <header class="page-header">
            <h2>Hours Count Report</h2>
            <div class="right-wrapper pull-right">
                <ol class="breadcrumbs">
                    <li><a href="{{ url('admin/dashboard') }}"><i class="fa fa-home"></i></a></li>
                    <li><span>Reports</span></li>
                </ol>
                <a class="sidebar-right-toggle" data-open="sidebar-right"><i class="fa fa-chevron-left"></i></a>
            </div>
        </header>

        <!-- start Hours Count Report -->
        <section class="panel">
            <header class="panel-heading">
                <h2 class="panel-title">Hours Count Report</h2>
                <div class="panel-actions">

                    <!-- filtering -->
                    <div class="form-group form-horizontal">
                        <label class="col-sm-1 control-label">Year</label>
                        <div class="col-sm-4">
                            <select class="form-control" id="fnYear" style="padding: 5px !important; width: 70px;" onchange="updateTable()">
                                @foreach($bookingYears as $year)
                                    <option @if($currentYear == $year) selected @endif>{{ $year }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                </div>
            </header>

            <div class="panel-body">

                <!-- start table -->
                <div class="available">
                    <table class="table table-bordered table-responsive table-striped mb-md" id="booking_count_datatable">
                        <thead>
                            <tr>
                                <th width="10%">Month</th>
                                <th width="25%">Total Repeat Hours</th>
                                <th width="25%">Total Once Off Hours</th>
                                <th width="15%">Total Hours</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($hoursCountData as $data)
                                <tr>
                                    <td>{{ $data['month'] }}</td>
                                    <td>{{ $data['repeat_hours'] }}</td>
                                    <td>{{ $data['once_hours'] }}</td>
                                    <td>{{ $data['total_hours'] }}</td>
                                    
                                    @php( $totalRepeatHours = $totalRepeatHours + $data['repeat_hours'])
                                    @php( $totalOnceOffHours = $totalOnceOffHours + $data['once_hours'])
                                    @php( $totalAllHours = $totalAllHours + $data['total_hours'])
                                </tr>



                            @endforeach
                                <tr>
                                    <td colspan="4"></td>
                                </tr>
                                <tr>
                                    <td><b>Total</b></td>
                                    <td><b>{{$totalRepeatHours}}</b></td>
                                    <td><b>{{$totalOnceOffHours}}</b></td>
                                    <td><b>{{$totalAllHours}}</b></td>
                                </tr>
                        </tbody>
                    </table>
                </div>
                <!-- end table -->

            </div>
        </section>
        <!-- end Hours Count Report -->

    </section>

@endsection

<!-- Custom CSS -->
@section('page_css')
    <link rel="stylesheet" href="{{ asset('public/admin/vendor/jquery-ui/jquery-ui.css') }}" />
    <link rel="stylesheet" href="{{ asset('public/admin/vendor/jquery-ui/jquery-ui.theme.css') }}" />
    <link rel="stylesheet" href="{{ asset('public/admin/vendor/select2/css/select2.css') }}" />
    <link rel="stylesheet" href="{{ asset('public/admin/vendor/select2-bootstrap-theme/select2-bootstrap.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('public/admin/vendor/jquery-datatables-bs3/assets/css/datatables.css') }}" />
    <link rel="stylesheet" href="{{ asset('public/admin/vendor/jquery-datatables/extras/TableTools/css/dataTables.tableTools.css') }}" />

    <link rel="stylesheet" href="{{ asset('public/admin/css/views/report.css') }}">
@endsection

<!-- Custom JS -->
@section('page_js_vendor')
    <script src="{{ asset('public/admin/vendor/jquery-ui/jquery-ui.js') }}"></script>
    <script src="{{ asset('public/admin/vendor/select2/js/select2.js') }}"></script>
    <script src="{{ asset('public/admin/vendor/jquery-datatables/media/js/jquery.dataTables.js') }}"></script>
    <script src="{{ asset('public/admin/vendor/jquery-datatables-bs3/assets/js/datatables.js') }}"></script>
    <script src="{{ asset('public/admin/vendor/ios7-switch/ios7-switch.js') }}"></script>
    <script src="{{ asset('public/admin/vendor/bootstrap-confirmation/bootstrap-confirmation.js') }}"></script>
    <script src="{{ asset('public/admin/vendor/jquery-datatables/extras/TableTools/js/dataTables.tableTools.min.js') }}"></script>

    <!-- update -->
    <script type="text/javascript">
        function updateTable() {
            var strYear =  $('#fnYear').val();
            var strMonth =  $('#fnMonth').val();
            window.location = "{{ url('admin/reports/booking/reports')}}" +  '/'  + strYear;
        }

    </script>

@endsection

