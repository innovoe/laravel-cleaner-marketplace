@extends('admin.layouts.app')

@section('title', 'Settings')



@php ( $setting = $datas['setting'])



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

                    <li><span>Settings</span></li>

                </ol>

                <a class="sidebar-right-toggle" data-open="sidebar-right"><i class="fa fa-chevron-left"></i></a>

            </div>

        </header>



        <form class="form-horizontal" method="get" action="{{ url('admin/setting/save') }}">



        <!-- start admin panel -->

        <section class="panel">

            <header class="panel-heading">

                <h2 class="panel-title">Administrator Informations</h2>

            </header>



            <div class="panel-body">



                <!-- admin email -->

                <div class="form-group">

                    <label class="col-md-4 control-label">Administrator Email</label>

                    <div class="col-md-5">

                        <div class="input-group mb-md">

                            <span class="input-group-addon btn-default"><i class="fa fa-envelope"></i></span>

                            <input type="email" class="form-control" name="adminEmail" id="adminEmail" placeholder="Enter Email Address" value="{{$setting->adminEmail}}" required>

                        </div>

                    </div>

                </div>



                <!-- sender email -->

                <div class="form-group">

                    <label class="col-md-4 control-label">Sender Email</label>

                    <div class="col-md-5">

                        <div class="input-group mb-md">

                            <span class="input-group-addon btn-default"><i class="fa fa-envelope"></i></span>

                            <input type="email" class="form-control" name="senderEmail" id="senderEmail" placeholder="Enter Email Address" value="{{$setting->senderEmail}}" required>

                        </div>

                    </div>

                </div>

            </div>



        </section>

        <!-- end administrator panel -->



        <!-- start cleaner panel -->

        <section class="panel">

            <header class="panel-heading">

                <h2 class="panel-title">Cleaner Informations</h2>

            </header>



            <div class="panel-body">



                <!-- cleaner's tax -->

                <div class="form-group">

                    <label class="col-md-4 control-label">Tax of Cleaner</label>

                    <div class="col-md-2">

                        <div >

                            <div class="input-group">

                                <input type="number" class="spinner-input form-control" id="tax" name="tax" placeholder="1 ~ 100" value="{{$setting->tax}}"  required>

                                <span class="input-group-addon">%</span>

                            </div>

                        </div>

                    </div>

                </div>



                <!-- display review of cleaner -->

                <div class="form-group">

                    <label class="col-md-4 control-label">Display Review of Cleaner</label>

                    <div class="col-md-3">

                        <div class="switch switch-primary">

                            <input type="checkbox" data-plugin-ios-switch name="showReview" @if($setting->showReview == 1) checked @endif>

                        </div>

                    </div>

                </div>



                <!-- chat between customer and cleaner -->

                <div class="form-group">

                    <label class="col-md-4 control-label">Chatting with Customers</label>

                    <div class="col-md-3">

                        <div class="switch switch-primary">

                            <input type="checkbox" data-plugin-ios-switch name="chatCustomerCleaner" @if($setting->chatCustomerCleaner == 1) checked @endif>

                        </div>

                    </div>

                </div>

            </div>

        </section>

        <!-- end cleaner panel -->



        <!-- start vat panel -->

        <section class="panel">

            <header class="panel-heading">

                <h2 class="panel-title">Vat Informations</h2>

            </header>



            <div class="panel-body">



                <!-- vat rate -->

                <div class="form-group">

                    <label class="col-md-4 control-label">Vat Rate</label>

                    <div class="col-md-2">

                        <div >

                            <div class="input-group">

                                <input type="number" class="spinner-input form-control" id="vat_rate" name="vat_rate" placeholder="1 ~ 100" value="{{$setting->vat_rate}}"  required>

                                <span class="input-group-addon">%</span>

                            </div>

                        </div>

                    </div>

                </div>



                <!-- vat enable -->

                <div class="form-group">

                    <label class="col-md-4 control-label">Vat Enable</label>

                    <div class="col-md-3">

                        <div class="switch switch-primary">

                            <input type="checkbox" data-plugin-ios-switch name="vat_enable" @if($setting->vat_enable == 'Active') checked @endif>

                        </div>

                    </div>

                </div>



            </div>

        </section>

        <!-- end vat panel -->



        <!-- start booking panel -->

        <section class="panel">

            <header class="panel-heading">

                <h2 class="panel-title">Booking Informations</h2>

            </header>



            <div class="panel-body">



                <!-- producting price -->

                <div class="form-group">

                    <label class="col-md-4 control-label">Cleaning Products Price Front End</label>

                    <div class="col-md-2">

                        <div >

                            <div class="input-group">

                                <input type="number" class="spinner-input form-control" id="productPrice" name="productPrice" placeholder="1 ~ 100" value="{{$setting->productPrice}}"  required>

                                <span class="input-group-addon">£</span>

                            </div>

                        </div>

                    </div>

                </div>



                <!-- producting price -->

                <div class="form-group">

                    <label class="col-md-4 control-label">Premium Percentage For Sunday</label>

                    <div class="col-md-2">

                        <div >

                            <div class="input-group">

                                <input type="number" class="spinner-input form-control" id="percentSunday" name="percentSunday" placeholder="1 ~ 100" value="{{$setting->percentSunday}}"  required>

                                <span class="input-group-addon">%</span>

                            </div>

                        </div>

                    </div>

                </div>



                <!-- cancellation buffer time of booking -->

                <div class="form-group">

                    <label class="col-md-4 control-label">Cancellation Buffer Time</label>

                    <div class="col-md-2">

                        <select class="form-control" name="bookCancelTime">

                            <option value="1" @if($setting->bookCancelTime == 1) selected @endif>14:00</option>

                            <option value="2" @if($setting->bookCancelTime == 2) selected @endif>14:30</option>

                            <option value="3" @if($setting->bookCancelTime == 3) selected @endif>15:00</option>

                            <option value="4" @if($setting->bookCancelTime == 4) selected @endif>15:30</option>

                            <option value="5" @if($setting->bookCancelTime == 5) selected @endif>16:00</option>

                            <option value="6" @if($setting->bookCancelTime == 6) selected @endif>16:30</option>

                        </select>

                    </div>

                </div>

                <!-- producting price -->
                <div class="form-group">
                    <label class="col-md-4 control-label">Customer Late Cancellation Percentage Fee</label>
                    <div class="col-md-2">
                        <div >
                            <div class="input-group">
                                <input type="number" class="spinner-input form-control" id="cancellation_fee" name="cancellation_fee" placeholder="1 ~ 100" value="{{$setting->cancellation_fee}}"  required>
                                <span class="input-group-addon">%</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- booking time -->

                <div class="form-group">

                    <label class="col-md-4 control-label">Operating Hours</label>

                    <div class="col-md-4">

                        <div class="input-daterange input-group">

                            <span class="input-group-addon"><i class="fa fa-clock-o"></i></span>

                            <select class="form-control" name="book_startTime" id="book_startTime">

                                <option value="07:00" @if($setting->book_startTime == "07:00") selected @endif>07:00</option>

                                <option value="07:30" @if($setting->book_startTime == "07:30") selected @endif>07:30</option>

                                <option value="08:00" @if($setting->book_startTime == "08:00") selected @endif>08:00</option>

                                <option value="08:30" @if($setting->book_startTime == "08:30") selected @endif>08:30</option>

                                <option value="09:00" @if($setting->book_startTime == "09:00") selected @endif>09:00</option>

                                <option value="09:30" @if($setting->book_startTime == "09:30") selected @endif>09:30</option>

                                <option value="10:00" @if($setting->book_startTime == "10:00") selected @endif>10:00</option>

                                <option value="10:30" @if($setting->book_startTime == "10:30") selected @endif>10:30</option>

                                <option value="11:00" @if($setting->book_startTime == "11:00") selected @endif>11:00</option>

                                <option value="11:30" @if($setting->book_startTime == "11:30") selected @endif>11:30</option>

                                <option value="12:00" @if($setting->book_startTime == "12:00") selected @endif>12:00</option>

                                <option value="12:30" @if($setting->book_startTime == "12:30") selected @endif>12:30</option>

                                <option value="13:00" @if($setting->book_startTime == "13:00") selected @endif>13:00</option>

                                <option value="13:30" @if($setting->book_startTime == "13:30") selected @endif>13:30</option>

                                <option value="14:00" @if($setting->book_startTime == "14:00") selected @endif>14:00</option>

                                <option value="14:30" @if($setting->book_startTime == "14:30") selected @endif>14:30</option>

                                <option value="15:00" @if($setting->book_startTime == "15:00") selected @endif>15:00</option>

                                <option value="15:30" @if($setting->book_startTime == "15:30") selected @endif>15:30</option>

                                <option value="16:00" @if($setting->book_startTime == "16:00") selected @endif>16:00</option>

                                <option value="16:30" @if($setting->book_startTime == "16:30") selected @endif>16:30</option>

                                <option value="17:00" @if($setting->book_startTime == "17:00") selected @endif>17:00</option>

                                <option value="17:30" @if($setting->book_startTime == "17:30") selected @endif>17:30</option>

                                <option value="18:00" @if($setting->book_startTime == "18:00") selected @endif>18:00</option>

                            </select>

                            <span class="input-group-addon">To</span>

                            <select class="form-control" name="book_endTime" id="book_endTime">

                                <option value="07:00" @if($setting->book_endTime == "07:00") selected @endif>07:00</option>

                                <option value="07:30" @if($setting->book_endTime == "07:30") selected @endif>07:30</option>

                                <option value="08:00" @if($setting->book_endTime == "08:00") selected @endif>08:00</option>

                                <option value="08:30" @if($setting->book_endTime == "08:30") selected @endif>08:30</option>

                                <option value="09:00" @if($setting->book_endTime == "09:00") selected @endif>09:00</option>

                                <option value="09:30" @if($setting->book_endTime == "09:30") selected @endif>09:30</option>

                                <option value="10:00" @if($setting->book_endTime == "10:00") selected @endif>10:00</option>

                                <option value="10:30" @if($setting->book_endTime == "10:30") selected @endif>10:30</option>

                                <option value="11:00" @if($setting->book_endTime == "11:00") selected @endif>11:00</option>

                                <option value="11:30" @if($setting->book_endTime == "11:30") selected @endif>11:30</option>

                                <option value="12:00" @if($setting->book_endTime == "12:00") selected @endif>12:00</option>

                                <option value="12:30" @if($setting->book_endTime == "12:30") selected @endif>12:30</option>

                                <option value="13:00" @if($setting->book_endTime == "13:00") selected @endif>13:00</option>

                                <option value="13:30" @if($setting->book_endTime == "13:30") selected @endif>13:30</option>

                                <option value="14:00" @if($setting->book_endTime == "14:00") selected @endif>14:00</option>

                                <option value="14:30" @if($setting->book_endTime == "14:30") selected @endif>14:30</option>

                                <option value="15:00" @if($setting->book_endTime == "15:00") selected @endif>15:00</option>

                                <option value="15:30" @if($setting->book_endTime == "15:30") selected @endif>15:30</option>

                                <option value="16:00" @if($setting->book_endTime == "16:00") selected @endif>16:00</option>

                                <option value="16:30" @if($setting->book_endTime == "16:30") selected @endif>16:30</option>

                                <option value="17:00" @if($setting->book_endTime == "17:00") selected @endif>17:00</option>

                                <option value="17:30" @if($setting->book_endTime == "17:30") selected @endif>17:30</option>

                                <option value="18:00" @if($setting->book_endTime == "18:00") selected @endif>18:00</option>

                            </select>

                        </div>

                    </div>

                </div>



                <!-- last time -->

                <div class="form-group">

                    <label class="col-md-4 control-label">Latest Next Day Booking Time</label>

                    <div class="col-md-2">

                        <div class="input-daterange input-group">

                            <span class="input-group-addon"><i class="fa fa-clock-o"></i></span>

                            <select class="form-control" name="last_time" id="last_time">

                                <option value="07:00" @if($setting->last_time == "07:00") selected @endif>07:00</option>

                                <option value="07:30" @if($setting->last_time == "07:30") selected @endif>07:30</option>

                                <option value="08:00" @if($setting->last_time == "08:00") selected @endif>08:00</option>

                                <option value="08:30" @if($setting->last_time == "08:30") selected @endif>08:30</option>

                                <option value="09:00" @if($setting->last_time == "09:00") selected @endif>09:00</option>

                                <option value="09:30" @if($setting->last_time == "09:30") selected @endif>09:30</option>

                                <option value="10:00" @if($setting->last_time == "10:00") selected @endif>10:00</option>

                                <option value="10:30" @if($setting->last_time == "10:30") selected @endif>10:30</option>

                                <option value="11:00" @if($setting->last_time == "11:00") selected @endif>11:00</option>

                                <option value="11:30" @if($setting->last_time == "11:30") selected @endif>11:30</option>

                                <option value="12:00" @if($setting->last_time == "12:00") selected @endif>12:00</option>

                                <option value="12:30" @if($setting->last_time == "12:30") selected @endif>12:30</option>

                                <option value="13:00" @if($setting->last_time == "13:00") selected @endif>13:00</option>

                                <option value="13:30" @if($setting->last_time == "13:30") selected @endif>13:30</option>

                                <option value="14:00" @if($setting->last_time == "14:00") selected @endif>14:00</option>

                                <option value="14:30" @if($setting->last_time == "14:30") selected @endif>14:30</option>

                                <option value="15:00" @if($setting->last_time == "15:00") selected @endif>15:00</option>

                                <option value="15:30" @if($setting->last_time == "15:30") selected @endif>15:30</option>

                                <option value="16:00" @if($setting->last_time == "16:00") selected @endif>16:00</option>

                                <option value="16:30" @if($setting->last_time == "16:30") selected @endif>16:30</option>

                                <option value="17:00" @if($setting->last_time == "17:00") selected @endif>17:00</option>

                                <option value="17:30" @if($setting->last_time == "17:30") selected @endif>17:30</option>

                                <option value="18:00" @if($setting->last_time == "18:00") selected @endif>18:00</option>

                            </select>

                        </div>

                    </div>

                </div>

            </div>



        </section>

        <!-- end cleaner panel -->



        <!-- start discount panel -->

        <section class="panel">

            <header class="panel-heading">

                <h2 class="panel-title">Discount & Service Fee</h2>

            </header>



            <div class="panel-body">



                <!-- 3x discount  -->

                <div class="form-group">

                    <label class="col-md-4 control-label">Booking Discount for 3 Times</label>

                    <div class="col-md-2">

                        <div >

                            <div class="input-group">

                                <input type="number" class="spinner-input form-control" id="discount_3x" name="discount_3x" placeholder="1 ~ 100" value="{{$setting->discount_3x}}"  required>

                                <span class="input-group-addon">%</span>

                            </div>

                        </div>

                    </div>

                </div>



                <!-- 4x discount  -->

                <div class="form-group">

                    <label class="col-md-4 control-label">Booking Discount for 4 Times</label>

                    <div class="col-md-2">

                        <div >

                            <div class="input-group">

                                <input type="number" class="spinner-input form-control" id="discount_4x" name="discount_4x" placeholder="1 ~ 100" value="{{$setting->discount_4x}}"  required>

                                <span class="input-group-addon">%</span>

                            </div>

                        </div>

                    </div>

                </div>



                <!-- 5x discount  -->

                <div class="form-group">

                    <label class="col-md-4 control-label">Booking Discount for 5 Times</label>

                    <div class="col-md-2">

                        <div >

                            <div class="input-group">

                                <input type="number" class="spinner-input form-control" id="discount_5x" name="discount_5x" placeholder="1 ~ 100" value="{{$setting->discount_5x}}"  required>

                                <span class="input-group-addon">%</span>

                            </div>

                        </div>

                    </div>

                </div>



                <!-- service fee -->

                <div class="form-group">

                    <label class="col-md-4 control-label">Service Fee</label>

                    <div class="col-md-2">

                        <div data-plugin-spinner data-plugin-options='{ "value":"", "min": 1, "max": 999 }'>

                            <div class="input-group">

                                <input type="text" class="spinner-input form-control" id="service_fee" name="service_fee" placeholder="1 ~ 100" value="{{$setting->service_fee}}"  required>

                                <span class="input-group-addon">£</span>

                            </div>

                        </div>

                    </div>

                </div>

            </div>



            <footer class="panel-footer">

                <div class="row">

                    <div class="col-md-12 text-center">

                        <button id="save" class="btn btn-primary" type="submit">Save Settings</button>

                    </div>

                </div>

            </footer>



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

@endsection

