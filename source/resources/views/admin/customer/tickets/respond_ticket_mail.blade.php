<p>Good Day </p>

<p>Our team has responded to your ticket.</p>

<table border="0">
	<tr>
		<td><b>Ticket ID:</b></td>
		<td>#{{$ticketId}}</td>
	</tr>
	<tr>
		<td><b>Subject:</b></td>
		<td>{{$subject}}</td>
	</tr>
	<tr>
		<td><b>Ticket Type:</b></td>
		<td>{{$ticket_type}}</td>
	</tr>
	<tr>
		<td><b>Submitted Date:</b></td>
		<td>{{$creation_date}}</td>
	</tr>
</table>

<p>Please login to view the response: <a href="{{route('customer.tickets.detail',['id' => $chat_id])}}">Here</a></p>

<p>Kind Regards</p>
<p>Kellbell Services</p>
<p> <img src="{{ asset('public/admin/img/logo.png') }}" height="35" alt="Porto Admin" /></p>
