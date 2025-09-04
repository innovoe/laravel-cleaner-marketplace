@extends('admin.layouts.app')
@section('title', 'Update Employee')

@php( $user = $datas['user'])
@php( $details = $datas['details'])
@php( $questions = $datas['questions'])
@php( $images = $datas['images'])

@section('content')
    <section role="main" class="content-body">
        <header class="page-header">
            <h2>Update Employee</h2>
            <div class="right-wrapper pull-right">
                <ol class="breadcrumbs">
                    <li>
                        <a href="{{ url('admin/dashboard') }}">
                            <i class="fa fa-home"></i>
                        </a>
                    </li>
                    <li>
                        <a href="{{ url('admin/staffs') }}">
                            <span>Employee List</span>
                        </a>
                    </li>
                </ol>

                <a class="sidebar-right-toggle" data-open="sidebar-right"><i class="fa fa-chevron-left"></i></a>
            </div>
        </header>

        <!-- start content -->
        <div class="row">
            <section class="panel form-wizard" id="w1">
                <form class="form-horizontal" action="{{ url('admin/staffs/update/' . $user->id) }}" enctype="multipart/form-data" method="post">
                    {{ csrf_field() }}
                    <input type="hidden" name="area_id" id="area_id" value=""/>

                    <!-- photo -->
                    <div class="col-md-3">
                        <section class="panel">
                            <div class="panel-body">
                                <div class="text-center">
                                    @if(!empty($user->image))
                                        <img data-imagename="{{$user->image}}" id="pcaol{{$user->id}}addonimage" src="{{asset('public/admin/img/user/' . $user->image)}}" class="ct-clean-service-addons-image" width="100%">
                                        <input type="text" class="hidden" name="image" id="image" value="{{ $user->image }}" required>
                                    @else
                                        <img data-imagename="" id="pcaol{{$user->id}}addonimage" src="{{asset('public/admin/img/user/default-user.png')}}" class="ct-clean-service-addons-image" width="100%">
                                        <input type="text" class="hidden" name="image" id="image" value="default-user.png" required>
                                    @endif
                                </div>
                            </div>
                        </section>

                        <!-- upload button -->
                        <div class="fileupload fileupload-new text-center" data-provides="fileupload" style=" margin-top: 10px;">
                            <div class="input-append">
                                <span class="btn btn-default btn-file" style="width: 100px; height: 34px;">
                                    <span class="fileupload-new">Upload <i class="fa fa-upload"></i></span>
                                    <input type="file" data-us="pcaol{{$user->id}}" data-id="{{$user->id}}" class="ct-upload-images" id="ct-upload-imagepcaol{{$user->id}}" style="margin-top: 5px;">
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- profile -->
                    <div class="col-md-9">
                        <div class="tabs">
                            <ul class="nav nav-tabs nav-justify">
                                <li id="tab1" class="active"><a href="#w1-gerenal" data-toggle="tab" class="text-center">Personal Info</a></li>
                                <li id="tab2"><a href="#w1-availability" data-toggle="tab" class="text-center">Availability</a></li>
                                <li id="tab3"><a href="#w1-bank" data-toggle="tab" class="text-center">Bank Details</a></li>
                                <li id="tab4"><a href="#w1-document" data-toggle="tab" class="text-center">Identity Document</a></li>
                                <li id="tab5"><a href="#w1-commission " data-toggle="tab" class="text-center">Commission</a></li>
                                <li id="tab6"><a href="#w1-area " data-toggle="tab" class="text-center">Operating Area</a></li>
                            </ul>

                            <div class="tab-content">

                                <!-- Gerenal -->
                                <div id="w1-gerenal" class="tab-pane active">

                                    <!-- profile  -->
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label class="col-sm-3 control-label" for="firstname">First Name <span class="required">*</span></label>
                                                <div class="col-md-7">
                                                    <input type="text" class="form-control" id="firstname" name="firstname" value="{{ $user->firstname }}" required>
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <label class="col-sm-3 control-label" for="surname">Surname <span class="required">*</span></label>
                                                <div class="col-md-7">
                                                    <input type="text" class="form-control" id="surname" name="surname" value="{{ $user->surname }}" required>
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <label class="col-sm-3 control-label" for="email">Email <span class="required">*</span></label>
                                                <div class="col-md-7">
                                                    <input type="email" class="form-control" id="email" name="email" value="{{ $user->email }}" required>
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <label class="col-sm-3 control-label" for="email">Date Of Birth <span class="required">*</span></label>
                                                <div class="col-sm-7">
                                                    <input type="text" data-plugin-datepicker class="form-control input-sm" name="dob" id="dob" required placeholder="YYYY-MM-DD" value="{{$user->dob}}">
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <label class="col-sm-3 control-label" for="email">Gender <span class="required" aria-required="true">*</span></label>
                                                <div class="col-sm-6">
                                                    <label class="radio-inline">
                                                        <input type="radio" name="gender" value="male" @if($user->gender == 'male') checked @endif>Male
                                                    </label>
                                                    <label class="radio-inline">
                                                        <input type="radio" name="gender" value="female" @if($user->gender == 'female') checked @endif>Female
                                                    </label>
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <label class="col-sm-3 control-label" for="phone">Cellphone number <span class="required">*</span></label>
                                                <div class="col-md-7">
                                                    <input type="text" class="form-control" name="phone" id="phone" value="{{ $user->phone  }}" placeholder="1234 567890" required>
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <label class="col-md-3 control-label" for="identification">ID/Passport number <span class="required">*</span></label>
                                                <div class="col-md-7">
                                                    <input type="text" class="form-control" id="identification" name="identification" value="{{ $user->identification }}"  required>
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <label class="col-md-3 control-label" for="address">Your home address <span class="required">*</span></label>
                                                <div class="col-md-7">
                                                    <div class="row" style="margin : 0px !important;">
                                                        <input type="text" class="form-control" id="address" name="address" value="{{ $user->address }}" required>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <label class="col-md-3 control-label" for="suburb">Suburb <span class="required">*</span></label>
                                                <div class="col-md-7">
                                                    <input type="text" class="form-control" id="suburb" name="suburb" value="{{ $user->suburb }}" required>
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <label class="col-md-3 control-label" for="zip">Postal Code <span class="required">*</span></label>
                                                <div class="col-md-7">
                                                    <input type="text" class="form-control" id="zip" name="zip" value="{{ $user->zip }}" required>
                                                </div>
                                            </div>

                                            <!-- description -->
                                            <div class="form-group">
                                                <label class="col-md-3 control-label" for="description">Description <span class="required">*</span></label>
                                                <div class="col-md-7">
                                                    <textarea class="form-control" rows="3" id="description" name="description" style="margin-top: 0px; margin-bottom: 0px; height: 95px;" required>{{ $user->description }}</textarea>
                                                </div>
                                            </div>

                                            <!-- cleaner's review -->
                                            <div class="form-group">
                                                <label class="col-md-3 control-label">Review</label>
                                                <div class="col-md-3">
                                                    <input type="text" class="form-control" id="review" name="review" placeholder="1 ~ 5" value="{{ $user->review }}">
                                                </div>
                                            </div>

                                            <!-- active / inactive -->
                                            <div class="form-group">
                                                <label class="col-md-3 control-label" for="enable_booking">Active / Inactive</label>
                                                <div class="col-md-7">
                                                    <div class="switch switch-sm switch-primary">
                                                        <input type="checkbox" name="enable_booking" data-plugin-ios-switch @if($user->enable_booking == 'Y') checked @endif />
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- emergency information -->
                                            <hr class="short">
                                            <h3 class="sub_-title">Emergency Contact Information</h3>
                                            <div class="form-group">
                                                <label class="col-sm-3 control-label" for="emergency_name">Name <span class="required">*</span></label>
                                                <div class="col-sm-7">
                                                    <input type="text" class="form-control" name="emergency_name" id="emergency_name" value="{{ !empty($details) ? $details->emergency_name : '' }}" required>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-sm-3 control-label" for="emergency_phone">Number <span class="required">*</span></label>
                                                <div class="col-sm-7">
                                                    <input type="text" class="form-control" name="emergency_phone" id="emergency_phone" value="{{ !empty($details) ? $details->emergency_phone : '' }}" required>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-sm-3 control-label" for="emergency_rel">Relationship <span class="required">*</span></label>
                                                <div class="col-sm-7">
                                                    <input type="text" class="form-control" name="emergency_rel" id="emergency_rel" value="{{ !empty($details) ? $details->emergency_rel : '' }}" required>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </div>

                                <!-- availability -->
                                <div id="w1-availability" class="tab-pane">

                                    <!-- common questions -->
                                    <br>
                                    <div class="row">
                                        <label class="col-sm-3 control-label" for="questions" style="margin-top: -7px;">Common Questions:</label>
                                        <div class="col-sm-9">
                                            <div class="form-group">
                                                <div class="checkbox-container">
                                                    <div class="col-sm-3 checkbox-custom checkbox-warning">
                                                        <input type="checkbox" id="use_whatsapp" name="use_whatsapp" @if(!empty($details) && $details->use_whatsapp == "1") checked @endif >
                                                        <label for="checkbox1">Use WhatsApp?</label>
                                                    </div>

                                                    <div class="col-sm-5 checkbox-custom checkbox-warning">
                                                        <input type="checkbox" id="cleaning_cert" name="cleaning_cert" @if(!empty($details) && $details->cleaning_cert == "1") checked @endif>
                                                        <label for="checkbox2">Have a cleaning certificate?</label>
                                                    </div>

                                                    <div class="col-sm-4 checkbox-custom checkbox-warning">
                                                        <input type="checkbox" id="finish_school" name="finish_school" @if(!empty($details) && $details->finish_school == "1") checked @endif>
                                                        <label for="checkbox3">Did you finish school?</label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- add / delete questions -->
                                    <br>
                                    <input class="hidden" type="text" id="inp_question" name="inp_question">
                                    <div class="row">
                                        <label class="col-sm-3 control-label" for="additional">Additional Questions:</label>
                                        <div class="col-sm-9 questions">

                                            @php($index = 0)
                                            @foreach($questions as $question)
                                                <div class="row">
                                                    <div class="form-group">
                                                        <div class="col-sm-5">
                                                            <input class="form-control" type="text" id="question" name="question" value="{{ $question->question }}">
                                                        </div>
                                                        <div class="radio-custom radio-warning col-sm-1">
                                                            <input class="form-control" type="radio" id="yes" name="answer{{ $index }}" @if($question->answer == '1') checked @endif>
                                                            <label for="yes">Yes</label>
                                                        </div>
                                                        <div class="radio-custom col-sm-1">
                                                            <input class="form-control" type="radio" id="no" name="answer{{ $index }}" @if($question->answer == '0') checked @endif>
                                                            <label for="no">No</label>
                                                        </div>
                                                        <a class="btn btn-primary btn-add hidden" onclick="onAddQuestion(this)"><i class="fa fa-plus"></i></a>
                                                        <a class="btn btn-danger btn-trash" onclick="onRemoveQuestion(this)"><i class="fa fa-trash"></i></a>
                                                    </div>
                                                </div>
                                                @php($index++)
                                            @endforeach

                                                <div class="row">
                                                    <div class="form-group">
                                                        <div class="col-sm-5">
                                                            <input class="form-control" type="text" id="question" name="question">
                                                        </div>
                                                        <div class="radio-custom radio-warning col-sm-1">
                                                            <input class="form-control" type="radio" id="yes" name="answer{{ $index }}" checked>
                                                            <label for="yes">Yes</label>
                                                        </div>
                                                        <div class="radio-custom col-sm-1">
                                                            <input class="form-control" type="radio" id="no" name="answer{{ $index }}">
                                                            <label for="no">No</label>
                                                        </div>
                                                        <a class="btn btn-primary btn-add" onclick="onAddQuestion(this)"><i class="fa fa-plus"></i></a>
                                                        <a class="btn btn-danger btn-trash hidden" onclick="onRemoveQuestion(this)"><i class="fa fa-trash"></i></a>
                                                    </div>
                                                </div>
                                        </div>
                                    </div>

                                    <!-- cleaner's working days -->
                                    <hr class="dotted short">
                                    <div class="form-group day-container">
                                        <label class="col-sm-3 control-label" for="work_days" style="margin-top: -10px;">Available Days :</label>
                                        <div class="col-sm-8">
                                            <input type="text" class="hidden" id="work_days" name = "work_days" value="">
                                            <div class="col-sm-3 checkbox-custom checkbox-success">
                                                <input type="checkbox" id="monday" name="monday" value="Monday" @if(!empty($details) && str_contains($details->work_days, "Monday")) checked  @endif>
                                                <label for="monday">Monday</label>
                                            </div>
                                            <div class="col-sm-3 checkbox-custom checkbox-success">
                                                <input type="checkbox" id="tuesday" name="tuesday" value="Tuesday" @if(!empty($details) && str_contains($details->work_days, "Tuesday")) checked @endif>
                                                <label for="tuesday">Tuesday</label>
                                            </div>
                                            <div class="col-sm-3 checkbox-custom checkbox-success">
                                                <input type="checkbox" id="wednesday" name="wednesday" value="Wednesday" @if(!empty($details) && str_contains($details->work_days, "Wednesday")) checked @endif>
                                                <label for="wednesday">Wednesday</label>
                                            </div>
                                            <div class="col-sm-3 checkbox-custom checkbox-success">
                                                <input type="checkbox" id="thursday" name="thursday" value="Thursday" @if(!empty($details) && str_contains($details->work_days, "Thursday")) checked @endif>
                                                <label for="tursday">Thursday</label>
                                            </div>
                                            <div class="col-sm-3 checkbox-custom checkbox-success">
                                                <input type="checkbox" id="friday" name="friday" value="Friday" @if(!empty($details) && str_contains($details->work_days, "Friday")) checked @endif>
                                                <label for="friday">Friday</label>
                                            </div>
                                            <div class="col-sm-3 checkbox-custom checkbox-success">
                                                <input type="checkbox" id="saturday" name="saturday" value="Saturday" @if(!empty($details) && str_contains($details->work_days, "Saturday")) checked @endif>
                                                <label for="saturday">Saturday</label>
                                            </div>
                                            <div class="col-sm-3 checkbox-custom checkbox-success">
                                                <input type="checkbox" id="sunday" name="sunday" value="Sunday" @if(!empty($details) && str_contains($details->work_days, "Sunday")) checked @endif>
                                                <label for="sunday">Sunday</label>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-sm-3 control-label" for="miles" style="margin-top: -10px;">Willing to work how far<br>from home? </label>
                                        <div class="col-sm-9">
                                            <div class="row">
                                                <div class="col-sm-2">
                                                    <select class="form-control" id="miles" name="miles">
                                                        <option value="1" @if(!empty($details) && $details->miles == "1") selected @endif>1</option>
                                                        <option value="2" @if(!empty($details) && $details->miles == "2") selected @endif>2</option>
                                                        <option value="3" @if(!empty($details) && $details->miles == "3") selected @endif>3</option>
                                                        <option value="4" @if(!empty($details) && $details->miles == "4") selected @endif>4</option>
                                                        <option value="5" @if(!empty($details) && $details->miles == "5") selected @endif>5</option>
                                                        <option value="6" @if(!empty($details) && $details->miles == "6") selected @endif>6</option>
                                                        <option value="7" @if(!empty($details) && $details->miles == "7") selected @endif>7</option>
                                                        <option value="8" @if(!empty($details) && $details->miles == "8") selected @endif>8</option>
                                                        <option value="9" @if(!empty($details) && $details->miles == "9") selected @endif>9</option>
                                                        <option value="10" @if(!empty($details) && $details->miles == "10") selected @endif>10</option>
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
                                            <input type="text" class="form-control" id="other_cert" name="other_cert" value="{{ !empty($details) ? $details->other_cert : '' }}">
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-sm-3 control-label" for="other_lang">Apart from English I speak</label>
                                        <div class="col-sm-6">
                                            <input type="text" class="form-control" id="other_lang" name="other_lang" value="{{ !empty($details) ? $details->other_lang : ''}}">
                                        </div>
                                    </div>

                                    <!-- experience -->
                                    <hr class="dotted tall">
                                    <div class="form-group">
                                        <label class="col-sm-3 control-label" for="working_days" style="margin-top: -10px;">How many years cleaning experience in private homes?</label>
                                        <div class="col-sm-9">
                                            <div class="row">
                                                <div class="col-sm-2">
                                                    <select class="form-control" id="work_years" name="work_years">
                                                        <option value="1"  @if(!empty($details) && $details->work_years == "1") selected @endif>1</option>
                                                        <option value="2"  @if(!empty($details) && $details->work_years == "2") selected @endif>2</option>
                                                        <option value="3"  @if(!empty($details) && $details->work_years == "3") selected @endif>3</option>
                                                        <option value="4"  @if(!empty($details) && $details->work_years == "4") selected @endif>4</option>
                                                        <option value="5"  @if(!empty($details) && $details->work_years == "5") selected @endif>5</option>
                                                        <option value="6"  @if(!empty($details) && $details->work_years == "6") selected @endif>6</option>
                                                        <option value="7"  @if(!empty($details) && $details->work_years == "7") selected @endif>7</option>
                                                        <option value="8"  @if(!empty($details) && $details->work_years == "8") selected @endif>8</option>
                                                        <option value="9"  @if(!empty($details) && $details->work_years == "9") selected @endif>9</option>
                                                        <option value="10" @if(!empty($details) && $details->work_years == "10") selected @endif>10</option>
                                                    </select>
                                                </div>
                                                <label class="col-sm-3 control-label" style="text-align: left !important;">Years</label>
                                            </div>
                                            <br>
                                            <div class="checkbox-custom checkbox-success">
                                                <input type="checkbox" id="can_cleanOffice" name="can_cleanOffice" @if(!empty($details) && $details->can_cleanOffice == "1") checked @endif>
                                                <label for="experience_office">Do you have experience cleaning offices</label>
                                            </div>

                                            <div class="checkbox-custom checkbox-success">
                                                <input type="checkbox" id="can_cleanHouse" name="can_cleanHouse" @if(!empty($details) && $details->can_cleanHouse == "1") checked @endif>
                                                <label for="experience_house">Do you have experience cleaning hotels or guesthouses?</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- bank detail -->
                                <div id="w1-bank" class="tab-pane">
                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="bankname">Bank Name <span class="required">*</span></label>
                                        <div class="col-md-5">
                                            <input type="text" class="form-control" id="bankname" name="bankname" value="{{ !empty($details) ? $details->bankname : '' }}" required>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="holdername">Account Holder Name <span class="required">*</span></label>
                                        <div class="col-md-5">
                                            <input type="text" class="form-control" id="holdername" name="holdername" value="{{ !empty($details) ? $details->holdername : '' }}" required>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="accountnum">Account Number <span class="required">*</span></label>
                                        <div class="col-md-5">
                                            <input type="text" class="form-control" id="accountnum" name="accountnum" value="{{ !empty($details) ? $details->accountnum : '' }}" required>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="sortcode">Sort Code <span class="required">*</span></label>
                                        <div class="col-md-5">
                                            <input type="text" class="form-control" id="sortcode" name="sortcode" value="{{ !empty($details) ? $details->sortcode : '' }}" required>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="branchname">Branch Name <span class="required">*</span></label>
                                        <div class="col-md-5">
                                            <input type="text" class="form-control" id="branchname" name="branchname" value="{{ !empty($details) ? $details->branchname : '' }}" required>
                                        </div>
                                    </div>
                                </div>

                                <!-- Document -->
                                <div id="w1-document" class="tab-pane">
                                    <div class="panel">
                                        <div class="panel-body">

                                            <div class="form-group">
                                                <label class="col-sm-3 control-label" for="firstname">Identity Document Front</label>
                                                <div class="col-sm-6">
                                                    <input type="file" class="form-control" name="document_front" id="document_front" accept="image/gif, image/jpeg, image/png">
                                                    <i class="fa fa-exclamation-circle" style="margin-top: 10px;"> Files need to be JPEGs or PNGs smaller than 5MB. Files should be in colour.</i>
                                                </div>
                                                <div class="col-sm-1">
                                                    <a href="javascript:void(0);" class="btn btn-info" data-url="{{$images['document_front']}}" onclick="previewImage(this)">View</a>
                                                </div>
                                                <div class="col-sm-1">
                                                    <a href="{{$images['document_front']}}" class="btn btn-info" download>Download</a>
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <label class="col-sm-3 control-label" for="firstname">Identity Document Back</label>
                                                <div class="col-sm-6">
                                                    <input type="file" class="form-control" name="document_back" id="document_back" accept="image/gif, image/jpeg, image/png">
                                                    <i class="fa fa-exclamation-circle" style="margin-top: 10px;">Files need to be JPEGs or PNGs smaller than 5MB. Files should be in colour.</i>
                                                </div>
                                                <div class="col-sm-1">
                                                    <a href="javascript:void(0);" class="btn btn-info" data-url="{{$images['document_back']}}" onclick="previewImage(this)">View</a>
                                                </div>
                                                <div class="col-sm-1">
                                                    <a href="{{$images['document_back']}}" class="btn btn-info" download>Download</a>
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <label class="col-sm-3 control-label" for="firstname">Proof of Residence</label>
                                                <div class="col-sm-6">
                                                    <input type="file" class="form-control" name="additional_document_front" id="additional_document_front" accept="image/gif, image/jpeg, image/png">
                                                    <i class="fa fa-exclamation-circle" style="margin-top: 10px;">Files need to be JPEGs or PNGs smaller than 5MB. Files should be in colour.</i>
                                                </div>
                                                <div class="col-sm-1">
                                                    <a href="javascript:void(0);" class="btn btn-info" data-url="{{$images['additional_document_front']}}" onclick="previewImage(this)">View</a>
                                                </div>
                                                <div class="col-sm-1">
                                                    <a href="{{$images['additional_document_front']}}" class="btn btn-info" download>Download</a>
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <label class="col-sm-3 control-label" for="firstname">Current DBS Certificate (Optional)</label>
                                                <div class="col-sm-6">
                                                    <input type="file" class="form-control" name="additional_document_back" id="additional_document_back" accept="image/gif, image/jpeg, image/png">
                                                    <i class="fa fa-exclamation-circle" style="margin-top: 10px;">Files need to be JPEGs or PNGs smaller than 5MB. Files should be in colour. Please note a valid DBS certificate will need to be supplied prior to application approval.</i>
                                                </div>
                                                @if(!empty($images['additional_document_back']))
                                                    <div class="col-sm-1">
                                                        <a href="javascript:void(0);" class="btn btn-info" data-url="{{$images['additional_document_back']}}" onclick="previewImage(this)">View</a>
                                                    </div>
                                                    <div class="col-sm-1">
                                                        <a href="{{$images['additional_document_back']}}" class="btn btn-info" download>Download</a>
                                                    </div>
                                                @endif
                                            </div>
                                            
                                        </div>
                                    </div>
                                </div>

                                <!-- commmission -->
                                <div id="w1-commission" class="tab-pane">
                                    <!-- current -->
                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="bankname">Current Commission(%) <span class="required">*</span></label>
                                        <div class="col-sm-2">
                                            <div data-plugin-spinner data-plugin-options='{ "value":"", "min": 1, "max": 99 }'>
                                                <input type="text" class="spinner-input form-control" id="cur_comm" name="cur_comm" placeholder="1 ~ 100" value="{{ !empty($details) ? $details->cur_comm : '' }}" required>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- future -->
                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="fur_comm">Future Commission(%) <span class="required">*</span></label>
                                        <div class="col-sm-2">
                                            <div data-plugin-spinner data-plugin-options='{ "value":"", "min": 1, "max": 99 }'>
                                                <input type="text" class="spinner-input form-control" id="fur_comm" name="fur_comm" placeholder="1 ~ 100" value="{{ !empty($details) ? $details->fur_comm : '' }}" required>
                                            </div>
                                        </div>

                                        <!-- effective date -->
                                        <label class="col-sm-3 control-label" for="fur_date"><i class="fa fa-calendar"></i> Effective Date <span class="required">*</span></label>
                                        <div class="col-sm-2">
                                            <input type="text" id="fur_date" name="fur_date" data-plugin-datepicker class="form-control" value="{{ !empty($details) ? $details->fur_date : '' }}" required>
                                        </div>
                                    </div>
                                </div>
                                <!-- Area -->
                                <div id="w1-area" class="tab-pane">
                                    <!-- current -->
                                    <div class="form-group">
                                        <div class="col-sm-4">
                                        @if(!empty($datas['area']))
                                        <table class="table table-bordered table-striped mb-none col-sm-12" id="service_datatable">
                                            <thead>
                                            <tr>
                                                <th class="text-center" width="5%">No</th>
                                                <th class="text-center" width="80%">Area name</th>
                                                <th class="text-center" width="10%">Actions</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $areas = [];
                                                if(!empty($details)){
                                                     $areas = explode(",",$details->area_id); 
                                                }
                                                ?>
                                                @foreach($datas['area'] as $item)
                                                    <tr>
                                                        <td class="text-center">{{ $loop->iteration }}</td>
                                                        <td>{!! $item->area_name !!}</td>
                                                        <td class="text-center">
                                                            <input type="checkbox" class="form-control oarea" data-area-id="{{!empty($details)? $details->area_id : ''}}" data-area = "{{ $item->aid }}" data-vertice = "{{ $item->vertices }}" data-name = "{{ $item->area_name }}" name="working-area" @if(in_array((string)$item->aid,$areas)) checked @endif/>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                        @endif
                                    </div>
                                    <div class="col-sm-8">
                                        <div id="map" style="height: 500px; border: solid gray 1px"></div>
                                        <div id="map_drawing_is_required"></div>
                                    </div>
                                    </div>
                                    <input type="hidden" id="lat" name="lat" value="{{ !empty($details) ? $details->lat : '' }}"/>
                                    <input type="hidden" id="lng" name="lng" value="{{ !empty($details) ? $details->lng : '' }}"/>
                                    <input type="hidden" id="addr" name="addr" value="{{ !empty($details) ? $details->addr : '' }}"/>

                                </div>
                            </div>
                        </div>

                        <div class="panel-footer">
                            <ul class="pager">
                                <li class="finish pull-right">
                                    <a>Save Employee</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </form>
            </section>
        </div>
        <!-- end content-->

    </section>

    <!-- crop image dialog -->
    <div id="ct-image-upload-popuppcaol{{$user->id}}" class="ct-image-upload-popup modal fade" tabindex="-1" role="dialog">
        <div class="vertical-alignment-helper">
            <div class="modal-dialog modal-md vertical-align-center">
                <div class="modal-content">
                    <div class="modal-header">
                        <div class="col-md-12 col-xs-12">
                            <a data-us="pcaol{{$user->id}}" class="btn btn-success ct_upload_img" data-imageinputid="ct-upload-imagepcaol{{$user->id}}" data-id="{{$user->id}}" >Crop & Save</a>
                            <button type="button" class="btn btn-default hidemodal" data-dismiss="modal" aria-hidden="true">Cancel</button>
                        </div>
                    </div>
                    <div class="modal-body">
                        <img id="ct-preview-imgpcaol{{$user->id}}" />
                    </div>
                    <div class="modal-footer">
                        <div class="col-md-12 np">
                            <div class="col-md-4 col-xs-12">
                                <label class="pull-left">File size</label> <input type="text" class="form-control" id="pcaolfilesize{{$user->id}}" name="filesize" />
                            </div>
                            <div class="col-md-4 col-xs-12">
                                <label class="pull-left">H</label> <input type="text" class="form-control" id="pcaol{{$user->id}}h" name="h" />
                            </div>
                            <div class="col-md-4 col-xs-12">
                                <label class="pull-left">W</label> <input type="text" class="form-control" id="pcaol{{$user->id}}w" name="w" />
                            </div>
                            <!-- hidden crop params -->
                            <input type="hidden" id="upload" name="upload" value="user"/>
                            <input type="hidden" id="pcaol{{$user->id}}x1" name="x1" />
                            <input type="hidden" id="pcaol{{$user->id}}y1" name="y1" />
                            <input type="hidden" id="pcaol{{$user->id}}x2" name="x2" />
                            <input type="hidden" id="pcaol{{$user->id}}y2" name="y2" />
                            <input type="hidden" id="pcaol{{$user->id}}id" name="id" value="{{$user->id}}" />
                            <input id="pcaolctimage{{$user->id}}" type="hidden" name="ctimage" />
                            <input type="hidden" id="pcaol{{$user->id}}ctimagename" class="pcaolimg" name="ctimagename" value="{{$user->image}}" />
                            <input type="hidden" id="pcaol{{$user->id}}newname" value="user_" />
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Display images popup -->
    <div class="modal" id="display_images_modal" tabindex="-1" role="dialog">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
            <img src="" id="display_images" height="400" width="570">
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
          </div>
        </div>
      </div>
    </div>
    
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
    <link rel="stylesheet" href="{{ asset('public/customer/css/intlTelInput.min.css') }}">
    <style type="text/css">
        .iti--separate-dial-code{width:100%;}
    </style>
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
    <script src="{{ asset('public/admin/js/cropImage.js') }}"></script>
    <script src="{{ asset('public/admin/vendor/fuelux/js/spinner.js') }}"></script>
    <script src="{{ asset('public/admin/vendor/bootstrap-datepicker/js/bootstrap-datepicker.js') }}"></script>
    <script src="{{ asset('public/admin/vendor/bootstrap-confirmation/bootstrap-confirmation.js') }}"></script>
