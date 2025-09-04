@php($cntIndex = 1)
<div id="old_cleaner_listing">
    @if(count($oldCleaners) > 0)
        @foreach($oldCleaners as $cleaner)
            <div class="panel-group panel-group-lg @if($cntIndex > 3) panel-less hidden @endif" id="oldCleaner_{{ $cleaner['id'] }}" style="@if($cleaner['disable'] == 1 || $cleaner['enable_booking'] != "Y") opacity: 0.5 @endif">
                <div class="panel panel-default">
                    <div class="panel-heading">
                        <div class="panel-title">
                            <div class="col-md-9 star-avatar">
                                <div class="col-md-3">
                                    @if($cleaner['image'])
                                        <img class="img-circle cleaner-img" src="{{ asset('public/admin/img/user/' . $cleaner['image']) }}">
                                    @else
                                        <img class="img-circle cleaner-img" src="{{ asset('public/admin/img/user/default-user.png') }}">
                                    @endif
                                </div>
                                <div class="col-md-5">
                                    @if($setting->showReview == 0)
                                        <span class="cleaner-name" style="line-height: 66px !important;"><strong>{{ $cleaner['firstname'] }} {{ $cleaner['surname'] }}</strong></span>
                                    @else
                                        <span class="cleaner-name"><strong>{{ $cleaner['firstname'] }} {{ $cleaner['surname'] }}</strong></span>
                                        <span class="text-color-primary cleaner-ranking">
                                            @if($cleaner['review'] > 1) <i class="fa fa-star"></i> @else @if($cleaner['review'] >= 0.5) <i class="fa fa-star-half-full"></i> @else <i class="fa fa-star-o"></i> @endif @endif
                                            @if($cleaner['review'] > 2) <i class="fa fa-star"></i> @else @if($cleaner['review'] >= 1.5) <i class="fa fa-star-half-full"></i> @else <i class="fa fa-star-o"></i> @endif @endif
                                            @if($cleaner['review'] > 3) <i class="fa fa-star"></i> @else @if($cleaner['review'] >= 2.5) <i class="fa fa-star-half-full"></i> @else <i class="fa fa-star-o"></i> @endif @endif
                                            @if($cleaner['review'] > 4) <i class="fa fa-star"></i> @else @if($cleaner['review'] >= 3.5) <i class="fa fa-star-half-full"></i> @else <i class="fa fa-star-o"></i> @endif @endif
                                            @if($cleaner['review'] >= 5) <i class="fa fa-star"></i> @else @if($cleaner['review'] >= 4.5) <i class="fa fa-star-half-full"></i> @else <i class="fa fa-star-o"></i> @endif @endif
                                        </span>
                                        <span class="ranking-divide"><strong>{{ $cleaner['review'] }} / 5</strong></span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    <div id="prev_cleaner_{{ $cleaner['id'] }}" class="accordion-body collapse in">
                        <div class="panel-body">
                            <p class="cleaner-detail">{{ $cleaner['description'] }}</p>

                            <div class="cleaner-profile">
                                <h5 class="text-dark">Details</h5>
                                <div class="row">
                                    <div class="col-md-4">
                                        <span class="cleaner-back-check mb-xs"><i class="fa mr-xs @if($cleaner['detail']->use_whatsapp == 1) fa-check @else fa-times @endif"></i>Use WhatsApp?</span>
                                    </div>
                                    <div class="col-md-4">
                                        <span class="cleaner-back-check mb-xs"><i class="fa mr-xs @if($cleaner['detail']->cleaning_cert == 1) fa-check @else fa-times @endif"></i>Have a certificate?</span>
                                    </div>
                                    <div class="col-md-4">
                                        <span class="cleaner-back-check mb-xs"><i class="fa mr-xs @if($cleaner['detail']->finish_school == 1) fa-check @else fa-times @endif"></i>Finish school?</span>
                                    </div>
                                </div>

                                <!-- questions -->
                                @if(sizeOf($cleaner['questions']) > 0)
                                    <div class="row">
                                        @foreach($cleaner['questions'] as $question)
                                            <div class="col-md-6">
                                                <span class="cleaner-back-check mb-xs"><i class="fa mr-xs @if($question->answer == '1') fa-check @else fa-times @endif"></i>{{ $question->question }} </span>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                            </div>

                            <br><br>
                            <div class="btn-section">
                                @if($cleaner['disable'] == 1 || $cleaner['enable_booking'] != "Y")
                                    <button class="btn btn-borders btn-primary pick-cleaner disabled" type="button" data-dismiss="modal" aria-hidden="true" data-id="{{$cleaner['id']}}">Unavailable</button>
                                @else
                                    <button class="btn btn-borders btn-primary pick-cleaner" type="button" data-dismiss="modal" aria-hidden="true" onclick="pickCleaner(this)" data-id="{{$cleaner['id']}}">Pick Cleaner</button>
                                @endif

                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @php($cntIndex++)
        @endforeach
        
        <!-- more button -->
        @if($cntIndex > 4)
            <div class="modal-footer">
                <a class="btn btn-primary btn-more" onclick="showAllCleaners(this)">View More</a>
            </div>
        @endif
    @elseif($displayMessage == 1 && $newCleanerAvailable == 0)
        Unfortunately there are no cleaners available for your requested date and time. Please select a new date and try again.

        <div style="margin-top: 10px;">
            <button class="btn btn-primary" onclick="ChangeDate()">Change Date</button>
        </div>
    @else
        <strong>No cleaner available on selected date</strong>
    @endif
</div>