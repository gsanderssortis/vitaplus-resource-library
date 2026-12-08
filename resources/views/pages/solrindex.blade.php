@extends('layouts.layout')

@section('title')
	Vita Plus Resource Library
@stop

@section('content')
    <div class="content">
	    <p>
	    Indexed {{$document->title}}<br>
	    @if(!$indexed)
	    	Could not find file: {{storage_path('app/documents/'.$document->category_id.'/'.$document->subcategory_id.'/'.$document->filename)}}
	    @endif
	    
	    @if(!empty($next) && !is_null($next))
		    <br>Please wait....
		    <script>
 			    timer=setTimeout(function() { window.location = "/index-all-files/{{$next->slug}}"; },3000);
			</script>
		@else
			<br>All files have been indexed.
		@endif
	    </p>
	    <p><a href="#" onclick="clearTimeout(timer)" class="btn btn-danger">Stop Indexing</a></p>
	    <p><a href="/" class="btn btn-danger">Cancel Indexing</a></p>
    </div>
@stop