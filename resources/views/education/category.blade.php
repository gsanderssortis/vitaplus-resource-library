
@extends('layouts.layout')

@section('title')
	Videos and Webinars
@stop

@section('content')
	<div class="categories page-container">
		<div id="base-categories" class="page page1" style="display:none;">
			<p class="lineheight-1" style="font-size:16px;"><a href="/" class="btn btn-danger"><i class="fa fa-chevron-circle-left font-26" style="vertical-align: middle;"></i> <strong>Back to main menu</strong></a></p>
			<p>&nbsp;</p>
			<h3 class="categories">Please select a category:</h3>
			<div class="row">
			@foreach($categories as $item)
				<div class="col col-sm-4 col-xs-6 col-spacing"><a class="btn btn-category" onClick="getSubcategories('{{$item->slug}}','education','')">{{ $item->name }}</a></div>
			@endforeach
			</div>
		</div>
		<div id="subcategories" class="page page2">
		</div>
	</div>
@stop

@section('footer')
		<script>
			@if(isset($category))
				getSubcategories('{{$category->slug}}','education','');
			@else
				$('.page1').show();
			@endif
		</script>
@stop
