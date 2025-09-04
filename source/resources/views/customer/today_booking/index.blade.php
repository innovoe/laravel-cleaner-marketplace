@extends('customer.layouts.app')
@section('title', 'Help')

@section('page_css')
    <link rel="stylesheet" href="{{ asset('public/admin/vendor/jquery-ui/jquery-ui.css') }}" />
    <link rel="stylesheet" href="{{ asset('public/admin/vendor/jquery-ui/jquery-ui.theme.css') }}" />
    <link rel="stylesheet" href="{{ asset('public/admin/vendor/select2/css/select2.css') }}" />
    <link rel="stylesheet" href="{{ asset('public/admin/vendor/select2-bootstrap-theme/select2-bootstrap.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('public/admin/vendor/jquery-datatables-bs3/assets/css/datatables.css') }}" />
    <link rel="stylesheet" href="{{ asset('public/admin/css/views/staff.css') }}">


@endsection

@section('content')

    <div role="main" class="main">

        <!-- header -->
        <section class="page-header">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <ul class="breadcrumb">
                            <li><a href="{{ url('/') }}">Tooday's Booking</a></li>
                        </ul>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <h1>Today's Booking</h1>
                    </div>
                </div>
            </div>
        </section>

        <!-- content -->
        <div class="container">

            <div class="row">
                <div class="col-md-12">

                        <h4 class="heading-primary">Booking Categories</h4>

                        <table class="table table-bordered table-striped text-center" id="today_booking_table">
                            <thead class="text-center">
                            <tr>
                                <th class="text-center" width="12%">Name</th>
                                <th class="text-center" width="12%">BookingID</th>
                                <th class="text-center" width="12%">Hours</th>
                                <th class="text-center" width="12%">Directions</th>
                                <th class="text-center" width="20%">Email</th>
                                <th class="text-center" width="13%">Phone number</th>
                                <th class="text-center" width="20%">Address</th>
                                <th class="text-center" width="20%">Amount</th>
                                <th class="text-center" width="20%">Check</th>
                                <th class="text-center" width="20%">Cancel</th>
                            </tr>
                            </thead>
                            <tbody>

                            @foreach($bookings as $item)
                                <tr>
                                    <td>{{$item->customer_name}}</td>
                                    <td>{{$item->order_id}}</td>
                                    <td>
                                        <div><label>Start: </label>{{$item->booking_date_time}}</div>
                                        <div><label>End: </label>{{$item->end_time}}</div>
                                        <div><label>Hours: </label>{{$item->booking_times}}</div>
                                    </td>
                                    <td>
                                        <a class="btn_directions btn btn-info btn-sm" data-cleanerlat="{{$item->cleaner->detail->lat}}" data-cleanerlng="{{$item->cleaner->detail->lng}}" data-customerlat="{{$item->customer_lat}}" data-customerlng="{{$item->customer_lng}}">Directions</a>
                                    </td>
                                    <td>{{$item->customer_email}}</td>
                                    <td>{{$item->customer_phone}}</td>
                                    <td>{{$item->customer_address}}</td>
                                    <td>{{$item->booking_amount}}</td>
                                    <td>
                                        <a class="btn_checkin btn btn-primary btn-sm" data-cleanerlat="{{$item->cleaner->detail->lat}}" data-cleanerlng="{{$item->cleaner->detail->lng}}" data-customerlat="{{$item->customer_lat}}" data-customerlng="{{$item->customer_lng}}">CheckIn</a>
                                        <a class="btn_checkout btn btn-warning btn-sm hide" data-cleanerlat="{{$item->cleaner->detail->lat}}" data-cleanerlng="{{$item->cleaner->detail->lng}}" data-customerlat="{{$item->customer_lat}}" data-customerlng="{{$item->customer_lng}}">CheckOut</a>
                                    </td>

                                    <td>
                                        <a class="btn_cancel btn btn-danger btn-sm" data-cleanerlat="{{$item->cleaner->detail->lat}}" data-cleanerlng="{{$item->cleaner->detail->lng}}" data-customerlat="{{$item->customer_lat}}" data-customerlng="{{$item->customer_lng}}">Cancel</a>
                                    </td>

                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                </div>

            </div>

        </div>

    </div>

@endsection


<div class="modal modal-block-lg fade" id="modal_booking_deatail" tabindex="-1"
     role="dialog" aria-labelledby="label1" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <section class="panel">
            <header class="panel-heading">
                <h2 class="panel-title customer-name">Booking Details</h2>
            </header>
            <div class="panel-body">
                <div class="modal-wrapper">
                    <table>
                        <thead>
                        <tr>
                            <td>No</td>
                            <td>Booking Status</td>
                        </tr>
                     </thead>
                     <tbody>

                     </tbody>
                    </table>
                </div>
            </div>

        </section>
    </div>
</div>


