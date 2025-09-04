
@extends('admin.layouts.app')
@section('title', 'View Cleaner')

@php( $cleaner = $datas['cleaner'])
@php( $details = $datas['details'])

@section('content')
    <section role="main" class="content-body">
        <header class="page-header">
            <h2>View Cleaner</h2>
            <div class="right-wrapper pull-right">
                <ol class="breadcrumbs">
                    <li>
                        <a href="{{ url('admin/dashboard') }}">
                            <i class="fa fa-home"></i>
                        </a>
                    </li>
                    <li>
                        <a href="{{ url('admin/staffs/applications') }}">
                            <span>New applications</span>
                        </a>
                    </li>
                </ol>

                <a class="sidebar-right-toggle" data-open="sidebar-right"><i class="fa fa-chevron-left"></i></a>
            </div>
        </header>

        <!-- start: page -->
        <section class="panel">
            <div class="panel-body">
            @if($cleaner != null)
                <div class="view" style="padding: 20px !important;">
                    <header class="clearfix">
                        <div class="row">
                            <div class="col-sm-6 mt-md">
                                <h2 class="h2 mt-none mb-sm text-dark text-weight-bold">{{ $cleaner->firstname }} {{ $cleaner->surname }}</h2>
                                <h4 class="h4 m-none text-dark text-weight-bold">{{ $cleaner->email }}</h4>
                            </div>
                            <div class="col-sm-6 text-right mt-md mb-md">
                                <div class="ib">
                                    <img src="{{ asset('public/admin/img/user/default-user.png') }}" />
                                </div>
                            </div>
                        </div>
                    </header>

                    <div class="bill-info">
                        <div class="row">
                            <div class="col-md-5" style="float: left;">
                                <div class="bill-to">
                                    <p class="h4 mb-xs text-dark text-weight-semibold">Personal Info</p>
                                    <address>
                                        Phone: &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;{{ $cleaner->phone }}
                                        <br/>
                                        Address:&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;{{ $cleaner->address }}
                                        <br/>
                                        ID/Passport:&nbsp;&nbsp;&nbsp;{{ $cleaner->identification }}
                                        <br/>
                                        Suburb: &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;{{ $cleaner->suburb }}
                                        <br/>
                                        Postal Code: &nbsp;{{ $cleaner->zip }}
                                    </address>
                                </div>
                            </div>
                            <div class="col-md-5">
                                <div class="bill-data">
                                    <p class="h4 mb-xs text-dark text-weight-semibold">Emergency Info</p>
                                    <address>
                                        Name: &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;{{ $details->emergency_name }}
                                        <br/><br/>
                                        Number:&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;{{ $details->emergency_phone }}
                                        <br/><br/>
                                        Relationship:&nbsp;&nbsp;&nbsp;{{ $details->emergency_rel }}
                                    </address>
                                </div>
                            </div>
                        </div>

                        <hr class="dotted short">
                        <div class="row">

                            <!-- cleaner's extra informations -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="h4 control-label" for="work_days">Extra Info :</label>
                                    <div class="checkbox-container">
                                        <div class="checkbox-custom checkbox-warning">
                                            <input type="checkbox" disabled id="use_whatsapp" name="use_whatsapp" @if($details->use_whatsapp == "1") checked @endif >
                                            <label for="checkbox1">Use WhatsApp?</label>
                                        </div>
                                        <div class="checkbox-custom checkbox-warning">
                                            <input type="checkbox" disabled id="cleaning_cert" name="cleaning_cert" @if($details->cleaning_cert == "1") checked @endif>
                                            <label for="checkbox2">Have a cleaning certificate?</label>
                                        </div>

                                        <div class="checkbox-custom checkbox-warning">
                                            <input type="checkbox" disabled id="finish_school" name="finish_school" @if($details->finish_school == "1") checked @endif>
                                            <label for="checkbox3">Did you finish school?</label>
                                        </div>

                                        <div class="checkbox-custom checkbox-default">
                                            <input type="checkbox" disabled id="around_dogs" name="around_dogs" @if($details->around_dogs == '1') checked @endif>
                                            <label for="around_dogs">Can you work around dogs?</label>
                                        </div>
                                        <div class="checkbox-custom checkbox-default">
                                            <input type="checkbox" disabled id="around_cats" name="around_cats" @if($details->around_cats == '1') checked @endif>
                                            <label for="around_cats">Can you work around cats?</label>
                                        </div>
                                        <div class="checkbox-custom checkbox-default">
                                            <input type="checkbox" disabled id="laundry_ironing" name="laundry_ironing" @if($details->laundry_ironing == '1') checked @endif>
                                            <label for="laundry_ironing">Can you do laundry and ironing?</label>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- cleaner's working days -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="h4 control-label" for="work_days">Available Days :</label>
                                    <div>
                                        <input type="text" class="hidden" id="work_days" name = "work_days" value="">
                                        <div class="checkbox-custom checkbox-success">
                                            <input type="checkbox" disabled id="monday" name="monday" value="Monday" @if(str_contains($details->work_days, "Monday")) checked  @endif>
                                            <label for="monday">Monday</label>
                                        </div>
                                        <div class="checkbox-custom checkbox-success">
                                            <input type="checkbox" disabled id="tuesday" name="tuesday" value="Tuesday" @if(str_contains($details->work_days, "Tuesday")) checked @endif>
                                            <label for="tuesday">Tuesday</label>
                                        </div>
                                        <div class="checkbox-custom checkbox-success">
                                            <input type="checkbox" disabled id="wednesday" name="wednesday" value="Wednesday" @if(str_contains($details->work_days, "Wednesday")) checked @endif>
                                            <label for="wednesday">Wednesday</label>
                                        </div>
                                        <div class="checkbox-custom checkbox-success">
                                            <input type="checkbox" disabled id="thursday" name="thursday" value="Thursday" @if(str_contains($details->work_days, "Thursday")) checked @endif>
                                            <label for="tursday">Thursday</label>
                                        </div>
                                        <div class="checkbox-custom checkbox-success">
                                            <input type="checkbox" disabled id="friday" name="friday" value="Friday" @if(str_contains($details->work_days, "Friday")) checked @endif>
                                            <label for="friday">Friday</label>
                                        </div>
                                        <div class="checkbox-custom checkbox-success">
                                            <input type="checkbox" disabled id="saturday" name="saturday" value="Saturday" @if(str_contains($details->work_days, "Saturday")) checked @endif>
                                            <label for="saturday">Saturday</label>
                                        </div>
                                        <div class="checkbox-custom checkbox-success">
                                            <input type="checkbox" disabled id="sunday" name="sunday" value="Sunday" @if(str_contains($details->work_days, "Sunday")) checked @endif>
                                            <label for="sunday">Sunday</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <hr class="dotted short">

                        <!-- cleaner's working days -->
                        <div class="row">
                            <div class="form-group">
                                <label class="col-sm-3 control-label" for="miles" style="margin-top: -10px;">Willing to work how far<br>from home? </label>
                                <div class="col-sm-9">
                                    <div class="row form-group">
                                        <div class="col-sm-2">
                                            <select class="form-control" id="miles" name="miles" disabled>
                                                <option value="1" @if($details->miles == "1") selected @endif>1</option>
                                                <option value="2" @if($details->miles == "2") selected @endif>2</option>
                                                <option value="3" @if($details->miles == "3") selected @endif>3</option>
                                                <option value="4" @if($details->miles == "4") selected @endif>4</option>
                                                <option value="5" @if($details->miles == "5") selected @endif>5</option>
                                                <option value="6" @if($details->miles == "6") selected @endif>6</option>
                                                <option value="7" @if($details->miles == "7") selected @endif>7</option>
                                                <option value="8" @if($details->miles == "8") selected @endif>8</option>
                                                <option value="9" @if($details->miles == "9") selected @endif>9</option>
                                                <option value="10" @if($details->miles == "10") selected @endif>10</option>
                                            </select>
                                        </div>
                                        <label class="col-sm-3 control-label" style="text-align: left !important;">Miles</label>
                                    </div>
                                </div>
                            </div>

                            <hr class="dotted tall">
                            <div class="form-group">
                                <label class="col-sm-3 control-label" for="other_cert">Any other certificates?</label>
                                <div class="col-sm-6">
                                    <input type="text" class="form-control" disabled id="other_cert" name="other_cert" value="{{ $details->other_cert }}">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-3 control-label" for="other_lang">Apart from English I speak</label>
                                <div class="col-sm-6">
                                    <input type="text" class="form-control" disabled id="other_lang" name="other_lang" value="{{ $details->other_lang }}">
                                </div>
                            </div>

                            <!-- experience -->
                            <hr class="dotted tall">
                            <div class="form-group">
                                <label class="col-sm-3 control-label" for="working_days">How many years cleaning experience in private homes?</label>
                                <div class="col-sm-9">
                                    <div class="row">
                                        <div class="col-sm-2">
                                            <select class="form-control" id="work_years" name="work_years" disabled>
                                                <option value="1"  @if($details->work_years == "1") selected @endif>1</option>
                                                <option value="2"  @if($details->work_years == "2") selected @endif>2</option>
                                                <option value="3"  @if($details->work_years == "3") selected @endif>3</option>
                                                <option value="4"  @if($details->work_years == "4") selected @endif>4</option>
                                                <option value="5"  @if($details->work_years == "5") selected @endif>5</option>
                                                <option value="6"  @if($details->work_years == "6") selected @endif>6</option>
                                                <option value="7"  @if($details->work_years == "7") selected @endif>7</option>
                                                <option value="8"  @if($details->work_years == "8") selected @endif>8</option>
                                                <option value="9"  @if($details->work_years == "9") selected @endif>9</option>
                                                <option value="10" @if($details->work_years == "10") selected @endif>10</option>
                                            </select>
                                        </div>
                                        <label class="col-sm-3 control-label" style="text-align: left !important;">Years</label>
                                    </div>
                                    <br>
                                    <div class="checkbox-custom checkbox-success">
                                        <input type="checkbox" id="can_cleanOffice" name="can_cleanOffice" disabled @if($details->can_cleanOffice == "1") checked @endif>
                                        <label for="experience_office">Do you have experience cleaning offices</label>
                                    </div>

                                    <div class="checkbox-custom checkbox-success">
                                        <input type="checkbox" id="can_cleanHouse" name="can_cleanHouse" disabled @if($details->can_cleanHouse == "1") checked @endif>
                                        <label for="experience_house">Do you have experience cleaning hotels or guesthouses?</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
                <br/><br/>

                <div class="text-right mr-lg">
                    <a class="btn btn-warning"><i class="fa fa-envelope"></i> Send Email</a>
                    <a class="btn btn-primary ml-sm"><i class="fa fa-print"></i> Print</a>
                </div>
            </div>
            @endif
        </section>

        <!-- end: page -->

    </section>

