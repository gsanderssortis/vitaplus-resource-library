@extends('layouts.layout')

@section('title')
	@if($documentCount>0)
		My Files To Review ({{$documentCount}})
	@endif
@stop

@section('content')
	@if($documentCount>0)
		<p>The following files have expired.  Please review each and either renew or delete.</p>
		<div class="row visible-xs row-spacing">
			<div class="col col-xs-9 th">Title</div>
			<div class="col col-xs-3 th">Date</div>
		</div>
		<div class="row hidden-xs row-spacing">
			<div class="col col-sm-4">
				<div class="row">
					<div class="col col-sm-9 th">Title</div>
					<div class="col col-sm-3 th">Date</div>
				</div>
			</div>
			@if($documentCount>1)
			<div class="col col-sm-4">
				<div class="row">
					<div class="col col-sm-9 th">Title</div>
					<div class="col col-sm-3 th">Date</div>
				</div>
			</div>
			@endif
			@if($documentCount>2)
			<div class="col col-sm-4">
				<div class="row">
					<div class="col col-sm-9 th">Title</div>
					<div class="col col-sm-3 th">Date</div>
				</div>
			</div>
			@endif
		</div>
		<div class="row row-spacing">
		@foreach($documents as $strip=>$document)
			@if($strip>0 && $strip%3==0)
				<div class="clearfix"></div>
			@endif
			<div class="col col-sm-4 {{($strip%3!=2)?"border-right":''}}">
				<div class="row listing tight">
					<div class="col col-xs-9"><a href="/download/{{ $document->slug }}">{{$document->title}}</a></div>
					<div class="col col-xs-3">{{date("m/y",$document->upload_date)}}</div>
				</div>
			</div>
		@endforeach
		</div>
		<p>&nbsp;</p>
		<div class="row">
			<div class="col col-xs-6 col-xs-offset-6 col-sm-3 col-sm-offset-9 rteright">
				<a href="{{route('document.review')}}" class="btn btn-primary btn-block">REVIEW</a>
			</div>
		</div>
		<p>&nbsp;</p>
		<hr>
		<p>&nbsp;</p>
	@endif
	@if($userApprove)
		<hr>
		<p><strong>There are {{ $userApprove }} unapproved users</strong></p>
		<p><a href="/admin/approve" class="btn btn-primary">Approve Users</a></p>
	@endif
	<h5>To begin, enter keywords in the search bar above or select a category.</h5>
	<p>&nbsp;</p>
	<div class="row">
	<?php $counter=0; ?>
	@foreach($menu as $cnt=>$item)
		<div class="col col-sm-4 {{($counter%2==0)?'col-sm-offset-2':''}} col-xs-6 col-spacing"><a class="btn btn-category" href="{{route('category',[$item->slug]) }}">{{ $item->name }}</a></div>
		@if($counter>0 && $counter%2==1)
			<div class="clearfix"></div>
		@endif
		@if($item->weight==2)
			<div class="col col-sm-4 {{(($counter+1)%2==0)?'col-sm-offset-2':''}} col-xs-6 col-spacing"><a class="btn btn-category" href="{{route('education.category')}}">Videos and Webinars</a></div>
			@if(($counter+1)>0 && ($counter+1)%2==1)
				<div class="clearfix"></div>
			@endif
			<?php $counter++; ?>
		@endif
		<?php $counter++; ?>
	@endforeach
		<div class="col col-sm-4 {{($counter%2==0)?'col-sm-offset-2':''}} col-spacing"><a class="btn btn-category btn-highlight" target="_blank" href="https://www.vitaplus.com/our-online-resources">Public Vita Plus E-news</a></div>
	</div>
@stop
