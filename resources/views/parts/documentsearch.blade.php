<h2><strong>Associated Documents</strong></h2>

<div id="associatedDocuments">
	@if(isset($documents))
		<?php $docs = ''; ?>
		@foreach($documents as $key=>$document)
			<?php $docs.=$document->id.','; ?>
            <div class="row listing {{ ($key%2==0)?'even':'odd' }}">
				<div class="col col-xs-2"><a href="#" class="disassociate-document btn btn-danger btn-sm" data-id="{{$document->id}}"><i class="fa fa-trash"></i></a></div>
	            <div class="col col-xs-6">{{$document->title}}</div>
	            <div class="col col-xs-2">{{date('m/y',$document->author_date)}}</div>
	            <div class="col col-xs-2">{{$document->doc_type}}</div>
            </div>
		@endforeach
	@endif
</div>
{!! Form::hidden('associatedDocuments',old('associatedDocuments',((isset($docs))?$docs:''))) !!}

<p>&nbsp;</p>

<h3>Search for documents to associate:</h3>
<div>
	<div class="form-group">
		<label for="documentPartial" class="col col-xs-3 control-label">Search:</label>
		<div class="col col-xs-9">
			<input name="documentPartial" id="documentPartial" class="form-control" placeholder="partial title">
		</div>
	</div>
</div>
<div id="documentResult">
</div>