@endsection

<!-- Custom CSS -->
@section('page_css')
    <link rel="stylesheet" href="{{ asset('public/admin/vendor/jquery-ui/jquery-ui.css') }}" />
    <link rel="stylesheet" href="{{ asset('public/admin/vendor/select2/css/select2.css') }}" />
    <link rel="stylesheet" href="{{ asset('public/admin/vendor/select2-bootstrap-theme/select2-bootstrap.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('public/admin/vendor/bootstrap-colorpicker/css/bootstrap-colorpicker.css') }}" />
    <link rel="stylesheet" href="{{ asset('public/admin/vendor/jquery-datatables-bs3/assets/css/datatables.css') }}" />
    <link rel="stylesheet" href="{{ asset('public/admin/vendor/dropzone/basic.css') }}" />
    <link rel="stylesheet" href="{{ asset('public/admin/vendor/dropzone/dropzone.css') }}" />
    <link rel="stylesheet" href="{{ asset('public/admin/vendor/jquery-jcrop/css/jquery.Jcrop.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('public/admin/css/views/staff.css') }}">
    <link rel="stylesheet" href="{{ asset('public/admin/vendor/bootstrap-fileupload/bootstrap-fileupload.min.css') }}">
    <link rel="stylesheet" href="{{ asset('public/admin/vendor/bootstrap-datepicker/css/bootstrap-datepicker3.css') }}" />
