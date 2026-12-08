@extends('layouts.mail')

@section('title')
	{{ $title }}
@stop

@section('content')
	<p>The SOLR index was found to be empty and documents were reindexed at {{$starttime}}.</p>
	<p>{{$filecount}} documents were indexed in {{$interval->h}} hours, {{$interval->i}} minutes, {{$interval->s}} seconds.</p>
@stop
