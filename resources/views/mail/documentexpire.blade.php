@extends('layouts.mail')

@section('title')
	{{ $title }}
@stop

@section('content')
	<p>You now have {{$count}} expired file(s) in the Vita Plus Resource Library.  Please click the link below to view these files and take an appropriate action.</p>
@stop

@section('buttontext')
	Click here to log in
@stop