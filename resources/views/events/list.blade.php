
@extends('layouts.layout')

@section('title')
	Event Presentations for {{ $category->name }}/{{ $subcategory->name }}
@stop

@section('content')
	<h4><a href="{{route('events.category')}}"><i class="fa fa-angle-left"></i> Back to category selection</a></h4>
	@foreach($events as $event)
		<div class="row">
		<div class="row highlight"><div class="row-full-height row-same-height row-xs-height">
			<div class="col col-xs-10 col-xs-height col-full-height col-middle">
				@if(\Auth::user()->isAdmin())
					<a href="{{ route('event.edit',[$event->id]) }}" title="Edit Event" class="btn btn-primary"><i class="fa fa-pencil"></i></a>&nbsp;&nbsp;
					<a href="#" onclick="AjaxConfirmDialog('Are you sure you want to delete {{htmlspecialchars_decode($event->title)}} permanently?','Delete Event Item','{{ route('event.delete',$event->id) }}','{{ route('events.list',[$category->slug,$subcategory->slug]) }}','')" title="Delete Event" class="btn btn-danger"><i class="fa fa-trash"></i></a>&nbsp;&nbsp;
				@endif
				{{ htmlspecialchars_decode($event->title) }}
			</div>
			<div class="col col-xs-2 col-xs-height col-full-height col-middle rteright">
				{{ date('m/y',$event->event_date) }}
			</div>
		</div></div>
			<div class="row white-text" style="background:#163D80;">
				<div class="col col-sm-12">
					Downloadable files for this event
				</div>
			</div>
		</div>
		@include('parts.documentlist',['documents'=>$event->documents,'hideButtons'=>true])
	@endforeach
@stop