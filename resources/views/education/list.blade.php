  
@extends('layouts.layout')

@section('title')
	{{ $category->name }} Videos and Webinars - {{ $subcategory->name }}
@stop

@section('content')
	<p class="lineheight-1" style="font-size:16px;"><a href="{{route('education.category',[$category->slug])}}" class="btn btn-danger"><i class="fa fa-chevron-circle-left font-26" style="vertical-align: middle;"></i> <strong>Back to second category</strong></a></p>
	<p>&nbsp;</p>
	<div class="row hidden-xs row-spacing">
		@if(\Auth::user()->isAdmin())
			<div class="col col-sm-8 th">&nbsp;<br><a href="{{Request::url()}}?sort=title&dir={{($sortdir=='asc')?'desc':'asc'}}">Title @if($sort=='title') <i class="fa fa-sort-{{$sortdir}}"></i> @endif </a></div>
			<div class="col col-sm-2 th"><a href="{{Request::url()}}?sort=date_authored&dir={{($sortdir=='asc')?'desc':'asc'}}">Date<br>Authored @if($sort=='author_date') <i class="fa fa-sort-{{$sortdir}}"></i> @endif </a></div>
			<div class="col col-sm-2 th">&nbsp;<br>&nbsp;</div>
		@else
			<div class="col col-sm-10 th">&nbsp;<br><a href="{{Request::url()}}?sort=title&dir={{($sortdir=='asc')?'desc':'asc'}}">Title @if($sort=='title') <i class="fa fa-sort-{{$sortdir}}"></i> @endif </a></div>
			<div class="col col-sm-2 th"><a href="{{Request::url()}}?sort=date_authored&dir={{($sortdir=='asc')?'desc':'asc'}}">Date<br>Authored @if($sort=='author_date') <i class="fa fa-sort-{{$sortdir}}"></i> @endif </a></div>
		@endif
	</div>
	@foreach($education as $strip=>$eduitem)
		<div class="row">
		<div class="row @if($strip%2==0) even @else odd @endif listing"><div class="row-full-height row-same-height row-xs-height">
			<div class="col col-xs-{{(\Auth::user()->isAdmin())?8:10}} col-xs-height col-full-height col-middle">
				<a href="{{route('education.view',[$eduitem->slug])}}">{{ htmlspecialchars_decode($eduitem->title) }}</a>
			</div>
			<div class="col col-xs-2 col-xs-height col-full-height col-middle">
				{{ date('Y',$eduitem->author_date) }}
			</div>
			@if(\Auth::user()->isAdmin())
				<div class="col col-xs-2 col-xs-height col-full-height col-middle">
					<a href="{{ route('education.edit',[$eduitem->slug]) }}" title="Edit Item" class="btn btn-primary"><i class="fa fa-pencil"></i></a>&nbsp;&nbsp;
					<a href="#" onclick="AjaxConfirmDialog('Are you sure you want to delete {{htmlspecialchars_decode(str_replace("'", "\\'",$eduitem->title))}} permanently?','Delete Education Item','{{ route('education.delete',$eduitem->slug) }}','{{ route('education.list',[$category->slug,$subcategory->slug]) }}','')" title="Delete Item" class="btn btn-danger"><i class="fa fa-trash"></i></a>&nbsp;&nbsp;
				</div>
			@endif
		</div></div>
		</div>
	@endforeach
@stop
