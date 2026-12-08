
@extends('layouts.layout')

@section('title')
	{{ $category->name }} - {{ $subcategory->name }}{{(isset($tertiary))?' - '.$tertiary->name:''}}
@stop

@section('content')
	@if(isset($tertiary))
		<p class="lineheight-1" style="font-size:16px;"><a href="{{route('category',[$category->slug,$subcategory->slug])}}" class="btn btn-danger"><i class="fa fa-chevron-circle-left font-26" style="vertical-align: middle;"></i> <strong>Back to second category</strong></a></p>
	@else
		<p class="lineheight-1" style="font-size:16px;"><a href="{{route('category',[$category->slug])}}" class="btn btn-danger"><i class="fa fa-chevron-circle-left font-26" style="vertical-align: middle;"></i> <strong>Back to category</strong></a></p>
	@endif
	<p>&nbsp;</p>
	<div class="row hidden-xs row-spacing">
		<div class="col col-sm-1"></div>
		<div class="col col-sm-6 th">&nbsp;<br><a href="{{Request::url()}}?sort=title&dir={{($sortdir=='asc')?'desc':'asc'}}">Title @if($sort=='title') <i class="fa fa-sort-{{$sortdir}}"></i> @endif </a></div>
		<div class="col col-sm-2 th"><a href="{{Request::url()}}?sort=date_authored&dir={{($sortdir=='asc')?'desc':'asc'}}">Date<br>Authored @if($sort=='author_date') <i class="fa fa-sort-{{$sortdir}}"></i> @endif </a></div>
		<div class="col col-sm-3 th">&nbsp;<br>&nbsp;</div>
	</div>
	@include('parts.documentlist',['documents'=>$documents])
@stop