@extends('layouts.mail')

@section('title')
	{{ $title }}
@stop

@section('content')
	<p>The Vita Plus Resource Library accounts for the following users have been deleted due to inactivity.</p>
	<p>&nbsp;</p>
	<table cellspacing="0" cellpadding="0">
	@foreach($users as $user)
		<tr><td width="30">&nbsp;</td><td>{{ $user->fname }} {{ $user->lname }} ({{ $user->company }}): {{ $user->email }}</td></tr>
	@endforeach
	</table>
@stop
