@extends('layouts.layout')

@section('title')
	{{ $education->category->name }} Videos and Webinars - {{ $education->subcategory->name }}
@stop

@section('content')
	<h4><a href="{{route('education.list',[$education->category->slug,$education->subcategory->slug])}}"><i class="fa fa-angle-left"></i> Back to listing</a></h4>
	<p>&nbsp;</p>
	<h2 class="rtecenter">{{htmlspecialchars_decode($education->title)}}</h2>
	<p class="rtecenter"><strong>Authored: {{date('m/y',$education->author_date)}}</strong></p>
	<p>&nbsp;</p>
	<div class="video-container">{!!htmlspecialchars_decode(str_replace('http:','https:',$education->embed))!!}</div>
	<p>&nbsp;</p>
	{!!htmlspecialchars_decode($education->description)!!}
	<p>&nbsp;</p>
	@if($education->documents->count()>0)
		<hr>
		<p>&nbsp;</p>
	
		<div class="row hidden-xs row-spacing">
				<div class="col col-sm-1"></div>
				<div class="col col-sm-6 th">&nbsp;<br>Title</div>
				<div class="col col-sm-2 th">Date<br>Authored</div>
				<div class="col col-sm-3"></div>
			</div>
		</div>
		@include('parts.documentlist',['documents'=>$education->documents,'hideButtons'=>true])
	@endif
@stop
