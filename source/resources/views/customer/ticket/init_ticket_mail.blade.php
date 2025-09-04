<p>Good Day </p>

<p>Thank you for contacting us.</p>
<p>Our team will get back to you as soon as possible.</p>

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
		<td><b>Type:</b></td>
		<td>{{$type}}</td>
	</tr>
	<tr>
		<td><b>Submitted Date:</b></td>
		<td>{{$creation_date}}</td>
	</tr>
</table>

<p>You can check the status of or update this ticket.</p>
<p>online at: <a href="{{route('customer.profile.index', ['id' => 8])}}">Here</a></p>

<p>Kind Regards</p>
<p>Kellbell Services</p>
<p> <img src="{{ asset('public/admin/img/logo.png') }}" height="35" alt="Porto Admin" /></p>