@endsection

<!-- Custom JS -->
@section('page_js_vendor')
    <script src="{{ asset('public/admin/vendor/jquery-ui/jquery-ui.js') }}"></script>
    <script src="{{ asset('public/admin/vendor/select2/js/select2.js') }}"></script>
    <script src="{{ asset('public/admin/vendor/bootstrap-colorpicker/js/bootstrap-colorpicker.js') }}"></script>
    <script src="{{ asset('public/admin/vendor/jquery-datatables/media/js/jquery.dataTables.js') }}"></script>
    <script src="{{ asset('public/admin/vendor/jquery-datatables-bs3/assets/js/datatables.js') }}"></script>
    <script src="{{ asset('public/admin/vendor/dropzone/dropzone.js') }}"></script>
    <script src="{{ asset('public/admin/vendor/ios7-switch/ios7-switch.js') }}"></script>
    <script src="{{ asset('public/admin/vendor/jquery-jcrop/js/jquery.Jcrop.min.js') }}"></script>
    <script src="{{ asset('public/admin/vendor/jquery-maskedinput/jquery.maskedinput.js') }} "></script>
    <script src="{{ asset('public/admin/vendor/jquery-validation/jquery.validate.js') }}"></script>
    <script src="{{ asset('public/admin/vendor/bootstrap-wizard/jquery.bootstrap.wizard.js') }}"></script>
    <script src="{{ asset('public/admin/vendor/fuelux/js/spinner.js') }}"></script>
    <script src="{{ asset('public/admin/vendor/bootstrap-datepicker/js/bootstrap-datepicker.js') }}"></script>
@endsection

@section('page_js_page')
    <script src="{{ asset('public/admin/js/views/staffs.js') }}"></script>
    <script type="text/javascript">

        function viewPrint() {

            //Get the HTML of div
            var viewHTML = $('.view').html();

            //Get the HTML of whole page
            var oldPage = document.body.innerHTML;

            //Reset the page's HTML with div's HTML only
            $('.body').html(viewHTML);

            //Print Page
            window.print();

            //Restore orignal HTML
            document.body.innerHTML = oldPage;
        }

    </script>

@endsection
