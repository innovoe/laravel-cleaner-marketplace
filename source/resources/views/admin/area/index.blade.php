@extends('admin.layouts.app')
@section('title', 'Area')

@php ( $area = $datas['area'])
@php ( $allocate_data = $datas['allocate'])

@section('content')
    <section role="main" class="content-body">
        <header class="page-header">
            <h2>Gerenal</h2>
            <div class="right-wrapper pull-right">
                <ol class="breadcrumbs">
                    <li>
                        <a href="{{ url('admin/dashboard') }}">
                            <i class="fa fa-home"></i>
                        </a>
                    </li>
                    <li><span>Operating Area</span></li>
                </ol>
                <a class="sidebar-right-toggle" data-open="sidebar-right"><i class="fa fa-chevron-left"></i></a>
            </div>
        </header>

        <form class="form-horizontal" method="get" action="{{ url('admin/area/save') }}">
        <!-- start discount panel -->
        <section class="panel">
            <header class="panel-heading">
                <h2 class="panel-title">Operating Area</h2>
            </header>

            <div class="panel-body">
                <div class="form-group"  style="margin: 10px !important;">      
                    <div class="form-group">
                        <div class="col-sm-5 text-center">
                            
                            <header class="panel-heading">
                                <h2 class="panel-title">List</h2>
                            </header>
                            @if(!empty($datas['area']))
                            <table class="table table-bordered table-striped mb-none col-sm-12" id="service_datatable">
                                <thead>
                                <tr>
                                    <th class="text-center" width="5%">No</th>
                                    <th class="text-center" width="10%">Area name</th>
                                    <th class="text-center" width="10%">Area allocate to</th>
                                    <th class="text-center" width="10%">Actions</th>
                                </tr>
                                </thead>
                                <tbody>
                                    @foreach($datas['area'] as $item)
                                        <tr>
                                            <td class="text-center">{{ $loop->iteration }}</td>
                                            <td>{!! $item->area_name !!}</td>
                                            <td>{!! $item->allocation->allocation_name !!}</td>
                                            <td class="text-center">
                                                <a class="on-default edit-row btn-edit" data-area = "{{ $item->aid }}" data-vertice = "{{ $item->vertices }}" data-name = "{{ $item->area_name }}" data-service-url="{{route('admin.services.area', ['areaId' => $item->aid])}}" style="cursor: pointer;"><i class="fa fa-edit"></i></a>
                                                <a class="on-default confirmation-callback remove-row btn-remove" data-placement="left" data-area = "{{ $item->aid }}" style="cursor: pointer;"><i class="fa fa-trash-o"></i></a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            @endif

                            <div class="col-md-12" style="margin-top:15px;">
                                <a id="btn-add" class="pull-left btn-action btn btn-primary">Add &nbsp;<i class="fa fa-plus"></i></a>
                            </div>
                            <div class="col-md-12" style="margin-top:15px;">
                                <div class="form-group">
                                    <input type="text" class="pull-right form-control hidden" id="new-name" name="" placeholder="Area name"/>
                                </div>
                                <div class="form-group" >
                                    <select class="form-control hidden" name="allocate_to" id="allocate_to">
                                        @foreach($allocate_data as $key => $data)
                                            <option value="{{$key}}">{{$data}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group hidden" id="btn_parent_group">
                                    <a class="pull-right btn-action btn btn-warning hidden" id="btn-cancel">Cancel</a>
                                    <a class="pull-right btn-action btn btn-primary hidden" id="btn-save" style="margin-right: 5px;">Save</a>
                                    <a class="pull-right btn-action btn btn-primary hidden" id="service-url" style="margin-right: 5px;">Services</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-7">
                            <div id="map" style="height: 500px; border: solid gray 1px"></div>
                            <div id="map_drawing_is_required"></div>
                        </div>
                    </div>
                    <input type="hidden" name="vertices" value="" id="vertices" />
                </div>  
            </div>
        </section>
        <!-- end disocunt panel -->

        

        </form>

    </section>
@endsection

<!-- Custom CSS -->
@section('page_css')
    <link rel="stylesheet" href="{{ asset('public/admin/vendor/jquery-ui/jquery-ui.css') }}" />
    <link rel="stylesheet" href="{{ asset('public/admin/vendor/jquery-ui/jquery-ui.theme.css') }}" />
    <link rel="stylesheet" href="{{ asset('public/admin/vendor/select2/css/select2.css') }}" />
    <link rel="stylesheet" href="{{ asset('public/admin/vendor/select2-bootstrap-theme/select2-bootstrap.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('public/admin/vendor/jquery-datatables-bs3/assets/css/datatables.css') }}" />
    <link rel="stylesheet" href="{{ asset('public/admin/vendor/bootstrap-timepicker/css/bootstrap-timepicker.css') }}" />
    <link rel="stylesheet" href="{{ asset('public/admin/css/views/setting.css') }}">
    <link rel="stylesheet" href="{{ asset('public/admin/vendor/bootstrap-multiselect/bootstrap-multiselect.css')}}" />
@endsection

<!-- Custom JS -->
@section('page_js_vendor')
    <script src="{{ asset('public/admin/vendor/jquery-ui/jquery-ui.js') }}"></script>
    <script src="{{ asset('public/admin/vendor/select2/js/select2.js') }}"></script>
    <script src="{{ asset('public/admin/vendor/bootstrap-multiselect/bootstrap-multiselect.js') }}"></script>

    <script src="{{ asset('public/admin/vendor/ios7-switch/ios7-switch.js') }}"></script>
    <script src="{{ asset('public/admin/vendor/jquery-datatables/media/js/jquery.dataTables.js') }}"></script>
    <script src="{{ asset('public/admin/vendor/bootstrap-confirmation/bootstrap-confirmation.js') }}"></script>
    <script src="{{ asset('public/admin/vendor/bootstrap-timepicker/bootstrap-timepicker.js') }}"></script>
    <script src="{{ asset('public/admin/vendor/fuelux/js/spinner.js') }}"></script>
    <script src="{{ asset('public/admin/js/views/setting.js') }}"></script>

    <script src="https://maps.googleapis.com/maps/api/js?v=3.exp&signed in=true&key=AIzaSyD8OJWvqCanCoFm8ZQM8YFOaxIlAHwUIcQ&libraries=places,drawing" type="text/javascript"></script>

    <script>
    $.ajaxSetup({
      headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      }
    });

        var map; // Global declaration of the map
        var iw = new google.maps.InfoWindow(); // Global declaration of the infowindow
        var lat_longs = new Array();
        var markers = new Array();
        var events = new Array();
        var drawingManager;
        var blkstr = [], points = [];
        var idx = 0;
        var type = "";
        var aid=0;
        var curpolygon;

        
        $(".btn-edit").click(function(){
            initialize();
            $("#new-name").removeClass("hidden");
            $("#btn-save").removeClass("hidden");
            $("#btn-cancel").removeClass("hidden");
            $('#btn_parent_group').removeClass('hidden');
            var allocate_to = $(this).attr('data-allocate');
            $('#allocate_to option[value="'+allocate_to+'"]').attr('selected', 'selected');
            $('#allocate_to').removeClass('hidden');
            var vertices = $(this).attr("data-vertice");
            var area_name = $(this).attr("data-name");
            $("#area-name").text(area_name);
            $("#new-name").val(area_name);
            $("#new-name").removeClass("hidden");
            aid = $(this).attr("data-area");
            type="edit";

            $('#service-url').removeClass('hidden');
            var service_url = $(this).attr('data-service-url');
            $('#service-url').attr('href', service_url);

            arrvertices = vertices.split("||");
            for (var j = 0 ; j < arrvertices.length ; j++) {
                var polygon = arrvertices[j];
                var area = polygon.split(",");
                var points = [];
                for (var i = 0; i < area.length; i++) {
                    if (i%2==1)
                    points.push({
                      lat: Number(area[i-1]),
                      lng: Number(area[i])
                    });
                }
                // Construct the polygon.
                areaOfOperation = new google.maps.Polygon({
                    paths: points,
                    strokeOpacity: 0.8,
                    strokeWeight: 2,
                    fillOpacity: 0.35,
                    editable: true,
                    id:idx
                });
                overlayClickListener(areaOfOperation);
                areaOfOperation.setMap(map);
                events[idx] = areaOfOperation;
                saveVertice(events);
                idx++;
            }
        });
        $(".btn-remove").click(function(){
            initialize();
            aid = $(this).attr("data-area");
            if(confirm("Are you sure? This area will be deleted permantently!")) {
                $.ajax({
                    url: "{{ url('admin/area/delete') }}",
                    type: "post",
                    dataType: "json",
                    data: {aid: aid},
                    success: function(data) {
                        if (data.result == "success") location.href = location.href;
                    },
                    error: function(err){
                        console.log(err);
                    }
                });
            }
        });
        $("#btn-add").click(function(){
            initialize();
            $("#new-name").removeClass("hidden");
            type="add";
            $("#btn-save").removeClass("hidden");
            $("#btn-cancel").removeClass("hidden");
            $('#allocate_to').removeClass('hidden');
            $('#btn_parent_group').removeClass('hidden');
            alert("Please add area by drawing polygons.");
        });
        $("#btn-cancel").click(function(){
            type="";
            $("#btn-save").addClass("hidden");
            $("#new-name").addClass("hidden");
            $("#btn-cancel").addClass("hidden");
            $('#allocate_to').addClass('hidden');
            $('#btn_parent_group').addClass('hidden');
            $('#service-url').addClass('hidden');
            initialize();
        });

        $("#btn-save").click(function(){
            if (type == "") {
                return;
            }
            var vertices = $("#vertices").val();
            var new_name = $("#new-name").val();
            var allocate_to = $("#allocate_to").val();
            if (new_name == "") {
                alert("Please enter area name");
                return;
            }
            if (vertices == "") {
                alert("Please add area");
                return;
            }

            if (!confirm("Will you save changes?")) {
                return;
            }
            if (type == "edit") {
                $.ajax({
                    url: "{{ url('admin/area/save') }}",
                    type: "post",
                    dataType: "json",
                    data: {aid: aid, vertices: vertices, name: new_name, allocate_to: allocate_to},
                    success: function(data) {
                        if (data.result == "success") location.href = location.href;
                    },
                    error: function(err){
                        console.log(err);
                    }
                });
            } else if (type == "add") {
                $.ajax({
                    url: "{{ url('admin/area/add') }}",
                    type: "post",
                    dataType: "json",
                    data: {vertices: vertices, name: new_name, allocate_to: allocate_to},
                    success: function(data) {
                        if (data.result == "success") location.href = location.href;
                    },
                    error: function(err){
                        console.log(err);
                    }
                });

            }
        })


        function initialize() {
            events = [];
            idx = 0;
            $("#new-name").val("");
            $("#vertices").val("");
            var myLatlng = new google.maps.LatLng(51.465802, -0.291377);
            var myOptions = {
            zoom: 6,
            center: myLatlng,
            mapTypeId: google.maps.MapTypeId.ROADMAP
            }
            map = new google.maps.Map(document.getElementById("map"), myOptions);
            drawingManager = new google.maps.drawing.DrawingManager({
            drawingMode: google.maps.drawing.OverlayType.POLYGON,
            drawingControl: true,
            drawingControlOptions: {
              position: google.maps.ControlPosition.TOP_CENTER,
              drawingModes: [google.maps.drawing.OverlayType.POLYGON]
            },
            polygonOptions: {
              editable: true
            }
            });
            // <?php foreach($area as $row) { ?>
            //     var area = "<?= $row['vertices']; ?>".split(",");

            //     var points = [];
            //     for (var i = 0; i < area.length; i++) {
            //     if (i%2==1)
            //         points.push({
            //           lat: Number(area[i-1]),
            //           lng: Number(area[i])
            //         });
            //     }
            //     // Construct the polygon.
            //     areaOfOperation = new google.maps.Polygon({
            //         paths: points,
            //         strokeOpacity: 0.8,
            //         strokeWeight: 2,
            //         fillOpacity: 0.35,
            //         editable: true,
            //         id:idx
            //     });
            //     overlayClickListener(areaOfOperation);
            //     areaOfOperation.setMap(map);
            //     events[idx] = areaOfOperation;
            //     saveVertice(events);
            //     idx++;

            // <?php } ?>


            drawingManager.setMap(map);

            google.maps.event.addListener(drawingManager, "overlaycomplete", function(event) {
                var newShape = event.overlay;
                newShape.type = event.type;
            });

            google.maps.event.addListener(drawingManager, "overlaycomplete", function(event) {
                overlayClickListener(event.overlay);
                var overlay = event.overlay;
                overlay["id"] = idx;
                events[idx] = overlay;
                saveVertice(events);
                idx++;
            });
        }
        function overlayClickListener(overlay) {
          google.maps.event.addListener(overlay, "mouseup", function(event) {
            events[overlay.id] = overlay;
            saveVertice(events);
          });
        }
        google.maps.event.addDomListener(window, 'load', initialize);

        function saveVertice(events){
            $('#vertices').val("");
            for (var i = 0 ; i < events.length ; i++) {
                $('#vertices').val($('#vertices').val() + (i == 0 ? "" : "||") + events[i].getPath().getArray());
            }
            $("#vertices").val($("#vertices").val().split(" ").join("").split("(").join("").split(")").join(""));
            console.log($('#vertices').val());
        }
    </script>
@endsection
