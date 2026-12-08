
@extends('layouts.layout')

@section('title')
	Edit Document
@stop

@section('footer')
    <div class="progress" style="display:none;">
	    <div class="progress-container">
		    <div class="progress-content-container">
			    <div class="progress-content">
				    <div class="upload-response"></div>
				    <div class="progress-status">
					    <p>Please wait while your file is being uploaded...</p>
						<div class="progress-bar" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100" style="width:0%">
							0%
						</div>
				    </div>
				    <div class="progress-done" style="display:none;">
					    <p>&nbsp;</p>
					    <p class="rtecenter"><a href="{{route('category.documents',[$category,$subcategory])}}" class="btn btn-primary">Continue</a></p>
				    </div>
			    </div>
		    </div>
	    </div>
    </div>
	<script language="javascript" src="http://malsup.github.io/min/jquery.form.min.js"></script>
	<script language="javascript">
		$(document).ready(function() { 
			var progressbar = $('.progress-bar');
		    $('#document_form').on('submit', function(e){
				var submit = true;
				if($('input[name="document[][file]"]').val()=='') { submit=false; AlertDialog('File '+i+' file is required.', 'Required Field'); break; }
/*

				var nofiles = true;
				$.each($('#document_form input[name="document[][file]"]'),function(index,value) {
					if($('#document_form input[name="document[][file]"]').eq(index).val()!='') {
						nofiles = false;
					}
				});
				if(!nofiles) {
*/
				if(!submit) {
			    	e.preventDefault();
					$(".form-horizontal").ajaxForm({
						target: '.upload-response',
						beforeSend: function() {
							$(".progress").css("display","block");
							progressbar.width('0%');
							progressbar.text('0%');
						},
						uploadProgress: function (event, position, total, percentComplete) {
							progressbar.width(percentComplete + '%');
							progressbar.text(percentComplete + '%');
						},
						success: function(responseText, statusText) {
							$(".progress-status").hide();
							$(".progress-done").show();
						}
					}).submit();
				}
		    });
		}); 
	</script>
@stop

@section('content')
	<p class="red-note">All fields are required.</p>
    <form id="document_form" name="document_form" class="form-horizontal" role="form" method="POST" action="{{ url('/document/edit/'.$document->slug) }}" enctype="multipart/form-data">
        {{ csrf_field() }}
        
        @include('parts.uploadsection',['fileNotRequired'=>true])
        
	    <div class="form-group">
	        <div class="col-sm-12 rteright">
	            <button id="submitform" type="submit" class="btn btn-primary">
	                Save Document
	            </button>
	        </div>
	    </div>
    </form>
@stop