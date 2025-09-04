@extends('admin.layouts.app')
@section('title', 'Employee Status')

@php( $available = $datas['available'])
@php( $unavailable = $datas['unavailable'])
@php( $years = $datas['years'])
@php( $cur_year = $datas['year'])
@php( $cur_month = $datas['month'])
@php( $cur_week = $datas['week'])

@section('content')

    <section role="main" class="content-body">

        <!-- header -->
        <header class="page-header">
            <h2>Employee Status</h2>
            <div class="right-wrapper pull-right">
                <ol class="breadcrumbs">
                    <li><a href="{{ url('admin/dashboard') }}"><i class="fa fa-home"></i></a></li>
                    <li><span>Reports</span></li>
                </ol>
                <a class="sidebar-right-toggle" data-open="sidebar-right"><i class="fa fa-chevron-left"></i></a>
            </div>
        </header>

        <!-- start employee status -->
        <section class="panel">
            <header class="panel-heading">
                <h2 class="panel-title">Employee Status on Week</h2>
                <div class="panel-actions">

                    <!-- filtering -->
                    <div class="form-group form-horizontal">
                        <label class="col-sm-1 control-label">Year</label>
                        <div class="col-sm-3">
                            <select class="form-control" id="fnYear" style="padding: 5px !important;" onchange="updateTable()">
                                @foreach($years as $year)
                                    <option @if($cur_year == $year) selected @endif>{{ $year }}</option>
                                @endforeach
                            </select>
                        </div>

                        <label class="col-sm-2 control-label">Month</label>
                        <div class="col-sm-3">
                            <select class="form-control" id="fnMonth" style="padding: 5px !important;" onchange="updateTable()">
                                <option value="01" @if($cur_month == '01') selected @endif>Jan</option>
                                <option value="02" @if($cur_month == '02') selected @endif>Feb</option>
                                <option value="03" @if($cur_month == '03') selected @endif>Mar</option>
                                <option value="04" @if($cur_month == '04') selected @endif>Apr</option>
                                <option value="05" @if($cur_month == '05') selected @endif>May</option>
                                <option value="06" @if($cur_month == '06') selected @endif>Jun</option>
                                <option value="07" @if($cur_month == '07') selected @endif>Jul</option>
                                <option value="08" @if($cur_month == '08') selected @endif>Aug</option>
                                <option value="09" @if($cur_month == '09') selected @endif>Sep</option>
                                <option value="10" @if($cur_month == '10') selected @endif>Oct</option>
                                <option value="11" @if($cur_month == '11') selected @endif>Nov</option>
                                <option value="12" @if($cur_month == '12') selected @endif>Dec</option>
                            </select>
                        </div>

                        <label class="col-sm-1 control-label">Week</label>
                        <div class="col-sm-2">
                            <select class="form-control" id="fnWeek" style="padding: 5px !important;" onchange="updateTable()">
                                <option value="1" @if($cur_week == '1') selected @endif>1</option>
                                <option value="2" @if($cur_week == '2') selected @endif>2</option>
                                <option value="3" @if($cur_week == '3') selected @endif>3</option>
                                <option value="4" @if($cur_week == '4') selected @endif>4</option>
                                <option value="5" @if($cur_week == '5') selected @endif>5</option>
                            </select>
                        </div>

                    </div>

                </div>
            </header>

            <div class="panel-body">

                <!-- start table -->
                <div class="available">
                    <table class="table table-bordered table-responsive table-striped mb-md" id="employee_datatable">
                        <thead>
                            <tr>
                                <th width="5%">No</th>
                                <th width="20%">Day of Week</th>
                                <th width="25%">Total Count of Employees working</th>
                                <th width="25%">Total count of Employees<br>Unavailable to work</th>
                                <th width="25%">Total Count of Employees<br>Available to work</th>
                            </tr>
                        </thead>
                        <tbody>

                            @php($rowIndex = 1)
                            @foreach($available as $key=>$value)
                                <tr>
                                    <td>{{ $rowIndex }}</td>
                                    <td>{{ $key }}</td>
                                    <td>{{ $unavailable[$key] + $value }}</td>
                                    <td>{{ $unavailable[$key] }} </td>
                                    <td>{{ $value }} </td>
                                </tr>
                                @php($rowIndex++)
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <!-- end table -->
            </div>
        </section>
        <!-- end employee status -->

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
    <script src="{{ asset('public/admin/js/views/report_employee.js') }}"></script>

    <!-- update -->
    <script type="text/javascript">

        function updateTable() {
            var strYear =  $('#fnYear').val();
            var strMonth =  $('#fnMonth').val();
            var strWeek =  $('#fnWeek').val();
            window.location = "{{ url('admin/reports/status')}}" +  '/'  + strYear + '-' + strMonth + '-' + strWeek;
        }

    </script>

@endsection
