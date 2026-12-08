@extends('layouts.layout')

@section('title')
	@if($documents->count()>0)
		File Edit Queue ({{$documents->count()}})
	@endif
@stop

@section('content')
	@if($documents->count()>0)
        <p>The files below have been flagged to renew. Click on each title to edit and renew the document.</p>
        <p>&nbsp;</p>

		<div class="row row-spacing hidden-xs">
	        <div class="row">
				<div class="col col-sm-4 th">Title</div>
				<div class="col col-sm-8">
					<div class="row">
						<div class="col col-sm-6 th">Category</div>
						<div class="col col-sm-2 th">Author</div>
						<div class="col col-sm-2 th">Flagged</div>
						<div class="col col-sm-2 th">&nbsp;</div>
					</div>
				</div>
	        </div>
		</div>
		@foreach($documents as $strip=>$document)
			<div class="row">
				<div class="row @if($strip%2==0) odd @else even @endif listing">
					<div class="col col-sm-4 col-xs-12"><strong><a href="/download/{{ $document->slug }}">{{ $document->title }}</a></strong></div>
					<div class="clearfix visible-xs"></div>
					<div class="col col-sm-8">
						<div class="row">
							<div class="col col-sm-6 col-xs-6">{{$document->category->name}}<br>{{$document->subcategory->name}}@if($document->tertiarycategory_id>0)<br>{{$document->tertiarycategory->name}}@endif</div>
							<div class="col col-sm-2 col-xs-2"><span class="visible-xs">By </span>{{$document->author}}</div>
							<div class="col col-sm-2 col-xs-2"><span class="visible-xs">On </span>{{$document->flagged_on}}</div>
							<div class="col col-sm-2 col-xs-2 rteright"><a href="/document/edit/{{ $document->slug }}/{{ $document->category->slug }}/{{ $document->subcategory->slug }}" title="Edit Document" class="btn btn-primary"><i class="fa fa-pencil"></i></a></div>
						</div>
					</div>
				</div>
			</div>
		@endforeach
	@else
		<p><strong>There are no files to renew.</strong></p>
	@endif
@stop
