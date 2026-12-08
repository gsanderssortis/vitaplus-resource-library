
@extends('layouts.layout')

@section('title')
	<img src="/images/icons/units/{{ $unit->icon }}" class="img-responsive icon hidden-xs"> {{ $unit->name }} - Document Library
@stop

@section('content')
	<h2 class="rteright"><a href="/units/{{ $unit->id }}"><i class="fa fa-chevron-circle-left"></i> Back To Dairy Home</a></h2>
	<p>&nbsp;</p>
	
	<div class="row document title">
		<div class="row-same-height row-full-height">
			<div class="col col-sm-1 col-xs-1 col-xs-height col-full-height col-middle first"></div>
			<div class="col col-sm-4 col-xs-7 col-xs-height col-full-height col-middle">Title</div>
			<div class="col col-sm-7 col-xs-4 col-xs-height col-full-height col-middle no-padding">
				<div class="row hidden-xs">
					<div class="row-same-height row-full-height">
						<div class="col col-sm-2 col-sm-height col-full-height col-middle">Category</div>
						<div class="col col-sm-1 col-sm-height col-full-height col-middle">File Type</div>
						<div class="col col-sm-2 col-sm-height col-full-height col-middle">Author</div>
						<div class="col col-sm-2 col-sm-height col-full-height col-middle last">Date<br>Authored</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	@foreach($unit->documents as $strip=>$document)
		<div class="row document @if($strip%2) odd @else even @endif">
			<div class="row-same-height row-full-height">
				<div class="col col-sm-1 col-xs-1 col-xs-height col-full-height col-middle first"><input type="checkbox" name="document{{ $document->id }}"></div>
				<div class="col col-sm-4 col-xs-7 col-xs-height col-full-height col-middle"><a href="/download/{{ $document->id }}">{{ $document->title }}</a></div>
				<div class="col col-sm-7 col-xs-4 col-xs-height col-full-height col-middle no-border no-padding">
					<div class="row">
						<div class="row-same-height row-full-height">
							<div class="col col-sm-2 col-sm-height col-full-height col-middle">{{ $document->category }}</div>
							<div class="col col-sm-1 col-sm-height col-full-height col-middle">{{ $document->doc_type }}</div>
							<div class="col col-sm-2 col-sm-height col-full-height col-middle">{{ $document->author_email }}</div>
							<div class="col col-sm-2 col-sm-height col-full-height col-middle last">{{ $document->author_date }}</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	@endforeach
@stop