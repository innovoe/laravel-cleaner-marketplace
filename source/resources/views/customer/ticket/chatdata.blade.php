@php( $chatData = $datas['chatData'] )

@foreach($chatData as $chat)
    @if($chat->sent_from == 'customer')
        <div class="outgoing_msg">
            <div class="sent_msg">
                <p>{{$chat->query}}</p>
                <span class="time_date"> {{ $chat->created_at->format('g:i A') }}   |    {{ $chat->created_at->format('F d') }} </span> 
            </div>
        </div>
    @endif

    @if($chat->sent_from == 'admin')
        <div class="incoming_msg"> 
            <div class="incoming_msg_img"> <img src="{{asset('public/customer/img/chat-admin-profile.png')}}" alt="admin"> </div>
            <div class="received_msg">
                <div class="received_withd_msg">
                    <p>{{$chat->query}}</p>
                    <span class="time_date"> {{ $chat->created_at->format('g:i A') }}   |    {{ $chat->created_at->format('F d') }} </span> 
                </div>
            </div>
        </div>
    @endif

@endforeach
