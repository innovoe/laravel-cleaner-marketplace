<p>Good Day </p>
@if($task == 'check_in')
<p>For booking <b>#{{$order_id}}</b> cleaner has been check in <b>{{$lateTime}}</b> late.</p>
@else
<p>For booking <b>#{{$order_id}}</b> cleaner has been check out <b>{{$lateTime}}</b> early.</p>
@endif
<p>Kind Regards</p>
<p>Kellbell Services</p>
<p> <img src="{{ asset('public/admin/img/logo.png') }}" height="35" alt="Porto Admin" /></p>
