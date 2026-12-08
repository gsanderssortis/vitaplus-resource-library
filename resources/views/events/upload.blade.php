
@extends('layouts.layout')

@section('title')
	@if(isset($event))
		Edit {{$event->title}}
	@else
		Event Upload
	@endif
@stop

@section('footer')
@stop

@section('content')
	<p class="red-note">All fields are required.</p>
    <form id="document_form" name="document_form" class="form-horizontal" role="form" method="POST" action="{{ (!isset($event))?route('event.save'):route('event.save',[$event->id]) }}" enctype="multipart/form-data">
        {{ csrf_field() }}
        
        @if(!isset($event))
        <div class="form-group">
            <label for="upload_type" class="col col-sm-3 col-sm-offset-2 control-label">Upload Type</label>
            <div class="col col-sm-3">
                <select id="upload_type" class="form-control" name="upload_type" onchange="window.location='/'+this.value+'/upload';">
                    <option value="document">Document</option>
                    <option value="event" selected="selected">Event</option>
                    <option value="education">Education</option>
                </select>
			</div>
        </div>
        <hr>
        @endif

		<div class="row row-spacing">
			<div class="col col-sm-6">
				<div class="form-group">
				    <label for="category" class="col col-sm-5 control-label">Category</label>
				    <div class="col col-sm-7">
				        <select class="form-control" name="category" required>
				            <option value="" selected="selected">Please Select...</option>
				            @foreach($categories as $category)
				            	<option value="{{ $category->id }}" @if(isset($event) && $event->category_id==$category->id) selected="selected" @endif>{{ $category->name }}</option>
				            @endforeach
				        </select>
					</div>
				</div>
				<div class="form-group">
				    <label for="subcategory" class="col col-sm-5 control-label">Subcategory</label>
				    <div class="col col-sm-7">
				        <select class="form-control" name="subcategory" required>
				        	<option value="">Please Select...</option>
				            @foreach($subcategories as $category)
				            	<option value="{{ $category->id }}" @if(isset($event) && $event->subcategory_id==$category->id) selected="selected" @endif>{{ $category->name }}</option>
				            @endforeach
				        </select>
					</div>
				</div>
				<div class="form-group">
				    <label for="title" class="col col-sm-5 control-label">Title</label>
				
				    <div class="col col-sm-7">
				        <input type="text" class="form-control" name="title" value="{{ old('title',((isset($event))?htmlspecialchars_decode($event->title):'')) }}" required>
				    </div>
				</div>
				<div class="form-group">
				    <label for="event_date" class="col col-sm-5 control-label">Event Date</label>
				
				    <div class="col col-sm-7">
				        <input type="text" class="form-control datepicker" name="event_date" value="{{ old('event_date',((isset($event))?date("m/d/Y",$event->event_date):'')) }}" required>
				    </div>
				</div>
			</div>
			<div class="col col-sm-6">
				@if(isset($event))
					@include('parts.documentsearch',['documents'=>$event->documents])
				@else
					@include('parts.documentsearch')
				@endif
			</div>
		</div>
		<p>&nbsp;</p>
		<hr>
        <div class="form-group">
            <div class="col-sm-12 rteright">
                <input id="submit" type="submit" value="Save Event" class="btn btn-primary">
            </div>
        </div>
    </form>
@stop