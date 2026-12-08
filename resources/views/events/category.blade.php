
@extends('layouts.layout')

@section('title')
	Event Presentations
@stop

@section('content')
	<div class="row">
		<div class="col col-sm-6">
			<h3>Please select a category:</h3>
			@foreach($categories as $category)
				<h4><a href="#" onClick="getSubcategories('{{$category->slug}}','events')">{{ $category->name }}</a></h4>
			@endforeach
		</div>
		<div class="col col-sm-6" id="show-subcategories">
		</div>
	</div>
@stop