<p class="lineheight-1" style="font-size:16px;"><a href="#" class="cancellink btn btn-danger" onclick="showPage('page1')"><i class="fa fa-chevron-circle-left font-26" style="vertical-align: middle;"></i> <strong>Back to category</strong></a></p>
<p>&nbsp;</p>
<h3 class="categories">Please select a second category:</h3>
<div class="row row-spacing">
	@foreach($list as $cnt=>$item)
		@if(isset($section))
			{{-- showing sub category list for events, education, and product manuals --}}
		    @if($section=='events')
		        <div class="col col-sm-4 col-xs-6 col-spacing"><a class="btn btn-category" href="/event-presentations/{{$category->slug}}/{{$item['slug']}}">{{$item['name']}}</a></div>
		    @elseif($section=='webinars' || $section=='education' || $section=='videos')
		        <div class="col col-sm-4 col-xs-6 col-spacing"><a class="btn btn-category" href="/education/list/{{$category->slug}}/{{$item['slug']}}">{{$item['name']}}</a></div>
		    @elseif($section=='productmanual')
		        <div class="col col-sm-4 col-xs-6 col-spacing"><a class="btn btn-category" href="/product-manual/{{$category->slug}}/{{$item['slug']}}">{{$item['name']}}</a></div>
		    @endif
		@else
			{{-- showing tertiary category list for files --}}
			<div class="col col-sm-4 col-xs-6 col-spacing"><a class="btn btn-category" href="{{route('category.documents',[$category->slug,$subcategory->slug,$item['slug']])}}">{{$item['name']}}</a></div>
		@endif
		@if($cnt>0 && $cnt%3==2)
			<div class="clearfix hidden-xs"></div>
		@endif
		@if($cnt>0 && $cnt%2==1)
			<div class="clearfix visible-xs"></div>
		@endif
	@endforeach
	@if(isset($withoutThird) && $withoutThird)
		<div class="col col-sm-4 col-xs-6 col-spacing"><a class="btn btn-category" href="{{route('category.documents',[$category->slug,$subcategory->slug])}}">Other</a></div>
	@endif
</div>