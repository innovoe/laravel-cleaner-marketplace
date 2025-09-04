@extends('admin.layouts.app')
@section('title', 'Ticket Detail')

@php ( $chatId = $datas['chatId'] )
@php ( $isClosed = $datas['isClosed'] )
@php ( $sidebarData = $datas['sidebarData'] )


@section('content')
	<section role="main" class="content-body">
		<!-- header -->
	    <header class="page-header">
	        <h2>Ticket Detail</h2>
	        <div class="right-wrapper pull-right">
	            <ol class="breadcrumbs">
	                <li>
	                    <a href="{{ url('admin/dashboard') }}">
	                        <i class="fa fa-home"></i>
	                    </a>
	                </li>
	                <li>
	                    <a href="{{ route('admin.customer.tickets') }}" style="text-decoration: none;">
	                        Customer Tickets
	                    </a>
	                </li>
	                <li><span>Ticket Detail</span></li>
	            </ol>
	            <a class="sidebar-right-toggle" data-open="sidebar-right"><i class="fa fa-chevron-left"></i></a>
	        </div>
	    </header>

	    <section class="panel">
	        <header class="panel-heading">
	            <div class="panel-actions">
	            </div>
	            <h2 class="panel-title">Ticket Detail</h2>
	        </header>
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
								@foreach($sidebarData as $data)
									@if($data['chat_id'] == $chatId)
										@php ( $class = 'active_chat')
									@else
										@php ( $class = '')
									@endif

									<div class="chat_list {{$class}}">
										<div class="chat_people">
											<div class="chat_img"> <img src="https://ptetutorials.com/images/user-profile.png" alt="sunil"> </div>
											<div class="chat_img"> D </div>
											<div class="chat_ib">
												<h5>{{$data['customer_name']}} <span class="chat_date">{{ Carbon\Carbon::parse($data['created_at'])->format('F d') }}</span></h5>
												@if( strlen($data['query']) > 60 )
													<p>{{ substr($data['query'], 0, 60) }}</p>
												@else
													<p>{{$data['query']}}</p>
												@endif
								  			</div>
										</div>
									</div>
								@endforeach
							</div>
						</div>
					</div> --}}
					<div class="mesgs" id="mesgs">
						<div class="divLoader hide" id="divLoader">
		                    <div class="loading"><img src="{{asset('customer/img/ajax-loading.gif')}}" alt="">
		                    <span> &nbsp;&nbsp;Loading </span></div>
		                </div>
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
	        <input type="hidden" id="chatId" value="{{$chatId}}">
			<input type="hidden" id="chat_url" value="{{route('admin.customer.tickets.chatdata')}}">
			<input type="hidden" id="add_chat_url" value="{{route('admin.customer.tickets.add.chat')}}">
	    </section>
	</section>
@endsection

<!-- Custom CSS -->
@section('page_css')
	<link rel="stylesheet" href="{{ asset('public/admin/vendor/jquery-ui/jquery-ui.css') }}" />
    <link rel="stylesheet" href="{{ asset('public/admin/vendor/jquery-ui/jquery-ui.theme.css') }}" />
    <link rel="stylesheet" href="{{ asset('public/admin/vendor/select2/css/select2.css') }}" />
    <link rel="stylesheet" href="{{ asset('public/admin/vendor/select2-bootstrap-theme/select2-bootstrap.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('public/admin/vendor/jquery-datatables-bs3/assets/css/datatables.css') }}" />
	<link rel="stylesheet" href="{{ asset('public/admin/css/chat.css') }}">
@endsection

<!-- Custom JS -->
@section('page_js_vendor')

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