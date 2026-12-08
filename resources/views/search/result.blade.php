
@extends('layouts.layout')

@section('title')
	Search Results for {{$query}}
@stop

@section('content')
	{{-- quick link bar --}}
	<div class="search-quick-links">
		<div class="clearfix">
			<div class="row-same-height row-full-height">
				<div class="col col-sm-2 col-sm-height col-full-height col-middle">JUMP TO:</div>
				<div class="col col-sm-10 col-sm-height col-full-height col-middle">
					<div class="row button-row">
						<div class="col col-sm-4 rtecenter">
							<a href="#documents" class="jump-link btn btn-jump btn-block"><span class="hidden-sm">Resource</span> Library Documents</a>
							<strong>{{ $resultset->documents->found }}</strong> results found
						</div>
						<div class="col col-sm-4 rtecenter">
							<a href="#education" class="jump-link btn btn-jump btn-block">Webinars &amp; Training</a>
							<strong>{{ $resultset->education->count() }}</strong> results found
						</div>
						<div class="col col-sm-4 rtecenter">
							<a href="#website" class="jump-link btn btn-jump btn-block">Public Vita Plus E-News</a>
							<strong>{{ $resultset->website->count }}</strong> results found
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>

	{{-- show document results --}}
	<h2 class="search-result" id="documents">RESOURCE LIBRARY DOCUMENTS</h2>
	<p><strong>{{ $resultset->documents->found }}</strong> results found</p>
	{!!Form::open(['url'=>route('download.all')])!!}
		<div class="row">
			<div class="row hidden-xs row-spacing">
				<div class="col col-sm-1"></div>
				<div class="col col-sm-3 col-md-4 th">&nbsp;<br>Title</div>
				<div class="col col-sm-3 col-md-2 th">&nbsp;<br>Category</div>
				<div class="col col-sm-2 th"><a href="/search?search=simple&q={{$query}}&sort=author_date&dir={{(!empty($sortdir))?(($sortdir=='asc')?'desc':'asc'):'desc'}}&p=0">Date<br>Authored</a></div>
				<div class="col col-sm-3 th">&nbsp;<br>&nbsp;</div>
			</div>
		</div>
		@foreach($resultset->documents->result as $strip=>$document)
		<div class="row">
			<div class="row @if($strip%2==0) odd @else even @endif listing">
				<div class="col col-sm-1 col-xs-1 rtecenter"><input type="checkbox" name="documents[{{ $document->id }}]" value="1"></div>
				<div class="col col-sm-3 col-md-4 col-xs-11"><a href="/download/{{ $document->slug }}">{{ $document->title }}</a></div>
				<div class="col col-sm-3 col-md-2 col-xs-11 col-xs-offset-1 col-sm-offset-0">
					<div class="visible-xs"><strong>Categories:</strong></div>
					<div class="search-result-doc-categories">
						{{$document->category->name}}<br>
						@if($document->subcategory_id!=0)
							{{$document->subcategory->name}}<br>
						@endif
						@if($document->tertiarycategory_id!=0)
							{{$document->tertiarycategory->name}}<br>
						@endif
					</div>
				</div>
				<div class="visible-xs clearfix"></div>
				<div class="col col-sm-2 col-xs-offset-1 col-sm-offset-0 col-xs-11 col-spacing"><span class="hidden-sm hidden-md hidden-lg"><strong>Authored: </strong></span>{{ date("Y",$document->author_date) }}</div>
				<div class="visible-xs clearfix"></div>
				<div class="col col-sm-3 col-xs-11 col-xs-offset-1 col-sm-offset-0 rteright">
					<a href="/download/{{ $document->slug }}" title="Download Document" class="btn btn-danger"><span class="hidden-xs">Download</span><span class="hidden-sm hidden-md hidden-lg"><i class="fa fa-download"></i></span></a>
					@if(\Auth::user()->isAdmin() && !isset($hideButtons))
						&nbsp;&nbsp;<a href="/document/edit/{{ $document->slug }}/{{ $document->category->slug }}/{{ $document->subcategory->slug }}" title="Edit Document" class="btn btn-primary"><i class="fa fa-pencil"></i></a>
						&nbsp;&nbsp;<a href="/document/delete/{{ $document->slug }}/{{ $document->category->slug }}/{{ $document->subcategory->slug }}" title="Delete Document" class="btn btn-danger"><i class="fa fa-trash"></i></a>
					@endif
				</div>
			</div>
		</div>
		@endforeach
		<div class="padding-top-15 padding-bottom-25">
			<input type="submit" value="Download Selected" class="btn btn-primary">
		</div>
	{!!Form::close()!!}	
	{{-- document pager --}}
	<ul class="pager">
		@if($resultset->documents->page>1)
			<li><a href="/search?q={{$resultset->documents->q}}&p=0{{(!empty($sort))?'&sort='.$sort:''}}{{(!empty($sortdir))?'&dir='.$sortdir:''}}">First</a></li>
			<li><a href="/search?q={{$resultset->documents->q}}&p={{$resultset->documents->start-env('PAGINATION')}}{{(!empty($sort))?'&sort='.$sort:''}}{{(!empty($sortdir))?'&dir='.$sortdir:''}}"><i class="fa fa-chevron-circle-left"></i></a></li>
		@endif
		<li>
			Page {{$resultset->documents->page}} of {{$resultset->documents->pages}}
		</li>
		@if($resultset->documents->page<$resultset->documents->pages)
			<li><a href="/search?q={{$resultset->documents->q}}&p={{$resultset->documents->start+env('PAGINATION')}}{{(!empty($sort))?'&sort='.$sort:''}}{{(!empty($sortdir))?'&dir='.$sortdir:''}}"><i class="fa fa-chevron-circle-right"></i></a></li>
		@endif
	</ul>
	<p style="margin-top:15px;"><a href="#top" class="jump-link"><i class="fa fa-chevron-circle-up"></i> Back to Top</a></p>
		
	{{-- show education results --}}
	<h2 class="search-result" id="education">Webinars &amp; Training Videos</h2>
	<p><strong>{{ $resultset->education->count() }}</strong> results found</p>
	<div class="row">
		<div class="row hidden-xs row-spacing">
			@if(\Auth::user()->isAdmin())
				<div class="col col-sm-8 th">&nbsp;<br>Title</div>
				<div class="col col-sm-2 th">Date<br>Authored</div>
				<div class="col col-sm-2 th">&nbsp;<br>&nbsp;</div>
			@else
				<div class="col col-sm-10 th">&nbsp;<br>Title</div>
				<div class="col col-sm-2 th">Date<br>Authored</div>
			@endif
		</div>
	</div>
	@foreach($resultset->education as $strip=>$eduitem)
		<div class="row">
			<div class="row @if($strip%2==0) odd @else even @endif listing"><div class="row-full-height row-same-height row-xs-height">
				<div class="col col-xs-{{(\Auth::user()->isAdmin())?8:10}} col-xs-height col-full-height col-middle">
					<a href="{{route('education.view',[$eduitem->slug])}}">{{ htmlspecialchars_decode($eduitem->title) }}</a>
				</div>
				<div class="col col-xs-2 col-xs-height col-full-height col-middle">
					{{ date('m/y',$eduitem->author_date) }}
				</div>
				@if(\Auth::user()->isAdmin())
					<div class="col col-xs-2 col-xs-height col-full-height col-middle">
						<a href="{{ route('education.edit',[$eduitem->slug]) }}" title="Edit Item" class="btn btn-primary"><i class="fa fa-pencil"></i></a>&nbsp;&nbsp;
						<a href="#" onclick="AjaxConfirmDialog('Are you sure you want to delete {{htmlspecialchars_decode($eduitem->title)}} permanently?','Delete Education Item','{{ route('education.delete',$eduitem->slug) }}','/search?q={{$resultset->documents->q}}&p={{$resultset->documents->page}}','')" title="Delete Item" class="btn btn-danger"><i class="fa fa-trash"></i></a>&nbsp;&nbsp;
					</div>
				@endif
			</div></div>
		</div>
	@endforeach

	<p style="margin-top:15px;"><a href="#top" class="jump-link"><i class="fa fa-chevron-circle-up"></i> Back to Top</a></p>
	
	{{-- show website results --}}
	<h2 class="search-result" id="website">Public Vita Plus E-News</h2>
	<p><strong>{{ $resultset->website->count }}</strong> results found</p>
	@foreach($resultset->website->data as $page)
		<div class="clearfix row-spacing">
			<h2 class="article-title"><a href="{{$page->link}}" target="_blank">{{$page->title}}</a></h2>
			<p class="black-note">Posted on {{date("F j, Y",$page->created)}}</p>
			@if(!is_null($page->image))<img src="{{$page->image}}" class="img-responsive" style="width:100px;height:auto;float:left;margin-right:20px;">@endif
			<p>
			@if(!empty($page->summary))
				{!!$page->summary!!}
			@else
				{!!$page->body!!}
			@endif
			</p>
			<p><a href="{{$page->link}}" target="_blank">Read More</a></p>
		</div>
		<p>&nbsp;</p>
	@endforeach

	<p style="margin-top:15px;"><a href="#top" class="jump-link"><i class="fa fa-chevron-circle-up"></i> Back to Top</a></p>

@stop
