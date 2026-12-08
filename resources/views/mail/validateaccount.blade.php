@extends('layouts.mail')

@section('title')
	{{ $title }}
@stop

@section('content')
	<p>{{ trans('email.validation') }}</p>
@stop

@section('buttontext')
	Click here to validate your account
@stop