@extends('customer.layouts.app')
@section('title', 'Ticket Detail')
@section('content')

@php ( $chatId = $datas['chatId'] )
@php ( $isClosed = $datas['isClosed'] )


<div role="main" class="main" xmlns="http://www.w3.org/1999/html">
	<section class="page-header">
		<div class="container">
			<div class="row">
				<div class="col-md-12">
					<h1>Tickets</h1>
				</div>
			</div>
		</div>
	</section>

	<div class="container">
		@if($errors->any())
			<div class="alert alert-danger">
				@foreach($errors->all() as $error)
					<p>{{ $error }}</p>
				@endforeach
			</div>
		@endif

		<div class="row" id="customer_tickets_parent">
			<div class="col-md-12">
				<div class="row">
					<div class="panel-group panel-group-lg account-section" id="locations">
						<div class="panel panel-default">
							<div class="panel-heading">
								<h4 class="panel-title">
									<a>Ticket Details</a>
								</h4>
							</div>
							<div class="accordion-body">
								<div class="panel-body">
									<div class="messaging" >
										{{-- <div class="inbox_msg">
											<div class="inbox_people">
												<div class="headind_srch">
													<div class="recent_heading">
														<h4>Recent</h4>
											  		</div>
													<div class="srch_bar">
														<div class="stylish-input-group">
															<input type="text" class="search-bar"  placeholder="Search" >
															<span class="input-group-addon">
																<button type="button"> <i class="fa fa-search" aria-hidden="true"></i> </button>
													  		</span> 
														</div>
											  		</div>
												</div>
												<div class="inbox_chat">
													<div class="chat_list active_chat">
														<div class="chat_people">
															<div class="chat_img"> <img src="https://ptetutorials.com/images/user-profile.png" alt="sunil"> </div>
															<div class="chat_ib">
																<h5>Sunil Rajput <span class="chat_date">Dec 25</span></h5>
																<p>Test, which is a new approach to have all solutions astrology under one roof.</p>
												  			</div>
														</div>
											  		</div>
													<div class="chat_list">
														<div class="chat_people">
															<div class="chat_img"> <img src="https://ptetutorials.com/images/user-profile.png" alt="sunil"> </div>
															<div class="chat_ib">
																<h5>Sunil Rajput <span class="chat_date">Dec 25</span></h5>
																<p>Test, which is a new approach to have all solutions astrology under one roof.</p>
											  				</div>
														</div>
										  			</div>
												</div>
											</div>
										</div> --}}
										<div class="divLoader hide" id="divLoader">
			                                <div class="loading"><img src="{{asset('public/customer/img/ajax-loading.gif')}}" alt="">
			                                <span> &nbsp;&nbsp;Loading </span></div>
			                            </div>
										<div class="mesgs" id="mesgs">
											<div class="msg_history" id="msg_history">
												
											</div>
											<div class="type_msg">
												@if($isClosed == 0)
													<div class="input_msg_write">
														{{-- <input type="text" class="write_msg" placeholder="Type a message" /> --}}
														<textarea name="" class="form-control type_msg" id="msg_data" placeholder="Type your message..."></textarea>
														<button class="msg_send_btn" type="button"><i class="fa fa-paper-plane-o" aria-hidden="true"></i></button>
												  	</div>
												 @endif
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				 </div>
			</div>
		</div>
		<input type="hidden" id="chatId" value="{{$chatId}}">
		<input type="hidden" id="chat_url" value="{{route('customer.tickets.chatdata')}}">
		<input type="hidden" id="add_chat_url" value="{{route('customer.tickets.add.chat')}}">
	</div>
</div>

@endsection

<!-- Custom CSS -->
@section('page_css')
	<link rel="stylesheet" href="{{ asset('public/customer/css/chat.css') }}">
@endsection

<!-- Custom JS -->
@section('page_js')

<script type="text/javascript">
	jQuery(document).ready(function($) {
		var chat_id = $('#chatId').val();
		getChatData(chat_id);

		$('.msg_send_btn').click(function(event) {
			$('#divLoader').removeClass('hide');
			var chat_id      = $('#chatId').val();
			var add_chat_url = $('#add_chat_url').val();
			var msg          = $('#msg_data').val();
			$.ajax({
	            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
	            url: add_chat_url,
	            type: 'post',
	            dataType: 'json',
	            data: {
	            	chat_id :chat_id, 
	            	msg :msg,
	            },
	            success: function(data) {
	                if(data.success == 1){
	                	$('#msg_data').val("");
	                    getChatData(chat_id);
	                }
	            },
	        });
		});
	});

	function getChatData(chatId) {
		$('#divLoader').removeClass('hide');
		var chat_url = $('#chat_url').val();
		$.ajax({
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
            url: chat_url,
            type: 'post',
            dataType: 'json',
            data: {'chat_id' : chatId},
            success: function(data) {
                if(data.success == 1){
                    $('#msg_history').html(data.html);
                    $('#msg_history').scrollTop($('#msg_history')[0].scrollHeight);
                    $('#divLoader').addClass('hide');
                }
            },
        });	
	}
</script>

@endsection