@endsection

@section('page_js_page')
    <script src="{{ asset('public/admin/js/views/staffs.js') }}"></script>
    <script src="{{ asset('public/customer/js/intlTelInput-jquery.min.js') }}"></script>
    <script src="{{ asset('public/customer/js/intlTelInput.min.js') }}"></script>
    <script type="text/javascript">

        jQuery(document).ready(function($) {
            $("#phone").intlTelInput({
              onlyCountries : ['GB'],
              separateDialCode:true,
              preferredCountries: [],
            });
            $('#country-listbox').css('display', 'none');
            $("#dob").datepicker({
                changeYear: true,
                changeMonth:true,
            });
        });

        // ==========================================================================================
        // work_days
        // ==========================================================================================

        $('.day-container input').change(function(){
            checkedWorkDays();
        });

        function previewImage(element) {
            var imgSrc = $(element).attr('data-url');
            $('#display_images').attr('src', " ");
            $('#display_images').attr('src', imgSrc);
            $('#display_images_modal').modal('show');
        }

        function checkedWorkDays()
        {
            var work_days = '';
            var checked_days = $('.day-container').find('input:checked');
            if(checked_days.length > 0){
                for(var dayIndex=0; dayIndex < checked_days.length; dayIndex++)
                    work_days += checked_days[dayIndex].value + ',';
            }

            if(work_days != '')
                work_days = work_days.slice(0, work_days.length-1);

            $('#work_days').val(work_days);
        }

        checkedWorkDays();

        // ==========================================================================================
        // show error message
        // ==========================================================================================

        function showAlert(title, message, type) {

            var notice = new PNotify({
                title: title,
                text: message,
                type: type,
                addclass: 'click-2-close',
                hide: true,
                buttons: {
                    closer: true,
                    sticker: false
                }
            });

            notice.get().click(function() {
                notice.remove();
            });
        }

        // ==========================================================================================
        // Add, remove Question
        // ==========================================================================================

        var btn_trash;
        var questions = parseInt("{{ sizeOf($questions) + 1 }}");

        function onAddQuestion(obj)
        {
            // check if question is empty
            var form_group = $(obj).closest('.form-group');
            var question = $(form_group).find('#question');
            if($(question).val() == ''){
                showAlert('Input Error', 'Please enter the question.', 'danger');
                return;
            }

            // show trash button
            $('.btn-add').addClass('hidden');
            $('.btn-trash').removeClass('hidden');

            // add new
            addQuestion();
        }

        // add a new question
        function addQuestion()
        {
            var strAnswer = 'answer' + questions;
            var strHtml = '<div class="row">';
            strHtml += '<div class="form-group">';
            strHtml += '<div class="col-sm-5">';
            strHtml += '    <input class="form-control" type="text" id="question" name="question">';
            strHtml += '</div>';
            strHtml += '<div class="radio-custom radio-warning col-sm-1">';
            strHtml += '    <input class="form-control" type="radio" id="yes" name="' + strAnswer + '" checked>';
            strHtml += '    <label for="yes">Yes</label>';
            strHtml += '</div>';
            strHtml += '<div class="radio-custom col-sm-1">';
            strHtml += '    <input class="form-control" type="radio" id="no" name="' + strAnswer + '">';
            strHtml += '    <label for="no">No</label>';
            strHtml += '</div>';
            strHtml += '<a class="btn btn-primary btn-add" onclick="onAddQuestion(this)"><i class="fa fa-plus"></i></a>';
            strHtml += '<a class="btn btn-danger btn-trash hidden" onclick="onRemoveQuestion(this)"><i class="fa fa-trash"></i></a>';
            strHtml += '</div>';
            strHtml += '</div>';

            $('.questions').append(strHtml);
            questions++;
        }

        // delete question
        function onRemoveQuestion(obj)
        {
            btn_trash = obj;
            $(btn_trash).confirmation({
                onConfirm: function () {
                    var form_group = $(btn_trash).closest('.form-group');
                    var question = $(form_group).find('#question');

                    var rows = $('.questions').find('.row');
                    if (rows.length == 1) {
                        $(question).val('');
                    } else {
                        $(form_group).parent().remove();
                    }
                }
            });
        }

    </script>
    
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
        var aid=0;
        var polygon = [];


        var autocomplete = new google.maps.places.Autocomplete(document.getElementById('address'));
        autocomplete.setComponentRestrictions({'country': ['uk']});
        google.maps.event.addListener(autocomplete, 'place_changed', function () {
            var place = autocomplete.getPlace();
            var address = place.formatted_address;
            lat = place.geometry.location.lat();
            lng = place.geometry.location.lng();



            // var isNotAvailability = false;
            // for (var i = 0 ; i < polygon.length ; i++) {
            //     if (google.maps.geometry.poly.containsLocation(new google.maps.LatLng(lat, lng), polygon[i])){
            //         if (!isNotAvailability){
            //             isNotAvailability = true;
            //         }
            //     }
            // }
            // if (!isNotAvailability) {
            //     $("#lat").val("");
            //     $("#lng").val("");
            //     $("#addr").val("");
            //     $('#isNotAvailability').modal();
            //     $("#address").val("");
            // } else {
            //     $("#lat").val(lat);
            //     $("#lng").val(lng);
            //     $("#addr").val(address);
            // }
        });
        $(".oarea").click(function(){
            initialize();
            $("#area_id").val("");
            $('.oarea:checkbox:checked').each(function () {
                var vertices = $(this).attr("data-vertice");
                var area_name = $(this).attr("data-name");
                aid = $(this).attr("data-area");

                $("#area_id").val($("#area_id").val()+($("#area_id").val()==""?"":",")+aid);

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
                        editable: true
                    });
                    areaOfOperation.setMap(map);
                }
            });
        });

        <?php foreach($datas['area'] as $row) { ?>
            var area = "<?= $row['vertices']; ?>".split(",");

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
                editable: true
            });
            polygon.push(areaOfOperation);

        <?php } ?>

        
        
        $(".oarea").click(function(){
            initialize();
            $("#area_id").val("");
            $('.oarea:checkbox:checked').each(function () {
                var vertices = $(this).attr("data-vertice");
                var area_name = $(this).attr("data-name");
                aid = $(this).attr("data-area");

                $("#area_id").val($("#area_id").val()+($("#area_id").val()==""?"":",")+aid);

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
                        fillOpacity: 0.35
                    });
                    areaOfOperation.setMap(map);
                }
            });
        });
        function initialize() {
            events = [];
            $("#new-name").val("");
            var myLatlng = new google.maps.LatLng(51.465802, -0.291377);
            var myOptions = {
            zoom: 6,
            center: myLatlng,
            mapTypeId: google.maps.MapTypeId.ROADMAP
            }
            map = new google.maps.Map(document.getElementById("map"), myOptions);

            $("#area_id").val("");
            $('.oarea:checkbox:checked').each(function () {
                var vertices = $(this).attr("data-vertice");
                aid = $(this).attr("data-area");

                $("#area_id").val($("#area_id").val()+($("#area_id").val()==""?"":",")+aid);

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
                        fillOpacity: 0.35
                    });
                    areaOfOperation.setMap(map);
                }
            });
        }
        google.maps.event.addDomListener(window, 'load', initialize);
    </script>
@endsection