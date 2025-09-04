@extends('customer.layouts.app')

@section('title', 'Help')



@section('content')



    <div role="main" class="main">



        <!-- header -->

        <section class="page-header">

            <div class="container">

                <div class="row">

                    <div class="col-md-12">

                        <ul class="breadcrumb">

                            <li><a href="{{ url('/') }}">Home</a></li>

                            <li><a href="{{ route('customer.help.index') }}">Help</a></li>

                            <li class="active">Submit a request</li>

                        </ul>

                    </div>

                </div>

                <div class="row">

                    <div class="col-md-12">

                        <h1>Submit a Request</h1>

                    </div>

                </div>

            </div>

        </section>



        <!-- content -->

        <div class="help-main">

            <div class="container">

                <form class="form-horizontal" id="request_form">



                    <!-- email address -->

                    <div class="row">

                        <div class="form-group col-md-8">

                            <label class="control-label" for="w4-email">Your email address*</label>

                            <input type="text" class="form-control" name="email" id="w4-email" required>

                        </div>

                    </div>



                    <!-- subject -->

                    <div class="row">

                        <div class="form-group col-md-8">

                            <label class="control-label" for="w4-subject">Subject*</label>

                            <input type="text" class="form-control" name="subject" id="w4-subject" required>

                        </div>

                    </div>



                    <!-- description -->

                    <div class="row">

                        <div class="form-group col-md-8">

                            <label class="control-label" for="w4-description">Description*</label>

                            <textarea maxlength="5000" data-msg-required="Please enter description." rows="10" class="form-control" name="description" id="description" required></textarea>

                            <p>Please enter the details of your request! A member of our support staff will respond as soon as possible. </p>

                        </div>

                    </div>



                    <!-- attachment -->

                    <div class="row">

                        <div class="form-group col-md-8">

                            <label class="control-label">Attachments</label>

                            <div class="row">

                                <div class="col-md-8">

                                    <div class="fileupload fileupload-new" data-provides="fileupload">

                                        <div class="input-append">

                                            <div class="uneditable-input">

                                                <i class="fa fa-file fileupload-exists"></i>

                                                <span class="fileupload-preview"></span>

                                            </div>

                                    <span class="btn btn-default btn-file">

                                        <span class="fileupload-exists">Change</span>

                                        <span class="fileupload-new">Select file</span>

                                        <input type="file" />

                                    </span>

                                            <a href="#" class="btn btn-default fileupload-exists" data-dismiss="fileupload">Remove</a>

                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>



                    <!-- submit button -->

                    <div class="row">

                        <div class="form-group col-md-12">

                            <input type="submit" value="Submit" class="btn btn-primary btn-lg mb-xlg" data-loading-text="Loading...">

                        </div>

                    </div>



                </form>



            </div>



        </div>



    </div>



@endsection



<!-- Custom CSS -->

@section('page_css')

    <link rel="stylesheet" href="{{ asset('public/admin/vendor/bootstrap-fileupload/bootstrap-fileupload.min.css') }}" />

    <link rel="stylesheet" href="{{ asset('public/customer/css/views/help.css') }}">

@endsection



@section('page_js')

    <script src="{{ asset('public/admin/vendor/bootstrap-fileupload/bootstrap-fileupload.min.js') }}"></script>

@endsection