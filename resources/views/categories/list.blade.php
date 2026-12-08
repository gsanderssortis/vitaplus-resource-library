
@extends('layouts.layout')

@section('title')
	{{ $category->name }}
@stop

@section('content')
	<div class="categories page-container">
		<div class="page page1" id="subcategories" style="display:none;">
			@if($list->isNotEmpty())
				<p class="lineheight-1" style="font-size:16px;"><a href="/" class="btn btn-danger"><i class="fa fa-chevron-circle-left font-26" style="vertical-align: middle;"></i> <strong>Back to main menu</strong></a></p>
				<p>&nbsp;</p>
				<h3 class="categories">Please select a category:</h3>
				<div class="row">
					@foreach($list as $cnt=>$item)
						<div class="col col-sm-4 col-xs-6 col-spacing"><a class="btn btn-category" onclick="getTertiaryCategories('{{$category->slug}}','{{$item->slug}}')">{{ $item->name }}</a></div>
						@if($cnt>0 && $cnt%3==2)
							<div class="clearfix hidden-xs"></div>
						@endif
						@if($cnt>0 && $cnt%2==1)
							<div class="clearfix visible-xs"></div>
						@endif
					@endforeach
				</div>
			@else
				<h2>There are no documents in this category.</h2>
			@endif
		</div>
		<div class="page page2" id="tertiary">
		</div>
	</div>
@stop

@section('footer')
	<script>
		@if(isset($subcategory))
			getTertiaryCategories('{{$category->slug}}','{{$subcategory->slug}}');
		@else
			$('.page1').show();
		@endif
	</script>
@stop