<!-- start modal dialog for google map address -->
<div class="modal fade" id="modal_directions" tabindex="-1" role="dialog" aria-labelledby="defaultModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                <h4 class="modal-title" id="noAnimModalLabel">Directions</h4>
            </div>
            <div class="modal-body" style="height: 450px">
                <div id="map" style="height: 370px; border: solid gray 1px; margin-top: 15px"></div>
            </div>
        </div>
    </div>
</div>
<!-- end modal -->




@section('page_js')

    <script src="{{ asset('public/admin/vendor/jquery-ui/jquery-ui.js') }}"></script>
    <script src="{{ asset('public/admin/vendor/select2/js/select2.js') }}"></script>
    <script src="{{ asset('public/admin/vendor/jquery-datatables/media/js/jquery.dataTables.js') }}"></script>
    <script src="{{ asset('public/admin/vendor/jquery-datatables-bs3/assets/js/datatables.js') }}"></script>
    <script src="{{ asset('public/admin/vendor/ios7-switch/ios7-switch.js') }}"></script>
    <script src="{{ asset('public/admin/vendor/bootstrap-confirmation/bootstrap-confirmation.js') }}"></script>
    <script src="{{ asset('public/admin/vendor/jquery-validation/jquery.validate.js') }}"></script>
    <script src="{{ asset('public/admin/vendor/bootstrap-wizard/jquery.bootstrap.wizard.js') }}"></script>
    <script src="https://maps.googleapis.com/maps/api/js?v=3.exp&signed in=true&key=AIzaSyA3EZ2UPRHRkyBCHHiNugjAIBps_LgGSOQ&libraries=places,drawing" type="text/javascript"></script>

    <script>
        var oTable = $('#today_booking_table').dataTable();
        var cleanerlat;
        var cleanerlng;
        var customerlat;
        var customerlng;
        var map_center_lat;
        var map_center_lng;

        $('table').on('click', 'a.btn_directions', function () {
          cleanerlat = $(this).data('cleanerlat');
          cleanerlng = $(this).data('cleanerlng');
          customerlat = $(this).data('customerlat');
          customerlng = $(this).data('customerlng');
          map_center_lat = (cleanerlat + customerlat) / 2;
          map_center_lng = (cleanerlng + customerlng) / 2;
          $('#modal_directions').modal();
          initMap();
        });

        var customer;
        var cleaner;

        function initMap() {

            var myLatLng = {lat: map_center_lat, lng: map_center_lng};
            customer = {lat: customerlat, lng: customerlng};
            cleaner = {lat: cleanerlat, lng: cleanerlng};

            var directionsService = new google.maps.DirectionsService;
            var directionsDisplay = new google.maps.DirectionsRenderer;
            map = new google.maps.Map(document.getElementById('map'), {
                center: myLatLng,
                zoom: 8
            });
            directionsDisplay.setMap(map);

            var marker_customer = new google.maps.Marker({position: customer, map: map});
            var marker_cleaner = new google.maps.Marker({position: cleaner, map: map});

            var flightPlanCoordinates = [
                cleaner,
                customer
            ];

            var flightPath = new google.maps.Polyline({
                path: flightPlanCoordinates,
                geodesic: true,
                strokeColor: '#000000',
                strokeOpacity: 1.0,
                strokeWeight: 2
            });

            flightPath.setMap(map);
            calculateAndDisplayRoute(directionsService, directionsDisplay)
        }

        function calculateAndDisplayRoute(directionsService, directionsDisplay) {

            directionsService.route({
                origin: 'Vancouver, BC',
                destination: 'Halifax, NS',
                // waypoints: waypts,
                optimizeWaypoints: true,
                travelMode: 'DRIVING'
            }, function(response, status) {
                if (status === 'OK') {
                    directionsDisplay.setDirections(response);
                    var route = response.routes[0];
                    var summaryPanel = document.getElementById('directions-panel');
                    summaryPanel.innerHTML = '';
                    // For each route, display summary information.
                    for (var i = 0; i < route.legs.length; i++) {
                        var routeSegment = i + 1;
                        summaryPanel.innerHTML += '<b>Route Segment: ' + routeSegment +
                            '</b><br>';
                        summaryPanel.innerHTML += route.legs[i].start_address + ' to ';
                        summaryPanel.innerHTML += route.legs[i].end_address + '<br>';
                        summaryPanel.innerHTML += route.legs[i].distance.text + '<br><br>';
                    }
                } else {
                    window.alert('Directions request failed due to ' + status);
                }
            });
        }

        var table = $('table');

        table.on('click', 'a.btn_checkin', function () {
            $(this).addClass('hide');
            $(this).parent().find('.btn_checkout').removeClass('hide');
        });

        table.on('click', 'a.btn_checkout', function () {
            $(this).addClass('hide');
            $(this).parent().find('.btn_checkin').removeClass('hide');
        });

        table.on('click', 'a.btn_cancel', function () {
            $(this).addClass('disabled');
        });

    </script>

@endsection




