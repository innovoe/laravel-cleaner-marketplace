@extends('admin.layouts.app')
@section('title', 'Schedule')

@php( $year = $datas['this_year'] )
@php( $off_dates = $datas['off_dates'])

@php( $m1 = ['', '31', '29', '31', '30', '31', '30', '31', '31', '30', '31', '30', '31'])
@php( $m2 = ['', '31', '28', '31', '30', '31', '30', '31', '31', '30', '31', '30', '31'])


@section('content')
    <section role="main" class="content-body">
        <header class="page-header">
            <h2><i class="fa fa-calendar"></i>&nbsp;&nbsp;Schedule</h2>
            <div class="right-wrapper pull-right">
                <ol class="breadcrumbs">
                    <li>
                        <a href="{{ url('admin/dashboard') }}">
                            <i class="fa fa-home"></i>
                        </a>
                    </li>
                    <li><span>Schedule</span></li>
                </ol>
                <a class="sidebar-right-toggle" data-open="sidebar-right"><i class="fa fa-chevron-left"></i></a>
            </div>
        </header>

        <div class="tabs tabs-default">
            <ul class="nav nav-tabs">
                <li><a href="#off_days" data-toggle="tab">Off Dates</a></li>
            </ul>

            <div class="tab-content">

                <!-- off days -->
                <div id="off_days" class="tab-pane active">
                    @php ( $month = 0 )
                    @for($row = 1; $row < 5; $row++)
                        <div class="row">
                            @for($col = 1; $col < 4; $col++)
                                <div class="col-md-4">
                                    <div class="form-group">
                                        @php ( $month++ )
                                        @php ( $endDates = ($year % 4 == 0) ? $m1 : $m2 )
                                        @php ( $startDate =  $year . '-' . $month . '-01' )
                                        @php ( $endDate = $year. '-' . $month . '-' . $endDates[$month] )
                                        @php ( $offDates = json_encode($off_dates) )

                                        <div id="month_{{ $month }}" data-plugin-datepicker data-plugin-skin="primary" data-plugin-options='{ "multidate": true , "maxViewMode": 0, "hideArrows": true, "offMonth": true, "startDate" : "{{ $startDate }}", "endDate" : "{{ $endDate }}", "activeDates" :  {{ $offDates }} }'></div>
                                    </div>
                                </div>
                            @endfor
                        </div>
                    @endfor

                    <!-- off days footer -->
                    <footer class="panel-footer">
                        <button class="btn btn-primary col-sm-offset-5 save-offDays" data-url="{{ url('admin/schedule/saveOffDates') }}">Save Off Dates</button>
                    </footer>

                </div>

            </div>

        </div>
    </section>
@endsection

<!-- Custom CSS -->
@section('page_css')
    <link rel="stylesheet" href="{{ asset('public/admin/vendor/jquery-ui/jquery-ui.css') }}" />
    <link rel="stylesheet" href="{{ asset('public/admin/vendor/jquery-ui/jquery-ui.theme.css') }}" />
    <link rel="stylesheet" href="{{ asset('public/admin/vendor/select2/css/select2.css') }}" />
    <link rel="stylesheet" href="{{ asset('public/admin/vendor/select2-bootstrap-theme/select2-bootstrap.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('public/admin/vendor/jquery-datatables-bs3/assets/css/datatables.css') }}" />
    <link rel="stylesheet" href="{{ asset('public/admin/css/views/schedule.css') }}">
@endsection

<!-- Custom JS -->
@section('page_js_vendor')
    <script src="{{ asset('public/admin/vendor/jquery-ui/jquery-ui.js') }}"></script>
    <script src="{{ asset('public/admin/vendor/jquery-ui/jquery-ui.js') }}"></script>
    <script src="{{ asset('public/admin/vendor/select2/js/select2.js') }}"></script>
    <script src="{{ asset('public/admin/vendor/jquery-datatables/media/js/jquery.dataTables.js') }}"></script>
    <script src="{{ asset('public/admin/vendor/jquery-datatables-bs3/assets/js/datatables.js') }}"></script>
    <script src="{{ asset('public/admin/vendor/ios7-switch/ios7-switch.js') }}"></script>
    <script src="{{ asset('public/admin/vendor/bootstrap-confirmation/bootstrap-confirmation.js') }}"></script>
    <script src="{{ asset('public/admin/js/views/schedule.js') }}"></script>
@endsection
