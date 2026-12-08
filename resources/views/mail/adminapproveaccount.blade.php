@extends('layouts.mail')

@section('title')
	{{ $title }}
@stop

@section('content')
	<p>A request has been received for a @if(is_null($user->notified_date)) new @endif Vita Plus Resource Library account @if(!is_null($user->notified_date)) renewal @endif </p>
	<p>The @if(is_null($user->notified_date)) new @endif user is:</p>
	<p style="margin-left:25px;">{{ $user->fname }} {{ $user->lname }} ({{ $user->company }}): {{ $user->email }}</p>
	<p>&nbsp;</p>
	<p>You must log in to approve the account before this user can log in.</p>
@stop

@section('buttontext')
	Log In To Approve
@stop