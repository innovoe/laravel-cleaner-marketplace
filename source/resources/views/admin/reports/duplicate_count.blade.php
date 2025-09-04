@extends('admin.layouts.app')
@section('title', 'Duplicate Booking Count Report')

@php( $bookingYears = $datas['bookingYears'])
@php( $currentYear = $datas['currentYear'])
@php( $duplicateCountData = $datas['duplicateCountData'])

@php( $totalOnceOffBooking = 0)
@php( $totalRepeatBooking = 0)
@php( $totalAllBooking = 0)

@section('content')

    <section role="main" class="content-body">

        <!-- header -->
        <header class="page-header">
            <h2>Duplicate Booking Count Report</h2>
            <div class="right-wrapper pull-right">
                <ol class="breadcrumbs">
                    <li><a href="{{ url('admin/dashboard') }}"><i class="fa fa-home"></i></a></li>
                    <li><span>Reports</span></li>
                </ol>
                <a class="sidebar-right-toggle" data-open="sidebar-right"><i class="fa fa-chevron-left"></i></a>
            </div>
        </header>

        <!-- start Booking Count Report -->
        <section class="panel">
            <header class="panel-heading">
                <h2 class="panel-title">Duplicate Booking Count Report</h2>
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
                                <th width="25%">Total Duplicate Booking</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($duplicateCountData as $data)
                                <tr>
                                    @if(count($data['locationArray']) > 0)
                                        <td>
                                            <a href="javascript:void(0);" data-location="{{ json_encode($data['locationArray']) }}" onclick="displayLocationData(this)"> 
                                                {{ $data['month'] }} 
                                            </a>
                                        </td>
                                    @else
                                        <td>{{ $data['month'] }}</td>
                                    @endif
                                    <td>{{ $data['duplicate_booking_count'] }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <!-- end table -->

            </div>
        </section>
        <!-- end Booking Count Report -->

    </section>

    <div class="modal fade" id="count_location_dialog" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <table class="table">
                        <thead>
                            <tr>
                                <th scope="col">Location</th>
                                <th scope="col">Count</th>
                            </tr>
                        </thead>
                        <tbody class="count_data">
                            
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

@endsection

<!-- Custom CSS -->
@section('page_css')
    <link rel="stylesheet" href="{{ asset('admin/vendor/jquery-ui/jquery-ui.css') }}" />
    <link rel="stylesheet" href="{{ asset('admin/vendor/jquery-ui/jquery-ui.theme.css') }}" />
    <link rel="stylesheet" href="{{ asset('admin/vendor/select2/css/select2.css') }}" />
    <link rel="stylesheet" href="{{ asset('admin/vendor/select2-bootstrap-theme/select2-bootstrap.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('admin/vendor/jquery-datatables-bs3/assets/css/datatables.css') }}" />
    <link rel="stylesheet" href="{{ asset('admin/vendor/jquery-datatables/extras/TableTools/css/dataTables.tableTools.css') }}" />

    <link rel="stylesheet" href="{{ asset('admin/css/views/report.css') }}">
@endsection

<!-- Custom JS -->
@section('page_js_vendor')
    <script src="{{ asset('admin/vendor/jquery-ui/jquery-ui.js') }}"></script>
    <script src="{{ asset('admin/vendor/select2/js/select2.js') }}"></script>
    <script src="{{ asset('admin/vendor/jquery-datatables/media/js/jquery.dataTables.js') }}"></script>
    <script src="{{ asset('admin/vendor/jquery-datatables-bs3/assets/js/datatables.js') }}"></script>
    <script src="{{ asset('admin/vendor/ios7-switch/ios7-switch.js') }}"></script>
    <script src="{{ asset('admin/vendor/bootstrap-confirmation/bootstrap-confirmation.js') }}"></script>
    <script src="{{ asset('admin/vendor/jquery-datatables/extras/TableTools/js/dataTables.tableTools.min.js') }}"></script>

    <!-- update -->
    <script type="text/javascript">
        function updateTable() {
            var strYear =  $('#fnYear').val();
            var strMonth =  $('#fnMonth').val();
            window.location = "{{ url('admin/reports/booking/reports')}}" +  '/'  + strYear;
        }

        function displayLocationData(element) {
            var location = $(element).data('location');

            var keys    = Object.keys(location);
            var values  = Object.values(location);
            var strHtml = "";

            for (var i = 0; i < keys.length; i++) {
                strHtml += '<tr>';
                strHtml += '<td>'+keys[i]+'</td>';
                strHtml += '<td>'+values[i]+'</td>';
                strHtml += '</tr>';
            }

            $('.count_data').html(strHtml);
            $('#count_location_dialog').modal('show');
        }

    </script>

@endsection
