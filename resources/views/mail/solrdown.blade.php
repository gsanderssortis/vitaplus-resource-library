@extends('layouts.mail')

@section('title')
	{{ $title }}
@stop

@section('content')
	<p>SOLR is either DOWN or the index is empty.  Please check the RL, if the search is working but no results are returned, use the link below to reindex the documents.</p>
	<p>Please log in to the resource library and go to http://rl.vitaplus.com/index-all-files and leave the browser open until it is complete.</p>
@stop
