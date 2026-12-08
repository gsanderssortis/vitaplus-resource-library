@extends('layouts.layout')

@section('title')
	Manage Categories
@stop

@section('content')
	<div class="row">
		<div class="col col-sm-8 col-md-8">
			<p>Categories associated with entities cannot be deleted.</p>
			<p><i class="fa fa-file-o"></i> - Subcategory</p>
			<p><i class="fa fa-clone"></i> - Tertiary category</p>
			<div class="row document title">
				<div class="col col-xs-3">&nbsp;</div>
				<div class="col col-xs-4">Name</div>
				<div class="col col-xs-3 col-sm-4">Section</div>
				<div class="col col-xs-2 col-sm-1">Type</div>
			</div>
			<?php $category_section = ''; ?>
			@foreach($categories as $strip=>$category)
				@if($category_section!=$category->section)
					<p>&nbsp;</p>
					<h3>{{strtoupper($category->section)}}</h3>
				@endif
				<div class="row document @if($strip%2) odd @else even @endif">
					<div class="col col-xs-3 no-padding">
						<a href="#" data-slug="{{ $category->slug }}" data-name="{{ $category->name }}" data-subcategory="{{ $category->subcategory }}" data-section="{{ $category->section }}" class="edit-category btn btn-primary"><i class="fa fa-pencil"></i></a>&nbsp;&nbsp;
						@if($category->document_category_count==0 && $category->document_subcategory_count==0 && $category->event_category_count==0 && $category->event_subcategory_count==0)
							<a href="#" class="btn btn-danger" onclick="AjaxConfirmDialog('Are you sure you want to delete <strong>{{ $category->name }}</strong> permanently?', 'Delete Category', '{{ route('admin.category.delete',[$category->slug]) }}', '{{ route('admin.categories') }}', '', false, $(this).parent().parent())"><i class="fa fa-trash"></i></a>
						@endif
					</div>
					<div class="col col-xs-4">{{ $category->name }}</div>
					<div class="col col-xs-3 col-sm-4">{{ $category->section }}</div>
					<div class="col col-xs-2 col-sm-1">{!! ($category->subcategory==1)?'<i class="fa fa-file-o"></i>':(($category->subcategory==2)?'<i class="fa fa-clone"></i>':'') !!}</div>
				</div>
				<?php $category_section = $category->section ?>
			@endforeach
		</div>
		<div class="col col-sm-4 col-md-4 category-form">
			@if(Request::old('slug',0)!==0)
				<h2>Edit Category {{old('original')}} in {{old('section')}}</h2>
			@else
				<h2>Add Category</h2>
			@endif
			{!! Form::open(array('route' => 'admin.category.save', 'id'=>'editcategory')) !!}
			    {{ csrf_field() }}

			    {!! Form::hidden('slug',old('slug')) !!}
			    {!! Form::hidden('original',old('original')) !!}
		
			    <div class="form-group{{ $errors->has('name') ? ' has-error' : '' }}">
			        <label for="name" class="control-label">Name</label><br>
			        <input id="name" type="text" class="form-control" name="name" value="{{ old('name') }}" autocomplete="off" required>
			        @if ($errors->has('name'))
			            <span class="help-block">
			                <strong>{!! $errors->first('name') !!}</strong>
			            </span>
			        @endif
			    </div>

		        <div class="form-group">
		            <label for="section" class="control-label">Section</label><br>
		            {{ Form::select('section', ['documents'=>'Documents', 'education' => 'Education'], old('section','documents'), ['class'=>'form-control', 'required']) }}
		        </div>
		
		        <div class="form-group">
		            <label for="subcategory" class="control-label">Category Type</label><br>
		            {{ Form::select('subcategory', [0=>'Top Level',1=>'Subcategory',2=>'Tertiary'], old('subcategory',0), ['class'=>'form-control', 'required']) }}
		        </div>
		
				<p>&nbsp;</p>
		        <div class="form-group">
		            <div class="col-sm-12 rteright">
		                <button type="submit" class="btn btn-primary">
		                    Save Category
		                </button>
		            </div>
		        </div>
			{!! Form::close() !!}
		</div>
	</div>
@stop