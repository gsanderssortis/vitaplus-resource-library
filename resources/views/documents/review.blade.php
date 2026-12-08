@extends('layouts.layout')

@section('title')
	@if($documents->count()>0)
		My Files To Review ({{$documents->count()}})
	@endif
@stop

@section('content')
	@if($documents->count()>0)
        <p>The files below have expired.</p>
        <ul>
	        <li>Select <strong>Renew</strong> to reset the file for a one year period</li>
	        <li><strong>Delete</strong> to permanently remove the file from the library.</li>
	        <li><strong>Edit &amp; Renew</strong> to reset the file for a one year period and mark this file to be edited by an administrator.</li>
	        <li><strong>Later</strong> to take action at a later date.  Reminder emails will be sent weekly for files marked <strong>Later</strong>.</li>
        </ul>
        <p>Please contact Andrea Slattery at 608.250.4257 or aslattery@vitaplus.com with your new document if marking a file for edit.</p>
		<p>&nbsp;</p>

		<div class="rteright">
	        <form name="markallfiles" id="markallfiles" action="{{route('document.reviewSave')}}" method="post">
				{{ csrf_field() }}
	            <input type="button" id="smtbutton" name="smtbutton" value="Save All" class="submit btn btn-danger" onclick="MarkAll('markallfiles')" />
	        </form>
		</div>
		<?php $author = ''; ?>
		<?php $counter = 0; ?>
		@foreach($documents as $strip=>$document)
			@if(\Auth::user()->isAdmin())
				@if($author!=$document->author_email)
					<?php $author=$document->author_email; ?>
					<p>&nbsp;</p>
					<div class="row row-spacing">
				        <div class="row">
							<div class="col col-sm-4 col-xs-9 th">&nbsp;<br>Title</div>
							<div class="col col-sm-2 col-xs-3 th">Date<br>Expired</div>
							<div class="col col-sm-5 hidden-xs">
								<div class="row">
									<div class="col col-sm-3 th">&nbsp;<br>Renew</div>
									<div class="col col-sm-3 th">&nbsp;<br>Delete</div>
									<div class="col col-sm-3 th">
										<span class="visible-md visible-lg">Edit &amp;<br>Renew</span>
										<span class="visible-sm">&nbsp;<br>Edit</span>
									</div>
									<div class="col col-sm-3 th">&nbsp;<br>Later</div>
								</div>
							</div>
							<div class="col col-sm-1 hidden-xs th">&nbsp;<br>&nbsp;</div>
				        </div>
					</div>
					<div class="row">
						<div class="row">
							<div class="col col-sm-12 row-title">
								{{$document->author_email}}
							</div>
						</div>
					</div>
				@endif
			@else
				@if($counter%15==0)
					<div class="row row-spacing">
				        <div class="row">
							<div class="col col-sm-4 col-xs-9 th">&nbsp;<br>Title</div>
							<div class="col col-sm-2 col-xs-3 th">Date<br>Expired</div>
							<div class="col col-sm-5 hidden-xs">
								<div class="row">
									<div class="col col-sm-3 th">&nbsp;<br>Renew</div>
									<div class="col col-sm-3 th">&nbsp;<br>Delete</div>
									<div class="col col-sm-3 th">
										<span class="visible-md visible-lg">Edit &amp;<br>Renew</span>
										<span class="visible-sm">&nbsp;<br>Edit</span>
									</div>
									<div class="col col-sm-3 th">&nbsp;<br>Later</div>
								</div>
							</div>
							<div class="col col-sm-1 hidden-xs th">&nbsp;<br>&nbsp;</div>
				        </div>
					</div>
				@endif
			@endif
	        {{Form::open(['route'=>'document.reviewSave'])}}
				<div class="row">
					<div class="row @if($strip%2==0) odd @else even @endif listing">
						<div class="col col-sm-4 col-xs-9"><a href="/download/{{ $document->slug }}">{{ $document->title }}</a></div>
						<div class="col col-sm-2 col-xs-3">{{ date("m/y",strtotime("+1 year",$document->upload_date)) }}</div>
						<div class="visible-xs clearfix"></div>
						<div class="col col-sm-5 col-xs-12">
							<div class="row">
								<div class="col col-xs-3"><input type="radio" id="option-{{ $document->id }}" value="{{ $document->id }}-renew" name="option-{{ $document->id }}"><span class="hidden-lg hidden-md hidden-sm"> Renew</span></div>
								<div class="col col-xs-3"><input type="radio" id="option-{{ $document->id }}" value="{{ $document->id }}-delete" name="option-{{ $document->id }}"><span class="hidden-lg hidden-md hidden-sm"> Delete</span></div>
								<div class="col col-xs-3"><input type="radio" id="option-{{ $document->id }}" value="{{ $document->id }}-edit" name="option-{{ $document->id }}"><span class="hidden-lg hidden-md hidden-sm"> Edit</span></div>
								<div class="col col-xs-3"><input type="radio" id="option-{{ $document->id }}" value="{{ $document->id }}-later" name="option-{{ $document->id }}" checked="checked"><span class="hidden-lg hidden-md hidden-sm"> Later</span></div>
							</div>
						</div>
						<div class="visible-xs clearfix"></div>
						<div class="col col-sm-1 col-xs-12 rteright">
							<span class="visible-xs visible-lg hidden-md hidden-sm"><button type="submit" class="btn btn-primary">Save</button></span>
							<span class="visible-sm visible-md hidden-lg hidden-xs"><button type="submit" class="btn btn-primary"><i class="fa fa-floppy-o"></i></button></span>
						</div>
					</div>
				</div>
	        {{Form::close()}}
	        <?php $counter++; ?>
		@endforeach
	@else
		<p><strong>There are no files to review.</strong></p>
	@endif
@stop

@section('footer')
    <script language="javascript" type="text/javascript">
	    (function($) {
	        window.MarkAll = function(form) {
	            var buttons=$(":radio:checked");
	            $.each(buttons,function() { 
	                $("#"+form).append("<input type=\"hidden\" name=\""+$(this).attr("id")+"\" value=\""+$(this).val()+"\" />");
	            });
	            $("#"+form).submit();
	        }
        })(jQuery);
    </script>
@stop
