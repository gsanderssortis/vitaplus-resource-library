
@extends('layouts.layout')

@section('title')
	@if(isset($education))
		Edit {{$education->title}}
	@else
		Education Upload
	@endif
@stop

@section('content')
	<p class="red-note">All fields are required.</p>
    <form id="document_form" name="document_form" class="form-horizontal" role="form" method="POST" action="{{ (!isset($education))?route('education.save'):route('education.save',[$education->slug]) }}" enctype="multipart/form-data">
        {{ csrf_field() }}
        
        @if(!isset($education))
        <div class="form-group">
            <label for="upload_type" class="col col-sm-3 col-sm-offset-2 control-label">Upload Type</label>
            <div class="col col-sm-3">
                <select id="upload_type" class="form-control" name="upload_type" onchange="window.location='/'+this.value+'/upload';">
                    <option value="document">Document</option>
                    <option value="event" >Event</option>
                    <option value="education" selected="selected">Education</option>
                </select>
			</div>
        </div>
        <hr>
        @endif

		<div class="row row-spacing">
			<div class="col col-sm-6">
		        <div class="form-group">
		            <label for="section" class="control-label col col-sm-5">Education Type</label>
		            <div class="col col-sm-7">
			            {{ Form::select('section', ['webinars'=>'Webinar','videos'=>'Video'], old('section','webinar'), ['class'=>'form-control', 'required']) }}
		            </div>
		        </div>
		
				<div class="form-group">
				    <label for="category" class="col col-sm-5 control-label">Category</label>
				    <div class="col col-sm-7">
				        <select class="form-control" name="category" required>
				            <option value="" selected="selected">Please Select...</option>
				            @foreach($categories as $category)
				            	<option value="{{ $category->id }}" @if(isset($education) && $education->category_id==$category->id) selected="selected" @endif>{{ $category->name }}</option>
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
				            	<option value="{{ $category->id }}" @if(isset($education) && $education->subcategory_id==$category->id) selected="selected" @endif>{{ $category->name }}</option>
				            @endforeach
				        </select>
					</div>
				</div>
				<div class="form-group">
				    <label for="title" class="col col-sm-5 control-label">Title</label>
				
				    <div class="col col-sm-7">
				        <input type="text" class="form-control" name="title" value="{{ old('title',((isset($education))?htmlspecialchars_decode($education->title):'')) }}" required>
				    </div>
				</div>
				<div class="form-group">
				    <label for="author_date" class="col col-sm-5 control-label">Date Authored</label>
				
				    <div class="col col-sm-7">
				        <input type="text" class="form-control datepicker" name="author_date" value="{{ old('author_date',((isset($education))?date("m/d/Y",$education->author_date):'')) }}" required>
				    </div>
				</div>
				<div class="form-group">
				    <label for="author_email" class="col col-sm-5 control-label">Author's E-mail</label>
				
				    <div class="col col-sm-7">
				        <input type="email" class="form-control" name="author_email" value="{{ old('author_email',((isset($education))?$education->author_email:'')) }}" required>
				    </div>
				</div>
				<div class="form-group">
				    <label for="embed" class="col col-sm-5 control-label">Embed Code</label>
				
				    <div class="col col-sm-7">
				        <textarea class="form-control" rows="10" name="embed" required>{{ old('embed',((isset($education))?htmlspecialchars_decode($education->embed):'')) }}</textarea>
				    </div>
				</div>
			</div>
			<div class="col col-sm-6">
				<div class="form-group">
				    <label for="description" class="col col-sm-12">Description</label>
					<div class="clearfix"></div>
				    <div class="col col-sm-12">
				        <textarea class="form-control" id="description-ckeditor" name="description">{{ old('description',((isset($education))?htmlspecialchars_decode($education->description):'')) }}</textarea>
				    </div>
				</div>
			</div>
		</div>
		<p>&nbsp;</p>
		@if(isset($education))
			@include('parts.documentsearch',['documents'=>$education->documents])
		@else
			@include('parts.documentsearch')
		@endif
		<p>&nbsp;</p>
		<hr>
        <div class="form-group">
            <div class="col-sm-12 rteright">
                <input id="submit" type="submit" value="Save Item" class="btn btn-primary">
            </div>
        </div>
    </form>
@stop

@section('footer')
	<script src="{{ asset('vendor/unisharp/laravel-ckeditor/ckeditor.js') }}"></script>
	<script>
	    CKEDITOR.replace( 'description-ckeditor' );
	</script>
@stop