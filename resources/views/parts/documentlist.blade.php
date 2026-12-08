{!!Form::open(['url'=>route('download.all')])!!}
<!--
	<div class="rteright padding-top-15 padding-bottom-15">
		<input type="submit" value="Download Selected" class="btn btn-primary">
	</div>
-->
	@foreach($documents as $strip=>$document)
	<div class="row">
		<div class="row @if($strip%2==0) odd @else even @endif listing">
			<div class="col col-sm-1 col-xs-1"><input type="checkbox" name="documents[{{ $document->id }}]" value="1"></div>
			<div class="col col-sm-6 col-xs-11"><a href="/download/{{ $document->slug }}">{{ $document->title }}</a></div>
			<div class="visible-xs clearfix"></div>
			<div class="col col-sm-2 col-xs-offset-1 col-sm-offset-0 col-xs-11"><span class="hidden-sm hidden-md hidden-lg"><strong>Authored: </strong></span>{{ date("Y",$document->author_date) }}</div>
			<div class="visible-xs clearfix"></div>
			<div class="col col-sm-3 col-xs-11 col-xs-offset-1 col-sm-offset-0 rteright">
				<a href="/download/{{ $document->slug }}" title="Download Document" class="btn btn-danger"><span class="hidden-xs">Download</span><span class="hidden-sm hidden-md hidden-lg"><i class="fa fa-download"></i></span></a>
				@if(\Auth::user()->isAdmin() && !isset($hideButtons))
					<div class="hidden-xs visible-sm visible-md" style="padding-bottom:5px;"></div>
					&nbsp;&nbsp;<a href="/document/edit/{{ $document->slug }}/{{ $category->slug }}/{{ $subcategory->slug }}" title="Edit Document" class="btn btn-primary"><i class="fa fa-pencil"></i></a>
					&nbsp;&nbsp;<a href="/document/delete/{{ $document->slug }}/{{ $category->slug }}/{{ $subcategory->slug }}" title="Delete Document" class="btn btn-danger"><i class="fa fa-trash"></i></a>
				@endif
			</div>
		</div>
	</div>
	@endforeach
	<div class="padding-top-15 padding-bottom-25">
		<input type="submit" value="Download Selected" class="btn btn-primary">
	</div>
{!!Form::close()!!}