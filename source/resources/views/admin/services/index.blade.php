@extends('admin.layouts.app')

@section('title', 'Services')



@section('content')

    <section role="main" class="content-body">

        <header class="page-header">

            <h2>Services</h2>

            <div class="right-wrapper pull-right">

                <ol class="breadcrumbs">

                    <li>

                        <a href="{{ url('admin/dashboard') }}">

                            <i class="fa fa-home"></i>

                        </a>

                    </li>

                    <li><span>Services</span></li>

                </ol>



                <a class="sidebar-right-toggle" data-open="sidebar-right"><i class="fa fa-chevron-left"></i></a>

            </div>

        </header>



        <!-- start: page -->

        <section class="panel">

            <header class="panel-heading">

                <div class="panel-actions">

                    @if(!empty($datas['services']))
                        <select class="area-select-box" id="area" onchange="updateTable()">
                            <option value="all" {{ ( $datas['areaId'] == "") ? 'selected' : '' }}>All</option>
                            @foreach($datas['area'] as $key => $area)
                                <option value="{{$key}}" {{ ( $key == $datas['areaId']) ? 'selected' : '' }}>{{$area}}</option>
                            @endforeach
                        </select>
                    @endif

                    <a href="{{ url('admin/services/create') }}" class="btn-action btn btn-primary">Add &nbsp;<i class="fa fa-plus"></i></a>

                </div>

                <h2 class="panel-title">Manage Services</h2>

            </header>

            <div class="panel-body">

                @if(!empty($datas['services']))

                    <table class="table table-bordered table-striped mb-none" id="service_datatable">

                        <thead>

                        <tr>

                            <th class="text-center" width="12%">No</th>

                            <th class="text-center" width="24%">Service Name</th>

                            <th class="text-center" width="12%">Area</th>

                            <th class="text-center" width="18%">Color</th>

                            <th class="text-center" width="18%">Types</th>

                            <th class="text-center" width="10%">Status</th>

                            <th class="text-center" width="18%">Actions</th>

                        </tr>

                        </thead>

                        <tbody>

                            @foreach($datas['services'] as $item)

                                <tr>

                                    <td class="text-center">{{ $loop->iteration }}</td>

                                    <td>{!! $item->title !!}</td>

                                    <td>{!! isset($item->area->area_name) ? $item->area->area_name : "" !!}</td>

                                    <td><i style="background-color: {{ $item->color }}; width: 100%; height: 18px; display: inline-block; vertical-align: text-top;"></i></td>



                                    <td class="text-center">

                                        @if( $loop->iteration == 1)

                                            <a href="{{ url('admin/service-method/'.$item->id) }}" class="mb-xs mt-xs mr-xs btn-sm btn-primary">Edit Types</a></td>

                                        @else

                                            <a href="{{ url('admin/service-method/'.$item->id) }}" class="mb-xs mt-xs mr-xs btn-sm btn-primary">Edit Types</a></td>

                                    @endif



                                    <td class="text-center">

                                        @if($item->status == Services::STATUS_ENABLE)

                                            <span class="service-enableservice-enable">Enable</span>

                                        @else

                                            <span class="service-disable">Disable</span>

                                        @endif

                                    </td>

                                    <td class="text-center">

                                        <a href="{{ url('admin/services/edit/'.$item->id) }}" class="on-default edit-row"><i class="fa fa-edit"></i></a>

                                        <a data-deleterow="{{ $loop->iteration - 1 }}" data-deletehref="{{ url('admin/services/delete/'.$item->id) }}" class="on-default confirmation-callback remove-row" data-placement="left" data-service = "{{ $item->id }}"><i class="fa fa-trash-o"></i></a>

                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                @endif

            </div>

        </section>

        <!-- end: page -->

    </section>



    <div id="dialog" class="modal-block mfp-hide">

        <section class="panel">

            <header class="panel-heading">

                <h2 class="panel-title">Are you sure?</h2>

            </header>

            <div class="panel-body">

                <div class="modal-wrapper">

                    <div class="modal-text">

                        <p>Are you sure that you want to delete this row?</p>

                    </div>

                </div>

            </div>

            <footer class="panel-footer">

                <div class="row">

                    <div class="col-md-12 text-right">

                        <button id="dialogConfirm" class="btn btn-primary">Confirm</button>

                        <button id="dialogCancel" class="btn btn-default">Cancel</button>

                    </div>

                </div>

            </footer>

        </section>

    </div>

@endsection



<!-- Custom CSS -->

@section('page_css')

    <link rel="stylesheet" href="{{ asset('public/admin/vendor/select2/css/select2.css') }}" />

    <link rel="stylesheet" href="{{ asset('public/admin/vendor/select2-bootstrap-theme/select2-bootstrap.min.css') }}" />

    <link rel="stylesheet" href="{{ asset('public/admin/vendor/jquery-datatables-bs3/assets/css/datatables.css') }}" />

    <link rel="stylesheet" href="{{ asset('public/admin/css/views/services.css') }}">

    <style type="text/css">
        .area-select-box{margin-top: -10px; margin-right: 5px;}
    </style>

@endsection



<!-- Custom JS -->

@section('page_js_vendor')

    <script src="{{ asset('public/admin/vendor/select2/js/select2.js') }}"></script>

    <script src="{{ asset('public/admin/vendor/jquery-datatables/media/js/jquery.dataTables.js') }}"></script>

    <script src="{{ asset('public/admin/vendor/jquery-datatables-bs3/assets/js/datatables.js') }}"></script>

    <script src="{{ asset('public/admin/vendor/bootstrap-confirmation/bootstrap-confirmation.js') }}"></script>

    <script src="{{ asset('public/admin/js/views/services.js') }}"></script>

    <!-- update -->
    <script type="text/javascript">

        function updateTable() {
            var areaId =  $('#area').val();
            window.location = "{{ route('admin.services.area')}}" +  '/'  + areaId;
        }

    </script>


@endsection

